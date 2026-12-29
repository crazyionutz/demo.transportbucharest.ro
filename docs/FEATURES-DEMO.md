# Features in the Transport Booking Demo right now

**Version 1.4.4 · English-only PHP + MySQL site · 10 December 2026**

This is an exhaustive list of what the current demo actually does. It is not a sales comparison with the full version. Items that people often expect, and that this demo does **not** have, are listed at the end so they are not assumed.

---

## 1. Installation and first run

- Guided installer at `install.php`: checks PHP 8.1+, PDO MySQL, mbstring, DOM, OpenSSL, JSON, writable site folder and `uploads/` (GD optional).
- Installer form: database host, name, user, password, table prefix (`demo_` by default), company name, site URL, “Clean web addresses”, admin e-mail and password (min. 10 characters), optional SMTP (host, port, STARTTLS/SSL/none, user, password, From).
- Creates all tables, writes `config.php` (permissions 0640), seeds generic sample content (not Otopeni-specific), creates the single admin account, then **renames itself** to `install.php.done-<random>`. If the rename fails, it tells the owner to delete `install.php`.
- Refuses to run again when `config.php` already exists; tries to disable itself if opened later.
- Rolls back created tables and `config.php` if installation fails mid-way.
- Alternative to the installer: import `sql/demo-database-schema-and-sample-data.sql` into an empty database, then copy `config.sample.php` to `config.php` and fill in DB credentials, `SITE_URL` and `APP_SECRET`. After this path the first login is `admin@example.com` / `ChangeMe-Now-2026` (must be changed at once). Do not run `install.php` after a SQL import.
- Package is a zip meant for cPanel File Manager upload and extract. Includes `.htaccess` for clean URLs and to block `inc/`, `config.php`, renamed installer, `docs/` and `sql/` from the web.
- Works without Composer or a PHP framework. Runs on shared hosting (Apache / LiteSpeed). A `index.php?p=` mode exists if rewrite is unavailable.

---

## 2. Public website

