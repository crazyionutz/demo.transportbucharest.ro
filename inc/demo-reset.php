<?php
declare(strict_types=1);

/**
 * Demo auto-reset.
 * A baseline snapshot (demo_ tables + uploads) lives in storage/demo-baseline, which is web-blocked.
 * The first data change after a reset starts a 30-minute timer. The next request after that
 * restores the baseline. No cron. A lock file prevents two requests from resetting together.
 * The owner admin row is stored in the baseline, so the owner login survives a reset.
 */

const DEMO_RESET_SECONDS = 1800;

function demo_storage_dir(): string
{
    return APP_ROOT . '/storage/demo-baseline';
}

function demo_reset_tables(): array
{
    return ['settings', 'admins', 'pages', 'faqs', 'gallery', 'bookings', 'contacts', 'subscribers', 'campaigns', 'campaign_recipients', 'rate_events'];
}

function demo_state_path(): string { return demo_storage_dir() . '/state.json'; }
function demo_snapshot_path(): string { return demo_storage_dir() . '/baseline.json'; }
function demo_lock_path(): string { return demo_storage_dir() . '/reset.lock'; }

function demo_state(): array
{
    $raw = @file_get_contents(demo_state_path());
    $data = is_string($raw) ? json_decode($raw, true) : null;
    return is_array($data) ? $data : [];
}

function demo_state_write(array $state): void
{
    $dir = demo_storage_dir();
    if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
    $tmp = demo_state_path() . '.tmp';
    file_put_contents($tmp, json_encode($state, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), LOCK_EX);
    @rename($tmp, demo_state_path());
}

function demo_baseline_exists(): bool
{
    if (!DEMO_MODE) { return false; }
    return is_file(demo_snapshot_path());
}

function demo_is_owner(): bool
{
    $state = demo_state();
    $ownerId = (int)($state['owner_admin_id'] ?? 0);
    $sessionId = (int)($_SESSION['admin_id'] ?? 0);
    return $ownerId > 0 && $sessionId === $ownerId;
}

function demo_owner_email(): string
{
    $state = demo_state();
    return strtolower(trim((string)($state['owner_email'] ?? '')));
}

/** Mark that site data changed, starting the 30-minute window once. */
function demo_note_change(): void
{
    if (!empty($GLOBALS['demo_reset_busy']) || !demo_baseline_exists()) { return; }
    $state = demo_state();
    if (!empty($state['first_change_at'])) { return; }
    $lock = @fopen(demo_lock_path(), 'c');
    if ($lock === false) { return; }
    if (!flock($lock, LOCK_EX)) { fclose($lock); return; }
    $state = demo_state();
    if (empty($state['first_change_at'])) {
        $state['first_change_at'] = time();
        demo_state_write($state);
    }
    flock($lock, LOCK_UN);
    fclose($lock);
}

function demo_sql_is_change(string $sql): bool
{
    $sql = ltrim($sql);
    if (!preg_match('/^(INSERT|UPDATE|DELETE|REPLACE|TRUNCATE|ALTER|DROP|CREATE)\b/i', $sql)) { return false; }
    // Table names carry the prefix (demo_rate_events), so no leading \b here.
    if (preg_match('/rate_events`?\s/i', $sql . ' ')) { return false; }
    if (preg_match('/^UPDATE\b/i', $sql) && preg_match('/admins`?\s/i', $sql . ' ') && preg_match('/\blast_login\b/i', $sql) && !preg_match('/\b(email|pass_hash)\b/i', $sql)) {
        return false;
    }
    return true;
}

function demo_seconds_until_reset(): ?int
{
    if (!demo_baseline_exists()) { return null; }
    $state = demo_state();
    $first = (int)($state['first_change_at'] ?? 0);
    if ($first <= 0) { return null; }
    return max(0, DEMO_RESET_SECONDS - (time() - $first));
}

