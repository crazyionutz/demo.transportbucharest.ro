<?php
declare(strict_types=1);

/** v1.4.6: /use-cases (EN) and /ro/use-cases (RO). SEO page for the demo site only (DEMO_MODE). */

function uc_text(string $lang): array
{
    $ro = $lang === 'ro';
    $L = fn(string $en, string $r) => $ro ? $r : $en;
    return [
        'title' => $L('Transport Booking Script Use Cases – PHP & React', 'Script rezervări transport – PHP gratis și React'),
        'desc' => $L('Free PHP booking script and React + Node.js platform for travel agencies, tour operators, airport transfers, chauffeur services and tours.',
                     'Script PHP gratis și platformă React + Node.js pentru agenții de turism, tour operatori, transferuri aeroport, servicii chauffeur și tururi.'),
        'ag_badge' => $L('Featured: highest-value use case', 'Recomandat: cel mai valoros caz de utilizare'),
        'ag_h' => $L('Travel agencies and tour operators (DMCs)', 'Agenții de turism și tour operatori (DMC)'),
        'ag_lead' => $L('A travel agency booking script and tour operator transfer software in one: sell airport transfers and private day tours in the same booking flow, under your own brand.',
                        'Script de rezervări pentru agenții de turism și software de transferuri pentru tour operatori: vindeți transferuri aeroport și tururi private de o zi în același flux de rezervare, sub propriul brand.'),
        'ag_full_h' => $L('Full platform (React + Node.js) – DMC booking platform', 'Platforma completă (React + Node.js) – platformă de rezervări DMC'),
        'ag_full' => [
            $L('Airport transfers and private day tours in one booking flow', 'Transferuri aeroport și tururi private de o zi într-un singur flux de rezervare'),
            $L('Storefront in five languages for international travellers', 'Site de rezervări în cinci limbi pentru călători internaționali'),
            $L('Route and multi-stop planner for excursions and custom itineraries', 'Planificator de rută cu opriri multiple pentru excursii și itinerarii personalizate'),
            $L('Partner and hotel requests handled in the same operator workflow', 'Cererile partenerilor și ale hotelurilor gestionate în același flux al operatorului'),
            $L('Online card payments with instant booking status (Stripe)', 'Plăți online cu cardul, cu status de rezervare actualizat imediat (Stripe)'),
            $L('Automatic .ics calendar invite on payment confirmation (v8.13.130+, live on transportbucharest.ro) plus PDF for the traveller', 'Invitație de calendar .ics trimisă automat la confirmarea plății (v8.13.130+, live pe transportbucharest.ro) plus PDF pentru călător'),
            $L('White-label: your own name, logo and colours', 'White-label: numele, logo-ul și culorile agenției'),
        ],
        'ag_free_h' => $L('Free PHP starter – script PHP gratis for agencies', 'Starter PHP gratuit – script PHP gratis pentru agenții de turism'),
        'ag_free' => $L('Start with the free PHP 8 + MySQL script on your own cPanel hosting: transfer and tour pages, a booking request form and an admin for requests, vehicles and drivers.',
                        'Începeți cu scriptul PHP 8 + MySQL gratuit pe hostingul cPanel propriu: pagini de transferuri și tururi, formular de rezervare și admin pentru cereri, vehicule și șoferi.'),
        'ag_live' => $L('See it live at transportbucharest.ro, the production site and a B2B transfer partner for agencies in Romania.', 'Vedeți-l live pe transportbucharest.ro, site-ul de producție și partener B2B de transferuri pentru agenții în România.'),
        'ag_kw' => $L('Also known as: travel agency booking script · tour operator transfer software · DMC booking platform · React travel agency script', 'Căutat și ca: script PHP gratis agenții de turism · script React agenție de turism · platformă de rezervări DMC · software transferuri tour operatori'),
        'h1' => $L('Industries and use cases for the transport booking script', 'Domenii de utilizare pentru scriptul de rezervări transport'),
        'lead' => $L('One booking system, two editions: a free PHP 8 + MySQL script you can install on any cPanel hosting, and the full React + TypeScript + Node.js platform that runs live at transportbucharest.ro.',
                     'Un sistem de rezervări, două ediții: un script PHP 8 + MySQL gratuit, instalabil pe orice hosting cPanel, și platforma completă React + TypeScript + Node.js, care rulează live pe transportbucharest.ro.'),
        'groups' => [
            [$L('Passenger transport and mobility', 'Transport de persoane și mobilitate'), [
                [$L('Airport and train station transfers', 'Transferuri aeroport și gară'), $L('Private and VIP transfers around the clock, with the flight number on every booking so the driver knows what to expect.', 'Transferuri private și VIP non-stop, cu numărul zborului pe fiecare rezervare, ca șoferul să știe la ce să se aștepte.')],
                [$L('Chauffeur and limousine service', 'Servicii chauffeur și limuzină'), $L('Weddings, galas and conferences: one-way, return and multi-hour bookings.', 'Nunți, gale și conferințe: rezervări dus, dus-întors sau pe mai multe ore.')],
                [$L('Corporate transport and shuttles', 'Transport corporate și navete'), $L('Employee shuttles, delegations and business guests, with booking statuses and driver and vehicle assignment.', 'Navete pentru angajați, delegații și oaspeți de afaceri, cu statusuri și alocare de șofer și vehicul.')],
                [$L('Intercity and cross-border minibus transfers', 'Transferuri interurbane și internaționale cu microbuzul'), $L('Groups and families: passengers, luggage, return date and notes in one request.', 'Grupuri și familii: pasageri, bagaje, data de întoarcere și observații într-o singură cerere.')],
                [$L('Ski resort, cruise port and holiday transfers', 'Transferuri la pârtii, porturi de croazieră și stațiuni'), $L('Seasonal routes as SEO landing pages, each with its own booking button.', 'Rute sezoniere ca pagini SEO, fiecare cu propriul buton de rezervare.')],
            ]],
            [$L('Tourism and hospitality', 'Turism și ospitalitate'), [
                [$L('Private day tours and custom itineraries', 'Tururi private de o zi și itinerarii personalizate'), $L('Guided excursions with several stops (the full version has a route and multi-stop planner).', 'Excursii ghidate cu mai multe opriri (versiunea completă are planificator de rută cu opriri multiple).')],
                [$L('Hotels and guesthouses', 'Hoteluri și pensiuni'), $L('Offer guests airport pick-ups and local transfers, and manage every request from one admin.', 'Oferiți oaspeților transfer de la aeroport și curse locale și gestionați toate cererile dintr-un singur admin.')],
                [$L('Wine, culinary and city tours', 'Tururi de vinuri, culinare și city tours'), $L('Publish each tour as a page with FAQ, gallery and a booking form.', 'Publicați fiecare tur ca pagină cu FAQ, galerie și formular de rezervare.')],
            ]],
            [$L('Other route-based booking businesses', 'Alte afaceri cu rezervări pe rută'), [
                [$L('Medical tourism and clinic patient transfers', 'Turism medical și transferuri pentru pacienți'), $L('Clinic to airport to hotel transfers with clear notes for each patient trip.', 'Transferuri clinică – aeroport – hotel, cu observații clare pentru fiecare cursă.')],
                [$L('Special vehicle and operator rentals', 'Închiriere vehicule speciale cu operator'), $L('VIP minibuses, boat or yacht charters with skipper, ATV and buggy tours: adapt the texts and the form labels.', 'Microbuze VIP, bărci sau iahturi cu skipper, tururi ATV și buggy: adaptați textele și etichetele formularului.')],
                [$L('Scheduled local route services', 'Servicii locale pe rute programate'), $L('Dedicated VIP courier or van delivery and small moves that are priced on request.', 'Curierat VIP dedicat, livrări cu duba și mutări mici cu preț la cerere.')],
            ]],
        ],
        'tech_h' => $L('Technology and editions', 'Tehnologie și ediții'),
        'free_h' => $L('Free Basic Edition – PHP 8 + MySQL', 'Ediția Basic gratuită – PHP 8 + MySQL'),
        'free' => [
            $L('Free PHP booking script for airport transfers, chauffeur and taxi companies', 'Script PHP gratis pentru rezervări transport, transferuri aeroport, chauffeur și taxi'),
            $L('PHP MySQL reservation system with an admin area, no framework and no Composer', 'Sistem de rezervări PHP MySQL cu panou admin, fără framework și fără Composer'),
            $L('Runs on standard cPanel shared hosting; web installer in about 5 minutes', 'Rulează pe hosting cPanel obișnuit; instalare web în aproximativ 5 minute'),
            $L('Direct free ZIP download; keep the footer credit “Powered by transportbucharest.ro”', 'Descărcare directă ZIP gratuită; păstrați creditul din subsol „Powered by transportbucharest.ro”'),
        ],
        'full_h' => $L('Full Production Edition – React + TypeScript + Node.js + MySQL', 'Ediția completă – React + TypeScript + Node.js + MySQL'),
        'full' => [
            $L('React booking script and React + Node.js transport booking platform', 'Script React pentru rezervări transport și platformă React + Node.js'),
            $L('Full-stack TypeScript airport transfer software with operator and client areas', 'Software full-stack TypeScript pentru transferuri aeroport, cu zonă de operator și de client'),
            $L('White-label, multi-language booking web app (five languages)', 'Aplicație web white-label de rezervări, în mai multe limbi (cinci limbi)'),
            $L('Running live in production at transportbucharest.ro', 'Rulează live, în producție, pe transportbucharest.ro'),
        ],
        'dl' => $L('Download the free PHP script (ZIP)', 'Descarcă scriptul PHP gratuit (ZIP)'),
        'fv' => $L('See the full version', 'Vezi versiunea completă'),
        'live' => $L('See it live: transportbucharest.ro', 'Vezi-l live: transportbucharest.ro'),
        'demo' => $L('Try the demo', 'Încearcă demo-ul'),
        'faq_h' => $L('Frequently asked questions', 'Întrebări frecvente'),
        'faq' => [
            [$L('Can I use the free PHP script on shared hosting?', 'Pot folosi scriptul PHP gratuit pe hosting partajat?'),
             $L('Yes. It needs PHP 8.1 or newer with PDO MySQL, mbstring, DOM and OpenSSL, plus a MySQL or MariaDB database. Any standard cPanel hosting works; install.php sets it up in about five minutes.',
                'Da. Are nevoie de PHP 8.1 sau mai nou cu PDO MySQL, mbstring, DOM și OpenSSL, plus o bază de date MySQL sau MariaDB. Merge pe orice hosting cPanel obișnuit; install.php îl configurează în aproximativ cinci minute.')],
            [$L('What is the difference between the free PHP script and the full React / Node.js version?', 'Care este diferența dintre scriptul PHP gratuit și versiunea completă React / Node.js?'),
             $L('The free PHP edition is a booking website with an admin for requests, vehicles, drivers, pages and e-mail. The full edition is built with React, TypeScript and Node.js and adds operator and client accounts, online payments, calendar integration, documents for travellers, review management and five languages.',
                'Ediția PHP gratuită este un site de rezervări cu admin pentru cereri, vehicule, șoferi, pagini și e-mail. Ediția completă este construită cu React, TypeScript și Node.js și adaugă conturi de operator și client, plăți online, integrare cu calendarul, documente pentru călători, gestionarea recenziilor și cinci limbi.')],
            [$L('Which industries does it support?', 'Ce domenii acoperă?'),
             $L('Airport and station transfers, chauffeur and limousine services, corporate shuttles, intercity minibus transfers, tours and excursions, hotels and travel agencies, and other route-based services such as patient transfers, vehicle rentals with operator and local courier routes.',
                'Transferuri aeroport și gară, servicii chauffeur și limuzină, navete corporate, transferuri interurbane cu microbuzul, tururi și excursii, hoteluri și agenții de turism, plus alte servicii pe rută, precum transferuri pentru pacienți, închirieri de vehicule cu operator și curse locale de curierat.')],
            [$L('Can I see it live?', 'Îl pot vedea live?'),
             $L('Yes. The full edition runs in production at transportbucharest.ro, and this demo shows the free PHP edition with public demo accounts.',
                'Da. Ediția completă rulează în producție pe transportbucharest.ro, iar acest demo prezintă ediția PHP gratuită, cu conturi demo publice.')],
        ],
        'home' => $L('Home', 'Acasă'),
        'crumb' => $L('Use cases', 'Domenii de utilizare'),
        'other' => $L('Română', 'English'),
    ];
}

