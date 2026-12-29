# The complete airport transfer booking script — for any city, to rent or to own

You are looking at a licensed demo of our **airport transfer booking script**: a simple English website that presents a transport service, takes real booking requests, and gives you a small Admin to follow them up. That is all this preview is meant to be. **There are no automated workflows in the demo** — no dispatch, no driver panel, no role-based operations. It is a presentation and booking-request site, and it is much easier to install and run than WordPress.

The **full version** is a complete **transport ERP**: a white-label **transport booking system** you can set up for **any transport company, in any city or at any airport**. It is not limited to Otopeni or Bucharest. [transportbucharest.ro](https://transportbucharest.ro) is simply the live example of the same script. You get clearly defined staff and client roles, end-to-end automation built on those roles, payments, multilingual publishing and SEO. You can **rent** it, or **buy it with ownership and the full source**.

The demo is a simple **PHP and MySQL** site. The full version is a **React** application on **Node.js**.

The tables below show what this demo includes, and what you get if you rent the script (monthly or annual) or buy it outright. **✅** means the feature already exists in the current full source and is included in that column. **❌** means it is not included. Rental and Ownership include the same finished product; they differ on source code, legal rights, updates and control. Prices are placeholders and will be confirmed in a quote.

**Contact us / Request a quote:** [transportbucharest.ro](https://transportbucharest.ro)

---

## What you are comparing

| | Demo (this preview) | Rental (monthly or annual) | Ownership (full rights) |
|---|---|---|---|
| What it is | A simple presentation and booking-request site, with a real enquiry form and a single-admin panel. **No automated workflows.** | The full transport ERP, licensed for your use | The full transport ERP, with the complete source and full control |
| Tech stack | PHP and MySQL | React on Node.js | React on Node.js |
| Automation | ❌ None. This demo does not run automated workflows. | ✅ End-to-end automation on defined roles | ✅ End-to-end automation on defined roles |
| Updates | **No updates, ever.** This demo is not updated. | New features and updates can be applied **on request**, on a plan **with** or **without** updates and maintenance | You receive the source and decide if and when to apply updates. An optional paid update and maintenance plan is available: **[PRICE €]** |
| Installation | Guided `install.php` (the installer renames itself after setup) | Installation by us is optional | You install from the source, or we install (optional) |

---

## Demo vs full version — feature by feature

✓ = included, ✗ = not included. A short note says where the demo only has a simplified or simulated version. This table shows features only; prices are not published on this page.

| Feature | Demo | Full version |
|---|---|---|
| **Booking form** | ✓ Simple request form (route, date and time, passengers, flight number, round trip). Requests are saved. | ✓ 4-step wizard for airport, intercity, tours and cruise transfers, with stops, child seats and vehicle choice |
| Booking for someone else (traveller ≠ payer) | ✗ | ✓ Separate traveller details; the traveller gets the final trip information too |
| Map with exact pin and address autocomplete | ✗ | ✓ OpenStreetMap (Leaflet) pin, local Romanian autocomplete, Google Maps and Waze links |
| Trip planner on a map | ✗ | ✓ OSM places, day maps and a hand-off to the booking form |
| **Booking lifecycle** | ✓ Simple: 6 statuses changed by hand | ✓ 10 phases, each with only its valid actions, and a field-by-field audit |
| Driver and car assignment | ✓ Plain records picked on a booking (demo: no driver login) | ✓ Driver profiles and fleet, with conflict warnings when a driver or car is already booked |
| Driver page (assigned trips, cash, extras) | ✗ | ✓ |
| Roles and permissions | ✗ One admin, plus a demo operator view | ✓ Owner, Administrator, Operator, Driver, Customer and Partner |
| Operator to-do list, month calendar, reports | ✗ | ✓ |
| **Google Calendar for operators** | ✗ | ✓ Server-side sync about every 30 s; event shows phase, payment, driver, car, Maps and Waze links; reminders; private iCal feed |
| **.ics + PDF sheet for the traveller** | ✗ | ✓ Sent by the operator with one click (“Send driver details”) after payment, not automatically. Itinerary, driver, car and flight. Emergency and embassy contacts are in the e-mail and PDF, not inside the .ics |
| **Card payment (Stripe)** | ✗ Simulated “pay” button in the demo client portal only | ✓ A signed Stripe webhook changes the booking status instantly |
| Bank transfer, cash, Revolut link | ✗ | ✓ Bank transfer with PDF proforma and QR; cash to the driver; staff or driver confirms (not automatic) |
| Price-change consent | ✗ | ✓ The client accepts or declines a new price; history kept |
| Invoices and payment documents (PDF) | ✗ | ✓ Proforma, payment confirmation and invoice PDFs (invoice issued manually by the operator) |
| **Reviews: platforms and verified reviews** | ✗ | ✓ Up to 12 review-platform links; verified reviews (completed booking plus e-mailed token or verified account e-mail) with a “Verified trip” badge and moderation |
| **Client portal** | ✓ Simplified demo portal: bookings, status, simulated payment | ✓ Documents, change requests, price-change approval, messages, data export and deletion |
| Messages with images | ✗ | ✓ Per-booking conversations; e-mail replies imported into the thread |
| E-mails | ✓ Simulated: shown in the demo outbox, nothing is sent | ✓ 27 editable templates, sent for real, in 5 languages |
| Push notifications | ✗ | ✓ Staff and clients, installable web app |
| SMS | ✗ | ✗ Not offered (e-mail and push only) |
| Live driver tracking, flight-status feed, e-invoicing integration | ✗ | ✗ Not offered |
| **Languages** | ✗ English only | ✓ Romanian, English, Spanish, Italian and German, with a translation workflow (draft, reviewed, published) |
| Content editing (pages, FAQ, gallery, menus, footer) | ✓ Basic editors in the demo Admin | ✓ Content Studio, blog, tours and guides, inline editing |
| SEO | ✓ Basic: sitemap, canonical, Open Graph | ✓ hreflang, structured data, server-rendered pages, llms.txt, IndexNow |
| Security and GDPR | ✓ Basic: anti-spam, CSRF, auto-reset notice | ✓ Rate limits in the database, CSP and HSTS, audit logs, cookie consent, GDPR export and deletion, retention, owner backup |
| Updates and licence | ✗ The demo is not updated | ✓ Rental or ownership, as described in the plans below |

### Screenshots of the full version (public pages)

These pictures were taken on the public pages of the full version. They show no customer data and no e-mail addresses.

![Full version: the public booking form with transport categories, route, pick-up date and a live booking summary.](fv-live-booking-form.jpg)

![Full version: the map picker. Click the map and the exact pin is stored, then confirmed.](fv-live-map-pin.jpg)

![Full version: the free route planner with places on an OpenStreetMap map.](fv-live-route-planner.jpg)

![Full version: a travel guide with an interactive map of places.](fv-live-guide-map.jpg)

![Full version: the booking form in Spanish. The public site comes in five languages.](fv-live-languages-es.jpg)

![Full version: the booking form on a phone (375 px wide).](fv-live-mobile-booking.jpg)

*Screenshots of the admin and operator screens of the full version will be added later.*

---

## Full version features — highlights

Everything below is in the full version only; none of it runs in this demo. Each point was checked against the source code of the full script.

### Google Calendar for operators

Each operator or administrator connects their own Google Calendar. The sync runs **on the server**: every change to a booking is queued, and a background worker updates Google Calendar **about every 30 seconds** (create, update or delete the event). It is not instant, but it is close.

- **Event title:** the booking phase in front (`[NEW]`, `[CONFIRMED]`, `[AWAITING PAYMENT]`, `[CASH DUE]`, `[PAID]`, `[IN PROGRESS]`, `[COMPLETED]`, `[CANCELLED]`), the passenger name and the reference.
- **Event description:** pick-up, drop-off and route, date and time, passengers and luggage, flight number, **driver** (name, phone, WhatsApp), **car** (model, colour, plate), meeting point, agreed price and **payment status**, plus a link to the booking in Admin.
- **Navigation:** exact **Google Maps and Waze links** for the pick-up point.
- **Reminders:** an e-mail reminder (default 48 h before) and a popup reminder (default 2 h), both configurable.
- **Private iCal feed:** administrators can also subscribe to a private iCal link with all trips. It contains only the reference, locations and time — no names, phones, e-mails or payments.
- Needs configuration: Google OAuth credentials on the server and the operator's Google account connected.

### .ics + PDF sheet for the traveller (booking for someone else)

When a booking is made **for someone else**, the traveller (passenger) has their own e-mail and receives the final trip information as well as the person who booked and paid.

- The operator presses **“Send driver details”** — **one click**, and only once the booking is paid (or cash has been declared) and the vehicle preference has been answered. **It is not sent automatically when a payment arrives.**
- The e-mail carries a **PDF trip sheet** and an **.ics calendar file**. The .ics holds the itinerary (pick-up date and time, from, meeting point, destination, stops), the **driver** (name, phone, WhatsApp), the **car** (model, colour, plate) and the **flight** details, plus one reminder.
- Corrections and cancellations reuse the same calendar event, so the traveller's calendar is updated instead of duplicated.
- **Emergency numbers and embassy/consulate contacts** are in the accompanying e-mail and in the PDF sheet, **not inside the .ics file**.

![Sample trip contact sheet PDF, page 1: meeting point, driver, vehicle and route (example data only).](fv-doc-contact-sheet-1.jpg)

![Sample trip contact sheet PDF, page 2: contacts and travel checklist (example data only).](fv-doc-contact-sheet-2.jpg)

### Instant status change on card payment (Stripe webhook)

When a client pays by **card through Stripe**, Stripe sends a signed webhook to the server. The server checks the signature, amount and currency and then, in one step, marks the payment as paid, moves the booking from *awaiting payment* to *confirmed*, writes the audit log and the payment ledger, e-mails the client and alerts the operators (in-app, push and e-mail). The operator's Google Calendar follows on its next cycle (about 30 seconds).

**Bank transfer and cash** are not automatic: staff confirm a bank transfer after checking the statement, and the driver (or staff) confirms cash collected.

### Reviews: review platforms and verified reviews

- **Review platforms:** besides the reviews on the site itself, you can add **up to 12 external review links** in Admin (Google, Tripadvisor, Trustpilot, Facebook, Yelp, Viator, GetYourGuide, Trip.com, Booking.com or your own https link), with icons. These are links only; reviews are not imported from those platforms.
- **Verified reviews:** a review counts as verified only when it is linked to an existing, **completed** booking **and** the author has the secret token e-mailed to the booking's e-mail address, or is signed in with a verified account e-mail equal to the booking's. Verified reviews show a **“Verified trip” badge**.
- **Moderation:** every review waits as *pending* until an administrator approves it; operators are alerted about new reviews.

### Booking, lifecycle and operations

- **4-step booking form** for airport transfers, intercity rides, tours and cruise transfers; round trips, stops, flight and terminal, child seats, and **booking for someone else**.

![Full version: the customer booking form with transport categories, route, pick-up date and a live booking summary.](fv-booking-form.jpg)

- **10-phase booking lifecycle** (new, confirmed, awaiting customer approval, awaiting payment, payment declared, cash to collect, paid, in progress, completed, cancelled). Each phase offers only the actions that make sense, and every change is kept in a **field-by-field audit**.
- **Operator workspace:** a “Today” to-do list, the bookings list, a month calendar and reports.

![Full version: the operator workspace with the “Operator to-do” list (empty in this example).](fv-operator-todo.jpg)

![Full version: the administrator booking list with totals, filters and the daily operations summary (empty in this example).](fv-admin-booking-list.jpg)

- **Driver and car conflict warnings:** the to-do list and the booking flag a driver or vehicle that is already booked in the same time window.
- **Roles:** Owner, Administrator, Operator, Driver, Customer and Partner, with permissions per role.

![Full version: permissions grouped by role (Administrator, Customer, Driver, Operator, Partner), editable by the Owner.](fv-roles-permissions.jpg)

### Payments and price changes

- **Payment methods:** online card (Stripe), bank transfer with a PDF proforma and QR code, cash to the driver, and a Revolut payment link. Private payment links expire after a configurable time.
- **Price-change consent:** when the operator proposes a new price, the client receives a price-change page and must **accept or decline** it; the price history is kept.
- Invoices: the client can ask for an invoice and the operator issues and sends the invoice PDF (manual).

![Sample proforma PDF, with example data only.](fv-doc-proforma.jpg)

![Sample payment confirmation PDF, with example data only.](fv-doc-payment-confirmation.jpg)

### Maps and addresses

- **OpenStreetMap map (Leaflet)** with an **exact pin**: click the map to place the pin; the pin is stored as exact coordinates and turned into navigation links.
- **Address autocomplete** from local Romanian address and place data, with Photon (OpenStreetMap) for other countries.
- Google Maps and Waze navigation links from any address or pin; a trip planner with OSM places and day maps.

### Client portal, messages and notifications

- **Client portal (“My bookings”):** status and history, PDF documents (itinerary, driver-and-car sheet, invoice), calendar .ics, change requests, price-change approval, and personal-data export or deletion.

![Full version: the client dashboard with My bookings, Messages, Wishlist, Billing and Settings (empty in this example).](fv-client-portal.jpg)

![Sample provisional itinerary PDF, with example data only.](fv-doc-itinerary.jpg)

- **Messages with images:** per-booking conversations between client and staff, with image attachments; e-mail replies are imported into the same thread.

![Full version: the administrator messages screen, with conversations listed by customer and topic (empty in this example).](fv-admin-messages.jpg)

- **Push notifications** (installable web app) for staff and clients: new bookings, messages and payments.

### Languages and translation workflow

- **5 public languages:** Romanian, English, Spanish, Italian and German, with localised URLs and hreflang.
- **Translation workflow:** Admin → Translations, with draft → reviewed → published states; live texts change only when a translation is published. AI-assisted draft translation (Gemini) is optional.

### SEO, security and GDPR

- **SEO:** server-rendered pages, dynamic sitemap with hreflang, structured data (schema.org), robots.txt, llms.txt and IndexNow.

The full version also publishes private tours and city guides with maps.

![Full version: a public city guide page with interactive maps and places to visit.](fv-guides.jpg)

![Full version: public private-tour pages with photos and a “Read more” link.](fv-tours.jpg)
- **Security:** local anti-spam (no third-party captcha), rate limits stored in the database, Content Security Policy and HSTS, logs and audit.
- **GDPR:** cookie consent, GDPR requests with export and deletion, configurable data retention, and owner backup.

### What the full version does not include

To avoid misunderstandings: the full version has **no SMS notifications**, **no live driver tracking for the client**, **no live flight-status feed** (the flight number and scheduled arrival are stored as entered), **no e-invoicing integration** and **no Netopia or PayPal**. The traveller's .ics and PDF sheet are sent by the operator with one click, not automatically on payment.

---

---

## Plans and benefits

Prices below are placeholders only. They are not offers. Ask for a written quote.

### Licensed demo

**[PRICE €]**

- A simple **PHP and MySQL** presentation and booking-request site. **There are no automated workflows in this demo.** Automation is the core of the full transport ERP, not of this preview.
- Much easier to install and run than WordPress. You go live with `install.php`, which renames itself after setup.
- A working English website with home, transfer pages, About, FAQ and gallery. This demo uses a generic example city and airport; the same kind of site can present a transport service in any city or at any airport.
- A real booking form: enquiries are saved, with invisible anti-spam and an email to the operator (Gmail SMTP or your own SMTP).
- Simple contact form, newsletter and a WhatsApp button.
- A single-admin panel for received booking requests (list and private note), company details, menus, footer, logo, theme, an English page editor, per-page titles and meta descriptions, SMTP settings, and a plain-text newsletter.
- A dynamic sitemap (without automatic submission) and the footer credit “transportbucharest.ro – Licensed demo”.
- A straightforward way to see the idea in action before you rent or buy the full script.
- **This licensed demo receives no updates, ever.**

### Rental — monthly

**[PRICE € / month]**

- The complete transport ERP: a React application on Node.js, with defined roles and automations, operations flow, car and driver allocation, driver and operator panels, payments, invoicing, messaging and the AI assistant.
- A presentation and booking website you can run for any transport company, in any city or at any airport — not only Otopeni or Bucharest.
- Five languages with a translation workflow, Content Studio, blog, guides, tours and points of interest.
- Google Routes estimates, automatic fares, FX and fuel references, GDPR tools, RBAC, PWA and push notifications.
- New features and updates can be applied **on request**, on a plan **with** or **without** updates and maintenance.
- Installation by us is optional.
- You go live under your brand, without having to own or maintain the full source yourself.
- Support according to the monthly plan.

### Rental — annual

**[PRICE € / year]**

- Everything in the monthly rental, billed once per year.
- The same full airport transfer booking script and transport ERP, including roles and automations, booking operations, payments, multilingual SEO, maps and automatic pricing — ready for any location you serve.
- New features and updates can be applied **on request**, on a plan **with** or **without** updates and maintenance.
- Installation by us is optional.
- A clearer annual cost than month-to-month billing, with the same operational platform.
- Support according to the annual plan.
- A practical path if you want the full system now and may consider ownership later.

### Ownership — full rights

**[PRICE €]** (one-time)

- Full control: you host the platform, you decide how it runs, and you are not tied to a recurring licence fee.
- You receive the **complete source code** of the full booking script — a React application on Node.js.
- The same complete feature set as rental — roles and automations, booking operations, payments, invoicing, communication, AI assistant, five languages, Content Studio, SEO, maps, automatic pricing, GDPR, security and automations — under your authority, for any transport company and any city or airport you serve.
- Your branding: name, logo, theme and site identity, with no demo footer credit.
- Updates are your choice, not a condition of use. An optional paid update and maintenance plan is available: **[PRICE €]**.
- Installation by us is optional; after handover you can install and extend the software yourself.
- Full rights to use and rebrand the software as set out in the purchase agreement.

> **Legal note.** An ownership purchase includes the full source code and the right to use and modify it for your own business. The exact terms — including any resale or redistribution rights, support and handover — are set in the written sale or licence agreement between the parties.

---

## Ready when you are

If you want a simple site that presents your transport service and collects booking requests, this demo is a fair look at that idea. If you want to run the operation — roles, dispatch, payments, publishing and the rest — the full script is the complete transport ERP, and ownership gives you the source and the control. transportbucharest.ro is the live example; the script itself is built for any location you need.

**Contact us** or **request a quote:** [https://transportbucharest.ro](https://transportbucharest.ro)

transportbucharest.ro – Licensed demo
