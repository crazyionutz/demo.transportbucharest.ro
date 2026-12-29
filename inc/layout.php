<?php
declare(strict_types=1);

/** Turn a menu URL ("/about", "https://…", "tel:…") into a real link. */
function menu_href(string $u): string
{
    $u = trim($u);
    if ($u === '' || $u === '/') { return url(''); }
    if (str_starts_with($u, '/')) { return url(substr($u, 1)); }
    if (preg_match('~^(https?://|mailto:|tel:)~i', $u)) { return $u; }
    return url($u);
}

function page_head(array $o): void
{
    $company = setting('company_name', 'Transport');
    $title = $o['title'] ?? $company;
    $desc = $o['desc'] ?? '';
    $canonical = abs_url($o['path'] ?? '');
    $logo = setting('logo');
    $ogImage = $logo !== '' ? abs_url('') . 'uploads/' . rawurlencode($logo) : '';
    $c1 = hex_color(setting('color_primary'), '#3d3997');
    $c2 = hex_color(setting('color_dark'), '#292850');
    $c3 = hex_color(setting('color_accent'), '#c10072');
    $c4 = hex_color(setting('color_bg'), '#f7f7fb');
    $current = '/' . ($o['path'] ?? '');
    ?><!doctype html>
<html lang="<?= e($o['lang'] ?? 'en') ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<?php if (!empty($o['robots'])): ?><meta name="robots" content="<?= e($o['robots']) ?>">
<?php endif; ?>
<?php if ($desc !== ''): ?><meta name="description" content="<?= e($desc) ?>">
<?php endif; ?>
<?= favicon_links_html() ?><link rel="canonical" href="<?= e($canonical) ?>">
<?php foreach ($o['alternates'] ?? [] as $hl => $href): ?><link rel="alternate" hreflang="<?= e($hl) ?>" href="<?= e($href) ?>">
<?php endforeach; ?>
<meta property="og:type" content="website">
<meta property="og:locale" content="<?= ($o['lang'] ?? 'en') === 'ro' ? 'ro_RO' : 'en_US' ?>">
<meta property="og:site_name" content="<?= e($company) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<?php if ($desc !== ''): ?><meta property="og:description" content="<?= e($desc) ?>">
<?php endif; ?>
<meta property="og:url" content="<?= e($canonical) ?>">
<?php if ($ogImage !== ''): ?><meta property="og:image" content="<?= e($ogImage) ?>">
<?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="<?= e($c1) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/site.css')) ?>">
<style>:root{--primary:<?= $c1 ?>;--dark:<?= $c2 ?>;--accent:<?= $c3 ?>;--bg:<?= $c4 ?>}</style>
<?php foreach ($o['jsonld'] ?? [] as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endforeach; ?>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<?php if (DEMO_MODE): ?><div class="demo-strip">Demo: try the <a href="<?= e(url('demo')) ?>">admin and client accounts</a> · <a href="<?= e(url('portal')) ?>">client portal</a> · <a href="<?= e(base_path() . '/admin/') ?>">admin</a></div><?php endif; ?>
<header class="site-header">
  <div class="wrap header-row">
    <a class="brand" href="<?= e(url('')) ?>">
      <?php if ($logo !== ''): ?><img src="<?= e(upload_url($logo)) ?>" alt="<?= e($company) ?>" height="40"><span class="brand-name"><?= e($company) ?></span><?php else: ?><span class="brand-mark" aria-hidden="true">➜</span><span><?= e($company) ?></span><?php endif; ?>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav">Menu</button>
    <nav id="site-nav" class="site-nav" aria-label="Main">
      <ul>
      <?php foreach (menu_items_visible('menu_header') as $m): $href = menu_href((string)($m['url'] ?? '')); ?>
        <li><a href="<?= e($href) ?>"<?= rtrim($current, '/') === rtrim((string)($m['url'] ?? ''), '/') ? ' aria-current="page"' : '' ?>><?= e((string)($m['label'] ?? '')) ?></a></li>
      <?php endforeach; ?>
        <li><a class="btn btn-accent" href="<?= e(url('book')) ?>">Book now</a></li>
      </ul>
    </nav>
  </div>
</header>
<main id="main">
<?php $fl = flashes(); if ($fl !== ''): ?><div class="wrap flash-wrap"><?= $fl ?></div><?php endif; ?>
<?php
}

function page_foot(): void
{
    $company = setting('company_name', 'Transport');
    $phone = setting('company_phone'); $email = setting('company_email');
    $wa = wa_link();
    ?>
</main>
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div>
      <p class="footer-brand"><?= e($company) ?></p>
      <p><?= e(setting('footer_text')) ?></p>
    </div>
    <div>
      <p class="footer-h"><?= e(footer_heading('footer_col_contact', 'Contact')) ?></p>
      <address>
        <?php if ($phone !== ''): ?><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a><br><?php endif; ?>
        <?php if ($email !== ''): ?><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><br><?php endif; ?>
        <?= e(trim(setting('address') . ', ' . setting('city') . ', ' . setting('country'), ', ')) ?><br>
        <?= e(setting('hours')) ?>
      </address>
    </div>
    <div>
      <p class="footer-h"><?= e(footer_heading('footer_col_links', 'Links')) ?></p>
      <ul class="footer-links">
      <?php foreach (menu_items_visible('footer_links') as $m): ?>
        <li><a href="<?= e(menu_href((string)($m['url'] ?? ''))) ?>"><?= e((string)($m['label'] ?? '')) ?></a></li>
      <?php endforeach; ?>
      </ul>
    </div>
    <div>
      <p class="footer-h"><?= e(footer_heading('footer_col_newsletter', 'Newsletter')) ?></p>
      <?= gdpr_notice_html() ?>
      <form class="newsletter" method="post" action="<?= e(url('newsletter')) ?>">
        <?= csrf_field() ?><?= antispam_fields('newsletter') ?>
        <label class="sr" for="nl-email">E-mail address</label>
        <input id="nl-email" type="email" name="email" required maxlength="190" placeholder="your@email.com">
        <label class="check"><input type="checkbox" name="consent" value="1" required> I agree to receive news by e-mail.</label>
        <button class="btn" type="submit">Subscribe</button>
      </form>
    </div>
  </div>
  <div class="wrap footer-bottom">
    <?= footer_copyright_html() ?>
    <span class="credit"><?= DEMO_MODE ? '<a href="https://transportbucharest.ro" rel="noopener">transportbucharest.ro</a> – Licensed demo' : powered_by_html() ?></span>
  </div>
  <div class="wrap"><?php if (DEMO_MODE): ?><p class="uc-footer"><a href="<?= e(url('use-cases')) ?>">Use cases &amp; industries</a> · <a href="<?= e(url('ro/use-cases')) ?>" lang="ro" hreflang="ro">Domenii de utilizare</a></p><?php endif; ?><?= free_footer_link_html() ?><?= demo_notice_html() ?><?= demo_reset_notice_html() ?><?= flow_daily_note_html() ?><?= gdpr_notice_html() ?></div>
</footer>
<?php if ($wa !== ''): ?>
<a class="wa-float" href="<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
  <svg viewBox="0 0 32 32" width="30" height="30" aria-hidden="true"><path fill="#fff" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.7c-2 0-4-.6-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.7 10.7 0 1 1 16 26.7zm5.9-8c-.3-.2-1.9-1-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7 0a8.8 8.8 0 0 1-4.4-3.8c-.3-.6.3-.5 1-1.7.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.6 3.6 0 0 0-1.1 2.7 6.3 6.3 0 0 0 1.3 3.3 14.4 14.4 0 0 0 5.5 4.9c2 .9 2.8 1 3.9.8a3.3 3.3 0 0 0 2.1-1.5 2.7 2.7 0 0 0 .2-1.5c-.1-.2-.3-.3-.7-.5z"/></svg>
</a>
<?php endif; ?>
<script src="<?= e(asset('assets/site.js')) ?>" defer></script>
</body>
</html>
<?php
}

function page_hero(string $title, string $intro, bool $big = false, string $cta = ''): void
{
    ?><section class="hero<?= $big ? ' hero-big' : '' ?>"><div class="wrap">
    <h1><?= e($title) ?></h1>
    <?php if ($intro !== ''): ?><p class="lead"><?= e($intro) ?></p><?php endif; ?>
    <?= $cta ?>
    </div></section><?php
}
