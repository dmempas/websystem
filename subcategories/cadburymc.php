<?php
// You can add PHP logic here, like retrieving product information or handling form data.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DM's Chocolate Shop - Product</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../css/ubcategory.css">
    <script src="../js/subcategory.js"></script>
</head>
<body class="margin-negative">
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
                        <img src="../chocolate/logo1.jpg" alt="Logo" width="45px" height="45px">
                        <span style="color: darkgreen;">DM's Chocolate Shop</span>
                    </h1>
                </div>
            </td>
        </tr>
        <center>  
            <tr align="center">
                <td>
                    <div class="carousel">
                        <div class="image-container">
                            <table align="center">
                                <tr>
                                    <table height="100%" width="50%">
                                        <td>
                                            <div class="content" align="center">
                                                <img src="../chocolate/cadburymc.jpg" alt="Cadbury Milk Chocolate" width="300px" height="300px">
                                                <h2>Cadbury Milk Chocolate</h2>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <p><strong>Creamy & Sweet Flavor – Milk chocolate is known for its smooth, velvety texture and balanced sweetness. The addition of milk gives it a mild, creamy taste that melts effortlessly on the tongue, making it a delightful treat for all ages.</strong></p>
                                                <p><strong>Price:</strong> ₱82.00</p>
                                                <p><strong>Stock Available:</strong> 70 pcs.</p>
                                                <form>
                                                    <label for="quantity"><strong>Quantity:</strong></label>
                                                    <input type="number" id="quantity" name="quantity" min="1" value="1">
                                                    <br><br>
                                                    <button type="button" onclick="proceedToOrder()">Buy Now</button>
                                                    <button type="button" onclick="location.href='product.php'">Select More</button>
                                                </form>
                                            </div>
                                        </td>
                                    </table>
                                </tr>
                            </table>
                        </div>
                    </div>
                </td>
            </tr>
        </center>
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
