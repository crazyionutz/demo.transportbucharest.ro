<?php
/**
 * Admin panel (single administrator). Every action is on this one file: admin/?a=section
 */
declare(strict_types=1);
require dirname(__DIR__) . '/inc/bootstrap.php';
require dirname(__DIR__) . '/inc/html.php';
require __DIR__ . '/lib.php';
require __DIR__ . '/flow-admin.php';

start_session();
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
$a = isset($_GET['a']) && is_string($_GET['a']) ? $_GET['a'] : 'bookings';
$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

if ($a === 'login') { $isPost ? do_login() : show_login(); exit; }
// Old admin bookmark: the comparison now lives on the public page.
if ($a === 'full-version') { redirect(url('full-version')); }
if ($a === 'logout') { if ($isPost) { csrf_check(); } session_destroy(); redirect(admin_url('login')); }
require_admin();
if ($isPost) { csrf_check(); }
if (!DEMO_MODE && in_array($a, ['outbox', 'demo-baseline', 'full-version'], true)) { redirect(admin_url()); }
// Public demo admin account: no password, e-mail, SMTP or demo-baseline changes.
if (flow_is_demo_admin() && in_array($a, flow_blocked_for_demo_admin(), true)) {
    flash('The public demo admin account cannot open this screen (passwords, e-mails and demo settings are locked).', 'err');
    redirect(admin_url());
}

$routes = [
    'bookings' => 'sec_bookings', 'booking' => 'sec_booking', 'fleet' => 'sec_fleet', 'outbox' => 'sec_outbox', 'messages' => 'sec_messages',
    'subscribers' => 'sec_subscribers', 'campaign' => 'sec_campaign', 'pages' => 'sec_pages', 'page' => 'sec_page',
    'faqs' => 'sec_faqs', 'gallery' => 'sec_gallery', 'settings' => 'sec_settings', 'menus' => 'sec_menus',
    'theme' => 'sec_theme', 'email' => 'sec_email', 'account' => 'sec_account', 'demo-baseline' => 'sec_demo_baseline', 'full-version' => 'sec_full_version',
];
($routes[$a] ?? 'sec_bookings')($isPost);
