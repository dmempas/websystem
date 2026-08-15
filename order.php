<?php
// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Initialize or retrieve the shopping cart from session
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle adding a product to cart
if (isset($_GET['product_id']) && isset($_GET['quantity'])) {
    $product_id = intval($_GET['product_id']);
    $quantity = intval($_GET['quantity']);
    
    // Check if product already exists in cart
    $product_exists = false;
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['product_id'] == $product_id) {
            // Update quantity instead of adding new item
            $_SESSION['cart'][$key]['quantity'] += $quantity;
            $product_exists = true;
            break;
        }
    }
    
    // If product doesn't exist in cart, add it
    if (!$product_exists) {
        // Get product details
        $sql = "SELECT * FROM products WHERE product_id = $product_id";
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            $product = $result->fetch_assoc();
            
            // Add to cart
            $_SESSION['cart'][] = [
                'product_id' => $product_id,
                'product_name' => $product['product_name'],
                'price' => floatval($product['price']),
                'quantity' => $quantity,
                'image_path' => $product['image_path']
            ];
        }
    }
}

// Handle removing a product from cart
if (isset($_POST['remove_item']) && isset($_POST['item_index'])) {
    $index = intval($_POST['item_index']);
    if (isset($_SESSION['cart'][$index])) {
        unset($_SESSION['cart'][$index]);
        // Reindex the array
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}

// Handle updating a product quantity
if (isset($_POST['update_quantity']) && isset($_POST['item_index'])) {
    $index = intval($_POST['item_index']);
    $new_quantity = intval($_POST['quantity']);
    
    if (isset($_SESSION['cart'][$index]) && $new_quantity > 0) {
        $_SESSION['cart'][$index]['quantity'] = $new_quantity;
    }
}

// Generate transaction number
$transNo = "TR" . date("YmdHis") . rand(100, 999);
$current_date = date('Y-m-d');

// Calculate totals
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping_fee = 50.00;
$total = $subtotal + $shipping_fee;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Form - DM's Chocolate Shop</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
</head>
<style>
    .header {
        text-align: center;
        padding: 20px;
        margin-bottom: 20px;
        margin-left: -200px;
    }
    
    .order-container {
        max-width: 800px;
        margin: 0 auto;
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 30px;
        margin-bottom: 50px;
        margin-left: 50px;
    }
    
    .order-container h2 {
        color: #5c3d2e;
        margin-bottom: 20px;
        text-align: center;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 25px;
    }
    
    table th, table td {
        padding: 12px;
        border: 1px solid #e0d3c3;
        text-align: left;
    }
    
    table th {
        background-color: #f5efe6;
        color: #5c3d2e;
        font-weight: bold;
    }
    
    input[type="text"], 
    input[type="date"], 
    input[type="number"] {
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
    }
    
    input[type="number"] {
        width: 70px;
    }
    
    .section-title {
        color: #5c3d2e;
        margin: 25px 0 15px 0;
        border-bottom: 1px solid #e0d3c3;
        padding-bottom: 8px;
    }
    
    .buttons {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 30px;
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
    
    .btn-update {
        background-color: #28a745;
        padding: 8px 12px;
        font-size: 14px;
    }
    
    .btn-update:hover {
        background-color: #218838;
    }
    
    .btn-remove {
        background-color: #dc3545;
        padding: 8px 12px;
        font-size: 14px;
    }
    
    .btn-remove:hover {
        background-color: #c82333;
    }
    
    .product-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .product-info img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
    }
    
    footer {
        text-align: center;
        padding: 20px;
        color: #5c3d2e;
        font-size: 14px;
        margin-top: 50px;
        margin-left: -150px;
    }
    
    .content {
        margin-left: 300px;
        padding: 20px;
    }
    
    .summary-box {
        background-color: #f8f9fa;
        border: 1px solid #e0d3c3;
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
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
        font-size: 18px;
        padding-top: 15px;
    }
    
    .empty-cart {
        text-align: center;
        padding: 30px;
        color: #6c757d;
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

        <div class="order-container">
            <h2>Your Order</h2>
            
            <h3 class="section-title">Order Information</h3>
            <table>
                <tr>
                    <th>Order Number</th>
                    <td><?php echo $transNo; ?></td>
                    <th>Date</th>
                    <td><?php echo $current_date; ?></td>
                </tr>
            </table>
            
            <h3 class="section-title">Order Items</h3>
            
            <?php if (empty($_SESSION['cart'])): ?>
                <div class="empty-cart">
                    <p>Your cart is empty. <a href="product.php">Continue shopping</a> to add items.</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                            <tr>
                                <td>
                                    <div class="product-info">
                                        <?php
                                        // Determine the image path
                                        $image_path = $item['image_path'];
                                        if (!empty($image_path)) {
                                            // If image path starts with '../', remove it
                                            if (strpos($image_path, '../') === 0) {
                                                $image_path = substr($image_path, 3);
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
                                <td>₱<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="item-quantity" data-price="<?php echo $item['price']; ?>" data-index="<?php echo $index; ?>">
                                        <button type="submit" name="update_quantity" class="btn btn-update">Update</button>
                                    </form>
                                </td>
                                <td class="item-subtotal">₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <form method="POST" action="" style="display: inline;">
                                        <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                        <button type="submit" name="remove_item" class="btn btn-remove">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="summary-box">
                    <h3 class="section-title">Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span id="summary-subtotal">₱<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping Fee:</span>
                        <span>₱<?php echo number_format($shipping_fee, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Total:</span>
                        <span id="summary-total">₱<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>
                
                <div class="buttons">
                    <button type="button" class="btn btn-secondary" onclick="location.href='product.php'">Continue Shopping</button>
                    <button type="button" class="btn" onclick="proceedToCheckout()">Proceed to Checkout</button>
                </div>
            <?php endif; ?>
        </div>

        <footer>
            <p>&copy; 2025 DM's Chocolate Shop. All rights reserved.</p>
        </footer>
    </div>

    <script>
        // Update subtotal when quantity changes
        document.querySelectorAll('.item-quantity').forEach(input => {
            input.addEventListener('change', function() {
                updateItemSubtotal(this);
            });
        });
        
        function updateItemSubtotal(input) {
            const quantity = parseInt(input.value);
            const price = parseFloat(input.getAttribute('data-price'));
            const subtotal = quantity * price;
            
            // Update the subtotal display for this item
            const row = input.closest('tr');
            const subtotalCell = row.querySelector('.item-subtotal');
            subtotalCell.textContent = '₱' + subtotal.toFixed(2);
            
            // Recalculate the total
            updateOrderTotal();
        }
        
        function updateOrderTotal() {
            let subtotal = 0;
            
            // Sum up all item subtotals
            document.querySelectorAll('.item-quantity').forEach(input => {
                const quantity = parseInt(input.value);
                const price = parseFloat(input.getAttribute('data-price'));
                subtotal += quantity * price;
            });
            
            const shippingFee = 50.00;
            const total = subtotal + shippingFee;
            
            // Update the summary display
            document.getElementById('summary-subtotal').textContent = '₱' + subtotal.toFixed(2);
            document.getElementById('summary-total').textContent = '₱' + total.toFixed(2);
            
            // Also update a hidden field for the total
            if (document.getElementById('total-amount')) {
                document.getElementById('total-amount').value = total.toFixed(2);
            }
        }
        
        // Improved proceedToCheckout function that passes all cart items to billing.php
        function proceedToCheckout() {
            // Check if cart is empty
            const cartItems = <?php echo json_encode($_SESSION['cart']); ?>;
            if (cartItems.length === 0) {
                alert('Your cart is empty. Please add items before proceeding to checkout.');
                return;
            }
            
            // Get the total amount
            const totalElement = document.getElementById('summary-total');
            const totalText = totalElement.textContent;
            const total = parseFloat(totalText.replace('₱', '').replace(',', ''));
            
            // Get the transaction number
            const transNo = "<?php echo $transNo; ?>";
            
            // Redirect to billing page with the total and transaction number
            window.location.href = 'billing.php?total=' + total + '&transNo=' + transNo;
            
            // Note: We don't need to pass individual products because they're already in the session
        }
        
        // Initialize the order total on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateOrderTotal();
        });
    </script>