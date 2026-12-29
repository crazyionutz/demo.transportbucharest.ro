# Installation guide — Transport Booking Demo

**Version 1.2.1 · A short guide you can follow or share**

This is the concise installation path for the Transport Booking Demo, a simple English **PHP and MySQL** website that presents a transport service and collects real booking requests. The full, illustrated user guide (how to use every Admin screen, backups, troubleshooting and security) is in **Installation and user guide - EN**.

A Romanian version of this short guide is in `docs/ro/INSTALL-GUIDE.md`.

The website is much easier to install than WordPress. Plan about 20–30 minutes the first time.

---

## What you need

- Hosting with **cPanel**, **PHP 8.1 or newer** (tested on PHP 8.4; 8.2 or 8.3 are also fine) and **MySQL** or **MariaDB**.
- A **domain** (or a sub-domain). A free SSL certificate (padlock, `https://`) should be turned on in cPanel (**SSL/TLS Status** → *Run AutoSSL*).
- An e-mail address that will receive bookings.
- A way to send e-mail from the website:
  - your hosting mailbox (cPanel → **Email Accounts** → *Connect Devices* shows the SMTP server, port and user name), or
  - **Gmail** with a 16-letter **App Password** (not your normal Gmail password). Server: `smtp.gmail.com`, port `587`, security `STARTTLS`. How to create the App Password is explained in the full guide, chapter 2.

The file you upload is **transport-booking-demo-php-v1.2.1.zip**.

The **Full version** (React on Node.js) has different requirements (Node.js 22 or newer, MariaDB or MySQL, a Node.js Selector or VPS plan, and optional third-party accounts). They are listed in the Full version presentation document. This guide covers only the **Demo**.

