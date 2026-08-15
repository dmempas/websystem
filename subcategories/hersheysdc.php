<?php
// You can add PHP logic here if needed, such as dynamically displaying product details.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hershey's Special Dark Chocolate</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="../css/subcategory.css">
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
                        <img src="chocolate/logo1.jpg" alt="Logo" width="45px" height="45px">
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
                                    <td>
                                        <div class="content" align="center">
                                            <img src="chocolate/hersheysdc.jpg" alt="hershey" width="300px" height="300px">
                                            <h2>Hershey's Special Dark Chocolate</h2>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <p><strong>Accessible Dark Chocolate Experience – Hershey's Special Dark offers a milder dark chocolate flavor that's approachable for those new to dark chocolate. It balances cocoa intensity with just enough sweetness for a smooth, enjoyable taste.</strong></p>
                                            <p><strong>Price:</strong> ₱78.00</p>
                                            <p><strong>Stock Available:</strong> 85 pcs.</p>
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
