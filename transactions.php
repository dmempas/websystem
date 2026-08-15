<?php
// Start session for admin authentication
session_start();

// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Check if user is logged in and is an admin
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    // Redirect to login page if not logged in as admin
    header("Location: dashboard.php?error=unauthorized");
    exit();
}

// Pagination setup
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Filter setup
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : '';
$payment_method = isset($_GET['payment_method']) ? $_GET['payment_method'] : '';

// Build the query with filters
$where_clauses = [];
$params = [];
$types = "";

if (!empty($date_from)) {
    $where_clauses[] = "t.transaction_date >= ?";
    $params[] = $date_from;
    $types .= "s";
}

if (!empty($date_to)) {
    $where_clauses[] = "t.transaction_date <= ?";
    $params[] = $date_to . ' 23:59:59';
    $types .= "s";
}

if (!empty($payment_method)) {
    $where_clauses[] = "t.payment_method = ?";
    $params[] = $payment_method;
    $types .= "s";
}

$where_sql = !empty($where_clauses) ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Get total number of transactions for pagination
$count_query = "SELECT COUNT(*) as total FROM transactions t $where_sql";
$count_stmt = $conn->prepare($count_query);

if (!empty($params)) {
    $count_stmt->bind_param($types, ...$params);
}

$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_records = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Get transactions with pagination and filters
// Updated query to match the database structure
$transactions_query = "SELECT t.transaction_id, t.order_id, o.total_price as amount, 
                      t.payment_method, t.transaction_date, t.payment_status as status, 
                      o.user_id, u.username 
                      FROM transactions t 
                      JOIN orders o ON t.order_id = o.order_id 
                      JOIN users u ON o.user_id = u.user_id 
                      $where_sql
                      ORDER BY t.transaction_date DESC 
                      LIMIT ?, ?";

$stmt = $conn->prepare($transactions_query);

if (!empty($params)) {
    $params[] = $offset;
    $params[] = $records_per_page;
    $types .= "ii";
    $stmt->bind_param($types, ...$params);
} else {
    $stmt->bind_param("ii", $offset, $records_per_page);
}

$stmt->execute();
$transactions_result = $stmt->get_result();
$transactions = [];
while ($row = $transactions_result->fetch_assoc()) {
    $transactions[] = $row;
}

// Get summary statistics
// Updated query to match the database structure
$summary_query = "SELECT 
                  COUNT(*) as total_transactions,
                  SUM(o.total_price) as total_amount,
                  COUNT(CASE WHEN t.payment_status = 'Paid' THEN 1 END) as completed_transactions,
                  SUM(CASE WHEN t.payment_status = 'Paid' THEN o.total_price ELSE 0 END) as completed_amount
                  FROM transactions t 
                  JOIN orders o ON t.order_id = o.order_id
                  $where_sql";

$summary_stmt = $conn->prepare($summary_query);

if (!empty($params)) {
    // Remove the pagination parameters
    array_pop($params);
    array_pop($params);
    $summary_stmt->bind_param(substr($types, 0, -2), ...$params);
} 

