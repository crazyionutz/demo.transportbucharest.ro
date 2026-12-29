-- Transport Booking Demo v1.2.0 — database schema and sample content
-- English: import this file in phpMyAdmin into an EMPTY database created for this demo only.
-- Romanian: importați acest fișier în phpMyAdmin, într-o bază GOALĂ, creată doar pentru această demonstrație.
--
-- After import, copy config.sample.php to config.php and fill in DB_NAME, DB_USER, DB_PASS,
-- SITE_URL (no trailing slash) and a long random APP_SECRET. Do not run install.php.
-- După import, copiați config.sample.php în config.php și completați datele. Nu rulați install.php.
--
-- First Admin sign-in / prima autentificare Admin:
--   E-mail:    admin@example.com
--   Password:  ChangeMe-Now-2026
-- Change this immediately in Admin → My account. / Schimbați imediat datele în Admin → My account.
--
-- Do not import into a database that already belongs to another website.
-- Nu importați într-o bază care aparține altui site.
-- Table prefix: demo_
--

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
/*M!999999\- enable the sandbox mode */ 

/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;
DROP TABLE IF EXISTS `demo_admins`;

CREATE TABLE `demo_admins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(190) NOT NULL,
  `pass_hash` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `last_login` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `demo_admins` WRITE;

INSERT INTO `demo_admins` (`id`, `email`, `pass_hash`, `created_at`, `last_login`) VALUES (1,'admin@example.com','$2y$12$6ZAwa2tCD80cEtkMGzXQb.uixVd/9HE7lyhvRxTkYH3aRmdb1OnYq','2026-11-25 18:24:23',NULL);

UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `demo_bookings`;

CREATE TABLE `demo_bookings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `ref` varchar(20) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `trip_type` varchar(10) NOT NULL DEFAULT 'oneway',
  `pickup` varchar(250) NOT NULL,
  `dropoff` varchar(250) NOT NULL,
  `pickup_date` date NOT NULL,
  `pickup_time` time NOT NULL,
  `return_date` date DEFAULT NULL,
  `return_time` time DEFAULT NULL,
  `flight` varchar(20) NOT NULL DEFAULT '',
  `passengers` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `luggage` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `notes` text NOT NULL,
  `admin_note` text NOT NULL,
  `mail_status` varchar(250) NOT NULL DEFAULT '',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `ip_hash` char(64) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `ref` (`ref`),
  KEY `pickup_date` (`pickup_date`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `demo_bookings` WRITE;

UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `demo_campaign_recipients`;

CREATE TABLE `demo_campaign_recipients` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `campaign_id` int(10) unsigned NOT NULL,
  `subscriber_id` int(10) unsigned NOT NULL,
  `email` varchar(190) NOT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'pending',
  `error` varchar(250) NOT NULL DEFAULT '',
  `sent_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `campaign_id` (`campaign_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `demo_campaign_recipients` WRITE;

UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `demo_campaigns`;

CREATE TABLE `demo_campaigns` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `subject` varchar(200) NOT NULL,
  `body` mediumtext NOT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'sending',
  `total` int(10) unsigned NOT NULL DEFAULT 0,
  `sent_count` int(10) unsigned NOT NULL DEFAULT 0,
  `fail_count` int(10) unsigned NOT NULL DEFAULT 0,
  `skip_count` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `started_at` datetime DEFAULT NULL,
  `finished_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `demo_campaigns` WRITE;

UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `demo_contacts`;

CREATE TABLE `demo_contacts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(40) NOT NULL DEFAULT '',
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `ip_hash` char(64) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `demo_contacts` WRITE;

UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `demo_faqs`;

CREATE TABLE `demo_faqs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(300) NOT NULL,
  `answer` text NOT NULL,
  `sort` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `demo_faqs` WRITE;

INSERT INTO `demo_faqs` (`id`, `question`, `answer`, `sort`) VALUES (1,'Where will the driver meet me?','In the arrivals hall, right after customs, holding a sign with your name. We send the exact meeting point when we confirm your booking.',0),
(2,'What happens if my flight is delayed?','Tell us your flight number when you book. We follow the arrival time and the driver waits for you.',1),
(3,'How do I pay?','This website only takes booking requests. We confirm the price before the trip, and you pay the way we agree (for example cash or card in the car).',2),
(4,'Can I book a child seat?','Yes. Write the child\'s age in the notes field and we will prepare the right seat.',3),
(5,'How much luggage can I bring?','One large suitcase and one small bag per person is standard. Tell us about extra luggage or sports equipment in the notes.',4),
(6,'Can I cancel or change my booking?','Yes. Reply to our confirmation e-mail or call us as early as possible.',5);

UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `demo_gallery`;

CREATE TABLE `demo_gallery` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `file` varchar(190) NOT NULL,
  `caption` varchar(200) NOT NULL DEFAULT '',
  `sort` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `demo_gallery` WRITE;

INSERT INTO `demo_gallery` (`id`, `file`, `caption`, `sort`, `created_at`) VALUES (1,'sample-1.jpg','Sample photo — sedan',0,'2026-11-25 16:24:23'),
(2,'sample-2.jpg','Sample photo — minivan',1,'2026-11-25 16:24:23'),
(3,'sample-3.jpg','Sample photo — airport arrivals',2,'2026-11-25 16:24:23'),
(4,'sample-4.jpg','Sample photo — city ride',3,'2026-11-25 16:24:23'),
(5,'sample-5.jpg','Sample photo — mountain road',4,'2026-11-25 16:24:23'),
(6,'sample-6.jpg','Sample photo — our team',5,'2026-11-25 16:24:23');

UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `demo_pages`;

CREATE TABLE `demo_pages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) NOT NULL,
  `kind` varchar(20) NOT NULL DEFAULT 'page',
  `title` varchar(200) NOT NULL,
  `intro` varchar(400) NOT NULL DEFAULT '',
  `body` mediumtext NOT NULL,
  `meta_title` varchar(200) NOT NULL DEFAULT '',
  `meta_desc` varchar(300) NOT NULL DEFAULT '',
  `sort` int(11) NOT NULL DEFAULT 0,
  `published` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `demo_pages` WRITE;

