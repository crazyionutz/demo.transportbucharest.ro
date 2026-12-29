# 5. Admin-ul, ecran cu ecran

Admin-ul este la **https://domeniul-tău/admin/**. Pe calculator, meniul este în stânga; pe telefon, sus. Un număr roșu lângă un element din meniu înseamnă că te așteaptă ceva nou.

Sus dreapta: **View website ↗** (Vezi site-ul) deschide site-ul public într-un tab nou; **Sign out** (Ieșire) te deconectează. Din motive de siguranță, ești scos automat din cont după 2 ore fără activitate.

## Bookings (Rezervări)

### Booking requests (Cereri de rezervare)
O listă simplă a tuturor cererilor trimise prin formularul de rezervare, **cele mai noi primele**. Poți afișa și **Upcoming trips** (curse viitoare) sau **Past trips** (curse trecute), după data de preluare, și poți folosi căsuța **search** (nume, e-mail, telefon, referință, adresă). Din v1.4 fiecare cerere are un **status** (New – nouă, Confirmed – confirmată, Driver assigned – șofer alocat, In progress – în desfășurare, Completed – finalizată, Cancelled – anulată) și poți filtra după status.

Apasă pe o **referință** (de forma `BK-261125-A1B2`) ca să deschizi cererea.

### O rezervare
Vezi cursa (de la, până la, data, ora, returul, zborul, pasagerii, bagajele, observațiile) și clientul (nume, e-mail, telefon). Apasă pe e-mail sau pe telefon ca să îl contactezi direct.
- **Private note** (notă privată): o vezi doar tu (de exemplu numele șoferului sau prețul convenit).
- **Operator e-mail:** arată dacă e-mailul de rezervare a ajuns în căsuța ta. Dacă scrie FAILED, verifică *E-mail (SMTP)*.
- **Status & assignment** (Status și alocare): alegi statusul, prețul, un șofer și o mașină, apoi **Save status**. „Driver assigned” cere un șofer și o mașină. La rezervările clientului demo, fiecare schimbare de status scrie un e-mail simulat în **Demo outbox**; nu se trimite nimic în realitate.
- **Delete booking** (Șterge rezervarea): o șterge definitiv (te întreabă întâi).

Această demonstrație **nu are calendar de rezervări**, nici conturi de șofer, nici automatizări. Urmărirea se face prin e-mail sau telefon.

![Admin: lista cererilor de rezervare. Demo-ul afișează doar rânduri anonime de umplutură.](../img/demo-admin-bookings.jpg)

### Vehicles & drivers (Mașini și șoferi)
O listă simplă de mașini (nume, număr, locuri) și șoferi (nume, telefon, limbi). Le adaugi, ascunzi/afișezi sau ștergi. Sunt simple înregistrări pe care le alegi la o rezervare; șoferii **nu** au cont propriu în demo. Folosește doar nume fictive.

### Demo outbox & reset (Mesaje simulate și resetare)
Fiecare e-mail pe care demo-ul l-ar trimite apare aici în loc să fie trimis (ora, destinatarul, subiectul, textul). Niciun e-mail sau plată reală nu iese din demo. Mesajele către vizitatorii site-ului apar fără adresă și fără conținut. **Reset demo data now** readuce datele demo la starea inițială (te întreabă întâi).

### Contact messages (Mesaje de contact)
Mesajele din formularul de contact. Cele noi au o margine colorată. **Mark as read** (Marchează ca citit) sau **Delete** (Șterge). Fiecare mesaj îți este trimis și pe e-mail.

## Website (Site-ul)

### Pages & SEO (Pagini și SEO)
Lista tuturor paginilor, cu lungimea **SEO title** (titlul pentru Google) și a **meta description** (descrierea din rezultatele Google). Numerele portocalii înseamnă „în afara lungimii recomandate” (titlu până la 60 de caractere, descriere 120–160).

- **Main pages** (paginile principale: Home, Airport transfers, FAQ, Gallery, Contact, Book) există întotdeauna. Le poți edita textele și SEO-ul; le poți ascunde pe toate, în afară de Home.
- Paginile de tip **Transfer** sunt rutele tale și apar la *Airport transfers* și pe prima pagină. Apasă **+ New airport transfer page** ca să adaugi o rută.
- **Page** = orice altă pagină (About, Privacy policy sau una nouă, cu **+ New page**). După ce o creezi, adaug-o într-un meniu (vezi *Menus & footer*).

