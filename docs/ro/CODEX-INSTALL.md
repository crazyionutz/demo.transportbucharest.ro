# CODEX-INSTALL — Transport Booking Demo (PHP)

Instrucțiuni precise pentru un asistent sau un tehnician care instalează acest pachet pe un cont cPanel. Citește mai întâi **Regulile stricte**. Nu improviza. Dacă lipsește o valoare obligatorie, oprește-te și întreabă.

Ghidul scurt pentru oameni este `INSTALL-GUIDE.md`. Ghidul complet este `docs/ro/00-README.md` (generat ca *Ghid de instalare si utilizare - RO*).

---

## Regulile stricte (nu le încălca)

1. Instalează **doar** în dosarul sau pe subdomeniul dedicat demonstrației, indicat în datele de intrare (`SITE_FOLDER` / `SITE_URL`). Dacă valoarea lipsește, **oprește-te**.
2. **Nu modifica niciodată** un alt site de pe același cont de hosting: nici alte dosare, nici alt `index.php`, nici alte teme, nici alt CMS, nici alt script de rezervări.
3. **Nu edita, nu înlocui, nu redenumi și nu șterge** fișierul `.htaccess` al altui site.
4. **Nu folosi, nu modifica, nu șterge, nu importa în și nu suprascrie** o bază de date care aparține altui site. Creează sau folosește **doar** baza numită în `DB_NAME`. Dacă `DB_NAME` are deja tabele care nu încep cu `DB_PREFIX`, **oprește-te**.
5. **Nu instala, nu te autentifica și nu modifica** site-urile **transportbucharest.ro** sau **travelbymaria.ro** (fișiere, baze de date, cPanel, DNS, e-mail). Acest pachet este o demonstrație de sine stătătoare.
6. Nu rula `install.php` pe o bază care are deja tabelele acestei demonstrații și nu importa fișierul SQL într-o bază care nu este goală (decât dacă proprietarul a cerut clar ștergerea **doar** a acestei baze de demonstrație).
7. Nu tipări, nu consemna în jurnale și nu salva în depozit secretele (`DB_PASS`, parola SMTP, `APP_SECRET`, parola de Admin, parola cPanel). După instalare, spune-i proprietarului să schimbe parola de Admin dacă s-a folosit metoda B.
8. Dacă ceva este neclar sau o verificare eșuează, **oprește-te** și raportează ce ai văzut. Nu „încerca alt dosar” și nici altă bază de date.

---

## Date obligatorii (înlocuiește fiecare substituent înainte să începi)

```
SITE_URL=https://demo.example.com
SITE_FOLDER=/home/CPANEL_USER/demo
  # Calea absolută a dosarului țintă, gol (rădăcina documentelor a subdomeniului demo).
  # Exemplu: /home/cpuser/demo  sau  /home/cpuser/public_html/demo
CPANEL_USER=cpuser

DB_HOST=localhost
DB_NAME=cpuser_transport
DB_USER=cpuser_transport
DB_PASS=********
DB_PREFIX=demo_
  # Lasă demo_ dacă proprietarul nu a cerut alt prefix.

ADMIN_EMAIL=owner@example.com
ADMIN_PASSWORD=********
  # Cel puțin 10 caractere. Folosită la metoda A. La metoda B, prima autentificare este
  # admin@example.com / ChangeMe-Now-2026 și trebuie schimbată imediat.

COMPANY_NAME=Example Transfers

# SMTP — opțional la instalare; se poate completa ulterior în Admin → E-mail (SMTP)
SMTP_HOST=
SMTP_PORT=587
SMTP_SECURE=tls
  # tls = STARTTLS (port 587). ssl = SSL/TLS (port 465). none = fără criptare (nerecomandat).
SMTP_USER=
SMTP_PASS=
SMTP_FROM=
```

Metoda de folosit (alege una, implicit A): `INSTALL_METHOD=A`  (`A` = install.php, `B` = import SQL + config.php).

Fișierul pachet: `transport-booking-demo-php-v1.2.1.zip`. Fișierul SQL (doar metoda B): `sql/demo-database-schema-and-sample-data.sql`.

---

## Cerințe tehnice (verifică fiecare punct înainte de instalare)

Acest pachet este doar versiunea **Demo** (PHP + MySQL). **Versiunea full** (React pe Node.js 22+, MariaDB/MySQL, Node.js Selector sau VPS, API-uri opționale la terți) are alte cerințe și **nu** se instalează din acest zip. Nu încerca să rulezi acest pachet ca aplicație Node.js.

