# CODEX-INSTALL — Transport Booking Demo (PHP)

Deterministic runbook for an assistant or technician who will install this package on a cPanel account. Read the **Hard rules** first. Do not improvise. If a required input is missing, stop and ask.

The human-facing short guide is `INSTALL-GUIDE.md`. The full user guide is `docs/00-README.md` (built as *Installation and user guide - EN*).

---

## Hard rules (do not violate)

1. Install **only** into the dedicated demo folder or sub-domain given in the inputs (`SITE_FOLDER` / `SITE_URL`). If that value is missing, **stop**.
2. **Never** modify any other website on the same hosting account: no other folders, no other `index.php`, no other themes, no other CMS, no other booking script.
3. **Never** edit, replace, rename or delete another site's `.htaccess`.
4. **Never** use, alter, drop, import into or overwrite a database that already belongs to another site. Create or use **only** the database named in `DB_NAME`. If `DB_NAME` already has tables that do not start with `DB_PREFIX`, **stop**.
5. **Never** deploy to, log into, or change **transportbucharest.ro** or **travelbymaria.ro** (files, databases, cPanel, DNS, e-mail). This package is a standalone demo.
6. Do not run `install.php` against a database that already has this demo's tables, and do not import the SQL file into a database that is not empty (unless the owner has clearly asked for a wipe of **this** demo database only).
7. Do not print, log or commit secrets (`DB_PASS`, SMTP password, `APP_SECRET`, admin password, cPanel password). After the install, tell the owner to change the admin password if Method B was used.
8. If anything is unclear or a check fails, **stop** and report what you saw. Do not “try another folder” or another database.

---

## Required inputs (replace every placeholder before you start)

```
SITE_URL=https://demo.example.com
SITE_FOLDER=/home/CPANEL_USER/demo
  # Absolute path of the empty target folder (the document root of the demo sub-domain).
  # Example: /home/cpuser/demo  or  /home/cpuser/public_html/demo
CPANEL_USER=cpuser

DB_HOST=localhost
DB_NAME=cpuser_transport
DB_USER=cpuser_transport
DB_PASS=********
DB_PREFIX=demo_
  # Leave demo_ unless the owner asked for a different prefix.

ADMIN_EMAIL=owner@example.com
ADMIN_PASSWORD=********
  # At least 10 characters. Used by Method A. For Method B the first login is
  # admin@example.com / ChangeMe-Now-2026 and must be changed immediately.

COMPANY_NAME=Example Transfers

# SMTP — optional at install time; can be set later in Admin → E-mail (SMTP)
SMTP_HOST=
SMTP_PORT=587
SMTP_SECURE=tls
  # tls = STARTTLS (port 587). ssl = SSL/TLS (port 465). none = no encryption (not recommended).
SMTP_USER=
SMTP_PASS=
SMTP_FROM=
```

Method to use (pick one, default A): `INSTALL_METHOD=A`  (`A` = install.php, `B` = SQL import + config.php).

Package file: `transport-booking-demo-php-v1.2.1.zip`. SQL file (Method B only): `sql/demo-database-schema-and-sample-data.sql`.

---

## Technical requirements (verify each item before you install)

This package is the **Demo** only (PHP + MySQL). The **Full version** (React on Node.js 22+, MariaDB/MySQL, Node.js Selector or VPS, optional third-party APIs) has different requirements and is **not** installed from this zip. Do not try to run this package as a Node.js application.

If SSH or **cPanel → Terminal** is available, run the commands below and record the output. If SSH is not available, complete the upload first, then use `SITE_URL/install.php`: every **required** row must be a green ✔ before you submit the form. If a required check fails, **stop**, enable the missing item (cPanel → **Select PHP Version** / **MultiPHP Manager**, or ask the host), re-run the check, and only then continue.

