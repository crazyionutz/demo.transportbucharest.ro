# 7. Backups (do not skip this)

A backup is a copy of your website you can use if something breaks or is deleted by mistake. You need **two things**: the **database** (bookings, texts, settings) and the **files** (especially the `uploads` folder with your logo and photos, and `config.php`).

## Easiest: cPanel Backup

1. cPanel → **Backup** (in the Files section).
2. Under **Download a MySQL Database Backup**, click your database name (for example `cpuser_transport`). A `.sql.gz` file downloads. Keep it.
3. Under **Download a Home Directory Backup**, click **Home Directory**. A `.tar.gz` file downloads with all your files. Keep it.

Do this **every week** and **before** any big change. Keep at least the last 3 copies in a safe place (your computer plus Google Drive or a USB stick).

> Many hosting companies also have **JetBackup** in cPanel with daily automatic copies. Ask your hosting company.

## Restoring

- **Database:** cPanel → Backup → **Restore a MySQL Database Backup** → choose the `.sql.gz` file → Upload.
- **Files:** cPanel → File Manager → upload the missing files or folders, or ask your hosting company to restore the home directory backup.

## Keep these private

The backups contain customer names, phones and e-mails, and `config.php` contains your database password. Never share them publicly or send them by e-mail to people you don't trust.