- English only. No language switcher, no translations.
- Pages: Home, Airport transfers (hub), individual transfer pages, About, FAQ, Gallery, Contact, Book, Privacy policy. Extra “Page” or “Transfer” pages can be added in Admin.
- Header menu and footer links are editable. A **Book now** button is always in the header.
- Footer: company blurb, contact details, link list, newsletter form, year + company name, and the fixed credit “transportbucharest.ro – Licensed demo” (link to https://transportbucharest.ro).
- Floating **WhatsApp** button, shown only when a number is saved in Admin (wa.me link).
- Home: hero, editable body, cards for transfer routes, booking call-to-action.
- Transfer hub lists published transfer pages; each transfer page has breadcrumbs and its own body.
- FAQ: accordion (`<details>`) from the FAQ table.
- Gallery: uploaded images with captions.
- Contact: form (name, e-mail, optional phone, message) plus company details and WhatsApp link. **No captcha.**
- Newsletter: e-mail + consent checkbox in the footer (single opt-in; no confirmation e-mail). A public **unsubscribe** page (signed token in the link, confirm before leaving the list) is linked from every campaign message. Re-subscribing marks the address active again.
- Booking form (real requests, saved to the database):
  - one way or return;
  - pick-up and drop-off (free text, no map, no autocomplete);
  - date and time (and return date/time when return is chosen);
  - optional flight number;
  - passengers and suitcases;
  - name, e-mail, phone, notes;
  - privacy checkbox.
  - **No prices, no payment, no car or driver selection** on the public form (the demo client portal shows prices and a simulated payment, see section 4b).
- Invisible anti-spam on booking, contact and newsletter: hidden honeypot, signed time token (must wait at least 3 seconds, at most 24 hours), CSRF token, per-IP rate limits.
- No custom 404 page: unknown addresses (including the former `/reviews` path) return a plain “Not found” (owners can add their own).
- Responsive layout, mobile menu, skip-to-content link. CSS and a small JS file are local. **No external CDNs, no Google Fonts, Maps, Analytics or Tag Manager.**
- Clean URLs (`/about`) when enabled; otherwise `index.php?p=about`.

---

## 3. Search engine markup (SEO)

- Per-page **SEO title** and **meta description**, editable in Admin (with a character counter; recommended 60 / 120–160).
- Canonical URL on each public page (self-canonical, no cross-domain canonicals).
- Open Graph tags (type, site name, title, description, url, image when a logo exists) and a basic Twitter card.
- JSON-LD: `LocalBusiness` (home and contact), `FAQPage` (FAQ), `Service` (a transfer page), `BreadcrumbList` where used. **No review or aggregate-rating markup.**
- Dynamic `sitemap.xml` of all published pages (no automatic submission, no IndexNow). The unsubscribe page is not listed.
- `robots.txt`: allows the site, disallows `/admin/`, points at the sitemap.
- Admin is `noindex, nofollow`. The unsubscribe page is also `noindex, nofollow`.
- Semantic HTML (`header`, `nav`, `main`, `footer`, headings). Image captions/alt on gallery photos.

---

## 4. Admin

- Sign-in at `/admin/` with e-mail and password (`password_hash` / `password_verify`). Session cookie: HTTP-only, SameSite=Lax, Secure on HTTPS. Idle sign-out after 2 hours. Login is rate-limited (8 tries / 15 minutes). “Sign out” uses CSRF.
- Left-hand menu with badges for recent booking requests (last 48 hours) and unread contact messages.
- **Booking requests — list:** a simple received-requests list, newest first, with optional upcoming/past (by pick-up date), a status filter and search (name, e-mail, phone, reference, route). Status column: New, Confirmed, Driver assigned, In progress, Completed, Cancelled.
- **Booking requests — one record:** trip and customer details, mail-send result, **Status & assignment** (status, price, driver, vehicle; “Driver assigned” needs both), delete. For demo-client bookings a status change writes a simulated e-mail to the Demo outbox. Private notes are not stored (GDPR).
- **Vehicles & drivers:** plain records (name, plate, seats / name, phone, languages): add, hide/show, delete. Drivers have no login.
- **Demo outbox & reset:** every e-mail the demo would send is listed instead of being sent; **Reset demo data now** button.
- **No bookings calendar.**
- **Contact messages:** list, mark as read, delete.
- **Pages & SEO:** list with title/meta lengths; edit existing pages; create a new page or a new transfer page; hide (except Home); delete non-system pages; simple HTML toolbar (headings, paragraphs, bold, italic, lists, links, preview). Saved HTML is sanitised (no scripts, styles, event handlers, or javascript: links).
- **FAQ:** add, edit, reorder, delete questions.
- **Gallery:** upload JPG/PNG/WEBP (max 5 MB, resized when GD is available), caption, order, delete. Non-images are rejected; `uploads/` cannot run PHP.
- **Menus & footer:** one `Label | address` line per link for the header and the footer; footer text. javascript: links are dropped. The licensed-demo credit cannot be removed.
- **Company & contact:** name, slogan, public phone and e-mail, notify e-mail, WhatsApp number, address, city, country, hours; toggle for the customer “we received your request” e-mail; toggle for clean URLs.
- **Logo & colours:** logo upload/remove; four theme colours; reset colours. Invalid colour values are rejected (no CSS injection).
- **E-mail (SMTP):** transport (SMTP or hosting `mail()`), host, port, STARTTLS/SSL/none, user, encrypted password (never shown again), From address, “save and send test”. This screen is for **delivery settings only**. There is no template list, no template editor, and no HTML/image options.
- **Newsletter:** compose a subject and a plain-text body; send a test to the signed-in admin; send a campaign to all active subscribers (batched, with a progress page and resume if the request stops); list of campaigns and per-recipient sent/failed/skipped status; subscriber list with status; remove; CSV export (safe against spreadsheet formulas).
- **My account:** change sign-in e-mail and password (current password required).
- Hidden **About the full version** page, linked only from the Admin footer, rendering the sales comparison from a shipped markdown file.
- “View website” opens the public site in a new tab.

---

## 4b. Public demo accounts and client portal (v1.4)

- One-click sign-in (v1.4.2): the **/demo** page, the Admin sign-in page and the client sign-in page have buttons **Intră ca admin demo / Sign in as demo admin** and **Intră ca client demo / Sign in as demo client**. Each is a normal POST with CSRF that sends the demo account and signs the visitor in. No e-mail or password of the demo accounts is written on any page, and the visible sign-in fields are not pre-filled (the Admin sign-in form stays empty for the owner). A strip at the top of the public site links to /demo.
- **Demo admin:** normal admin menu, but no My account, E-mail (SMTP) or Demo baseline screens and no booking-recipient address: it cannot change passwords, e-mails or demo settings.
- **Client portal (/portal, noindex):** My bookings (status, price, payment, driver, vehicle), new booking request on fixed demo routes (no free-text address), cancel New/Confirmed bookings, simulated payment of Confirmed/Driver-assigned bookings, E-mail notifications (simulated e-mails). No registration, no password or e-mail change. CSRF on every form; login rate-limited.
- **Seed data:** 3 vehicles, 3 drivers, 6 demo-client bookings (one per status) with dates relative to today, and their simulated messages.
- **Resets:** lazy daily reset to the seed state (first request of a new day, with a lock, no cron); the 30-minute auto-reset also re-seeds; an admin can click Reset demo data now. Footer note: “Demo data resets daily (Datele demo se resetează zilnic)”.

## 4c. Phone layout (v1.4.1)

Admin, the client portal, `/demo` and the public pages are usable on phones (360–414 px): collapsible ☰ Menu in Admin, tables and editors shown as one card per row with the field name above each value, full-width inputs and selects, large checkboxes, buttons at least 44 px tall, 16 px text, and no horizontal page scrolling.

## 5. E-mail (plain text only)

The demo sends **only simple plain-text messages**.

- `Content-Type: text/plain; charset=UTF-8` on every message. No `text/html`, no `multipart/*`, no inline images, no attachments, no logo in the message.
- Transactional wording (bookings, contact, SMTP test) is **hard-coded** in the software (English). Newsletter campaigns use the subject and body the operator types, still as plain text, plus a fixed unsubscribe footer. There is no e-mail template table, no Admin template editor, and no placeholder language for designing HTML templates.
- Delivery: SMTP (STARTTLS on 587 or SSL on 465, AUTH LOGIN; Gmail App Password supported) or the hosting `mail()` function. SMTP password is stored encrypted. Certificate verification is on for TLS.
- The operator address is “E-mail that receives bookings and messages” (`notify_email`).
- **Messages that actually go out:**
  1. **Operator — new booking** (always attempted): reference, customer details, route, dates, flight, passengers, notes, Admin link. Reply-To is the customer.
  2. **Customer — request received** (optional, on by default): thanks, reference, route and date, “this is not yet a confirmation”, company name and phone.
  3. **Operator — contact form:** name, e-mail, phone, message. Reply-To is the visitor.
  4. **SMTP test** (from Admin): a short “if you can read this…” plain-text note.
  5. **Newsletter test** (from Admin → Newsletter): the drafted subject and body, sent only to the signed-in admin, with a note that it is a test.
  6. **Newsletter campaign** (from Admin → Newsletter): the drafted subject and body, sent to each active subscriber, with a plain-text unsubscribe footer and a `List-Unsubscribe` header. Sending is batched (a few messages per request) and can be resumed. Each recipient’s result (sent, failed, skipped) is stored.
- Sign-up itself does **not** send a confirmation e-mail.
- Since v1.4 **no e-mail is really sent** by the demo: every message goes to the Demo outbox (simulated). The only exception is the owner's own SMTP test, delivered only to the owner address. Booking-status e-mails exist only as simulated outbox entries for the demo client. There are no reminders, no review-invitation e-mails, no calendar invites (.ics), and no HTML newsletters.

---

## 6. Security

- PDO prepared statements; output escaping (`htmlspecialchars`); CSRF on every state-changing form (including unsubscribe confirmation).
- Passwords hashed with `password_hash`. SMTP secret encrypted at rest.
- Security headers: `X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options`, a restrictive `Content-Security-Policy` (self + images + inline CSS for theme colours; no external scripts).
- Uploads: type checked with `getimagesize`, random file names, PHP execution disabled in `uploads/`.
- Admin and installer are not indexed. `config.php` and `inc/` are blocked by rewrite rules / `.htaccess`.
- Rate limits on booking, contact, newsletter and login. Honeypot + timing token on public forms.
- Unsubscribe links use an HMAC token (subscriber id + e-mail, signed with `APP_SECRET`). GET shows a confirm page; POST performs the unsubscribe (avoids prefetch).
- Session regeneration on login and on password change.

---

## 7. Sample content shipped at install

- Generic company “Example Transfers” in “Example City” (editable).
- Three example transfer routes (city centre, train station, mountain resort) plus About, FAQ, Privacy, Home, Book, Contact, Gallery.
- Six sample FAQ items and six generated placeholder gallery photos.
- Default colours and menus (no Reviews link). WhatsApp is off until a number is entered.

---

## 8. Documentation shipped with the package

- Full installation and user guide (English and Romanian), PDF and HTML, for people with no IT experience.
- Short installation guide (EN/RO) suitable to send to a prospect.
- `CODEX-INSTALL` runbook (EN/RO) for an assistant or technician, with placeholders and hard rules (install only in the dedicated folder/sub-domain; never touch other sites, their `.htaccess`, or other databases).
- This feature list (`FEATURES-DEMO.md`).

---

## 9. What this demo does not have

(So these are not missing by accident.)

- **No on-site reviews:** no public reviews page or form, no reviews on the home page, no review JSON-LD, no Admin moderation, no review-pending e-mail, no reviews table or sample reviews.
- **No bookings calendar.** Statuses are set by hand; there are no automated workflows.
- Only two shared public demo accounts (admin (operator) and client). No role system (Owner, Operator, Driver, Customer, Partner), no driver app or driver login, no dispatch board, no Today board, no client registration.
- No real payments, payment links, invoices, or automated invoice workflows (the client portal payment is simulated).
- No maps, route planner, address autocomplete, POIs, guides, tours, or blog.
- No translations / multilingual publishing, no Content Studio visual editor beyond the simple English page box.
- No licensing engine, no PWA/push, no AI assistant, no Google login or passwordless login, no GDPR request module, no activity/error log UI, no AdSense, no partner APIs, no live flight data.
- **No editable e-mail templates**, no HTML e-mails, no images in e-mail, no dynamic template variables, no review-reminder campaigns (Google, Tripadvisor, Booking.com or others), no booking-status e-mails, no .ics calendar attachments from the demo itself.
- Newsletter campaigns are plain text only (no HTML broadcast templates, no double opt-in).
- The demo receives **no product updates**.

Those items belong to the full version (or to its roadmap), not to this demo.
- Full version features (v1.4.3): the public **/full-version** page presents the verified features of the full script (Google Calendar for operators, the .ics + PDF sheet for the traveller sent by the operator with one click, instant status change on Stripe card payments, review platforms and verified reviews, maps, lifecycle, payments, languages, portal, push, SEO, security/GDPR). The guides include chapter 11, “Full version features” (EN) / „Funcțiile versiunii full” (RO).
- Comparison table (v1.4.4): the public **/full-version** page has a feature-by-feature table (Feature | Demo | Full version, ✓ and ✗) and a gallery of screenshots of the full version's public pages (booking form, map pin, route planner, guide map, Spanish booking form, phone view).
