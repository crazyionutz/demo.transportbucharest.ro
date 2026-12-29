<?php
/**
 * Transport Booking Demo — core bootstrap.
 * Plain PHP 8, no framework. Loaded by every public and admin page.
 */
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));
define('APP_VERSION', '1.4.6');
// The free download stays at this version until a new free package is built.
define('FREE_ZIP_VERSION', '1.4.5');
// The build script of the free package sets this to true. In the free edition demo mode is OFF:
// no resets, no simulated e-mail, no demo accounts. DEMO_MODE can be overridden in config.php.
const TB_FREE_EDITION = false;

if (!is_file(APP_ROOT . '/config.php')) {
    if (is_file(APP_ROOT . '/install.php')) {
        $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        if (str_ends_with($dir, '/admin')) { $dir = substr($dir, 0, -6); }
        header('Location: ' . $dir . '/install.php');
        exit;
    }
    http_response_code(503);
    exit('This site is not installed yet. Upload install.php and open it in your browser.');
}
require APP_ROOT . '/config.php';
if (!defined('DEMO_MODE')) { define('DEMO_MODE', !TB_FREE_EDITION); }
require __DIR__ . '/helpers.php';
require __DIR__ . '/mailer.php';
require __DIR__ . '/demo-reset.php';
require __DIR__ . '/favicon.php';
require __DIR__ . '/demo-flow.php';

ini_set('display_errors', defined('APP_DEBUG') && APP_DEBUG ? '1' : '0');
error_reporting(E_ALL);

send_security_headers();

// v1.4 demo flow: add the new tables/columns once (idempotent), then the resets.
try { flow_schema_ensure(); } catch (Throwable $e) { /* site keeps working without the demo flow */ }
if (DEMO_MODE) {
    demo_reset_tick();
    flow_tick();
}
if (function_exists('favicon_sync_root_file')) { favicon_sync_root_file(); }
