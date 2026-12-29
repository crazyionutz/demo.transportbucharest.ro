# Ghid de instalare — Transport Booking Demo

**Versiunea 1.2.1 · Un ghid scurt, pe care îl poți urma sau trimite mai departe**

Aceasta este varianta scurtă de instalare a Transport Booking Demo: un site simplu, în **engleză**, scris în **PHP și MySQL**, care prezintă un serviciu de transport și preia cereri reale de rezervare. Ghidul complet (fiecare ecran din Admin, copii de siguranță, probleme frecvente și siguranță) este **Ghid de instalare și utilizare - RO**.

Versiunea în engleză a acestui ghid scurt este `docs/INSTALL-GUIDE.md`.

Site-ul se instalează mult mai ușor decât WordPress. Calculează cam 20–30 de minute prima dată.

---

## Ce îți trebuie

- Hosting cu **cPanel**, **PHP 8.1 sau mai nou** (testat pe PHP 8.4; 8.2 sau 8.3 sunt de asemenea potrivite) și **MySQL** sau **MariaDB**.
- Un **domeniu** (sau un subdomeniu). Pornește certificatul SSL gratuit (lăcățel, `https://`) în cPanel (**SSL/TLS Status** → *Run AutoSSL*).
- O adresă de e-mail care va primi rezervările.
- Un fel de a trimite e-mail de pe site:
  - căsuța de la hosting (cPanel → **Email Accounts** → *Connect Devices* arată serverul SMTP, portul și utilizatorul), sau
  - **Gmail** cu o **App Password** de 16 litere (nu parola obișnuită de Gmail). Server: `smtp.gmail.com`, port `587`, securitate `STARTTLS`. Cum o creezi este explicat în ghidul complet, capitolul 2.

Fișierul pe care îl încarci este **transport-booking-demo-php-v1.2.1.zip**.

**Versiunea full** (React pe Node.js) are alte cerințe (Node.js 22 sau mai nou, MariaDB sau MySQL, un plan Node.js Selector sau VPS și, opțional, conturi la terți). Ele sunt prezentate în documentul de prezentare al versiunii full. Acest ghid acoperă doar versiunea **Demo**.

