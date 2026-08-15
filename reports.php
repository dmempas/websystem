<?php
// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Set default date range (last 30 days)
$default_date_from = date('Y-m-d', strtotime('-30 days'));
$default_date_to = date('Y-m-d');

// Get filter parameters
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : $default_date_from;
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : $default_date_to;

// Build query parameters
$params = [];
$types = "";

// Add date parameters
$where_clauses = ["t.transaction_date >= ?", "t.transaction_date <= ?"];
$params[] = $date_from;
$params[] = $date_to . ' 23:59:59';
$types .= "ss";

$where_sql = "WHERE " . implode(" AND ", $where_clauses);

// Get sales summary - FIXED: changed t.amount to o.total_price
$sales_summary_query = "SELECT 
                        COUNT(DISTINCT t.transaction_id) as total_transactions,
                        SUM(o.total_price) as total_sales,
                        AVG(o.total_price) as average_sale,
                        COUNT(DISTINCT o.user_id) as unique_customers
                      FROM transactions t 
                      JOIN orders o ON t.order_id = o.order_id
                      $where_sql AND t.payment_status = 'Paid'";

$sales_stmt = $conn->prepare($sales_summary_query);
$sales_stmt->bind_param($types, ...$params);
$sales_stmt->execute();
$sales_result = $sales_stmt->get_result();
$sales_summary = $sales_result->fetch_assoc();

// Get top selling products - FIXED: adjusted to match database structure
$top_products_query = "SELECT 
                        p.product_id,
                        p.product_name,
                        p.image_path,
                        SUM(oi.quantity) as total_quantity,

                        SUM(oi.quantity * oi.price_per_unit) as total_revenue
                      FROM order_items oi
                      JOIN products p ON oi.product_id = p.product_id
                      JOIN orders o ON oi.order_id = o.order_id
                      JOIN transactions t ON o.order_id = t.order_id
                      $where_sql AND t.payment_status = 'Paid'
                      GROUP BY p.product_id
                      ORDER BY total_quantity DESC
                      LIMIT 5";

$products_stmt = $conn->prepare($top_products_query);
$products_stmt->bind_param($types, ...$params);
$products_stmt->execute();
$top_products_result = $products_stmt->get_result();

// Get payment method breakdown - FIXED: changed t.amount to o.total_price
$payment_query = "SELECT 
                   t.payment_method,
                   COUNT(*) as count,
                   SUM(o.total_price) as total
                 FROM transactions t
                 JOIN orders o ON t.order_id = o.order_id
                 $where_sql AND t.payment_status = 'Paid'
                 GROUP BY t.payment_method
                 ORDER BY total DESC";

$payment_stmt = $conn->prepare($payment_query);
$payment_stmt->bind_param($types, ...$params);
$payment_stmt->execute();
$payment_result = $payment_stmt->get_result();

// Get daily sales for chart - FIXED: changed t.amount to o.total_price
$daily_sales_query = "SELECT 
                       DATE(t.transaction_date) as date,
                       SUM(o.total_price) as daily_total
                     FROM transactions t
                     JOIN orders o ON t.order_id = o.order_id
                     $where_sql AND t.payment_status = 'Paid'
                     GROUP BY DATE(t.transaction_date)
                     ORDER BY date";

$daily_stmt = $conn->prepare($daily_sales_query);
$daily_stmt->bind_param($types, ...$params);
$daily_stmt->execute();
$daily_result = $daily_stmt->get_result();

