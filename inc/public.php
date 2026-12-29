<?php
declare(strict_types=1);

/** No custom 404 page in this demo (owners can add their own): plain status + short text. */
function not_found(): never
{
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Not found');
}
function get_page(string $slug, ?string $kind = null): ?array
{
    $sql = 'SELECT * FROM ' . t('pages') . ' WHERE slug = ? AND published = 1';
    $params = [$slug];
    if ($kind !== null) { $sql .= ' AND kind = ?'; $params[] = $kind; }
    $r = q($sql, $params)->fetch();
    return $r ?: null;
}
function meta_for(array $pg): array
{
    return ['title' => $pg['meta_title'] !== '' ? $pg['meta_title'] : $pg['title'] . ' | ' . setting('company_name'),
            'desc' => $pg['meta_desc'] !== '' ? $pg['meta_desc'] : $pg['intro']];
}
function local_business_ld(): array
{
    $ld = ['@context' => 'https://schema.org', '@type' => 'LocalBusiness', 'name' => setting('company_name'), 'url' => abs_url(''),
        'telephone' => setting('company_phone'), 'email' => setting('company_email'),
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => setting('address'), 'addressLocality' => setting('city'), 'addressCountry' => setting('country')]];
    if (setting('logo') !== '') { $ld['logo'] = abs_url('') . 'uploads/' . rawurlencode(setting('logo')); $ld['image'] = $ld['logo']; }
    return $ld;
}
function breadcrumb_ld(array $items): array
{
    $list = [];
    foreach ($items as $i => [$name, $path]) { $list[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => abs_url($path)]; }
    return ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list];
}
function cta_buttons(): string
{
    $h = '<p class="cta"><a class="btn btn-accent btn-lg" href="' . e(url('book')) . '">Book a transfer</a>';
    if (wa_link() !== '') { $h .= ' <a class="btn btn-ghost btn-lg" href="' . e(wa_link()) . '" target="_blank" rel="noopener">WhatsApp us</a>'; }
    return $h . '</p>';
}
/* ---------------- Pages ---------------- */
function render_home(): void
{
    $pg = get_page('home') ?? not_found();
    $m = meta_for($pg);
    page_head(['title' => $m['title'], 'desc' => $m['desc'], 'path' => '', 'jsonld' => [local_business_ld()]]);
    page_hero($pg['title'], $pg['intro'], true, cta_buttons());
    $transfers = q('SELECT slug, title, intro FROM ' . t('pages') . " WHERE kind = 'transfer' AND published = 1 ORDER BY sort, id LIMIT 6")->fetchAll();
    ?>
    <section class="wrap section prose"><?= $pg['body'] ?></section>
    <?php if ($transfers): ?>
    <section class="section alt"><div class="wrap">
      <h2>Popular airport transfers</h2>
      <div class="cards"><?php foreach ($transfers as $tr): ?>
        <article class="card"><h3><a href="<?= e(url('airport-transfers/' . $tr['slug'])) ?>"><?= e($tr['title']) ?></a></h3><p><?= e($tr['intro']) ?></p></article>
      <?php endforeach; ?></div>
      <p><a href="<?= e(url('airport-transfers')) ?>">All routes →</a></p>
    </div></section>
    <?php endif; ?>
    <?= use_cases_teaser_html() ?>
    <section class="section band"><div class="wrap"><h2>Ready to travel?</h2><p>Send your request now — it takes one minute.</p><?= cta_buttons() ?></div></section>
    <?php
    page_foot();
}

function render_page(string $slug): void
{
    $pg = get_page($slug, 'page') ?? not_found();
    $m = meta_for($pg);
    page_head(['title' => $m['title'], 'desc' => $m['desc'], 'path' => $slug, 'jsonld' => [breadcrumb_ld([['Home', ''], [$pg['title'], $slug]])]]);
    page_hero($pg['title'], $pg['intro']);
    echo '<section class="wrap section prose">' . $pg['body'] . '</section>';
    page_foot();
}