| Cerință | Ce are nevoie versiunea Demo |
|---|---|
| Limbaj de programare | PHP |
| Versiunea de rulare | PHP **8.1 sau mai nou**. Testat pe **PHP 8.4**. 8.2 și 8.3 sunt de asemenea potrivite. PHP 8.0 sau mai vechi nu este suficient |
| Bază de date | **MySQL** sau **MariaDB**, UTF-8 / utf8mb4. Este suficientă o bază (gazdă, de obicei, `localhost`). Testat local pe MariaDB 11.8. Programul de instalare nu impune o versiune minimă |
| Server web | Apache sau LiteSpeed, cu suport pentru `.htaccess` (adrese curate, redirecționare HTTPS, dosare protejate). Fără un proces care rulează continuu |
| Tip de hosting | Un **hosting shared obișnuit, cu cPanel**, este suficient. Nu sunt necesare Node.js Selector sau VPS |
| Domeniu | Un domeniu sau un subdomeniu |
| SSL / HTTPS | Un certificat gratuit (Let's Encrypt / AutoSSL) este puternic recomandat, ca site-ul să se deschidă cu `https://` și cu un lăcățel |
| Joburi cron | **Nu sunt necesare.** Campaniile de newsletter se trimit în loturi mici din pagina de campanie din Admin (pagina continuă automat). Dacă părăsești pagina, poți relua de acolo. Nu adăuga un crontab pentru acest pachet |
| Joburi de fundal | Niciunul — site-ul rulează doar când un vizitator sau Admin-ul deschide o pagină |
| E-mail / SMTP | SMTP (STARTTLS pe portul 587 sau SSL/TLS pe portul 465) sau funcția `mail()` a hostingului. Gmail cu App Password este acceptat. Mesajele sunt **doar text simplu**. Poți seta în programul de instalare sau mai târziu, în Admin → E-mail (SMTP) |
| Extensii PHP | **Obligatorii:** `pdo_mysql`, `mbstring`, `dom` (DOMDocument), `openssl`, `json`. **Opțional:** `gd` (micșorează fotografiile mari). Le activezi în cPanel → **Select PHP Version** / **MultiPHP Manager** |
| Spațiu pe disc / RAM | Aplicația are în jur de 1–2 MB, plus fotografiile tale. Nu există o cerință specială de RAM; un plan tipic de hosting shared este suficient |
| Drepturi pe fișiere | Dosarul site-ului trebuie să poată fi scris, ca programul de instalare să creeze `config.php` (apoi, de obicei, `0640`). Dosarul `uploads/` trebuie să poată fi scris, pentru logo și fotografii. Nu folosi `0777` |
| Conturi terțe / chei API | Nu este necesar niciun cont terț. Opțional: o căsuță de e-mail (de la hosting sau Gmail) pentru SMTP |
| Navigatoare | Navigatoare obișnuite, actuale, pe calculator și pe telefon (Chrome, Firefox, Safari, Edge). Fără plugin sau instalare de aplicație |

### Cum verifici aceste cerințe

Poți verifica totul în două feluri. Dacă ai SSH sau **cPanel → Terminal**, rulează comenzile de mai jos în dosarul site-ului. Dacă nu ai SSH, încarcă mai întâi pachetul, apoi deschide `install.php` în navigator: fiecare linie **obligatorie** trebuie să aibă un ✔ verde.

**Versiunea PHP** — trebuie să fie 8.1.0 sau mai nouă (8.4 este în regulă):

```
php -v
```

Prima linie trebuie să conțină `PHP 8.1`, `PHP 8.2`, `PHP 8.3`, `PHP 8.4` sau o versiune ulterioară 8.x / 9.x. Dacă versiunea este 8.0 sau mai veche, sau comanda nu este găsită, trece domeniul pe PHP 8.1+ în cPanel → **Select PHP Version** / **MultiPHP Manager** și rulează din nou `php -v`.

**Extensiile PHP obligatorii** — listează modulele, apoi confirmă fiecare extensie necesară:

```
php -m
```

`php -m` trebuie să includă `pdo_mysql`, `mbstring`, `dom` și `openssl`. `json` este obligatoriu (de obicei este inclus implicit). `gd` este opțional. Pentru un raport yes/MISSING:

```
php -r 'echo "PHP ".PHP_VERSION."\n"; foreach (["pdo_mysql","mbstring","openssl","gd"] as $e) echo $e.": ".(extension_loaded($e)?"yes":"MISSING")."\n"; echo "dom: ".(class_exists("DOMDocument")?"yes":"MISSING")."\n"; echo "json: ".(function_exists("json_encode")?"yes":"MISSING")."\n";'
```

Elementele obligatorii trebuie să afișeze toate `yes`. `gd` poate afișa `MISSING` — este acceptabil.

**Clientul bazei de date** (MySQL sau MariaDB, oricare este în regulă):

```
mysql --version
```

sau, dacă acea comandă nu există:

```
mariadb --version
```

Dacă nu există niciuna, confirmă în cPanel → **MySQL® Databases** că poți crea o bază de date. Nu este impusă o versiune minimă; acest pachet a fost testat pe MariaDB 11.8.

**Dosare care trebuie să poată fi scrise** (înlocuiește `/path/to/site` cu dosarul real, de exemplu rădăcina documentului subdomeniului):

```
test -w /path/to/site && echo "site folder writable: yes" || echo "site folder writable: NO"
test -d /path/to/site/uploads && test -w /path/to/site/uploads && echo "uploads writable: yes" || echo "uploads writable: NO"
```

Ambele trebuie să afișeze `yes` înainte de programul de instalare. După o instalare reușită, `config.php` ar trebui să aibă drepturile `0640` (sau `0644`, dacă hostingul o cere). Niciodată `0777`.

**HTTPS (recomandat):** în cPanel deschide **SSL/TLS Status** și pornește AutoSSL pentru domeniu. Adresa site-ului ar trebui să înceapă cu `https://`.

**Cron:** nu crea un job cron pentru acest Demo. Nu este necesar.

**E-mail:** nu este obligatoriu ca programul de instalare să se termine. După instalare, folosește Admin → E-mail (SMTP) → salvează și trimite un mesaj de test.

---

## 1. Alege un dosar sau un subdomeniu

**Recomandat:** un subdomeniu dedicat, de exemplu `demo.domeniul-tău.com`.

1. În cPanel deschide **Domains** (sau **Subdomains**), creează subdomeniul și notează dosarul pe care cPanel îl creează pentru el.
2. Instalează **doar** în acel dosar gol.

Dacă instalezi în `public_html`, dosarul trebuie să fie gol. **Nu extrage niciodată acest pachet peste un site existent.** Nu modifica fișierele, fișierul `.htaccess` sau baza de date ale altui site.

---

## 2. Creează baza de date

În cPanel deschide **MySQL® Databases** (nu phpMyAdmin):

1. **Create New Database** — de exemplu `transport`. Notează numele **complet** (cPanel adaugă un prefix, de forma `cpuser_transport`).
2. **Add New User** — creează un utilizator și o parolă puternică. Notează numele **complet** și parola.
3. **Add User To Database** — alege noul utilizator și noua bază → **Add** → bifează **ALL PRIVILEGES** → **Make Changes**.

Host-ul bazei este aproape întotdeauna `localhost`.

---

## 3. Încarcă site-ul

1. În cPanel deschide **File Manager** și intră în dosarul gol de la pasul 1.
2. **Upload** fișierul ZIP și așteaptă până bara este verde.
3. Click dreapta pe ZIP → **Extract** în același dosar.
4. Ar trebui să vezi `admin`, `assets`, `inc`, `uploads`, `index.php` și `install.php`. Poți șterge ZIP-ul.
5. În File Manager → **Settings**, bifează **Show Hidden Files (dotfiles)** și verifică dacă există `.htaccess`. Nu îl șterge.

---

## 4. Termină instalarea (alege o metodă)

### Metoda A — `install.php` (recomandată)

1. Deschide în browser `https://subdomeniul-tău/install.php`.
2. Verificarea serverului trebuie să aibă ✔ verde pe fiecare rând obligatoriu.
3. Introdu numele bazei, utilizatorul și parola de la pasul 2. Lasă host-ul `localhost` și prefixul `demo_`.
4. Scrie numele firmei. Verifică dacă adresa site-ului începe cu `https://` atunci când ai lăcățel. Lasă bifat **Clean web addresses**.
5. Alege e-mailul de administrator și o parolă de cel puțin 10 caractere.
6. SMTP-ul poate fi completat acum sau mai târziu, în Admin.
7. Apasă **Install now**.

Când apare **Installation complete**, programul de instalare s-a redenumit (`install.php.done-…`). Dacă nu a putut, șterge tu `install.php` din File Manager.

### Metoda B — import SQL în phpMyAdmin

Folosește această metodă doar dacă preferi să nu rulezi `install.php`. Baza trebuie să fie goală.

1. cPanel → **phpMyAdmin** → click pe baza nouă → **Import** → alege `sql/demo-database-schema-and-sample-data.sql` → **Import**.
2. În dosarul site-ului, copiază `config.sample.php` în `config.php` și completează: `DB_NAME`, `DB_USER`, `DB_PASS`, `SITE_URL` (fără slash la final) și un `APP_SECRET` lung și aleator (cel puțin 32 de caractere).
3. **Nu** deschide `install.php` după un import SQL.
4. Autentifică-te la `https://subdomeniul-tău/admin/` cu `admin@example.com` / `ChangeMe-Now-2026`, apoi schimbă imediat e-mailul și parola la **My account**.

---

## 5. Prima autentificare și un test de e-mail

1. Deschide `https://subdomeniul-tău/admin/` și autentifică-te.
2. **Company & contact** — telefon real, adresă, număr de WhatsApp (cu prefix de țară) și e-mailul care trebuie să primească rezervările.
3. **E-mail (SMTP)** — completează setările serverului, apoi apasă **Save and send test**. Verifică inboxul și folderul Spam. Testul și toate celelalte mesaje sunt **doar text simplu** (fără HTML, fără imagini, fără șabloane editabile).
4. Pe site-ul public, trimite o rezervare de probă. Trebuie să primești e-mailul de operator, iar rezervarea să apară la **Bookings**.
5. Înlocuiește textele și fotografiile de exemplu cu ale tale (vezi ghidul complet).
6. Fă o primă copie de siguranță (cPanel → **Backup**, sau ghidul complet, capitolul 7).

---

## Listă de verificări

- [ ] Site-ul se deschide pe subdomeniul său sau în dosarul său gol, nu peste un alt site.
- [ ] Prima pagină, o pagină de transfer, **Book**, **Contact** și **FAQ** se deschid fără eroare.
- [ ] `https://domeniul-tău/sitemap.xml` și `https://domeniul-tău/robots.txt` se deschid.
- [ ] Te poți autentifica la `/admin/`.
- [ ] E-mailul de test a ajuns.
- [ ] O rezervare de probă a fost salvată și trimisă pe e-mail.
- [ ] `install.php` a dispărut sau a fost redenumit (sau nu a fost folosit, dacă ai ales metoda B).
- [ ] După un import SQL, parola implicită de administrator a fost schimbată.
- [ ] În subsol apare în continuare „transportbucharest.ro – Licensed demo”.

Pentru fiecare ecran din Admin, pentru backup, probleme frecvente și sfaturi de siguranță, folosește **Ghidul de instalare și utilizare**. Dacă ceva nu merge, începe cu capitolul 9 al acelui ghid.

transportbucharest.ro – Licensed demo