În interiorul unei pagini:
- **Page title** — titlul mare din capul paginii (H1).
- **Web address (slug)** — capătul adresei, de exemplu `old-town` → `/airport-transfers/old-town`.
- **Short introduction** — rândul de sub titlu.
- **Page content** — textul. Folosește butoanele **Heading**, **Subheading**, **Paragraph**, **B** (aldin), **I** (cursiv), **• List**, **1. List** și **Link**: selectează mai întâi textul, apoi apasă un buton. **Preview** (Previzualizare) arată cum va arăta. Elementele periculoase (scripturi, stiluri) sunt scoase automat la salvare.
- **SEO title** și **Meta description** — ce arată Google. Un numărător te ajută să păstrezi lungimea potrivită.
- **Order** (ordine) — numerele mai mici apar primele. **Visible on the website** (Vizibil pe site) — debifează ca să ascunzi o pagină.

### FAQ
Fiecare întrebare are o casetă. Schimbă textul și apasă **Save**; folosește caseta goală de jos ca să **Add** (Adaugi) o întrebare; **Delete** șterge una. FAQ-ul este trimis și către Google ca date structurate.

### Gallery (Galerie)
**Add a photo:** alege o imagine JPG, PNG sau WEBP (până la 5 MB), scrie un text explicativ (**caption**) și apasă **Upload**. Fotografiile mari sunt micșorate automat, dacă hostingul permite. Schimbă textele sau ordinea și apasă **Save**, sau **Delete** o fotografie.

### Menus & footer (Meniuri și subsol)
Admin → **Menus & footer** editează meniul de sus și subsolul, câte un rând pentru fiecare link:

- **Label** — textul văzut de vizitatori.
- **Internal page** — alegi o pagină care există deja pe site, sau lași „custom URL”.
- **URL** — se folosește dacă nu ai ales o pagină internă. Paginile tale încep cu `/`. Linkurile externe încep cu `https://`.
- **Order** — numerele mai mici apar primele.
- **Show** — debifează ca să ascunzi un link fără să-l ștergi.
- **Delete** — bifează ca să ștergi rândul la salvare.

Sub fiecare listă sunt trei rânduri goale, ca să poți adăuga linkuri.

Poți edita și textul din subsol (propoziția scurtă de sub numele firmei) și titlurile celor trei coloane din subsol: Contact, Links și Newsletter. Datele de contact și formularul de newsletter nu se rescriu aici.

Mențiunea că acesta este versiunea DEMO gratuită și linkul **See what the full version contains** sunt fixe în subsol. Nu pot fi editate sau ascunse. Rămâne și creditul „transportbucharest.ro – Licensed demo”.

Subsolul arată întotdeauna și trei rânduri de copyright, fixe, care nu se pot edita din Admin:

- © anul curent + numele firmei / site-ului din **Company & contact**
- Script © 2026 Ionuț Ioniță
- All rights reserved. All content and information on this site are protected by copyright.

Demo-ul este doar în engleză, deci aceste rânduri sunt în engleză. Echivalentul românesc al ultimului rând este: „Toate drepturile rezervate. Toate informațiile de pe acest site sunt protejate prin drepturi de autor.”

Pagina de comparație este publică, fără autentificare: `/full-version` (sau `index.php?p=full-version` dacă adresele curate sunt oprite). Vechea adresă din Admin, `admin/?a=full-version`, redirecționează acolo.

![Admin: ecranul Menus & footer, cu rânduri pentru etichetă, pagină internă sau URL, ordine, Show și Delete.](../img/demo-admin-menus.jpg)

![Subsolul public: date de contact, linkuri, newsletter, drepturi de autor, nota fixă de demo și nota GDPR.](../img/demo-footer.jpg)

## Settings (Setări)

### Company & contact (Firmă și contact)
Numele firmei, sloganul, telefonul, e-mailul public, **e-mailul care primește rezervările și mesajele**, numărul de WhatsApp, adresa, orașul, țara și programul. Acestea apar în subsol, pe pagina Contact și în informațiile trimise către Google.
- **Send the customer an automatic “we received your request” e-mail** — pornit implicit (trimite clientului un e-mail de confirmare a primirii cererii).
- **Clean web addresses** — lasă bifat. Debifează doar dacă linkurile de pe site arată „Not found” (vezi capitolul 9).

