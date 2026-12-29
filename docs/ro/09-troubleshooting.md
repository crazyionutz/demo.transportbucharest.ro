# 9. Probleme frecvente și soluții

**Programul de instalare arată un ✘ roșu lângă „PHP version”.**
cPanel → **Select PHP Version** (sau **MultiPHP Manager**) → alege **8.2** sau **8.3** pentru domeniul tău → Save. Reîncarcă `install.php`.

**Un ✘ roșu lângă „pdo_mysql”, „mbstring”, „DOM” sau „OpenSSL”.**
cPanel → **Select PHP Version** → fila **Extensions** → bifează `pdo_mysql`, `mbstring`, `dom` (sau `xml`), `openssl` (și `gd` pentru micșorarea pozelor) → reîncarcă. Dacă nu le găsești, cere firmei de hosting: „Vă rog să activați pdo_mysql, mbstring, dom și openssl pentru PHP 8.2 pe contul meu.”

**„Website folder is writable” sau „uploads folder is writable” este roșu.**
File Manager → click dreapta pe dosar (`public_html`, dosarul subdomeniului sau `uploads`) → **Change Permissions** → pune **755** → Save.

**Instalatorul spune „Could not connect to the database”.**
Verifică: (1) numele complet al bazei și al utilizatorului includ prefixul cPanel (de forma `cpuser_transport`); (2) parola este corectă (dacă nu ești sigur, fă una nouă în MySQL Databases → *Change Password*); (3) utilizatorul a fost **adăugat la bază cu ALL PRIVILEGES** (pașii A5–A6). Host-ul este `localhost`.

**„This database already has tables starting with demo_”.**
Ai mai instalat o dată. Folosește un alt prefix (de exemplu `demo2_`) sau vezi „Dacă vrei să instalezi din nou, de la zero” în capitolul 3.

**Văd din nou pagina de instalare / mesajul „Already installed”.**
Site-ul este deja instalat. Mergi la `/admin/`.

**Linkurile de pe site arată „Not found”, dar prima pagină merge.**
Serverul nu folosește fișierul ascuns `.htaccess`. Verifică dacă a fost încărcat (File Manager → Settings → Show Hidden Files). Dacă este acolo și linkurile tot nu merg, mergi la Admin → Company & contact și **debifează „Clean web addresses”**. Linkurile vor arăta ca `index.php?p=about` și vor funcționa oriunde.

**E-mailul de test eșuează.** Citește mesajul roșu:
- *AUTH (password) failed: 535…* → utilizator sau parolă greșite. La Gmail **trebuie** să folosești o App Password, nu parola obișnuită.
- *Cannot connect to …* → server sau port greșit, sau hostingul blochează portul. Încearcă portul 465 cu SSL/TLS, sau folosește e-mailul de la hosting (server `mail.domeniul-tău`). Unele hosturi blochează SMTP-ul Gmail — întreabă-i sau folosește e-mailul de la ei.
- *STARTTLS negotiation failed* → alege SSL/TLS cu portul 465.
- *No sender address* → completează „Sender address (From)”. La Gmail trebuie să fie aceeași adresă Gmail.

**E-mailurile ajung în Spam.**
Marchează-le „Not spam”. Folosește SMTP, nu „Hosting default”. Pentru domeniul tău, cere firmei de hosting să pornească **SPF și DKIM** (în cPanel: **Email Deliverability** → *Repair*).

**Formularul de rezervare spune „Too many requests”.**
Aceeași conexiune a trimis mai mult de 5 rezervări într-o oră (protecție împotriva roboților). Așteaptă o oră.

**Trimiterea unui formular spune „Your session expired”.**
Pagina a stat deschisă prea mult. Reîncarc-o și trimite din nou.

**Încărcarea unei fotografii eșuează.**
Folosește JPG, PNG sau WEBP sub 5 MB. Dacă pozele de pe telefon sunt mai mari, micșorează-le întâi. Verifică dacă `uploads` are permisiunea 755.

**Am uitat parola de Admin.**
1. cPanel → **phpMyAdmin** → click pe baza ta → click pe tabelul **demo_admins** → **Edit** pe rândul tău.
2. În câmpul `pass_hash`, șterge ce este acolo și lipește exact:
   `$2y$12$0RNZRvhk1O/2a4dvlIHc6eHuiVXMzjb0iauUqiLMw60IvxgztRKtO`
3. Apasă **Go**. Autentifică-te cu e-mailul tău și parola temporară **Temporary-Reset-2026**.
4. **Imediat** mergi la Admin → My account și alege o parolă nouă.

**Văd mesajul „This site is not installed yet”.**
Lipsește fișierul `config.php`. Restaurează-l din copia de siguranță sau instalează din nou (capitolul 3).

**Altceva.** Notează exact pe ce ai apăsat și ce ai văzut (un captură de ecran ajută) și contactează persoana care ți-a instalat site-ul.
