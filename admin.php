<?php
// Start session for admin authentication
session_start();

// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Check if user is logged in and is an admin


if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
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

// Check if admin exists
if ($admin_result->num_rows === 0) {
    // User is not an admin, redirect to login
    $_SESSION = array(); // Clear session
    session_destroy();
    header("Location: login.php?error=not_admin");
    exit();
}

$admin = $admin_result->fetch_assoc();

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
?>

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
            padding: 50px;
            margin-left: 300px;
        }
        .header {
            margin-left: 350px;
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
            margin-left: 350px;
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
    </style>
</head>
<body>

    <table align="center">
        <tr>
            <td rowspan="4" valign="center" width="250px">
                <div class="container">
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
                                <a href="admin.php" class="nav-link active">
                                    <span class="item-icon">
                                        <i class='bx bx-user-circle'></i>
                                    </span><span class="item-text">Admin</span>
                                </a>
                            </li>
                            <li>
                                <a href="logout.php" class="nav-link">
                                    <span class="item-icon">
                                        <i class='bx bx-log-out-circle'></i>
                                    </span><span class="item-text">Logout</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </td>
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
                                                                    <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                                                        <?php echo $order['status']; ?>
                                                                    </span>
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
                                        
                                        <div class="admin-actions">
                                            <a href="manage_orders.php">
                                                <i class='bx bx-cart'></i>
                                                Manage Orders
                                            </a>
                                            <a href="manage_products.php">
                                                <i class='bx bx-package'></i>
                                                Manage Products
                                            </a>
                                            <a href="manage_users.php">
                                                <i class='bx bx-user'></i>
                                                Manage Users
                                            </a>
                                            <a href="view_transactions.php">
                                                <i class='bx bx-money'></i>
                                                View Transactions
                                            </a>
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
