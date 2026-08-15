<?php
// Start session for admin authentication
session_start();

// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Check if user is logged in and is an admin
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    // Redirect to login page if not logged in
    header("Location: login.php?error=unauthorized");
    exit();
}

// Get admin information
$admin_id = $_SESSION['user_id'];
$admin_query = "SELECT * FROM users WHERE user_id = ? AND role = 'admin'";
$stmt = $conn->prepare($admin_query);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin_result = $stmt->get_result();
$admin = $admin_result->fetch_assoc();

// Check if admin role is valid
if (!$admin) {if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['new_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['new_status'];
    
    // Validate status
    $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
    
    if (in_array($new_status, $valid_statuses)) {
        // Update the order status
        $update_sql = "UPDATE orders SET status = ? WHERE order_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("si", $new_status, $order_id);
        
        if ($update_stmt->execute()) {
            $status_update_success = "Order #$order_id status updated to $new_status";
        } else {
            $status_update_error = "Error updating order status: " . $conn->error;
        }
    } else {
        $status_update_error = "Invalid status selected";
    }
}if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['new_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['new_status'];
    
    // Validate status
    $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
    
    if (in_array($new_status, $valid_statuses)) {
        // Update the order status
        $update_sql = "UPDATE orders SET status = ? WHERE order_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("si", $new_status, $order_id);
        
        if ($update_stmt->execute()) {
            $status_update_success = "Order #$order_id status updated to $new_status";
        } else {
            $status_update_error = "Error updating order status: " . $conn->error;
        }
    } else {
        $status_update_error = "Invalid status selected";
    }
}if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['new_status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['new_status'];
    
    // Validate status
    $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
    
    if (in_array($new_status, $valid_statuses)) {
        // Update the order status
        $update_sql = "UPDATE orders SET status = ? WHERE order_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("si", $new_status, $order_id);
        
        if ($update_stmt->execute()) {
            $status_update_success = "Order #$order_id status updated to $new_status";
        } else {
            $status_update_error = "Error updating order status: " . $conn->error;
        }
    } else {if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['new_status'])) {
        $order_id = intval($_POST['order_id']);
        $new_status = $_POST['new_status'];
        
        // Validate status
        $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
        
        if (in_array($new_status, $valid_statuses)) {
            // Update the order status
            $update_sql = "UPDATE orders SET status = ? WHERE order_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $new_status, $order_id);
            
            if ($update_stmt->execute()) {
                $status_update_success = "Order #$order_id status updated to $new_status";
            } else {
                $status_update_error = "Error updating order status: " . $conn->error;
            }
        } else {
            $status_update_error = "Invalid status selected";
        }
    }if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['new_status'])) {
        $order_id = intval($_POST['order_id']);
        $new_status = $_POST['new_status'];
        
        // Validate status
        $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
        
        if (in_array($new_status, $valid_statuses)) {
            // Update the order status
            $update_sql = "UPDATE orders SET status = ? WHERE order_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $new_status, $order_id);
            
            if ($update_stmt->execute()) {
                $status_update_success = "Order #$order_id status updated to $new_status";
            } else {
                $status_update_error = "Error updating order status: " . $conn->error;
            }
        } else {
            $status_update_error = "Invalid status selected";
        }
    }if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['new_status'])) {
        $order_id = intval($_POST['order_id']);
        $new_status = $_POST['new_status'];
        
        // Validate status
        $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
        
        if (in_array($new_status, $valid_statuses)) {
            // Update the order status
            $update_sql = "UPDATE orders SET status = ? WHERE order_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $new_status, $order_id);
            
            if ($update_stmt->execute()) {
                $status_update_success = "Order #$order_id status updated to $new_status";
            } else {
                $status_update_error = "Error updating order status: " . $conn->error;
            }
        } else {
            $status_update_error = "Invalid status selected";
        }
    }if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['new_status'])) {
        $order_id = intval($_POST['order_id']);
        $new_status = $_POST['new_status'];
        
        // Validate status
        $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
        
        if (in_array($new_status, $valid_statuses)) {
            // Update the order status
            $update_sql = "UPDATE orders SET status = ? WHERE order_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $new_status, $order_id);
            
            if ($update_stmt->execute()) {
                $status_update_success = "Order #$order_id status updated to $new_status";
            } else {
                $status_update_error = "Error updating order status: " . $conn->error;
            }
        } else {
            $status_update_error = "Invalid status selected";
        }
    }if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['new_status'])) {
        $order_id = intval($_POST['order_id']);
        $new_status = $_POST['new_status'];
        
        // Validate status
        $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
        
        if (in_array($new_status, $valid_statuses)) {
            // Update the order status
            $update_sql = "UPDATE orders SET status = ? WHERE order_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $new_status, $order_id);
            
            if ($update_stmt->execute()) {
                $status_update_success = "Order #$order_id status updated to $new_status";
            } else {
                $status_update_error = "Error updating order status: " . $conn->error;
            }
        } else {


            $status_update_error = "Invalid status selected";
        }
    }if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['new_status'])) {
        $order_id = intval($_POST['order_id']);
        $new_status = $_POST['new_status'];
        
        // Validate status
        $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
        
        if (in_array($new_status, $valid_statuses)) {
            // Update the order status
            $update_sql = "UPDATE orders SET status = ? WHERE order_id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("si", $new_status, $order_id);
            
            if ($update_stmt->execute()) {
                $status_update_success = "Order #$order_id status updated to $new_status";
            } else {
                $status_update_error = "Error updating order status: " . $conn->error;
            }
        } else {
            $status_update_error = "Invalid status selected";
        }
    }
        $status_update_error = "Invalid status selected";
    }
}
    // Store the current page in session to redirect back after login
    $_SESSION['redirect_after_login'] = 'dashboard.php';
    header("Location: login.php?error=unauthorized");
    exit();
}

