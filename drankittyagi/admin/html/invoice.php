<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $invoice_no = $_POST['invoice_no'];
    $order_id = $_POST['order_id'];
    $date = $_POST['date'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];
    $product_names = $_POST['product_name'];
    $product_quantities = $_POST['product_quantity'];
    $product_prices = $_POST['product_price'];
    $product_skus = $_POST['product_sku'];
    $product_isbns = $_POST['product_isbn'];
    $delivery_charges = $_POST['delivery_charges'];
    $total_price = $_POST['total_price'];
} else {
    header("Location: create_invoice.php");
    exit();
}

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$dompdf = new Dompdf($options);

$html = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: auto;
            overflow: hidden;
            background: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }
        .header, .footer {
            text-align: center;
            padding: 10px 0;
        }
        .details {
            margin-bottom: 20px;
        }
        .details p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .total {
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Invoice</h1>
        </div>
        
        <div class="details">
            <h2>Invoice Details</h2>
            <p><strong>Invoice No:</strong> ' . htmlspecialchars($invoice_no) . '</p>
            <p><strong>Order ID:</strong> ' . htmlspecialchars($order_id) . '</p>
            <p><strong>Date:</strong> ' . htmlspecialchars($date) . '</p>
            <p><strong>Name:</strong> ' . htmlspecialchars($name) . '</p>
            <p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>
            <p><strong>Phone:</strong> ' . htmlspecialchars($phone) . '</p>
            <p><strong>Address:</strong> ' . htmlspecialchars($address) . '</p>
            <p><strong>State:</strong> ' . htmlspecialchars($state) . '</p>
            <p><strong>Pincode:</strong> ' . htmlspecialchars($pincode) . '</p>
        </div>

        <table>
            <tr>
                <th>S. No</th>
                <th>Product Name</th>
                <th>Product Quantity</th>
                <th>Product Price</th>
                <th>Product SKU</th>
                <th>Product ISBN</th>
            </tr>';
for ($i = 0; $i < count($product_names); $i++) {
    $html .= '
            <tr>
                <td>' . ($i + 1) . '</td>
                <td>' . htmlspecialchars($product_names[$i]) . '</td>
                <td>' . htmlspecialchars($product_quantities[$i]) . '</td>
                <td>' . htmlspecialchars($product_prices[$i]) . '</td>
                <td>' . htmlspecialchars($product_skus[$i]) . '</td>
                <td>' . htmlspecialchars($product_isbns[$i]) . '</td>
            </tr>';
}
$html .= '
        </table>
        
        <div class="total">
            <p>Delivery Charges: Rs. ' . htmlspecialchars($delivery_charges) . '</p>
            <p>Total Price: Rs. ' . htmlspecialchars($total_price) . '</p>
        </div>
        
        <div class="footer">
            <p>Thank you for your order!</p>
        </div>
    </div>
</body>
</html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$dompdf->stream('invoice_' . $invoice_no . '.pdf', ['Attachment' => 1]);
?>
