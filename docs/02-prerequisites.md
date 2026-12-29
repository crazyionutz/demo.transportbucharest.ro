# 2. What you need before you start

Get these four things ready. It usually takes 30–60 minutes the first time.

## Technical requirements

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


## 2.1 Web hosting with cPanel, PHP and MySQL

Buy a “shared hosting” or “web hosting” plan from any hosting company. When you compare plans, check that the plan has:

- **cPanel** (most cheap hosting plans have it),
- **PHP 8.1 or newer** (tested on PHP 8.4; 8.2 or 8.3 are also fine),
- **MySQL or MariaDB** databases (at least 1),
- a **free SSL certificate** (often called “Let's Encrypt” or “AutoSSL”) so your site opens with `https://` and a padlock.

The website itself is small (about 1 MB). Any plan is big enough.

> **Tip:** If you are not sure, write to the hosting company before you buy: “Does this plan include cPanel, PHP 8.1+, MySQL and free SSL?” The installer also checks the required PHP extensions: `pdo_mysql`, `mbstring`, `dom`, `openssl` and `json` (`gd` is optional).

## 2.2 A domain name

Your website address, for example `mytransfers.com`. You can buy it from the same hosting company (easiest: they connect it for you) or from a domain shop. If you buy it somewhere else, the hosting company will tell you which two “nameservers” to write at the domain shop.

## 2.3 An e-mail address for bookings

Bookings are sent to an e-mail address you choose (for example `bookings@mytransfers.com` or a Gmail address). You will write this address in the installer.

## 2.4 A way for the website to send e-mails (SMTP)

The website must send e-mails through a real mailbox. You have two good options:

**Option A — your hosting e-mail (simplest if you have it).** In cPanel open **Email Accounts**, create e.g. `bookings@mytransfers.com`, then click **Connect Devices**. cPanel shows the “Outgoing Server” (for example `mail.mytransfers.com`), the **SMTP port** (465 = SSL/TLS, or 587 = STARTTLS), the user name (the full e-mail address) and the password you chose.

**Option B — Gmail with an App Password.** Gmail does not let websites use your normal password. You create a special **App Password**:

1. Open https://myaccount.google.com and sign in to the Gmail account you want to use.
2. Click **Security**.
3. Turn on **2-Step Verification** if it is off (Google will guide you; you need your phone). App Passwords only appear after this is on.
4. Go back to https://myaccount.google.com/apppasswords (or search “App passwords” in the search box at the top of your Google Account).
5. Type a name such as `My website` and click **Create**.
6. Google shows a **16-letter password** in four groups (like `abcd efgh ijkl mnop`). **Copy it now** — Google shows it only once. Spaces do not matter.
7. Your Gmail settings for the website are:

| Setting | Value |
|---|---|
| SMTP server | `smtp.gmail.com` |
| Port | `587` |
| Security | `STARTTLS` |
| User name | your full Gmail address |
| Password | the 16-letter App Password |
| Sender address (From) | the same Gmail address |

> Gmail allows about 500 e-mails per day, which is far more than a booking website needs.

You can also skip e-mail in the installer and set it later in **Admin → E-mail (SMTP)**.
