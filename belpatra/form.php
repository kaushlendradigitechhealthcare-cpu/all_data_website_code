<?php
include('include/connect.php');

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    $service = $_POST['service'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contacts (name, email, phone, services, message)
            VALUES ('$name', '$email', '$phone', '$service', '$message')";

    $result = mysqli_query($con, $sql);

    // EMAIL
    $to = 'contact@thebelpatraweddings.com';
    $email_subject = 'New Contact Form Submission';

    $email_message = "Name: $name\n";
    $email_message .= "Email: $email\n";
    $email_message .= "Phone: $phone\n";
    $email_message .= "Subject: $service\n";
    $email_message .= "Message: $message\n";

    $headers = "From: info@example.com\r\n" .
               "Reply-To: $email\r\n" .
               "X-Mailer: PHP/" . phpversion();

    mail($to, $email_subject, $email_message, $headers);

    // SAFE REDIRECT
    header("Location: contact.php?success=1");
    exit;
}
?>