function render_transfers(): void
{
    $pg = get_page('airport-transfers') ?? not_found();
    $m = meta_for($pg);
    $list = q('SELECT slug, title, intro FROM ' . t('pages') . " WHERE kind = 'transfer' AND published = 1 ORDER BY sort, id")->fetchAll();
    page_head(['title' => $m['title'], 'desc' => $m['desc'], 'path' => 'airport-transfers', 'jsonld' => [breadcrumb_ld([['Home', ''], [$pg['title'], 'airport-transfers']])]]);
    page_hero($pg['title'], $pg['intro'], false, cta_buttons());
    echo '<section class="wrap section"><div class="prose">' . $pg['body'] . '</div><div class="cards">';
    foreach ($list as $tr) {
        echo '<article class="card"><h2 class="h3"><a href="' . e(url('airport-transfers/' . $tr['slug'])) . '">' . e($tr['title']) . '</a></h2><p>' . e($tr['intro']) . '</p></article>';
    }
    echo '</div></section>';
    page_foot();
}

function render_transfer(string $slug): void
{
    $pg = get_page($slug, 'transfer') ?? not_found();
    $m = meta_for($pg);
    $path = 'airport-transfers/' . $slug;
    $service = ['@context' => 'https://schema.org', '@type' => 'Service', 'serviceType' => 'Airport transfer', 'name' => $pg['title'], 'description' => $pg['intro'],
        'provider' => ['@type' => 'LocalBusiness', 'name' => setting('company_name'), 'url' => abs_url('')], 'url' => abs_url($path)];
    page_head(['title' => $m['title'], 'desc' => $m['desc'], 'path' => $path, 'jsonld' => [$service, breadcrumb_ld([['Home', ''], ['Airport transfers', 'airport-transfers'], [$pg['title'], $path]])]]);
    page_hero($pg['title'], $pg['intro'], false, cta_buttons());
    echo '<nav class="wrap crumbs" aria-label="Breadcrumb"><a href="' . e(url('')) . '">Home</a> › <a href="' . e(url('airport-transfers')) . '">Airport transfers</a> › <span>' . e($pg['title']) . '</span></nav>';
    echo '<section class="wrap section prose">' . $pg['body'] . '</section>';
    page_foot();
}

function render_faq(): void
{
    $pg = get_page('faq') ?? not_found();
    $m = meta_for($pg);
    $faqs = q('SELECT question, answer FROM ' . t('faqs') . ' ORDER BY sort, id')->fetchAll();
    $ld = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']]], $faqs)];
    page_head(['title' => $m['title'], 'desc' => $m['desc'], 'path' => 'faq', 'jsonld' => $faqs ? [$ld] : []]);
    page_hero($pg['title'], $pg['intro']);
    echo '<section class="wrap section narrow">';
    if ($pg['body'] !== '') { echo '<div class="prose">' . $pg['body'] . '</div>'; }
    foreach ($faqs as $f) { echo '<details class="faq"><summary>' . e($f['question']) . '</summary><p>' . nl2br(e($f['answer'])) . '</p></details>'; }
    echo '</section>';
    page_foot();
}

function render_gallery(): void
{
    $pg = get_page('gallery') ?? not_found();
    $m = meta_for($pg);
    $imgs = q('SELECT file, caption FROM ' . t('gallery') . ' ORDER BY sort, id')->fetchAll();
    page_head(['title' => $m['title'], 'desc' => $m['desc'], 'path' => 'gallery']);
    page_hero($pg['title'], $pg['intro']);
    echo '<section class="wrap section">';
    if ($pg['body'] !== '') { echo '<div class="prose">' . $pg['body'] . '</div>'; }
    echo '<div class="gallery">';
    foreach ($imgs as $g) {
        echo '<figure><a href="' . e(upload_url($g['file'])) . '"><img src="' . e(upload_url($g['file'])) . '" alt="' . e($g['caption']) . '" loading="lazy" width="600" height="400"></a>' . ($g['caption'] !== '' ? '<figcaption>' . e($g['caption']) . '</figcaption>' : '') . '</figure>';
    }
    echo '</div></section>';
    page_foot();
}

