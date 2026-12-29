<?php
declare(strict_types=1);

/** CREATE TABLE statements. $p = table prefix (validated). */
function schema_sql(string $p): array
{
    $opt = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    return [
        "CREATE TABLE `{$p}settings` (k VARCHAR(64) NOT NULL PRIMARY KEY, v MEDIUMTEXT NOT NULL) $opt",
        "CREATE TABLE `{$p}admins` (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, email VARCHAR(190) NOT NULL UNIQUE, pass_hash VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, last_login DATETIME NULL) $opt",
        "CREATE TABLE `{$p}pages` (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(120) NOT NULL UNIQUE, kind VARCHAR(20) NOT NULL DEFAULT 'page', title VARCHAR(200) NOT NULL, intro VARCHAR(400) NOT NULL DEFAULT '', body MEDIUMTEXT NOT NULL, meta_title VARCHAR(200) NOT NULL DEFAULT '', meta_desc VARCHAR(300) NOT NULL DEFAULT '', sort INT NOT NULL DEFAULT 0, published TINYINT(1) NOT NULL DEFAULT 1, updated_at DATETIME NOT NULL) $opt",
        "CREATE TABLE `{$p}faqs` (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, question VARCHAR(300) NOT NULL, answer TEXT NOT NULL, sort INT NOT NULL DEFAULT 0) $opt",
        "CREATE TABLE `{$p}gallery` (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, file VARCHAR(190) NOT NULL, caption VARCHAR(200) NOT NULL DEFAULT '', sort INT NOT NULL DEFAULT 0, created_at DATETIME NOT NULL) $opt",
        "CREATE TABLE `{$p}bookings` (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, ref VARCHAR(20) NOT NULL UNIQUE, name VARCHAR(120) NOT NULL, email VARCHAR(190) NOT NULL, phone VARCHAR(40) NOT NULL, trip_type VARCHAR(10) NOT NULL DEFAULT 'oneway', pickup VARCHAR(250) NOT NULL, dropoff VARCHAR(250) NOT NULL, pickup_date DATE NOT NULL, pickup_time TIME NOT NULL, return_date DATE NULL, return_time TIME NULL, flight VARCHAR(20) NOT NULL DEFAULT '', passengers TINYINT UNSIGNED NOT NULL DEFAULT 1, luggage TINYINT UNSIGNED NOT NULL DEFAULT 0, notes TEXT NOT NULL, admin_note TEXT NOT NULL, mail_status VARCHAR(250) NOT NULL DEFAULT '', created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, ip_hash CHAR(64) NOT NULL DEFAULT '', INDEX(pickup_date), INDEX(created_at)) $opt",
        "CREATE TABLE `{$p}contacts` (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, email VARCHAR(190) NOT NULL, phone VARCHAR(40) NOT NULL DEFAULT '', message TEXT NOT NULL, is_read TINYINT(1) NOT NULL DEFAULT 0, created_at DATETIME NOT NULL, ip_hash CHAR(64) NOT NULL DEFAULT '') $opt",
        "CREATE TABLE `{$p}subscribers` (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, email VARCHAR(190) NOT NULL UNIQUE, status VARCHAR(12) NOT NULL DEFAULT 'active', created_at DATETIME NOT NULL, unsubscribed_at DATETIME NULL, ip_hash CHAR(64) NOT NULL DEFAULT '', INDEX(status)) $opt",
        "CREATE TABLE `{$p}campaigns` (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, subject VARCHAR(200) NOT NULL, body MEDIUMTEXT NOT NULL, status VARCHAR(12) NOT NULL DEFAULT 'sending', total INT UNSIGNED NOT NULL DEFAULT 0, sent_count INT UNSIGNED NOT NULL DEFAULT 0, fail_count INT UNSIGNED NOT NULL DEFAULT 0, skip_count INT UNSIGNED NOT NULL DEFAULT 0, created_at DATETIME NOT NULL, started_at DATETIME NULL, finished_at DATETIME NULL, INDEX(status)) $opt",
        "CREATE TABLE `{$p}campaign_recipients` (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, campaign_id INT UNSIGNED NOT NULL, subscriber_id INT UNSIGNED NOT NULL, email VARCHAR(190) NOT NULL, status VARCHAR(12) NOT NULL DEFAULT 'pending', error VARCHAR(250) NOT NULL DEFAULT '', sent_at DATETIME NULL, INDEX(campaign_id, status)) $opt",
        "CREATE TABLE `{$p}rate_events` (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, kind VARCHAR(20) NOT NULL, ip_hash CHAR(64) NOT NULL, created_at DATETIME NOT NULL, INDEX(kind, ip_hash, created_at)) $opt",
    ];
}
function schema_tables(): array { return ['settings', 'admins', 'pages', 'faqs', 'gallery', 'bookings', 'contacts', 'subscribers', 'campaigns', 'campaign_recipients', 'rate_events']; }
