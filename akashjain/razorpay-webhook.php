<?php
/**
 * Optional safety net. In Razorpay Dashboard > Settings > Webhooks add:
 *   URL    : https://YOUR-DOMAIN/razorpay-webhook.php
 *   Events : payment.captured, order.paid
 *   Secret : the same value you save in Admin > Settings > Online Consultation
 * If a patient pays but closes the browser before the confirmation page,
 * this still confirms the booking and sends the messages.
 */
require_once __DIR__ . '/admin/includes/consultation.php';
require_once __DIR__ . '/admin/includes/notify.php';

$raw = file_get_contents('php://input');
$secret = consult_settings()['razorpay_webhook_secret'];
$sig = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

if ($secret === '' || !hash_equals(hash_hmac('sha256', (string) $raw, $secret), $sig)) {
    http_response_code(400);
    echo 'invalid signature';
    exit;
}

try {
    $event = json_decode((string) $raw, true) ?: [];
    $type = $event['event'] ?? '';
    if (in_array($type, ['payment.captured', 'order.paid'], true)) {
        $pay = $event['payload']['payment']['entity'] ?? [];
        $orderId = $pay['order_id'] ?? ($event['payload']['order']['entity']['id'] ?? '');
        $paymentId = $pay['id'] ?? '';
        $c = $orderId !== '' ? consult_get_by_order($orderId) : null;
        // the paid amount must match what we asked for
        if ($c && $paymentId !== '' && (int) ($pay['amount'] ?? 0) === (int) round(((float) $c['amount']) * 100)) {
            if (consult_mark_paid((int) $c['id'], $orderId, $paymentId, 'webhook')) {
                consult_send_notifications((int) $c['id']);
            }
        }
    }
    http_response_code(200);
    echo 'ok';
} catch (Throwable $e) {
    error_log('razorpay-webhook.php: ' . $e->getMessage());
    http_response_code(500);
    echo 'error';
}