// Format daily sales data for chart
$dates = [];
$sales = [];
while ($row = $daily_result->fetch_assoc()) {
    $dates[] = date('M d', strtotime($row['date']));
    $sales[] = $row['daily_total'];
}
$chart_dates = json_encode($dates);
$chart_sales = json_encode($sales);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Reports</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f5f0;
            margin: 0;
            padding: 0;
            color: #5c3d2e;
            display: flex;
        }
        
        .main-content {
            flex: 1;
            padding: 20px;
            margin-left: 20px  !important; /* Match the sidebar width */
            margin-right: 300px;
            display: flex;
            justify-content: center; /* Center the container horizontally */
        }
        
        .container {
            max-width: 1200px;
            width: 100%; /* Take full width up to max-width */

        }
        
        h1, h2 {
            color: #5c3d2e;
            text-align: center;
        }
        
        .report-card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .filter-form {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            padding: 15px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .filter-form label {
            font-weight: bold;
        }
        
        .filter-form input[type="date"] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .filter-form button {
            background-color: #5c3d2e;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .summary-box {
            background-color: #f5efe6;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .summary-box h3 {
            margin-top: 0;
            color: #5c3d2e;
        }
        
        .summary-box .value {
            font-size: 24px;
            font-weight: bold;
            color: #5c3d2e;
        }
        
        .chart-container {
            height: 400px;
            margin-bottom: 30px;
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
        
        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        @media (max-width: 768px) {
            .two-column {
                grid-template-columns: 1fr;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/admin_sidebar.php'; ?>
    
    <div class="main-content">
        <div class="container">
            <h1>Sales Reports</h1>
            
            <form class="filter-form" method="GET" action="reports.php">
                <div>
                    <label for="date_from">From:</label>
                    <input type="date" id="date_from" name="date_from" value="<?php echo $date_from; ?>">
                </div>
                <div>
                    <label for="date_to">To:</label>
                    <input type="date" id="date_to" name="date_to" value="<?php echo $date_to; ?>">
                </div>
                <button type="submit">Apply Filters</button>
            </form>
            
            <div class="report-card">
                <h2>Sales Summary</h2>
                <div class="summary-grid">
                    <div class="summary-box">
                        <h3>Total Sales</h3>
                        <div class="value">₱<?php echo number_format($sales_summary['total_sales'] ?? 0, 2); ?></div>
                    </div>
                    <div class="summary-box">
                        <h3>Transactions</h3>
                        <div class="value"><?php echo number_format($sales_summary['total_transactions'] ?? 0); ?></div>
                    </div>
                    <div class="summary-box">
                        <h3>Average Sale</h3>
                        <div class="value">₱<?php echo number_format($sales_summary['average_sale'] ?? 0, 2); ?></div>
                    </div>
                    <div class="summary-box">
                        <h3>Unique Customers</h3>
                        <div class="value"><?php echo number_format($sales_summary['unique_customers'] ?? 0); ?></div>
                    </div>
                </div>
                
                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
            
            <div class="two-column">
                <div class="report-card">
                    <h2>Top Selling Products</h2>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Image</th>
                                <th>Quantity Sold</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($top_products_result && $top_products_result->num_rows > 0): ?>
                                <?php while($product = $top_products_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $product['product_name']; ?></td>
                                        <td><img src="<?php echo $product['image_path']; ?>" alt="<?php echo $product['product_name']; ?>" class="product-image"></td>
                                        <td><?php echo number_format($product['total_quantity']); ?></td>
                                        <td>₱<?php echo number_format($product['total_revenue'], 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center;">No product sales data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="report-card">
                    <h2>Payment Methods</h2>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Payment Method</th>
                                <th>Transactions</th>
                                <th>Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($payment_result && $payment_result->num_rows > 0): ?>
                                <?php while($payment = $payment_result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo ucfirst($payment['payment_method']); ?></td>
                                        <td><?php echo number_format($payment['count']); ?></td>
                                        <td>₱<?php echo number_format($payment['total'], 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" style="text-align: center;">No payment data available</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Create sales chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        const salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo $chart_dates; ?>,
                datasets: [{
                    label: 'Daily Sales',
                    data: <?php echo $chart_sales; ?>,
                    backgroundColor: 'rgba(92, 61, 46, 0.2)',
                    borderColor: 'rgba(92, 61, 46, 1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointBackgroundColor: 'rgba(92, 61, 46, 1)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₱' + value;
                            }
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Daily Sales Trend',
                        font: {
                            size: 16
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return '₱' + context.raw;
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
