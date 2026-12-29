# Transport Booking Demo — Complete Guide

**Version 1.2.1 · English · for people with no IT experience**

This guide explains, step by step, how to put the Transport Booking Demo website online and how to use it every day. You do not need to know programming. If you can use e-mail and upload a photo to Facebook, you can do this.

The Admin and the public website are in **English**. A full **Romanian** version of this guide is in the `docs/ro` folder (and in “4 - Documentation RO” on Google Drive).

Shorter companions in this folder:

- **Installation guide** (`INSTALL-GUIDE.md`) — a concise version you can send to a prospect.
- **CODEX-INSTALL.md** — a precise runbook for an assistant or technician who will install the site for you.

## Chapters

1. **What it is** — what the website does and does not do
2. **What you need before you start** — technical requirements (PHP 8.1+, MySQL/MariaDB, extensions, and the commands to check them), plus hosting, domain and e-mail (including a Gmail App Password)
3. **Installation on cPanel, step by step** (the usual way is `install.php`; you can also import the SQL file in phpMyAdmin)
4. **First sign-in and the first 10 minutes**
5. **The Admin, screen by screen**
6. **Testing that booking e-mails arrive**
7. **Backups (do not skip this)**
8. **Changing texts, photos, menus and colours**
9. **Troubleshooting — common problems and fixes**
10. **Security tips**

Words you will meet:

| Word | What it means in plain English |
|---|---|
| Hosting | The company that rents you space on a computer that is always online, where your website lives. |
| Domain | Your website's name, for example `mytransfers.com`. |
| cPanel | The control panel your hosting company gives you. It looks like a page full of icons. |
| Database (MySQL / MariaDB) | A place where the website stores bookings, texts and settings. You create it once in cPanel. |
| File Manager | The cPanel tool to upload and see your website files, like the Explorer/Finder on your computer. |
| SMTP | The way a website sends e-mails through a real mailbox (Gmail or your own). |
| App Password | A special 16-letter password that Gmail gives you only for one app (your website). |
| Admin | The private part of your website, at `your-domain/admin/`, where you manage everything. |

Footer credit: every page shows “transportbucharest.ro – Licensed demo”. This is part of the licence and must stay.

The website package to upload is **transport-booking-demo-php-v1.2.1.zip**.
