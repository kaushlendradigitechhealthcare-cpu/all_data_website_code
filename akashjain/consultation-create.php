<?php
/**
 * AJAX: step 1 of "pay first, then book".
 * Validates the form, reserves the slot for 15 minutes (status pending_payment),
 * creates a Razorpay order and returns what the checkout popup needs.
 * The booking only becomes CONFIRMED in consultation-verify.php after payment.
 */
require_once __DIR__ . '/admin/includes/consultation.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function out(int $code, array $data): void { http_response_code($code); echo json_encode($data); exit; }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { out(405, ['ok' => false, 'error' => 'Invalid request.']); }

try {
    consult_ensure_tables();
    $s = consult_settings();
    if ($s['enabled'] !== '1') { out(503, ['ok' => false, 'error' => 'Online consultation booking is currently closed.']); }
    if (!consult_razorpay_ready()) { out(503, ['ok' => false, 'error' => 'Online payment is not available right now. Please call us to book.']); }

    // Bot trap: real visitors never fill this hidden field.
    if (trim((string) ($_POST['website'] ?? '')) !== '') { out(200, ['ok' => false, 'error' => 'Request rejected.']); }

    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $rl = db()->prepare('SELECT COUNT(*) c FROM consultations WHERE ip_address = :ip AND created_at > :t');
    $rl->execute(['ip' => $ip, 't' => date('Y-m-d H:i:s', time() - 600)]);
    if ((int) $rl->fetch()['c'] >= 6) { out(429, ['ok' => false, 'error' => 'Too many attempts. Please wait a few minutes and try again.']); }

    $name    = mb_substr(clean_input($_POST['patient_name'] ?? ''), 0, 150);
    $phone   = clean_input($_POST['phone'] ?? '');
    $email   = mb_substr(clean_input($_POST['email'] ?? ''), 0, 150);
    $age     = (int) ($_POST['age'] ?? 0);
    $gender  = clean_input($_POST['gender'] ?? '');
    $city    = mb_substr(clean_input($_POST['city'] ?? ''), 0, 100);
    $mode    = clean_input($_POST['consult_mode'] ?? 'video');
    $date    = preg_replace('/[^0-9-]/', '', (string) ($_POST['preferred_date'] ?? ''));
    $time    = clean_input($_POST['preferred_time'] ?? '');
    $concern = mb_substr(clean_input($_POST['concern'] ?? ''), 0, 2000);

    $err = null;
    if (mb_strlen($name) < 2)                              { $err = 'Please enter the patient name.'; }
    elseif (!consult_valid_phone($phone))                  { $err = 'Please enter a valid mobile number.'; }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))    { $err = 'Please enter a valid email address.'; }
    elseif ($age < 0 || $age > 120)                        { $err = 'Please enter a valid age.'; }
    elseif (!array_key_exists($mode, consult_modes()))     { $err = 'Please choose how you want to consult.'; }
    elseif (!consult_day_allowed($date))                   { $err = 'The doctor is not available on the selected date.'; }
    elseif (!in_array($time, consult_slot_list(), true))   { $err = 'Please choose a time slot.'; }
    elseif (mb_strlen($concern) < 5)                       { $err = 'Please briefly describe your health concern.'; }
    elseif (empty($_POST['consent']))                      { $err = 'Please accept the terms to continue.'; }
    if ($err) { out(422, ['ok' => false, 'error' => $err]); }
    if (!in_array($gender, ['Male', 'Female', 'Other', ''], true)) { $gender = ''; }

    $minTs = time() + ((int) $s['min_lead_hours']) * 3600;
    if (strtotime($date . ' ' . $time) < $minTs) {
        out(409, ['ok' => false, 'error' => 'That slot is too close to the current time. Please pick a later slot.', 'refresh_slots' => true]);
    }

    // Lock so two people cannot grab the same slot at the same moment.
    $lockName = 'consult_slot_' . md5($date . $time);
    $lk = db()->prepare('SELECT GET_LOCK(:n, 5) l');
    $lk->execute(['n' => $lockName]);
    if ((int) $lk->fetch()['l'] !== 1) { out(503, ['ok' => false, 'error' => 'Server is busy, please try again.']); }

    $taken = false;
    $id = 0;
    $fee = consult_fee();
    try {
        // A patient retrying after closing the payment popup should not be blocked by their own unpaid hold.
        db()->prepare("UPDATE consultations SET booking_status='cancelled', payment_status='failed'
                        WHERE booking_status='pending_payment' AND payment_status='pending'
                          AND phone = :p AND preferred_date = :d AND preferred_time = :t")
            ->execute(['p' => $phone, 'd' => $date, 't' => $time]);
        $taken = consult_slot_taken($date, $time);
        if (!$taken) {
        $ref = consult_generate_ref();
        $token = bin2hex(random_bytes(16));
        $ins = db()->prepare(
            "INSERT INTO consultations
             (booking_ref, access_token, patient_name, phone, email, age, gender, city, consult_mode, concern,
              preferred_date, preferred_time, amount, currency, payment_status, booking_status, ip_address, created_at)
             VALUES (:ref,:tok,:name,:phone,:email,:age,:gender,:city,:mode,:concern,:d,:t,:amt,'INR','pending','pending_payment',:ip,:now)"
        );
        $ins->execute([
            'ref' => $ref, 'tok' => $token, 'name' => $name, 'phone' => $phone, 'email' => $email,
            'age' => $age ?: null, 'gender' => $gender, 'city' => $city, 'mode' => $mode, 'concern' => $concern,
            'd' => $date, 't' => $time, 'amt' => $fee, 'ip' => $ip, 'now' => date('Y-m-d H:i:s'),
        ]);
        $id = (int) db()->lastInsertId();
        }
    } finally {
        db()->prepare('SELECT RELEASE_LOCK(:n)')->execute(['n' => $lockName]);
    }
    if ($taken) {
        out(409, ['ok' => false, 'error' => 'Sorry, that slot has just been booked. Please choose another.', 'refresh_slots' => true]);
    }

    [$code, $order] = razorpay_api('POST', 'orders', [
        'amount'   => (int) round($fee * 100),
        'currency' => 'INR',
        'receipt'  => $ref,
        'notes'    => ['booking_ref' => $ref, 'patient' => $name, 'slot' => $date . ' ' . $time],
    ]);
    if ($code < 200 || $code >= 300 || empty($order['id'])) {
        error_log('consultation-create.php: Razorpay order failed HTTP ' . $code . ' ' . json_encode($order));
        db()->prepare("UPDATE consultations SET payment_status='failed', booking_status='cancelled' WHERE id = :id")->execute(['id' => $id]);
        out(502, ['ok' => false, 'error' => 'Could not start the payment. Please try again in a moment.']);
    }
    db()->prepare('UPDATE consultations SET razorpay_order_id = :o WHERE id = :id')->execute(['o' => $order['id'], 'id' => $id]);

    out(200, [
        'ok'       => true,
        'key'      => $s['razorpay_key_id'],
        'order_id' => $order['id'],
        'amount'   => (int) $order['amount'],
        'currency' => 'INR',
        'ref'      => $ref,
        'name'     => $name,
        'email'    => $email,
        'contact'  => consult_normalize_phone($phone),
        'doctor'   => $s['doctor_name'],
    ]);
} catch (Throwable $e) {
    error_log('consultation-create.php: ' . $e->getMessage());
    out(500, ['ok' => false, 'error' => 'Something went wrong. Please try again.']);
}