INSERT INTO `demo_pages` (`id`, `slug`, `kind`, `title`, `intro`, `body`, `meta_title`, `meta_desc`, `sort`, `published`, `updated_at`) VALUES (1,'home','system','Airport transfers you can rely on','Fixed meeting point, professional drivers and a confirmed pickup time. Send your booking request in one minute — we reply quickly.','<h2>Why travellers choose us</h2><ul><li><strong>Meet &amp; greet</strong> — your driver waits in the arrivals hall with a name sign.</li><li><strong>We track your flight</strong> — tell us your flight number and we adjust if you land early or late.</li><li><strong>Clean, modern cars</strong> — sedans, estate cars and minivans for families and groups.</li><li><strong>Help in your language</strong> — call, e-mail or message us on WhatsApp.</li></ul><h2>How it works</h2><ol><li>Fill in the booking form with your route, date and time.</li><li>We confirm the details by e-mail or phone.</li><li>Your driver meets you at the agreed place and time.</li></ol>','Example Transfers — Airport Transfers & Private Rides','Book a private airport transfer in Example City. Meet & greet, professional drivers and quick confirmation. Send your request online in one minute.',0,1,'2026-11-25 16:24:23'),
(2,'airport-transfers','system','Airport transfers','Door-to-door rides between the airport and the city, the train station and nearby resorts.','<p>Choose a route below to read the details, or go straight to the booking form. Not listed? Send us any route — we cover the whole region.</p>','Airport Transfers — Routes & Booking','Private airport transfers to the city centre, the train station and nearby resorts. See each route and send your booking request online.',1,1,'2026-11-25 16:24:23'),
(3,'airport-city-centre','transfer','Airport ↔ City Centre transfer','The quickest way from the airport to your hotel or home in the city centre.','<h2>About this route</h2><p>Your driver meets you in the arrivals hall and takes you straight to your address in the city centre. The trip usually takes 25–40 minutes, depending on traffic.</p><h2>Good to know</h2><ul><li>Child seats are available on request.</li><li>Extra luggage? Tell us in the notes.</li><li>Return trips can be booked in the same form.</li></ul>','Airport to City Centre Transfer','Private transfer between the airport and the city centre. Meet & greet in arrivals, fixed pickup time and professional drivers. Book online.',2,1,'2026-11-25 16:24:23'),
(4,'airport-train-station','transfer','Airport ↔ Central Train Station transfer','Connect your flight and your train without stress.','<h2>About this route</h2><p>We plan your pickup so you reach the station with time to spare. If your flight is late, we follow it and wait for you.</p><h2>Good to know</h2><ul><li>Drop-off right in front of the main entrance.</li><li>Large groups: ask for a minivan.</li></ul>','Airport to Train Station Transfer','Private transfer between the airport and the central train station. Flight tracking, meet & greet and a confirmed pickup time. Book online.',3,1,'2026-11-25 16:24:23'),
(5,'airport-mountain-resort','transfer','Airport ↔ Mountain Resort transfer','A comfortable long-distance ride straight to your resort.','<h2>About this route</h2><p>Relax after your flight while we drive you to your hotel in the mountains. Stops for a coffee or a pharmacy can be added on request.</p><h2>Good to know</h2><ul><li>Ski and snowboard bags welcome — mention them in the notes.</li><li>Winter-ready cars in the cold season.</li></ul>','Airport to Mountain Resort Transfer','Private long-distance transfer from the airport to the mountain resort. Ski bags welcome, comfortable cars and friendly drivers. Book online.',4,1,'2026-11-25 16:24:23'),
(6,'about','page','About us','A local transport company focused on punctual, friendly airport transfers.','<p>We are a small team of licensed drivers and dispatchers. We started with one car and a simple promise: be on time, every time.</p><h2>What we stand for</h2><ul><li>Punctuality and clear communication.</li><li>Safe, clean and insured vehicles.</li><li>Honest answers before you book.</li></ul><p>Replace this text in <em>Admin → Pages</em> with your own story.</p>','About Us — Local Airport Transfer Company','Meet the team behind our airport transfers: licensed drivers, insured vehicles and a simple promise to be on time, every time.',5,1,'2026-11-25 16:24:23'),
(7,'faq','system','Frequently asked questions','Quick answers before you book.','','FAQ — Airport Transfer Questions','Answers to common questions about our airport transfers: meeting point, flight delays, luggage, child seats, payment and cancellations.',6,1,'2026-11-25 16:24:23'),
(8,'gallery','system','Gallery','Our cars and our team at work.','','Gallery — Our Cars and Team','Photos of our cars and drivers. Comfortable sedans, estate cars and minivans for airport transfers and private rides.',7,1,'2026-11-25 16:24:23'),
(9,'contact','system','Contact us','Questions about a trip? Send us a message and we will reply soon.','','Contact Us — Airport Transfer Questions','Get in touch by phone, e-mail, WhatsApp or the contact form. We answer questions about routes, vehicles and bookings quickly.',8,1,'2026-11-25 16:24:23'),
(10,'book','system','Book a transfer','Send your request — we confirm the details and the price by e-mail or phone. No online payment.','','Book an Airport Transfer — Request Online','Send your airport transfer request online in one minute. We confirm your pickup and the price by e-mail or phone. No payment needed now.',9,1,'2026-11-25 16:24:23'),
(11,'privacy','page','Privacy policy','How we use the details you send us.','<p>We use the details you send through our forms (name, e-mail, phone, trip details) only to answer you and to organise your transfer. We do not sell your data.</p><p>Newsletter subscribers can unsubscribe at any time using the link in each newsletter, or by writing to us.</p><p><em>This is sample text. Ask a professional to write a privacy policy that fits your company and your country\'s law.</em></p>','Privacy Policy','How we collect, use and protect the personal details you send through our booking, contact and newsletter forms.',10,1,'2026-11-25 16:24:23');

UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `demo_rate_events`;

CREATE TABLE `demo_rate_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kind` varchar(20) NOT NULL,
  `ip_hash` char(64) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `kind` (`kind`,`ip_hash`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `demo_rate_events` WRITE;

UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `demo_settings`;

CREATE TABLE `demo_settings` (
  `k` varchar(64) NOT NULL,
  `v` mediumtext NOT NULL,
  PRIMARY KEY (`k`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `demo_settings` WRITE;

INSERT INTO `demo_settings` (`k`, `v`) VALUES ('address','Main Street 1'),
('city','Example City'),
('color_accent','#c10072'),
('color_bg','#f7f7fb'),
('color_dark','#292850'),
('color_primary','#3d3997'),
('company_email','admin@example.com'),
('company_name','Example Transfers'),
('company_phone','+00 000 000 000'),
('country','Your Country'),
('customer_ack','1'),
('footer_links','[{\"label\":\"Book a transfer\",\"url\":\"\\/book\"},{\"label\":\"Airport transfers\",\"url\":\"\\/airport-transfers\"},{\"label\":\"FAQ\",\"url\":\"\\/faq\"},{\"label\":\"Contact\",\"url\":\"\\/contact\"},{\"label\":\"Privacy policy\",\"url\":\"\\/privacy\"}]'),
('footer_text','Private airport transfers and city rides with professional, licensed drivers.'),
('hours','Every day, 24 hours'),
('installed_at','2026-11-25 16:24:23'),
('logo',''),
('mail_from','admin@example.com'),
('mail_transport','phpmail'),
('menu_header','[{\"label\":\"Home\",\"url\":\"\\/\"},{\"label\":\"Airport transfers\",\"url\":\"\\/airport-transfers\"},{\"label\":\"About\",\"url\":\"\\/about\"},{\"label\":\"Gallery\",\"url\":\"\\/gallery\"},{\"label\":\"FAQ\",\"url\":\"\\/faq\"},{\"label\":\"Contact\",\"url\":\"\\/contact\"}]'),
('notify_email','admin@example.com'),
('pretty_urls','1'),
('smtp_host',''),
('smtp_pass',''),
('smtp_port','587'),
('smtp_secure','tls'),
('smtp_user',''),
('tagline','Airport transfers and private rides, booked in a minute'),
('whatsapp','');

UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
DROP TABLE IF EXISTS `demo_subscribers`;

CREATE TABLE `demo_subscribers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(190) NOT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL,
  `unsubscribed_at` datetime DEFAULT NULL,
  `ip_hash` char(64) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `demo_subscribers` WRITE;

UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

SET FOREIGN_KEY_CHECKS = 1;