Dacă este disponibil SSH sau **cPanel → Terminal**, rulează comenzile de mai jos și notează rezultatul. Dacă nu există SSH, termină mai întâi încărcarea, apoi folosește `SITE_URL/install.php`: fiecare rând **obligatoriu** trebuie să aibă un ✔ verde înainte de a trimite formularul. Dacă o verificare obligatorie eșuează, **oprește-te**, activează elementul lipsă (cPanel → **Select PHP Version** / **MultiPHP Manager**, sau cere ajutorul firmei de hosting), reia verificarea și abia apoi continuă.

| # | Cerință | Așteptare exactă | Comandă de verificare | Treci mai departe doar dacă |
|---|---|---|---|---|
| 1 | Runtime PHP | PHP **8.1.0 sau mai nou**. Testat pe **PHP 8.4**. 8.2 și 8.3 sunt în regulă. 8.0 sau mai vechi este un eșec | `php -v` | Prima linie raportează PHP 8.1, 8.2, 8.3, 8.4 sau o versiune ulterioară 8.x / 9.x. Dacă lipsește `php`, oprește-te, alege PHP 8.1+ pentru acest domeniu, apoi reia comanda |
| 2 | Extensii PHP | **Obligatorii:** `pdo_mysql`, `mbstring`, `dom` (clasa `DOMDocument`), `openssl`, `json`. **Opțional:** `gd` | `php -m` și comanda unică de mai jos | Fiecare element obligatoriu afișează `yes`. `gd` poate afișa `MISSING` |
| 3 | Bază de date | MySQL **sau** MariaDB, UTF-8 / utf8mb4. O bază goală. Gazdă, de obicei, `localhost`. Fără versiune minimă impusă; testat pe MariaDB 11.8 | `mysql --version` sau, dacă nu există, `mariadb --version`. Dacă nu există niciuna: confirmă în cPanel → **MySQL® Databases** că `DB_NAME` poate fi creată | Apare un șir de versiune a clientului **sau** baza din cPanel există și `DB_USER` are toate privilegiile pe ea |
| 4 | Server web | Apache sau LiteSpeed, cu `.htaccess`. Fără proces Node care rulează continuu. Fără module web suplimentare față de un hosting shared obișnuit | După extragere: există fișierul `SITE_FOLDER/.htaccess`. În acest pachet nu există `package.json` / `npm start` | `.htaccess` este prezent. Nu suprascrie un `.htaccess` din afara lui `SITE_FOLDER` |
| 5 | Hosting | Un hosting shared obișnuit, cu cPanel, este suficient | Confirmă că respectiva cont are cPanel, PHP și MySQL/MariaDB (nu un plan doar cu fișiere statice și nu o aplicație Node.js) | Poți deschide cPanel, **Select PHP Version** și **MySQL® Databases** |
| 6 | Domeniu / URL | Un domeniu sau un subdomeniu; `SITE_URL` fără slash final | Rădăcina documentului pentru `SITE_URL` este `SITE_FOLDER` | Acestea coincid. Preferă `https://` atunci când AutoSSL este disponibil |
| 7 | SSL / HTTPS | Puternic recomandat; Let's Encrypt / AutoSSL | cPanel → **SSL/TLS Status** → Run AutoSSL pentru numele folosite. Opțional: `curl -sI SITE_URL` | Certificatul acoperă numele de gazdă. Preferă un `SITE_URL` cu `https://` |
| 8 | Cron / joburi de fundal | **Niciunul nu este necesar.** Loturile de newsletter continuă în pagina de campanie din Admin. **Nu** adăuga un crontab pentru acest pachet | `crontab -l` nu este obligatoriu. Nu crea o înregistrare cron nouă | Nu a fost adăugat niciun cron pentru acest Demo |
| 9 | E-mail / SMTP | Opțional la instalare. Doar text simplu. SMTP STARTTLS 587 sau SSL/TLS 465, ori `mail()` de la hosting | După instalare: Admin → E-mail (SMTP) → salvează și trimite un test. Nu afișa secrete reale în jurnale | Programul de instalare poate fi terminat fără SMTP. Un test ulterior ar trebui să ajungă |
| 10 | Disc / RAM | Circa 1–2 MB plus încărcări. Fără o cifră specială de RAM | Opțional: `df -h SITE_FOLDER` — doar ca să confirmi că discul nu este plin | Dosarul are loc pentru zip (circa 1–2 MB) și pentru fotografiile viitoare |
| 11 | Drepturi pe fișiere | Dosarul site-ului trebuie să poată fi scris (ca să creeze `config.php`). `uploads/` trebuie să poată fi scris. După instalare, `config.php` are modul `0640` (sau `0644`, dacă hostingul o cere). Niciodată `0777` | Vezi comenzile de mai jos | Ambele linii afișează `writable: yes`. Niciodată chmod `0777` |
| 12 | API-uri terțe | Niciuna nu este necesară | — | Nu cere chei Stripe, Google, Gemini sau alte chei ale versiunii full pentru acest Demo |
| 13 | Navigatoare | Chrome, Firefox, Safari, Edge actuale (calculator și telefon) | Deschide `SITE_URL` după instalare | Site-ul public și `/admin/` se încarcă într-un navigator actual |

