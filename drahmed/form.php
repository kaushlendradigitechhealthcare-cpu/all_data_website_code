<?php
include('include/connection.php');

if (isset($_POST['submit'])) {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $services = $_POST['services'];
    $message     = $_POST['message'];

    // Insert appointment into database
    $sql = "INSERT INTO contacts 
            (name, email, phone, services, message) 
            VALUES 
            ('$name', '$email', '$phone', '$services', '$message')";

    $result = mysqli_query($conn, $sql);

    if ($result) {

        // WhatsApp number
        $whatsappNumber = "919910574411";

        // Appointment message
        $message = "🦷 New Appointment Request\n\n"
                 . "👤 Name: " . $name . "\n"
                 . "📧 Email: " . $email . "\n"
                 . "📱 Phone: " . $phone . "\n"
                 . "🩺 Service: " . $services . "\n"
                 . "📅 Message: " . $message;

        // Encode message properly
        $whatsappURL = "https://wa.me/" . $whatsappNumber . "?text=" . urlencode($message);

        // Redirect to WhatsApp
        header("Location: " . $whatsappURL);
        exit();

    } else {

        echo "Database Error: " . mysqli_error($con);

    }
}
?>