function render_contact(): void
{
    $pg = get_page('contact') ?? not_found();
    $m = meta_for($pg);
    page_head(['title' => $m['title'], 'desc' => $m['desc'], 'path' => 'contact', 'jsonld' => [local_business_ld()]]);
    page_hero($pg['title'], $pg['intro']);
    $phone = setting('company_phone'); $email = setting('company_email');
    ?>
    <section class="wrap section two-col">
      <div>
      <?= gdpr_notice_html() ?>
        <form class="form" method="post" action="<?= e(url('contact')) ?>">
          <?= csrf_field() ?><?= antispam_fields('contact') ?>
          <label>Name <input name="name" required maxlength="120" autocomplete="name"></label>
          <label>E-mail <input type="email" name="email" required maxlength="190" autocomplete="email"></label>
          <label>Phone (optional) <input type="tel" name="phone" maxlength="40" autocomplete="tel"></label>
          <label>Message <textarea name="message" required minlength="5" maxlength="4000" rows="6"></textarea></label>
          <button class="btn" type="submit">Send message</button>
        </form>
      </div>
      <aside class="card">
        <h2 class="h3">Talk to us</h2>
        <?php if ($phone !== ''): ?><p>Phone: <a href="tel:<?= e(preg_replace('/[^\d+]/', '', $phone)) ?>"><?= e($phone) ?></a></p><?php endif; ?>
        <?php if ($email !== ''): ?><p>E-mail: <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p><?php endif; ?>
        <?php if (wa_link() !== ''): ?><p><a class="btn btn-ghost" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">Message us on WhatsApp</a></p><?php endif; ?>
        <p><?= e(trim(setting('address') . ', ' . setting('city') . ', ' . setting('country'), ', ')) ?></p>
        <p><?= e(setting('hours')) ?></p>
        <?= $pg['body'] !== '' ? '<div class="prose">' . $pg['body'] . '</div>' : '' ?>
      </aside>
    </section>
    <?php
    page_foot();
}

function render_book(array $old = [], array $errors = []): void
{
    $pg = get_page('book') ?? not_found();
    $m = meta_for($pg);
    page_head(['title' => $m['title'], 'desc' => $m['desc'], 'path' => 'book']);
    page_hero($pg['title'], $pg['intro']);
    $v = fn($k, $d = '') => e((string)($old[$k] ?? $d));
    $today = date('Y-m-d');
    ?>
    <section class="wrap section narrow">
      <?php if ($errors): ?><div class="alert alert-err" role="alert"><p>Please check:</p><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
      <?= $pg['body'] !== '' ? '<div class="prose">' . $pg['body'] . '</div>' : '' ?>
      <?= gdpr_notice_html() ?>
      <form class="form booking" method="post" action="<?= e(url('book')) ?>">
        <?= csrf_field() ?><?= antispam_fields('booking') ?>
        <fieldset><legend>Your trip</legend>
          <div class="row">
            <label class="radio"><input type="radio" name="trip_type" value="oneway" <?= ($old['trip_type'] ?? 'oneway') === 'oneway' ? 'checked' : '' ?>> One way</label>
            <label class="radio"><input type="radio" name="trip_type" value="return" <?= ($old['trip_type'] ?? '') === 'return' ? 'checked' : '' ?>> Return trip</label>
          </div>
          <label>Pick-up address or place <input name="pickup" required maxlength="250" value="<?= $v('pickup') ?>" placeholder="e.g. Airport, arrivals hall"></label>
          <label>Drop-off address or place <input name="dropoff" required maxlength="250" value="<?= $v('dropoff') ?>" placeholder="e.g. Hotel name and street"></label>
          <div class="grid2">
            <label>Date <input type="date" name="pickup_date" required min="<?= $today ?>" value="<?= $v('pickup_date') ?>"></label>
            <label>Time <input type="time" name="pickup_time" required value="<?= $v('pickup_time') ?>"></label>
          </div>
          <div class="grid2 return-fields">
            <label>Return date <input type="date" name="return_date" min="<?= $today ?>" value="<?= $v('return_date') ?>"></label>
            <label>Return time <input type="time" name="return_time" value="<?= $v('return_time') ?>"></label>
          </div>
          <div class="grid3">
            <label>Flight number (optional) <input name="flight" maxlength="20" value="<?= $v('flight') ?>" placeholder="e.g. AB1234"></label>
            <label>Passengers <input type="number" name="passengers" min="1" max="50" required value="<?= $v('passengers', '1') ?>"></label>
            <label>Suitcases <input type="number" name="luggage" min="0" max="50" value="<?= $v('luggage', '1') ?>"></label>
          </div>
        </fieldset>
        <fieldset><legend>Your details</legend>
          <label>Full name <input name="name" required maxlength="120" autocomplete="name" value="<?= $v('name') ?>"></label>
          <div class="grid2">
            <label>E-mail <input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= $v('email') ?>"></label>
            <label>Phone (with country code) <input type="tel" name="phone" required maxlength="40" autocomplete="tel" value="<?= $v('phone') ?>"></label>
          </div>
          <label>Notes (child seats, extra luggage, name sign…) <textarea name="notes" maxlength="2000" rows="4"><?= $v('notes') ?></textarea></label>
          <label class="check"><input type="checkbox" name="agree" value="1" required> <span>I agree that my details are used to handle this booking request (<a href="<?= e(url('privacy')) ?>">privacy policy</a>).</span></label>
        </fieldset>
        <p class="hint">This is a booking request. We confirm availability and the price by e-mail or phone. No payment is taken online.</p>
        <button class="btn btn-accent btn-lg" type="submit">Send booking request</button>
      </form>
    </section>
    <?php
    page_foot();
}

