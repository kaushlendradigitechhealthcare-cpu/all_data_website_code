<?php
/**
 * form-process.php
 * Handles the AJAX POST from contact.php's #contactForm (see js/function.js
 * submitForm()). Saves the enquiry into contact_enquiries so it shows up in
 * the admin panel under Contacts. Replies with the plain string "success"
 * on success (that's what function.js checks for), or an error message
 * string otherwise.
 */

require_once __DIR__ . '/admin/includes/config.php';
require_once __DIR__ . '/admin/includes/database.php';
require_once __DIR__ . '/admin/includes/functions.php';

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Invalid request method.';
    exit;
}

$fname = clean_input($_POST['fname'] ?? '');
$lname = clean_input($_POST['lname'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$phone = clean_input($_POST['phone'] ?? '');
$message = clean_input($_POST['message'] ?? '');

$name = trim($fname . ' ' . $lname);

if ($name === '' || $email === '') {
    http_response_code(422);
    echo 'Please fill in your name and email.';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo 'Please enter a valid email address.';
    exit;
}

try {
    $stmt = db()->prepare(
        "INSERT INTO contact_enquiries (name, email, phone, subject, message, status, submitted_at)
         VALUES (:name, :email, :phone, NULL, :message, 'unread', NOW())"
    );
    $stmt->execute([
        'name'    => $name,
        'email'   => $email,
        'phone'   => $phone,
        'message' => $message,
    ]);

    // Best-effort notification email to the address configured in
    // Admin > Settings > Contact. Never fails the form submission if
    // SMTP isn't set up yet (send_smtp_email() fails silently/logs).
    try {
        require_once __DIR__ . '/admin/includes/mailer.php';
        $contactSettings = function_exists('get_settings_group') ? get_settings_group('contact') : [];
        $notifyEmail = $contactSettings['contact_email'] ?? '';
        if ($notifyEmail !== '') {
            $body = '<p><strong>Name:</strong> ' . e($name) . '</p>'
                . '<p><strong>Email:</strong> ' . e($email) . '</p>'
                . '<p><strong>Phone:</strong> ' . e($phone) . '</p>'
                . '<p><strong>Message:</strong><br>' . nl2br(e($message)) . '</p>';
            send_smtp_email($notifyEmail, 'New Contact Enquiry from ' . $name, $body);
        }
    } catch (Throwable $mailError) {
        error_log('form-process.php notification email failed: ' . $mailError->getMessage());
    }

    echo 'success';
} catch (Throwable $e) {
    error_log('form-process.php error: ' . $e->getMessage());
    http_response_code(500);
    echo 'Something went wrong. Please try again later.';
}
