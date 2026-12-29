<?php
declare(strict_types=1);

/**
 * Allow-list HTML sanitizer for the page editor (DOM based).
 * Keeps simple formatting tags only; strips scripts, styles, event handlers and unsafe links.
 */
function sanitize_html(string $html): string
{
    $html = trim($html);
    if ($html === '') { return ''; }
    if (!class_exists('DOMDocument')) { return nl2br(e(strip_tags($html))); }
    $allowed = [
        'p' => [], 'br' => [], 'hr' => [], 'h2' => [], 'h3' => [], 'h4' => [],
        'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 'small' => [],
        'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [],
        'a' => ['href', 'title'], 'img' => ['src', 'alt', 'width', 'height'],
        'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => [], 'td' => [],
    ];
    $drop = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'svg', 'math', 'link', 'meta', 'base', 'template', 'noscript'];
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
    libxml_clear_errors();
    $root = $doc->getElementById('__root') ?? $doc->documentElement;
    $walk = function (DOMNode $node) use (&$walk, $allowed, $drop, $doc): void {
        for ($i = $node->childNodes->length - 1; $i >= 0; $i--) {
            $child = $node->childNodes->item($i);
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);
                if (in_array($tag, $drop, true)) { $node->removeChild($child); continue; }
                $walk($child);
                if (!isset($allowed[$tag])) { // unwrap: keep text/children
                    while ($child->firstChild) { $node->insertBefore($child->firstChild, $child); }
                    $node->removeChild($child);
                    continue;
                }
                foreach (iterator_to_array($child->attributes) as $attr) {
                    $name = strtolower($attr->name);
                    if (!in_array($name, $allowed[$tag], true)) { $child->removeAttribute($attr->name); continue; }
                    if (in_array($name, ['href', 'src'], true)) {
                        $clean = preg_replace('/[\x00-\x20\x7f]+/', '', $attr->value);
                        if (!safe_link($clean, $name === 'src')) { $child->removeAttribute($attr->name); } else { $child->setAttribute($attr->name, $clean); }
                    }
                }
                if ($tag === 'a' && preg_match('~^https?://~i', $child->getAttribute('href'))) { $child->setAttribute('rel', 'noopener'); }
                if ($tag === 'img') { $child->setAttribute('loading', 'lazy'); }
            } elseif ($child instanceof DOMComment || $child instanceof DOMProcessingInstruction) {
                $node->removeChild($child);
            }
        }
    };
    $walk($root);
    $out = '';
    foreach ($root->childNodes as $c) { $out .= $doc->saveHTML($c); }
    return trim($out);
}
function safe_link(string $v, bool $isImage): bool
{
    $v = trim($v);
    if ($v === '' ) { return false; }
    if ($isImage) { return (bool)preg_match('~^(https?://|/)~i', $v); }
    return (bool)preg_match('~^(https?://|mailto:|tel:|/|#)~i', $v) || !preg_match('~^[a-z][a-z0-9+.\-]*:~i', $v);
}

/**
 * Tiny Markdown renderer for the "Full version" page (trusted file shipped with the script).
 * Supports headings, paragraphs, bold, italic, code, links, lists, tables, quotes and rules.
 */
function md_inline(string $s): string
{
    $s = e($s);
    $s = preg_replace('/`([^`]+)`/', '<code>$1</code>', $s);
    $s = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s);
    $s = preg_replace('/(?<![\w*])\*(?!\s)(.+?)\*(?!\w)/', '<em>$1</em>', $s);
    $s = preg_replace_callback('/\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/', fn($m) => '<a href="' . $m[2] . '" target="_blank" rel="noopener">' . $m[1] . '</a>', $s);
    $s = str_replace('❌', '<span class="no">❌</span>', $s);
    $s = str_replace('✅', '<span class="yes">✅</span>', $s);
    $s = str_replace('✗', '<span class="no">✗</span>', $s);
    $s = str_replace('✓', '<span class="yes">✓</span>', $s);
    $s = str_replace('🛠', '<span class="dev">🛠</span>', $s);
    return $s;
}
/**
 * Figure for a standalone "![alt](file.jpg)" line. Only bare file names are accepted.
 * App pages read assets/fullv/<file>. The docs builder sets DOCS_IMG_DIR and embeds the picture in the HTML.
 */
