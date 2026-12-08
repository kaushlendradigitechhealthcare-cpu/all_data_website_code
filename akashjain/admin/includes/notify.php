<?php
/**
 * notify.php
 * Sends the booking confirmation by Email, WhatsApp and SMS - to the patient AND to the admin.
 *
 *  - Email     : uses Admin > Settings > Email Configuration (SMTP) or the server's mail().
 *  - WhatsApp  : Meta WhatsApp Cloud API (free-text, or an approved template - see settings page).
 *  - SMS       : Fast2SMS (DLT route) or MSG91 (Flow API).
 *
 * Every channel is best-effort: a failure is logged in consultations.notify_log and never
 * blocks the booking. Admin > Consultations > View shows the result and has a "Resend" button.
 */

require_once __DIR__ . '/consultation.php';
require_once __DIR__ . '/mailer.php';

/** Small cURL JSON helper. Returns [httpStatus, bodyString]. */
if (!function_exists('notify_http')) {
function notify_http(string $url, array $headers, ?string $body, string $method = 'POST'): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_HTTPHEADER     => $headers,
    ]);
    if ($body !== null) { curl_setopt($ch, CURLOPT_POSTFIELDS, $body); }
    $resp = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($resp === false) { $resp = 'curl error: ' . curl_error($ch); }
    curl_close($ch);
    return [$code, (string) $resp];
}
}

/** Split a comma / newline separated list into clean values. */
function notify_list(string $raw): array
{
    return array_values(array_filter(array_map('trim', preg_split('/[,\n;]+/', $raw))));
}

// -----------------------------------------------------------------
// Message text
// -----------------------------------------------------------------

function notify_patient_text(array $c): string
{
    $s = consult_settings();
    $line = !empty($c['meeting_link'])
        ? 'Join link: ' . $c['meeting_link']
        : (!empty($s['default_meeting_link']) ? 'Join link: ' . $s['default_meeting_link']
            : 'Our team will share the joining details on WhatsApp before your slot.');
    return "Hello {$c['patient_name']}, your online consultation with {$s['doctor_name']} is CONFIRMED.\n"
        . "Booking ID: {$c['booking_ref']}\n"
        . 'Date & time: ' . consult_when($c) . "\n"
        . 'Mode: ' . consult_mode_label($c['consult_mode']) . "\n"
        . 'Fee paid: ' . consult_money((float) $c['amount']) . "\n"
        . $line . "\n- NephroCare";
}

function notify_admin_text(array $c): string
{
    $concern = trim((string) $c['concern']);
    if (mb_strlen($concern) > 160) { $concern = mb_substr($concern, 0, 160) . '...'; }
    return "NEW PAID ONLINE CONSULTATION\n"
        . "Booking ID: {$c['booking_ref']}\n"
        . "Patient: {$c['patient_name']} ({$c['phone']})\n"
        . 'Slot: ' . consult_when($c) . "\n"
        . 'Mode: ' . consult_mode_label($c['consult_mode']) . "\n"
        . 'Paid: ' . consult_money((float) $c['amount']) . "\n"
        . ($concern !== '' ? "Concern: $concern" : '');
}

function notify_patient_email_html(array $c): string
{
    $s = consult_settings();
    $h = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    $join = !empty($c['meeting_link']) ? $c['meeting_link'] : ($s['default_meeting_link'] ?? '');
    $joinHtml = $join !== ''
        ? '<p><a href="' . $h($join) . '" style="background:#008e7e;color:#fff;padding:10px 18px;border-radius:6px;text-decoration:none;">Join consultation</a></p>'
        : '<p>Our team will share the joining details on WhatsApp before your slot.</p>';
    return '<div style="font-family:Arial,sans-serif;max-width:560px;margin:auto;color:#1f2937">'
        . '<h2 style="color:#00366f;margin-bottom:4px">Your online consultation is confirmed</h2>'
        . '<p>Hello ' . $h($c['patient_name']) . ', thank you for booking with <strong>' . $h($s['doctor_name']) . '</strong>. Your payment was received.</p>'
        . '<table cellpadding="8" style="border-collapse:collapse;width:100%;background:#f4f8f8;border-radius:8px">'
        . '<tr><td><strong>Booking ID</strong></td><td>' . $h($c['booking_ref']) . '</td></tr>'
        . '<tr><td><strong>Date &amp; time</strong></td><td>' . $h(consult_when($c)) . '</td></tr>'
        . '<tr><td><strong>Mode</strong></td><td>' . $h(consult_mode_label($c['consult_mode'])) . '</td></tr>'
        . '<tr><td><strong>Fee paid</strong></td><td>' . $h(consult_money((float) $c['amount'])) . '</td></tr>'
        . '<tr><td><strong>Payment ID</strong></td><td>' . $h($c['razorpay_payment_id']) . '</td></tr></table>'
        . $joinHtml
        . '<p style="color:#555">' . $h($s['patient_instructions']) . '</p>'
        . '<p style="color:#888;font-size:12px">NephroCare - Yatharth Hospital, Noida Extension</p></div>';
}

