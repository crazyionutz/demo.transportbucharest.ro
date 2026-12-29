# 5. The Admin, screen by screen

The Admin is at **https://your-domain/admin/**. On a computer the menu is on the left; on a phone it is at the top. A red number next to a menu item means something new is waiting.

At the top right: **View website ↗** opens your public site in a new tab; **Sign out** signs you out. For safety you are signed out automatically after 2 hours without activity.

## Bookings

### Booking requests
A simple list of every request that was sent through the booking form, **newest first**. You can also show **Upcoming trips** or **Past trips** (by pick-up date), and use the **search** box (name, e-mail, phone, reference, address). Since v1.4 every request has a **status** (New, Confirmed, Driver assigned, In progress, Completed, Cancelled) and you can filter by status.

Click a **reference** (like `BK-261125-A1B2`) to open the request.

### One booking
You see the trip (from, to, date, time, return, flight, passengers, suitcases, notes) and the customer (name, e-mail, phone). Click the e-mail or phone to contact the customer directly.
- **Private note:** only you see it (for example the driver's name or the price you agreed).
- **Operator e-mail:** shows whether the booking e-mail reached your mailbox. If it says FAILED, check *E-mail (SMTP)*.
- **Status & assignment:** choose the status, the price, a driver and a vehicle, then **Save status**. “Driver assigned” needs a driver and a vehicle. For bookings made by the demo client, every status change writes a simulated e-mail to the **Demo outbox**; nothing is really sent.
- **Delete booking:** removes it for good (asks you first).

This demo has **no bookings calendar**, no driver logins and no automations. You follow up by e-mail or phone.

![Admin: the list of booking requests. The demo shows anonymous placeholder rows only.](img/demo-admin-bookings.jpg)

### Vehicles & drivers
A simple list of vehicles (name, plate, seats) and drivers (name, phone, languages). Add, hide/show or delete them. They are plain records that you pick on a booking; drivers do **not** have their own login in the demo. Use fictitious names only.

### Demo outbox & reset
Every e-mail the demo would send is listed here instead of being sent (time, recipient, subject, text). No real e-mail or payment leaves the demo. Messages to website visitors are listed without their address or content. **Reset demo data now** returns the demo data to its seed state (asks you first).

### Contact messages
Messages from the contact form. New ones have a coloured edge. **Mark as read** or **Delete**. Every message is also e-mailed to you.

## Website

### Pages & SEO
The list of all pages with the length of their **SEO title** and **meta description** (what Google shows in results). Orange numbers mean “outside the recommended length” (title up to 60 characters, description 120–160).

- **Main pages** (Home, Airport transfers, FAQ, Gallery, Contact, Book) always exist. You can edit their texts and SEO; you can hide all except Home.
- **Transfer** pages are your routes and appear under *Airport transfers* and on the Home page. Click **+ New airport transfer page** to add a route.
- **Page** = any other page (About, Privacy policy, or a new one with **+ New page**). After creating a page, add it to a menu (see *Menus & footer*).

Inside a page:
- **Page title** — the big heading at the top of the page.
- **Web address (slug)** — the end of the address, for example `old-town` → `/airport-transfers/old-town`.
- **Short introduction** — the line under the heading.
- **Page content** — the text. Use the buttons **Heading**, **Subheading**, **Paragraph**, **B** (bold), **I** (italic), **• List**, **1. List** and **Link**: select some text first, then click a button. **Preview** shows how it will look. Anything dangerous (scripts, styles) is removed automatically when you save.
- **SEO title** and **Meta description** — what Google shows. A counter helps you keep the right length.
- **Order** — smaller numbers appear first. **Visible on the website** — untick to hide a page.

### FAQ
Each question has a box. Change the text and click **Save**; use the empty box at the bottom to **Add** a question; **Delete** removes one. The FAQ is also sent to Google as “FAQ structured data”.

### Gallery
**Add a photo:** choose a JPG, PNG or WEBP image (up to 5 MB) and write a caption, then **Upload**. Big photos are shrunk automatically when your hosting supports it. Change captions/order and click **Save**, or **Delete** a photo.

### Menus & footer
Admin → **Menus & footer** edits the top menu and the footer with one row per link:

- **Label** — the text visitors see.
- **Internal page** — pick a page that already exists on the site, or leave “custom URL”.
- **URL** — used when you did not pick an internal page. Your own pages start with `/`. Outside links start with `https://`.
- **Order** — smaller numbers appear first.
- **Show** — untick to hide a link without deleting it.
- **Delete** — tick to remove the row when you save.

Three empty rows are added under each list so you can add links.

You can also edit the footer text (the short sentence under the company name) and the headings of the three footer columns: Contact, Links and Newsletter. The contact details and the newsletter form themselves are not rewritten here.

The notice that this is the free DEMO version, and the link **See what the full version contains**, are fixed in the footer. They cannot be edited or hidden. The “transportbucharest.ro – Licensed demo” credit also stays.

The footer also always shows three copyright lines, which are fixed and cannot be edited in Admin:

- © current year + the company / website name from **Company & contact**
- Script © 2026 Ionuț Ioniță
- All rights reserved. All content and information on this site are protected by copyright.

This demo is English-only, so these lines are in English.

The comparison page is public, with no login: `/full-version` (or `index.php?p=full-version` if clean URLs are off). The old Admin address `admin/?a=full-version` redirects there.

![Admin: the Menus & footer screen, with rows for label, internal page or URL, order, Show and Delete.](img/demo-admin-menus.jpg)

![The public footer: contact details, links, newsletter, copyright, the fixed demo notice and the GDPR notice.](img/demo-footer.jpg)

## Settings

### Company & contact
Company name, slogan, phone, public e-mail, **the e-mail that receives bookings and messages**, WhatsApp number, address, city, country and opening hours. These appear in the footer, on the Contact page and in the information sent to Google.
- **Send the customer an automatic “we received your request” e-mail** — on by default.
- **Clean web addresses** — keep it ticked. Untick only if links on your site show “Not found” (see chapter 9).

### Logo & colours
Upload a logo (PNG with a transparent background looks best). Choose four colours by clicking the colour boxes. **Reset colours** brings back the original ones. **Remove logo** shows the company name again.

### E-mail (SMTP)
How the website sends e-mails. Messages are always **plain text** (no HTML, no images); there is no template editor. Choose **SMTP** and fill in server, port, security, user name, password and sender address (see chapter 2.4). The password is stored encrypted and is **never shown again** — leave the field empty to keep it. **Save and send test** sends a test e-mail and shows a clear message if something is wrong.

### Newsletter
You can send a real newsletter from this screen, in **plain text only** (no HTML, no images, no templates).
- Write a **subject** and a **message**, then **Send a test to my admin e-mail** to check how it looks.
- **Send to all active subscribers** starts a campaign. The site sends a few messages at a time and shows progress, so the page does not time out; if it stops, click **Continue sending**.
- Every campaign message includes an **unsubscribe link**. The public page asks the person to confirm, then marks them as unsubscribed so later campaigns skip them. A person who subscribes again is marked active.
- Sign-up is a single step (e-mail + consent). There is no confirmation e-mail.
- **Download CSV (Excel)** saves the list (e-mail, status, dates). Formula-like addresses are escaped so Excel stays safe. **Remove** deletes one address from the database.

### My account
Change your sign-in e-mail or password. You must type your current password to save.

### About the full version
The link at the bottom of every Admin page explains what the full version adds and the rental and ownership options.


## Using the Admin on a phone (v1.4.1)

On a phone (about 360–414 px wide) the Admin and the client portal switch to a mobile layout: the left menu becomes a **☰ Menu** button, every table and editor (booking list, Menus & footer, vehicles and drivers, outbox, pages, FAQ and so on) becomes one card per row with the field name above each value, inputs and selects are full width, checkboxes are large, and all buttons are at least 44 px tall. There is no sideways scrolling.

![Admin on a phone: Menus & footer editor as cards.](img/demo-mobile-admin-menus.jpg)

## Public demo accounts and demo data (v1.4)

The public demo has two shared accounts: an **admin (operator)** account and a **client** account.

Since v1.4.2 no e-mail address or password is written on any page. Visitors sign in with one click, with the buttons **Intră ca admin demo / Sign in as demo admin** and **Intră ca client demo / Sign in as demo client**, on the **/demo** page and on the Admin and client sign-in pages. Each button sends the demo account and signs the visitor in; nothing has to be typed. The Admin sign-in form itself is empty, so the owner can type their own e-mail and password.

- The **demo admin** has the normal admin menu, but cannot open **My account**, **E-mail (SMTP)** or **Demo baseline**, and does not see the address that receives bookings. So it cannot change passwords, e-mail addresses or demo settings.
- The **demo client** sees **My bookings** with their status, price, payment, driver and vehicle; sends a new booking request on fixed demo routes (no address is typed); cancels a New or Confirmed booking; pays a confirmed booking (**simulated**, no card is charged); and reads **E-mail notifications** (simulated e-mails). There is no registration and no password change.
- **Seed data:** 3 vehicles, 3 drivers (plain records), and 6 bookings of the demo client, one in each status, with dates around today.
- **Resets:** the demo data returns to the seed state once a day (on the first visit of a new day, no cron job), when the 30-minute auto-reset restores the saved baseline, and when an admin clicks **Reset demo data now**. Datele demo se resetează zilnic.
- **Owner:** the first admin created at install stays the owner; the demo admin is added after it and never becomes the owner.

![Public demo accounts page.](img/demo-accounts.jpg)

![Client portal: My bookings with statuses, a new request and simulated e-mails.](img/demo-client-portal.jpg)

![Admin: one booking with Status & assignment.](img/demo-admin-booking-status.jpg)

## Demo baseline and its password (optional, owner only)

This part is only for someone who runs a public demo that resets itself. Normal installs can ignore it.

- **Admin → Demo baseline** saves the current content as the state the demo returns to 30 minutes after the first change.
- Saving needs a separate **baseline password**, even for a signed-in admin. A wrong or missing password changes nothing and shows an error. Wrong tries are limited (5 per browser session and 12 for the whole site in 15 minutes); after that the screen stays locked for up to 15 minutes. No IP address is stored.
- **Set it the first time:** sign in as the owner (the first admin created at install), open **Admin → Demo baseline**, and fill “Step 1 — set the baseline password”: a new password of at least 12 characters (different from your sign-in password), the same again, and your sign-in password. This is allowed only for the owner and only while no baseline password exists. Do it right away, before other people can use the Admin.
- **Change it later:** the same screen, “Change the baseline password”, needs the current baseline password.
- Only a hash of the password is kept, in a web-blocked folder outside the database, so a reset never removes it. It is not part of backups of the database, exports, the zip or these guides.
- Once the demo is protected, changing the owner's sign-in e-mail or password (My account) and the E-mail (SMTP) screen also ask for the baseline password. Other admin users cannot see or open the SMTP or baseline screens, or the address that receives bookings. After you change your own sign-in password or e-mail, save the baseline again, otherwise a reset restores the old ones.
- First click **Save current state as demo baseline** only when the demo looks exactly as you want visitors to find it.

## Demo privacy (GDPR)

The footer, and the area next to the booking, contact and newsletter forms, always show this fixed short notice, with a link to the full notice:

> Demo version – for GDPR reasons, this SCRIPT does not save the personal data of users or customers. Any change is reset automatically after 30 minutes. Please do not enter real data.

The full notice is on the public page `/full-version#gdpr`:

> Demo version – for GDPR reasons, this SCRIPT does not save the personal data of users or customers. Any change is reset automatically after 30 minutes. Please do not enter real data. Any technical logs kept by the hosting company are independent of this script; the information above describes only what the script does and does not do.

Public booking, contact and newsletter forms are validated, then the app stores only anonymized placeholders (for example “Demo visitor”). It does not store the visitor’s name, e-mail, phone, addresses, notes or IP address, and it does not send those details by e-mail.

This demo is English-only.
