<?php
include('include/connection.php');

if (isset($_POST['submit'])) {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $services = $_POST['service'];
    $message = $_POST['message'];
    $date     = $_POST['date'];

    // Insert appointment into database
    $sql = "INSERT INTO appointment 
            (name, email, phone, services, date ,message) 
            VALUES 
            ('$name', '$email', '$phone', '$services', '$date' , '$message')";

    $result = mysqli_query($con, $sql);

    if ($result) {

        // WhatsApp number
        $whatsappNumber = "919897380733";

        // Appointment message
        $message = "🦷 New Appointment Request\n\n"
                 . "👤 Name: " . $name . "\n"
                 . "📧 Email: " . $email . "\n"
                 . "📱 Phone: " . $phone . "\n"
                 . "🩺 Service: " . $services . "\n"
                 . "🩺 Message: " . $message . "\n"
                 . "📅 Date: " . $date;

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