# 10. Security tips

- **Use a strong, unique admin password** (at least 12 characters, not used anywhere else). Change it in Admin → My account.
- **Never share** your cPanel password, `config.php`, your App Password or your backups.
- **Use https://** — turn on the free SSL certificate in cPanel (**SSL/TLS Status** → *Run AutoSSL*), then make sure the website address in the installer started with `https://`.
- **The installer switches itself off.** If you ever see `install.php` in your File Manager on a working site, delete it.
- **Keep PHP up to date**: once a year, check cPanel → Select PHP Version and choose the newest version offered (8.2 or newer).
- **Sign out** when you use a shared computer.
- **Backups every week** (chapter 7).
- The Admin is protected against password guessing (after 8 wrong tries it waits 15 minutes) and signs you out after 2 hours without activity.
- All forms use invisible anti-spam protection (honeypot, timing token, CSRF and rate limits).
- Uploaded files are checked: only real images are accepted, and the `uploads` folder cannot run programs.
- Do not add code you found on the internet to page contents; it is removed anyway when you save.
- Customer data: only keep bookings as long as you need them, and delete old ones you no longer need. Write a real privacy policy for your country (Admin → Pages & SEO → Privacy policy).
