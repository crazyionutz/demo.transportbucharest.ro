<?php
declare(strict_types=1);
if (!defined('APP_ROOT')) { http_response_code(403); exit; }

/* ---------------- Basics ---------------- */
function admin_url(string $a = 'bookings', array $q = []): string
{
    return base_path() . '/admin/?' . http_build_query(['a' => $a] + $q);
}
function require_admin(): void
{
    if (empty($_SESSION['admin_id'])) { redirect(admin_url('login')); }
    // The account may have been removed or re-created by a demo reset: sign out instead of trusting a stale id.
    if (!q('SELECT 1 FROM ' . t('admins') . ' WHERE id = ?', [(int)$_SESSION['admin_id']])->fetchColumn()) { session_destroy(); start_session(); flash('Please sign in again (the demo was reset).', 'err'); redirect(admin_url('login')); }
    if (time() - (int)($_SESSION['admin_seen'] ?? 0) > 7200) { session_destroy(); start_session(); flash('You were signed out after 2 hours of inactivity.', 'err'); redirect(admin_url('login')); }
    $_SESSION['admin_seen'] = time();
}
function admin_head(string $title, string $active = ''): void
{
    $nav = [
        'Bookings' => [['bookings', 'Booking requests'], ['fleet', 'Vehicles & drivers'], ['outbox', 'Demo outbox & reset'], ['messages', 'Contact messages']],
        'Website' => [['pages', 'Pages & SEO'], ['faqs', 'FAQ'], ['gallery', 'Gallery'], ['menus', 'Menus & footer']],
        'Settings' => [['settings', 'Company & contact'], ['theme', 'Logo & colours'], ['email', 'E-mail (SMTP)'], ['subscribers', 'Newsletter'], ['account', 'My account'], ['demo-baseline', 'Demo baseline']],
    ];
    if (!DEMO_MODE) {
        foreach ($nav['Bookings'] as $i => $it) { if ($it[0] === 'outbox') { unset($nav['Bookings'][$i]); } }
        foreach ($nav['Settings'] as $i => $it) { if ($it[0] === 'demo-baseline') { unset($nav['Settings'][$i]); } }
    }
    if (demo_protected() && !demo_can_manage_baseline()) {
        // Demo protection: other admins neither see nor open the SMTP and baseline screens.
        foreach ($nav['Settings'] as $i => $it) { if (in_array($it[0], ['email', 'demo-baseline'], true)) { unset($nav['Settings'][$i]); } }
    }
    if (flow_is_demo_admin()) {
        // Public demo admin: no password, e-mail, SMTP or demo-baseline screens.
        foreach ($nav['Settings'] as $i => $it) { if (in_array($it[0], flow_blocked_for_demo_admin(), true)) { unset($nav['Settings'][$i]); } }
    }
    $newB = (int)q('SELECT COUNT(*) FROM ' . t('bookings') . ' WHERE created_at >= DATE_SUB(NOW(), INTERVAL 2 DAY)')->fetchColumn();
    $newM = (int)q('SELECT COUNT(*) FROM ' . t('contacts') . ' WHERE is_read = 0')->fetchColumn();
    $badge = ['bookings' => $newB, 'messages' => $newM];
    ?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> · Admin</title>
<?= favicon_links_html() ?><link rel="stylesheet" href="<?= e(asset('assets/admin.css')) ?>"></head>
<body class="admin">
<header class="a-top"><a class="a-brand" href="<?= e(admin_url()) ?>"><?= e(setting('company_name')) ?> · Admin</a>
<button type="button" class="a-menu-btn" aria-expanded="false" aria-controls="a-nav">☰ Menu</button>
<span class="a-top-right"><a href="<?= e(url('')) ?>" target="_blank" rel="noopener">View website ↗</a>
<form method="post" action="<?= e(admin_url('logout')) ?>" class="inline"><?= csrf_field() ?><button class="link" type="submit">Sign out</button></form></span></header>
<div class="a-layout">
<nav class="a-nav" id="a-nav" aria-label="Admin">
<?php foreach ($nav as $group => $items): ?>
  <p class="a-nav-h"><?= e($group) ?></p>
  <?php foreach ($items as [$key, $label]): ?>
  <a href="<?= e(admin_url($key)) ?>"<?= $active === $key ? ' class="on"' : '' ?>><?= e($label) ?><?php if (!empty($badge[$key])): ?> <span class="badge"><?= (int)$badge[$key] ?></span><?php endif; ?></a>
  <?php endforeach; ?>
<?php endforeach; ?>
</nav>
<main class="a-main">
<h1><?= e($title) ?></h1>
<?= flashes() ?>
<?php
}
function admin_foot(): void
{
    ?></main></div>
<footer class="a-foot"><?= DEMO_MODE ? 'Transport Booking Demo' : 'Transport Booking Basic (free)' ?> v<?= e(APP_VERSION) ?> · <?= DEMO_MODE ? '<a href="https://transportbucharest.ro" target="_blank" rel="noopener">transportbucharest.ro</a> – Licensed demo' : powered_by_html() ?>
<?= footer_copyright_html() ?>
<?= free_footer_link_html() ?><?= demo_notice_html() ?><?= demo_reset_notice_html() ?><?= flow_daily_note_html() ?><?= gdpr_notice_html() ?>
</footer>
<script src="<?= e(asset('assets/admin.js')) ?>" defer></script>
</body></html><?php
}
function confirm_btn(string $label, string $action, array $hidden, string $question, string $class = 'btn-danger'): string
{
    $h = '<form method="post" action="' . e($action) . '" class="inline" data-confirm="' . e($question) . '">' . csrf_field();
    foreach ($hidden as $k => $v) { $h .= '<input type="hidden" name="' . e($k) . '" value="' . e((string)$v) . '">'; }
    return $h . '<button class="btn btn-sm ' . e($class) . '" type="submit">' . e($label) . '</button></form>';
}

/* ---------------- Login ---------------- */
function show_login(string $error = ''): void
{
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow">
<title>Sign in · Admin</title><?= favicon_links_html() ?><link rel="stylesheet" href="<?= e(asset('assets/admin.css')) ?>"></head>
<body class="admin login"><main class="login-box">
<h1>Admin sign in</h1>
<p class="muted"><?= e(setting('company_name')) ?></p>
<?= flashes() ?>
<?php if ($error !== ''): ?><div class="alert alert-err"><?= e($error) ?></div><?php endif; ?>
<form method="post" action="<?= e(admin_url('login')) ?>" class="aform">
<?= csrf_field() ?>
<label>E-mail <input type="email" name="email" id="login-email" required autocomplete="username" autofocus></label>
<label>Password <input type="password" name="password" id="login-password" required autocomplete="current-password"></label>
<button class="btn" type="submit">Sign in</button>
</form>
<?= DEMO_MODE ? flow_quick_login_html('admin') : '' ?>
<p class="muted small">Forgot the password? See the guide, section “I forgot my admin password”.</p>
</main>
<footer class="a-foot login-foot"><?= footer_copyright_html() ?><?= DEMO_MODE ? '' : '<p>' . powered_by_html() . '</p>' ?><?= free_footer_link_html() ?><?= demo_notice_html() ?><?= demo_reset_notice_html() ?><?= gdpr_notice_html() ?></footer>
</body></html><?php
}
function do_login(): void
{
    csrf_check();
    if (!rate_ok('login', 8, 900)) { show_login('Too many attempts. Wait 15 minutes and try again.'); return; }
    $email = mb_strtolower(post('email', 190));
    $pass = (string)($_POST['password'] ?? '');
    $u = q('SELECT id, pass_hash FROM ' . t('admins') . ' WHERE email = ?', [$email])->fetch();
    if (!$u || !password_verify($pass, $u['pass_hash'])) { usleep(400000); show_login('Wrong e-mail or password.'); return; }
    if (password_needs_rehash($u['pass_hash'], PASSWORD_DEFAULT)) { q('UPDATE ' . t('admins') . ' SET pass_hash = ? WHERE id = ?', [password_hash($pass, PASSWORD_DEFAULT), $u['id']]); }
    session_regenerate_id(true);
    $_SESSION['admin_id'] = (int)$u['id'];
    $_SESSION['is_demo_admin'] = $email === FLOW_ADMIN_EMAIL;
    $_SESSION['admin_seen'] = time();
    q('UPDATE ' . t('admins') . ' SET last_login = NOW() WHERE id = ?', [$u['id']]);
    redirect(admin_url());
}

