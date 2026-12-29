<?php
declare(strict_types=1);

/**
 * Site icon (favicon).
 * An uploaded icon is stored in /uploads as favicon-<date>-<rand>-{32,180,192}.png (square, made with GD),
 * and the three file names are kept in the setting "favicon". The uploads folder is part of the demo baseline,
 * so the icon is saved and reset like the logo.
 * With no uploaded icon the square-cropped logo is used; with no logo, a plain default icon.
 */
const FAVICON_SIZES = [32, 180, 192];

function favicon_uploaded(): array
{
    $d = json_decode(setting('favicon', ''), true);
    if (!is_array($d)) { return []; }
    $out = [];
    foreach (FAVICON_SIZES as $s) {
        $f = basename((string)($d[(string)$s] ?? ''));
        if ($f === '' || !is_file(APP_ROOT . '/uploads/' . $f)) { return []; }
        $out[$s] = $f;
    }
    return $out;
}

function favicon_ver(): string
{
    $u = favicon_uploaded();
    if ($u) { $v = setting('favicon_ver'); return $v !== '' ? $v : substr(md5(implode('|', $u)), 0, 8); }
    $logo = basename(setting('logo'));
    if ($logo !== '' && is_file(APP_ROOT . '/uploads/' . $logo)) { return 'l' . substr(md5($logo . filemtime(APP_ROOT . '/uploads/' . $logo)), 0, 7); }
    return 'default';
}

/** <link> tags for the public and admin <head>. */
function favicon_links_html(): string
{
    $v = '?v=' . favicon_ver();
    $b = base_path();
    return '<link rel="icon" href="' . e($b . '/favicon.ico' . $v) . '" sizes="any">' . "\n"
        . '<link rel="icon" type="image/png" sizes="32x32" href="' . e($b . '/favicon-32.png' . $v) . '">' . "\n"
        . '<link rel="icon" type="image/png" sizes="192x192" href="' . e($b . '/favicon-192.png' . $v) . '">' . "\n"
        . '<link rel="apple-touch-icon" sizes="180x180" href="' . e($b . '/apple-touch-icon.png' . $v) . '">' . "\n";
}

