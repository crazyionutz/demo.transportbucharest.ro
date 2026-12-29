# 2. Ce îți trebuie înainte să începi

Pregătește aceste patru lucruri. Prima dată îți ia, de obicei, 30–60 de minute.

## Cerințe tehnice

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


## 2.1 Hosting cu cPanel, PHP și MySQL

Cumpără un plan de tip „shared hosting” sau „web hosting” de la orice firmă de găzduire. Când compari ofertele, verifică dacă planul include:

- **cPanel** (majoritatea planurilor ieftine îl au),
- **PHP 8.1 sau mai nou** (testat pe PHP 8.4; 8.2 sau 8.3 sunt de asemenea potrivite),
- baze de date **MySQL** sau **MariaDB** (cel puțin una),
- un **certificat SSL gratuit** (deseori numit „Let's Encrypt” sau „AutoSSL”), ca site-ul să se deschidă cu `https://` și cu un lăcățel.

Site-ul în sine este mic (în jur de 1 MB). Orice plan este suficient de încăpător.

> **Sfat:** dacă nu ești sigur, scrie firmei de hosting înainte să cumperi: „Planul include cPanel, PHP 8.1+, MySQL și SSL gratuit?” Programul de instalare verifică și extensiile PHP obligatorii: `pdo_mysql`, `mbstring`, `dom`, `openssl` și `json` (`gd` este opțional).

## 2.2 Un nume de domeniu

Adresa site-ului tău, de exemplu `mytransfers.com`. Îl poți cumpăra de la aceeași firmă de hosting (cel mai simplu: îl leagă ei) sau de la un magazin de domenii. Dacă îl cumperi din altă parte, firma de hosting îți va spune ce două „nameservere” să completezi la magazinul de domenii.

## 2.3 O adresă de e-mail pentru rezervări

Rezervările sunt trimise la o adresă aleasă de tine (de exemplu `bookings@mytransfers.com` sau o adresă Gmail). O vei scrie în programul de instalare.

## 2.4 Un fel de a trimite e-mailuri de pe site (SMTP)

Site-ul trebuie să trimită e-mailuri printr-o căsuță reală. Ai două variante bune:

**Varianta A — e-mailul de la hosting (cea mai simplă, dacă îl ai).** În cPanel deschide **Email Accounts**, creează de exemplu `bookings@mytransfers.com`, apoi apasă **Connect Devices**. cPanel îți arată „Outgoing Server” (de exemplu `mail.mytransfers.com`), **portul SMTP** (465 = SSL/TLS, sau 587 = STARTTLS), numele de utilizator (adresa completă) și parola pe care tocmai ai ales-o.

**Varianta B — Gmail, cu o parolă de aplicație (App Password).** Gmail nu lasă un site să folosească parola ta obișnuită. Creezi o **App Password** specială:

1. Deschide https://myaccount.google.com și autentifică-te în contul Gmail pe care vrei să-l folosești.
2. Apasă **Security** (Securitate).
3. Pornește **2-Step Verification** (verificarea în doi pași), dacă este oprită (Google te ghidează; ai nevoie de telefon). Parolele de aplicație apar doar după ce această opțiune este pornită.
4. Revino la https://myaccount.google.com/apppasswords (sau caută „App passwords” în căsuța de sus din Google Account).
5. Scrie un nume, de exemplu `My website`, și apasă **Create** (Creează).
6. Google îți arată o **parolă de 16 litere**, în patru grupuri (de forma `abcd efgh ijkl mnop`). **Copiaz-o acum** — Google o arată o singură dată. Spațiile nu contează.
7. Setările Gmail pentru site sunt:

| Setare | Valoare |
|---|---|
| Server SMTP | `smtp.gmail.com` |
| Port | `587` |
| Securitate | `STARTTLS` |
| Nume de utilizator | adresa ta Gmail completă |
| Parolă | parola de aplicație de 16 litere |
| Adresa expeditorului (From) | aceeași adresă Gmail |

> Gmail permite în jur de 500 de e-mailuri pe zi, deci mai mult decât suficient pentru un site de rezervări.

Poți sări peste e-mail la instalare și să-l configurezi mai târziu, în **Admin → E-mail (SMTP)**.
