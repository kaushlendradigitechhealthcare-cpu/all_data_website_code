<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Invoice</title>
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
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
        .form-group textarea {
            resize: vertical;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #28a745;
            color: #fff;
            text-align: center;
            border: none;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-remove {
            display: inline-block;
            padding: 10px 15px;
            background: #dc3545;
            color: #fff;
            text-align: center;
            border: none;
            cursor: pointer;
            margin-top: 10px;
        }
        .products-container {
            margin-bottom: 20px;
        }
    </style>
    <script>
        function addProduct() {
            const container = document.querySelector('.products-container');
            const productGroup = document.querySelector('.product-group');
            const clone = productGroup.cloneNode(true);
            clone.querySelectorAll('input').forEach(input => input.value = '');
            container.appendChild(clone);
        }

        function removeProduct(button) {
            const container = document.querySelector('.products-container');
            if (container.children.length > 1) {
                button.parentElement.remove();
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Create Invoice</h1>
        </div>
        <form action="invoice.php" method="POST">
            <div class="form-group">
                <label for="invoice_no">Invoice No:</label>
                <input type="text" id="invoice_no" name="invoice_no" required>
            </div>
            <div class="form-group">
                <label for="order_id">Order ID:</label>
                <input type="text" id="order_id" name="order_id" required>
            </div>
            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" id="date" name="date" required>
            </div>
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <textarea id="address" name="address" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label for="state">State:</label>
                <input type="text" id="state" name="state" required>
            </div>
            <div class="form-group">
                <label for="pincode">Pincode:</label>
                <input type="text" id="pincode" name="pincode" required>
            </div>

            <div class="products-container">
                <div class="product-group">
                    <div class="form-group">
                        <label for="product_name">Product Name:</label>
                        <input type="text" id="product_name" name="product_name[]" required>
                    </div>
                    <div class="form-group">
                        <label for="product_quantity">Product Quantity:</label>
                        <input type="number" id="product_quantity" name="product_quantity[]" required>
                    </div>
                    <div class="form-group">
                        <label for="product_price">Product Price:</label>
                        <input type="text" id="product_price" name="product_price[]" required>
                    </div>
                    <div class="form-group">
                        <label for="product_sku">Product SKU:</label>
                        <input type="text" id="product_sku" name="product_sku[]" required>
                    </div>
                    <div class="form-group">
                        <label for="product_isbn">Product ISBN:</label>
                        <input type="text" id="product_isbn" name="product_isbn[]" required>
                    </div>
                    <button type="button" class="btn-remove" onclick="removeProduct(this)">Remove Product</button>
                </div>
            </div>

            <button type="button" class="btn" onclick="addProduct()">Add Another Product</button>

            <div class="form-group">
                <label for="delivery_charges">Delivery Charges:</label>
                <input type="text" id="delivery_charges" name="delivery_charges" required>
            </div>
            <div class="form-group">
                <label for="total_price">Total Price:</label>
                <input type="text" id="total_price" name="total_price" required>
            </div>
            <button type="submit" class="btn">Generate Invoice</button>
        </form>
    </div>
</body>
</html>
