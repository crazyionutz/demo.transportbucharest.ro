<?php
declare(strict_types=1);

/**
 * Minimal mail sender written for this demo (no third-party library).
 * Sends ONLY simple plain-text messages: Content-Type text/plain; charset=UTF-8.
 * No HTML, no images, no attachments, no multipart, no editable templates.
 * Transports: "smtp" (SSL on 465 or STARTTLS on 587, AUTH LOGIN) or "phpmail".
 * Returns [bool ok, string message]. The message never contains the password.
 */
function smtp_config(): array
{
    return [
        'transport'  => setting('mail_transport', 'phpmail'),
        'host'       => setting('smtp_host'),
        'port'       => (int)setting('smtp_port', '587'),
        'secure'     => setting('smtp_secure', 'tls'), // tls (STARTTLS) | ssl | none
        'user'       => setting('smtp_user'),
        'pass'       => secret_decrypt(setting('smtp_pass')),
        'from_email' => setting('mail_from', setting('company_email')),
        'from_name'  => setting('company_name', 'Transport'),
    ];
}

function mime_header(string $s): string
{
    return preg_match('/[^\x20-\x7e]/', $s) ? '=?UTF-8?B?' . base64_encode($s) . '?=' : $s;
}

function send_mail(string $to, string $subject, string $body, string $replyTo = '', ?array $cfg = null, array $extraHeaders = []): array
{
    // v1.4 demo: no real outbound e-mail. Everything goes to the simulated outbox,
    // except the owner's own SMTP test (Admin → E-mail (SMTP) → Send test).
    if (DEMO_MODE && empty($GLOBALS['demo_real_mail_ok']) && function_exists('flow_simulate_mail')) {
        return flow_simulate_mail($to, $subject, $body);
    }
    $cfg = $cfg ?? smtp_config();
    if (DEMO_MODE && function_exists('demo_mail_allowed') && !demo_mail_allowed($to)) {
        demo_log_blocked_mail($to, $subject);
        return [true, 'Not sent: this demo only delivers e-mail to the owner admin address. The attempt was logged.'];
    }
    foreach ([$to, $replyTo, $cfg['from_email']] as $addr) {
        if ($addr !== '' && !valid_email($addr)) { return [false, 'Invalid e-mail address: ' . $addr]; }
    }
    if ($cfg['from_email'] === '') { return [false, 'No sender address. Set it in Admin → E-mail (SMTP).']; }
    $subject = str_replace(["\r", "\n"], ' ', $subject);
    $fromName = str_replace(["\r", "\n", '"'], ' ', $cfg['from_name']);
    // Force a single plain-text part. Strip any accidental markup; never add HTML or images.
    $body = html_entity_decode(strip_tags($body), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $body = str_replace(["\r\n", "\r"], "\n", $body);
    $domain = substr(strrchr($cfg['from_email'], '@') ?: '@localhost', 1);
    $headers = [
        'Date: ' . date('r'),
        'From: ' . mime_header($fromName) . ' <' . $cfg['from_email'] . '>',
        'Message-ID: <' . bin2hex(random_bytes(12)) . '@' . $domain . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
    ];
    if ($replyTo !== '') { $headers[] = 'Reply-To: ' . $replyTo; }
    foreach ($extraHeaders as $hn => $hv) {
        $hn = preg_replace('/[^A-Za-z0-9-]/', '', (string)$hn);
        $hv = str_replace(["\r", "\n"], ' ', (string)$hv);
        if ($hn !== '' && $hv !== '') { $headers[] = $hn . ': ' . $hv; }
    }
    $encodedBody = rtrim(chunk_split(base64_encode($body), 76, "\r\n"));

    if ($cfg['transport'] !== 'smtp') {
        $ok = @mail($to, mime_header($subject), $encodedBody, implode("\r\n", $headers), '-f' . $cfg['from_email']);
        return [$ok, $ok ? 'Sent with the hosting mail function.' : 'The hosting mail() function failed. Configure SMTP instead.'];
    }
    $all = "To: $to\r\nSubject: " . mime_header($subject) . "\r\n" . implode("\r\n", $headers) . "\r\n\r\n" . $encodedBody;
    return smtp_send($cfg, $to, $all);
}

function smtp_send(array $cfg, string $to, string $data): array
{
    if ($cfg['host'] === '') { return [false, 'SMTP server is empty.']; }
    $remote = ($cfg['secure'] === 'ssl' ? 'ssl://' : 'tcp://') . $cfg['host'] . ':' . $cfg['port'];
    $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'SNI_enabled' => true, 'peer_name' => $cfg['host']]]);
    $fp = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) { return [false, "Cannot connect to {$cfg['host']}:{$cfg['port']} ($errstr)."]; }
    stream_set_timeout($fp, 20);
    $read = function () use ($fp): array {
        $text = '';
        while (($line = fgets($fp, 1024)) !== false) {
            $text .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') { break; }
        }
        return [(int)substr($text, 0, 3), trim($text)];
    };
    $cmd = function (string $c, array $okCodes, string $label = '') use ($fp, $read): array {
        fwrite($fp, $c . "\r\n");
        [$code, $text] = $read();
        if (!in_array($code, $okCodes, true)) { throw new RuntimeException(($label ?: strtok($c, ' ')) . ' failed: ' . $code . ' ' . substr($text, 0, 200)); }
        return [$code, $text];
    };
    try {
        [$code, $text] = $read();
        if ($code !== 220) { throw new RuntimeException('Server greeting: ' . $text); }
        $helo = preg_replace('/[^a-z0-9.\-]/i', '', $_SERVER['SERVER_NAME'] ?? 'localhost') ?: 'localhost';
        [, $ehlo] = $cmd("EHLO $helo", [250]);
        if ($cfg['secure'] === 'tls') {
            $cmd('STARTTLS', [220]);
            if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT') ? STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT : 0))) {
                throw new RuntimeException('STARTTLS negotiation failed.');
            }
            [, $ehlo] = $cmd("EHLO $helo", [250]);
        }
        if ($cfg['user'] !== '') {
            $cmd('AUTH LOGIN', [334]);
            $cmd(base64_encode($cfg['user']), [334], 'AUTH (user name)');
            $cmd(base64_encode($cfg['pass']), [235], 'AUTH (password)');
        }
        $cmd('MAIL FROM:<' . $cfg['from_email'] . '>', [250]);
        $cmd('RCPT TO:<' . $to . '>', [250, 251]);
        $cmd('DATA', [354]);
        $data = preg_replace('/^\./m', '..', $data); // dot-stuffing
        $cmd($data . "\r\n.", [250], 'Sending message');
        $cmd('QUIT', [221, 250]);
        fclose($fp);
        return [true, 'Sent through SMTP server ' . $cfg['host'] . '.'];
    } catch (Throwable $ex) {
        @fclose($fp);
        return [false, $ex->getMessage()];
    }
}

