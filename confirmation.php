<?php
require_once 'database/database.php';
$conn = dbcon();

// Get order ID from URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Initialize variables
$order_details = null;
$order_items = [];
$customer_info = null;
$transaction_info = null;

// Get order details if order_id is provided
if ($order_id > 0) {
    // Get order details
    $orderSql = "SELECT o.*, u.username, u.email FROM orders o
                JOIN users u ON o.user_id = u.user_id
                WHERE o.order_id = $order_id";
    $orderResult = $conn->query($orderSql);
    
    if ($orderResult && $orderResult->num_rows > 0) {
        $order_details = $orderResult->fetch_assoc();
        
        // Get customer info
        $user_id = $order_details['user_id'];
        $customerSql = "SELECT * FROM users WHERE user_id = $user_id";
        $customerResult = $conn->query($customerSql);
        
        if ($customerResult && $customerResult->num_rows > 0) {
            $customer_info = $customerResult->fetch_assoc();
        }
        
        // Get order items
        $itemsSql = "SELECT oi.*, p.product_name, p.image_path 
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.product_id
                    WHERE oi.order_id = $order_id";
        $itemsResult = $conn->query($itemsSql);
        
        if ($itemsResult && $itemsResult->num_rows > 0) {
            while ($item = $itemsResult->fetch_assoc()) {
                $order_items[] = $item;
            }
        }
        
        // Get transaction info
        $transactionSql = "SELECT * FROM transactions WHERE order_id = $order_id";
        $transactionResult = $conn->query($transactionSql);
        
        if ($transactionResult && $transactionResult->num_rows > 0) {
            $transaction_info = $transactionResult->fetch_assoc();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - DM's Chocolate Shop</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
    <style>
        .confirmation-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .confirmation-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .confirmation-header h1 {
            color: #5c3d2e;
            margin-bottom: 10px;
        }
        
        .confirmation-header p {
            color: #6c757d;
            font-size: 18px;
        }
        
        .order-details {
            margin-bottom: 30px;
        }
        
        .section-title {
            color: #5c3d2e;
            border-bottom: 1px solid #e0d3c3;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 10px;
        }
        
        .detail-label {
            width: 150px;
            font-weight: bold;
            color: #5c3d2e;
        }
        
        .detail-value {
            flex: 1;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .items-table th, .items-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0d3c3;
        }
        
        .items-table th {
            background-color: #f5efe6;
            color: #5c3d2e;
        }
        
        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .product-info img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .total-row {
            font-weight: bold;
            background-color: #f8f9fa;
        }
        
        .buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            background-color: #8b5a2b;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #5c3d2e;
        }
        
        .btn-secondary {
            background-color: #6c757d;
        }
        
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        
        .content {
            margin-left: 300px;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            padding: 20px;
            margin-bottom: 20px;
        }
    </style>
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

    <div class="content">
        <div class="header">
            <h1>
                <img src="chocolate/logo1.jpg" alt="Logo" width="45px" height="45px">
                <span style="color: darkgreen;">DM's Chocolate Shop</span>
            </h1>
        </div>

        <div class="confirmation-container">
            <?php if ($order_details): ?>
                <div class="confirmation-header">
                    <h1>Thank You for Your Order!</h1>
                    <p>Your order has been successfully placed.
                        Please Wait for 4 to 6 Days
                    </p>
                </div>
                
                <div class="order-details">
                    <h2 class="section-title">Order Information</h2>
                    <div class="detail-row">
                        <div class="detail-label">Order Number:</div>
                        <div class="detail-value">#<?php echo $order_id; ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Order Date:</div>
                        <div class="detail-value"><?php echo date('F j, Y', strtotime($order_details['order_date'])); ?></div>
                    </div>
                    <div class="detail-row">
                        <div class="detail-label">Status:</div>
                        <div class="detail-value"><?php echo $order_details['status']; ?></div>
                    </div>
                </div>
                
                <div class="order-details">
                    <h2 class="section-title">Customer Information</h2>
                    <?php if ($customer_info): ?>
                        <div class="detail-row">
                            <div class="detail-label">Name:</div>
                            <div class="detail-value"><?php echo $customer_info['username']; ?></div>
                        </div>
                        <div class="detail-row">
                            <div class="detail-label">Email:</div>
                            <div class="detail-value"><?php echo $customer_info['email']; ?></div>
                        </div>
                    <?php else: ?>
                        <p>Customer information not available.</p>
                    <?php endif; ?>
                </div>
                
                <div class="order-details">
                    <h2 class="section-title">Shipping Information</h2>
                    <div class="detail-row">
                        <div class="detail-label">Address:</div>
                        <div class="detail-value"><?php echo $order_details['shipping_address']; ?></div>
                    </div>
                </div>
                
                <div class="order-details">
                    <h2 class="section-title">Order Items</h2>
                    <?php if (!empty($order_items)): ?>
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $subtotal = 0;
                                foreach ($order_items as $item): 
                                    $itemSubtotal = $item['price_per_unit'] * $item['quantity'];
                                    $subtotal += $itemSubtotal;
                                ?>
                                    <tr>
                                        <td>
                                            <div class="product-info">
                                                <?php
                                                // Determine the image path
                                                if (!empty($item['image_path'])) {
                                                    // If image path starts with '../', remove it
                                                    if (strpos($item['image_path'], '../') === 0) {
                                                        $image_path = substr($item['image_path'], 3);
                                                    } else {
                                                        $image_path = $item['image_path'];
                                                    }
                                                    echo '<img src="' . $image_path . '" alt="' . $item['product_name'] . '">';
                                                } else {
                                                    // Fallback to a generic image
                                                    echo '<img src="chocolate/logo1.jpg" alt="' . $item['product_name'] . '">';
                                                }
                                                ?>
                                                <span><?php echo $item['product_name']; ?></span>
                                            </div>
                                        </td>
                                        <td>₱<?php echo number_format($item['price_per_unit'], 2); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>₱<?php echo number_format($itemSubtotal, 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <td colspan="3" style="text-align: right;"><strong>Subtotal:</strong></td>
                                    <td>₱<?php echo number_format($subtotal, 2); ?></td>
                                </tr>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>No items found in this order.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p>Order not found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