/* ---------------- Bookings ---------------- */
function sec_bookings(bool $isPost): void
{
    $when = $_GET['when'] ?? 'new';
    $s = trim((string)($_GET['s'] ?? ''));
    $where = []; $p = [];
    if ($when === 'upcoming') { $where[] = 'pickup_date >= CURDATE()'; }
    elseif ($when === 'past') { $where[] = 'pickup_date < CURDATE()'; }
    if ($s !== '') { $where[] = '(ref LIKE ? OR name LIKE ? OR email LIKE ? OR phone LIKE ? OR pickup LIKE ? OR dropoff LIKE ?)'; array_push($p, ...array_fill(0, 6, '%' . $s . '%')); }
    $st = (string)($_GET['status'] ?? '');
    if (isset(flow_statuses()[$st])) { $where[] = 'status = ?'; $p[] = $st; } else { $st = ''; }
    $order = $when === 'past' ? 'pickup_date DESC, pickup_time DESC' : ($when === 'upcoming' ? 'pickup_date, pickup_time' : 'id DESC');
    $rows = q('SELECT * FROM ' . t('bookings') . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY $order LIMIT 300", $p)->fetchAll();
    admin_head('Booking requests', 'bookings');
    ?>
    <form class="filters" method="get"><input type="hidden" name="a" value="bookings">
      <select name="when"><?php foreach (['new' => 'Newest first', 'upcoming' => 'Upcoming trips', 'past' => 'Past trips'] as $k => $l): ?><option value="<?= $k ?>"<?= $when === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
      <select name="status"><option value="">All statuses</option><?php foreach (flow_statuses() as $k => $l): ?><option value="<?= e($k) ?>"<?= $st === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select>
      <input type="search" name="s" value="<?= e($s) ?>" placeholder="Search name, e-mail, ref…">
      <button class="btn btn-sm" type="submit">Filter</button>
    </form>
    <div class="table-wrap"><table class="list cards2">
      <thead><tr><th>Received</th><th>Pick-up</th><th>Ref</th><th>Customer</th><th>Route</th><th>Pax</th><th>Status</th></tr></thead><tbody>
      <?php foreach ($rows as $b): ?>
        <tr><td><?= e(substr($b['created_at'], 0, 16)) ?></td>
        <td><strong><?= e($b['pickup_date']) ?></strong> <?= e(substr($b['pickup_time'], 0, 5)) ?><?= $b['trip_type'] === 'return' ? '<br><small>Return ' . e((string)$b['return_date']) . ' ' . e(substr((string)$b['return_time'], 0, 5)) . '</small>' : '' ?></td>
        <td><a href="<?= e(admin_url('booking', ['id' => $b['id']])) ?>"><?= e($b['ref']) ?></a></td>
        <td><?= e($b['name']) ?><br><small><?= e($b['phone']) ?></small></td>
        <td><?= e($b['pickup']) ?> → <?= e($b['dropoff']) ?><?= $b['flight'] !== '' ? '<br><small>Flight ' . e($b['flight']) . '</small>' : '' ?></td>
        <td><?= (int)$b['passengers'] ?></td><td><?= flow_status_badge((string)($b['status'] ?? 'new')) ?><?= !empty($b['client_id']) ? '<br><small>demo client</small>' : '' ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="7" class="muted">No booking requests match this filter.</td></tr><?php endif; ?>
      </tbody></table></div>
    <?php
    admin_foot();
}

function sec_booking(bool $isPost): void
{
    $id = (int)($_GET['id'] ?? 0);
    $b = q('SELECT * FROM ' . t('bookings') . ' WHERE id = ?', [$id])->fetch();
    if (!$b) { flash('Booking not found.', 'err'); redirect(admin_url()); }
    if ($isPost) {
        if (post('do') === 'flow') { flow_admin_booking_post($b); }
        if (post('do') === 'delete') { q('DELETE FROM ' . t('bookings') . ' WHERE id = ?', [$id]); flash('Booking ' . $b['ref'] . ' deleted.'); redirect(admin_url()); }
        // Demo / GDPR: private notes are not stored.
        flash('Demo: private notes are not saved, because this demo does not store personal data.', 'err');
        redirect(admin_url('booking', ['id' => $id]));
    }
    admin_head('Booking ' . $b['ref'], 'bookings');
    $row = fn($l, $v) => '<tr><th>' . e($l) . '</th><td>' . $v . '</td></tr>';
    ?>
    <p><a href="<?= e(admin_url()) ?>">← All booking requests</a></p>
    <div class="grid-2">
    <section class="panel"><h2>Trip</h2><table class="kv">
      <?= $row('Type', $b['trip_type'] === 'return' ? 'Return trip' : 'One way') ?>
      <?= $row('From', e($b['pickup'])) ?><?= $row('To', e($b['dropoff'])) ?>
      <?= $row('Pick-up', e($b['pickup_date'] . ' ' . substr($b['pickup_time'], 0, 5))) ?>
      <?php if ($b['trip_type'] === 'return'): ?><?= $row('Return', e($b['return_date'] . ' ' . substr((string)$b['return_time'], 0, 5))) ?><?php endif; ?>
      <?= $row('Flight', e($b['flight'] ?: '—')) ?>
      <?= $row('Passengers / suitcases', (int)$b['passengers'] . ' / ' . (int)$b['luggage']) ?>
      <?= $row('Notes', nl2br(e($b['notes'] ?: '—'))) ?>
    </table></section>
    <section class="panel"><h2>Customer</h2><table class="kv">
      <?= $row('Name', e($b['name'])) ?>
      <?= $row('E-mail', '<a href="mailto:' . e($b['email']) . '?subject=' . rawurlencode('Your booking ' . $b['ref']) . '">' . e($b['email']) . '</a>') ?>
      <?= $row('Phone', '<a href="tel:' . e(preg_replace('/[^\d+]/', '', $b['phone'])) . '">' . e($b['phone']) . '</a>') ?>
      <?= $row('Received', e($b['created_at'])) ?>
      <?= $row('Operator e-mail', e($b['mail_status'] ?: '—')) ?>
    </table></section>
    </div>
    <?= flow_admin_booking_panel($b) ?>
    <section class="panel"><h2>Private note</h2>
      <form method="post" class="aform">
        <?= csrf_field() ?>
        <label>Private note (only you see it) <textarea name="admin_note" rows="3"><?= e($b['admin_note']) ?></textarea></label>
        <button class="btn" type="submit">Save</button>
      </form>
      <p class="muted small">Contact the customer by e-mail or phone (links above).</p>
      <?= confirm_btn('Delete booking', admin_url('booking', ['id' => $id]), ['do' => 'delete'], 'Delete this booking for good?') ?>
    </section>
    <?php
    admin_foot();
}

function sec_messages(bool $isPost): void
{
    if ($isPost) {
        $id = (int)post('id');
        if (post('do') === 'delete') { q('DELETE FROM ' . t('contacts') . ' WHERE id = ?', [$id]); flash('Message deleted.'); }
        else { q('UPDATE ' . t('contacts') . ' SET is_read = 1 WHERE id = ?', [$id]); }
        redirect(admin_url('messages'));
    }
    $rows = q('SELECT * FROM ' . t('contacts') . ' ORDER BY id DESC LIMIT 300')->fetchAll();
    admin_head('Contact messages', 'messages');
    foreach ($rows as $m) {
        echo '<article class="panel msg' . ($m['is_read'] ? '' : ' unread') . '"><p><strong>' . e($m['name']) . '</strong> · <a href="mailto:' . e($m['email']) . '">' . e($m['email']) . '</a>' . ($m['phone'] !== '' ? ' · ' . e($m['phone']) : '') . ' · <span class="muted">' . e($m['created_at']) . '</span></p><p>' . nl2br(e($m['message'])) . '</p><p>';
        if (!$m['is_read']) { echo '<form method="post" class="inline">' . csrf_field() . '<input type="hidden" name="id" value="' . (int)$m['id'] . '"><button class="btn btn-sm btn-light">Mark as read</button></form> '; }
        echo confirm_btn('Delete', admin_url('messages'), ['id' => $m['id'], 'do' => 'delete'], 'Delete this message?') . '</p></article>';
    }
    if (!$rows) { echo '<p class="muted">No messages yet.</p>'; }
    admin_foot();
}

/* ---------------- Newsletter ---------------- */
function newsletter_batch_size(): int { return 5; }

function newsletter_send_chunk(int $campaignId): void
{
    @set_time_limit(60);
    $c = q('SELECT * FROM ' . t('campaigns') . ' WHERE id = ?', [$campaignId])->fetch();
    if (!$c || $c['status'] === 'done') { return; }
    if ($c['started_at'] === null) {
        q('UPDATE ' . t('campaigns') . ' SET started_at = NOW() WHERE id = ? AND started_at IS NULL', [$campaignId]);
    }
    $rows = q('SELECT r.id, r.subscriber_id, r.email FROM ' . t('campaign_recipients') . ' r WHERE r.campaign_id = ? AND r.status = ? ORDER BY r.id LIMIT ' . newsletter_batch_size(),
        [$campaignId, 'pending'])->fetchAll();
    foreach ($rows as $r) {
        $sub = q('SELECT id, email, status FROM ' . t('subscribers') . ' WHERE id = ?', [$r['subscriber_id']])->fetch();
        if (!$sub || $sub['status'] !== 'active') {
            q('UPDATE ' . t('campaign_recipients') . " SET status = 'skipped', error = 'Unsubscribed before send' WHERE id = ?", [$r['id']]);
            q('UPDATE ' . t('campaigns') . ' SET skip_count = skip_count + 1 WHERE id = ?', [$campaignId]);
            continue;
        }
        [$ok, $msg] = mail_newsletter($r['email'], $c['subject'], $c['body'], unsub_url((int)$sub['id'], $sub['email']));
        if ($ok) {
            q('UPDATE ' . t('campaign_recipients') . " SET status = 'sent', sent_at = NOW(), error = '' WHERE id = ?", [$r['id']]);
            q('UPDATE ' . t('campaigns') . ' SET sent_count = sent_count + 1 WHERE id = ?', [$campaignId]);
        } else {
            q('UPDATE ' . t('campaign_recipients') . " SET status = 'failed', error = ? WHERE id = ?", [mb_substr($msg, 0, 240), $r['id']]);
            q('UPDATE ' . t('campaigns') . ' SET fail_count = fail_count + 1 WHERE id = ?', [$campaignId]);
        }
        usleep(80000);
    }
    $left = (int)q('SELECT COUNT(*) FROM ' . t('campaign_recipients') . " WHERE campaign_id = ? AND status = 'pending'", [$campaignId])->fetchColumn();
    if ($left === 0) {
        q('UPDATE ' . t('campaigns') . " SET status = 'done', finished_at = NOW() WHERE id = ?", [$campaignId]);
    }
}

function sec_subscribers(bool $isPost): void
{
    if (($_GET['export'] ?? '') === 'csv') {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="newsletter-subscribers-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['email', 'status', 'subscribed_at', 'unsubscribed_at'], ',', '"', '');
        foreach (q('SELECT email, status, created_at, unsubscribed_at FROM ' . t('subscribers') . ' ORDER BY id')->fetchAll() as $r) {
            $em = preg_match('/^[=+\-@]/', $r['email']) ? "'" . $r['email'] : $r['email'];
            fputcsv($out, [$em, $r['status'], $r['created_at'], $r['unsubscribed_at'] ?? ''], ',', '"', '');
        }
        exit;
    }
    if ($isPost && post('do') === 'delete') {
        q('DELETE FROM ' . t('subscribers') . ' WHERE id = ?', [(int)post('id')]);
        flash('Subscriber removed.');
        redirect(admin_url('subscribers'));
    }
    $active = (int)q('SELECT COUNT(*) FROM ' . t('subscribers') . " WHERE status = 'active'")->fetchColumn();
    $subject = post('subject', 180);
    $body = post('body', 10000);
    if ($isPost && post('do') === 'test') {
        if ($subject === '' || trim($body) === '') { flash('Write a subject and a plain-text message first.', 'err'); redirect(admin_url('subscribers')); }
        $admin = q('SELECT email FROM ' . t('admins') . ' WHERE id = ?', [$_SESSION['admin_id'] ?? 0])->fetchColumn();
        $to = valid_email((string)$admin) ? (string)$admin : setting('notify_email', setting('company_email'));
        [$ok, $msg] = mail_newsletter_test($to, $subject, $body);
        flash($ok ? 'Test e-mail sent to ' . $to . '.' : 'Test failed: ' . $msg, $ok ? 'ok' : 'err');
        redirect(admin_url('subscribers'));
    }
    if ($isPost && post('do') === 'start') {
        if ($subject === '' || trim($body) === '') { flash('Write a subject and a plain-text message first.', 'err'); redirect(admin_url('subscribers')); }
        $busy = q('SELECT id FROM ' . t('campaigns') . " WHERE status = 'sending' ORDER BY id DESC LIMIT 1")->fetch();
        if ($busy) {
            flash('A campaign is already sending. Finish it (or wait) before starting another.', 'err');
            redirect(admin_url('campaign', ['id' => $busy['id']]));
        }
        $subs = q('SELECT id, email FROM ' . t('subscribers') . " WHERE status = 'active' ORDER BY id")->fetchAll();
        if (!$subs) { flash('There are no active subscribers to write to.', 'err'); redirect(admin_url('subscribers')); }
        q('INSERT INTO ' . t('campaigns') . " (subject, body, status, total, created_at) VALUES (?,?, 'sending', ?, NOW())", [$subject, $body, count($subs)]);
        $cid = (int)db()->lastInsertId();
        $ins = db()->prepare('INSERT INTO ' . t('campaign_recipients') . " (campaign_id, subscriber_id, email, status) VALUES (?,?,?, 'pending')");
        foreach ($subs as $s) { $ins->execute([$cid, $s['id'], $s['email']]); }
        demo_note_change();
        newsletter_send_chunk($cid);
        redirect(admin_url('campaign', ['id' => $cid]));
    }
    $rows = q('SELECT * FROM ' . t('subscribers') . ' ORDER BY id DESC')->fetchAll();
    $campaigns = q('SELECT * FROM ' . t('campaigns') . ' ORDER BY id DESC LIMIT 50')->fetchAll();
    admin_head('Newsletter', 'subscribers');
    ?>
    <section class="panel">
      <h2>Write a newsletter</h2>
      <p class="muted small">Plain text only — no HTML and no images. The message is sent through your SMTP settings, a few at a time so the page does not time out. Every message includes an unsubscribe link.</p>
      <form method="post" class="aform">
        <?= csrf_field() ?>
        <label>Subject <input name="subject" required maxlength="180" value="<?= e($subject) ?>"></label>
        <label>Message (plain text) <textarea name="body" required rows="8" maxlength="10000"><?= e($body) ?></textarea></label>
        <p>
          <button class="btn btn-light" type="submit" name="do" value="test">Send a test to my admin e-mail</button>
          <button class="btn" type="submit" name="do" value="start" data-confirm="Send this newsletter to <?= (int)$active ?> active subscriber(s)?">Send to all <?= (int)$active ?> active subscriber(s)</button>
        </p>
      </form>
    </section>
    <section class="panel">
      <h2>Campaigns</h2>
      <?php if (!$campaigns): ?><p class="muted">No campaigns yet.</p><?php else: ?>
      <div class="table-wrap"><table class="list"><thead><tr><th>Date</th><th>Subject</th><th>Progress</th><th>Status</th></tr></thead><tbody>
      <?php foreach ($campaigns as $c): ?>
        <tr><td><?= e($c['created_at']) ?></td>
        <td><a href="<?= e(admin_url('campaign', ['id' => $c['id']])) ?>"><?= e($c['subject']) ?></a></td>
        <td><?= (int)$c['sent_count'] ?> sent, <?= (int)$c['fail_count'] ?> failed, <?= (int)$c['skip_count'] ?> skipped / <?= (int)$c['total'] ?></td>
        <td><?= $c['status'] === 'done' ? 'Finished' : 'Sending…' ?></td></tr>
      <?php endforeach; ?>
      </tbody></table></div>
      <?php endif; ?>
    </section>
    <?php
    echo '<p>' . count($rows) . ' subscriber(s), ' . $active . ' active. <a class="btn btn-sm" href="' . e(admin_url('subscribers', ['export' => 'csv'])) . '">Download CSV (Excel)</a></p>';
    echo '<div class="table-wrap"><table class="list"><thead><tr><th>E-mail</th><th>Status</th><th>Subscribed</th><th></th></tr></thead><tbody>';
    foreach ($rows as $r) {
        echo '<tr><td>' . e($r['email']) . '</td><td>' . e($r['status'] === 'unsubscribed' ? 'Unsubscribed' : 'Active') . '</td><td>' . e($r['created_at']) . ($r['unsubscribed_at'] ? '<br><small>Unsubscribed ' . e($r['unsubscribed_at']) . '</small>' : '') . '</td><td>' . confirm_btn('Remove', admin_url('subscribers'), ['id' => $r['id'], 'do' => 'delete'], 'Remove this subscriber?') . '</td></tr>';
    }
    echo '</tbody></table></div>';
    admin_foot();
}

function sec_campaign(bool $isPost): void
{
    $id = (int)($_GET['id'] ?? 0);
    $c = q('SELECT * FROM ' . t('campaigns') . ' WHERE id = ?', [$id])->fetch();
    if (!$c) { flash('Campaign not found.', 'err'); redirect(admin_url('subscribers')); }
    if ($isPost && post('do') === 'continue' && $c['status'] === 'sending') {
        newsletter_send_chunk($id);
        redirect(admin_url('campaign', ['id' => $id]));
    }
    $c = q('SELECT * FROM ' . t('campaigns') . ' WHERE id = ?', [$id])->fetch();
    $recs = q('SELECT * FROM ' . t('campaign_recipients') . ' WHERE campaign_id = ? ORDER BY id', [$id])->fetchAll();
    admin_head('Campaign: ' . $c['subject'], 'subscribers');
    $done = $c['status'] === 'done';
    $progress = (int)$c['total'] > 0 ? (int)round(100 * ((int)$c['sent_count'] + (int)$c['fail_count'] + (int)$c['skip_count']) / (int)$c['total']) : 100;
    echo '<p><a href="' . e(admin_url('subscribers')) . '">← Newsletter</a></p>';
    echo '<section class="panel"><p><strong>' . (int)$c['sent_count'] . '</strong> sent, <strong>' . (int)$c['fail_count'] . '</strong> failed, <strong>' . (int)$c['skip_count'] . '</strong> skipped, of <strong>' . (int)$c['total'] . '</strong>.</p>';
    echo '<div class="bar"><span style="width:' . $progress . '%"></span></div>';
    if (!$done) {
        echo '<p>Sending is in progress. This page continues automatically, a few e-mails at a time, so the server does not time out.</p>';
        echo '<form method="post" id="nl-continue">' . csrf_field() . '<input type="hidden" name="do" value="continue"><button class="btn" type="submit">Continue sending</button></form>';
        echo '<script>document.getElementById("nl-continue").submit();</script>';
    } else {
        echo '<p><strong>Sending finished.</strong></p>';
    }
    echo '</section>';
    echo '<div class="table-wrap"><table class="list"><thead><tr><th>E-mail</th><th>Status</th><th>Time</th><th>Note</th></tr></thead><tbody>';
    foreach ($recs as $r) {
        echo '<tr><td>' . e($r['email']) . '</td><td>' . e($r['status']) . '</td><td>' . e($r['sent_at'] ?: '') . '</td><td>' . e($r['error']) . '</td></tr>';
    }
    echo '</tbody></table></div>';
    admin_foot();
}

/* ---------------- Pages ---------------- */
function page_public_path(array $p): string
{
    if ($p['slug'] === 'home') { return ''; }
    return $p['kind'] === 'transfer' ? 'airport-transfers/' . $p['slug'] : $p['slug'];
}
function sec_pages(bool $isPost): void
{
    $rows = q('SELECT id, slug, kind, title, meta_title, meta_desc, published FROM ' . t('pages') . " ORDER BY FIELD(kind, 'system', 'transfer', 'page'), sort, id")->fetchAll();
    admin_head('Pages & SEO', 'pages');
    ?>
    <p><a class="btn" href="<?= e(admin_url('page', ['new' => 'page'])) ?>">+ New page</a> <a class="btn" href="<?= e(admin_url('page', ['new' => 'transfer'])) ?>">+ New airport transfer page</a></p>
    <div class="table-wrap"><table class="list"><thead><tr><th>Page</th><th>Type</th><th>SEO title</th><th>Meta description</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $p): $tl = mb_strlen($p['meta_title']); $dl = mb_strlen($p['meta_desc']); ?>
      <tr><td><a href="<?= e(admin_url('page', ['id' => $p['id']])) ?>"><?= e($p['title']) ?></a><br><small class="muted">/<?= e(page_public_path($p)) ?></small><?= $p['published'] ? '' : ' <span class="st st-cancelled">Hidden</span>' ?></td>
      <td><?= e(['system' => 'Main page', 'transfer' => 'Transfer', 'page' => 'Page'][$p['kind']] ?? $p['kind']) ?></td>
      <td class="<?= $tl === 0 || $tl > 60 ? 'warn' : '' ?>"><?= $tl ?> chars</td>
      <td class="<?= $dl < 120 || $dl > 160 ? 'warn' : '' ?>"><?= $dl ?> chars</td>
      <td><a href="<?= e(url(page_public_path($p))) ?>" target="_blank" rel="noopener">View ↗</a></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
    <p class="muted small">Tip: keep SEO titles under 60 characters and meta descriptions between 120 and 160 characters. Cells in orange are outside that range.</p>
    <?php
    admin_foot();
}
function sec_page(bool $isPost): void
{
    $id = (int)($_GET['id'] ?? 0);
    $p = $id ? q('SELECT * FROM ' . t('pages') . ' WHERE id = ?', [$id])->fetch() : null;
    $newKind = in_array($_GET['new'] ?? '', ['page', 'transfer'], true) ? $_GET['new'] : 'page';
    if ($id && !$p) { flash('Page not found.', 'err'); redirect(admin_url('pages')); }
    if ($isPost) {
        if ($p && post('do') === 'delete') {
            if ($p['kind'] === 'system') { flash('Main pages cannot be deleted. You can hide them instead.', 'err'); redirect(admin_url('page', ['id' => $id])); }
            q('DELETE FROM ' . t('pages') . ' WHERE id = ?', [$id]); flash('Page deleted.'); redirect(admin_url('pages'));
        }
        $title = post('title', 200);
        $data = [
            'title' => $title, 'intro' => post('intro', 400), 'body' => sanitize_html((string)($_POST['body'] ?? '')),
            'meta_title' => post('meta_title', 200), 'meta_desc' => post('meta_desc', 300),
            'published' => post('published') === '1' ? 1 : 0, 'sort' => (int)post('sort', 6),
        ];
        if ($title === '') { flash('The page title is required.', 'err'); redirect($p ? admin_url('page', ['id' => $id]) : admin_url('page', ['new' => $newKind])); }
        if ($p && $p['kind'] === 'system') { $data['published'] = $p['slug'] === 'home' ? 1 : $data['published']; }
        if ($p) {
            $slug = $p['slug'];
            if ($p['kind'] !== 'system') {
                $want = slugify(post('slug', 120) ?: $title);
                $reserved = ['admin', 'assets', 'uploads', 'inc', 'book', 'contact', 'faq', 'gallery', 'reviews', 'newsletter', 'unsubscribe', 'full-version', 'airport-transfers', 'home', 'index', 'sitemap', 'robots'];
                if ($want !== $slug && !in_array($want, $reserved, true) && !q('SELECT 1 FROM ' . t('pages') . ' WHERE slug = ?', [$want])->fetch()) { $slug = $want; }
            }
            q('UPDATE ' . t('pages') . ' SET slug=?, title=?, intro=?, body=?, meta_title=?, meta_desc=?, published=?, sort=?, updated_at=NOW() WHERE id=?',
                [$slug, $data['title'], $data['intro'], $data['body'], $data['meta_title'], $data['meta_desc'], $data['published'], $data['sort'], $id]);
            flash('Page saved.');
            redirect(admin_url('page', ['id' => $id]));
        }
        $slug = slugify(post('slug', 120) ?: $title);
        $reserved = ['admin', 'assets', 'uploads', 'inc', 'book', 'contact', 'faq', 'gallery', 'reviews', 'newsletter', 'unsubscribe', 'full-version', 'airport-transfers', 'home', 'index', 'sitemap', 'robots'];
        $base = $slug; $n = 2;
        while (in_array($slug, $reserved, true) || q('SELECT 1 FROM ' . t('pages') . ' WHERE slug = ?', [$slug])->fetch()) { $slug = $base . '-' . $n++; }
        q('INSERT INTO ' . t('pages') . ' (slug, kind, title, intro, body, meta_title, meta_desc, sort, published, updated_at) VALUES (?,?,?,?,?,?,?,?,?,NOW())',
            [$slug, $newKind, $data['title'], $data['intro'], $data['body'], $data['meta_title'], $data['meta_desc'], $data['sort'], $data['published']]);
        $newId = (int)db()->lastInsertId();
        flash('Page created. Add it to the menu in Admin → Menus & footer if you want a link to it.');
        redirect(admin_url('page', ['id' => $newId]));
    }
    $p = $p ?: ['slug' => '', 'kind' => $newKind, 'title' => '', 'intro' => '', 'body' => '', 'meta_title' => '', 'meta_desc' => '', 'published' => 1, 'sort' => 50];
    admin_head($id ? 'Edit page: ' . $p['title'] : ($newKind === 'transfer' ? 'New airport transfer page' : 'New page'), 'pages');
    $system = $p['kind'] === 'system';
    ?>
    <p><a href="<?= e(admin_url('pages')) ?>">← All pages</a><?php if ($id): ?> · <a href="<?= e(url(page_public_path($p))) ?>" target="_blank" rel="noopener">View on website ↗</a><?php endif; ?></p>
    <form method="post" class="aform">
      <?= csrf_field() ?>
      <label>Page title (the big heading, H1) <input name="title" required maxlength="200" value="<?= e($p['title']) ?>"></label>
      <?php if (!$system): ?><label>Web address (slug) <input name="slug" maxlength="120" value="<?= e($p['slug']) ?>" placeholder="leave empty to create it from the title"><small class="muted">Only letters, numbers and dashes. <?= $p['kind'] === 'transfer' ? 'Address: /airport-transfers/your-slug' : 'Address: /your-slug' ?></small></label><?php endif; ?>
      <label>Short introduction (under the heading) <textarea name="intro" rows="2" maxlength="400"><?= e($p['intro']) ?></textarea></label>
      <label>Page content</label>
      <div class="editor">
        <div class="toolbar" role="toolbar" aria-label="Formatting">
          <button type="button" data-wrap="h2">Heading</button><button type="button" data-wrap="h3">Subheading</button><button type="button" data-wrap="p">Paragraph</button>
          <button type="button" data-wrap="strong"><b>B</b></button><button type="button" data-wrap="em"><i>I</i></button>
          <button type="button" data-list="ul">• List</button><button type="button" data-list="ol">1. List</button><button type="button" data-link="1">Link</button>
          <button type="button" data-preview="1">Preview</button>
        </div>
        <textarea name="body" id="body" rows="16" class="code"><?= e($p['body']) ?></textarea>
        <div id="preview" class="preview prose" hidden></div>
      </div>
      <p class="muted small">Simple HTML is allowed (headings, paragraphs, bold, lists, links, images, tables). Scripts and styles are removed automatically when you save.<?= in_array($p['slug'], ['faq', 'gallery', 'contact', 'book'], true) ? ' This text appears above the automatic content of this page.' : '' ?></p>
      <fieldset><legend>Search engines (SEO)</legend>
        <label>SEO title <input name="meta_title" maxlength="200" value="<?= e($p['meta_title']) ?>" data-count="60"><small class="muted counter"></small></label>
        <label>Meta description <textarea name="meta_desc" rows="2" maxlength="300" data-count="160"><?= e($p['meta_desc']) ?></textarea><small class="muted counter"></small></label>
      </fieldset>
      <div class="grid-2">
        <label>Order (smaller numbers first) <input type="number" name="sort" value="<?= (int)$p['sort'] ?>"></label>
        <?php if ($p['slug'] !== 'home'): ?><label class="check"><input type="checkbox" name="published" value="1" <?= $p['published'] ? 'checked' : '' ?>> Visible on the website</label><?php else: ?><input type="hidden" name="published" value="1"><?php endif; ?>
      </div>
      <button class="btn" type="submit">Save page</button>
    </form>
    <?php if ($id && !$system): ?><p><?= confirm_btn('Delete page', admin_url('page', ['id' => $id]), ['do' => 'delete'], 'Delete this page for good?') ?></p><?php endif; ?>
    <?php
    admin_foot();
}