function notify_admin_email_html(array $c): string
{
    $h = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    return '<div style="font-family:Arial,sans-serif;max-width:560px;color:#1f2937">'
        . '<h3>New paid online consultation</h3><table cellpadding="6" style="border-collapse:collapse">'
        . '<tr><td><strong>Booking ID</strong></td><td>' . $h($c['booking_ref']) . '</td></tr>'
        . '<tr><td><strong>Patient</strong></td><td>' . $h($c['patient_name']) . ', ' . $h($c['age']) . ' / ' . $h($c['gender']) . ', ' . $h($c['city']) . '</td></tr>'
        . '<tr><td><strong>Phone</strong></td><td>' . $h($c['phone']) . '</td></tr>'
        . '<tr><td><strong>Email</strong></td><td>' . $h($c['email']) . '</td></tr>'
        . '<tr><td><strong>Slot</strong></td><td>' . $h(consult_when($c)) . '</td></tr>'
        . '<tr><td><strong>Mode</strong></td><td>' . $h(consult_mode_label($c['consult_mode'])) . '</td></tr>'
        . '<tr><td><strong>Paid</strong></td><td>' . $h(consult_money((float) $c['amount'])) . ' (' . $h($c['razorpay_payment_id']) . ')</td></tr>'
        . '<tr><td valign="top"><strong>Concern</strong></td><td>' . nl2br($h($c['concern'])) . '</td></tr></table>'
        . '<p><a href="' . $h(ADMIN_URL) . 'consultations/view.php?id=' . (int) $c['id'] . '">Open in admin panel</a></p></div>';
}

// -----------------------------------------------------------------
// Channels  (each returns [bool ok, string detail])
// -----------------------------------------------------------------

function notify_send_whatsapp(string $toPhone, string $text, string $template = '', array $params = []): array
{
    $s = consult_settings();
    if ($s['wa_enabled'] !== '1') { return [false, 'WhatsApp disabled']; }
    if ($s['wa_phone_number_id'] === '' || $s['wa_access_token'] === '') { return [false, 'WhatsApp API not configured']; }
    $to = consult_normalize_phone($toPhone);
    if ($to === '') { return [false, 'no phone']; }

    if ($template !== '') {
        $payload = [
            'messaging_product' => 'whatsapp',
            'to'                => $to,
            'type'              => 'template',
            'template'          => [
                'name'       => $template,
                'language'   => ['code' => $s['wa_template_lang'] ?: 'en'],
                'components' => [[
                    'type'       => 'body',
                    'parameters' => array_map(static fn($p) => ['type' => 'text', 'text' => (string) $p], $params),
                ]],
            ],
        ];
    } else {
        // Free-text messages are only delivered inside WhatsApp's 24-hour customer window.
        $payload = ['messaging_product' => 'whatsapp', 'to' => $to, 'type' => 'text', 'text' => ['body' => $text, 'preview_url' => true]];
    }
    [$code, $body] = notify_http(
        'https://graph.facebook.com/v20.0/' . rawurlencode($s['wa_phone_number_id']) . '/messages',
        ['Authorization: Bearer ' . $s['wa_access_token'], 'Content-Type: application/json'],
        json_encode($payload)
    );
    return [$code >= 200 && $code < 300, "HTTP $code " . mb_substr($body, 0, 180)];
}

function notify_send_sms(string $toPhone, string $kind, array $vars): array
{
    $s = consult_settings();
    if ($s['sms_enabled'] !== '1') { return [false, 'SMS disabled']; }
    if ($s['sms_api_key'] === '') { return [false, 'SMS API key missing']; }
    $templateId = $kind === 'admin' ? $s['sms_template_admin'] : $s['sms_template_patient'];
    if ($templateId === '') { return [false, "SMS template ($kind) missing"]; }
    $to = consult_normalize_phone($toPhone);
    if ($to === '') { return [false, 'no phone']; }

    if ($s['sms_provider'] === 'msg91') {
        $recipient = ['mobiles' => $to] + $vars;           // ##name## ##ref## ##date## ##time## ##mode## ##phone##
        [$code, $body] = notify_http(
            'https://control.msg91.com/api/v5/flow/',
            ['authkey: ' . $s['sms_api_key'], 'Content-Type: application/json', 'accept: application/json'],
            json_encode(['template_id' => $templateId, 'short_url' => '0', 'recipients' => [$recipient]])
        );
    } else { // fast2sms, DLT route
        $ten = substr($to, -10);
        $order = $kind === 'admin' ? ['name', 'phone', 'date', 'time', 'ref'] : ['name', 'ref', 'date', 'time', 'mode'];
        $values = implode('|', array_map(static fn($k) => (string) ($vars[$k] ?? ''), $order));
        [$code, $body] = notify_http(
            'https://www.fast2sms.com/dev/bulkV2',
            ['authorization: ' . $s['sms_api_key'], 'Content-Type: application/json'],
            json_encode([
                'route'            => 'dlt',
                'sender_id'        => $s['sms_sender_id'],
                'message'          => $templateId,
                'variables_values' => $values,
                'numbers'          => $ten,
                'flash'            => 0,
            ])
        );
    }
    $ok = $code >= 200 && $code < 300 && stripos($body, '"return":false') === false && stripos($body, '"type":"error"') === false;
    return [$ok, "HTTP $code " . mb_substr($body, 0, 180)];
}

