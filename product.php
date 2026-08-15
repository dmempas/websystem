<?php
// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Get categories
$sql_categories = "SELECT * FROM category";
$categories = $conn->query($sql_categories);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Home</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/product-styles.css">
    <script src="js/product-script.js"></script>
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
        
        <!-- Carousel -->
        <tr align="center">
            <td>
                <div class="carousel">
                    <div class="image-container">
                        <table align="center">
                            <tr>
                                <td style="text-align: center;">
                                    <a href="category_products.php?id=1">
                                        <img src="chocolate/dark.jpg" alt="Dark Chocolate" height="200px" width="200px"><br>Dark Chocolate
                                    </a>
                                </td>
                                <td style="text-align: center;">
                                    <a href="category_products.php?id=3">
                                        <img src="chocolate/white.jpg" alt="White Chocolate" height="200px" width="200px"><br>Milk Chocolate
                                    </a>
                                </td>
                                <td style="text-align: center;">
                                    <a href="category_products.php?id=2">
                                        <img src="chocolate/milkchocolate.jpg" alt="Milk Chocolate" height="200px" width="200px"><br>White Chocolate
                                    </a>
                                </td>
                                <td style="text-align: center;">
                                    <a href="category_products.php?id=4">
                                        <img src="chocolate/bittersweet.jpg" alt="Bittersweet Chocolate" height="200px" width="200px"><br>Bittersweet Chocolate
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td style="text-align: center;">
                                    <a href="category_products.php?id=5">
                                        <img src="chocolate/semisweet.webp" alt="Semi Sweet Chocolate" height="200px" width="200px"><br>Semi Sweet Chocolate
                                    </a>
                                </td>
                                <td style="text-align: center;">
                                    <a href="category_products.php?id=8">
                                        <img src="chocolate/ruby.jpg" alt="Ruby Chocolate" height="200px" width="200px"><br> Vegan Chocolate
                                    </a>
                                </td>
                                <td style="text-align: center;">
                                    <a href="category_products.php?id=6">
                                        <img src="chocolate/raw.jpg" alt="Unsweetened Chocolate" height="200px" width="200px"><br> Ruby Chocolate
                                    </a>
                                </td>
                                <td style="text-align: center;">
                                    <a href="category_products.php?id=7">
                                        <img src="chocolate/vegan.jpg" alt="Vegan Chocolate" height="200px" width="200px"><br>Unsweetened Chocolate
                                    </a>
                                </td>
                            </tr>
                        </table>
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