/* ---------------- Form handlers ---------------- */
function spam_exit(string $back): never
{
    // Quietly pretend success to bots; nothing is saved.
    flash('Thank you! Your message was received.');
    redirect($back);
}

function handle_booking(): void
{
    csrf_check();
    if (!antispam_ok('booking')) { spam_exit(url('book')); }
    $d = [];
    foreach (['trip_type' => 10, 'pickup' => 250, 'dropoff' => 250, 'pickup_date' => 10, 'pickup_time' => 5, 'return_date' => 10, 'return_time' => 5, 'flight' => 20, 'passengers' => 3, 'luggage' => 3, 'name' => 120, 'email' => 190, 'phone' => 40, 'notes' => 2000] as $k => $max) { $d[$k] = post($k, $max); }
    $d['trip_type'] = $d['trip_type'] === 'return' ? 'return' : 'oneway';
    $err = [];
    if ($d['pickup'] === '') { $err[] = 'Pick-up place is required.'; }
    if ($d['dropoff'] === '') { $err[] = 'Drop-off place is required.'; }
    $date = DateTime::createFromFormat('!Y-m-d', $d['pickup_date']);
    if (!$date || $date->format('Y-m-d') !== $d['pickup_date'] || $d['pickup_date'] < date('Y-m-d')) { $err[] = 'Choose a valid pick-up date (today or later).'; }
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $d['pickup_time'])) { $err[] = 'Choose a valid pick-up time.'; }
    if ($d['trip_type'] === 'return') {
        $rd = DateTime::createFromFormat('!Y-m-d', $d['return_date']);
        if (!$rd || $rd->format('Y-m-d') !== $d['return_date'] || $d['return_date'] < $d['pickup_date']) { $err[] = 'Choose a valid return date (same day or after the pick-up).'; }
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $d['return_time'])) { $err[] = 'Choose a valid return time.'; }
    } else { $d['return_date'] = ''; $d['return_time'] = ''; }
    $pax = (int)$d['passengers']; $lug = (int)$d['luggage'];
    if ($pax < 1 || $pax > 50) { $err[] = 'Passengers must be between 1 and 50.'; }
    if ($lug < 0 || $lug > 50) { $err[] = 'Suitcases must be between 0 and 50.'; }
    if (mb_strlen($d['name']) < 2) { $err[] = 'Please write your name.'; }
    if (!valid_email($d['email'])) { $err[] = 'Please write a valid e-mail address.'; }
    if (!preg_match('/^[+0-9 ()\-.]{6,40}$/', $d['phone'])) { $err[] = 'Please write a valid phone number.'; }
    if (post('agree') !== '1') { $err[] = 'Please tick the privacy checkbox.'; }
    if ($err) { render_book($d, $err); return; }
    if (!rate_ok('booking', 5, 3600)) { render_book($d, ['Too many requests from your connection. Please call or e-mail us.']); return; }

    $ref = booking_ref();
    $now = date('Y-m-d H:i:s');
    if (!DEMO_MODE) {
        // Free edition: real booking, saved and e-mailed.
        q('INSERT INTO ' . t('bookings') . ' (ref, name, email, phone, trip_type, pickup, dropoff, pickup_date, pickup_time, return_date, return_time, flight, passengers, luggage, notes, admin_note, created_at, updated_at, ip_hash) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,\'\',?,?,?)',
            [$ref, $d['name'], $d['email'], $d['phone'], $d['trip_type'], $d['pickup'], $d['dropoff'], $d['pickup_date'], $d['pickup_time'],
             $d['return_date'] ?: null, $d['return_time'] ?: null, $d['flight'], $pax, $lug, $d['notes'], $now, $now, client_ip_hash()]);
        [$ok, $msg] = mail_booking_to_operator($ref, $d);
        q('UPDATE ' . t('bookings') . ' SET mail_status = ? WHERE ref = ?', [($ok ? 'Operator e-mail sent' : 'Operator e-mail FAILED: ' . mb_substr($msg, 0, 200)), $ref]);
        if (setting('customer_ack', '1') === '1') { mail_booking_ack_to_customer($ref, $d); }
        flash("Thank you! Your booking request $ref was received. We will contact you soon to confirm.");
        redirect(url('book'));
    }
    // Demo / GDPR: placeholder row for the admin list. Visitor details are not stored and no e-mail is sent.
    q('INSERT INTO ' . t('bookings') . ' (ref, name, email, phone, trip_type, pickup, dropoff, pickup_date, pickup_time, return_date, return_time, flight, passengers, luggage, notes, admin_note, created_at, updated_at, ip_hash) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,\'\',?,?,?)',
        [$ref, 'Demo visitor', 'demo@example.invalid', '', $d['trip_type'], 'Demo pick-up', 'Demo drop-off', $d['pickup_date'], $d['pickup_time'],
         $d['return_date'] ?: null, $d['return_time'] ?: null, '', $pax, $lug, '', $now, $now, '']);
    q('UPDATE ' . t('bookings') . ' SET mail_status = ? WHERE ref = ?', ['Demo: no e-mail sent and no personal details stored', $ref]);
    flash("Demo confirmation $ref: this demo does not save the details you entered, and no e-mail was sent. Please do not enter real personal data.");
    redirect(url('book'));
}