// Get dashboard statistics
$stats = array();

// Total orders
$order_query = "SELECT COUNT(*) as total_orders FROM orders";
$order_result = $conn->query($order_query);
$stats['total_orders'] = $order_result->fetch_assoc()['total_orders'];

// Pending orders
$pending_query = "SELECT COUNT(*) as pending_orders FROM orders WHERE status = 'Pending'";
$pending_result = $conn->query($pending_query);
$stats['pending_orders'] = $pending_result->fetch_assoc()['pending_orders'];

// Total products
$product_query = "SELECT COUNT(*) as total_products FROM products";
$product_result = $conn->query($product_query);
$stats['total_products'] = $product_result->fetch_assoc()['total_products'];

// Total customers
$customer_query = "SELECT COUNT(*) as total_customers FROM users WHERE role = 'customer'";
$customer_result = $conn->query($customer_query);
$stats['total_customers'] = $customer_result->fetch_assoc()['total_customers'];

// Total revenue
$revenue_query = "SELECT SUM(total_price) as total_revenue FROM orders WHERE status = 'Completed'";
$revenue_result = $conn->query($revenue_query);
$revenue_data = $revenue_result->fetch_assoc();
$stats['total_revenue'] = $revenue_data['total_revenue'] ? $revenue_data['total_revenue'] : 0;

// Recent orders (limit to 5)
$recent_orders_query = "SELECT o.order_id, o.total_price, o.status, o.order_date, u.username 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.user_id 
                        ORDER BY o.order_date DESC LIMIT 5";
$recent_orders_result = $conn->query($recent_orders_query);
$recent_orders = array();
while ($row = $recent_orders_result->fetch_assoc()) {
    $recent_orders[] = $row;
}

// Low stock products (less than 10 items)
$low_stock_query = "SELECT product_id, product_name, stock_quantity 
                    FROM products 
                    WHERE stock_quantity < 10 
                    ORDER BY stock_quantity ASC";