Comandă unică pentru punctele 1–2 (extensiile obligatorii trebuie să fie toate `yes`; `gd` poate fi `MISSING`):

```
php -r 'echo "PHP ".PHP_VERSION."\n"; foreach (["pdo_mysql","mbstring","openssl","gd"] as $e) echo $e.": ".(extension_loaded($e)?"yes":"MISSING")."\n"; echo "dom: ".(class_exists("DOMDocument")?"yes":"MISSING")."\n"; echo "json: ".(function_exists("json_encode")?"yes":"MISSING")."\n";'
```

Verificarea dosarelor care trebuie să poată fi scrise (înlocuiește `SITE_FOLDER` cu calea absolută):

```
test -w SITE_FOLDER && echo "site folder writable: yes" || echo "site folder writable: NO"
test -d SITE_FOLDER/uploads && test -w SITE_FOLDER/uploads && echo "uploads writable: yes" || echo "uploads writable: NO"
```

După o instalare reușită prin metoda A poți confirma: `stat -c '%a' SITE_FOLDER/config.php` afișează `640` sau `644`.

## Verificări înainte de start

1. Confirmă că `SITE_FOLDER` există și este rădăcina documentelor pentru `SITE_URL`. Dacă dosarul lipsește, creează **doar** acel dosar (sau cere proprietarului să creeze mai întâi subdomeniul în cPanel → **Domains**).
2. Confirmă că `SITE_FOLDER` nu conține un alt site (fără `wp-config.php`, `wp-content`, `configuration.php` străin sau un alt `config.php`). Un `index.html` rămas de la cPanel poate fi înlocuit. Dacă există un alt site în producție, **oprește-te**.
3. Confirmă că `DB_NAME` este baza creată pentru această demonstrație și că `DB_USER` are toate privilegiile pe ea. Host-ul este `DB_HOST` (de obicei `localhost`).
4. Reia verificările din secțiunea Cerințe tehnice de mai sus (cel puțin `php -v`, comanda unică pentru extensii și verificările bazei / dosarelor care trebuie să poată fi scrise). Confirmă PHP 8.1+ cu `pdo_mysql`, `mbstring`, `dom`, `openssl` și `json` (opțional: `gd`). În cPanel: **Select PHP Version** / **MultiPHP Manager**. Dacă o verificare obligatorie eșuează, **oprește-te**.
5. Preferă `https://` la `SITE_URL` atunci când AutoSSL / lăcățelul este disponibil. Fără slash la final.

---

## Metoda A — `install.php` (implicită)

1. Încarcă `transport-booking-demo-php-v1.2.1.zip` **doar** în `SITE_FOLDER`. Extrage-l în acel dosar. Poți șterge ZIP-ul după. Trebuie să apară: `admin/`, `assets/`, `inc/`, `uploads/`, `index.php`, `install.php`, `.htaccess`, `config.sample.php`.
2. Confirmă că `.htaccess` a fost extras (cPanel File Manager: Settings → Show Hidden Files). Nu suprascrie un `.htaccess` din afara lui `SITE_FOLDER`.
3. Deschide `SITE_URL/install.php`. Verificările obligatorii trebuie să fie verzi.
4. Trimite formularul de instalare o singură dată, cu:
   - baza: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, prefix `DB_PREFIX`;
   - numele site-ului: `COMPANY_NAME`;
   - adresa: `SITE_URL`;
   - clean web addresses: bifat (exceptând cazul în care serverul nu este Apache/LiteSpeed);
   - admin: `ADMIN_EMAIL`, `ADMIN_PASSWORD`;
   - câmpurile SMTP, dacă sunt furnizate.
5. Pagina de succes trebuie să spună **Installation complete**. Confirmă că există `config.php` în `SITE_FOLDER` și că `install.php` a fost redenumit în `install.php.done-*`. Dacă redenumirea a eșuat, șterge tu `install.php` (doar acel fișier, din `SITE_FOLDER`).
6. Nu lăsa programul de instalare pornit.

