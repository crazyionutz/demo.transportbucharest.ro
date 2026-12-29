<?php
declare(strict_types=1);

/**
 * Demo flow (v1.4): two public demo accounts, modest dummy data, simulated outbound messages
 * and a daily lazy reset. Kept deliberately basic: no driver role, no advanced flows.
 *
 * - Demo admin (operator): signs in to /admin/ with the normal admin screens. It cannot open
 *   My account, E-mail (SMTP) or Demo baseline, so it cannot change passwords, e-mails or demo settings.
 * - Demo client: signs in to /portal/, sees own bookings and statuses, requests a booking,
 *   cancels, pays (simulated) and reads own notifications (simulated).
 * - Vehicles and drivers are plain records (no driver logins).
 * - Every e-mail is written to the demo "outbox" instead of being sent.
 * - Seed data is re-created on every baseline restore (30-minute reset), once per day (lazy,
 *   on the first request of a new day, no cron) and on demand from Admin → Demo outbox & reset.
 */

const FLOW_SCHEMA_VER = 2; // 2 (v1.4.1): outbox keeps e-mail only; older non-e-mail rows are removed
const FLOW_ADMIN_EMAIL = 'admin@demo.example';
const FLOW_CLIENT_EMAIL = 'client@demo.example';
const FLOW_PASSWORD = 'demo1234';
const FLOW_CLIENT_NAME = 'Alex Morgan';
const FLOW_CLIENT_PHONE = '+40 700 000 100';