$low_stock_result = $conn->query($low_stock_query);
$low_stock_products = array();
while ($row = $low_stock_result->fetch_assoc()) {
    $low_stock_products[] = $row;
}
  // Handle order status update
  if (isset($_POST['update_status']) && isset($_POST['order_id']) && isset($_POST['new_status'])) {
      $order_id = intval($_POST['order_id']);
      $new_status = $_POST['new_status'];
    
      // Validate status against the ENUM values
      $valid_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];
      if (in_array($new_status, $valid_statuses)) {
          // Update the order status
          $update_sql = "UPDATE orders SET status = ? WHERE order_id = ?";
          $update_stmt = $conn->prepare($update_sql);
          $update_stmt->bind_param("si", $new_status, $order_id);
        
          if ($update_stmt->execute()) {
              $status_update_success = "Order #$order_id status updated to $new_status";
            
              // If status is Completed, update revenue statistics
              if ($new_status == 'Completed') {
                  // Recalculate total revenue
                  $revenue_query = "SELECT SUM(total_price) as total_revenue FROM orders WHERE status = 'Completed'";
                  $revenue_result = $conn->query($revenue_query);
                  $revenue_data = $revenue_result->fetch_assoc();
                  $stats['total_revenue'] = $revenue_data['total_revenue'] ? $revenue_data['total_revenue'] : 0;
              }
            
              // Refresh the recent orders
              $recent_orders_query = "SELECT o.order_id, o.total_price, o.status, o.order_date, u.username 
                                      FROM orders o 
                                      JOIN users u ON o.user_id = u.user_id 
                                      ORDER BY o.order_date DESC LIMIT 5";
              $recent_orders_result = $conn->query($recent_orders_query);
              $recent_orders = array();
              while ($row = $recent_orders_result->fetch_assoc()) {
                  $recent_orders[] = $row;
              }
            
              // Refresh pending orders count
              $pending_query = "SELECT COUNT(*) as pending_orders FROM orders WHERE status = 'Pending'";
              $pending_result = $conn->query($pending_query);
              $stats['pending_orders'] = $pending_result->fetch_assoc()['pending_orders'];
          } else {
              $status_update_error = "Error updating order status: " . $conn->error;
          }
          $update_stmt->close();
      } else {
          $status_update_error = "Invalid status selected";
      }
  }?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DM's Chocolate Shop</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
    <script src="script.js"></script>
    <style>
        .carousel {
            text-align: center;
            padding: 0px;
            margin-left: 0px;
        }
        .header {
            margin-left: 0px;
        }
        .content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 100%;
            margin-left: 0px;
        }
        .content h1 {
            font-size: 24px;
            color: #5c3d2e;
        }
        .content h3 {
            font-size: 18px;
            color: #8b5a2b;
        }
        button {
            background: #8b5a2b;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            transition: background 0.3s ease-in-out;
        }
        button:hover {
            background: #4d2c1d;
        }
        .footer {
            text-align: center;
            margin-left: 0px;
            padding: 15px;
            color: white;
            border-radius: 15px 15px 0 0;
            margin-top: 20px;
        }
        
        /* Dashboard specific styles */
        .dashboard-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            flex: 1;
            min-width: 200px;
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            margin-top: 0;
            color: #5c3d2e;
        }
        
        .stat-card .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #8b5a2b;
            margin: 10px 0;
        }
        
        .stat-card .stat-label {
            color: #6c757d;
            font-size: 14px;
        }
        
        .admin-section {
            margin-bottom: 30px;
        }
        
        .admin-section h2 {
            color: #5c3d2e;
            border-bottom: 1px solid #e0d3c3;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .admin-table th, .admin-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0d3c3;
        }
        
        .admin-table th {
            background-color: #f5efe6;
            color: #5c3d2e;
            font-weight: bold;
        }
        
        .admin-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-pending {
            background-color: #ffeeba;
            color: #856404;
        }
        
        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .admin-actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .admin-actions a {
            flex: 1;
            display: block;
            background-color: #8b5a2b;
            color: white;
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        
        .admin-actions a:hover {
            background-color: #5c3d2e;
        }
        
        .admin-actions i {
            font-size: 24px;
            margin-bottom: 10px;
            display: block;
        }
        
        .welcome-message {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .low-stock-warning {
            color: #721c24;
            font-weight: bold;
        }
        
        /* Status update form styles */
        .status-update-form {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .status-select {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            width: 120px;
            min-width: 120px;
        }
        
        .btn-update-status {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .btn-update-status:hover {
            background-color: #218838;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        /* Additional status badge colors */
        .status-processing {
            background-color: #cce5ff;
            color: #004085;
        }
        
        .status-shipped {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 800px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
        }
        
        /* Order details styles */
        .order-details {
            padding: 10px;
        }
        
        .order-header {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e0d3c3;
        }
        
        .order-customer, .order-items, .order-actions {
            margin-bottom: 20px;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        .items-table th, .items-table td {
            padding: 10px;
            border: 1px solid #e0d3c3;
        }
        
        .product-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .product-info img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        .btn-view-details {
            display: inline-block;
            background-color: #17a2b8;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .btn-view-details:hover {
            background-color: #138496;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #6c757d;
        }
        
        .error {
            text-align: center;
            padding: 20px;
            color: #721c24;
            background-color: #f8d7da;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <table align="center">
        <tr>
            <td rowspan="4" valign="top" width="250px">
                <?php include 'includes/admin_sidebar.php'; ?>
            </td
        </tr>
        <tr align="center">
            <td>
                <div class="header">
                    <h1>
                        <img src="chocolate/logo1.jpg" alt="Logo" width="45px" height="45px">
                        <span style="color: darkgreen;">DM's Chocolate Shop</span>
                    </h1>
                </div>
            </td>
        </tr>
        <tr align="center">
            <td>
                <div class="carousel">
                    <div class="image-container">
                        <table align="center">
                            <tr>
                                <td>
                                    <div class="content" align="center">
                                        <h1>Admin Dashboard</h1>
                                        
                                        <div class="welcome-message">
                                            <p>Welcome back, <?php echo htmlspecialchars($admin['username']); ?>! Here's an overview of your store.</p>
                                        </div>

                                        <?php if (isset($status_update_success)): ?>
                                            <div class="alert alert-success">
                                                <p><?php echo $status_update_success; ?></p>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (isset($status_update_error)): ?>
                                            <div class="alert alert-danger">
                                                <p><?php echo $status_update_error; ?></p>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="dashboard-stats">
                                            <div class="stat-card">
                                                <h3>Orders</h3>
                                                <div class="stat-value"><?php echo $stats['total_orders']; ?></div>
                                                <div class="stat-label">Total Orders</div>
                                            </div>
                                            
                                            <div class="stat-card">
                                                <h3>Pending</h3>
                                                <div class="stat-value"><?php echo $stats['pending_orders']; ?></div>
                                                <div class="stat-label">Orders to Process</div>
                                            </div>
                                            
                                            <div class="stat-card">
                                                <h3>Products</h3>
                                                <div class="stat-value"><?php echo $stats['total_products']; ?></div>
                                                <div class="stat-label">Total Products</div>
                                            </div>
                                            
                                            <div class="stat-card">
                                                <h3>Revenue</h3>
                                                <div class="stat-value">₱<?php echo number_format($stats['total_revenue'], 2); ?></div>
                                                <div class="stat-label">Total Sales</div>
                                            </div>
                                        </div>
                                        
                                        <div class="admin-section">
                                            <h2>Recent Orders</h2>
                                            <?php if (count($recent_orders) > 0): ?>
                                                <table class="admin-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Order ID</th>
                                                            <th>Customer</th>
                                                            <th>Date</th>
                                                            <th>Amount</th>
                                                            <th>Status</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($recent_orders as $order): ?>
                                                            <tr>
                                                                <td>#<?php echo $order['order_id']; ?></td>
                                                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                                                <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                                                <td>₱<?php echo number_format($order['total_price'], 2); ?></td>
                                                                <td>
    <?php 
    // Define status badge styles based on ENUM values
    $statusStyles = [
        'Pending' => 'background-color: #ffeeba; color: #856404;',
        'Processing' => 'background-color: #cce5ff; color: #004085;',
        'Shipped' => 'background-color: #d1ecf1; color: #0c5460;',
        'Completed' => 'background-color: #d4edda; color: #155724;',
        'Cancelled' => 'background-color: #f8d7da; color: #721c24;'
    ];
    
    $statusStyle = isset($statusStyles[$order['status']]) ? $statusStyles[$order['status']] : '';
    ?>
    <span class="status-badge" style="display: inline-block; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; <?php echo $statusStyle; ?>">
        <?php echo $order['status']; ?>
    </span>
</td>                                                                <td>                                                                    <form method="POST" action="dashboard.php" class="status-update-form">
                                                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                                                        <select name="new_status" class="status-select">
                                                                            <option value="Pending" <?php echo ($order['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                                                                            <option value="Processing" <?php echo ($order['status'] == 'Processing') ? 'selected' : ''; ?>>Processing</option>
                                                                            <option value="Shipped" <?php echo ($order['status'] == 'Shipped') ? 'selected' : ''; ?>>Shipped</option>
                                                                            <option value="Completed" <?php echo ($order['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                                                                            <option value="Cancelled" <?php echo ($order['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                                                                        </select>
                                                                        <button type="submit" name="update_status" class="btn-update-status">Update</button>
                                                                    </form>
                                                                    <a href="javascript:void(0);" onclick="openOrderModal(<?php echo $order['order_id']; ?>)" class="btn-view-details">View Details</a>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            <?php else: ?>
                                                <p>No recent orders found.</p>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="admin-section">
                                            <h2>Low Stock Products</h2>
                                            <?php if (count($low_stock_products) > 0): ?>
                                                <table class="admin-table">
                                                    <thead>
                                                        <tr>
                                                            <th>Product ID</th>
                                                            <th>Product Name</th>
                                                            <th>Stock Quantity</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($low_stock_products as $product): ?>
                                                            <tr>
                                                                <td>#<?php echo $product['product_id']; ?></td>
                                                                <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                                                                <td><?php echo $product['stock_quantity']; ?></td>
                                                                <td>
                                                                    <?php if ($product['stock_quantity'] <= 5): ?>
                                                                        <span class="low-stock-warning">Critical Low Stock</span>
                                                                    <?php else: ?>
                                                                        <span class="low-stock-warning">Low Stock</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            <?php else: ?>
                                                <p>All products have sufficient stock.</p>
                                            <?php endif; ?>
                                        </div>
                                        
                                        
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="footer" align="center">
                    <footer><pre>&copy; 2025 DM's Chocolate Shop. All rights reserved.</pre></footer>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
<script>
    // Remove or comment out this auto-submit code
    /*
    /*
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelects = document.querySelectorAll('.status-select');
        statusSelects.forEach(select => {
            select.addEventListener('change', function() {
                this.closest('form').submit();
            });
        });
    });
    */    */
    
    // Keep the rest of your JavaScript for the modal functionality
    var orderModal = document.getElementById("orderDetailsModal");
    
    function openOrderModal(orderId) {
        orderModal.style.display = "block";
        
        // Load order details via AJAX
        const orderContent = document.getElementById("orderDetailsContent");
        orderContent.innerHTML = '<div class="loading">Loading order details...</div>';
        
        fetch('get_order_details.php?id=' + orderId)
            .then(response => response.text())
            .then(data => {
                orderContent.innerHTML = data;
            })
            .catch(error => {
                orderContent.innerHTML = '<div class="error">Error loading order details: ' + error + '</div>';
            });
    }
    
    function closeOrderModal() {
        orderModal.style.display = "none";
    }
    
    // Close the modal when clicking outside of it
    window.onclick = function(event) {
        if (event.target == orderModal) {
            closeOrderModal();
        }
    }
</script>
<!-- Order Details Modal -->
<div id="orderDetailsModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeOrderModal()">&times;</span>
        <h2>Order Details</h2>
        <div id="orderDetailsContent">
            <!-- Content will be loaded here via AJAX -->
            <div class="loading">Loading...</div>
        </div>
    </div>
</div>
<button type="submit" name="update_status" class="btn-update-status">Update</button>
<?php if (isset($status_update_success)): ?>
    <div class="alert alert-success">
        <p><?php echo $status_update_success; ?></p>
    </div>
<?php endif; ?>

<?php if (isset($status_update_error)): ?>
    <div class="alert alert-danger">
        <p><?php echo $status_update_error; ?></p>
    </div>
<?php endif; ?>
