<?php
// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get product details
$sql = "SELECT p.*, c.category_name FROM products p 
        JOIN category c ON p.category_id = c.category_id
        WHERE p.product_id = $product_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();
    
    // Fix image path if needed
    $imagePath = $product["image_path"];
    if (strpos($imagePath, '../') === 0) {
        $imagePath = substr($imagePath, 3); // Remove '../' prefix
    }
} else {
    // Redirect to products page if product not found
    header("Location: product.php");
    exit();
}

// Handle Buy Now button click
if (isset($_POST['buy_now'])) {
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // Redirect to order.php with this product
    header("Location: order.php?product_id=$product_id&quantity=$quantity");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product["product_name"]; ?> - DM's Chocolate Shop</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="./css/style.css">
</head>
<style>
    .header {
        margin-left: -150px;
    }
    .carousel {
        margin-left: -150px;
        text-align: center;
        padding: 40px 20px;
    }
    .image-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }
    .image-container img {
        width: 300px;
        height: 300px;
        border-radius: 15px;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.3);
        transition: transform 0.3s ease-in-out;
    }
    .image-container img:hover {
        transform: scale(1.1);
    }
    .image-container h3 {
        font-size: 16px;
        color: #5c3d2e;
        margin-top: 10px;
    }
    .footer {
        text-align: center;
        padding: 15px;
        color: black;
        font-size: 14px;
        margin-left: -150px;
        border-radius: 15px 15px 0 0;
    }
    button {
        background: #8b5a2b;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        margin-right: 10px;
        cursor: pointer;
    }
    button:hover {
        background-color: #5c3d2e;
    }
    
    /* Back button */
    .back-btn {
        display: inline-block;
        margin: 20px 0;
        padding: 8px 15px;
        background-color: #f0e6d9;
        color: #5c3d2e;
        border-radius: 5px;
        text-decoration: none;
        font-weight: bold;
    }
    
    .back-btn:hover {
        background-color: #e6d6c0;
    }
</style>
<body>
    <table align="center">
        <tr>
            <td rowspan="4" valign="center" width="250px">
                <div class="container">
                    <div class="sidebar">
                        <ul>
                            <li>
                                <a href="index.php" class="nav-link">
                                    <span class="item-icon"><i class='bx bxs-home'></i></span>
                                    <span class="item-text">Home</span>
                                </a>
                            </li>
                            <li>
                                <a href="product.php" class="nav-link">
                                    <span class="item-icon"><i class='bx bx-package'></i></span>
                                    <span class="item-text">Products</span>
                                </a>
                            </li>
                            <li>
                                <a href="contact.php" class="nav-link">
                                    <span class="item-icon"><i class='bx bxs-contact'></i></span>
                                    <span class="item-text">Contact Us</span>
                                </a>
                            </li>
                            <li>
                                <a href="login.php" class="nav-link">
                                    <span class="item-icon"><i class='bx bx-log-in-circle'></i></span>
                                    <span class="item-text">Login</span>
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
                        <table align="center" height="100px" width="80%">
                            <tr>
                                <td>
                                    <div class="content" align="center">
                                        <img src="<?php echo $imagePath; ?>" alt="<?php echo $product["product_name"]; ?>">
                                        <h2><?php echo $product["product_name"]; ?></h2>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <p><strong><?php echo $product["description"]; ?></strong></p>
                                        <p><strong>Price:</strong> ₱<?php echo number_format($product["price"], 2); ?></p>
                                        <p><strong>Stock Available:</strong> <?php echo $product["stock_quantity"]; ?> pcs.</p>
                                        <form method="post">
                                            <label for="quantity"><strong>Quantity:</strong></label>
                                            <input type="number" id="quantity" name="quantity" min="1" value="1" max="<?php echo $product["stock_quantity"]; ?>">
                                            <br><br>
                                            <button type="submit" name="buy_now">Buy Now</button>
                                        </form>
                                        <br>
                                        <a href="category_products.php?id=<?php echo $product["category_id"]; ?>" class="back-btn">
                                            <i class='bx bx-arrow-back'></i> Back to Products
                                        </a>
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
                    <footer><pre>© 2025 DM's Chocolate Shop. All rights reserved.</pre></footer>
                </div>
            </td>
        </tr>
    </table>
    
    <script>
        // Ensure quantity doesn't exceed stock
        document.getElementById('quantity').addEventListener('change', function() {
            const max = parseInt(this.getAttribute('max'));
            const value = parseInt(this.value);
            
            if (value > max) {
                this.value = max;
                alert('Maximum available stock is ' + max);
            }
            
            if (value < 1) {
                this.value = 1;
            }
        });
    </script>
</body>
</html>