function uc_path(string $lang): string { return $lang === 'ro' ? 'ro/use-cases' : 'use-cases'; }

function render_use_cases(string $lang): void
{
    $T = uc_text($lang);
    $free = abs_url('downloads/' . free_zip_name());
    $faq = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'inLanguage' => $lang, 'mainEntity' => array_map(fn($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $T['faq'])];
    $app = ['@context' => 'https://schema.org', '@type' => 'SoftwareApplication', 'name' => 'Transport Booking Basic (free PHP script)', 'applicationCategory' => 'BusinessApplication',
        'operatingSystem' => 'Any web server with PHP 8.1+ and MySQL', 'softwareVersion' => APP_VERSION, 'downloadUrl' => $free, 'isAccessibleForFree' => true,
        'softwareRequirements' => 'PHP 8.1+, MySQL or MariaDB', 'description' => $T['desc'], 'url' => abs_url(uc_path($lang)),
        'author' => ['@type' => 'Organization', 'name' => 'transportbucharest.ro', 'url' => 'https://transportbucharest.ro']];
    $bc = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => $T['home'], 'item' => abs_url('')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $T['crumb'], 'item' => abs_url(uc_path($lang))]]];
    page_head(['title' => $T['title'], 'desc' => $T['desc'], 'path' => uc_path($lang), 'lang' => $lang, 'jsonld' => [$app, $faq, $bc],
        'alternates' => ['en' => abs_url('use-cases'), 'ro' => abs_url('ro/use-cases'), 'x-default' => abs_url('use-cases')]]);
    $other = $lang === 'ro' ? 'use-cases' : 'ro/use-cases';
    ?>
    <section class="hero"><div class="wrap">
      <p class="uc-lang"><a href="<?= e(url($other)) ?>" hreflang="<?= $lang === 'ro' ? 'en' : 'ro' ?>" lang="<?= $lang === 'ro' ? 'en' : 'ro' ?>"><?= e($T['other']) ?></a></p>
      <h1><?= e($T['h1']) ?></h1><p class="lead"><?= e($T['lead']) ?></p>
      <p class="uc-badges"><span class="uc-badge">PHP 8 + MySQL · <?= $lang === 'ro' ? 'gratuit' : 'free' ?></span><span class="uc-badge uc-badge-full">React + TypeScript + Node.js</span></p>
    </div></section>
    <section class="wrap section"><article class="uc-featured" id="travel-agencies">
      <p class="uc-feat-badge">★ <?= e($T['ag_badge']) ?></p>
      <h2><?= e($T['ag_h']) ?></h2><p class="lead-sm"><?= e($T['ag_lead']) ?></p>
      <div class="grid2 uc-feat-grid"><div><h3><?= e($T['ag_full_h']) ?></h3><ul><?php foreach ($T['ag_full'] as $li): ?><li><?= e($li) ?></li><?php endforeach; ?></ul></div>
      <div><h3><?= e($T['ag_free_h']) ?></h3><p><?= e($T['ag_free']) ?></p><p><?= e($T['ag_live']) ?></p></div></div>
      <p class="uc-kw"><?= e($T['ag_kw']) ?></p>
      <p class="dl-actions"><a class="btn btn-accent dl-btn" href="https://transportbucharest.ro" rel="noopener"><?= e($T['live']) ?></a><a class="btn dl-btn" href="<?= e(url('full-version')) ?>"><?= e($T['fv']) ?></a><a class="btn dl-btn" href="<?= e(free_download_url()) ?>" download><?= e($T['dl']) ?></a></p>
    </article></section>
    <?php foreach ($T['groups'] as [$gh, $items]): ?>
    <section class="wrap section"><h2><?= e($gh) ?></h2><div class="cards"><?php foreach ($items as [$h, $p]): ?>
      <article class="card"><h3><?= e($h) ?></h3><p><?= e($p) ?></p></article><?php endforeach; ?></div></section>
    <?php endforeach; ?>
    <section class="section alt"><div class="wrap"><h2><?= e($T['tech_h']) ?></h2><div class="grid2 uc-editions">
      <article class="card"><h3><?= e($T['free_h']) ?></h3><ul><?php foreach ($T['free'] as $li): ?><li><?= e($li) ?></li><?php endforeach; ?></ul>
        <p class="dl-actions"><a class="btn btn-accent dl-btn" href="<?= e(free_download_url()) ?>" download><?= e($T['dl']) ?></a></p></article>
      <article class="card"><h3><?= e($T['full_h']) ?></h3><ul><?php foreach ($T['full'] as $li): ?><li><?= e($li) ?></li><?php endforeach; ?></ul>
        <p class="dl-actions"><a class="btn dl-btn" href="<?= e(url('full-version')) ?>"><?= e($T['fv']) ?></a><a class="btn dl-btn" href="https://transportbucharest.ro" rel="noopener"><?= e($T['live']) ?></a></p></article>
    </div></div></section>
    <section class="wrap section narrow"><h2><?= e($T['faq_h']) ?></h2>
      <?php foreach ($T['faq'] as [$q, $a]): ?><h3><?= e($q) ?></h3><p><?= e($a) ?></p><?php endforeach; ?>
      <p class="dl-actions"><a class="btn dl-btn" href="<?= e(url('demo')) ?>"><?= e($T['demo']) ?></a></p>
    </section>
    <?php
    page_foot();
}