### Logo & colours (Logo și culori)
Încarcă un logo (PNG cu fundal transparent arată cel mai bine). Alege cele patru culori apăsând pe pătrățelele de culoare. **Reset colours** readuce culorile inițiale. **Remove logo** afișează din nou numele firmei în locul logo-ului.

### E-mail (SMTP)
Felul în care site-ul trimite e-mailuri. Mesajele sunt întotdeauna **text simplu** (fără HTML, fără imagini); nu există un editor de șabloane. Alege **SMTP** și completează serverul, portul, securitatea, utilizatorul, parola și adresa expeditorului (vezi capitolul 2.4). Parola este stocată criptat și **nu mai este afișată niciodată** — lasă câmpul gol ca să o păstrezi. **Save and send test** trimite un e-mail de probă și arată un mesaj clar dacă ceva nu merge.

### Newsletter
De pe acest ecran poți trimite un newsletter real, **doar în text simplu** (fără HTML, fără imagini, fără șabloane).
- Scrie un **subject** (subiect) și un **message** (mesaj), apoi **Send a test to my admin e-mail** (Trimite un test pe e-mailul meu de administrator), ca să vezi cum arată.
- **Send to all active subscribers** (Trimite tuturor abonaților activi) pornește o campanie. Site-ul trimite câteva mesaje o dată și arată progresul, ca pagina să nu expire; dacă se oprește, apasă **Continue sending** (Continuă trimiterea).
- Fiecare mesaj de campanie include un **link de dezabonare**. Pagina publică cere confirmarea, apoi marchează adresa ca dezabonată, iar campaniile următoare o sar. Cine se abonează din nou devine din nou activ.
- Abonarea este dintr-un singur pas (e-mail + acord). Nu se trimite un e-mail de confirmare a abonării.
- **Download CSV (Excel)** salvează lista (e-mail, status, date). Adresele care arată a formule sunt protejate, ca Excel să rămână în siguranță. **Remove** șterge o adresă din baza de date.

### My account (Contul meu)
Schimbă e-mailul sau parola cu care te autentifici. Ca să salvezi, trebuie să scrii parola curentă.

### About the full version (Despre versiunea completă)
Linkul din subsolul fiecărei pagini de Admin explică ce adaugă versiunea completă și opțiunile de închiriere sau de cumpărare.


## Admin-ul pe telefon (v1.4.1)

Pe telefon (aproximativ 360–414 px lățime), Admin-ul și portalul clientului trec pe un aspect mobil: meniul din stânga devine butonul **☰ Menu**, fiecare tabel și editor (lista de rezervări, Menus & footer, mașini și șoferi, mesaje simulate, pagini, FAQ etc.) devine câte un card pe rând, cu numele câmpului deasupra valorii, câmpurile și listele sunt pe toată lățimea, căsuțele de bifat sunt mari, iar butoanele au cel puțin 44 px înălțime. Nu mai există derulare pe orizontală.

![Admin pe telefon: editorul Menus & footer sub formă de carduri.](../img/demo-mobile-admin-menus.jpg)

## Conturile demo publice și datele demo (v1.4)

Demo-ul public are două conturi comune: un cont **admin (operator)** și un cont **client**.

Din v1.4.2 nicio adresă de e-mail și nicio parolă nu mai sunt scrise pe nicio pagină. Vizitatorii se autentifică dintr-un clic, cu butoanele **Intră ca admin demo / Sign in as demo admin** și **Intră ca client demo / Sign in as demo client**, de pe pagina **/demo** și de pe paginile de autentificare din Admin și din portalul clientului. Fiecare buton trimite contul demo și autentifică vizitatorul; nu trebuie scris nimic. Formularul de autentificare din Admin este gol, așa că proprietarul își poate scrie propriul e-mail și propria parolă.

- **Adminul demo** are meniul normal de Admin, dar nu poate deschide **My account**, **E-mail (SMTP)** sau **Demo baseline** și nu vede adresa care primește rezervările. Deci nu poate schimba parole, adrese de e-mail sau setări ale demo-ului.
- **Clientul demo** vede **My bookings** (rezervările mele) cu status, preț, plată, șofer și mașină; trimite o cerere nouă pe rute demo fixe (nu se scrie nicio adresă); anulează o rezervare New sau Confirmed; plătește o rezervare confirmată (**simulat**, niciun card nu este debitat); citește **E-mail notifications** (e-mailuri simulate). Nu există înregistrare și nici schimbare de parolă.
- **Date inițiale:** 3 mașini, 3 șoferi (simple înregistrări) și 6 rezervări ale clientului demo, câte una în fiecare status, cu date în jurul zilei de azi.
- **Resetări:** datele demo revin la starea inițială o dată pe zi (la prima vizită dintr-o zi nouă, fără cron), când resetarea automată de 30 de minute restaurează baseline-ul salvat și când un admin apasă **Reset demo data now**. Datele demo se resetează zilnic.
- **Proprietarul:** primul admin creat la instalare rămâne proprietarul; adminul demo este adăugat după el și nu devine niciodată proprietar.