// -----------------------------------------------------------------
// Orchestrator
// -----------------------------------------------------------------

/**
 * Send all confirmations for a paid booking. Safe to call more than once
 * ($force = true is used by the admin "Resend" button; otherwise it only
 * sends once per booking).
 *
 * @return array<string,array{ok:bool,detail:string}>  keyed like "patient_email"
 */
function consult_send_notifications(int $id, bool $force = false): array
{
    $c = consult_get($id);
    if (!$c || $c['payment_status'] !== 'paid') { return []; }
    if (!$force && !empty($c['notified_at'])) { return json_decode((string) $c['notify_log'], true) ?: []; }

    // Claim the send so a double callback (browser + webhook) cannot message twice.
    if (!$force) {
        $claim = db()->prepare('UPDATE consultations SET notified_at = :n WHERE id = :id AND notified_at IS NULL');
        $claim->execute(['n' => date('Y-m-d H:i:s'), 'id' => $id]);
        if ($claim->rowCount() !== 1) { return []; }
    }

    $s = consult_settings();
    $log = [];
    $rec = static function (string $key, array $r) use (&$log) { $log[$key] = ['ok' => (bool) $r[0], 'detail' => (string) $r[1]]; };

    $pText = notify_patient_text($c);
    $aText = notify_admin_text($c);
    $date = date('d M Y', strtotime($c['preferred_date']));
    $vars = [
        'name' => $c['patient_name'], 'ref' => $c['booking_ref'], 'date' => $date,
        'time' => $c['preferred_time'], 'mode' => consult_mode_label($c['consult_mode']), 'phone' => $c['phone'],
    ];

    // ---- Email -------------------------------------------------
    if ($s['email_enabled'] === '1') {
        try {
            $ok = send_smtp_email($c['email'], 'Your online consultation is confirmed - ' . $c['booking_ref'], notify_patient_email_html($c));
            $rec('patient_email', [$ok, $ok ? 'sent' : 'failed (see server error log)']);
        } catch (Throwable $e) { $rec('patient_email', [false, $e->getMessage()]); }
        foreach (notify_list($s['admin_email']) as $i => $adminMail) {
            try {
                $ok = send_smtp_email($adminMail, 'New paid online consultation - ' . $c['booking_ref'], notify_admin_email_html($c));
                $rec('admin_email' . ($i ? '_' . ($i + 1) : ''), [$ok, $ok ? 'sent to ' . $adminMail : 'failed: ' . $adminMail]);
            } catch (Throwable $e) { $rec('admin_email_' . ($i + 1), [false, $e->getMessage()]); }
        }
    }

    // ---- WhatsApp ----------------------------------------------
    if ($s['wa_enabled'] === '1') {
        $rec('patient_whatsapp', notify_send_whatsapp(
            $c['phone'], $pText, $s['wa_template_patient'],
            [$c['patient_name'], $c['booking_ref'], $date, $c['preferred_time'], consult_mode_label($c['consult_mode'])]
        ));
        foreach (notify_list($s['admin_whatsapp']) as $i => $num) {
            $rec('admin_whatsapp' . ($i ? '_' . ($i + 1) : ''), notify_send_whatsapp(
                $num, $aText, $s['wa_template_admin'],
                [$c['patient_name'], $c['phone'], $date, $c['preferred_time'], $c['booking_ref']]
            ));
        }
    }

    // ---- SMS ---------------------------------------------------
    if ($s['sms_enabled'] === '1') {
        $rec('patient_sms', notify_send_sms($c['phone'], 'patient', $vars));
        foreach (notify_list($s['admin_sms']) as $i => $num) {
            $rec('admin_sms' . ($i ? '_' . ($i + 1) : ''), notify_send_sms($num, 'admin', $vars));
        }
    }

    $upd = db()->prepare('UPDATE consultations SET notify_log = :l, notified_at = :n WHERE id = :id');
    $upd->execute(['l' => json_encode($log, JSON_UNESCAPED_UNICODE), 'n' => date('Y-m-d H:i:s'), 'id' => $id]);
    return $log;
}