/* ---------------- FAQ ---------------- */
function sec_faqs(bool $isPost): void
{
    if ($isPost) {
        $do = post('do'); $id = (int)post('id');
        if ($do === 'delete') { q('DELETE FROM ' . t('faqs') . ' WHERE id = ?', [$id]); flash('Question deleted.'); }
        else {
            $qq = post('question', 300); $an = post('answer', 4000); $so = (int)post('sort', 6);
            if ($qq === '' || $an === '') { flash('Write both the question and the answer.', 'err'); redirect(admin_url('faqs')); }
            if ($id) { q('UPDATE ' . t('faqs') . ' SET question=?, answer=?, sort=? WHERE id=?', [$qq, $an, $so, $id]); flash('Question saved.'); }
            else { q('INSERT INTO ' . t('faqs') . ' (question, answer, sort) VALUES (?,?,?)', [$qq, $an, $so]); flash('Question added.'); }
        }
        redirect(admin_url('faqs'));
    }
    $rows = q('SELECT * FROM ' . t('faqs') . ' ORDER BY sort, id')->fetchAll();
    admin_head('FAQ', 'faqs');
    echo '<p class="muted">Questions appear on the FAQ page and are also sent to Google as FAQ structured data.</p>';
    foreach (array_merge($rows, [['id' => 0, 'question' => '', 'answer' => '', 'sort' => count($rows)]]) as $f) {
        echo '<form method="post" class="panel aform">' . csrf_field() . '<input type="hidden" name="id" value="' . (int)$f['id'] . '">'
            . ($f['id'] ? '' : '<h2>Add a question</h2>')
            . '<label>Question <input name="question" maxlength="300" value="' . e($f['question']) . '"></label>'
            . '<label>Answer <textarea name="answer" rows="3">' . e($f['answer']) . '</textarea></label>'
            . '<label class="short">Order <input type="number" name="sort" value="' . (int)$f['sort'] . '"></label>'
            . '<button class="btn btn-sm" type="submit">' . ($f['id'] ? 'Save' : 'Add') . '</button></form>';
        if ($f['id']) { echo '<div class="del-under">' . confirm_btn('Delete', admin_url('faqs'), ['id' => $f['id'], 'do' => 'delete'], 'Delete this question?') . '</div>'; }
    }
    admin_foot();
}