function flow_statuses(): array
{
    return ['new' => 'New', 'confirmed' => 'Confirmed', 'assigned' => 'Driver assigned', 'in_progress' => 'In progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
}
function flow_status_label(string $s): string { return flow_statuses()[$s] ?? ucfirst($s); }
function flow_status_badge(string $s): string
{
    $s = array_key_exists($s, flow_statuses()) ? $s : 'new';
    return '<span class="status status-' . e(str_replace('_', '-', $s)) . '">' . e(flow_status_label($s)) . '</span>';
}

/** Fixed routes for the client portal (no free-text addresses, so no personal data is typed). */
function flow_routes(): array
{
    return [
        'otp-oldtown' => ['Henri Coandă Airport (OTP)', 'Bucharest Old Town', '30 €'],
        'oldtown-otp' => ['Bucharest Old Town', 'Henri Coandă Airport (OTP)', '30 €'],
        'otp-northstation' => ['Henri Coandă Airport (OTP)', 'Bucharest North Railway Station', '28 €'],
        'otp-brasov' => ['Henri Coandă Airport (OTP)', 'Brașov city centre', '140 €'],
        'bucharest-constanta' => ['Bucharest city centre', 'Constanța city centre', '190 €'],
    ];
}

function flow_dir(): string { return APP_ROOT . '/storage/demo-flow'; }
function flow_state(): array
{
    $raw = @file_get_contents(flow_dir() . '/state.json');
    $d = is_string($raw) ? json_decode($raw, true) : null;
    return is_array($d) ? $d : [];
}
function flow_state_write(array $s): void
{
    $dir = flow_dir();
    if (!is_dir($dir)) { @mkdir($dir, 0755, true); @file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n"); }
    $tmp = $dir . '/state.json.tmp';
    if (@file_put_contents($tmp, json_encode($s, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX) !== false) { @rename($tmp, $dir . '/state.json'); }
}
function flow_db_key(): string { return md5(DB_HOST . '|' . DB_NAME . '|' . DB_PREFIX); }

/* ---------------- Schema (idempotent, no reinstall) ---------------- */
function flow_column_exists(string $table, string $col): bool
{
    return (bool)db()->query('SHOW COLUMNS FROM ' . t($table) . ' LIKE ' . db()->quote($col))->fetch();
}
function flow_schema_ensure(bool $force = false): void
{
    $s = flow_state();
    if (!$force && ($s['schema'] ?? 0) === FLOW_SCHEMA_VER && ($s['db'] ?? '') === flow_db_key()) { return; }
    $pdo = db();
    $opt = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    $pdo->exec('CREATE TABLE IF NOT EXISTS ' . t('clients') . " (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, email VARCHAR(190) NOT NULL UNIQUE, name VARCHAR(120) NOT NULL, phone VARCHAR(40) NOT NULL DEFAULT '', pass_hash VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL) $opt");
    $pdo->exec('CREATE TABLE IF NOT EXISTS ' . t('vehicles') . " (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, plate VARCHAR(20) NOT NULL DEFAULT '', seats TINYINT UNSIGNED NOT NULL DEFAULT 4, active TINYINT(1) NOT NULL DEFAULT 1) $opt");
    $pdo->exec('CREATE TABLE IF NOT EXISTS ' . t('drivers') . " (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, phone VARCHAR(40) NOT NULL DEFAULT '', languages VARCHAR(80) NOT NULL DEFAULT '', active TINYINT(1) NOT NULL DEFAULT 1) $opt");
    $pdo->exec('CREATE TABLE IF NOT EXISTS ' . t('outbox') . " (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, created_at DATETIME NOT NULL, channel VARCHAR(12) NOT NULL DEFAULT 'email', recipient VARCHAR(190) NOT NULL DEFAULT '', subject VARCHAR(250) NOT NULL DEFAULT '', body TEXT NOT NULL, booking_ref VARCHAR(20) NOT NULL DEFAULT '', INDEX(created_at)) $opt");
    $add = [
        'status' => "VARCHAR(12) NOT NULL DEFAULT 'new'",
        'client_id' => 'INT UNSIGNED NULL',
        'driver_id' => 'INT UNSIGNED NULL',
        'vehicle_id' => 'INT UNSIGNED NULL',
        'price' => "VARCHAR(20) NOT NULL DEFAULT ''",
        'payment' => "VARCHAR(20) NOT NULL DEFAULT ''",
        'is_seed' => 'TINYINT(1) NOT NULL DEFAULT 0',
    ];
    foreach ($add as $col => $def) {
        if (!flow_column_exists('bookings', $col)) { $pdo->exec('ALTER TABLE ' . t('bookings') . ' ADD COLUMN `' . $col . '` ' . $def); }
    }
    $pdo->exec('DELETE FROM ' . t('outbox') . " WHERE channel <> 'email'");
    $s['schema'] = FLOW_SCHEMA_VER;
    $s['db'] = flow_db_key();
    flow_state_write($s);
}

/* ---------------- Seed ---------------- */
function flow_ensure_accounts(): void
{
    $pdo = db();
    $owners = (int)$pdo->query('SELECT COUNT(*) FROM ' . t('admins'))->fetchColumn();
    $st = $pdo->prepare('SELECT id, pass_hash FROM ' . t('admins') . ' WHERE email = ?');
    $st->execute([FLOW_ADMIN_EMAIL]);
    $a = $st->fetch(PDO::FETCH_ASSOC);
    // The demo admin must never be the first (owner) admin: only add it after the installer created the owner.
    if (!$a && $owners > 0) {
        $pdo->prepare('INSERT INTO ' . t('admins') . ' (email, pass_hash, created_at) VALUES (?, ?, NOW())')->execute([FLOW_ADMIN_EMAIL, password_hash(FLOW_PASSWORD, PASSWORD_DEFAULT)]);
    } elseif ($a && !password_verify(FLOW_PASSWORD, (string)$a['pass_hash'])) {
        $pdo->prepare('UPDATE ' . t('admins') . ' SET pass_hash = ? WHERE id = ?')->execute([password_hash(FLOW_PASSWORD, PASSWORD_DEFAULT), $a['id']]);
    }
    $pdo->prepare('DELETE FROM ' . t('clients') . ' WHERE email <> ?')->execute([FLOW_CLIENT_EMAIL]);
    $st = $pdo->prepare('SELECT id, pass_hash FROM ' . t('clients') . ' WHERE email = ?');
    $st->execute([FLOW_CLIENT_EMAIL]);
    $c = $st->fetch(PDO::FETCH_ASSOC);
    if (!$c) {
        $pdo->prepare('INSERT INTO ' . t('clients') . ' (email, name, phone, pass_hash, created_at) VALUES (?, ?, ?, ?, NOW())')->execute([FLOW_CLIENT_EMAIL, FLOW_CLIENT_NAME, FLOW_CLIENT_PHONE, password_hash(FLOW_PASSWORD, PASSWORD_DEFAULT)]);
    } else {
        $pdo->prepare('UPDATE ' . t('clients') . ' SET name = ?, phone = ?, pass_hash = ? WHERE id = ?')->execute([FLOW_CLIENT_NAME, FLOW_CLIENT_PHONE, password_verify(FLOW_PASSWORD, (string)$c['pass_hash']) ? $c['pass_hash'] : password_hash(FLOW_PASSWORD, PASSWORD_DEFAULT), $c['id']]);
    }
}
function flow_client_id(): int
{
    $st = db()->prepare('SELECT id FROM ' . t('clients') . ' WHERE email = ?');
    $st->execute([FLOW_CLIENT_EMAIL]);
    return (int)$st->fetchColumn();
}

/** Re-create the seed data: demo accounts, vehicles, drivers, the demo client's bookings and the outbox. */
function flow_reseed(): void
{
    $busy = !empty($GLOBALS['demo_reset_busy']);
    $GLOBALS['demo_reset_busy'] = true; // seeding is not a visitor change: it must not start the 30-minute timer
    try {
        flow_schema_ensure();
        $pdo = db();
        flow_ensure_accounts();
        $pdo->exec('DELETE FROM ' . t('vehicles'));
        $pdo->exec('ALTER TABLE ' . t('vehicles') . ' AUTO_INCREMENT = 1');
        $pdo->exec('DELETE FROM ' . t('drivers'));
        $pdo->exec('ALTER TABLE ' . t('drivers') . ' AUTO_INCREMENT = 1');
        $pdo->exec('DELETE FROM ' . t('outbox'));
        $v = $pdo->prepare('INSERT INTO ' . t('vehicles') . ' (name, plate, seats, active) VALUES (?, ?, ?, 1)');
        $veh = [];
        foreach ([['Skoda Superb (sedan)', 'B 101 DEM', 4], ['Mercedes V-Class (van)', 'B 202 DEM', 7], ['Mercedes Sprinter (minibus)', 'B 303 DEM', 16]] as $r) { $v->execute($r); $veh[] = (int)$pdo->lastInsertId(); }
        $d = $pdo->prepare('INSERT INTO ' . t('drivers') . ' (name, phone, languages, active) VALUES (?, ?, ?, 1)');
        $drv = [];
        foreach ([['Andrei P. (demo driver)', '+40 700 000 001', 'RO, EN'], ['Mihai I. (demo driver)', '+40 700 000 002', 'RO, EN, IT'], ['Elena D. (demo driver)', '+40 700 000 003', 'RO, EN, FR']] as $r) { $d->execute($r); $drv[] = (int)$pdo->lastInsertId(); }

        $cid = flow_client_id();
        $pdo->exec('DELETE FROM ' . t('bookings') . ' WHERE is_seed = 1 OR client_id IS NOT NULL');
        $routes = array_values(flow_routes());
        // [route, day offset, time, status, payment, driver idx, vehicle idx, pax, luggage]
        $plan = [
            [0, 3, '10:30', 'new', '', null, null, 2, 2],
            [3, 2, '08:00', 'confirmed', '', null, null, 3, 3],
            [1, 1, '06:15', 'assigned', 'paid (simulated)', 0, 0, 1, 1],
            [2, 0, date('H:i', time() - 900), 'in_progress', 'paid (simulated)', 1, 1, 4, 4],
            [0, -3, '21:40', 'completed', 'paid (simulated)', 2, 0, 2, 2],
            [4, -5, '09:00', 'cancelled', '', null, null, 5, 3],
        ];
        $ins = $pdo->prepare('INSERT INTO ' . t('bookings') . ' (ref, name, email, phone, trip_type, pickup, dropoff, pickup_date, pickup_time, flight, passengers, luggage, notes, admin_note, mail_status, created_at, updated_at, status, client_id, driver_id, vehicle_id, price, payment, is_seed)'
            . " VALUES (?, ?, ?, ?, 'oneway', ?, ?, ?, ?, ?, ?, ?, '', '', 'Demo: simulated e-mails only (see the outbox)', ?, ?, ?, ?, ?, ?, ?, ?, 1)");
        foreach ($plan as $i => [$ri, $off, $time, $status, $pay, $di, $vi, $pax, $lug]) {
            [$from, $to, $price] = $routes[$ri];
            $ref = 'DEMO-' . date('md') . '-' . ($i + 1);
            $created = date('Y-m-d H:i:s', strtotime(($off - 4) . ' days 09:00'));
            $ins->execute([$ref, FLOW_CLIENT_NAME, FLOW_CLIENT_EMAIL, FLOW_CLIENT_PHONE, $from, $to, date('Y-m-d', strtotime($off . ' days')), $time . ':00',
                str_contains($from, 'Airport') ? 'RO' . (300 + $i) : '', $pax, $lug, $created, $created, $status, $cid ?: null,
                $di === null ? null : $drv[$di], $vi === null ? null : $veh[$vi], $status === 'new' ? '' : $price, $pay]);
        }
        foreach (q('SELECT * FROM ' . t('bookings') . ' WHERE is_seed = 1 ORDER BY id')->fetchAll() as $b) {
            flow_outbox_add('email', FLOW_CLIENT_EMAIL, 'We received your booking request ' . $b['ref'], "Hello " . FLOW_CLIENT_NAME . ",\n\nThank you, we received your request " . $b['ref'] . ".\n" . $b['pickup'] . ' → ' . $b['dropoff'] . "\n" . $b['pickup_date'] . ' ' . substr($b['pickup_time'], 0, 5) . "\n\n(Demo: simulated, not sent.)", $b['ref'], $b['created_at']);
            if ($b['status'] !== 'new' && $b['status'] !== 'cancelled') { flow_notify_status($b, $b['status'], $b['created_at']); }
            if ($b['status'] === 'cancelled') { flow_notify_status($b, 'cancelled', $b['created_at']); }
        }
        $s = flow_state();
        $s['seeded_at'] = time();
        $s['seeded_day'] = date('Y-m-d');
        flow_state_write($s);
    } finally {
        $GLOBALS['demo_reset_busy'] = $busy;
    }
}

/* ---------------- Simulated outbound messages ---------------- */
function flow_outbox_add(string $channel, string $to, string $subject, string $body, string $ref = '', ?string $at = null): void
{
    $GLOBALS['__flow_outbox_writing'] = true;
    try {
        db()->prepare('INSERT INTO ' . t('outbox') . ' (created_at, channel, recipient, subject, body, booking_ref) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$at ?? date('Y-m-d H:i:s'), $channel, mb_substr($to, 0, 190), mb_substr($subject, 0, 250), mb_substr($body, 0, 4000), $ref]);
    } catch (Throwable $e) {
        // The outbox is a demo convenience; never break a page because of it.
    }
    $GLOBALS['__flow_outbox_writing'] = false;
}
function flow_is_demo_address(string $to): bool
{
    return in_array(strtolower(trim($to)), [FLOW_CLIENT_EMAIL, FLOW_ADMIN_EMAIL], true);
}
/** Called by send_mail(): records the message in the outbox instead of sending it. */
function flow_simulate_mail(string $to, string $subject, string $body): array
{
    if (flow_is_demo_address($to)) {
        flow_outbox_add('email', $to, $subject, $body);
    } elseif (function_exists('demo_owner_email') && $to !== '' && strtolower(trim($to)) === demo_owner_email()) {
        flow_outbox_add('email', 'Owner admin (address hidden)', 'Operator notification', '(Demo: the content is not stored.)');
    } else {
        // Visitor addresses and contents are not stored (GDPR).
        flow_outbox_add('email', '(visitor address not stored)', 'E-mail to a visitor', '(Demo: not sent, and the content is not stored.)');
    }
    return [true, 'Demo: e-mail simulated, not sent. See Admin → Demo outbox & reset.'];
}
function flow_notify_status(array $b, string $status, ?string $at = null): void
{
    $when = $b['pickup_date'] . ' ' . substr((string)$b['pickup_time'], 0, 5);
    $drv = $b['driver_id'] ? q('SELECT name, phone FROM ' . t('drivers') . ' WHERE id = ?', [$b['driver_id']])->fetch() : null;
    $veh = $b['vehicle_id'] ? q('SELECT name, plate FROM ' . t('vehicles') . ' WHERE id = ?', [$b['vehicle_id']])->fetch() : null;
    $msg = match ($status) {
        'confirmed' => ['Booking ' . $b['ref'] . ' confirmed', 'Your transfer ' . $b['pickup'] . ' → ' . $b['dropoff'] . " on $when is confirmed." . ($b['price'] !== '' ? ' Price: ' . $b['price'] . '.' : '')],
        'assigned' => ['Driver assigned for ' . $b['ref'], 'Your driver' . ($drv ? ' ' . $drv['name'] . ' (' . $drv['phone'] . ')' : '') . ($veh ? ' will pick you up with ' . $veh['name'] . ', ' . $veh['plate'] : '') . " on $when."],
        'in_progress' => ['Your transfer ' . $b['ref'] . ' has started', 'Your driver is on the way / the trip is in progress.'],
        'completed' => ['Thank you for travelling with us (' . $b['ref'] . ')', 'Your transfer is completed. We hope you enjoyed the ride.'],
        'cancelled' => ['Booking ' . $b['ref'] . ' cancelled', 'Your booking ' . $b['pickup'] . ' → ' . $b['dropoff'] . " on $when is cancelled."],
        default => ['Booking ' . $b['ref'] . ' updated', 'Status: ' . flow_status_label($status) . '.'],
    };
    $to = (string)$b['email'];
    if (!flow_is_demo_address($to)) { return; } // only the fictional demo client receives simulated messages
    flow_outbox_add('email', $to, $msg[0], "Hello " . $b['name'] . ",\n\n" . $msg[1] . "\n\n(Demo: simulated, not sent.)", (string)$b['ref'], $at);
}

/* ---------------- Resets ---------------- */
/** Full reset: baseline restore (if a baseline exists; it re-seeds too), else a plain re-seed. */
function flow_reset_all(): void
{
    $lock = @fopen(flow_dir() . '/reset.lock', 'c');
    if ($lock !== false) { flock($lock, LOCK_EX); }
    try {
        if (function_exists('demo_baseline_exists') && demo_baseline_exists()) { demo_restore_baseline(); }
        else { flow_reseed(); }
    } finally {
        if ($lock !== false) { flock($lock, LOCK_UN); fclose($lock); }
    }
}
/** Lazy daily reset: the first request of a new day resets the demo to its seed state. */
function flow_tick(): void
{
    try {
        flow_schema_ensure();
        $s = flow_state();
        if (($s['seeded_day'] ?? '') === date('Y-m-d')) { return; }
        if (!is_dir(flow_dir())) { @mkdir(flow_dir(), 0755, true); }
        $lock = @fopen(flow_dir() . '/reset.lock', 'c');
        if ($lock === false || !flock($lock, LOCK_EX | LOCK_NB)) { if ($lock) { fclose($lock); } return; }
        $s = flow_state();
        if (($s['seeded_day'] ?? '') !== date('Y-m-d')) {
            if (function_exists('demo_baseline_exists') && demo_baseline_exists() && !empty($s['seeded_day'])) { demo_restore_baseline(); }
            else { flow_reseed(); }
        }
        flock($lock, LOCK_UN);
        fclose($lock);
    } catch (Throwable $e) {
        // Never take the site down because of the demo seed.
    }
}
function flow_daily_note_html(): string
{
    if (!DEMO_MODE) { return ''; }
    return '<p class="demo-reset-note">Demo data resets daily (Datele demo se resetează zilnic). Demo accounts: <a href="' . e(url('demo')) . '">sign in with one click</a>.</p>';
}

/* ---------------- Accounts ---------------- */
function flow_is_demo_admin(): bool
{
    if (!DEMO_MODE) { return false; }
    if (!empty($_SESSION['is_demo_admin'])) { return true; }
    $id = (int)($_SESSION['admin_id'] ?? 0);
    if ($id <= 0) { return false; }
    static $cache = [];
    if (!array_key_exists($id, $cache)) {
        $cache[$id] = strtolower((string)q('SELECT email FROM ' . t('admins') . ' WHERE id = ?', [$id])->fetchColumn()) === FLOW_ADMIN_EMAIL;
    }
    return $cache[$id];
}
function flow_current_client(): ?array
{
    $id = (int)($_SESSION['client_id'] ?? 0);
    if ($id <= 0) { return null; }
    $c = q('SELECT id, email, name, phone FROM ' . t('clients') . ' WHERE id = ?', [$id])->fetch();
    if (!$c) { unset($_SESSION['client_id']); return null; }
    return $c;
}

/** v1.4.2: one-click sign-in as a public demo account (normal POST with CSRF; no JavaScript needed). */
function flow_quick_login_html(string $which, string $extraClass = ''): string
{
    $admin = $which === 'admin';
    $action = $admin ? base_path() . '/admin/?a=login' : url('portal/login');
    $label = $admin ? 'Intră ca admin demo / Sign in as demo admin' : 'Intră ca client demo / Sign in as demo client';
    return '<form method="post" action="' . e($action) . '" class="demo-quick">' . csrf_field()
        . '<input type="hidden" name="email" value="' . e($admin ? FLOW_ADMIN_EMAIL : FLOW_CLIENT_EMAIL) . '">'
        . '<input type="hidden" name="password" value="' . e(FLOW_PASSWORD) . '">'
        . '<button class="btn btn-demo ' . ($admin ? 'btn-demo-admin' : 'btn-demo-client') . ' ' . e($extraClass) . '" type="submit">' . e($label) . '</button></form>';
}
function flow_quick_logins_html(bool $admin = true, bool $client = true): string
{
    return '<div class="demo-quick-row">' . ($admin ? flow_quick_login_html('admin') : '') . ($client ? flow_quick_login_html('client') : '') . '</div>';
}
