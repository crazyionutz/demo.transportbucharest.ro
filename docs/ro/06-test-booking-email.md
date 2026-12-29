# 6. Verificarea e-mailurilor de rezervare

Fă asta o dată după instalare și din nou ori de câte ori schimbi setările de e-mail.

Toate e-mailurile trimise de această demonstrație sunt **doar text simplu** (Content-Type `text/plain; charset=UTF-8`): fără HTML, fără imagini, fără atașamente. Nu poți edita formularea în Admin — este fixă în program.

1. **Admin → E-mail (SMTP)** → verifică dacă la **Send the test to** (Trimite testul către) apare adresa ta → apasă **Save and send test**.
   - Mesaj verde: e-mailul a plecat de pe site. Verifică inboxul **și folderul Spam**. Dacă este în Spam, marchează-l „Not spam” / „Nu este spam”.
   - Mesaj roșu: citește-l — îți spune ce nu merge (vezi capitolul 9).
2. Deschide site-ul în alt browser sau pe telefon, mergi la **Book now** (Rezervă acum) și trimite o rezervare cu datele tale. Așteaptă cel puțin 3 secunde înainte să trimiți (formularul ignoră roboții care trimit instant).
3. În cel mult un minut ar trebui să primești **două e-mailuri**: „New booking request BK-…” (pentru tine) și „We received your booking request BK-…” (pentru client — aici, tot tu).
4. Deschide **Admin → Bookings**: rezervarea de probă este în listă. Deschide-o și verifică rândul **Operator e-mail: Operator e-mail sent**. Apoi șterge rezervarea de probă.
5. Trimite un mesaj de pe pagina **Contact** și verifică dacă ajunge și el.

> Dacă răspunzi la e-mailul de rezervare, răspunsul merge direct la client (e-mailul are adresa clientului ca „Reply-To”).
