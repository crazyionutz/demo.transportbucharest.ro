# 10. Sfaturi de siguranță

- **Folosește o parolă de Admin puternică și unică** (cel puțin 12 caractere, nefolosită în altă parte). Schimb-o în Admin → My account.
- **Nu împărtăși niciodată** parola de cPanel, fișierul `config.php`, parola de aplicație Gmail (App Password) sau copiile de siguranță.
- **Folosește https://** — pornește certificatul SSL gratuit în cPanel (**SSL/TLS Status** → *Run AutoSSL*), apoi asigură-te că adresa site-ului din instalator a început cu `https://`.
- **Programul de instalare se oprește singur.** Dacă mai vezi `install.php` în File Manager pe un site care deja funcționează, șterge-l.
- **Ține PHP la zi:** o dată pe an, uită-te în cPanel → Select PHP Version și alege cea mai nouă versiune oferită (8.2 sau mai nouă).
- **Apasă Sign out** când folosești un calculator comun.
- **Copii de siguranță în fiecare săptămână** (capitolul 7).
- Admin-ul este protejat împotriva încercărilor repetate de parolă (după 8 încercări greșite așteaptă 15 minute) și te scoate din cont după 2 ore fără activitate.
- Toate formularele au protecție invizibilă anti-spam (câmp capcană, jeton de timp, CSRF și limite de frecvență).
- Fișierele încărcate sunt verificate: sunt acceptate doar imagini reale, iar dosarul `uploads` nu poate rula programe.
- Nu adăuga în conținutul paginilor cod găsit pe internet; oricum este scos la salvare.
- Datele clienților: păstrează rezervările doar cât ai nevoie de ele și șterge-le pe cele vechi de care nu mai ai nevoie. Scrie o politică de confidențialitate reală, potrivită țării tale (Admin → Pages & SEO → Privacy policy).