function md_figure(string $alt, string $file): string
{
    $file = basename($file);
    if (!preg_match('/^[A-Za-z0-9._-]+\.(jpg|png)$/', $file)) { return ''; }
    $path = APP_ROOT . '/assets/fullv/' . $file;
    if (defined('DOCS_IMG_DIR') && is_file(DOCS_IMG_DIR . '/' . $file)) { $path = DOCS_IMG_DIR . '/' . $file; }
    if (!is_file($path)) { return ''; }
    $size = @getimagesize($path) ?: [0, 0];
    if (defined('DOCS_IMG_DIR')) {
        $src = 'data:' . (str_ends_with($file, '.png') ? 'image/png' : 'image/jpeg') . ';base64,' . base64_encode((string)file_get_contents($path));
    } else {
        $src = base_path() . '/assets/fullv/' . $file;
    }
    $cls = str_starts_with($file, 'fv-doc') ? 'shot shot-doc' : 'shot';
    return '<figure class="' . $cls . '"><img src="' . e($src) . '" alt="' . e($alt) . '"'
        . ($size[0] ? ' width="' . (int)$size[0] . '" height="' . (int)$size[1] . '"' : '') . ' loading="lazy" decoding="async">'
        . '<figcaption>' . e($alt) . '</figcaption></figure>';
}
function markdown_to_html(string $md): string
{
    $lines = preg_split('/\r\n|\n|\r/', $md);
    $out = []; $para = []; $list = null; $table = []; $quote = [];
    $flushPara = function () use (&$para, &$out) { if ($para) { $out[] = '<p>' . md_inline(implode(' ', $para)) . '</p>'; $para = []; } };
    $flushList = function () use (&$list, &$out) { if ($list) { $out[] = '<' . $list[0] . '>' . implode('', array_map(fn($i) => '<li>' . md_inline($i) . '</li>', $list[1])) . '</' . $list[0] . '>'; $list = null; } };
    $flushQuote = function () use (&$quote, &$out) { if ($quote) { $out[] = '<blockquote><p>' . md_inline(implode(' ', $quote)) . '</p></blockquote>'; $quote = []; } };
    $flushTable = function () use (&$table, &$out) {
        if (!$table) { return; }
        $rows = array_map(fn($r) => array_map('trim', explode('|', trim(trim($r), '|'))), $table);
        $h = '<div class="table-wrap"><table><thead><tr>' . implode('', array_map(fn($c) => '<th>' . md_inline($c) . '</th>', $rows[0])) . '</tr></thead><tbody>';
        foreach (array_slice($rows, 2) as $r) { $h .= '<tr>' . implode('', array_map(fn($c) => '<td>' . md_inline($c) . '</td>', $r)) . '</tr>'; }
        $out[] = $h . '</tbody></table></div>'; $table = [];
    };
    $flushAll = function () use ($flushPara, $flushList, $flushQuote, $flushTable) { $flushPara(); $flushList(); $flushQuote(); $flushTable(); };
    $code = null;
    foreach ($lines as $line) {
        if ($code !== null) {
            if (trim($line) === '```') { $out[] = '<pre><code>' . e(implode("\n", $code)) . '</code></pre>'; $code = null; } else { $code[] = $line; }
            continue;
        }
        if (str_starts_with(trim($line), '```')) { $flushAll(); $code = []; continue; }
        $tl = trim($line);
        if ($tl === '') { $flushAll(); continue; }
        if (str_starts_with($tl, '|')) { $flushPara(); $flushList(); $flushQuote(); $table[] = $tl; continue; }
        $flushTable();
        if (preg_match('/^!\[([^\]]*)\]\(([^)\s]+)\)$/', $tl, $m)) { $flushAll(); $out[] = md_figure($m[1], $m[2]); continue; }
        if (preg_match('/^(#{1,4})\s+(.*)$/', $tl, $m)) { $flushAll(); $lv = strlen($m[1]); $out[] = "<h$lv>" . md_inline($m[2]) . "</h$lv>"; continue; }
        if (preg_match('/^(-{3,}|\*{3,})$/', $tl)) { $flushAll(); $out[] = '<hr>'; continue; }
        if (preg_match('/^>\s?(.*)$/', $tl, $m)) { $flushPara(); $flushList(); $quote[] = $m[1]; continue; }
        if (preg_match('/^[-*]\s+(.*)$/', $tl, $m)) { $flushPara(); if (!$list || $list[0] !== 'ul') { $flushList(); $list = ['ul', []]; } $list[1][] = $m[1]; continue; }
        if (preg_match('/^\d+\.\s+(.*)$/', $tl, $m)) { $flushPara(); if (!$list || $list[0] !== 'ol') { $flushList(); $list = ['ol', []]; } $list[1][] = $m[1]; continue; }
        $flushList(); $flushQuote();
        $para[] = $tl;
    }
    $flushAll();
    return implode("\n", $out);
}