/** Compact teaser for the home page and /full-version. */
function use_cases_teaser_html(): string
{
    if (!DEMO_MODE) { return ''; }
    $items = ['Airport & station transfers', 'Chauffeur & limousine', 'Hotels & guesthouses', 'Corporate shuttles', 'Intercity minibus', 'Ski, cruise & resort transfers', 'Day tours & itineraries', 'Wine, food & city tours', 'Medical tourism transfers', 'Vehicle rentals with operator', 'Local courier routes'];
    $h = '<section class="section alt uc-teaser"><div class="wrap"><h2>Industries &amp; use cases <span class="uc-sub" lang="ro">· Domenii de utilizare</span></h2>'
        . '<p class="uc-badges"><span class="uc-badge">Free PHP 8 + MySQL Script</span><span class="uc-badge uc-badge-full">Full React + Node.js Platform</span></p><ul class="uc-chips"><li class="uc-chip-feat"><a href="' . e(url('use-cases') . '#travel-agencies') . '">★ Travel agencies &amp; tour operators (DMCs)</a></li>';
    foreach ($items as $i) { $h .= '<li>' . e($i) . '</li>'; }
    return $h . '</ul><p class="dl-actions"><a class="btn dl-btn" href="' . e(url('use-cases')) . '">All use cases</a>'
        . '<a class="btn dl-btn" href="' . e(url('ro/use-cases')) . '" lang="ro" hreflang="ro">Domenii de utilizare (RO)</a>'
        . '<a class="btn btn-accent dl-btn" href="' . e(free_download_url()) . '" download>⬇ Free PHP script (ZIP)</a></p></div></section>';
}