function demo_reset_notice_html(): string
{
    if (!demo_baseline_exists()) { return ''; }
    $left = demo_seconds_until_reset();
    if ($left === null) {
        $text = 'Demo auto-reset: no changes since the last reset. The demo returns to its saved baseline 30 minutes after the first change.';
    } else {
        $mins = intdiv($left, 60);
        $secs = $left % 60;
        $text = 'Demo auto-reset in ' . $mins . ' min ' . $secs . ' s. Changes to this demo are reverted to the saved baseline.';
    }
    return '<p class="demo-reset-note">' . e($text) . '</p>';
}

function demo_quote_ident(string $name): string
{
    return '`' . str_replace('`', '', $name) . '`';
}

function demo_capture_snapshot(): array
{
    $tables = [];
    foreach (demo_reset_tables() as $name) {
        $table = t($name);
        $rows = db()->query('SELECT * FROM ' . $table)->fetchAll(PDO::FETCH_ASSOC);
        $tables[$name] = $rows;
    }
    $files = [];
    $upload = APP_ROOT . '/uploads';
    if (is_dir($upload)) {
        foreach (scandir($upload) ?: [] as $f) {
            if ($f === '.' || $f === '..') { continue; }
            $full = $upload . '/' . $f;
            if (!is_file($full)) { continue; }
            $files[$f] = base64_encode((string)file_get_contents($full));
        }
    }
    $owner = db()->query('SELECT id, email, pass_hash FROM ' . t('admins') . ' ORDER BY id ASC LIMIT 1')->fetch(PDO::FETCH_ASSOC) ?: [];
    return [
        'created_at' => time(),
        'owner_admin_id' => (int)($owner['id'] ?? 0),
        'owner_email' => strtolower((string)($owner['email'] ?? '')),
        'owner_pass_hash' => (string)($owner['pass_hash'] ?? ''),
        'tables' => $tables,
        'uploads' => $files,
    ];
}

