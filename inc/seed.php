<?php
declare(strict_types=1);

/** Generic demo content. Works for any city: owners edit everything in Admin. */
function seed_demo(PDO $pdo, string $p, array $site): void
{
    $now = date('Y-m-d H:i:s');
    $name = $site['name'];
    $settings = [
        'company_name' => $name,
        'tagline' => 'Airport transfers and private rides, booked in a minute',
        'company_email' => $site['email'],
        'notify_email' => $site['email'],
        'company_phone' => '+00 000 000 000',
        'whatsapp' => '',
        'address' => 'Main Street 1',
        'city' => 'Example City',
        'country' => 'Your Country',
        'hours' => 'Every day, 24 hours',
        'footer_text' => 'Private airport transfers and city rides with professional, licensed drivers.',
        'menu_header' => json_encode([
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'Airport transfers', 'url' => '/airport-transfers'],
            ['label' => 'About', 'url' => '/about'],
            ['label' => 'Gallery', 'url' => '/gallery'],
            ['label' => 'FAQ', 'url' => '/faq'],
            ['label' => 'Contact', 'url' => '/contact'],
        ]),
        'footer_links' => json_encode([
            ['label' => 'Book a transfer', 'url' => '/book'],
            ['label' => 'Airport transfers', 'url' => '/airport-transfers'],
            ['label' => 'FAQ', 'url' => '/faq'],
            ['label' => 'Contact', 'url' => '/contact'],
            ['label' => 'Privacy policy', 'url' => '/privacy'],
        ]),
        'color_primary' => '#3d3997',
        'color_dark' => '#292850',
        'color_accent' => '#c10072',
        'color_bg' => '#f7f7fb',
        'logo' => '',
        'pretty_urls' => $site['pretty'] ? '1' : '0',
        'mail_transport' => $site['smtp_host'] !== '' ? 'smtp' : 'phpmail',
        'smtp_host' => $site['smtp_host'],
        'smtp_port' => (string)$site['smtp_port'],
        'smtp_secure' => $site['smtp_secure'],
        'smtp_user' => $site['smtp_user'],
        'smtp_pass' => $site['smtp_pass_enc'],
        'mail_from' => $site['smtp_from'] !== '' ? $site['smtp_from'] : $site['email'],
        'customer_ack' => '1',
        'installed_at' => $now,
    ];
    $st = $pdo->prepare("INSERT INTO `{$p}settings` (k, v) VALUES (?, ?)");
    foreach ($settings as $k => $v) { $st->execute([$k, (string)$v]); }

    $pages = [
        ['home', 'system', 'Airport transfers you can rely on', 'Fixed meeting point, professional drivers and a confirmed pickup time. Send your booking request in one minute — we reply quickly.',
            '<h2>Why travellers choose us</h2><ul><li><strong>Meet &amp; greet</strong> — your driver waits in the arrivals hall with a name sign.</li><li><strong>We track your flight</strong> — tell us your flight number and we adjust if you land early or late.</li><li><strong>Clean, modern cars</strong> — sedans, estate cars and minivans for families and groups.</li><li><strong>Help in your language</strong> — call, e-mail or message us on WhatsApp.</li></ul><h2>How it works</h2><ol><li>Fill in the booking form with your route, date and time.</li><li>We confirm the details by e-mail or phone.</li><li>Your driver meets you at the agreed place and time.</li></ol>',
            $name . ' — Airport Transfers & Private Rides', 'Book a private airport transfer in Example City. Meet & greet, professional drivers and quick confirmation. Send your request online in one minute.'],
        ['airport-transfers', 'system', 'Airport transfers', 'Door-to-door rides between the airport and the city, the train station and nearby resorts.',
            '<p>Choose a route below to read the details, or go straight to the booking form. Not listed? Send us any route — we cover the whole region.</p>',
            'Airport Transfers — Routes & Booking', 'Private airport transfers to the city centre, the train station and nearby resorts. See each route and send your booking request online.'],
        ['airport-city-centre', 'transfer', 'Airport ↔ City Centre transfer', 'The quickest way from the airport to your hotel or home in the city centre.',
            '<h2>About this route</h2><p>Your driver meets you in the arrivals hall and takes you straight to your address in the city centre. The trip usually takes 25–40 minutes, depending on traffic.</p><h2>Good to know</h2><ul><li>Child seats are available on request.</li><li>Extra luggage? Tell us in the notes.</li><li>Return trips can be booked in the same form.</li></ul>',
            'Airport to City Centre Transfer', 'Private transfer between the airport and the city centre. Meet & greet in arrivals, fixed pickup time and professional drivers. Book online.'],
        ['airport-train-station', 'transfer', 'Airport ↔ Central Train Station transfer', 'Connect your flight and your train without stress.',
            '<h2>About this route</h2><p>We plan your pickup so you reach the station with time to spare. If your flight is late, we follow it and wait for you.</p><h2>Good to know</h2><ul><li>Drop-off right in front of the main entrance.</li><li>Large groups: ask for a minivan.</li></ul>',
            'Airport to Train Station Transfer', 'Private transfer between the airport and the central train station. Flight tracking, meet & greet and a confirmed pickup time. Book online.'],
        ['airport-mountain-resort', 'transfer', 'Airport ↔ Mountain Resort transfer', 'A comfortable long-distance ride straight to your resort.',
            '<h2>About this route</h2><p>Relax after your flight while we drive you to your hotel in the mountains. Stops for a coffee or a pharmacy can be added on request.</p><h2>Good to know</h2><ul><li>Ski and snowboard bags welcome — mention them in the notes.</li><li>Winter-ready cars in the cold season.</li></ul>',
            'Airport to Mountain Resort Transfer', 'Private long-distance transfer from the airport to the mountain resort. Ski bags welcome, comfortable cars and friendly drivers. Book online.'],
        ['about', 'page', 'About us', 'A local transport company focused on punctual, friendly airport transfers.',
            '<p>We are a small team of licensed drivers and dispatchers. We started with one car and a simple promise: be on time, every time.</p><h2>What we stand for</h2><ul><li>Punctuality and clear communication.</li><li>Safe, clean and insured vehicles.</li><li>Honest answers before you book.</li></ul><p>Replace this text in <em>Admin → Pages</em> with your own story.</p>',
            'About Us — Local Airport Transfer Company', 'Meet the team behind our airport transfers: licensed drivers, insured vehicles and a simple promise to be on time, every time.'],
        ['faq', 'system', 'Frequently asked questions', 'Quick answers before you book.', '',
            'FAQ — Airport Transfer Questions', 'Answers to common questions about our airport transfers: meeting point, flight delays, luggage, child seats, payment and cancellations.'],
        ['gallery', 'system', 'Gallery', 'Our cars and our team at work.', '',
            'Gallery — Our Cars and Team', 'Photos of our cars and drivers. Comfortable sedans, estate cars and minivans for airport transfers and private rides.'],
        ['contact', 'system', 'Contact us', 'Questions about a trip? Send us a message and we will reply soon.', '',
            'Contact Us — Airport Transfer Questions', 'Get in touch by phone, e-mail, WhatsApp or the contact form. We answer questions about routes, vehicles and bookings quickly.'],
        ['book', 'system', 'Book a transfer', 'Send your request — we confirm the details and the price by e-mail or phone. No online payment.', '',
            'Book an Airport Transfer — Request Online', 'Send your airport transfer request online in one minute. We confirm your pickup and the price by e-mail or phone. No payment needed now.'],
        ['privacy', 'page', 'Privacy policy', 'How we use the details you send us.',
            '<p>We use the details you send through our forms (name, e-mail, phone, trip details) only to answer you and to organise your transfer. We do not sell your data.</p><p>Newsletter subscribers can unsubscribe at any time using the link in each newsletter, or by writing to us.</p><p><em>This is sample text. Ask a professional to write a privacy policy that fits your company and your country\'s law.</em></p>',
            'Privacy Policy', 'How we collect, use and protect the personal details you send through our booking, contact and newsletter forms.'],
    ];
    $st = $pdo->prepare("INSERT INTO `{$p}pages` (slug, kind, title, intro, body, meta_title, meta_desc, sort, published, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, ?)");
    foreach ($pages as $i => $pg) { $st->execute([$pg[0], $pg[1], $pg[2], $pg[3], $pg[4], $pg[5], $pg[6], $i, $now]); }

    $faqs = [
        ['Where will the driver meet me?', 'In the arrivals hall, right after customs, holding a sign with your name. We send the exact meeting point when we confirm your booking.'],
        ['What happens if my flight is delayed?', 'Tell us your flight number when you book. We follow the arrival time and the driver waits for you.'],
        ['How do I pay?', 'This website only takes booking requests. We confirm the price before the trip, and you pay the way we agree (for example cash or card in the car).'],
        ['Can I book a child seat?', 'Yes. Write the child\'s age in the notes field and we will prepare the right seat.'],
        ['How much luggage can I bring?', 'One large suitcase and one small bag per person is standard. Tell us about extra luggage or sports equipment in the notes.'],
        ['Can I cancel or change my booking?', 'Yes. Reply to our confirmation e-mail or call us as early as possible.'],
    ];
    $st = $pdo->prepare("INSERT INTO `{$p}faqs` (question, answer, sort) VALUES (?, ?, ?)");
    foreach ($faqs as $i => $f) { $st->execute([$f[0], $f[1], $i]); }

    $st = $pdo->prepare("INSERT INTO `{$p}gallery` (file, caption, sort, created_at) VALUES (?, ?, ?, ?)");
    $caps = ['Sample photo — sedan', 'Sample photo — minivan', 'Sample photo — airport arrivals', 'Sample photo — city ride', 'Sample photo — mountain road', 'Sample photo — our team'];
    foreach ($caps as $i => $c) {
        $file = 'sample-' . ($i + 1) . '.jpg';
        if (is_file(APP_ROOT . '/assets/img/' . $file)) {
            @copy(APP_ROOT . '/assets/img/' . $file, APP_ROOT . '/uploads/' . $file);
            $st->execute([$file, $c, $i, $now]);
        }
    }
}
