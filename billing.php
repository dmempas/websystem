<?php
session_start();
require_once 'database/database.php';
$conn = dbcon();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $total = isset($_POST['total']) ? floatval($_POST['total']) : 0;
    $transNo = isset($_POST['transNo']) ? $_POST['transNo'] : "TR" . date("YmdHis") . rand(100, 999);
    
    // User information
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $address = $_POST['address'];
    $username = $_POST['username'];
    $password = $_POST['password']; // In production, this should be hashed
    $email = $_POST['email'];
    $contactNumber = $_POST['contactNumber'];
    $country = $_POST['country'];
    
    // Payment information
    $cardType = $_POST['cardType'];
    $cardNumber = $_POST['cardNumber'];
    $cardSecurityCode = $_POST['cardSecurityCode'];
    
    // Create or get user
    $checkUserSql = "SELECT user_id FROM users WHERE email = ?";
    $stmt = $conn->prepare($checkUserSql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // User exists, get user_id
        $user = $result->fetch_assoc();
        $user_id = $user['user_id'];
    } else {
        // Create new user
        $insertUserSql = "INSERT INTO users (username, email, password, role, created_at) 
                          VALUES (?, ?, ?, 'customer', NOW())";
        $stmt = $conn->prepare($insertUserSql);
        $stmt->bind_param("sss", $username, $email, $password);
        $stmt->execute();
        $user_id = $conn->insert_id;
    }
    
    // Create order
    $shipping_address = "$address, $country";
    $insertOrderSql = "INSERT INTO orders (user_id, total_price, status, shipping_address, order_date, transaction_number) 
                       VALUES (?, ?, 'Pending', ?, NOW(), ?)";
    $stmt = $conn->prepare($insertOrderSql);
    $stmt->bind_param("idss", $user_id, $total, $shipping_address, $transNo);
    $stmt->execute();
    $order_id = $conn->insert_id;
    
    // Add all order items from the cart
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $price_per_unit = $item['price'];
            
            // Get current stock_quantity
            $productSql = "SELECT stock_quantity FROM products WHERE product_id = ?";
            $stmt = $conn->prepare($productSql);
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
                $current_stock = $product['stock_quantity'];
                
                // Check if enough stock_quantity is available
                if ($current_stock >= $quantity) {
                    // Insert order item
                    $insertItemSql = "INSERT INTO order_items (order_id, product_id, quantity, price_per_unit) 
                                    VALUES (?, ?, ?, ?)";
                    $stmt = $conn->prepare($insertItemSql);
                    $stmt->bind_param("iiid", $order_id, $product_id, $quantity, $price_per_unit);
                    $stmt->execute();
                    
                    // Update product stock_quantity
                    $new_stock = $current_stock - $quantity;
                    $updateStockSql = "UPDATE products SET stock_quantity = ? WHERE product_id = ?";
                    $stmt = $conn->prepare($updateStockSql);
                    $stmt->bind_param("ii", $new_stock, $product_id);
                    $stmt->execute();
                } else {
                    // Not enough stock_quantity
                    echo "<script>alert('Sorry, not enough stock available for " . htmlspecialchars($item['product_name']) . "'); window.history.back();</script>";
                    exit();
                }
            }
        }
    }
    
    // Create billing record
    $insertBillingSql = "INSERT INTO billing (user_id, order_id, billing_address, country, payment_status, billing_date) 
                         VALUES (?, ?, ?, ?, 'Paid', NOW())";
    $stmt = $conn->prepare($insertBillingSql);
    $stmt->bind_param("iiss", $user_id, $order_id, $address, $country);
    $stmt->execute();
    
    // Create transaction record
    $insertTransactionSql = "INSERT INTO transactions (order_id, payment_method, payment_status, transaction_date) 
                            VALUES (?, ?, 'Paid', NOW())";
    $paymentMethod = $cardType . " ending in " . substr($cardNumber, -4);
    $stmt = $conn->prepare($insertTransactionSql);
    $stmt->bind_param("is", $order_id, $paymentMethod);
    $stmt->execute();
    
    // Clear the cart after successful order
    $_SESSION['cart'] = [];
    
    // Redirect to confirmation page
    header("Location: confirmation.php?order_id=" . $order_id);
    exit();
}

// Get data from order.php
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
$quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;
$total = isset($_GET['total']) ? floatval($_GET['total']) : 0;
$transNo = isset($_GET['transNo']) ? $_GET['transNo'] : "TR" . date("YmdHis") . rand(100, 999); // Use passed value or generate new one