/** Notify the operator (company e-mail or "notify_email" setting). */
function notify_operator(string $subject, string $body, string $replyTo = ''): array
{
    $to = setting('notify_email', setting('company_email'));
    if (!valid_email($to)) { return [false, 'No operator e-mail configured.']; }
    return send_mail($to, $subject, $body, $replyTo);
}

/** Hard-coded plain-text e-mails. Wording is fixed; there is no template editor. */

function mail_booking_to_operator(string $ref, array $d): array
{
    $type = ($d['trip_type'] ?? '') === 'return' ? 'Return trip' : 'One way';
    $body = "New booking request $ref\n\n"
        . "Name: {$d['name']}\nE-mail: {$d['email']}\nPhone: {$d['phone']}\n\n"
        . "Trip: $type\nFrom: {$d['pickup']}\nTo: {$d['dropoff']}\n"
        . "Date / time: {$d['pickup_date']} {$d['pickup_time']}\n"
        . (($d['trip_type'] ?? '') === 'return' ? "Return: {$d['return_date']} {$d['return_time']}\n" : '')
        . (($d['flight'] ?? '') !== '' ? "Flight: {$d['flight']}\n" : '')
        . "Passengers: {$d['passengers']}, suitcases: {$d['luggage']}\n\nNotes:\n"
        . (($d['notes'] ?? '') !== '' ? $d['notes'] : '-') . "\n\n"
        . 'Open the Admin to manage it: ' . abs_url('') . "admin/\n";
    return notify_operator('New booking request ' . $ref . ' — ' . $d['pickup_date'] . ' ' . $d['pickup_time'], $body, $d['email']);
}

function mail_booking_ack_to_customer(string $ref, array $d): array
{
    $company = setting('company_name');
    $body = "Hello {$d['name']},\n\n"
        . "Thank you for your request. We will confirm the details and the price soon.\n\n"
        . "Reference: $ref\nFrom: {$d['pickup']}\nTo: {$d['dropoff']}\n"
        . "Date / time: {$d['pickup_date']} {$d['pickup_time']}\n\n"
        . "This is not yet a confirmation.\n\n$company\n" . setting('company_phone') . "\n";
    return send_mail($d['email'], "We received your booking request $ref", $body, setting('company_email'));
}

function mail_contact_to_operator(string $name, string $email, string $phone, string $message): array
{
    $body = "Name: $name\nE-mail: $email\nPhone: $phone\n\n$message\n";
    return notify_operator('New contact message from ' . $name, $body, $email);
}

function mail_smtp_test(string $to): array
{
    $dest = setting('notify_email', setting('company_email'));
    $body = "Hello!\n\nIf you can read this, your website can send e-mails.\n"
        . "This is a simple plain-text message (no HTML, no images).\n"
        . "Booking requests will arrive at: $dest\n\n"
        . setting('company_name') . "\n";
    return send_mail($to, 'Test e-mail from your website', $body);
}

function mail_newsletter_test(string $to, string $subject, string $body): array
{
    $text = $body . "\n\n--\nThis is a test send from Admin. Newsletter campaigns to subscribers include an unsubscribe link.\n"
        . setting('company_name') . "\n";
    return send_mail($to, $subject, $text);
}

function mail_newsletter(string $to, string $subject, string $body, string $unsubUrl): array
{
    $company = setting('company_name');
    $text = $body . "\n\n--\nYou received this because you subscribed to the newsletter on $company.\n"
        . "To stop receiving these e-mails, open this link:\n$unsubUrl\n";
    return send_mail($to, $subject, $text, '', null, [
        'List-Unsubscribe' => '<' . $unsubUrl . '>',
    ]);
}
