<?php
/**
 * mailer.php
 * Thin wrapper around PHPMailer for sending transactional email (OTP codes, test emails)
 * using the SMTP credentials stored in the settings table ("email" group).
 *
 * Requires PHPMailer. Install with:
 *   composer require phpmailer/phpmailer
 * and make sure vendor/autoload.php is included below (adjust path to your project layout).
 */

/**
 * Send an HTML email via the configured SMTP account.
 * Returns true on success, false on failure (details go to the PHP error log).
 * Safe to call even if `composer install` hasn't been run yet -- it will just
 * log and return false instead of fatally crashing the whole page.
 */
function send_smtp_email(string $toEmail, string $subject, string $htmlBody): bool
{
    $settings = get_settings_group('email');
    $smtpReady = !empty($settings['smtp_host']) && !empty($settings['smtp_username']);
    $fromEmail = $settings['from_email'] ?? '';
    if ($fromEmail === '') { $fromEmail = $settings['smtp_username'] ?? ''; }
    $fromName = ($settings['from_name'] ?? '') !== '' ? $settings['from_name'] : 'Admin Panel';

    // 1) PHPMailer, if composer's vendor folder is present
    $autoload = ADMIN_ROOT . '/../vendor/autoload.php';
    if ($smtpReady && file_exists($autoload)) {
        require_once $autoload;
        if (class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = $settings['smtp_host'];
                $mail->SMTPAuth = true;
                $mail->Username = $settings['smtp_username'];
                $mail->Password = $settings['smtp_password'] ?? '';
                $mail->Port = (int) ($settings['smtp_port'] ?? 587);

                $encryption = $settings['smtp_encryption'] ?? 'tls';
                if ($encryption === 'ssl') {
                    $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
                } elseif ($encryption === 'tls') {
                    $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                } else {
                    $mail->SMTPAutoTLS = false;
                }

                $mail->setFrom($fromEmail, $fromName);
                $mail->addAddress($toEmail);
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body = $htmlBody;
                $mail->AltBody = strip_tags($htmlBody);
                $mail->send();
                return true;
            } catch (\PHPMailer\PHPMailer\Exception $e) {
                error_log('send_smtp_email (PHPMailer) failed: ' . $mail->ErrorInfo);
                // fall through to the built-in sender below
            }
        }
    }

    // 2) Built-in SMTP client (no composer needed)
    if ($smtpReady) {
        $err = '';
        if (smtp_native_send(
            $settings['smtp_host'], (int) ($settings['smtp_port'] ?? 587), $settings['smtp_encryption'] ?? 'tls',
            $settings['smtp_username'], $settings['smtp_password'] ?? '',
            $fromEmail, $fromName, $toEmail, $subject, $htmlBody, $err
        )) {
            return true;
        }
        error_log('send_smtp_email (built-in SMTP) failed: ' . $err);
        return false;
    }

    // 3) Last resort: the server's own mail() (works on most shared hosting)
    if ($fromEmail === '') {
        $host = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
        $fromEmail = 'no-reply@' . $host;
    }
    $headers = "MIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8\r\n"
        . 'From: ' . mb_encode_mimeheader($fromName) . " <$fromEmail>\r\n";
    $ok = @mail($toEmail, mb_encode_mimeheader($subject), $htmlBody, $headers);
    if (!$ok) { error_log('send_smtp_email: SMTP not configured and mail() failed.'); }
    return $ok;
}

/**
 * Minimal SMTP client (AUTH LOGIN, STARTTLS / SSL). Returns true on success;
 * $error receives the failure reason.
 */
function smtp_native_send(string $host, int $port, string $enc, string $user, string $pass,
    string $fromEmail, string $fromName, string $to, string $subject, string $html, string &$error): bool
{
    $error = '';
    $remote = ($enc === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $fp = @stream_socket_client($remote, $errno, $errstr, 15);
    if (!$fp) { $error = "connect: $errstr ($errno)"; return false; }
    stream_set_timeout($fp, 15);

    $read = function () use ($fp): string {
        $data = '';
        while (($line = fgets($fp, 1024)) !== false) {
            $data .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') { break; }
        }
        return $data;
    };
    $cmd = function (string $c, array $ok) use ($fp, $read, &$error): bool {
        fwrite($fp, $c . "\r\n");
        $resp = $read();
        if (!in_array((int) substr($resp, 0, 3), $ok, true)) { $error = trim($resp) ?: 'no response'; return false; }
        return true;
    };

    $greet = $read();
    if ((int) substr($greet, 0, 3) !== 220) { $error = 'greeting: ' . trim($greet); fclose($fp); return false; }
    $ehloHost = $_SERVER['SERVER_NAME'] ?? 'localhost';
    if (!$cmd('EHLO ' . $ehloHost, [250])) { fclose($fp); return false; }

    if ($enc === 'tls') {
        if (!$cmd('STARTTLS', [220])) { fclose($fp); return false; }
        if (!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
            $error = 'STARTTLS handshake failed'; fclose($fp); return false;
        }
        if (!$cmd('EHLO ' . $ehloHost, [250])) { fclose($fp); return false; }
    }
    if ($user !== '') {
        if (!$cmd('AUTH LOGIN', [334]) || !$cmd(base64_encode($user), [334]) || !$cmd(base64_encode($pass), [235])) {
            fclose($fp); return false;
        }
    }
    if (!$cmd('MAIL FROM:<' . $fromEmail . '>', [250]) || !$cmd('RCPT TO:<' . $to . '>', [250, 251]) || !$cmd('DATA', [354])) {
        fclose($fp); return false;
    }

    $boundary = 'b' . bin2hex(random_bytes(8));
    $text = trim(html_entity_decode(strip_tags(preg_replace('/<br\s*\/?>|<\/(p|tr|h[1-6]|div|li)>/i', "\n", $html)), ENT_QUOTES, 'UTF-8'));
    $msg  = 'Date: ' . date('r') . "\r\n"
        . 'From: ' . mb_encode_mimeheader($fromName) . " <$fromEmail>\r\n"
        . "To: <$to>\r\n"
        . 'Subject: ' . mb_encode_mimeheader($subject) . "\r\n"
        . "MIME-Version: 1.0\r\n"
        . "Content-Type: multipart/alternative; boundary=\"$boundary\"\r\n\r\n"
        . "--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($text)) . "\r\n"
        . "--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
        . chunk_split(base64_encode($html)) . "\r\n--$boundary--\r\n";
    fwrite($fp, $msg . "\r\n.\r\n");
    $resp = $read();
    $ok = (int) substr($resp, 0, 3) === 250;
    if (!$ok) { $error = 'DATA: ' . trim($resp); }
    @fwrite($fp, "QUIT\r\n");
    fclose($fp);
    return $ok;
}