| # | Requirement | Exact expectation | Command to verify | Pass only if |
|---|---|---|---|---|
| 1 | PHP runtime | PHP **8.1.0 or newer**. Tested on **PHP 8.4**. 8.2 and 8.3 are fine. 8.0 or older is a fail | `php -v` | The first line reports PHP 8.1, 8.2, 8.3, 8.4 or a later 8.x / 9.x. If `php` is missing, stop and select PHP 8.1+ for this domain, then re-run |
| 2 | PHP extensions | **Required:** `pdo_mysql`, `mbstring`, `dom` (class `DOMDocument`), `openssl`, `json`. **Optional:** `gd` | `php -m` and the one-liner below | Each required item prints `yes`. `gd` may print `MISSING` |
| 3 | Database | MySQL **or** MariaDB, UTF-8 / utf8mb4. One empty database. Host usually `localhost`. No pinned minimum version; tested on MariaDB 11.8 | `mysql --version` or, if not found, `mariadb --version`. If neither exists: confirm in cPanel → **MySQL® Databases** that `DB_NAME` can be created | A client version string is printed, **or** the cPanel database exists and `DB_USER` has all privileges on it |
| 4 | Web server | Apache or LiteSpeed with `.htaccess`. No long-running Node process. No extra web-server module beyond normal shared hosting | After extract: the file `SITE_FOLDER/.htaccess` exists. There is no `package.json` / `npm start` in this package | `.htaccess` is present. Do not overwrite an `.htaccess` outside `SITE_FOLDER` |
| 5 | Hosting | Ordinary shared hosting with cPanel is enough | Confirm the account has cPanel, PHP and MySQL/MariaDB (not a PHP-only “static files” plan, and not a Node.js app) | You can open cPanel, **Select PHP Version**, and **MySQL® Databases** |
| 6 | Domain / URL | A domain or sub-domain; `SITE_URL` has no trailing slash | The document root of `SITE_URL` is `SITE_FOLDER` | They match. Prefer `https://` when AutoSSL is available |
| 7 | SSL / HTTPS | Strongly recommended; Let's Encrypt / AutoSSL | cPanel → **SSL/TLS Status** → Run AutoSSL for the names in use. Optional: `curl -sI SITE_URL` | Certificate covers the host name. Prefer a `https://` `SITE_URL` |
| 8 | Cron / background jobs | **None required.** Newsletter batches continue on the Admin campaign page. Do **not** add a crontab for this package | `crontab -l` is not required. Do not create a new cron entry | No cron has been added for this Demo |
| 9 | E-mail / SMTP | Optional at install time. Plain text only. SMTP STARTTLS 587 or SSL/TLS 465, or hosting `mail()` | After install: Admin → E-mail (SMTP) → save and send test. Do not test with real secrets in logs | Installer can finish without SMTP. A later test send should arrive |
| 10 | Disk / RAM | About 1–2 MB plus uploads. No special RAM figure | Optional: `df -h SITE_FOLDER` — only to confirm the disk is not full | The folder has room for the zip (~1–2 MB) and future photos |
| 11 | File permissions | Site folder writable (to create `config.php`). `uploads/` writable. After install, `config.php` mode `0640` (or `0644` if the host requires it). Never `0777` | See commands below | Both `writable: yes` lines print. Never chmod `0777` |
| 12 | Third-party APIs | None required | — | Do not ask for Stripe, Google, Gemini or other Full-version keys for this Demo |
| 13 | Browsers | Current Chrome, Firefox, Safari, Edge (desktop and mobile) | Open `SITE_URL` after install | The public site and `/admin/` load in a current browser |

One-liner for items 1–2 (required extensions must all be `yes`; `gd` may be `MISSING`):

```
php -r 'echo "PHP ".PHP_VERSION."\n"; foreach (["pdo_mysql","mbstring","openssl","gd"] as $e) echo $e.": ".(extension_loaded($e)?"yes":"MISSING")."\n"; echo "dom: ".(class_exists("DOMDocument")?"yes":"MISSING")."\n"; echo "json: ".(function_exists("json_encode")?"yes":"MISSING")."\n";'
```

Writable-folder checks (replace `SITE_FOLDER` with the absolute path):

```
test -w SITE_FOLDER && echo "site folder writable: yes" || echo "site folder writable: NO"
test -d SITE_FOLDER/uploads && test -w SITE_FOLDER/uploads && echo "uploads writable: yes" || echo "uploads writable: NO"
```

After a successful Method A install you may confirm: `stat -c '%a' SITE_FOLDER/config.php` prints `640` or `644`.

## Pre-flight checks

1. Confirm `SITE_FOLDER` exists and is the document root of `SITE_URL`. If the folder is missing, create **only** that folder (or ask the owner to create the sub-domain in cPanel → **Domains** first).
2. Confirm `SITE_FOLDER` is empty of another website (no foreign `wp-config.php`, `wp-content`, `configuration.php`, or a different `config.php`). A leftover `index.html` from cPanel may be replaced. If a different live site is present, **stop**.
3. Confirm `DB_NAME` is the database created for this demo and that `DB_USER` has all privileges on it. Host is `DB_HOST` (usually `localhost`).
4. Re-run the Technical requirements checks above (at least `php -v`, the extension one-liner, and the database / writable-folder checks). Confirm PHP 8.1+ with `pdo_mysql`, `mbstring`, `dom`, `openssl` and `json` (optional: `gd`). In cPanel: **Select PHP Version** / **MultiPHP Manager**. If a required check fails, **stop**.
5. Prefer `https://` on `SITE_URL` when AutoSSL / the padlock is available. No trailing slash.

