# 11. Funcțiile versiunii full

Acest capitol descrie ce conține **versiunea full** a scriptului de rezervări transport. Niciuna dintre aceste funcții nu rulează în acest demo gratuit. Aceleași informații apar pe pagina publică **/full-version** a demo-ului. Fiecare punct a fost verificat în codul sursă al versiunii full.

## Puncte principale

### Google Calendar pentru operatori
- Fiecare operator sau administrator își conectează propriul Google Calendar.
- Sincronizarea rulează pe server: fiecare modificare a unei rezervări intră într-o coadă, iar un proces de fundal actualizează Google Calendar **la aproximativ 30 de secunde** (creează, actualizează sau șterge evenimentul).
- Fiecare eveniment arată **faza** rezervării în titlu (`[NEW]`, `[CONFIRMED]`, `[AWAITING PAYMENT]`, `[CASH DUE]`, `[PAID]`, `[IN PROGRESS]`, `[COMPLETED]`, `[CANCELLED]`), iar în descriere **starea plății**, **șoferul**, **mașina** și **linkuri exacte Google Maps și Waze** pentru punctul de preluare.
- Memento-uri: un memento pe e-mail (implicit cu 48 h înainte) și un memento popup (implicit 2 h), configurabile.
- Un link privat de abonare iCal pentru administratori listează toate cursele doar cu referința, locațiile și ora (fără date personale sau de plată).
- Necesită configurare: credențiale Google OAuth pe server și contul Google al operatorului conectat.

### Fișier .ics + fișă PDF pentru călător (rezervare pentru altă persoană)
- Când cineva rezervă **pentru altă persoană**, călătorul are propriul e-mail și primește și el informațiile finale ale cursei.
- Operatorul le trimite cu **un singur clic** („Send driver details”), doar după ce rezervarea este plătită (sau numerarul a fost declarat) și preferința de vehicul a primit răspuns. **Nu se trimit automat la plată.**
- E-mailul conține o **fișă PDF a cursei** și un **fișier calendar .ics** cu itinerariul, șoferul, mașina și detaliile zborului. Corecțiile și anulările ulterioare actualizează același eveniment din calendar.
- **Numerele de urgență și contactele ambasadelor/consulatelor** sunt în e-mailul însoțitor și în fișa PDF, **nu în fișierul .ics**.

### Plata cu cardul și starea rezervării (webhook Stripe)
- O **plată cu cardul prin Stripe** este confirmată printr-un webhook Stripe semnat. Serverul verifică semnătura, suma și moneda și marchează imediat rezervarea ca plătită și **confirmată**, scrie jurnalul de audit și registrul de plăți, trimite e-mail clientului și alertează operatorii (în aplicație, push, e-mail).
- **Transferul bancar și numerarul** sunt confirmate de personal sau de șofer; nu sunt automate.

### Recenzii
- **Platforme de recenzii:** în Admin se pot adăuga până la **12 linkuri către platforme externe de recenzii** (de exemplu Google, Tripadvisor, Trustpilot, Facebook, Yelp, Viator, GetYourGuide, Trip.com, Booking.com sau un link propriu), cu pictograme. Sunt doar linkuri; recenziile nu sunt importate.
- **Recenzii verificate:** o recenzie este verificată doar dacă este legată de o rezervare existentă și **finalizată**, iar autorul are tokenul secret trimis pe e-mailul rezervării sau este autentificat cu un e-mail de cont verificat, identic cu cel al rezervării. Recenziile verificate afișează insigna **„Verified trip”**.
- **Moderare:** recenziile noi sunt în așteptare până când un administrator le aprobă.

## Alte funcții ale versiunii full

| Zonă | Ce face versiunea full |
|---|---|
| Formular de rezervare | Formular în 4 pași pentru transferuri aeroport, intercity, tururi și croaziere; dus-întors, opriri, zbor și terminal, scaune pentru copii, rezervare pentru altă persoană. |
| Ciclul rezervării | 10 faze (nouă, confirmată, în așteptarea aprobării clientului, în așteptarea plății, plată declarată, numerar de încasat, plătită, în desfășurare, finalizată, anulată), fiecare doar cu acțiunile valide, și audit câmp cu câmp. |
| Conflicte șofer/mașină | Avertismente când un șofer sau un vehicul este deja rezervat în același interval. |
| Plăți | Card (Stripe), transfer bancar cu proformă PDF și cod QR, numerar la șofer, link de plată Revolut; linkuri private de plată cu expirare. |
| Acord pentru modificarea prețului | Operatorul propune un preț nou; clientul îl acceptă sau îl refuză pe o pagină de modificare a prețului; istoricul se păstrează. |
| Hărți | Hartă OpenStreetMap (Leaflet) cu pin exact; autocomplete de adrese din date locale românești și Photon (OSM); linkuri Google Maps și Waze. |
| Portal client | „My bookings”: stare, documente PDF, .ics, cereri de modificare, aprobarea modificării prețului, export și ștergerea datelor. |
| Mesaje | Conversații pe rezervare cu atașamente imagine; răspunsurile pe e-mail sunt importate în același fir. |
| Notificări push | Web push pentru personal și clienți (rezervări noi, mesaje, plăți). |
| Limbi | 5 limbi publice (RO, EN, ES, IT, DE); flux de traducere ciornă → revizuit → publicat; traducere ciornă asistată de AI, opțională. |
| SEO | Pagini randate pe server, sitemap cu hreflang, date structurate, robots.txt, llms.txt, IndexNow. |
| Securitate și GDPR | Anti-spam local, limite de rată în baza de date, CSP și HSTS, jurnale și audit, consimțământ cookie, cereri GDPR, retenția datelor, backup pentru proprietar. |
| Roluri | Proprietar, Administrator, Operator, Șofer, Client și Partener, cu permisiuni pe rol. |

## Ce nu include versiunea full

- Fără notificări SMS.
- Fără urmărire live a șoferului pentru client.
- Fără flux live de stare a zborului (numărul zborului și ora programată de sosire sunt salvate așa cum au fost introduse).
- Fără integrare de facturare electronică (e-Factura).
- Fără Netopia sau PayPal.
- Fișierul .ics și fișa PDF pentru călător nu se trimit automat la plată; operatorul le trimite cu un singur clic.
