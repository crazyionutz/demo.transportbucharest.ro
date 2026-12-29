# 11. Full version features

This chapter describes what the **full version** of the transport booking script contains. None of these features run in this free demo. The same information is shown on the public page **/full-version** of the demo. Every point was checked against the source code of the full script.

## Highlights

### Google Calendar for operators
- Each operator or administrator connects their own Google Calendar.
- The sync runs on the server: every change to a booking is queued, and a background worker updates Google Calendar **about every 30 seconds** (create, update or delete).
- Each event shows the booking **phase** in its title (`[NEW]`, `[CONFIRMED]`, `[AWAITING PAYMENT]`, `[CASH DUE]`, `[PAID]`, `[IN PROGRESS]`, `[COMPLETED]`, `[CANCELLED]`), and in its description the **payment status**, the **driver**, the **car**, and exact **Google Maps and Waze links** for the pick-up point.
- Reminders: an e-mail reminder (default 48 h before) and a popup reminder (default 2 h), configurable.
- A private iCal subscription link for administrators lists all trips with only the reference, locations and time (no personal or payment data).
- Needs configuration: Google OAuth credentials on the server and the operator's Google account connected.

### .ics + PDF sheet for the traveller (booking for someone else)
- When someone books **for another person**, the traveller has their own e-mail and receives the final trip information too.
- The operator sends it with **one click** (“Send driver details”), only after the booking is paid (or cash has been declared) and the vehicle preference has been answered. **It is not automatic on payment.**
- The e-mail carries a **PDF trip sheet** and an **.ics calendar file** with the itinerary, driver, car and flight details. Later corrections and cancellations update the same calendar event.
- **Emergency numbers and embassy/consulate contacts** are in the accompanying e-mail and in the PDF sheet, **not inside the .ics file**.

### Card payment and booking status (Stripe webhook)
- A **card payment through Stripe** is confirmed by a signed Stripe webhook. The server checks signature, amount and currency and immediately marks the booking as paid and **confirmed**, writes the audit log and payment ledger, e-mails the client and alerts operators (in-app, push, e-mail).
- **Bank transfer and cash** are confirmed by staff or by the driver; they are not automatic.

### Reviews
- **Review platforms:** up to **12 external review links** can be added in Admin (for example Google, Tripadvisor, Trustpilot, Facebook, Yelp, Viator, GetYourGuide, Trip.com, Booking.com or your own link), with icons. They are links only; reviews are not imported.
- **Verified reviews:** a review is verified only if it is linked to an existing, **completed** booking and the author has the secret token e-mailed to the booking's e-mail address, or is signed in with a verified account e-mail equal to the booking's. Verified reviews show a **“Verified trip” badge**.
- **Moderation:** new reviews are pending until an administrator approves them.

## Other features of the full version

| Area | What the full version does |
|---|---|
| Booking form | 4-step form for airport, intercity, tour and cruise transfers; round trips, stops, flight and terminal, child seats, booking for someone else. |
| Booking lifecycle | 10 phases (new, confirmed, awaiting customer approval, awaiting payment, payment declared, cash to collect, paid, in progress, completed, cancelled), each with only its valid actions, and a field-by-field audit. |
| Driver and car conflicts | Warnings when a driver or vehicle is already booked in the same time window. |
| Payments | Card (Stripe), bank transfer with PDF proforma and QR code, cash to the driver, Revolut payment link; private payment links with expiry. |
| Price-change consent | The operator proposes a new price; the client accepts or declines it on a price-change page; history kept. |
| Maps | OpenStreetMap map (Leaflet) with an exact pin; address autocomplete from local Romanian data and Photon (OSM); Google Maps and Waze links. |
| Client portal | “My bookings”: status, PDF documents, .ics, change requests, price-change approval, data export and deletion. |
| Messages | Per-booking conversations with image attachments; e-mail replies imported into the thread. |
| Push notifications | Web push for staff and clients (new bookings, messages, payments). |
| Languages | 5 public languages (RO, EN, ES, IT, DE); translation workflow draft → reviewed → published; optional AI-assisted draft translation. |
| SEO | Server-rendered pages, sitemap with hreflang, structured data, robots.txt, llms.txt, IndexNow. |
| Security and GDPR | Local anti-spam, database rate limits, CSP and HSTS, logs and audit, cookie consent, GDPR requests, data retention, owner backup. |
| Roles | Owner, Administrator, Operator, Driver, Customer and Partner, with permissions per role. |

## Not included in the full version

- No SMS notifications.
- No live driver tracking for the client.
- No live flight-status feed (flight number and scheduled arrival are stored as entered).
- No e-invoicing integration.
- No Netopia or PayPal.
- The traveller's .ics and PDF sheet are not sent automatically on payment; the operator sends them with one click.
