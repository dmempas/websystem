<?php
// Sample product details, you can fetch these from a database in the future.
$product = [
    'name' => "Lindt Unsweetened Chocolate",
    'image' => "chocolate/lindtunsc.jpg",
    'description' => "Packed with Antioxidants & Nutrients – With no added sugar or dairy, unsweetened chocolate is rich in antioxidants, fiber, and essential minerals like iron and magnesium, offering potential health benefits for those who enjoy its pure cocoa intensity.",
    'price' => "₱105.00",
    'stock' => 50,
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lindt Unsweetened Chocolate</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/subcategories.css">
    <script src="../js/subcategory.js"></script>
</head>
<body class="margin-left-200">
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
                                        <img src="<?php echo $product['image']; ?>" alt="lindt" width="300px" height="300px">
                                        <h2><?php echo $product['name']; ?></h2>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <p><strong><?php echo $product['description']; ?></strong></p>
                                        <p><strong>Price:</strong> <?php echo $product['price']; ?></p>
                                        <p><strong>Stock Available:</strong> <?php echo $product['stock']; ?> pcs.</p>
                                        <form>
                                            <label for="quantity"><strong>Quantity:</strong></label>
                                            <input type="number" id="quantity" name="quantity" min="1" value="1">
                                            <br><br>
                                            <button type="button" onclick="proceedToOrder()">Buy Now</button>
                                            <button type="button" onclick="location.href='product.php'">Select More</button>
                                        </form>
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
