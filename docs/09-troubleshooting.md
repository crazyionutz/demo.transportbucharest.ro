# 9. Troubleshooting — common problems and fixes

**The installer shows a red ✘ next to “PHP version”.**
cPanel → **Select PHP Version** (or **MultiPHP Manager**) → choose **8.2** or **8.3** for your domain → Save. Reload the installer.

**A red ✘ next to “pdo_mysql”, “mbstring”, “DOM” or “OpenSSL”.**
cPanel → **Select PHP Version** → **Extensions** tab → tick `pdo_mysql`, `mbstring`, `dom` (or `xml`), `openssl` (and `gd` for photo shrinking) → reload. If you can't find it, ask your hosting company: “Please enable pdo_mysql, mbstring, dom and openssl for PHP 8.2 on my account.”

**“Website folder is writable” or “uploads folder is writable” is red.**
File Manager → right-click the folder (`public_html` or `uploads`) → **Change Permissions** → set **755** → Save.

**The installer says “Could not connect to the database”.**
Check: (1) the full database name and user name include the cPanel prefix (like `cpuser_transport`); (2) the password is correct (create a new one in MySQL Databases → *Change Password* if unsure); (3) the user was **added to the database with ALL PRIVILEGES** (step A5–A6). Host is `localhost`.

**“This database already has tables starting with demo_”.**
You installed before. Either use a different prefix (for example `demo2_`) or see “install again from zero” in chapter 3.

**I see the installer page again / “Already installed”.**
The website is installed. Go to `/admin/`.

**Links on my website show “Not found”, but the home page works.**
Your server does not use the hidden `.htaccess` file. Check it was uploaded (File Manager → Settings → Show Hidden Files). If it is there and links still fail, go to Admin → Company & contact and **untick “Clean web addresses”**. Links will then look like `index.php?p=about` and will work everywhere.

**The test e-mail fails.** Read the red message:
- *AUTH (password) failed: 535…* → wrong user name or password. For Gmail you **must** use an App Password, not your normal password.
- *Cannot connect to …* → wrong server or port, or the hosting blocks that port. Try port 465 with SSL/TLS, or use your hosting e-mail (server `mail.your-domain`). Some hosts block Gmail SMTP — ask them, or use your hosting e-mail.
- *STARTTLS negotiation failed* → choose SSL/TLS with port 465 instead.
- *No sender address* → fill in “Sender address (From)”. With Gmail it must be the same Gmail address.

**E-mails arrive in Spam.**
Mark them “Not spam”. Use SMTP instead of “Hosting default”. With your own domain, ask your hosting company to turn on **SPF and DKIM** for your domain (in cPanel: **Email Deliverability** → *Repair*).

**The booking form says “Too many requests”.**
The same internet connection sent more than 5 bookings in one hour (protection against robots). Wait one hour.

**Sending a form says “Your session expired”.**
The page was open too long. Refresh it and send again.

**My photo upload fails.**
Use JPG, PNG or WEBP under 5 MB. If photos from a phone are bigger, resize them first. Check that `uploads` has permission 755.

**I forgot my admin password.**
1. cPanel → **phpMyAdmin** → click your database → click the table **demo_admins** → click **Edit** on your row.
2. In the field `pass_hash`, delete what is there and paste exactly:
   `$2y$12$0RNZRvhk1O/2a4dvlIHc6eHuiVXMzjb0iauUqiLMw60IvxgztRKtO`
3. Click **Go**. Now sign in with your e-mail and the temporary password **Temporary-Reset-2026**.
4. **Immediately** go to Admin → My account and choose a new password.

**I see “This site is not installed yet”.**
The file `config.php` is missing. Restore it from your backup, or install again (chapter 3).

**Something else.** Write down exactly what you clicked and what you saw (a screenshot helps) and contact whoever installed the website for you.
