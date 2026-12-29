<?php
declare(strict_types=1);

/* ---------- Database ---------- */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . (defined('DB_PORT') ? DB_PORT : 3306) . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
/** Table name with the configured prefix (prefix is validated at install: [a-z0-9_]). */
function t(string $name): string { return '`' . DB_PREFIX . $name . '`'; }

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    if (function_exists('demo_sql_is_change') && demo_sql_is_change($sql)) { demo_note_change(); }
    return $st;
}

/* ---------- Settings ---------- */
function setting(string $key, string $default = ''): string
{
    if (!isset($GLOBALS['__settings'])) {
        $GLOBALS['__settings'] = [];
        foreach (q('SELECT k, v FROM ' . t('settings'))->fetchAll() as $r) { $GLOBALS['__settings'][$r['k']] = (string)$r['v']; }
    }
    return $GLOBALS['__settings'][$key] ?? $default;
}
function setting_set(string $key, string $value): void
{
    q('INSERT INTO ' . t('settings') . ' (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$key, $value]);
    if (isset($GLOBALS['__settings'])) { $GLOBALS['__settings'][$key] = $value; }
}
function settings_json(string $key): array
{
    $d = json_decode(setting($key, '[]'), true);
    return is_array($d) ? $d : [];
}

/* ---------- Output / URLs ---------- */
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function base_path(): string
{
    $p = parse_url(SITE_URL, PHP_URL_PATH) ?: '';
    return rtrim($p, '/');
}
/** Public URL for a route path like "about" or "airport-transfer/city-airport". */
function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    if ($path === '') { return base_path() . '/'; }
    if (setting('pretty_urls', '1') === '1') { return base_path() . '/' . $path; }
    return base_path() . '/index.php?p=' . rawurlencode($path);
}
function abs_url(string $path = ''): string
{
    $origin = preg_replace('~^(https?://[^/]+).*$~i', '$1', SITE_URL);
    return $origin . url($path);
}
function asset(string $file): string
{
    $v = @filemtime(APP_ROOT . '/' . $file) ?: 1;
    return base_path() . '/' . $file . '?v=' . $v;
}
function upload_url(string $file): string { return base_path() . '/uploads/' . rawurlencode($file); }

function redirect(string $to): never { header('Location: ' . $to, true, 303); exit; }

function send_security_headers(): void
{
    if (headers_sent()) { return; }
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('X-Frame-Options: SAMEORIGIN');
    header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; script-src 'self'; form-action 'self'; frame-ancestors 'self'; base-uri 'self'; object-src 'none'");
}

