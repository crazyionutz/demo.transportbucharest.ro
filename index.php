<?php
/**
 * Public website front controller.
 * Clean URLs come from .htaccess (Apache). Without it, links use index.php?p=…
 */
declare(strict_types=1);
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/layout.php';
require __DIR__ . '/inc/html.php';
require __DIR__ . '/inc/public.php';
require __DIR__ . '/inc/portal.php';
require __DIR__ . '/inc/use-cases.php';

$path = '';
if (isset($_GET['p']) && is_string($_GET['p'])) {
    $path = $_GET['p'];
} else {
    $uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $base = base_path();
    if ($base !== '' && str_starts_with($uri, $base)) { $uri = substr($uri, strlen($base)); }
    $path = $uri;
}
$path = trim($path, '/');
if ($path === 'index.php') { $path = ''; }

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
start_session();

switch (true) {
    case $path === '':                      render_home(); break;
    case $path === 'airport-transfers':     render_transfers(); break;
    case (bool)preg_match('~^airport-transfers/([a-z0-9\-]+)$~', $path, $m): render_transfer($m[1]); break;
    case $path === 'faq':                   render_faq(); break;
    case $path === 'gallery':               render_gallery(); break;
    case $path === 'contact':               $method === 'POST' ? handle_contact() : render_contact(); break;
    case $path === 'book':                  $method === 'POST' ? handle_booking() : render_book(); break;
    case $path === 'newsletter' && $method === 'POST': handle_newsletter(); break;
    case $path === 'unsubscribe':           $method === 'POST' ? handle_unsubscribe() : render_unsubscribe(); break;
    case $path === 'full-version' && DEMO_MODE: render_full_version(); break;
    case $path === 'use-cases' && DEMO_MODE:     render_use_cases('en'); break;
    case $path === 'ro/use-cases' && DEMO_MODE:  render_use_cases('ro'); break;
    case $path === 'demo' && DEMO_MODE:          render_demo_accounts(); break;
    case DEMO_MODE && ($path === 'portal' || str_starts_with($path, 'portal/')): route_portal($path, $method); break;
    case $path === 'sitemap.xml':           render_sitemap(); break;
    case $path === 'robots.txt':            render_robots(); break;
    case in_array($path, ['favicon.ico', 'favicon-32.png', 'favicon-192.png', 'apple-touch-icon.png'], true): favicon_serve($path); break;
    case (bool)preg_match('~^[a-z0-9\-]+$~', $path): render_page($path); break;
    default: not_found();
}