function handle_contact(): void
{
    csrf_check();
    if (!antispam_ok('contact')) { spam_exit(url('contact')); }
    $name = post('name', 120); $email = post('email', 190); $phone = post('phone', 40); $msg = post('message', 4000);
    if (mb_strlen($name) < 2 || !valid_email($email) || mb_strlen($msg) < 5) { flash('Please fill in your name, a valid e-mail and a message.', 'err'); redirect(url('contact')); }
    if (!rate_ok('contact', 5, 3600)) { flash('Too many messages from your connection. Please try later.', 'err'); redirect(url('contact')); }
    if (!DEMO_MODE) {
        q('INSERT INTO ' . t('contacts') . ' (name, email, phone, message, created_at, ip_hash) VALUES (?,?,?,?,?,?)', [$name, $email, $phone, $msg, date('Y-m-d H:i:s'), client_ip_hash()]);
        mail_contact_to_operator($name, $email, $phone, $msg);
        flash('Thank you! Your message was received. We will reply soon.');
        redirect(url('contact'));
    }
    q('INSERT INTO ' . t('contacts') . ' (name, email, phone, message, created_at, ip_hash) VALUES (?,?,?,?,?,?)', ['Demo visitor', 'demo@example.invalid', '', 'Demo message. The visitor\'s text was not stored.', date('Y-m-d H:i:s'), '']);
    flash('Demo confirmation: this demo does not save your message or contact details, and no e-mail was sent. Please do not enter real personal data.');
    redirect(url('contact'));
}

