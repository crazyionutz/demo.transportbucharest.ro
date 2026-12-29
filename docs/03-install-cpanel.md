# 3. Installation on cPanel, step by step

You will: **(A)** create a database, **(B)** upload the website, **(C)** run the installer. Keep a notepad open to write down names and passwords.

## A. Create the database (5 minutes)

1. Sign in to **cPanel** (your hosting company sent you the link, user name and password by e-mail; it often looks like `https://yourdomain.com/cpanel` or `https://yourdomain.com:2083`).
2. Find the **Databases** section and click **MySQL® Databases** (not “phpMyAdmin”).
3. Under **Create New Database**, type a short name, for example `transport`, and click **Create Database**. cPanel adds your account name in front, so the real name becomes something like `cpuser_transport`. **Write down the full name.**
4. Click **Go Back**. Scroll down to **MySQL Users → Add New User**. Type a user name, for example `transport` (it becomes `cpuser_transport`). Click **Password Generator**, tick “I have copied this password to a safe place”, click **Use Password**, then **Create User**. **Write down the full user name and the password.**
5. Click **Go Back**. Scroll to **Add User To Database**. Choose your new user and your new database, click **Add**.
6. On the next page tick **ALL PRIVILEGES** and click **Make Changes**.

✅ You now have: database name, database user, database password. The database host is almost always `localhost`.

> If your hosting uses **MySQL Database Wizard** instead, it asks the same things in the same order.

## B. Upload the website (5 minutes)

1. Download the file **transport-booking-demo-php-v1.2.1.zip** to your computer. **Do not unzip it on your computer.**
2. In cPanel, open **File Manager**.
3. Open the folder **public_html** (double-click it). This is the folder your domain shows.
   - **Recommended:** put the demo on its own sub-domain, for example `demo.mytransfers.com`. Create the sub-domain first in cPanel → **Domains**, then open the folder cPanel created for it (often `demo` or `public_html/demo`).
   - If **public_html** already contains another website, do **not** extract this ZIP over it. Use a new sub-domain or a new empty folder. Do not change the other site's files, `.htaccess` or database.
4. Click **Upload** at the top. Drag the ZIP file into the window. Wait until the bar is green and says 100%.
5. Go back to File Manager (click “Go Back to …”). Click **Reload** if you don't see the ZIP.
6. Right-click the ZIP file and choose **Extract**. Leave the folder as `/public_html` and click **Extract File(s)**.
7. You should now see folders `admin`, `assets`, `inc`, `uploads` and files `index.php`, `install.php`. You can delete the ZIP file now (right-click → Delete).

> **Hidden files:** the package includes small files named `.htaccess` that make the clean web addresses work and protect private folders. They are hidden by default. To see them, click **Settings** (top right of File Manager) and tick **Show Hidden Files (dotfiles)**. Do not delete them.

## C. Run the installer (3 minutes)

1. Open your browser and go to **https://your-domain/install.php** (for example `https://mytransfers.com/install.php`).
2. **Server check:** all lines must have a green ✔. If something is red ✘, see chapter 9 (Troubleshooting).
3. **Database:** write the database name, user and password from step A. Leave host `localhost` and prefix `demo_`.
4. **Your website:** write your company name. The website address is filled in automatically — if your site has a padlock, make sure it starts with `https://`. Keep **Clean web addresses** ticked.
5. **Admin account:** write your e-mail and choose a strong password (at least 10 characters). This is how you will sign in. Booking e-mails will go to this address at first.
6. **Sending e-mails:** optional now. Fill it in with the values from chapter 2.4 or leave the server empty and do it later.
7. Click **Install now**.

After a few seconds you see **Installation complete 🎉**. The installer has **switched itself off** (it renamed `install.php` to `install.php.done-…`), so nobody can run it again. If the page shows a red warning that it could not rename itself, delete `install.php` in File Manager yourself.

## D. Alternative: import the SQL file in phpMyAdmin

The usual way is step C (`install.php`). If you prefer, you can load a ready-made database file instead.

1. Create the database and the user as in step A. The database must be empty (no tables yet).
2. In cPanel open **phpMyAdmin**. Click your new database on the left, then the **Import** tab.
3. Click **Choose File**, select `demo-database-schema-and-sample-data.sql` (in the `sql` folder of the package), and click **Import**. Wait until you see a success message.
4. In File Manager, in the website folder, copy `config.sample.php` and rename the copy to `config.php`.
5. Right-click `config.php` → **Edit**. Fill in:
   - `DB_NAME`, `DB_USER` and `DB_PASS` (from step A; leave `DB_HOST` as `localhost` and `DB_PREFIX` as `demo_`);
   - `SITE_URL` — your website address, with `https://` if you have a padlock, and **without** a slash at the end;
   - `APP_SECRET` — a long random string (at least 32 characters; you can paste two results from the cPanel Password Generator).
6. Save the file. **Do not** open `install.php` after a SQL import (the installer would refuse, because the tables already exist).
7. Open `https://your-domain/admin/` and sign in with:
   - E-mail: `admin@example.com`
   - Password: `ChangeMe-Now-2026`
8. Go immediately to **My account** and change the e-mail and the password. Then fill in **Company & contact** and **E-mail (SMTP)**.

`install.php` (step C) is easier, because it creates your admin account and `config.php` for you.

## If you want to install again from zero

Only if something went badly wrong and you have no real bookings yet:
1. In File Manager delete `config.php` (it is in the same folder as `index.php`).
2. In cPanel → **phpMyAdmin**, open your database, tick all tables whose names start with `demo_`, and choose **Drop**.
3. Upload `install.php` again from the ZIP (or rename `install.php.done-…` back to `install.php`) and open it again.
