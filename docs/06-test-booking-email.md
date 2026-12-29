# 6. Testing that booking e-mails arrive

Do this once after installing, and again whenever you change e-mail settings.

All e-mails sent by this demo are **plain text only** (Content-Type `text/plain; charset=UTF-8`): no HTML, no images, no attachments. You cannot edit the wording in the Admin — it is fixed in the software.

1. **Admin → E-mail (SMTP)** → check that the box “Send the test to” shows your address → click **Save and send test**.
   - Green message: the e-mail left your website. Check your inbox **and the Spam folder**. If it is in Spam, mark it “Not spam”.
   - Red message: read it — it tells you what is wrong (see chapter 9).
2. Open your website in another browser or on your phone, go to **Book now** and send a booking with your own details. Wait at least 3 seconds before sending (the form ignores robots that send instantly).
3. Within a minute you should get **two e-mails**: “New booking request BK-…” (for you) and “We received your booking request BK-…” (for the customer — here, you).
4. Open **Admin → Bookings**: your test booking is in the list. Open it and check the line **Operator e-mail: Operator e-mail sent**. Then delete the test booking.
5. Send a message from the **Contact** page and check that it arrives too.

> If you reply to the booking e-mail, your reply goes straight to the customer (the e-mail has the customer as “Reply-To”).
