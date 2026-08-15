<?php
// Start session
session_start();

// Get order ID from URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// If no order ID, redirect to home
if ($order_id === 0) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - DM's Chocolate Shop</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<style>
    .header {
        text-align: center;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .thank-you-container {
        max-width: 800px;
        margin: 0 auto;
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 30px;
        margin-bottom: 50px;
        text-align: center;
    }
    
    .thank-you-container h2 {
        color: #5c3d2e;
        margin-bottom: 20px;
    }
    
    .thank-you-container p {
        font-size: 18px;
        margin-bottom: 15px;
    }
    
    .order-number {
        font-weight: bold;
        color: #8b5a2b;
        font-size: 24px;
    }
    
    .btn {
        background-color: #8b5a2b;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 15px;
        transition: background-color 0.3s;
        text-decoration: none;
        display: inline-block;
        margin-top: 20px;
    }
    
    .btn:hover {
        background-color: #5c3d2e;
    }
    
    .content {
        margin-left: 300px;
        padding: 20px;
    }
    
    footer {
        text-align: center;
        padding: 20px;
        color: #5c3d2e;
        font-size: 14px;
        margin-top: 50px;
    }
</style>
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

    <div class="content">
        <div class="header">
            <h1>
                <img src="chocolate/logo1.jpg" alt="Logo" width="45px" height="45px">
                <span style="color: darkgreen;">DM's Chocolate Shop</span>
            </h1>
        </div>

        <div class="thank-you-container">
            <h2>Thank You for Your Order!</h2>
            <p>Your order has been successfully placed.</p>
            <p>Order Number: <span class="order-number">#<?php echo $order_id; ?></span></p>
            <p>We'll process your order as soon as possible.</p>
            <p>A confirmation email will be sent to your email address.</p>
            
            <a href="index.php" class="btn">Continue Shopping</a>
        </div>

        <footer>
            <p>&copy; 2025 DM's Chocolate Shop. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>