# 1. Ce este

Transport Booking Demo este un site mic și rapid pentru o firmă de transferuri sau de taxi — în **orice oraș, lângă orice aeroport**. Este scris în **PHP** și folosește o bază de date **MySQL**, pe care aproape orice hosting o suportă.

## Ce pot face vizitatorii

- Să citească **pagina principală** (home), **paginile de transfer aeroport** (câte una pentru fiecare rută), **About** (Despre noi), **FAQ** (întrebări frecvente) și **Gallery** (galerie).
- Să trimită o **cerere de rezervare** (rută, dată, oră, număr de zbor, pasageri, bagaje, observații). **Nu există prețuri și nu se plătește online**: confirmi tu prețul, prin e-mail sau telefon.
- Să îți trimită un mesaj prin **formularul de contact**.
- Să **se aboneze la newsletter** și, mai târziu, să se dezaboneze prin linkul din fiecare mesaj.
- Să apese butonul verde **WhatsApp**, ca să îți scrie (dacă ai setat un număr).

## Ce poți face tu în Admin

- Să vezi toate **cererile de rezervare** într-o listă simplă (cele mai noi primele) și să deschizi orice cerere ca să citești detaliile și să adaugi o **notă privată**. **Nu există calendar** și **nu există statusuri** de rezervare.
- Să citești **mesajele de contact**.
- Să modifici **textul fiecărei pagini**, **titlul SEO** și **meta description** (descrierea care apare în Google) și să creezi pagini noi.
- Să editezi **FAQ**, să încarci fotografii în **Gallery**, să schimbi **meniurile**, **footer-ul** (subsolul), **logo-ul** și **culorile**.
- Să configurezi **trimiterea de e-mailuri** (Gmail sau e-mailul tău) și să trimiți un **e-mail de test**.
- Să scrii un **newsletter în text simplu**, să îl trimiți tuturor abonaților (în serii mici, ca pagina să nu expire), să trimiți un test către tine și să descarci lista de abonați într-un fișier CSV (se deschide în Excel).

## Bun de știut

- Site-ul este **doar în engleză**.
- Când cineva rezervă, **tu primești un e-mail**, iar clientul primește automat un mesaj de tipul „am primit cererea ta” (poți opri acest mesaj). Mesajele sunt **text simplu (plain text)**: fără HTML, fără imagini, fără logo-uri. Formularea este fixă în program — **nu există un editor de șabloane de e-mail**. (Versiunea completă are șabloane editabile, cu variabile dinamice, inclusiv reminder-e de recenzie pentru Google, Tripadvisor și Booking.com.)
- Motoarele de căutare primesc automat un **sitemap** la `domeniul-tău/sitemap.xml` și un fișier `robots.txt`. Nimic nu se trimite singur către Google: poți adăuga sitemap-ul tu, în Google Search Console sau Bing Webmaster Tools, dacă vrei.
- Site-ul nu folosește Google Fonts, Google Maps, Google Analytics sau alte servicii externe, deci este rapid și nu are nevoie de un banner de cookie-uri pentru acestea.
- **Nu există o pagină specială de tip „pagina nu a fost găsită”**. Dacă cineva deschide o adresă care nu există, vede un scurt mesaj „Not found”. Un web designer poate adăuga ulterior o pagină personalizată, dacă vrei.
- **Această demonstrație nu primește actualizări.** Versiunea completă (cu roluri, șoferi, plăți, facturi, cinci limbi și multe altele) poate fi închiriată sau cumpărată — vezi în Admin, jos, linkul **About the full version** (Despre versiunea completă), sau intra pe https://transportbucharest.ro.