/* ---------------- Uploads ---------------- */
/** Validate an uploaded image and store it in /uploads. Returns the file name or an error string prefixed with "!". */
function store_image(array $f, string $prefix, int $maxW = 1600): string
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) { return '!Upload failed (the file may be too big for your hosting).'; }
    if ($f['size'] > 5 * 1024 * 1024) { return '!The image is larger than 5 MB.'; }
    $info = @getimagesize($f['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($types[$info[2]])) { return '!Only JPG, PNG or WEBP images are accepted.'; }
    $ext = $types[$info[2]];
    $name = $prefix . '-' . date('Ymd') . '-' . bin2hex(random_bytes(5)) . '.' . $ext;
    $dest = APP_ROOT . '/uploads/' . $name;
    $resized = false;
    if ($info[0] > $maxW && function_exists('imagecreatetruecolor')) {
        $src = match ($ext) { 'jpg' => @imagecreatefromjpeg($f['tmp_name']), 'png' => @imagecreatefrompng($f['tmp_name']), 'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($f['tmp_name']) : false };
        if ($src) {
            $h = (int)round($info[1] * $maxW / $info[0]);
            $dst = imagecreatetruecolor($maxW, $h);
            imagealphablending($dst, false); imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxW, $h, $info[0], $info[1]);
            $resized = match ($ext) { 'jpg' => imagejpeg($dst, $dest, 82), 'png' => imagepng($dst, $dest, 6), 'webp' => imagewebp($dst, $dest, 82) };
        }
    }
    if (!$resized && !move_uploaded_file($f['tmp_name'], $dest)) { return '!Could not save the file. Check that the uploads folder is writable.'; }
    @chmod($dest, 0644);
    demo_note_change();
    return $name;
}
function delete_upload(string $file): void
{
    $file = basename($file);
    if ($file !== '' && is_file(APP_ROOT . '/uploads/' . $file)) { @unlink(APP_ROOT . '/uploads/' . $file); demo_note_change(); }
}

function sec_gallery(bool $isPost): void
{
    if ($isPost) {
        $do = post('do');
        if ($do === 'upload') {
            $r = store_image($_FILES['image'] ?? [], 'gallery');
            if ($r[0] === '!') { flash(substr($r, 1), 'err'); }
            else { q('INSERT INTO ' . t('gallery') . ' (file, caption, sort, created_at) VALUES (?,?,?,NOW())', [$r, post('caption', 200), (int)post('sort', 6)]); flash('Photo added.'); }
        } elseif ($do === 'save') {
            q('UPDATE ' . t('gallery') . ' SET caption = ?, sort = ? WHERE id = ?', [post('caption', 200), (int)post('sort', 6), (int)post('id')]); flash('Saved.');
        } elseif ($do === 'delete') {
            $g = q('SELECT file FROM ' . t('gallery') . ' WHERE id = ?', [(int)post('id')])->fetch();
            if ($g) { delete_upload($g['file']); q('DELETE FROM ' . t('gallery') . ' WHERE id = ?', [(int)post('id')]); flash('Photo deleted.'); }
        }
        redirect(admin_url('gallery'));
    }
    $rows = q('SELECT * FROM ' . t('gallery') . ' ORDER BY sort, id')->fetchAll();
    admin_head('Gallery', 'gallery');
    ?>
    <form method="post" enctype="multipart/form-data" class="panel aform">
      <?= csrf_field() ?><input type="hidden" name="do" value="upload">
      <h2>Add a photo</h2>
      <label>Image (JPG, PNG or WEBP, up to 5 MB) <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required></label>
      <label>Caption (also used as the image description for Google) <input name="caption" maxlength="200"></label>
      <label class="short">Order <input type="number" name="sort" value="<?= count($rows) ?>"></label>
      <button class="btn" type="submit">Upload</button>
    </form>
    <div class="thumbs">
    <?php foreach ($rows as $g): ?>
      <div class="panel thumb"><img src="<?= e(upload_url($g['file'])) ?>" alt="" loading="lazy">
        <form method="post" class="aform"><?= csrf_field() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
          <label>Caption <input name="caption" maxlength="200" value="<?= e($g['caption']) ?>"></label>
          <label class="short">Order <input type="number" name="sort" value="<?= (int)$g['sort'] ?>"></label>
          <button class="btn btn-sm" type="submit">Save</button></form>
        <?= confirm_btn('Delete', admin_url('gallery'), ['do' => 'delete', 'id' => $g['id']], 'Delete this photo?') ?>
      </div>
    <?php endforeach; ?>
    </div>
    <?php
    admin_foot();
}

/* ---------------- Settings ---------------- */
function sec_settings(bool $isPost): void
{
    $fields = ['company_name' => 'Company name', 'tagline' => 'Short slogan', 'company_phone' => 'Phone (shown on the website)', 'company_email' => 'Public e-mail (shown on the website)',
        'notify_email' => 'E-mail that receives bookings and messages', 'whatsapp' => 'WhatsApp number with country code (e.g. +40 712 345 678). Empty = no WhatsApp button',
        'address' => 'Street address', 'city' => 'City', 'country' => 'Country', 'hours' => 'Opening hours'];
    // Demo protection: other admins cannot see or change the address that receives bookings (it may be the owner's e-mail).
    if ((demo_protected() && !demo_can_manage_baseline()) || flow_is_demo_admin()) { unset($fields['notify_email']); }
    if ($isPost) {
        foreach ($fields as $k => $l) { setting_set($k, post($k, 250)); }
        foreach (['company_email', 'notify_email'] as $k) { if (isset($fields[$k]) && setting($k) !== '' && !valid_email(setting($k))) { flash('“' . $fields[$k] . '” is not a valid e-mail address.', 'err'); } }
        setting_set('customer_ack', post('customer_ack') === '1' ? '1' : '0');
        setting_set('pretty_urls', post('pretty_urls') === '1' ? '1' : '0');
        flash('Settings saved.');
        redirect(admin_url('settings'));
    }
    admin_head('Company & contact', 'settings');
    echo '<form method="post" class="aform panel">' . csrf_field();
    foreach ($fields as $k => $l) { echo '<label>' . e($l) . ' <input name="' . $k . '" maxlength="250" value="' . e(setting($k)) . '"' . (str_contains($k, 'email') ? ' type="email"' : '') . '></label>'; }
    echo '<label class="check"><input type="checkbox" name="customer_ack" value="1"' . (setting('customer_ack', '1') === '1' ? ' checked' : '') . '> Send the customer an automatic “we received your request” e-mail</label>';
    echo '<label class="check"><input type="checkbox" name="pretty_urls" value="1"' . (setting('pretty_urls', '1') === '1' ? ' checked' : '') . '> Clean web addresses (like /about). Untick only if links on your website show “Not found”.</label>';
    echo '<button class="btn" type="submit">Save</button></form>';
    admin_foot();
}
function menu_safe_url(string $u): string
{
    $u = mb_substr(trim(strip_tags($u)), 0, 300);
    if ($u === '' || !menu_url_ok($u)) { return ''; }
    return $u;
}

function collect_menu_rows(string $prefix): array
{
    $labels = $_POST[$prefix . '_label'] ?? [];
    $urls = $_POST[$prefix . '_url'] ?? [];
    $pages = $_POST[$prefix . '_page'] ?? [];
    $orders = $_POST[$prefix . '_order'] ?? [];
    $visible = $_POST[$prefix . '_visible'] ?? [];
    $delete = $_POST[$prefix . '_delete'] ?? [];
    if (!is_array($labels)) { return []; }
    $out = [];
    foreach ($labels as $i => $label) {
        if (!empty($delete[$i])) { continue; }
        $label = mb_substr(trim(strip_tags((string)$label)), 0, 60);
        $custom = menu_safe_url(is_array($urls) ? (string)($urls[$i] ?? '') : '');
        $page = menu_safe_url(is_array($pages) ? (string)($pages[$i] ?? '') : '');
        $url = $custom !== '' ? $custom : $page;
        if ($label === '' || $url === '') { continue; }
        $order = (is_array($orders) && isset($orders[$i]) && is_numeric($orders[$i])) ? (int)$orders[$i] : count($out);
        $show = is_array($visible) && !empty($visible[$i]);
        $out[] = ['label' => $label, 'url' => $url, 'order' => $order, 'visible' => $show];
    }
    usort($out, static fn(array $a, array $b): int => $a['order'] <=> $b['order']);
    return array_slice($out, 0, 30);
}

function internal_page_options(): array
{
    $rows = q('SELECT slug, kind, title FROM ' . t('pages') . ' ORDER BY sort, id')->fetchAll();
    $opts = [];
    foreach ($rows as $p) {
        $path = page_public_path($p);
        $url = $path === '' ? '/' : '/' . $path;
        $opts[] = ['url' => $url, 'title' => (string)$p['title']];
    }
    return $opts;
}

function menu_editor_rows(string $prefix, array $items, array $pages): void
{
    echo '<div class="table-wrap"><table class="list menu-edit"><thead><tr><th>Label</th><th>Internal page</th><th>URL</th><th>Order</th><th>Show</th><th>Delete</th></tr></thead><tbody>';
    $n = count($items);
    $maxOrder = $n ? max(array_map(fn($x) => (int)$x['order'], $items)) : 0;
    for ($i = 0; $i < $n + 3; $i++) {
        $m = $items[$i] ?? ['label' => '', 'url' => '', 'order' => $maxOrder + ($i - $n) + 1, 'visible' => true];
        $url = (string)$m['url'];
        $isInternal = false;
        foreach ($pages as $pg) { if ($pg['url'] === $url) { $isInternal = true; break; } }
        echo '<tr>';
        echo '<td><input name="' . e($prefix) . '_label[' . $i . ']" maxlength="60" value="' . e((string)$m['label']) . '"></td>';
        echo '<td><select name="' . e($prefix) . '_page[' . $i . ']"><option value="">— custom URL —</option>';
        foreach ($pages as $pg) {
            $sel = ($isInternal && $pg['url'] === $url) ? ' selected' : '';
            echo '<option value="' . e($pg['url']) . '"' . $sel . '>' . e($pg['title']) . ' (' . e($pg['url']) . ')</option>';
        }
        echo '</select></td>';
        $custom = $isInternal ? '' : $url;
        echo '<td><input name="' . e($prefix) . '_url[' . $i . ']" maxlength="300" value="' . e($custom) . '" placeholder="/about or https://…"></td>';
        echo '<td><input name="' . e($prefix) . '_order[' . $i . ']" type="number" value="' . e((string)$m['order']) . '" style="width:5em"></td>';
        echo '<td><input type="checkbox" name="' . e($prefix) . '_visible[' . $i . ']" value="1"' . (!empty($m['visible']) ? ' checked' : '') . '></td>';
        echo '<td><input type="checkbox" name="' . e($prefix) . '_delete[' . $i . ']" value="1"></td>';
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}

function sec_menus(bool $isPost): void
{
    if ($isPost) {
        setting_set('menu_header', json_encode(collect_menu_rows('menu'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        setting_set('footer_links', json_encode(collect_menu_rows('flink'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        setting_set('footer_text', post('footer_text', 500));
        foreach (['footer_col_contact' => 80, 'footer_col_links' => 80, 'footer_col_newsletter' => 80] as $k => $max) {
            setting_set($k, mb_substr(trim(strip_tags(post($k, $max))), 0, $max));
        }
        flash('Menus and footer saved.');
        redirect(admin_url('menus'));
    }
    $pages = internal_page_options();
    admin_head('Menus & footer', 'menus');
    ?>
    <form method="post" class="aform panel"><?= csrf_field() ?>
      <h2>Top menu</h2>
      <p class="muted">Each row is one link. Choose an internal page, or type a custom URL. Smaller order numbers appear first. Untick <strong>Show</strong> to hide a link without deleting it. The <strong>Book now</strong> button in the header stays fixed.</p>
      <?php menu_editor_rows('menu', menu_items('menu_header'), $pages); ?>

      <h2>Footer</h2>
      <label>Footer text (under the company name) <textarea name="footer_text" rows="3" maxlength="500"><?= e(setting('footer_text')) ?></textarea></label>
      <div class="grid-2">
        <label>Contact column heading <input name="footer_col_contact" maxlength="80" value="<?= e(footer_heading('footer_col_contact', 'Contact')) ?>"></label>
        <label>Links column heading <input name="footer_col_links" maxlength="80" value="<?= e(footer_heading('footer_col_links', 'Links')) ?>"></label>
        <label>Newsletter column heading <input name="footer_col_newsletter" maxlength="80" value="<?= e(footer_heading('footer_col_newsletter', 'Newsletter')) ?>"></label>
      </div>
      <h3>Footer links</h3>
      <?php menu_editor_rows('flink', menu_items('footer_links'), $pages); ?>
      <p class="muted small"><?= DEMO_MODE ? 'The GDPR notice, the notice that this is the free DEMO version, the link to the full-version page, and the copyright lines (site copyright, “Script © 2026 Ionuț Ioniță”, and the copyright-protection notice) are fixed. They cannot be edited or hidden.' : 'The copyright lines and the footer credit “Powered by transportbucharest.ro” are fixed (the licence requires them). They cannot be edited or hidden.' ?> The site copyright uses the company name from Company & contact and the current year.</p>
      <button class="btn" type="submit">Save</button>
    </form>
    <?php
    admin_foot();
}
function sec_theme(bool $isPost): void
{
    $colors = ['color_primary' => ['Main colour (buttons, links)', '#3d3997'], 'color_dark' => ['Dark colour (headings, hero)', '#292850'], 'color_accent' => ['Accent colour (Book now)', '#c10072'], 'color_bg' => ['Page background', '#f7f7fb']];
    if ($isPost) {
        if (post('do') === 'remove_logo') { delete_upload(setting('logo')); setting_set('logo', ''); flash('Logo removed.'); redirect(admin_url('theme')); }
        if (post('do') === 'remove_favicon') { favicon_remove(); flash('Site icon removed. The logo (or the default icon) is used as the browser-tab icon now.'); redirect(admin_url('theme')); }
        if (post('do') === 'reset') { foreach ($colors as $k => [$l, $d]) { setting_set($k, $d); } flash('Colours reset.'); redirect(admin_url('theme')); }
        foreach ($colors as $k => [$l, $d]) { setting_set($k, hex_color(post($k, 7), $d)); }
        if (!empty($_FILES['logo']['name'])) {
            $r = store_image($_FILES['logo'], 'logo', 600);
            if ($r[0] === '!') { flash(substr($r, 1), 'err'); } else { delete_upload(setting('logo')); setting_set('logo', $r); }
        }
        if (!empty($_FILES['favicon']['name']) || (($_FILES['favicon']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK)) {
            $ferr = favicon_store($_FILES['favicon']);
            if ($ferr !== '') { flash(substr($ferr, 1), 'err'); }
        }
        flash('Theme saved.');
        redirect(admin_url('theme'));
    }
    admin_head('Logo & colours', 'theme');
    ?>
    <form method="post" enctype="multipart/form-data" class="aform panel"><?= csrf_field() ?>
      <h2>Logo</h2>
      <?php if (setting('logo') !== ''): ?><p><img src="<?= e(upload_url(setting('logo'))) ?>" alt="Current logo" class="logo-prev"></p><?php else: ?><p class="muted">No logo yet: the company name is shown instead.</p><?php endif; ?>
      <label>Upload a new logo (PNG with transparent background works best, max 5 MB) <input type="file" name="logo" accept="image/png,image/jpeg,image/webp"></label>
      <h2>Site icon (favicon)</h2>
      <?php $favUp = favicon_uploaded(); ?>
      <p class="icon-prev-row"><img src="<?= e(base_path() . '/favicon-32.png?v=' . favicon_ver()) ?>" width="32" height="32" alt="Site icon, 32 pixels"> <img src="<?= e(base_path() . '/favicon-192.png?v=' . favicon_ver()) ?>" width="64" height="64" alt="Site icon, 192 pixels">
      <span class="muted small"><?= $favUp ? 'Current site icon (uploaded).' : (setting('logo') !== '' ? 'No site icon uploaded: a square-cropped copy of the logo is used.' : 'No site icon and no logo: the default icon is used.') ?></span></p>
      <label>Upload a site icon (PNG, JPG, WEBP or ICO, square works best, max 5 MB). It is cropped to a square and saved in 32, 180 and 192 pixel sizes. <input type="file" name="favicon" accept="image/png,image/jpeg,image/webp,image/x-icon,image/vnd.microsoft.icon,.ico"></label>
      <?php if (DEMO_MODE): ?><p class="muted small"><strong>Demo:</strong> after you change the logo or the site icon, open <a href="<?= e(admin_url('demo-baseline')) ?>">Demo baseline</a> and save the baseline again. Otherwise the next automatic reset brings back the previous icon.</p><?php endif; ?>
      <h2>Colours</h2>
      <div class="grid-2">
      <?php foreach ($colors as $k => [$l, $d]): ?><label><?= e($l) ?> <input type="color" name="<?= $k ?>" value="<?= e(hex_color(setting($k), $d)) ?>"></label><?php endforeach; ?>
      </div>
      <button class="btn" type="submit">Save</button>
    </form>
    <p><?php if (setting('logo') !== ''): ?><?= confirm_btn('Remove logo', admin_url('theme'), ['do' => 'remove_logo'], 'Remove the logo?', 'btn-light') ?> <?php endif; ?><?php if (favicon_uploaded()): ?><?= confirm_btn('Remove site icon', admin_url('theme'), ['do' => 'remove_favicon'], 'Remove the site icon?', 'btn-light') ?> <?php endif; ?><?= confirm_btn('Reset colours', admin_url('theme'), ['do' => 'reset'], 'Go back to the original colours?', 'btn-light') ?></p>
    <?php
    admin_foot();
}
function sec_email(bool $isPost): void
{
    if (demo_protected() && !demo_can_manage_baseline()) {
        http_response_code(403);
        admin_head('E-mail (SMTP)', 'email');
        echo '<div class="alert alert-err">Only the owner admin can see or change e-mail settings on this demo.</div>';
        admin_foot();
        return;
    }
    if ($isPost) { demo_bp_require(admin_url('email')); }
    if ($isPost) {
        $tr = post('mail_transport') === 'smtp' ? 'smtp' : 'phpmail';
        $sec = in_array(post('smtp_secure'), ['tls', 'ssl', 'none'], true) ? post('smtp_secure') : 'tls';
        setting_set('mail_transport', $tr);
        setting_set('smtp_host', preg_replace('/[^a-z0-9.\-]/i', '', post('smtp_host', 190)));
        setting_set('smtp_port', (string)max(1, min(65535, (int)post('smtp_port', 5) ?: 587)));
        setting_set('smtp_secure', $sec);
        setting_set('smtp_user', post('smtp_user', 190));
        $from = post('mail_from', 190);
        if ($from !== '' && !valid_email($from)) { flash('The sender address is not valid.', 'err'); } else { setting_set('mail_from', $from); }
        $pw = (string)($_POST['smtp_pass'] ?? '');
        if (post('clear_pass') === '1') { setting_set('smtp_pass', ''); }
        elseif (trim($pw) !== '') {
            $pw = trim($pw);
            if (str_contains(setting('smtp_host'), 'gmail.com')) { $pw = str_replace(' ', '', $pw); } // Gmail shows App Passwords in groups of 4
            setting_set('smtp_pass', secret_encrypt($pw));
        }
        if (post('do') === 'test') {
            $to = post('test_to', 190) ?: setting('notify_email', setting('company_email'));
            // The owner's SMTP test is the only real e-mail this demo may send (and only to the owner address).
            $GLOBALS['demo_real_mail_ok'] = flow_is_owner_admin();
            [$ok, $msg] = valid_email($to) ? mail_smtp_test($to) : [false, 'Write a valid e-mail address to send the test to.'];
            $GLOBALS['demo_real_mail_ok'] = false;
            flash(($ok ? 'Test e-mail sent to ' . $to . '. Check the inbox (and the Spam folder). ' : 'Test failed: ') . $msg, $ok ? 'ok' : 'err');
        } else { flash('E-mail settings saved.'); }
        redirect(admin_url('email'));
    }
    admin_head('E-mail (SMTP)', 'email');
    $tr = setting('mail_transport', 'phpmail'); $sec = setting('smtp_secure', 'tls');
    ?>
    <div class="panel"><p><strong>Where do booking e-mails go?</strong> To <strong><?= e(setting('notify_email', setting('company_email')) ?: '(not set)') ?></strong> — change it in <a href="<?= e(admin_url('settings')) ?>">Company & contact</a>.</p>
    <p>All e-mails sent by this <?= DEMO_MODE ? 'demo' : 'script' ?> are <strong>simple plain text</strong>: no HTML, no images, no logos. The wording is fixed in the software. There is no e-mail template editor.</p>
    <p class="muted small">Gmail: server <code>smtp.gmail.com</code>, port <code>587</code>, security <code>STARTTLS</code>, user = your full Gmail address, password = a 16-letter <em>App Password</em> (not your normal password). Sender address = the same Gmail address. The guide explains how to create an App Password.</p></div>
    <form method="post" class="aform panel"><?= csrf_field() ?>
      <label>How to send <select name="mail_transport"><option value="smtp"<?= $tr === 'smtp' ? ' selected' : '' ?>>SMTP (recommended: Gmail or your hosting e-mail)</option><option value="phpmail"<?= $tr !== 'smtp' ? ' selected' : '' ?>>Hosting default (PHP mail) — simple, but often lands in Spam</option></select></label>
      <div class="grid-2">
        <label>SMTP server <input name="smtp_host" value="<?= e(setting('smtp_host')) ?>" placeholder="smtp.gmail.com or mail.yourdomain.com"></label>
        <label>Port <input type="number" name="smtp_port" value="<?= e(setting('smtp_port', '587')) ?>"></label>
        <label>Security <select name="smtp_secure"><option value="tls"<?= $sec === 'tls' ? ' selected' : '' ?>>STARTTLS (port 587)</option><option value="ssl"<?= $sec === 'ssl' ? ' selected' : '' ?>>SSL/TLS (port 465)</option><option value="none"<?= $sec === 'none' ? ' selected' : '' ?>>None (not recommended)</option></select></label>
        <label>User name (usually your full e-mail) <input name="smtp_user" value="<?= e(setting('smtp_user')) ?>" autocomplete="off"></label>
        <label>Password <input type="password" name="smtp_pass" value="" autocomplete="new-password" placeholder="<?= setting('smtp_pass') !== '' ? 'Saved — leave empty to keep it' : 'Not set' ?>"></label>
        <label>Sender address (From) <input type="email" name="mail_from" value="<?= e(setting('mail_from')) ?>"></label>
      </div>
      <?php if (setting('smtp_pass') !== ''): ?><label class="check"><input type="checkbox" name="clear_pass" value="1"> Delete the saved password</label><?php endif; ?>
      <?= demo_bp_field_html() ?>
      <p><button class="btn" type="submit" name="do" value="save">Save</button></p>
      <fieldset><legend>Send a test e-mail</legend>
        <label>Send the test to <input type="email" name="test_to" value="<?= e(setting('notify_email', setting('company_email'))) ?>"></label>
        <button class="btn btn-accent" type="submit" name="do" value="test">Save and send test</button>
      </fieldset>
    </form>
    <?php
    admin_foot();
}
function sec_account(bool $isPost): void
{
    $u = q('SELECT * FROM ' . t('admins') . ' WHERE id = ?', [(int)$_SESSION['admin_id']])->fetch();
    if ($isPost) {
        demo_bp_require(admin_url('account'));
        if (!password_verify((string)($_POST['current'] ?? ''), $u['pass_hash'])) { flash('Your current password is wrong.', 'err'); redirect(admin_url('account')); }
        $email = mb_strtolower(post('email', 190));
        $new = (string)($_POST['new'] ?? '');
        if (!valid_email($email)) { flash('Write a valid e-mail.', 'err'); redirect(admin_url('account')); }
        if ($new !== '' && strlen($new) < 10) { flash('The new password must have at least 10 characters.', 'err'); redirect(admin_url('account')); }
        if ($new !== '' && $new !== (string)($_POST['new2'] ?? '')) { flash('The two new passwords are different.', 'err'); redirect(admin_url('account')); }
        q('UPDATE ' . t('admins') . ' SET email = ?' . ($new !== '' ? ', pass_hash = ?' : '') . ' WHERE id = ?', $new !== '' ? [$email, password_hash($new, PASSWORD_DEFAULT), $u['id']] : [$email, $u['id']]);
        if ($new !== '') { session_regenerate_id(true); }
        flash('Account saved.');
        redirect(admin_url('account'));
    }
    admin_head('My account', 'account');
    ?>
    <form method="post" class="aform panel"><?= csrf_field() ?>
      <label>Sign-in e-mail <input type="email" name="email" required value="<?= e($u['email']) ?>"></label>
      <label>New password (at least 10 characters; leave empty to keep the current one) <input type="password" name="new" autocomplete="new-password"></label>
      <label>Repeat the new password <input type="password" name="new2" autocomplete="new-password"></label>
      <label>Current password (required to save) <input type="password" name="current" required autocomplete="current-password"></label>
      <?= demo_bp_field_html() ?>
      <button class="btn" type="submit">Save</button>
    </form>
    <p class="muted small">Last sign-in: <?= e((string)($u['last_login'] ?? '—')) ?></p>
    <?php
    admin_foot();
}


function sec_demo_baseline(bool $isPost): void
{
    if (!demo_can_manage_baseline()) {
        http_response_code(403);
        admin_head('Demo baseline', 'demo-baseline');
        echo '<div class="alert alert-err">Only the owner admin can manage the demo baseline.</div>';
        admin_foot();
        return;
    }
    $back = admin_url('demo-baseline');
    if ($isPost) {
        $do = post('do');
        if ($do === 'set_password') {
            // First time only; later changes use "change_password" and need the current baseline password.
            if (demo_bp_exists()) { flash('A baseline password already exists. Use “Change the baseline password”.', 'err'); redirect($back); }
            $new = (string)($_POST['new_bp'] ?? '');
            $admin = q('SELECT pass_hash FROM ' . t('admins') . ' WHERE id = ?', [(int)$_SESSION['admin_id']])->fetch();
            if (!password_verify((string)($_POST['current'] ?? ''), (string)($admin['pass_hash'] ?? ''))) { flash('Your admin sign-in password is wrong.', 'err'); redirect($back); }
            if (strlen($new) < DEMO_BP_MIN_LEN) { flash('The baseline password must have at least ' . DEMO_BP_MIN_LEN . ' characters.', 'err'); redirect($back); }
            if ($new !== (string)($_POST['new_bp2'] ?? '')) { flash('The two baseline passwords are different.', 'err'); redirect($back); }
            if (password_verify($new, (string)$admin['pass_hash'])) { flash('The baseline password must differ from your sign-in password.', 'err'); redirect($back); }
            if (demo_bp_write($new)) { flash('Baseline password set. Keep it private: nobody can save a baseline without it.'); }
            else { flash('Could not store the baseline password. Check that storage/demo-baseline is writable.', 'err'); }
            redirect($back);
        }
        if (!demo_bp_exists()) { flash('Set the baseline password first.', 'err'); redirect($back); }
        if ($do === 'change_password') {
            demo_bp_require($back, 'baseline_password');
            $new = (string)($_POST['new_bp'] ?? '');
            $admin = q('SELECT pass_hash FROM ' . t('admins') . ' WHERE id = ?', [(int)$_SESSION['admin_id']])->fetch();
            if (strlen($new) < DEMO_BP_MIN_LEN) { flash('The new baseline password must have at least ' . DEMO_BP_MIN_LEN . ' characters.', 'err'); redirect($back); }
            if ($new !== (string)($_POST['new_bp2'] ?? '')) { flash('The two new baseline passwords are different.', 'err'); redirect($back); }
            if (password_verify($new, (string)($admin['pass_hash'] ?? ''))) { flash('The baseline password must differ from your sign-in password.', 'err'); redirect($back); }
            if (demo_bp_write($new)) { flash('Baseline password changed.'); } else { flash('Could not store the new baseline password.', 'err'); }
            redirect($back);
        }
        // Save the baseline
        demo_bp_require($back, 'baseline_password');
        if (post('confirm') !== '1') {
            flash('Tick the confirmation box to save the current state as the demo baseline.', 'err');
            redirect($back);
        }
        if (demo_save_baseline()) {
            flash('Current state saved as the demo baseline. The 30-minute timer was cleared.');
        } else {
            flash('Could not save the baseline. Check that storage/demo-baseline is writable.', 'err');
        }
        redirect($back);
    }
    $state = demo_state();
    admin_head('Demo baseline', 'demo-baseline');
    echo '<div class="panel"><p>The demo restores this saved baseline 30 minutes after the first change. Saving a new baseline replaces the previous one and clears the timer. Saving needs the <strong>baseline password</strong>, so nobody else who signs in to this Admin can replace the baseline.</p>';
    if (demo_baseline_exists()) {
        echo '<p>Baseline saved: ' . e(date('Y-m-d H:i', (int)($state['baseline_created_at'] ?? 0))) . '.</p>';
        echo '<p>Owner admin: ' . e((string)($state['owner_email'] ?? '')) . '.</p>';
    } else {
        echo '<p>No baseline has been saved yet. Auto-reset is off until the owner saves one.</p>';
    }
    echo '</div>';
    if (!demo_bp_exists()) {
        echo '<form method="post" class="aform panel">' . csrf_field() . '<input type="hidden" name="do" value="set_password"><h2>Step 1 — set the baseline password (first time only)</h2>'
           . '<p class="muted small">At least ' . DEMO_BP_MIN_LEN . ' characters, different from your sign-in password. Only a hash is stored, in a web-blocked folder outside the database, so a reset never removes it. Do this right away, before anyone else can use this Admin.</p>'
           . '<label>New baseline password <input type="password" name="new_bp" minlength="' . DEMO_BP_MIN_LEN . '" required autocomplete="new-password"></label>'
           . '<label>Repeat the baseline password <input type="password" name="new_bp2" minlength="' . DEMO_BP_MIN_LEN . '" required autocomplete="new-password"></label>'
           . '<label>Your admin sign-in password (to confirm it is you) <input type="password" name="current" required autocomplete="current-password"></label>'
           . '<button class="btn" type="submit">Set the baseline password</button></form>';
        admin_foot();
        return;
    }
    echo '<form method="post" class="aform panel" data-confirm="Save the current demo content, settings, bookings and uploads as the baseline?">' . csrf_field() . '<input type="hidden" name="do" value="save">';
    echo '<label class="check"><input type="checkbox" name="confirm" value="1" required> I confirm: save the current state as the demo baseline.</label>';
    echo '<label>Baseline password <input type="password" name="baseline_password" required autocomplete="off"></label>';
    echo '<button class="btn" type="submit">Save current state as demo baseline</button></form>';
    echo '<form method="post" class="aform panel">' . csrf_field() . '<input type="hidden" name="do" value="change_password"><h2>Change the baseline password</h2>'
       . '<label>Current baseline password <input type="password" name="baseline_password" required autocomplete="off"></label>'
       . '<label>New baseline password <input type="password" name="new_bp" minlength="' . DEMO_BP_MIN_LEN . '" required autocomplete="new-password"></label>'
       . '<label>Repeat the new baseline password <input type="password" name="new_bp2" minlength="' . DEMO_BP_MIN_LEN . '" required autocomplete="new-password"></label>'
       . '<button class="btn" type="submit">Change the baseline password</button></form>';
    admin_foot();
}

/* ---------------- Hidden page: Full version ---------------- */
function sec_full_version(bool $isPost): void
{
    // Same content as the public page, so the two cannot diverge.
    redirect(url('full-version'));
}
