<?php
declare(strict_types=1);

/**
 * Demo client portal (/portal) and the public demo accounts page (/demo).
 * Basic on purpose: own bookings, statuses, a booking request on fixed routes,
 * cancel, simulated payment and simulated e-mails. No password or e-mail changes.
 */

function render_demo_accounts(): void
{
    page_head(['title' => 'Try the demo: admin and client accounts | ' . setting('company_name'), 'desc' => 'One-click sign-in to the admin (operator) area and the client portal of the transport booking script.', 'path' => 'demo']);
    ?>
    <section class="wrap section narrow">
      <h1>Try the demo</h1>
      <p>Two public demo accounts show what the admin (operator) menu and the client menu look like. All data is fictitious, every e-mail is only simulated, and the demo data resets daily (Datele demo se resetează zilnic).</p>
      <div class="grid2 demo-roles">
        <article class="card"><h2 class="h3">Admin (operator)</h2>
          <p>Booking requests with statuses (new, confirmed, driver assigned, in progress, completed, cancelled), driver and vehicle assignment, a simple fleet list, simulated messages (outbox), website pages, FAQ, gallery, menus, logo and colours.</p>
          <div class="demo-quick-wrap"><?= flow_quick_login_html('admin') ?></div></article>
        <article class="card"><h2 class="h3">Client</h2>
          <p>My bookings and their status, a new booking request on fixed demo routes, cancel a booking, pay online (simulated) and see the e-mails the client would receive.</p>
          <div class="demo-quick-wrap"><?= flow_quick_login_html('client') ?></div></article>
      </div>
      <p class="muted">The demo accounts cannot change their password or e-mail. The full version (driver app, automations, real payments, invoices, five languages) is shown in video recordings; see <a href="<?= e(url('full-version')) ?>">what the full version contains</a>.</p>
      <?= gdpr_notice_html() ?>
    </section>
    <?= free_download_card_html() ?>
    <?php
    page_foot();
}

function portal_head(string $title): void
{
    header('Cache-Control: no-store');
    page_head(['title' => $title . ' | Client portal', 'desc' => '', 'path' => 'portal', 'robots' => 'noindex, nofollow']);
}

function route_portal(string $path, string $method): void
{
    header('X-Robots-Tag: noindex, nofollow');
    if ($method === 'POST') { csrf_check(); }
    if ($path === 'portal/login' && $method === 'POST') { portal_login(); return; }
    if ($path === 'portal/logout' && $method === 'POST') { unset($_SESSION['client_id']); session_regenerate_id(true); flash('You are signed out.'); redirect(url('portal')); }
    $c = flow_current_client();
    if ($c === null) {
        if ($method === 'POST') { redirect(url('portal')); }
        portal_login_form();
        return;
    }
    if ($path === 'portal/new' && $method === 'POST') { portal_new_booking($c); return; }
    if (preg_match('~^portal/booking/(\d+)$~', $path, $m)) { portal_booking($c, (int)$m[1], $method); return; }
    if ($path === 'portal' || $path === 'portal/bookings') { portal_dashboard($c); return; }
    not_found();
}

function portal_login_form(string $error = ''): void
{
    portal_head('Sign in');
    ?>
    <section class="wrap section narrow">
      <h1>Client portal — sign in</h1>
      <?php if ($error !== ''): ?><div class="alert alert-err" role="alert"><?= e($error) ?></div><?php endif; ?>
      <form class="form" method="post" action="<?= e(url('portal/login')) ?>">
        <?= csrf_field() ?>
        <label>E-mail <input type="email" name="email" required maxlength="190" autocomplete="username"></label>
        <label>Password <input type="password" name="password" required autocomplete="current-password"></label>
        <button class="btn btn-accent" type="submit">Sign in</button>
      </form>
      <?= flow_quick_login_html('client') ?>
      <p class="muted small">Only the public demo client account exists. Registration and password changes are disabled in the demo.</p>
    </section>
    <?php
    page_foot();
}

function portal_login(): void
{
    if (!rate_ok('portal_login', 10, 900)) { portal_login_form('Too many attempts. Wait 15 minutes and try again.'); return; }
    $email = mb_strtolower(post('email', 190));
    $pass = (string)($_POST['password'] ?? '');
    $c = q('SELECT id, pass_hash FROM ' . t('clients') . ' WHERE email = ?', [$email])->fetch();
    if (!$c || !password_verify($pass, $c['pass_hash'])) { usleep(300000); portal_login_form('Wrong e-mail or password.'); return; }
    session_regenerate_id(true);
    $_SESSION['client_id'] = (int)$c['id'];
    redirect(url('portal'));
}

function portal_nav(array $c): string
{
    return '<div class="portal-bar"><span>Signed in as <strong>' . e($c['name']) . '</strong> (demo client)</span> '
        . '<a href="' . e(url('portal')) . '">My bookings</a> <a href="' . e(url('portal') . '#new') . '">New booking</a> <a href="' . e(url('portal') . '#notifications') . '">E-mails</a> '
        . '<form method="post" action="' . e(url('portal/logout')) . '" class="inline">' . csrf_field() . '<button class="linkbtn" type="submit">Sign out</button></form></div>';
}

