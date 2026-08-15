<?php
// Start session for admin authentication
session_start();

// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Check if user is logged in and is an admin
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in'] || $_SESSION['role'] != 'admin') {
    echo "Unauthorized access";
    exit();
}

// Get order ID from request
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($order_id <= 0) {
    echo "Invalid order ID";
    exit();
}

// Get order details
$order_query = "SELECT o.*, u.username, u.email 
                FROM orders o 
                JOIN users u ON o.user_id = u.user_id 
                WHERE o.order_id = ?";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_result = $stmt->get_result();

if ($order_result->num_rows == 0) {
    echo "Order not found";
    exit();
}

$order = $order_result->fetch_assoc();

// Get order items
$items_query = "SELECT oi.*, p.product_name, p.image_path 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.product_id 
                WHERE oi.order_id = ?";
$stmt = $conn->prepare($items_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items_result = $stmt->get_result();

$order_items = array();
while ($item = $items_result->fetch_assoc()) {
    $order_items[] = $item;
}
?>

<div class="order-details">
    <div class="order-header">
        <h3>Order #<?php echo $order_id; ?></h3>
        <p>Date: <?php echo date('F d, Y', strtotime($order['order_date'])); ?></p>
        <p>Status: <span class="status-badge status-<?php echo strtolower($order['status']); ?>"><?php echo $order['status']; ?></span></p>
    </div>
    
    <div class="order-customer">
        <h4>Customer Information</h4>
        <p>Name: <?php echo htmlspecialchars($order['username']); ?></p>
        <p>Email: <?php echo htmlspecialchars($order['email']); ?></p>
        <p>Shipping Address: <?php echo htmlspecialchars($order['shipping_address']); ?></p>
    </div>
    
    <div class="order-items">
        <h4>Order Items</h4>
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
                <?php foreach ($order_items as $item): ?>
                    <tr>
                        <td>
                            <div class="product-info">
                                <img src="<?php echo $item['image_path']; ?>" alt="<?php echo $item['product_name']; ?>">
                                <span><?php echo htmlspecialchars($item['product_name']); ?></span>
                            </div>
                        </td>
                        <td>₱<?php echo number_format($item['price_per_unit'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>₱<?php echo number_format($item['price_per_unit'] * $item['quantity'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <div class="order-summary">
        <div class="summary-row">
            <span>Total:</span>
            <span>₱<?php echo number_format($order['total_price'], 2); ?></span>
        </div>
    </div>
    
    <div class="order-actions">
        <h4>Update Status</h4>
        <form method="POST" action="dashboard.php" class="status-update-form">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
            <select name="new_status" class="status-select">
                <option value="Pending" <?php echo ($order['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="Processing" <?php echo ($order['status'] == 'Processing') ? 'selected' : ''; ?>>Processing</option>
                <option value="Shipped" <?php echo ($order['status'] == 'Shipped') ? 'selected' : ''; ?>>Shipped</option>
                <option value="Completed" <?php echo ($order['status'] == 'Completed') ? 'selected' : ''; ?>>Completed</option>
                <option value="Cancelled" <?php echo ($order['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
            </select>
            <button type="submit" name="update_status" class="btn-update-status">Update Status</button>
        </form>
    </div>
</div>