/* ---------- Sessions, CSRF, flash ---------- */
function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) { return; }
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || str_starts_with(SITE_URL, 'https://');
    session_name('tbdemo_sid');
    session_set_cookie_params(['lifetime' => 0, 'path' => (base_path() ?: '') . '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void
{
    start_session();
    $ok = isset($_POST['csrf'], $_SESSION['csrf']) && is_string($_POST['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
    if (!$ok) { http_response_code(400); exit('Your session expired. Please go back, refresh the page and try again.'); }
}
function flash(string $msg, string $type = 'ok'): void { start_session(); $_SESSION['flash'][] = [$type, $msg]; }
function flashes(): string
{
    start_session();
    $out = '';
    foreach ($_SESSION['flash'] ?? [] as [$type, $msg]) { $out .= '<div class="alert alert-' . e($type) . '" role="status">' . e($msg) . '</div>'; }
    unset($_SESSION['flash']);
    return $out;
}

/* ---------- Request helpers ---------- */
function post(string $k, int $max = 2000): string
{
    $v = $_POST[$k] ?? '';
    if (!is_string($v)) { return ''; }
    $v = trim(str_replace("\0", '', $v));
    return mb_substr($v, 0, $max);
}
function client_ip_hash(): string { return hash_hmac('sha256', $_SERVER['REMOTE_ADDR'] ?? '0', APP_SECRET); }
function valid_email(string $e): bool { return (bool)filter_var($e, FILTER_VALIDATE_EMAIL) && !preg_match('/[\r\n]/', $e); }

/** Simple per-IP rate limit: returns false when $max events of $kind happened in the last $seconds. */
function rate_ok(string $kind, int $max, int $seconds): bool
{
    // Session key, not the visitor IP, so the demo does not store IP addresses.
    start_session();
    if (empty($_SESSION['rate_key'])) { $_SESSION['rate_key'] = bin2hex(random_bytes(16)); }
    $ip = hash_hmac('sha256', 'session|' . $_SESSION['rate_key'], APP_SECRET);
    q('DELETE FROM ' . t('rate_events') . ' WHERE created_at < (NOW() - INTERVAL 2 DAY)');
    $n = (int)q('SELECT COUNT(*) FROM ' . t('rate_events') . ' WHERE kind = ? AND ip_hash = ? AND created_at > (NOW() - INTERVAL ? SECOND)', [$kind, $ip, $seconds])->fetchColumn();
    if ($n >= $max) { return false; }
    q('INSERT INTO ' . t('rate_events') . ' (kind, ip_hash, created_at) VALUES (?, ?, NOW())', [$kind, $ip]);
    return true;
}

/* ---------- Invisible anti-spam (honeypot + signed time token) ---------- */
function antispam_fields(string $form): string
{
    $ts = (string)time();
    $sig = hash_hmac('sha256', $form . '|' . $ts, APP_SECRET);
    return '<div class="hp" aria-hidden="true"><label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>'
        . '<input type="hidden" name="_ts" value="' . e($ts) . '"><input type="hidden" name="_sig" value="' . e($sig) . '">';
}
/** True when the submission looks human: honeypot empty, token valid, filled in 3 s – 24 h. */
function antispam_ok(string $form): bool
{
    if (post('website') !== '') { return false; }
    $ts = post('_ts', 20); $sig = post('_sig', 100);
    if (!ctype_digit($ts) || !hash_equals(hash_hmac('sha256', $form . '|' . $ts, APP_SECRET), $sig)) { return false; }
    $age = time() - (int)$ts;
    $min = defined('ANTISPAM_MIN_SECONDS') ? ANTISPAM_MIN_SECONDS : 3;
    return $age >= $min && $age <= 86400;
}

/* ---------- Secret storage for the SMTP password ---------- */
function secret_encrypt(string $plain): string
{
    if ($plain === '') { return ''; }
    if (!function_exists('openssl_encrypt')) { return 'plain:' . base64_encode($plain); }
    $key = hash('sha256', APP_SECRET, true);
    $iv = random_bytes(12);
    $tag = '';
    $c = openssl_encrypt($plain, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
    return 'gcm:' . base64_encode($iv . $tag . $c);
}
function secret_decrypt(string $stored): string
{
    if ($stored === '') { return ''; }
    if (str_starts_with($stored, 'plain:')) { return (string)base64_decode(substr($stored, 6)); }
    if (!str_starts_with($stored, 'gcm:') || !function_exists('openssl_decrypt')) { return ''; }
    $raw = (string)base64_decode(substr($stored, 4));
    $key = hash('sha256', APP_SECRET, true);
    $p = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
    return $p === false ? '' : $p;
}

/* ---------- Misc ---------- */
function slugify(string $s): string
{
    $s = strtolower(trim($s));
    if (function_exists('iconv')) { $t = @iconv('UTF-8', 'ASCII//TRANSLIT', $s); if ($t !== false) { $s = strtolower($t); } }
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim((string)$s, '-') ?: 'page';
}
function booking_ref(): string { return 'BK-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2))); }

/* ---------- Newsletter unsubscribe (signed token, no stored secret per subscriber) ---------- */
function unsub_token(int $id, string $email): string
{
    return hash_hmac('sha256', 'unsub:' . $id . ':' . strtolower($email), APP_SECRET);
}
function unsub_token_ok(int $id, string $email, string $token): bool
{
    return $token !== '' && hash_equals(unsub_token($id, $email), $token);
}
function unsub_url(int $id, string $email): string
{
    $base = abs_url('unsubscribe');
    $sep = str_contains($base, '?') ? '&' : '?';
    return $base . $sep . http_build_query(['id' => $id, 't' => unsub_token($id, $email)]);
}

function wa_link(): string
{
    $n = preg_replace('/\D+/', '', setting('whatsapp'));
    return $n === '' ? '' : 'https://wa.me/' . $n;
}
function hex_color(string $v, string $fallback): string { return preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? $v : $fallback; }


/* ---------- Menus (stored as JSON in settings; optional visible/order keep old rows visible) ---------- */
function menu_url_ok(string $u): bool
{
    $u = trim(html_entity_decode($u, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $u = preg_replace('/[\x00-\x20]+/', '', $u) ?? $u;
    if ($u === '') { return false; }
    if (preg_match('~^(javascript|data|vbscript):~i', $u)) { return false; }
    if (preg_match('~^[a-z][a-z0-9+.-]*:~i', $u) && !preg_match('~^(https?|mailto|tel):~i', $u)) { return false; }
    return true;
}

/** @return list<array{label:string,url:string,visible:bool,order:int}> */
function menu_items(string $key): array
{
    $items = settings_json($key);
    $out = [];
    foreach ($items as $i => $m) {
        if (!is_array($m)) { continue; }
        $label = trim((string)($m['label'] ?? ''));
        $url = trim((string)($m['url'] ?? ''));
        if ($label === '' || !menu_url_ok($url)) { continue; }
        $visible = true;
        if (array_key_exists('visible', $m)) {
            $visible = !($m['visible'] === false || $m['visible'] === 0 || $m['visible'] === '0');
        }
        $order = (isset($m['order']) && is_numeric($m['order'])) ? (int)$m['order'] : $i;
        $out[] = ['label' => $label, 'url' => $url, 'visible' => $visible, 'order' => $order, '_i' => $i];
    }
    usort($out, static function (array $a, array $b): int {
        return $a['order'] <=> $b['order'] ?: $a['_i'] <=> $b['_i'];
    });
    foreach ($out as &$row) { unset($row['_i']); }
    unset($row);
    return $out;
}

function menu_items_visible(string $key): array
{
    return array_values(array_filter(menu_items($key), static fn(array $m): bool => $m['visible']));
}

function footer_heading(string $key, string $default): string
{
    $v = trim(setting($key, ''));
    return $v !== '' ? $v : $default;
}

/* ---- v1.4.5: free basic version (download link on the demo, credit link in the free package) ---- */
function free_zip_name(): string { return 'transport-booking-basic-free-v' . (defined('FREE_ZIP_VERSION') ? FREE_ZIP_VERSION : APP_VERSION) . '.zip'; }
function free_download_url(): string { return base_path() . '/downloads/' . free_zip_name(); }
/** Footer link shown on every page of the DEMO site (public pages, portal, admin and login). */
function free_footer_link_html(): string
{
    if (!DEMO_MODE) { return ''; }
    return '<p class="dl-footer"><a class="dl-footer-link" href="' . e(free_download_url()) . '" download>⬇ Download free version</a>'
        . '<span class="dl-footer-note">v' . e(defined('FREE_ZIP_VERSION') ? FREE_ZIP_VERSION : APP_VERSION) . ' · ZIP · free on any domain</span></p>';
}
/** The credit that the licence of the free package requires in the public footer. */
function powered_by_html(): string
{
    return '<a class="credit-link" href="https://transportbucharest.ro" rel="noopener">Powered by transportbucharest.ro</a>';
}
/** "Download free basic version" box for /demo and /full-version. */
function free_download_card_html(): string
{
    if (!DEMO_MODE) { return ''; }
    $f = APP_ROOT . '/downloads/' . free_zip_name();
    $size = is_file($f) ? number_format(filesize($f) / 1024, 0, '.', '') . ' KB' : 'ZIP';
    $dl = e(free_download_url());
    $g = e(base_path() . '/downloads/');
    return '<section class="wrap section"><div class="dl-box" id="download-free">'
        . '<h2>⬇ Download the free basic version</h2>'
        . '<p>The same booking website and admin, <strong>without the demo limits</strong>: installs on your own hosting, your own admin account, your data stays (no resets, real e-mails). Install on as many domains as you like.</p>'
        . '<ul class="dl-facts"><li><strong>Version</strong> ' . e(defined('FREE_ZIP_VERSION') ? FREE_ZIP_VERSION : APP_VERSION) . '</li><li><strong>Size</strong> ' . e($size) . ' (ZIP)</li>'
        . '<li><strong>Requirements</strong> PHP 8.1+ with PDO MySQL, mbstring, DOM and OpenSSL; MySQL or MariaDB; Apache or LiteSpeed (cPanel hosting works)</li>'
        . '<li><strong>Install</strong> upload, open <code>install.php</code>, fill the form (about 5 minutes); full guide inside the ZIP in <code>docs/</code> (EN and RO, PDF and HTML)</li></ul>'
        . '<p class="dl-lic"><strong>Licence (summary):</strong> free to use, on any number of domains, and free to modify. You must keep the copyright notice <em>© transportbucharest.ro</em>, the author\'s rights, and the visible footer credit “Powered by transportbucharest.ro” (link to transportbucharest.ro). Full text in the <code>LICENSE</code> file inside the ZIP.</p>'
        . '<p class="dl-actions"><a class="btn btn-accent dl-btn" href="' . $dl . '" download>⬇ Download free version (ZIP)</a> '
        . '<a class="btn dl-btn" href="' . $g . 'Install-guide-EN.pdf">Install guide (EN, PDF)</a> <a class="btn dl-btn" href="' . $g . 'Ghid-instalare-RO.pdf">Ghid de instalare (RO, PDF)</a></p>'
        . '</div></section>';
}

/** Fixed licence notice. Not editable in Admin. */
function demo_notice_html(): string
{
    if (!DEMO_MODE) { return ''; }
    $href = e(url('full-version'));
    return '<div class="demo-notice">'
        . '<p><strong>This is the free DEMO version of the <a href="https://transportbucharest.ro" rel="noopener">transportbucharest.ro</a> script.</strong></p>'
        . '<p>The full version is a complete transport ERP: defined roles and end-to-end automation, booking operations, car and driver allocation, payments and invoices, and five languages. '
        . '<a href="' . $href . '">See what the full version contains</a></p>'
        . '</div>';
}

/** Fixed copyright lines. Not editable in Admin. Site name comes from Company & contact. */
function footer_copyright_html(): string
{
    $company = setting('company_name', 'Transport');
    if (!DEMO_MODE) {
        return '<div class="footer-copyright">'
            . '<p>© ' . e(date('Y')) . ' ' . e($company) . '</p>'
            . '<p>Script © 2026 <a href="https://transportbucharest.ro" rel="noopener">transportbucharest.ro</a> (Ionuț Ioniță). Free script: the copyright and the footer credit must stay.</p>'
            . '</div>';
    }
    return '<div class="footer-copyright">'
        . '<p>© ' . e(date('Y')) . ' ' . e($company) . '</p>'
        . '<p>Script © 2026 Ionuț Ioniță</p>'
        . '<p>All rights reserved. All content and information on this site are protected by copyright.</p>'
        . '</div>';
}

/** Short fixed GDPR notice for the footer and public forms. English-only demo. */
function gdpr_notice_html(): string
{
    if (!DEMO_MODE) { return ''; }
    $href = e(url('full-version') . '#gdpr');
    return '<p class="gdpr-notice">Demo version – for GDPR reasons, this SCRIPT does not save the personal data of users or customers. Any change is reset automatically after 30 minutes. Please do not enter real data. <a href="' . $href . '">Full GDPR notice</a></p>';
}

/** Full approved GDPR notice. Shown on the public full-version page. */
function gdpr_notice_full_html(): string
{
    if (!DEMO_MODE) { return ''; }
    return '<section class="wrap section" id="gdpr"><h2>GDPR notice</h2>'
        . '<p>Demo version – for GDPR reasons, this SCRIPT does not save the personal data of users or customers. Any change is reset automatically after 30 minutes. Please do not enter real data. Any technical logs kept by the hosting company are independent of this script; the information above describes only what the script does and does not do.</p>'
        . '</section>';
}
