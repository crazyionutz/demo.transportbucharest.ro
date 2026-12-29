# Transport Booking Demo — Ghid complet

**Versiunea 1.2.1 · Română · pentru persoane fără experiență IT**

Acest ghid explică, pas cu pas, cum pui online site-ul Transport Booking Demo și cum îl folosești zi de zi. Nu trebuie să știi programare. Dacă poți trimite un e-mail și poți încărca o poză pe Facebook, poți face și asta.

Site-ul public și panoul **Admin** sunt în **engleză**. În acest ghid, denumirile butoanelor și ale meniurilor apar exact ca pe ecran (în engleză), urmate de o scurtă explicație în română.

Versiunea în **engleză** a ghidului este în dosarul `docs` (și în „3 - Documentation EN” pe Google Drive).

Alte documente din acest dosar:

- **Ghid de instalare** (`INSTALL-GUIDE.md`) — o variantă scurtă, potrivită de trimis unui client interesat.
- **CODEX-INSTALL.md** — un set precis de pași pentru un asistent sau un tehnician care instalează site-ul pentru tine.

## Capitole

1. **Ce este** — ce face site-ul și ce nu face
2. **Ce îți trebuie înainte să începi** — cerințe tehnice (PHP 8.1+, MySQL/MariaDB, extensii și comenzile cu care le verifici), plus hosting, domeniu și e-mail (inclusiv o parolă de aplicație Gmail)
3. **Instalarea în cPanel, pas cu pas** (varianta obișnuită este `install.php`; poți importa și fișierul SQL în phpMyAdmin)
4. **Prima autentificare și primele 10 minute**
5. **Admin-ul, ecran cu ecran**
6. **Verificarea e-mailurilor de rezervare**
7. **Copii de siguranță (nu sări peste acest capitol)**
8. **Cum schimbi textele, fotografiile, meniurile și culorile**
9. **Probleme frecvente și soluții**
10. **Sfaturi de siguranță**

Cuvinte pe care le vei întâlni:

| Cuvânt | Ce înseamnă, pe scurt |
|---|---|
| Hosting | Firma care îți închiriază un spațiu pe un calculator mereu pornit, unde stă site-ul tău. |
| Domeniu (domain) | Numele site-ului, de exemplu `mytransfers.com`. |
| cPanel | Panoul de control pe care ți-l dă firma de hosting. Arată ca o pagină plină de pictograme. |
| Bază de date (database, MySQL / MariaDB) | Locul în care site-ul păstrează rezervările, textele și setările. O creezi o singură dată în cPanel. |
| File Manager | Unealta din cPanel cu care încarci și vezi fișierele site-ului, ca Explorer/Finder pe calculatorul tău. |
| SMTP | Felul în care site-ul trimite e-mailuri printr-o căsuță reală (Gmail sau e-mailul de la hosting). |
| App Password | O parolă specială, de 16 litere, pe care Gmail o dă doar pentru o aplicație (site-ul tău). |
| Admin | Partea privată a site-ului, la `domeniul-tău/admin/`, de unde gestionezi totul. |

Pachetul pe care îl încarci pe hosting se numește **transport-booking-demo-php-v1.2.1.zip**.

În subsolul fiecărei pagini apare mențiunea „transportbucharest.ro – Licensed demo”. Face parte din licență și trebuie să rămână acolo.