function handle_newsletter(): void
{
    csrf_check();
    $back = $_SERVER['HTTP_REFERER'] ?? '';
    $origin = preg_replace('~^(https?://[^/]+).*$~i', '$1', SITE_URL);
    if (!is_string($back) || !str_starts_with($back, $origin)) { $back = url(''); }
    if (!antispam_ok('newsletter')) { flash('Thank you for subscribing!'); redirect($back); }
    $email = mb_strtolower(post('email', 190));
    if (!valid_email($email) || post('consent') !== '1') { flash('Please write a valid e-mail and tick the agreement box.', 'err'); redirect($back); }
    if (!rate_ok('newsletter', 5, 3600)) { flash('Too many attempts. Please try later.', 'err'); redirect($back); }
    if (!DEMO_MODE) {
        q('INSERT IGNORE INTO ' . t('subscribers') . ' (email, created_at, ip_hash) VALUES (?,?,?)', [$email, date('Y-m-d H:i:s'), client_ip_hash()]);
        flash('Thank you for subscribing!');
        redirect($back);
    }
    // Demo / GDPR: do not store the subscriber e-mail.
    flash('Demo confirmation: this demo does not save newsletter e-mail addresses. Please do not enter a real address.');
    redirect($back);
}

function unsubscribe_request(): array
{
    $id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
    $token = (string)($_POST['t'] ?? $_GET['t'] ?? '');
    if ($id < 1) { return [null, 'invalid']; }
    $row = q('SELECT * FROM ' . t('subscribers') . ' WHERE id = ?', [$id])->fetch();
    if (!$row || !unsub_token_ok($id, $row['email'], $token)) { return [null, 'invalid']; }
    return [$row, $row['status'] === 'unsubscribed' ? 'already' : 'ok'];
}

function render_unsubscribe(): void
{
    [$row, $state] = unsubscribe_request();
    page_head(['title' => 'Unsubscribe | ' . setting('company_name'), 'desc' => 'Unsubscribe from the newsletter.', 'path' => 'unsubscribe', 'robots' => 'noindex, nofollow']);
    echo '<section class="wrap section narrow">';
    if ($state === 'invalid') {
        echo '<h1>Unsubscribe</h1><p>This unsubscribe link is not valid. If you want to be removed from the list, write to us at <a href="mailto:' . e(setting('company_email')) . '">' . e(setting('company_email')) . '</a>.</p>';
    } elseif ($state === 'already') {
        echo '<h1>You are unsubscribed</h1><p>' . e($row['email']) . ' is already off the newsletter list.</p>';
    } else {
        echo '<h1>Unsubscribe</h1><p>Stop newsletter e-mails to <strong>' . e($row['email']) . '</strong>?</p>';
        echo '<form class="form" method="post" action="' . e(url('unsubscribe')) . '">';
        echo csrf_field() . '<input type="hidden" name="id" value="' . (int)$row['id'] . '"><input type="hidden" name="t" value="' . e(unsub_token((int)$row['id'], $row['email'])) . '">';
        echo '<button class="btn" type="submit">Unsubscribe</button></form>';
    }
    echo '</section>';
    page_foot();
}

function handle_unsubscribe(): void
{
    csrf_check();
    [$row, $state] = unsubscribe_request();
    if ($state === 'invalid') {
        flash('This unsubscribe link is not valid.', 'err');
        redirect(url('unsubscribe'));
    }
    if ($state === 'ok') {
        q('UPDATE ' . t('subscribers') . " SET status = 'unsubscribed', unsubscribed_at = ? WHERE id = ?", [date('Y-m-d H:i:s'), $row['id']]);
    }
    page_head(['title' => 'Unsubscribed | ' . setting('company_name'), 'desc' => 'You have been unsubscribed.', 'path' => 'unsubscribe', 'robots' => 'noindex, nofollow']);
    echo '<section class="wrap section narrow"><h1>You are unsubscribed</h1><p>' . e($row['email']) . ' will no longer receive newsletter e-mails from ' . e(setting('company_name')) . '.</p><p><a href="' . e(url('')) . '">Back to the website</a></p></section>';
    page_foot();
}

/* ---------------- SEO files ---------------- */
/**
 * Fixed public routes that are not CMS pages.
 * indexable=true routes are added to sitemap.xml.
 * noindex routes (unsubscribe) stay out.
 * Add a future fixed public route here when it returns 200 and should be indexed.
 */