function portal_dashboard(array $c): void
{
    $rows = q('SELECT * FROM ' . t('bookings') . ' WHERE client_id = ? ORDER BY pickup_date DESC, pickup_time DESC', [$c['id']])->fetchAll();
    $notes = q('SELECT * FROM ' . t('outbox') . " WHERE channel = 'email' AND recipient = ? ORDER BY created_at DESC, id DESC LIMIT 10", [$c['email']])->fetchAll();
    portal_head('My bookings');
    $today = date('Y-m-d');
    ?>
    <section class="wrap section">
      <?= portal_nav($c) ?>
      <h1>My bookings</h1>
      <div class="table-wrap"><table class="list cards2">
        <thead><tr><th>Pick-up</th><th>Ref</th><th>Route</th><th>Status</th><th>Price</th><th>Payment</th></tr></thead><tbody>
        <?php foreach ($rows as $b): ?>
          <tr><td><?= e($b['pickup_date']) ?> <?= e(substr($b['pickup_time'], 0, 5)) ?></td>
          <td><a href="<?= e(url('portal/booking/' . $b['id'])) ?>"><?= e($b['ref']) ?></a></td>
          <td><?= e($b['pickup']) ?> → <?= e($b['dropoff']) ?></td>
          <td><?= flow_status_badge((string)$b['status']) ?></td>
          <td><?= e($b['price'] ?: '—') ?></td><td><?= e($b['payment'] ?: '—') ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="6" class="muted">No bookings yet.</td></tr><?php endif; ?>
        </tbody></table></div>

      <h2 id="new">New booking request</h2>
      <p class="muted">Demo: choose one of the fixed demo routes, so no address or other personal data is typed.</p>
      <form class="form booking" method="post" action="<?= e(url('portal/new')) ?>">
        <?= csrf_field() ?>
        <label>Route <select name="route"><?php foreach (flow_routes() as $k => [$from, $to, $price]): ?><option value="<?= e($k) ?>"><?= e($from . ' → ' . $to . ' (from ' . $price . ')') ?></option><?php endforeach; ?></select></label>
        <div class="grid3">
          <label>Date <input type="date" name="pickup_date" required min="<?= $today ?>" value="<?= e(date('Y-m-d', strtotime('+2 days'))) ?>"></label>
          <label>Time <input type="time" name="pickup_time" required value="10:00"></label>
          <label>Passengers <input type="number" name="passengers" min="1" max="16" required value="2"></label>
        </div>
        <button class="btn btn-accent" type="submit">Send booking request</button>
      </form>

      <h2 id="notifications">E-mail notifications <small class="muted">(simulated — nothing is really sent)</small></h2>
      <ul class="outbox-list">
      <?php foreach ($notes as $n): ?>
        <li><small><?= e(substr($n['created_at'], 0, 16)) ?></small> <strong><?= e($n['subject']) ?></strong><br><span class="muted"><?= nl2br(e($n['body'])) ?></span></li>
      <?php endforeach; ?>
      <?php if (!$notes): ?><li class="muted">No notifications yet.</li><?php endif; ?>
      </ul>
      <p class="muted small">Demo account: the password and e-mail cannot be changed. Demo data resets daily (Datele demo se resetează zilnic).</p>
    </section>
    <?php
    page_foot();
}

function portal_new_booking(array $c): void
{
    $routes = flow_routes();
    $key = post('route', 40);
    $date = post('pickup_date', 10);
    $time = post('pickup_time', 5);
    $pax = max(1, min(16, (int)post('passengers', 3)));
    $errors = [];
    if (!isset($routes[$key])) { $errors[] = 'Choose a route.'; }
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date || $date < date('Y-m-d') || $date > date('Y-m-d', strtotime('+1 year'))) { $errors[] = 'Choose a date from today to one year ahead.'; }
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $time)) { $errors[] = 'Choose a time.'; }
    if (!rate_ok('portal_booking', 15, 3600)) { $errors[] = 'Too many requests. Try again later.'; }
    if ($errors) { flash(implode(' ', $errors), 'err'); redirect(url('portal') . '#new'); }
    [$from, $to] = $routes[$key];
    $ref = booking_ref();
    q('INSERT INTO ' . t('bookings') . ' (ref, name, email, phone, trip_type, pickup, dropoff, pickup_date, pickup_time, flight, passengers, luggage, notes, admin_note, mail_status, created_at, updated_at, status, client_id, price, payment, is_seed)'
        . " VALUES (?, ?, ?, ?, 'oneway', ?, ?, ?, ?, '', ?, ?, '', '', 'Demo: simulated e-mails only (see the outbox)', NOW(), NOW(), 'new', ?, '', '', 0)",
        [$ref, $c['name'], $c['email'], $c['phone'], $from, $to, $date, $time . ':00', $pax, min($pax, 16), $c['id']]);
    flow_outbox_add('email', $c['email'], 'We received your booking request ' . $ref, "Hello {$c['name']},\n\nThank you, we received your request $ref.\n$from → $to\n$date $time\n\n(Demo: simulated, not sent.)", $ref);
    flow_outbox_add('email', FLOW_ADMIN_EMAIL, 'New booking request ' . $ref, "New request from the demo client.\n$from → $to\n$date $time, $pax passenger(s).\n\n(Demo: simulated, not sent.)", $ref);
    flash("Booking request $ref sent. The operator sees it as “New” in the demo admin. Notifications are simulated.");
    redirect(url('portal'));
}

