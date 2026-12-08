<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);

    $url = "https://script.google.com/macros/s/AKfycbzVA9l94tEi3NGtsk9WbprPRz_0jSiZ4KMeah62i31Q1qkV_VF_dQ-IllloHP5EioZL/exec";

    $postData = [
        "name" => $name,
        "email" => $email,
        "phone" => $phone,
        "message" => $message
    ];

    $options = [
        "http" => [
            "header"  => "Content-Type: application/x-www-form-urlencoded",
            "method"  => "POST",
            "content" => http_build_query($postData)
        ]
    ];
    $context = stream_context_create($options);
    $result = @file_get_contents($url, false, $context);

    if ($result !== false) {
        $_SESSION['success'] = "Enquiry Sent Successfully!";
    } else {
        $_SESSION['error'] = "Failed to send enquiry!";
    }

    header("Location: index.php");
    exit;
}