/** Load an image (PNG/JPG/WebP/GIF/BMP, or an ICO that holds a PNG or BMP) into a GD image. */
function favicon_load(string $file)
{
    $data = (string)@file_get_contents($file);
    if ($data === '') { return false; }
    if (substr($data, 0, 4) === "\x00\x00\x01\x00") {
        $count = unpack('v', substr($data, 4, 2))[1];
        $best = null;
        for ($i = 0; $i < $count; $i++) {
            $e = substr($data, 6 + 16 * $i, 16);
            if (strlen($e) < 16) { break; }
            $w = ord($e[0]) ?: 256;
            $size = unpack('V', substr($e, 8, 4))[1];
            $off = unpack('V', substr($e, 12, 4))[1];
            if ($best === null || $w > $best[0]) { $best = [$w, substr($data, $off, $size)]; }
        }
        if ($best === null) { return false; }
        $blob = $best[1];
        if (substr($blob, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            // BMP inside ICO: add a BITMAPFILEHEADER. The stored height is doubled (XOR + AND mask).
            $hdr = unpack('Vsize/Vwidth/Vheight', substr($blob, 0, 12));
            if (($hdr['size'] ?? 0) >= 40) {
                $half = (int)($hdr['height'] / 2);
                $blob = substr_replace($blob, pack('V', $half), 8, 4);
                $blob = 'BM' . pack('V', 14 + strlen($blob)) . pack('vv', 0, 0) . pack('V', 14 + 40) . $blob;
            }
        }
        $data = $blob;
    }
    return @imagecreatefromstring($data);
}

/** Centre-crop to a square and resize to $size. Returns a truecolor image with alpha. */
function favicon_square($src, int $size)
{
    $w = imagesx($src); $h = imagesy($src);
    $side = min($w, $h);
    $dst = imagecreatetruecolor($size, $size);
    imagealphablending($dst, false); imagesavealpha($dst, true);
    imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
    imagecopyresampled($dst, $src, 0, 0, (int)(($w - $side) / 2), (int)(($h - $side) / 2), $size, $size, $side, $side);
    return $dst;
}

function favicon_default(int $size)
{
    $im = imagecreatetruecolor($size, $size);
    imagealphablending($im, true); imagesavealpha($im, true);
    imagefill($im, 0, 0, imagecolorallocate($im, 0x3d, 0x39, 0x97));
    $white = imagecolorallocate($im, 255, 255, 255);
    $font = 5; $text = 'TB';
    $tw = imagefontwidth($font) * strlen($text); $th = imagefontheight($font);
    $scale = max(1, (int)floor($size * 0.55 / $tw));
    $tmp = imagecreatetruecolor($tw, $th);
    imagefill($tmp, 0, 0, imagecolorallocate($tmp, 0x3d, 0x39, 0x97));
    imagestring($tmp, $font, 0, 0, $text, $white);
    imagecopyresampled($im, $tmp, (int)(($size - $tw * $scale) / 2), (int)(($size - $th * $scale) / 2), 0, 0, $tw * $scale, $th * $scale, $tw, $th);
    return $im;
}

/** PNG bytes of the icon at $size: uploaded icon, else square-cropped logo, else default. */
function favicon_png(int $size): string
{
    $img = false;
    $u = favicon_uploaded();
    if ($u) { $img = @imagecreatefrompng(APP_ROOT . '/uploads/' . $u[$size]); }
    if (!$img) {
        $logo = basename(setting('logo'));
        if ($logo !== '' && is_file(APP_ROOT . '/uploads/' . $logo)) {
            $src = @imagecreatefromstring((string)file_get_contents(APP_ROOT . '/uploads/' . $logo));
            if ($src) { $img = favicon_square($src, $size); }
        }
    }
    if (!$img) { $img = favicon_default($size); }
    ob_start(); imagepng($img, null, 6); return (string)ob_get_clean();
}

/** Wrap a 32x32 PNG in an ICO container. */
function favicon_ico(string $png): string
{
    return pack('vvv', 0, 1, 1) . pack('CCCCvvVV', 32, 32, 0, 0, 1, 32, strlen($png), 22) . $png;
}

/** Serve /favicon.ico, /favicon-32.png, /favicon-192.png, /apple-touch-icon.png. */
function favicon_serve(string $path): void
{
    $size = $path === 'apple-touch-icon.png' ? 180 : ($path === 'favicon-192.png' ? 192 : 32);
    if (!function_exists('imagecreatetruecolor')) {
        // No GD: send the uploaded icon or the logo as it is, so the address never returns 404.
        $u = favicon_uploaded();
        $f = $u ? $u[32] : basename(setting('logo'));
        if ($f !== '' && is_file(APP_ROOT . '/uploads/' . $f)) {
            $mime = (string)(mime_content_type(APP_ROOT . '/uploads/' . $f) ?: 'image/png');
            header('Content-Type: ' . (str_ends_with($f, '.ico') ? 'image/x-icon' : $mime));
            readfile(APP_ROOT . '/uploads/' . $f);
            exit;
        }
        http_response_code(204);
        exit;
    }
    $png = favicon_png($size);
    if ($path === 'favicon.ico') { header('Content-Type: image/x-icon'); echo favicon_ico($png); }
    else { header('Content-Type: image/png'); echo $png; }
    exit;
}

/** Admin: store an uploaded icon as three square PNGs. Returns '' or an error starting with "!". */
function favicon_store(array $f): string
{
    if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) { return '!Upload failed (the file may be too big for your hosting).'; }
    if ($f['size'] > 5 * 1024 * 1024) { return '!The icon is larger than 5 MB.'; }
    $src = favicon_load($f['tmp_name']);
    if (!$src) { return '!Only PNG, JPG, WEBP or ICO icons are accepted.'; }
    if (!function_exists('imagecreatetruecolor')) { return '!The hosting has no GD image library, so icons cannot be resized.'; }
    $stamp = date('Ymd') . '-' . bin2hex(random_bytes(5));
    $names = [];
    foreach (FAVICON_SIZES as $s) {
        $name = 'favicon-' . $stamp . '-' . $s . '.png';
        $sq = favicon_square($src, $s);
        if (!@imagepng($sq, APP_ROOT . '/uploads/' . $name, 6)) { return '!Could not save the icon. Check that the uploads folder is writable.'; }
        @chmod(APP_ROOT . '/uploads/' . $name, 0644);
        $names[(string)$s] = $name;
    }
    favicon_delete_files();
    setting_set('favicon', json_encode($names));
    setting_set('favicon_ver', substr(md5($stamp), 0, 8));
    demo_note_change();
    return '';
}

function favicon_delete_files(): void
{
    foreach (favicon_uploaded() as $f) { @unlink(APP_ROOT . '/uploads/' . $f); }
}

function favicon_remove(): void
{
    favicon_delete_files();
    setting_set('favicon', '');
    setting_set('favicon_ver', substr(md5((string)microtime(true)), 0, 8));
    demo_note_change();
}

/**
 * Some hosts answer /favicon.ico themselves with a 404 page before .htaccess runs.
 * A real favicon.ico file in the site root is served by the host directly, so keep one in sync
 * with the current icon (uploaded icon, else square-cropped logo, else default).
 */
function favicon_sync_root_file(): void
{
    if (!function_exists('imagecreatetruecolor')) { return; }
    $file = APP_ROOT . '/favicon.ico';
    $stateFile = APP_ROOT . '/storage/favicon-root.ver';
    $ver = favicon_ver();
    if (is_file($file) && is_file($stateFile) && trim((string)@file_get_contents($stateFile)) === $ver) { return; }
    $ico = favicon_ico(favicon_png(32));
    if (@file_put_contents($file, $ico, LOCK_EX) !== false) {
        @chmod($file, 0644);
        @file_put_contents($stateFile, $ver, LOCK_EX);
    }
}