![Pagina cu conturile demo publice.](../img/demo-accounts.jpg)

![Portalul clientului: rezervările mele cu statusuri, o cerere nouă și e-mailuri simulate.](../img/demo-client-portal.jpg)

![Admin: o rezervare cu Status & assignment.](../img/demo-admin-booking-status.jpg)

## Baseline-ul demo și parola lui (opțional, doar proprietarul)

Această parte este doar pentru cine rulează un demo public care se resetează singur. Instalările obișnuite o pot ignora.

- **Admin → Demo baseline** salvează conținutul curent ca stare la care revine demo-ul la 30 de minute după prima modificare.
- Salvarea cere o **parolă de baseline** separată, chiar și pentru un admin autentificat. O parolă greșită sau lipsă nu schimbă nimic și afișează o eroare. Încercările greșite sunt limitate (5 pe sesiune de browser și 12 pentru tot site-ul în 15 minute); apoi ecranul rămâne blocat până la 15 minute. Nu se stochează adrese IP.
- **Prima setare:** autentifică-te ca proprietar (primul admin creat la instalare), deschide **Admin → Demo baseline** și completează „Step 1 — set the baseline password”: o parolă nouă de cel puțin 12 caractere (diferită de parola de autentificare), din nou aceeași, și parola ta de autentificare. Este permis doar proprietarului și doar cât timp nu există încă o parolă de baseline. Fă-o imediat, înainte ca alte persoane să poată folosi Admin-ul.
- **Schimbare ulterioară:** același ecran, „Change the baseline password”, cere parola curentă de baseline.
- Se păstrează doar un hash al parolei, într-un folder blocat pe web, în afara bazei de date, deci o resetare nu îl șterge. Nu face parte din copiile bazei de date, exporturi, zip sau aceste ghiduri.
- După ce demo-ul este protejat, schimbarea e-mailului sau parolei proprietarului (My account) și ecranul E-mail (SMTP) cer tot parola de baseline. Ceilalți admini nu pot vedea sau deschide ecranele SMTP și baseline, nici adresa care primește rezervările. După ce îți schimbi parola sau e-mailul de autentificare, salvează din nou baseline-ul, altfel o resetare le readuce pe cele vechi.
- Apasă **Save current state as demo baseline** abia când demo-ul arată exact cum vrei să-l găsească vizitatorii.

## Confidențialitate în demo (GDPR)

În subsol și lângă formularele de rezervare, contact și newsletter apare mereu nota scurtă fixă, în engleză, pentru că demo-ul este doar în engleză, cu un link către nota completă:

> Demo version – for GDPR reasons, this SCRIPT does not save the personal data of users or customers. Any change is reset automatically after 30 minutes. Please do not enter real data.

Nota completă este pe pagina publică `/full-version#gdpr`:

> Demo version – for GDPR reasons, this SCRIPT does not save the personal data of users or customers. Any change is reset automatically after 30 minutes. Please do not enter real data. Any technical logs kept by the hosting company are independent of this script; the information above describes only what the script does and does not do.

Textul de bază aprobat, în română (doar pentru acest ghid; pe site apare varianta în engleză): „Versiune demo – din motive GDPR, acest SCRIPT nu salvează datele personale ale utilizatorilor sau clienților. Orice modificare se resetează automat în 30 de minute. Vă rugăm să nu introduceți date reale. Eventualele jurnale tehnice păstrate de compania de găzduire sunt independente de acest script; informațiile de mai sus descriu doar ce face și ce nu face scriptul.”

Formularele publice sunt verificate, apoi aplicația păstrează doar substituenți anonimizați (de exemplu „Demo visitor”). Nu salvează numele, e-mailul, telefonul, adresele, notele sau IP-ul vizitatorului și nu trimite aceste date pe e-mail.