// Get product details if available
$product_name = "";
$price = 0;

if ($product_id > 0) {
    $sql = "SELECT * FROM products WHERE product_id = $product_id";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $product_name = $product['product_name'];
        $price = floatval($product['price']);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Billing Information Form</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <script src="script.js"></script>
    <link rel="stylesheet" href="./css/style.css">

    <style>
        /* --- All original CSS remains here --- */
        .container {
            margin-left: 520px;
            padding: 20px;
            max-width: 800px;
            margin-top: 20px;
        }
        h2, h3 {
            margin-bottom: 15px;
        }
        .row {
            margin-bottom: 15px;
        }
        label {
            display: inline-block;
            width: 150px;
            font-size: 14px;
            margin-bottom: 5px;
        }
        input[type="text"], 
        input[type="password"], 
        input[type="email"], 
        input[type="tel"], 
        select {
            width: 20%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="text"]:focus, 
        input[type="password"]:focus, 
        input[type="email"]:focus, 
        input[type="tel"]:focus, 
        select:focus {
            border-color: #2980b9;
        }
        input[type="submit"] {
            background-color: #2980b9;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #3498db;
        }
        .header {
            margin-left: 540px;
            padding: 20px;
            background-color: #fff;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        footer {
            text-align: center;
            padding: 10px;
            color: black;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        @media (max-width: 768px) {
            .container {
                margin-left: 0;
                padding: 15px;
                width: 100%;
            }
            .sidebar {
                position: static;
                width: 100%;
                margin-bottom: 20px;
            }
        }
        
        /* Added styles for order summary */
        .order-summary {
            background-color: #f8f9fa;
            border: 1px solid #e0d3c3;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .order-summary h3 {
            color: #5c3d2e;
            margin-top: 0;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #e0d3c3;
        }
        
        .summary-row:last-child {
            border-bottom: none;
            font-weight: bold;
            padding-top: 15px;
        }
        
        /* Added styles for order information */
        .order-info {
            background-color: #f8f9fa;
            border: 1px solid #e0d3c3;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .order-info h3 {
            color: #5c3d2e;
            margin-top: 0;
        }
    </style>

    <script>
        function validateAndSubmit() {
            const requiredFields = [
                'firstName', 'lastName', 'address',
                'username', 'password',
                'cardSecurityCode', 'email', 'contactNumber'
            ];

            for (let id of requiredFields) {
                const field = document.getElementById(id);
                if (!field || !field.value.trim()) {
                    alert(`Please fill out the ${id.replace(/([A-Z])/g, ' $1')} field.`);
                    if (field) field.focus();
                    return false;
                }
            }

            const email = document.getElementById("email").value;
            if (!/^\S+@\S+\.\S+$/.test(email)) {
                alert("Please enter a valid email address.");
                document.getElementById("email").focus();
                return false;
            }

            const cardNumber = document.getElementById("cardNumber");
            if (!cardNumber || !/^\d{12,19}$/.test(cardNumber.value)) {
                alert("Please enter a valid card number (12 to 19 digits).");
                if (cardNumber) cardNumber.focus();
                return false;
            }

            return true;
        }

        window.onload = function () {
            const yearSelect = document.getElementById("expirationYear");
            const currentYear = new Date().getFullYear();
            for (let i = 0; i < 10; i++) {
                const option = document.createElement("option");
                option.value = currentYear + i;
                option.text = currentYear + i;
                yearSelect.appendChild(option);
            }
        };
    </script>
</head>

<body>
<div class="sidebar">
        <ul>
            <li>
                <a href="index.php" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bxs-home'></i>
                    </span><span class="item-text">Home</span>
                </a>
            </li>
            <li>
                <a href="product.php" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bx-package'></i>
                    </span><span class="item-text">Products</span>
                </a>
            </li>
            <li>
                <a href="contact.php" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bxs-contact'></i>
                    </span><span class="item-text">Contact Us</span>
                </a>
            </li>
            <li>
                <a href="login.php" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bx-log-in-circle'></i>
                    </span><span class="item-text">Login</span>
                </a>
            </li>
        </ul>
    </div>
    <h1 class="header">
        <img src="chocolate/logo2.png" alt="Logo" width="45px" height="45px">
        <span style="color: darkgreen;">DM's Chocolate Shop</span>
    </h1>

    <div class="container">
        <form method="POST" action="billing.php" onsubmit="return validateAndSubmit();">
            <h2>Billing Information</h2>

            <!-- Order Information Section -->
            <div class="order-info">
                <h3>Order Information</h3>
                <div class="summary-row">
                    <span>Transaction Number:</span>
                    <span><?php echo htmlspecialchars($transNo); ?></span>
                </div>
                <div class="summary-row">
                    <span>Date:</span>
                    <span><?php echo date('Y-m-d'); ?></span>
                </div>
            </div>

            <!-- Order Summary Section -->
            <div class="order-summary">
                <h3>Order Summary</h3>
                
                <?php if (!empty($_SESSION['cart'])): ?>
                    <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                        <div class="summary-row">
                            <span><?php echo htmlspecialchars($item['product_name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                            <span>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>₱<?php 
                            $subtotal = 0;
                            foreach ($_SESSION['cart'] as $item) {
                                $subtotal += $item['price'] * $item['quantity'];
                            }
                            echo number_format($subtotal, 2); 
                        ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping Fee:</span>
                        <span>₱50.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Total:</span>
                        <span>₱<?php echo number_format($total, 2); ?></span>
                    </div>
                <?php else: ?>
                    <div class="summary-row">
                        <span>No items in cart</span>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Hidden fields to pass order data -->
            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
            <input type="hidden" name="quantity" value="<?php echo $quantity; ?>">
            <input type="hidden" name="total" value="<?php echo $total; ?>">
            <input type="hidden" name="transNo" value="<?php echo $transNo; ?>">
            
            <h3>Country</h3>
            <div class="row">
                <label for="country">Country:</label>
                <select name="country" id="country" required>
                    <option value="">Choose a Country</option>
                    <option value="United States">United States</option>
                    <option value="Philippines">Philippines</option>
                    <option value="Canada">Canada</option>
                    <!-- Add more countries here -->
                </select>
            </div>

            <h3>Personal Information</h3>
            <div class="row"><label for="firstName">First Name:</label><input type="text" name="firstName" id="firstName" required></div>
            <div class="row"><label for="lastName">Last Name:</label><input type="text" name="lastName" id="lastName" required></div>
            <div class="row"><label for="suffix">Suffix:</label><input type="text" name="suffix" id="suffix"></div>
            <div class="row"><label for="address">Address:</label><input type="text" name="address" id="address" required></div>
            <div class="row"><label for="email">Email:</label><input type="email" name="email" id="email" required></div>
            <div class="row"><label for="contactNumber">Contact Number:</label><input type="tel" name="contactNumber" id="contactNumber" required></div>

            <h3>Account Information</h3>
            <div class="row"><label for="username">Username:</label><input type="text" name="username" id="username" required></div>
            <div class="row"><label for="password">Password:</label><input type="password" name="password" id="password" required></div>

            <h3>Payment Information</h3>
            <div class="row">
                <label for="cardType">Card Type:</label>
                <select name="cardType" id="cardType" required>
                    <option value="">Select Card Type</option>
                    <option value="Visa">Visa</option>
                    <option value="MasterCard">MasterCard</option>
                    <option value="American Express">American Express</option>
                    <option value="Discover">Discover</option>
                </select>
            </div>
            <div class="row"><label for="cardNumber">Card Number:</label><input type="text" name="cardNumber" id="cardNumber" required></div>
            <div class="row">
                <label for="expirationMonth">Expiration Date:</label>
                <select name="expirationMonth" id="expirationMonth" required>
                    <option value="">Month</option>
                    <option value="01">January</option>
                    <option value="02">February</option>
                    <option value="03">March</option>
                    <option value="04">April</option>
                    <option value="05">May</option>
                    <option value="06">June</option>
                    <option value="07">July</option>
                    <option value="08">August</option>
                    <option value="09">September</option>
                    <option value="10">October</option>
                    <option value="11">November</option>
                    <option value="12">December</option>
                </select>
                <select name="expirationYear" id="expirationYear" required>
                    <option value="">Year</option>
                    <!-- Years will be populated by JavaScript -->
                </select>
            </div>
            <div class="row"><label for="cardSecurityCode">Security Code:</label><input type="text" name="cardSecurityCode" id="cardSecurityCode" required></div>

            <div class="row">
                <input type="submit" value="Complete Purchase">
            </div>
        </form>
    </div>


</body>
</html>