Dacă instalatorul anunță că există deja tabele cu acest prefix: **oprește-te** (sau, doar dacă proprietarul a cerut reinstalarea **acestei** demonstrații, șterge tabelele care încep cu `DB_PREFIX` din `DB_NAME` doar, șterge `SITE_FOLDER/config.php`, pune la loc `install.php` și reîncearcă).

---

## Metoda B — import SQL + `config.php`

1. Aceeași încărcare și extragere ca la metoda A, doar în `SITE_FOLDER`.
2. Confirmă că `DB_NAME` **nu are tabele**. Importă `sql/demo-database-schema-and-sample-data.sql` **doar** în `DB_NAME` (phpMyAdmin → baza demonstrației → Import). Așteaptă mesajul de succes.
3. Copiază `SITE_FOLDER/config.sample.php` în `SITE_FOLDER/config.php`. Editează **doar acest fișier**. Completează `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_PREFIX`, `SITE_URL` și un `APP_SECRET` nou, aleator (cel puțin 32 de caractere). Nu copia `config.php` de pe un alt site.
4. **Nu** deschide `install.php`. Poți redenumi sau șterge `SITE_FOLDER/install.php`, ca să nu poată fi rulat.
5. Autentifică-te la `SITE_URL/admin/` cu `admin@example.com` / `ChangeMe-Now-2026`. Mergi imediat la **My account** și schimbă e-mailul în `ADMIN_EMAIL` și parola în `ADMIN_PASSWORD`.

---

## După oricare dintre metode

1. Autentifică-te la `SITE_URL/admin/`.
2. **Company & contact**: pune e-mailul real pentru notificări, telefonul și WhatsApp, dacă au fost furnizate. Lasă bifat **Clean web addresses**, exceptând cazul în care verificarea arată linkuri stricate.
3. **E-mail (SMTP)**: dacă există date SMTP, salvează-le și apasă **Save and send test** către `ADMIN_EMAIL`. Raportează rezultatul de pe ecran. Nu consemna parola SMTP.
4. Trimite o rezervare de probă pe pagina publică `/book`. Confirmă că apare la **Bookings** și că s-a încercat e-mailul către operator (`Operator e-mail` pe rezervare). E-mailurile trebuie să fie **doar text simplu** (`Content-Type: text/plain; charset=UTF-8`): fără HTML, fără imagini, fără atașamente. Nu există un editor de șabloane; nu căuta unul și nu adăuga unul.
5. Predă proprietarului adresa site-ului, adresa de Admin și e-mailul de administrator. Evită, pe cât poți, să trimiți parole într-un jurnal de conversație; preferă un canal pe care proprietarul îl folosește deja.

---

## Verificări (toate trebuie să treacă)

- `SITE_URL/` răspunde HTTP 200 și arată prima pagină, inclusiv subsolul „transportbucharest.ro – Licensed demo”.
- `SITE_URL/book`, `SITE_URL/contact`, `SITE_URL/faq`, `SITE_URL/airport-transfers` răspund 200. `SITE_URL/reviews` răspunde 404 (recenziile nu fac parte din această demonstrație).
- `SITE_URL/sitemap.xml` este XML cu adresele paginilor. `SITE_URL/robots.txt` interzice `/admin/` și indică sitemap-ul.
- `SITE_URL/admin/` duce la pagina de autentificare când nu ești conectat și permite autentificarea cu contul de administrator.
- `SITE_FOLDER/config.php` există și nu poate fi descărcat de pe web (`SITE_URL/config.php` nu trebuie să arate secrete; te aștepți la 403 sau la un răspuns gol).
- `install.php` nu mai poate fi rulat (redenumit, șters sau anunțat ca „already installed”).
- Nu a fost modificat niciun fișier din afara lui `SITE_FOLDER`. Nu a fost atinsă nicio altă bază în afară de `DB_NAME`.

---

## Revenire înapoi (doar această instalare)

Doar dacă proprietarul cere anularea **acestei** demonstrații:

1. Șterge tabelele din `DB_NAME` al căror nume începe cu `DB_PREFIX` — sau șterge `DB_NAME` dacă a fost creată exclusiv pentru această demonstrație.
2. Șterge conținutul doar din `SITE_FOLDER` (nu contul părinte, nu `public_html` dacă acolo stau alte site-uri).
3. Nu atinge nicio altă bază și niciun alt dosar.

transportbucharest.ro – Licensed demo