$summary_stmt->execute();
$summary_result = $summary_stmt->get_result();
$summary = $summary_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions - DM's Chocolate Shop</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
    <script src="script.js"></script>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f5f0;
            margin: 0;
            padding: 0;
            color: #5c3d2e;
        }
        
        .main-container {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar-container {
            width: 250px;
            background-color: transparent;
        }
        
        .content-container {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .header {
            text-align: center;
            padding: 20px 0;
        }
        
        .content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin: 0 20px 20px 20px;
            flex: 1;
        }
        
        .footer {
            text-align: center;
            padding: 15px;
            color: white;
            border-radius: 15px 15px 0 0;
            margin: 0 20px;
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
        
        .status-paid {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background-color: #ffeeba;
            color: #856404;
        }
        
        .status-failed, .status-unpaid {
            background-color: #f8d7da;
            color: #721c24;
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
        
        .summary-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .summary-card {
            flex: 1;
            min-width: 200px;
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .summary-card h3 {
            margin-top: 0;
            color: #5c3d2e;
        }
        
        .summary-card .summary-value {
            font-size: 24px;
            font-weight: bold;
            color: #8b5a2b;
            margin: 10px 0;
        }
        
        .summary-card .summary-label {
            color: #6c757d;
            font-size: 14px;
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
    </style>
</head>
<body>
    <div class="main-container">
        <div class="sidebar-container">
            <?php include 'includes/admin_sidebar.php'; ?>
        </div>
        
        <div class="content-container">
            <div class="header">
                <h1>
                    <img src="chocolate/logo1.jpg" alt="Logo" width="45px" height="45px">
                    <span style="color: darkgreen;">DM's Chocolate Shop</span>
                </h1>
            </div>
            
            <div class="content">
                <h1>Transaction History</h1>
                
                <div class="filter-section">
                    <form method="GET" action="transactions.php">
                        <label for="date_from">From:</label>
                        <input type="date" name="date_from" id="date_from" value="<?php echo $date_from; ?>">
                        
                        <label for="date_to">To:</label>
                        <input type="date" name="date_to" id="date_to" value="<?php echo $date_to; ?>">
                        
                        <label for="payment_method">Payment Method:</label>
                        <select name="payment_method" id="payment_method">
                            <option value="">All Methods</option>
                            <option value="Credit Card" <?php echo $payment_method == 'Credit Card' ? 'selected' : ''; ?>>Credit Card</option>
                            <option value="PayPal" <?php echo $payment_method == 'PayPal' ? 'selected' : ''; ?>>PayPal</option>
                            <option value="Bank Transfer" <?php echo $payment_method == 'Bank Transfer' ? 'selected' : ''; ?>>Bank Transfer</option>
                            <option value="Cash on Delivery" <?php echo $payment_method == 'Cash on Delivery' ? 'selected' : ''; ?>>Cash on Delivery</option>
                            <option value="MasterCard" <?php echo $payment_method == 'MasterCard' ? 'selected' : ''; ?>>MasterCard</option>
                        </select>
                        
                        <button type="submit">Apply Filters</button>
                        <a href="transactions.php" style="margin-left: 10px; padding: 8px 12px; background: #6c757d; color: white; text-decoration: none; border-radius: 4px;">Reset</a>
                    </form>
                </div>
                
                <div class="summary-cards">
                    <div class="summary-card">
                        <h3>Total Transactions</h3>
                        <div class="summary-value"><?php echo $summary['total_transactions']; ?></div>
                        <div class="summary-label">Number of Transactions</div>
                    </div>
                    
                    <div class="summary-card">
                        <h3>Total Amount</h3>
                        <div class="summary-value">₱<?php echo number_format($summary['total_amount'], 2); ?></div>
                        <div class="summary-label">Value of All Transactions</div>
                    </div>
                    
                    <div class="summary-card">
                        <h3>Completed Transactions</h3>
                        <div class="summary-value"><?php echo $summary['completed_transactions']; ?></div>
                        <div class="summary-label">Successfully Processed</div>
                    </div>
                    
                    <div class="summary-card">
                        <h3>Completed Amount</h3>
                        <div class="summary-value">₱<?php echo number_format($summary['completed_amount'], 2); ?></div>
                        <div class="summary-label">Value of Completed Transactions</div>
                    </div>
                </div>
                
                <?php if (count($transactions) > 0): ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Transaction ID</th>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transactions as $transaction): ?>
                                <tr>
                                    <td>#<?php echo $transaction['transaction_id']; ?></td>
                                    <td>
                                    <a href="order_details.php?id=<?php echo $transaction['order_id']; ?>" style="color: #8b5a2b; text-decoration: underline;">
                                            #<?php echo $transaction['order_id']; ?>
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($transaction['username']); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($transaction['transaction_date'])); ?></td>
                                    <td>₱<?php echo number_format($transaction['amount'], 2); ?></td>
                                    <td><?php echo $transaction['payment_method']; ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($transaction['status']); ?>">
                                            <?php echo $transaction['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    <div class="pagination">
                        <?php if ($total_pages > 1): ?>
                            <?php if ($page > 1): ?>
                                <a href="?page=<?php echo ($page - 1); ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&payment_method=<?php echo $payment_method; ?>">&laquo; Previous</a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <a href="?page=<?php echo $i; ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&payment_method=<?php echo $payment_method; ?>" class="<?php echo $page == $i ? 'active' : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <a href="?page=<?php echo ($page + 1); ?>&date_from=<?php echo $date_from; ?>&date_to=<?php echo $date_to; ?>&payment_method=<?php echo $payment_method; ?>">Next &raquo;</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p>No transactions found matching your criteria.</p>
                <?php endif; ?>
            </div>
            
            <div class="footer">
                <footer><pre>&copy; 2025 DM's Chocolate Shop. All rights reserved.</pre></footer>
            </div>
        </div>
    </div>
</body>
</html>