---

## Method A — `install.php` (default)

1. Upload `transport-booking-demo-php-v1.2.1.zip` into `SITE_FOLDER` only. Extract it in that folder. Delete the ZIP afterwards if you wish. Expected entries: `admin/`, `assets/`, `inc/`, `uploads/`, `index.php`, `install.php`, `.htaccess`, `config.sample.php`.
2. Confirm `.htaccess` was extracted (cPanel File Manager: Settings → Show Hidden Files). Do not overwrite an `.htaccess` outside `SITE_FOLDER`.
3. Open `SITE_URL/install.php`. Required checks must be green.
4. Submit the installer once, with:
   - database: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, prefix `DB_PREFIX`;
   - site name: `COMPANY_NAME`;
   - website address: `SITE_URL`;
   - clean web addresses: on (unless the server is not Apache/LiteSpeed);
   - admin: `ADMIN_EMAIL`, `ADMIN_PASSWORD`;
   - SMTP fields if provided.
5. Success page must say **Installation complete**. Confirm `config.php` exists in `SITE_FOLDER` and `install.php` has been renamed to `install.php.done-*`. If the rename failed, delete `install.php` yourself (only that file, in `SITE_FOLDER`).
6. Do not leave the installer runnable.

If the installer reports that tables with this prefix already exist: **stop** (or, only if the owner asked to reinstall **this** demo, drop tables that start with `DB_PREFIX` in `DB_NAME` only, delete `SITE_FOLDER/config.php`, restore `install.php`, and retry).

---

## Method B — SQL import + `config.php`

1. Same upload and extract as Method A, into `SITE_FOLDER` only.
2. Confirm `DB_NAME` has **no** tables. Import `sql/demo-database-schema-and-sample-data.sql` into `DB_NAME` only (phpMyAdmin → the demo database → Import). Wait for the success message.
3. Copy `SITE_FOLDER/config.sample.php` to `SITE_FOLDER/config.php`. Edit **only this file**. Set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_PREFIX`, `SITE_URL`, and a new random `APP_SECRET` (at least 32 characters). Never copy `config.php` from another site.
4. Do **not** open `install.php`. You may rename or delete `SITE_FOLDER/install.php` so it cannot be run.
5. Sign in at `SITE_URL/admin/` with `admin@example.com` / `ChangeMe-Now-2026`. Immediately go to **My account** and change the e-mail to `ADMIN_EMAIL` and the password to `ADMIN_PASSWORD`.

---

## After either method

1. Sign in at `SITE_URL/admin/`.
2. **Company & contact**: set the real notify e-mail, phone and WhatsApp if provided. Keep **Clean web addresses** ticked unless verification shows broken links.
3. **E-mail (SMTP)**: if SMTP inputs are present, save them and click **Save and send test** to `ADMIN_EMAIL`. Report the on-screen result. Do not log the SMTP password.
4. Send one test booking on the public `/book` page. Confirm it appears under **Bookings** and that the operator e-mail was attempted (`Operator e-mail` on the booking). E-mails must be **plain text only** (`Content-Type: text/plain; charset=UTF-8`): no HTML, no images, no attachments. There is no template editor; do not look for one and do not add one.
5. Hand the site URL, the admin URL, and the admin e-mail to the owner. Do not send passwords in a chat log if it can be avoided; prefer a channel the owner already uses.

---

## Verification checks (all must pass)

- `SITE_URL/` returns HTTP 200 and shows the home page, including the footer “transportbucharest.ro – Licensed demo”.
- `SITE_URL/book`, `SITE_URL/contact`, `SITE_URL/faq`, `SITE_URL/airport-transfers` return 200. `SITE_URL/reviews` returns 404 (reviews are not in this demo).
- `SITE_URL/sitemap.xml` is XML with page URLs. `SITE_URL/robots.txt` disallows `/admin/` and points at the sitemap.
- `SITE_URL/admin/` redirects to the sign-in page when logged out, and signs in with the admin account.
- `SITE_FOLDER/config.php` exists and is not downloadable from the web (`SITE_URL/config.php` must not show secrets; expect 403 or empty).
- `install.php` is not runnable (renamed, deleted, or reported as already installed).
- No files were changed outside `SITE_FOLDER`. No database other than `DB_NAME` was modified.

---

## Rollback (this installation only)

Only if the owner asks to undo **this** demo:

1. Drop tables in `DB_NAME` whose names start with `DB_PREFIX` only — or drop `DB_NAME` if it was created solely for this demo.
2. Delete the contents of `SITE_FOLDER` only (not the parent account, not `public_html` if other sites live there).
3. Do not touch any other database or folder.

transportbucharest.ro – Licensed demo