| Requirement | What the Demo needs |
|---|---|
| Programming language | PHP |
| Runtime | PHP **8.1 or newer**. Tested on **PHP 8.4**. 8.2 and 8.3 are also fine. PHP 8.0 or older is not enough |
| Database | **MySQL** or **MariaDB**, UTF-8 / utf8mb4. One database is enough (host is usually `localhost`). Tested locally on MariaDB 11.8. No minimum version is pinned in the installer |
| Web server | Apache or LiteSpeed, with `.htaccess` support (clean URLs, HTTPS redirect, protected folders). No long-running process |
| Hosting type | Ordinary **shared hosting with cPanel** is enough. No Node.js Selector and no VPS are required |
| Domain | A domain or a sub-domain |
| SSL / HTTPS | A free certificate (Let's Encrypt / AutoSSL) is strongly recommended so the site opens with `https://` and a padlock |
| Cron jobs | **Not required.** Newsletter campaigns send in small batches from the Admin campaign page (the page continues automatically). If you leave the page, you can resume there. Do not add a crontab for this package |
| Background jobs | None — the site runs only when a visitor or the Admin opens a page |
| E-mail / SMTP | SMTP (STARTTLS on port 587 or SSL/TLS on port 465) or the hosting `mail()` function. Gmail with an App Password is supported. Messages are **plain text only**. Can be set in the installer or later in Admin → E-mail (SMTP) |
| PHP extensions | **Required:** `pdo_mysql`, `mbstring`, `dom` (DOMDocument), `openssl`, `json`. **Optional:** `gd` (shrinks large photos). Enable them in cPanel → **Select PHP Version** / **MultiPHP Manager** |
| Disk / RAM | The application is about 1–2 MB plus your photos. No special RAM figure; a typical shared-hosting plan is enough |
| File permissions | The site folder must be writable so the installer can create `config.php` (then typically `0640`). The `uploads/` folder must be writable for the logo and photos. Do not use `0777` |
| Third-party accounts / API keys | None required. Optional: a mailbox (hosting or Gmail) for SMTP |
| Browsers | Ordinary current desktop and mobile browsers (Chrome, Firefox, Safari, Edge). No plugin or app install |

### How to check these requirements

You can check everything in two ways. If you have SSH or **cPanel → Terminal**, run the commands below in the site folder. If you do not have SSH, upload the package first, then open `install.php` in the browser: every **required** line must show a green ✔.

**PHP version** — must be 8.1.0 or newer (8.4 is fine):

```
php -v
```

The first line must contain `PHP 8.1`, `PHP 8.2`, `PHP 8.3`, `PHP 8.4` or a later 8.x / 9.x. If the version is 8.0 or older, or the command is not found, switch the domain to PHP 8.1+ in cPanel → **Select PHP Version** / **MultiPHP Manager** and run `php -v` again.

**Required PHP extensions** — list modules, then confirm each required one is present:

```
php -m
```

`php -m` must include `pdo_mysql`, `mbstring`, `dom` and `openssl`. `json` is required (usually built in). `gd` is optional. To get a yes/MISSING report:

```
php -r 'echo "PHP ".PHP_VERSION."\n"; foreach (["pdo_mysql","mbstring","openssl","gd"] as $e) echo $e.": ".(extension_loaded($e)?"yes":"MISSING")."\n"; echo "dom: ".(class_exists("DOMDocument")?"yes":"MISSING")."\n"; echo "json: ".(function_exists("json_encode")?"yes":"MISSING")."\n";'
```

Required items must all print `yes`. `gd` may print `MISSING` — that is acceptable.

**Database client** (MySQL or MariaDB, either is fine):

```
mysql --version
```

or, if that command is not found:

```
mariadb --version
```

If neither command exists, confirm in cPanel → **MySQL® Databases** that you can create a database. There is no pinned minimum version; this package was tested on MariaDB 11.8.

**Writable folders** (replace `/path/to/site` with the real folder, for example the sub-domain’s document root):

```
test -w /path/to/site && echo "site folder writable: yes" || echo "site folder writable: NO"
test -d /path/to/site/uploads && test -w /path/to/site/uploads && echo "uploads writable: yes" || echo "uploads writable: NO"
```

Both must print `yes` before you run the installer. After a successful install, `config.php` should be mode `0640` (or `0644` if the host requires it). Never `0777`.

**HTTPS (recommended):** in cPanel open **SSL/TLS Status** and run AutoSSL for the domain. The site address should start with `https://`.

**Cron:** do not create a cron job for this Demo. None is required.

**E-mail:** not required for the installer to finish. After install, use Admin → E-mail (SMTP) → save and send a test message.


---

## 1. Choose a folder or a sub-domain

**Recommended:** a dedicated sub-domain, for example `demo.yourdomain.com`.

1. In cPanel open **Domains** (or **Subdomains**), create the sub-domain and note the folder cPanel creates for it.
2. Install **only** into that empty folder.

If you install in `public_html` instead, that folder must be empty. **Never extract this package over an existing website.** Do not change another site's files, `.htaccess` or database.

---

## 2. Create the database

In cPanel open **MySQL® Databases** (not phpMyAdmin):

1. **Create New Database** — for example `transport`. Write down the **full** name (cPanel adds a prefix, like `cpuser_transport`).
2. **Add New User** — create a user and a strong password. Write down the **full** user name and the password.
3. **Add User To Database** — select the new user and the new database → **Add** → tick **ALL PRIVILEGES** → **Make Changes**.

The database host is almost always `localhost`.

---

## 3. Upload the website

1. In cPanel open **File Manager** and go to the empty folder from step 1.
2. **Upload** the ZIP file and wait until the bar is green.
3. Right-click the ZIP → **Extract** into this same folder.
4. You should see `admin`, `assets`, `inc`, `uploads`, `index.php` and `install.php`. You may delete the ZIP.
5. In File Manager → **Settings**, tick **Show Hidden Files (dotfiles)** and check that `.htaccess` is present. Do not delete it.

---

## 4. Finish the installation (choose one method)

### Method A — `install.php` (recommended)

1. Open `https://your-subdomain/install.php` in a browser.
2. The server check must show a green ✔ on every required line.
3. Enter the database name, user and password from step 2. Leave the host as `localhost` and the prefix as `demo_`.
4. Enter the company name. Check that the website address starts with `https://` if you have a padlock. Keep **Clean web addresses** ticked.
5. Choose the admin e-mail and a password of at least 10 characters.
6. SMTP can be filled in now or later in the Admin.
7. Click **Install now**.

When you see **Installation complete**, the installer has renamed itself (`install.php.done-…`). If it could not, delete `install.php` in File Manager yourself.

### Method B — SQL import in phpMyAdmin

Use this only if you prefer not to run `install.php`. The database must be empty.

1. cPanel → **phpMyAdmin** → click the new database → **Import** → choose `sql/demo-database-schema-and-sample-data.sql` → **Import**.
2. In the website folder, copy `config.sample.php` to `config.php` and edit it: `DB_NAME`, `DB_USER`, `DB_PASS`, `SITE_URL` (no trailing slash) and a long random `APP_SECRET` (at least 32 characters).
3. **Do not** open `install.php` after a SQL import.
4. Sign in at `https://your-subdomain/admin/` with `admin@example.com` / `ChangeMe-Now-2026`, then immediately change the e-mail and the password under **My account**.

---

## 5. First sign-in and a mail test

1. Open `https://your-subdomain/admin/` and sign in.
2. **Company & contact** — real phone, address, WhatsApp number (with country code) and the e-mail that should receive bookings.
3. **E-mail (SMTP)** — fill in the server settings, then click **Save and send test**. Check the inbox and the Spam folder. The test and all other messages are **plain text only** (no HTML, no images, no editable templates).
4. On the public website, send a test booking. You should receive the operator e-mail, and the booking should appear under **Bookings**.
5. Replace the sample texts and photos with your own (see the full user guide).
6. Make a first backup (cPanel → **Backup**, or the full guide, chapter 7).

---

## Checklist

- [ ] The site opens on its own sub-domain or in its own empty folder, not over another website.
- [ ] The home page, a transfer page, **Book**, **Contact** and **FAQ** open without error.
- [ ] `https://your-domain/sitemap.xml` and `https://your-domain/robots.txt` open.
- [ ] You can sign in to `/admin/`.
- [ ] The test e-mail arrived.
- [ ] A test booking was saved and e-mailed.
- [ ] `install.php` is gone or renamed (or was never used, if you chose Method B).
- [ ] After a SQL import, the default admin password has been changed.
- [ ] The footer still shows “transportbucharest.ro – Licensed demo”.

For every Admin screen, backups, troubleshooting and security tips, use the **Installation and user guide**. If something fails, start with chapter 9 of that guide.

transportbucharest.ro – Licensed demo
