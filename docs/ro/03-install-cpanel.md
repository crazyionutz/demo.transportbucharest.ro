# 3. Instalarea în cPanel, pas cu pas

Vei face trei lucruri: **(A)** creezi baza de date, **(B)** încarci site-ul, **(C)** rulezi programul de instalare. Ține la îndemână un caiet sau un fișier în care să notezi numele și parolele.

## A. Creează baza de date (5 minute)

1. Autentifică-te în **cPanel** (firma de hosting ți-a trimis linkul, utilizatorul și parola pe e-mail; adresa arată adesea ca `https://domeniul-tău.com/cpanel` sau `https://domeniul-tău.com:2083`).
2. În secțiunea **Databases** apasă **MySQL® Databases** (nu „phpMyAdmin”).
3. La **Create New Database**, scrie un nume scurt, de exemplu `transport`, și apasă **Create Database**. cPanel pune prefixul contului tău în față, deci numele real devine ceva de forma `cpuser_transport`. **Notează numele complet.**
4. Apasă **Go Back**. Derulează la **MySQL Users → Add New User**. Scrie un nume de utilizator, de exemplu `transport` (devine `cpuser_transport`). Apasă **Password Generator**, bifează „I have copied this password to a safe place”, apasă **Use Password**, apoi **Create User**. **Notează numele complet și parola.**
5. Apasă **Go Back**. Derulează la **Add User To Database**. Alege noul utilizator și noua bază, apoi apasă **Add**.
6. Pe pagina următoare bifează **ALL PRIVILEGES** și apasă **Make Changes**.

✅ Ai acum: numele bazei, utilizatorul și parola. Host-ul bazei este aproape întotdeauna `localhost`.

> Dacă hostingul tău are **MySQL Database Wizard**, te întreabă aceleași lucruri, în aceeași ordine.

## B. Încarcă site-ul (5 minute)

1. Descarcă pe calculator fișierul **transport-booking-demo-php-v1.2.1.zip**. **Nu îl dezarhiva pe calculator.**
2. În cPanel, deschide **File Manager**.
3. Deschide dosarul potrivit:
   - **Recomandat:** pune demonstrația pe un subdomeniu propriu, de exemplu `demo.mytransfers.com`. Creează mai întâi subdomeniul în cPanel → **Domains**, apoi deschide dosarul pe care cPanel l-a creat pentru el (deseori `demo` sau `public_html/demo`).
   - Dacă instalezi în **public_html**, dosarul trebuie să fie gol. Dacă **public_html** conține deja un alt site, **nu** extrage acest ZIP peste el. Folosește un subdomeniu nou sau un dosar gol. Nu modifica fișierele, fișierul `.htaccess` sau baza de date ale celuilalt site.
4. Apasă **Upload** sus. Trage fișierul ZIP în fereastră. Așteaptă până bara este verde și scrie 100%.
5. Întoarce-te în File Manager (apasă „Go Back to …”). Apasă **Reload** dacă nu vezi ZIP-ul.
6. Click dreapta pe ZIP și alege **Extract**. Lasă dosarul țintă pe cel din pasul 3 și apasă **Extract File(s)**.
7. Ar trebui să vezi dosarele `admin`, `assets`, `inc`, `uploads` și fișierele `index.php`, `install.php`. Poți șterge acum ZIP-ul (click dreapta → Delete).

> **Fișiere ascunse:** pachetul include fișiere mici numite `.htaccess`, care fac să funcționeze adresele curate și protejează dosarele private. Sunt ascunse implicit. Ca să le vezi, apasă **Settings** (sus dreapta în File Manager) și bifează **Show Hidden Files (dotfiles)**. Nu le șterge.

## C. Rulează programul de instalare (3 minute)

1. Deschide în browser **https://domeniul-tău/install.php** (de exemplu `https://demo.mytransfers.com/install.php`).
2. **Verificarea serverului:** toate rândurile obligatorii trebuie să aibă un ✔ verde. Dacă ceva este roșu ✘, vezi capitolul 9.
3. **Database:** completează numele bazei, utilizatorul și parola de la pasul A. Lasă host-ul `localhost` și prefixul `demo_`.
4. **Your website:** scrie numele firmei. Adresa site-ului este completată automat — dacă site-ul are lăcățel, asigură-te că începe cu `https://`. Lasă bifat **Clean web addresses** (adrese curate).
5. **Admin account:** scrie e-mailul de administrator și alege o parolă puternică (cel puțin 10 caractere). Cu acestea te vei autentifica. La început, e-mailurile de rezervare vin tot aici.
6. **Sending e-mails:** opțional acum. Completează valorile din capitolul 2.4 sau lasă serverul gol și configurează mai târziu.
7. Apasă **Install now**.

După câteva secunde apare **Installation complete 🎉**. Programul de instalare **s-a oprit singur** (a redenumit `install.php` în `install.php.done-…`), ca nimeni să nu îl mai poată rula. Dacă pagina arată un avertisment roșu că nu a putut să se redenumească, șterge tu `install.php` din File Manager.

## D. Alternativă: importul fișierului SQL în phpMyAdmin

Varianta obișnuită este pasul C (`install.php`). Dacă preferi, poți încărca un fișier de bază de date gata pregătit.

1. Creează baza și utilizatorul ca la pasul A. Baza trebuie să fie goală (fără tabele).
2. În cPanel deschide **phpMyAdmin**. Click pe noua bază, în stânga, apoi pe fila **Import**.
3. Apasă **Choose File**, alege `demo-database-schema-and-sample-data.sql` (din dosarul `sql` al pachetului) și apasă **Import**. Așteaptă mesajul de succes.
4. În File Manager, în dosarul site-ului, copiază `config.sample.php` și redenumește copia în `config.php`.
5. Click dreapta pe `config.php` → **Edit**. Completează:
   - `DB_NAME`, `DB_USER` și `DB_PASS` (de la pasul A; lasă `DB_HOST` ca `localhost` și `DB_PREFIX` ca `demo_`);
   - `SITE_URL` — adresa site-ului, cu `https://` dacă ai lăcățel, și **fără** slash la final;
   - `APP_SECRET` — un șir lung și aleator (cel puțin 32 de caractere; poți lipi două rezultate din Password Generator din cPanel).
6. Salvează fișierul. **Nu** deschide `install.php` după un import SQL (programul de instalare ar refuza, pentru că tabelele există deja).
7. Deschide `https://domeniul-tău/admin/` și autentifică-te cu:
   - E-mail: `admin@example.com`
   - Parolă: `ChangeMe-Now-2026`
8. Intră imediat la **My account** (Contul meu) și schimbă e-mailul și parola. Apoi completează **Company & contact** și **E-mail (SMTP)**.

`install.php` (pasul C) este mai simplu, pentru că îți creează el contul de administrator și fișierul `config.php`.

## Dacă vrei să instalezi din nou, de la zero

Doar dacă ceva a mers foarte prost și nu ai încă rezervări reale:

1. În File Manager șterge `config.php` (este în același dosar cu `index.php`).
2. În cPanel → **phpMyAdmin**, deschide baza ta, bifează toate tabelele al căror nume începe cu `demo_` și alege **Drop**.
3. Încarcă din nou `install.php` din ZIP (sau redenumește `install.php.done-…` înapoi în `install.php`) și deschide-l din nou.