function portal_booking(array $c, int $id, string $method): void
{
    $b = q('SELECT * FROM ' . t('bookings') . ' WHERE id = ? AND client_id = ?', [$id, $c['id']])->fetch();
    if (!$b) { not_found(); }
    if ($method === 'POST') {
        $do = post('do', 20);
        if ($do === 'cancel' && in_array($b['status'], ['new', 'confirmed'], true)) {
            q('UPDATE ' . t('bookings') . " SET status = 'cancelled', updated_at = NOW() WHERE id = ?", [$id]);
            $b['status'] = 'cancelled';
            flow_notify_status($b, 'cancelled');
            flow_outbox_add('email', FLOW_ADMIN_EMAIL, 'Booking ' . $b['ref'] . ' cancelled by the client', 'The demo client cancelled ' . $b['ref'] . ".\n\n(Demo: simulated, not sent.)", (string)$b['ref']);
            flash('Booking ' . $b['ref'] . ' cancelled.');
        } elseif ($do === 'pay' && in_array($b['status'], ['confirmed', 'assigned'], true) && $b['payment'] === '' && $b['price'] !== '') {
            q('UPDATE ' . t('bookings') . " SET payment = 'paid (simulated)', updated_at = NOW() WHERE id = ?", [$id]);
            flow_outbox_add('email', $c['email'], 'Payment receipt for ' . $b['ref'], 'We received your payment of ' . $b['price'] . ' for ' . $b['ref'] . ".\n\n(Demo: simulated payment — no card was charged and nothing was sent.)", (string)$b['ref']);
            flash('Payment simulated: no card was charged.');
        } else {
            flash('This action is not available for this booking.', 'err');
        }
        redirect(url('portal/booking/' . $id));
    }
    $drv = $b['driver_id'] ? q('SELECT name, phone FROM ' . t('drivers') . ' WHERE id = ?', [$b['driver_id']])->fetch() : null;
    $veh = $b['vehicle_id'] ? q('SELECT name, plate FROM ' . t('vehicles') . ' WHERE id = ?', [$b['vehicle_id']])->fetch() : null;
    $msgs = q('SELECT * FROM ' . t('outbox') . " WHERE channel = 'email' AND booking_ref = ? AND recipient = ? ORDER BY created_at, id", [$b['ref'], $c['email']])->fetchAll();
    portal_head('Booking ' . $b['ref']);
    $row = fn($l, $v) => '<tr><th>' . e($l) . '</th><td>' . $v . '</td></tr>';
    ?>
    <section class="wrap section narrow">
      <?= portal_nav($c) ?>
      <p><a href="<?= e(url('portal')) ?>">← My bookings</a></p>
      <h1>Booking <?= e($b['ref']) ?> <?= flow_status_badge((string)$b['status']) ?></h1>
      <table class="kv">
        <?= $row('From', e($b['pickup'])) ?><?= $row('To', e($b['dropoff'])) ?>
        <?= $row('Pick-up', e($b['pickup_date'] . ' ' . substr($b['pickup_time'], 0, 5))) ?>
        <?= $row('Passengers', (string)(int)$b['passengers']) ?>
        <?= $row('Price', e($b['price'] ?: 'to be confirmed by the operator')) ?>
        <?= $row('Payment', e($b['payment'] ?: '—')) ?>
        <?= $row('Driver', $drv ? e($drv['name'] . ' · ' . $drv['phone']) : '—') ?>
        <?= $row('Vehicle', $veh ? e($veh['name'] . ' · ' . $veh['plate']) : '—') ?>
      </table>
      <div class="cta">
      <?php if (in_array($b['status'], ['confirmed', 'assigned'], true) && $b['payment'] === '' && $b['price'] !== ''): ?>
        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="do" value="pay"><button class="btn btn-accent" type="submit">Pay <?= e($b['price']) ?> (simulated)</button></form>
      <?php endif; ?>
      <?php if (in_array($b['status'], ['new', 'confirmed'], true)): ?>
        <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="do" value="cancel"><button class="btn" type="submit">Cancel booking</button></form>
      <?php endif; ?>
      </div>
      <h2>E-mails for this booking <small class="muted">(simulated)</small></h2>
      <ul class="outbox-list">
      <?php foreach ($msgs as $n): ?><li><small><?= e(substr($n['created_at'], 0, 16)) ?></small> <strong><?= e($n['subject']) ?></strong></li><?php endforeach; ?>
      <?php if (!$msgs): ?><li class="muted">None yet.</li><?php endif; ?>
      </ul>
    </section>
    <?php
    page_foot();
}
