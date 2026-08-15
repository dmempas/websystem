<?php
// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Get category ID from URL
$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get category name
$category_name = "Products";
$sql_category = "SELECT category_name FROM category WHERE category_id = $category_id";
$result_category = $conn->query($sql_category);
if ($result_category->num_rows > 0) {
    $category = $result_category->fetch_assoc();
    $category_name = $category['category_name'];
}

// Get products in this category
$sql_products = "SELECT * FROM products WHERE category_id = $category_id ORDER BY product_name";
$products = $conn->query($sql_products);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category_name; ?> - DM's Chocolate Shop</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/style.css">
    <script src="script.js"></script>
</head>
<style>
    .content {
        margin-left: 300px;
        text-align: center;
    }
    
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: -20px;
    }
    
    /* Product Grid */
    .product-container {
        background: #fff;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        max-width: 1000px;
        margin-left: 250px;
        margin-right: auto;
        padding: 20px;
    }
    
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .product-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: transform 0.3s;
        text-align: center;
        padding-bottom: 10px;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
    }
    
    .product-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }
    
    .product-info {
        padding: 10px;
    }
    
    .product-title {
        font-weight: bold;
        margin-bottom: 5px;
        font-size: 16px;
    }
    
    .product-price {
        color: #5c3d2e;
        font-weight: bold;
    }
    
    .view-btn {
        background-color: #8b5a2b;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
        display: inline-block;
        margin-top: 8px;
        text-decoration: none;
    }
    
    .view-btn:hover {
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
    
    /* Category title */
    .category-title {
        font-size: 28px;
        color: #5c3d2e;
        margin: 20px 0;
        text-align: center;
    }
    
    .header {
        width: 1500px;
        height: 70px;
        justify-content: center;
        align-items: center;
    }
    
    .header img {
        margin-left: 10px;
        margin-top: 0.5rem;
    }
    
    /* Links */
    a {
        color: #5c3d2e;
        text-decoration: none;
        font-weight: bold;
    }
    
    a:hover {
        text-decoration: underline;
    }
    
    .view-btn:hover {
        text-decoration: none;
    }
    
    footer {
        padding-top: 10rem;
    }
    
    /* Footer */
    .footer {
        margin-left: 400px;
        color: bisque;
        text-align: center;
        border-radius: 5px;
        position: fixed;
        bottom: 0;
        width: calc(100% - 270px);
    }
</style>

<body>
    <table align="center">
        <tr>
            <td rowspan="4" valign="center" width="250px">
                <div class="container">
                    <div class="sidebar" v-align="top">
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
                </div>
            </td>
        </tr>
        
        <!-- Header -->
        <tr align="center">
            <td>
                <h1 class="header">
                    <img src="chocolate/logo1.jpg" alt="Logo" width="45px" height="45px">
                    <span style="color: darkgreen;">DM's Chocolate Shop</span>
                </h1>
            </td>
        </tr>
        
        <!-- Products -->
        <tr align="center">
            <td>
                <div class="product-container">
                    
                    
                    <h2 class="category-title"><?php echo $category_name; ?> Products</h2>
                    
                    <div class="product-grid">
                        <?php
                        if ($products->num_rows > 0) {
                            while($product = $products->fetch_assoc()) {
                                // Fix image path if needed
                                $imagePath = $product["image_path"];
                                if (strpos($imagePath, '../') === 0) {
                                    $imagePath = substr($imagePath, 3); // Remove '../' prefix
                                }
                                
                                echo '<div class="product-card">
                                        <img src="' . $imagePath . '" alt="' . $product["product_name"] . '">
                                        <div class="product-info">
                                            <div class="product-title">' . $product["product_name"] . '</div>
                                            <div class="product-price">₱' . number_format($product["price"], 2) . '</div>
                                            <p>Stock: ' . $product["stock_quantity"] . '</p>
                                            <a href="product_detail.php?id=' . $product["product_id"] . '" class="view-btn">View Details</a>
                                        </div>
                                      </div>';
                            }
                        } else {
                            echo "<p>No products found in this category.</p>";
                        }
                        ?>
                    </div>
                </div>
            </td>
        </tr>
        
        <!-- Footer -->
        <tr>
            <td align="center">
                <br><br><br>
                <footer style="padding: 20px;">
                    <div style="display: flex; justify-content: center; align-items: center;">
                        <div style="margin-right: 20px;">
                            <h3>Get in Touch</h3>
                            <p>Phone: 09350624599</p>
                            <p>Email: <a href="mailto:dmchocolateshop@gmail.com">dmchocolateshop@gmail.com</a></p>
                            <p>Address: Brgy. Salimpono, Panaon, Mis. Occ, Philippines</p>
                        </div>
                        <div>
                            <h3>Follow Us</h3>
                            <a href="https://www.facebook.com/dm.empas.9" target="_blank"><i class='bx bxl-facebook'></i></a>
                            <a href="https://twitter.com/dm_empas" target="_blank"><i class='bx bxl-twitter'></i></a>
                            <a href="https://www.instagram.com/dm.empas/" target="_blank"><i class='bx bxl-instagram'></i></a>
                        </div>
                    </div>
                    <p style="text-align: center; font-size: 14px; margin-top: 20px;">© 2025 DM's Chocolate Shop. All rights reserved.</p>
                </footer>
            </td>
        </tr>
    </table>
</body>
</html>