# 7. Copii de siguranță (nu sări peste acest capitol)

O copie de siguranță (backup) este o copie a site-ului pe care o poți folosi dacă ceva se strică sau este șters din greșeală. Ai nevoie de **două lucruri**: **baza de date** (rezervări, texte, setări) și **fișierele** (mai ales dosarul `uploads`, cu logo-ul și fotografiile, și `config.php`).

## Cea mai simplă cale: cPanel Backup

1. cPanel → **Backup** (în secțiunea Files).
2. La **Download a MySQL Database Backup**, apasă pe numele bazei tale (de exemplu `cpuser_transport`). Se descarcă un fișier `.sql.gz`. Păstrează-l.
3. La **Download a Home Directory Backup**, apasă **Home Directory**. Se descarcă un fișier `.tar.gz` cu toate fișierele. Păstrează-l.

Fă asta **în fiecare săptămână** și **înainte** de orice schimbare mare. Ține cel puțin ultimele 3 copii într-un loc sigur (calculatorul tău plus Google Drive sau un stick USB).

> Multe firme de hosting au și **JetBackup** în cPanel, cu copii automate zilnice. Întreabă-ți firma de hosting.

## Cum le restaurezi

- **Baza de date:** cPanel → Backup → **Restore a MySQL Database Backup** → alege fișierul `.sql.gz` → Upload.
- **Fișierele:** cPanel → File Manager → încarcă fișierele sau dosarele lipsă, sau cere firmei de hosting să restaureze copia directorului principal (home directory).

## Ține-le private

Backup-urile conțin nume, telefoane și e-mailuri ale clienților, iar `config.php` conține parola bazei de date. Nu le pune la vedere și nu le trimite pe e-mail unor oameni în care nu ai încredere.
