<?php
/**
 * consultation.php
 * Shared logic for the paid Online Consultation booking:
 *   - table creation (auto, so no manual SQL import is strictly required)
 *   - settings with defaults
 *   - slot availability
 *   - Razorpay order creation + signature verification
 *   - marking a booking paid / confirmed
 *
 * Notifications (mail / WhatsApp / SMS) live in notify.php.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/functions.php';

const CONSULT_PENDING_HOLD_MINUTES = 15; // an unpaid booking holds its slot this long
if (!defined('RAZORPAY_API_BASE')) { define('RAZORPAY_API_BASE', 'https://api.razorpay.com/v1/'); }

/** Create the consultations table if it does not exist yet. */
function consult_ensure_tables(): void
{
    static $done = false;
    if ($done) { return; }
    db()->exec("CREATE TABLE IF NOT EXISTS `consultations` (
        `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
        `booking_ref` varchar(24) NOT NULL,
        `access_token` varchar(64) NOT NULL,
        `patient_name` varchar(150) NOT NULL,
        `phone` varchar(30) NOT NULL,
        `email` varchar(150) NOT NULL,
        `age` smallint(5) UNSIGNED DEFAULT NULL,
        `gender` varchar(20) DEFAULT NULL,
        `city` varchar(100) DEFAULT NULL,
        `consult_mode` varchar(30) NOT NULL DEFAULT 'video',
        `concern` text DEFAULT NULL,
        `preferred_date` date NOT NULL,
        `preferred_time` varchar(20) NOT NULL,
        `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
        `currency` varchar(5) NOT NULL DEFAULT 'INR',
        `payment_status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
        `booking_status` enum('pending_payment','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending_payment',
        `razorpay_order_id` varchar(64) DEFAULT NULL,
        `razorpay_payment_id` varchar(64) DEFAULT NULL,
        `razorpay_signature` varchar(128) DEFAULT NULL,
        `meeting_link` varchar(500) DEFAULT NULL,
        `admin_notes` text DEFAULT NULL,
        `notify_log` text DEFAULT NULL,
        `notified_at` datetime DEFAULT NULL,
        `ip_address` varchar(45) DEFAULT NULL,
        `created_at` datetime NOT NULL,
        `paid_at` datetime DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `booking_ref` (`booking_ref`),
        KEY `razorpay_order_id` (`razorpay_order_id`),
        KEY `slot_lookup` (`preferred_date`,`preferred_time`),
        KEY `payment_status` (`payment_status`),
        KEY `created_at` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    $done = true;
}

/** All consultation settings, with sensible defaults filled in. */
function consult_settings(): array
{
    static $cache = null;
    if ($cache !== null) { return $cache; }
    $defaults = [
        'enabled'              => '1',
        'doctor_name'          => 'Dr. Akash Jain',
        'fee'                  => '500',
        'duration_minutes'     => '20',
        'time_slots'           => '10:00 AM, 11:00 AM, 12:00 PM, 02:00 PM, 03:00 PM, 04:00 PM, 05:00 PM',
        'available_days'       => '1,2,3,4,5,6',          // 1 = Monday ... 7 = Sunday
        'advance_days'         => '14',
        'min_lead_hours'       => '2',
        'default_meeting_link' => '',
        'patient_instructions' => 'Keep your previous reports and current medicines handy. Please be online 5 minutes before your slot.',
        'razorpay_key_id'      => '',
        'razorpay_key_secret'  => '',
        'razorpay_webhook_secret' => '',
        'admin_email'          => '',
        'admin_whatsapp'       => '',
        'admin_sms'            => '',
        'email_enabled'        => '1',
        'wa_enabled'           => '0',
        'wa_phone_number_id'   => '',
        'wa_access_token'      => '',
        'wa_template_patient'  => '',
        'wa_template_admin'    => '',
        'wa_template_lang'     => 'en',
        'sms_enabled'          => '0',
        'sms_provider'         => 'fast2sms',
        'sms_api_key'          => '',
        'sms_sender_id'        => '',
        'sms_template_patient' => '',
        'sms_template_admin'   => '',
    ];
    try {
        $saved = get_settings_group('consultation');
    } catch (Throwable $e) {
        $saved = [];
    }
    foreach ($saved as $k => $v) {
        if ($v !== null && $v !== '') { $defaults[$k] = $v; }
        elseif (array_key_exists($k, $defaults) && $v === '') { $defaults[$k] = in_array($k, ['enabled', 'email_enabled', 'wa_enabled', 'sms_enabled'], true) ? '0' : ''; }
    }
    // Admin contact fallbacks to the existing Contact Settings
    $contact = [];
    try { $contact = get_settings_group('contact'); } catch (Throwable $e) {}
    if ($defaults['admin_email'] === '' && !empty($contact['contact_email'])) {
        $defaults['admin_email'] = $contact['contact_email'];
    }
    if ($defaults['admin_whatsapp'] === '' && !empty($contact['whatsapp_number'])) {
        $defaults['admin_whatsapp'] = ($contact['whatsapp_country_code'] ?? '91') . $contact['whatsapp_number'];
    }
    return $cache = $defaults;
}

function consult_fee(): float
{
    return max(1.0, round((float) consult_settings()['fee'], 2));
}

function consult_razorpay_ready(): bool
{
    $s = consult_settings();
    return $s['razorpay_key_id'] !== '' && $s['razorpay_key_secret'] !== '';
}

/** Human labels for consultation modes. */
function consult_modes(): array
{
    return [
        'video'    => 'Video call (Google Meet / Zoom)',
        'phone'    => 'Phone call',
        'whatsapp' => 'WhatsApp video call',
    ];
}

/** Normalise an Indian-style phone number to digits with country code (91 added to 10-digit numbers). */
function consult_normalize_phone(string $phone): string
{
    $d = preg_replace('/\D+/', '', $phone);
    $d = ltrim($d, '0');
    if (strlen($d) === 10) { $d = '91' . $d; }
    return $d;
}

function consult_valid_phone(string $phone): bool
{
    $d = consult_normalize_phone($phone);
    return strlen($d) >= 11 && strlen($d) <= 15;
}

// -----------------------------------------------------------------
// Slots
// -----------------------------------------------------------------

function consult_slot_list(): array
{
    $raw = preg_split('/\s*,\s*/', trim(consult_settings()['time_slots']));
    $slots = [];
    foreach ($raw as $s) {
        $t = strtotime('1970-01-01 ' . $s);
        if ($s !== '' && $t !== false) { $slots[date('h:i A', $t)] = $t; }
    }
    asort($slots);
    return array_keys($slots);
}

function consult_day_allowed(string $date): bool
{
    $ts = strtotime($date . ' 00:00:00');
    if ($ts === false || date('Y-m-d', $ts) !== $date) { return false; }
    $s = consult_settings();
    $days = array_map('intval', array_filter(explode(',', $s['available_days']), 'strlen'));
    if (!in_array((int) date('N', $ts), $days, true)) { return false; }
    $today = strtotime(date('Y-m-d') . ' 00:00:00');
    $max = $today + ((int) $s['advance_days']) * 86400;
    return $ts >= $today && $ts <= $max;
}

function consult_slot_taken(string $date, string $time, ?int $excludeId = null): bool
{
    consult_ensure_tables();
    $cutoff = date('Y-m-d H:i:s', time() - CONSULT_PENDING_HOLD_MINUTES * 60);
    $sql = "SELECT COUNT(*) c FROM consultations
            WHERE preferred_date = :d AND preferred_time = :t
              AND ( booking_status IN ('confirmed','completed')
                    OR (booking_status = 'pending_payment' AND created_at > :cut) )";
    $params = ['d' => $date, 't' => $time, 'cut' => $cutoff];
    if ($excludeId !== null) { $sql .= ' AND id <> :id'; $params['id'] = $excludeId; }
    $st = db()->prepare($sql);
    $st->execute($params);
    return (int) $st->fetch()['c'] > 0;
}

/** @return array<int,array{time:string,available:bool}> */
function consult_slots_for_date(string $date): array
{
    if (!consult_day_allowed($date)) { return []; }
    $s = consult_settings();
    $minTs = time() + ((int) $s['min_lead_hours']) * 3600;
    $out = [];
    foreach (consult_slot_list() as $slot) {
        $slotTs = strtotime($date . ' ' . $slot);
        $ok = $slotTs >= $minTs && !consult_slot_taken($date, $slot);
        $out[] = ['time' => $slot, 'available' => $ok];
    }
    return $out;
}

// -----------------------------------------------------------------
// Bookings
// -----------------------------------------------------------------

function consult_generate_ref(): string
{
    do {
        $ref = 'OC' . date('ymd') . strtoupper(substr(bin2hex(random_bytes(4)), 0, 5));
        $st = db()->prepare('SELECT COUNT(*) c FROM consultations WHERE booking_ref = :r');
        $st->execute(['r' => $ref]);
    } while ((int) $st->fetch()['c'] > 0);
    return $ref;
}

function consult_get(int $id): ?array
{
    consult_ensure_tables();
    $st = db()->prepare('SELECT * FROM consultations WHERE id = :id');
    $st->execute(['id' => $id]);
    return $st->fetch() ?: null;
}

function consult_get_by_ref(string $ref): ?array
{
    consult_ensure_tables();
    $st = db()->prepare('SELECT * FROM consultations WHERE booking_ref = :r');
    $st->execute(['r' => $ref]);
    return $st->fetch() ?: null;
}

function consult_get_by_order(string $orderId): ?array
{
    consult_ensure_tables();
    $st = db()->prepare('SELECT * FROM consultations WHERE razorpay_order_id = :o');
    $st->execute(['o' => $orderId]);
    return $st->fetch() ?: null;
}

// -----------------------------------------------------------------
// Razorpay
// -----------------------------------------------------------------

/**
 * Call the Razorpay REST API. Returns [httpStatus, decodedBody|null].
 */
function razorpay_api(string $method, string $path, ?array $payload = null): array
{
    $s = consult_settings();
    $ch = curl_init(RAZORPAY_API_BASE . ltrim($path, '/'));
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_USERPWD        => $s['razorpay_key_id'] . ':' . $s['razorpay_key_secret'],
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    ]);
    if ($payload !== null) { curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload)); }
    $body = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($body === false) { error_log('razorpay_api curl error: ' . curl_error($ch)); }
    curl_close($ch);
    return [$code, is_string($body) ? json_decode($body, true) : null];
}

/** Check Razorpay's checkout signature: HMAC_SHA256(order_id|payment_id, key_secret). */
function razorpay_signature_valid(string $orderId, string $paymentId, string $signature): bool
{
    $secret = consult_settings()['razorpay_key_secret'];
    if ($secret === '' || $orderId === '' || $paymentId === '' || $signature === '') { return false; }
    $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);
    return hash_equals($expected, $signature);
}

/**
 * Mark a booking paid + confirmed (idempotent). Returns true when THIS call did
 * the transition (so the caller knows to send notifications), false when it was
 * already paid.
 */
function consult_mark_paid(int $id, string $orderId, string $paymentId, string $signature = ''): bool
{
    consult_ensure_tables();
    $st = db()->prepare(
        "UPDATE consultations
            SET payment_status = 'paid', booking_status = 'confirmed',
                razorpay_payment_id = :p, razorpay_signature = :sig, paid_at = :now
          WHERE id = :id AND razorpay_order_id = :o AND payment_status <> 'paid'"
    );
    $st->execute(['p' => $paymentId, 'sig' => $signature, 'now' => date('Y-m-d H:i:s'), 'id' => $id, 'o' => $orderId]);
    return $st->rowCount() === 1;
}

// -----------------------------------------------------------------
// Display helpers
// -----------------------------------------------------------------

function consult_money(float $amount): string
{
    return '₹' . number_format($amount, ($amount == floor($amount)) ? 0 : 2);
}

function consult_when(array $c): string
{
    return date('D, d M Y', strtotime($c['preferred_date'])) . ' at ' . $c['preferred_time'] . ' (IST)';
}

function consult_mode_label(string $mode): string
{
    return consult_modes()[$mode] ?? ucfirst($mode);
}