function fixed_public_routes(): array
{
    if (!DEMO_MODE) { return ['unsubscribe' => ['indexable' => false]]; }
    return [
        'full-version' => [
            'indexable' => true,
            'file' => APP_ROOT . '/inc/full-version.md',
            'release' => '2026-12-09',
        ],
        'demo' => [
            'indexable' => true,
            'file' => APP_ROOT . '/inc/portal.php',
            'release' => '2026-12-09',
        ],
        'use-cases' => ['indexable' => true, 'file' => APP_ROOT . '/inc/use-cases.php', 'release' => '2026-12-20'],
        'ro/use-cases' => ['indexable' => true, 'file' => APP_ROOT . '/inc/use-cases.php', 'release' => '2026-12-20'],
        'portal' => [
            'indexable' => false,
        ],
        'unsubscribe' => [
            'indexable' => false,
        ],
    ];
}

function sitemap_lastmod_for_file(string $file, string $fallback): string
{
    $mtime = @filemtime($file);
    if ($mtime) { return date('Y-m-d', $mtime); }
    return $fallback;
}

function render_sitemap(): void
{
    header('Content-Type: application/xml; charset=UTF-8');
    $rows = q('SELECT slug, kind, updated_at FROM ' . t('pages') . ' WHERE published = 1 ORDER BY sort, id')->fetchAll();
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    $seen = [];
    foreach ($rows as $r) {
        $path = match ($r['kind']) { 'transfer' => 'airport-transfers/' . $r['slug'], default => $r['slug'] === 'home' ? '' : $r['slug'] };
        $loc = abs_url($path);
        $seen[$loc] = true;
        echo '  <url><loc>' . e($loc) . '</loc><lastmod>' . e(substr($r['updated_at'], 0, 10)) . '</lastmod></url>' . "\n";
    }
    foreach (fixed_public_routes() as $path => $meta) {
        if (empty($meta['indexable'])) { continue; }
        $loc = abs_url($path);
        if (isset($seen[$loc])) { continue; }
        $lastmod = sitemap_lastmod_for_file((string)($meta['file'] ?? ''), (string)($meta['release'] ?? date('Y-m-d')));
        echo '  <url><loc>' . e($loc) . '</loc><lastmod>' . e($lastmod) . '</lastmod></url>' . "\n";
    }
    echo '</urlset>' . "\n";
}
function render_robots(): void
{
    header('Content-Type: text/plain; charset=UTF-8');
    echo "User-agent: *\nDisallow: " . base_path() . "/admin/\nAllow: /\n\nSitemap: " . abs_url('sitemap.xml') . "\n";
}


/** Public comparison page. Same markdown as before, with price placeholders removed. */
function full_version_markdown(): string
{
    $md = (string)@file_get_contents(APP_ROOT . '/inc/full-version.md');
    $lines = preg_split('/\r\n|\n|\r/', $md) ?: [];
    $out = [];
    foreach ($lines as $line) {
        if (preg_match('/^\s*\*\*\[PRICE[^\]]*\][^*]*\*\*\s*$/', $line)) { continue; }
        $line = preg_replace('/:?\s*\*\*\[PRICE[^\]]*\]\*\*/', '', $line) ?? $line;
        $line = str_replace('[PRICE €]', '', $line);
        $out[] = $line;
    }
    $md = implode("\n", $out);
    $md = str_replace('Prices below are placeholders only. They are not offers. Ask for a written quote.', 'Prices are not published on this page. Ask for a written quote.', $md);
    $md = str_replace('Prices are placeholders and will be confirmed in a quote.', 'Prices are not published on this page and will be confirmed in a quote.', $md);
    return $md;
}

function render_full_version(): void
{
    page_head([
        'title' => 'Demo and full version | ' . setting('company_name'),
        'desc' => 'This is the free demo version of the transportbucharest.ro script. See what the full version contains.',
        'path' => 'full-version',
    ]);
    echo free_download_card_html();
    echo '<article class="wrap section fullv prose">' . markdown_to_html(full_version_markdown()) . '</article>';
    echo use_cases_teaser_html();
    echo gdpr_notice_full_html();
    page_foot();
}