function demo_save_baseline(): bool
{
    demo_anonymize_live_personal_data();
    $snap = demo_capture_snapshot();
    $snap['tables'] = demo_anonymize_tables($snap['tables']);
    if ((int)$snap['owner_admin_id'] <= 0 || $snap['owner_email'] === '') { return false; }
    $dir = demo_storage_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) { return false; }
    $tmp = demo_snapshot_path() . '.tmp';
    if (file_put_contents($tmp, json_encode($snap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) { return false; }
    if (!@rename($tmp, demo_snapshot_path())) { return false; }
    $state = demo_state();
    $state['owner_admin_id'] = $snap['owner_admin_id'];
    $state['owner_email'] = $snap['owner_email'];
    $state['owner_pass_hash'] = $snap['owner_pass_hash'];
    $state['baseline_created_at'] = $snap['created_at'];
    $state['first_change_at'] = null;
    demo_state_write($state);
    return true;
}

function demo_restore_baseline(): bool
{
    $raw = @file_get_contents(demo_snapshot_path());
    $snap = is_string($raw) ? json_decode($raw, true) : null;
    if (!is_array($snap) || !isset($snap['tables']) || !is_array($snap['tables'])) { return false; }

    $GLOBALS['demo_reset_busy'] = true;
    $pdo = db();
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    try {
        foreach (demo_reset_tables() as $name) {
            $table = t($name);
            $pdo->exec('DELETE FROM ' . $table);
            $rows = $snap['tables'][$name] ?? [];
            if (!is_array($rows) || $rows === []) { continue; }
            $cols = array_keys($rows[0]);
            $colSql = implode(', ', array_map('demo_quote_ident', $cols));
            $placeholders = implode(', ', array_fill(0, count($cols), '?'));
            $st = $pdo->prepare('INSERT INTO ' . $table . ' (' . $colSql . ') VALUES (' . $placeholders . ')');
            foreach ($rows as $row) {
                $vals = [];
                foreach ($cols as $c) { $vals[] = $row[$c]; }
                $st->execute($vals);
            }
        }
        demo_ensure_owner($snap);
        demo_anonymize_live_personal_data();
        // v1.4: demo accounts, fleet, the demo client's bookings and the outbox come back to their seed state.
        if (function_exists('flow_reseed')) { flow_reseed(); }
    } finally {
        $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
        unset($GLOBALS['__settings']);
    }

    $upload = APP_ROOT . '/uploads';
    $keep = is_array($snap['uploads'] ?? null) ? $snap['uploads'] : [];
    if (is_dir($upload)) {
        foreach (scandir($upload) ?: [] as $f) {
            if ($f === '.' || $f === '..') { continue; }
            if (!array_key_exists($f, $keep) && is_file($upload . '/' . $f)) { @unlink($upload . '/' . $f); }
        }
    }
    foreach ($keep as $f => $b64) {
        $f = basename((string)$f);
        if ($f === '' || $f === '.' || $f === '..') { continue; }
        @file_put_contents($upload . '/' . $f, base64_decode((string)$b64, true) ?: '');
    }

    $state = demo_state();
    $state['first_change_at'] = null;
    $state['last_reset_at'] = time();
    demo_state_write($state);
    $GLOBALS['demo_reset_busy'] = false;
    return true;
}

function demo_ensure_owner(array $snap): void
{
    $id = (int)($snap['owner_admin_id'] ?? 0);
    $email = (string)($snap['owner_email'] ?? '');
    $hash = (string)($snap['owner_pass_hash'] ?? '');
    if ($id <= 0 || $email === '' || $hash === '') { return; }
    $row = db()->prepare('SELECT id FROM ' . t('admins') . ' WHERE id = ?');
    $row->execute([$id]);
    if ($row->fetch()) {
        $up = db()->prepare('UPDATE ' . t('admins') . ' SET email = ?, pass_hash = ? WHERE id = ?');
        $up->execute([$email, $hash, $id]);
        return;
    }
    $ins = db()->prepare('INSERT INTO ' . t('admins') . ' (id, email, pass_hash, created_at) VALUES (?, ?, ?, NOW())');
    $ins->execute([$id, $email, $hash]);
}

/** Lazy check: restore when 30 minutes have passed since the first change. */
function demo_reset_tick(): void
{
    if (!demo_baseline_exists()) { return; }
    $left = demo_seconds_until_reset();
    if ($left === null || $left > 0) { return; }
    $lock = @fopen(demo_lock_path(), 'c');
    if ($lock === false) { return; }
    if (!flock($lock, LOCK_EX | LOCK_NB)) { fclose($lock); return; }
    $left = demo_seconds_until_reset();
    if ($left !== null && $left <= 0) {
        demo_restore_baseline();
    }
    flock($lock, LOCK_UN);
    fclose($lock);
}

/**
 * Demo mail rule: only the owner admin e-mail (saved with the baseline) may receive mail.
 * Any other recipient is written to storage/demo-baseline/blocked-mail.log and is not sent.
 */
function demo_mail_allowed(string $to): bool
{
    $owner = demo_owner_email();
    if ($owner === '') {
        try {
            $owner = strtolower((string)db()->query('SELECT email FROM ' . t('admins') . ' ORDER BY id ASC LIMIT 1')->fetchColumn());
        } catch (Throwable $e) {
            $owner = '';
        }
    }
    if ($owner === '') { return false; }
    return strtolower(trim($to)) === $owner;
}

function demo_log_blocked_mail(string $to, string $subject): void
{
    // Do not record the recipient address or the subject (may contain personal data).
    $line = date('c') . "\tblocked\n";
    @file_put_contents(demo_storage_dir() . '/blocked-mail.log', $line, FILE_APPEND | LOCK_EX);
}

/** Replace visitor personal data in a snapshot with placeholders. Owner admin credentials stay. */
function demo_anonymize_tables(array $tables): array
{
    foreach ($tables['bookings'] ?? [] as $i => $row) {
        if (!empty($row['client_id']) || !empty($row['is_seed'])) { continue; } // fictitious demo-client bookings, re-seeded anyway
        $tables['bookings'][$i]['name'] = 'Demo visitor';
        $tables['bookings'][$i]['email'] = 'demo@example.invalid';
        $tables['bookings'][$i]['phone'] = '';
        $tables['bookings'][$i]['pickup'] = 'Demo pick-up';
        $tables['bookings'][$i]['dropoff'] = 'Demo drop-off';
        $tables['bookings'][$i]['flight'] = '';
        $tables['bookings'][$i]['notes'] = '';
        $tables['bookings'][$i]['admin_note'] = '';
        $tables['bookings'][$i]['ip_hash'] = '';
    }
    foreach ($tables['contacts'] ?? [] as $i => $row) {
        $tables['contacts'][$i]['name'] = 'Demo visitor';
        $tables['contacts'][$i]['email'] = 'demo@example.invalid';
        $tables['contacts'][$i]['phone'] = '';
        $tables['contacts'][$i]['message'] = 'Demo message. Personal details were not stored.';
        $tables['contacts'][$i]['ip_hash'] = '';
    }
    foreach ($tables['subscribers'] ?? [] as $i => $row) {
        $tables['subscribers'][$i]['email'] = 'demo-subscriber-' . (int)($row['id'] ?? $i) . '@example.invalid';
        $tables['subscribers'][$i]['ip_hash'] = '';
    }
    foreach ($tables['campaign_recipients'] ?? [] as $i => $row) {
        $tables['campaign_recipients'][$i]['email'] = 'demo-subscriber-' . (int)($row['subscriber_id'] ?? $i) . '@example.invalid';
    }
    foreach ($tables['rate_events'] ?? [] as $i => $row) {
        $tables['rate_events'][$i]['ip_hash'] = '';
    }
    return $tables;
}


function demo_anonymize_live_personal_data(): void
{
    $pdo = db();
    $pdo->exec('UPDATE ' . t('bookings') . " SET name = 'Demo visitor', email = 'demo@example.invalid', phone = '', pickup = 'Demo pick-up', dropoff = 'Demo drop-off', flight = '', notes = '', admin_note = '', ip_hash = ''" . (demo_bookings_have_client_col() ? ' WHERE client_id IS NULL AND is_seed = 0' : ''));
    $pdo->exec('UPDATE ' . t('contacts') . " SET name = 'Demo visitor', email = 'demo@example.invalid', phone = '', message = 'Demo message. Personal details were not stored.', ip_hash = ''");
    $pdo->exec('UPDATE ' . t('subscribers') . " SET email = CONCAT('demo-subscriber-', id, '@example.invalid'), ip_hash = ''");
    $pdo->exec('UPDATE ' . t('campaign_recipients') . " SET email = CONCAT('demo-subscriber-', subscriber_id, '@example.invalid')");
    $pdo->exec('UPDATE ' . t('rate_events') . " SET ip_hash = ''");
}

/* ---------------- Baseline password ----------------
 * A separate password guards everything that can change what a reset restores: saving the baseline,
 * changing the baseline password, and (once it exists) changing the owner's sign-in e-mail/password
 * and the e-mail (SMTP) settings. Only a password_hash lives in storage/demo-baseline/baseline-password.hash
 * (web-blocked, not in the database, not part of a snapshot, so a reset never touches it).
 * Wrong attempts are limited per session and globally (no IP address is stored).
 */
const DEMO_BP_MIN_LEN = 12;
const DEMO_BP_WINDOW = 900;      // seconds
const DEMO_BP_SESSION_MAX = 5;   // wrong tries per session per window
const DEMO_BP_GLOBAL_MAX = 12;   // wrong tries for the whole site per window

function demo_bp_path(): string { return demo_storage_dir() . '/baseline-password.hash'; }
function demo_bp_throttle_path(): string { return demo_storage_dir() . '/bp-throttle.json'; }

function demo_bp_exists(): bool
{
    if (!DEMO_MODE) { return false; }
    $h = @file_get_contents(demo_bp_path());
    return is_string($h) && trim($h) !== '';
}

/** True when the demo guard is active: owner-only screens and the password checks apply. */
function demo_protected(): bool
{
    return demo_bp_exists() || demo_baseline_exists();
}

/** The admin who may manage the baseline: the saved owner, or the first admin before any baseline exists. */
function demo_can_manage_baseline(): bool
{
    $sid = (int)($_SESSION['admin_id'] ?? 0);
    if ($sid <= 0) { return false; }
    $ownerId = (int)(demo_state()['owner_admin_id'] ?? 0);
    if ($ownerId > 0) { return $sid === $ownerId; }
    $first = (int)db()->query('SELECT id FROM ' . t('admins') . ' ORDER BY id ASC LIMIT 1')->fetchColumn();
    return $first > 0 && $sid === $first;
}

function demo_bp_global_fails(): array
{
    $raw = @file_get_contents(demo_bp_throttle_path());
    $arr = is_string($raw) ? json_decode($raw, true) : null;
    $now = time();
    return array_values(array_filter(is_array($arr) ? $arr : [], fn($x) => is_int($x) && $x > $now - DEMO_BP_WINDOW));
}

/** Seconds left on a lockout, or 0 when attempts are allowed. */
function demo_bp_locked_for(): int
{
    start_session();
    $now = time();
    $left = 0;
    $s = array_values(array_filter((array)($_SESSION['bp_fail'] ?? []), fn($x) => is_int($x) && $x > $now - DEMO_BP_WINDOW));
    if (count($s) >= DEMO_BP_SESSION_MAX) { $left = max($left, max($s) + DEMO_BP_WINDOW - $now); }
    $g = demo_bp_global_fails();
    if (count($g) >= DEMO_BP_GLOBAL_MAX) { $left = max($left, max($g) + DEMO_BP_WINDOW - $now); }
    return $left;
}

function demo_bp_note_fail(): void
{
    start_session();
    $now = time();
    $s = array_values(array_filter((array)($_SESSION['bp_fail'] ?? []), fn($x) => is_int($x) && $x > $now - DEMO_BP_WINDOW));
    $s[] = $now;
    $_SESSION['bp_fail'] = $s;
    $g = demo_bp_global_fails();
    $g[] = $now;
    $dir = demo_storage_dir();
    if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
    @file_put_contents(demo_bp_throttle_path(), json_encode($g), LOCK_EX);
}

/**
 * Check a submitted baseline password. Returns null when correct, otherwise an error message.
 * A wrong or missing password changes nothing.
 */
function demo_bp_check(string $pw): ?string
{
    if (!demo_bp_exists()) { return 'No baseline password is set yet.'; }
    $left = demo_bp_locked_for();
    if ($left > 0) { return 'Too many wrong attempts. Try again in ' . (int)ceil($left / 60) . ' minute(s).'; }
    $hash = trim((string)@file_get_contents(demo_bp_path()));
    if ($pw === '' || !password_verify($pw, $hash)) {
        demo_bp_note_fail();
        return 'The baseline password is wrong. Nothing was changed.';
    }
    start_session();
    unset($_SESSION['bp_fail']);
    return null;
}

function demo_bp_write(string $pw): bool
{
    $dir = demo_storage_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) { return false; }
    $tmp = demo_bp_path() . '.tmp';
    if (file_put_contents($tmp, password_hash($pw, PASSWORD_DEFAULT) . "\n", LOCK_EX) === false) { return false; }
    @chmod($tmp, 0640);
    return @rename($tmp, demo_bp_path());
}

/**
 * Guard for an admin POST. When the demo is protected, the baseline password must be correct.
 * On failure: flash the error and redirect, so nothing is saved. Does nothing on an unprotected install.
 */
function demo_bp_require(string $backUrl, string $field = 'baseline_password'): void
{
    if (!demo_protected()) { return; }
    if (!demo_bp_exists()) {
        flash('This demo is protected, but no baseline password is set. Ask the owner to set it under Demo baseline.', 'err');
        redirect($backUrl);
    }
    $err = demo_bp_check((string)($_POST[$field] ?? ''));
    if ($err !== null) { flash($err, 'err'); redirect($backUrl); }
}

/** Input row for the baseline password, shown on guarded forms. */
function demo_bp_field_html(): string
{
    if (!demo_protected()) { return ''; }
    return '<label>Baseline password (demo protection) <input type="password" name="baseline_password" autocomplete="off" required></label>';
}

function demo_bookings_have_client_col(): bool
{
    try { return (bool)db()->query('SHOW COLUMNS FROM ' . t('bookings') . " LIKE 'is_seed'")->fetch(); } catch (Throwable $e) { return false; }
}
