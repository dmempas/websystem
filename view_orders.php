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
if (!$admin) {
    header("Location: login.php?error=unauthorized");
    exit();
}

// Handle status update if form is submitted
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['new_status'];
    
    $update_query = "UPDATE orders SET status = ? WHERE order_id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("si", $new_status, $order_id);
    
    if ($update_stmt->execute()) {
        $status_message = "Order #$order_id status updated to $new_status";
    } else {
        $status_message = "Error updating order status: " . $conn->error;
    }
}

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Filter setup
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$date_filter = isset($_GET['date']) ? $_GET['date'] : '';

// Build the query with filters
$where_clauses = [];
$params = [];
$types = "";

if (!empty($status_filter)) {
    $where_clauses[] = "o.status = ?";
    $params[] = $status_filter;
    $types .= "s";
}

if (!empty($date_filter)) {
    $where_clauses[] = "DATE(o.order_date) = ?";
    $params[] = $date_filter;
    $types .= "s";
}

$where_sql = !empty($where_clauses) ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Get total number of orders for pagination
$count_query = "SELECT COUNT(*) as total FROM orders o $where_sql";
$count_stmt = $conn->prepare($count_query);

if (!empty($params)) {
    $count_stmt->bind_param($types, ...$params);
}

$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_records = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Get orders with pagination and filters
$orders_query = "SELECT o.order_id, o.user_id, o.total_price, o.status, o.order_date, 
                u.username, u.email, u.phone 
                FROM orders o 
                JOIN users u ON o.user_id = u.user_id 
                $where_sql
                ORDER BY o.order_date DESC 
                LIMIT ?, ?";

$stmt = $conn->prepare($orders_query);

if (!empty($params)) {
    $params[] = $offset;
    $params[] = $records_per_page;
    $types .= "ii";
    $stmt->bind_param($types, ...$params);
} else {
    $stmt->bind_param("ii", $offset, $records_per_page);
}

$stmt->execute();
$orders_result = $stmt->get_result();
$orders = [];
while ($row = $orders_result->fetch_assoc()) {
    $orders[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Orders - DM's Chocolate Shop</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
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
        
        /* Admin table styles */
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
        
        .status-processing {
            background-color: #b8daff;
            color: #004085;
        }
        
        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .action-buttons button {
            padding: 5px 10px;
            font-size: 12px;
        }
        
        .filter-section {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f5efe6;
            border-radius: 8px;
        }
        
        .filter-section select, .filter-section input {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 5px;
        }
        
        .pagination a {
            padding: 8px 12px;
            border: 1px solid #ddd;
            color: #8b5a2b;
            text-decoration: none;
            border-radius: 4px;
        }
        
        .pagination a.active {
            background-color: #8b5a2b;
            color: white;
            border-color: #8b5a2b;
        }
        
        .pagination a:hover:not(.active) {
            background-color: #f5efe6;
        }
        
        .status-message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            background-color: #d4edda;
            color: #155724;
        }
        
        .order-details-btn {
            background-color: #5c3d2e;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .order-details-btn:hover {
            background-color: #4d2c1d;
        }
    </style>
</head>
<body>

    <table align="center">
        <tr>
            <td rowspan="4" valign="center" width="250px">
                <?php include 'includes/admin_sidebar.php'; ?>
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
                                        <h1>View Orders</h1>
                                        
                                        <?php if (isset($status_message)): ?>
                                            <div class="status-message">
                                                <?php echo $status_message; ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="filter-section">
                                            <form method="GET" action="view_orders.php">
                                                <label for="status">Filter by Status:</label>
                                                <select name="status" id="status">
                                                    <option value="">All Statuses</option>
                                                    <option value="Pending" <?php echo $status_filter == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="Processing" <?php echo $status_filter == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                                    <option value="Completed" <?php echo $status_filter == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                                    <option value="Cancelled" <?php echo $status_filter == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                                
                                                <label for="date">Filter by Date:</label>
                                                <input type="date" name="date" id="date" value="<?php echo $date_filter; ?>">
                                                
                                                <button type="submit">Apply Filters</button>
                                                <a href="view_orders.php" style="margin-left: 10px; padding: 8px 12px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px;">Reset</a>
                                            </form>
                                        </div>
                                        
                                        <?php if (count($orders) > 0): ?>
                                            <table class="admin-table">
                                                <thead>
                                                    <tr>
                                                        <th>Order ID</th>
                                                        <th>Customer</th>
                                                        <th>Contact</th>
                                                        <th>Date</th>
                                                        <th>Amount</th>
                                                        <th>Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($orders as $order): ?>
                                                        <tr>
                                                            <td>#<?php echo $order['order_id']; ?></td>
                                                            <td><?php echo htmlspecialchars($order['username']); ?></td>
                                                            <td>
                                                                <?php echo htmlspecialchars($order['email']); ?><br>
                                                                <?php echo htmlspecialchars($order['phone']); ?>
                                                            </td>
                                                            <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                                            <td>₱<?php echo number_format($order['total_price'], 2); ?></td>
                                                            <td>
                                                                <span class="status-badge status-<?php echo strtolower($order['status']); ?>">
                                                                    <?php echo $order['status']; ?>
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <div class="action-buttons">
                                                                    <a href="order_details.php?id=<?php echo $order['order_id']; ?>" class="order-details-btn">
                                                                        View Details
                                                                    </a>
                                                                    
                                                                    <form method="POST" action="view_orders.php">
                                                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                                                        <select name="new_status" required>
                                                                            <option value="">Change Status</option>
                                                                            <option value="Pending">Pending</option>
                                                                            <option value="Processing">Processing</option>
                                                                            <option value="Completed">Completed</option>
                                                                            <option value="Cancelled">Cancelled</option>
                                                                        </select>
                                                                        <button type="submit" name="update_status">Update</button>
                                                                    </form>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                            
                                            <!-- Pagination -->
                                            <div class="pagination">
                                                <?php if ($total_pages > 1): ?>
                                                    <?php if ($page > 1): ?>
                                                        <a href="?page=<?php echo ($page - 1); ?>&status=<?php echo $status_filter; ?>&date=<?php echo $date_filter; ?>">&laquo; Previous</a>
                                                    <?php endif; ?>
                                                    
                                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                                        <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>&date=<?php echo $date_filter; ?>" class="<?php echo $page == $i ? 'active' : ''; ?>">
                                                            <?php echo $i; ?>
                                                        </a>
                                                    <?php endfor; ?>
                                                    
                                                    <?php if ($page < $total_pages): ?>
                                                        <a href="?page=<?php echo ($page + 1); ?>&status=<?php echo $status_filter; ?>&date=<?php echo $date_filter; ?>">Next &raquo;</a>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <p>No orders found matching your criteria.</p>
                                        <?php endif; ?>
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
