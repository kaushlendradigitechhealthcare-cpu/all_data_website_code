<?php
/**
 * AJAX: step 2. Razorpay calls the browser's success handler; the browser posts
 * order id / payment id / signature here. We verify the signature on the server,
 * then (and only then) confirm the booking and send Email + WhatsApp + SMS.
 */
require_once __DIR__ . '/admin/includes/consultation.php';
require_once __DIR__ . '/admin/includes/notify.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function out(int $code, array $data): void { http_response_code($code); echo json_encode($data); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { out(405, ['ok' => false, 'error' => 'Invalid request.']); }

try {
    $orderId   = clean_input($_POST['razorpay_order_id'] ?? '');
    $paymentId = clean_input($_POST['razorpay_payment_id'] ?? '');
    $signature = clean_input($_POST['razorpay_signature'] ?? '');

    $c = $orderId !== '' ? consult_get_by_order($orderId) : null;
    if (!$c) { out(404, ['ok' => false, 'error' => 'Booking not found.']); }

    if (!razorpay_signature_valid($orderId, $paymentId, $signature)) {
        error_log('consultation-verify.php: bad signature for ' . $c['booking_ref']);
        out(400, ['ok' => false, 'error' => 'Payment could not be verified. If money was deducted, it will be refunded or the booking confirmed shortly - please contact us with ID ' . $c['booking_ref'] . '.']);
    }

    $changed = consult_mark_paid((int) $c['id'], $orderId, $paymentId, $signature);
    if ($changed) {
        // Rare: the 15-minute hold expired and another patient took the slot -> flag for admin.
        if (consult_slot_taken($c['preferred_date'], $c['preferred_time'], (int) $c['id'])) {
            db()->prepare('UPDATE consultations SET admin_notes = :n WHERE id = :id')->execute([
                'n' => 'SLOT CONFLICT: another booking exists for this slot. Please contact the patient to reschedule.',
                'id' => $c['id'],
            ]);
        }
        consult_send_notifications((int) $c['id']);
    }
    out(200, ['ok' => true, 'redirect' => 'consultation-success.php?ref=' . rawurlencode($c['booking_ref']) . '&t=' . rawurlencode($c['access_token'])]);
} catch (Throwable $e) {
    error_log('consultation-verify.php: ' . $e->getMessage());
    out(500, ['ok' => false, 'error' => 'Something went wrong while confirming. Please contact us - your payment is safe.']);
}
