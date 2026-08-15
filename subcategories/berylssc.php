<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beryl Semisweet Chocolate</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
    <script src="script.js"></script>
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
            margin-left: -100px;
            border-radius: 15px 15px 0 0;
        }
        button a {
            color: white;
            text-decoration: none;
        }
        button {
            background-color: #8b5a2b;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            margin-right: 10px;
        }
    </style>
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
                        <table align="center" width="80%">
                            <tr>
                                <td>
                                    <div class="content" align="center">
                                        <img src="chocolate/berylssc.jpg" alt="beryl">
                                        <h2>Beryl Semisweet Chocolate</h2>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <p><strong>
                                            Balanced Sweetness & Rich Cocoa Flavor – Semisweet chocolate offers a perfect harmony between deep cocoa richness and moderate sweetness. With a cocoa content typically ranging from 50% to 60%, it provides a smooth yet slightly bitter taste that appeals to a wide range of chocolate lovers.
                                        </strong></p>
                                        <p><strong>Price:</strong> ₱99.00</p>
                                        <p><strong>Stock Available:</strong> 100 pcs.</p>
                                        <form action="order.php" method="get">
                                            <label for="quantity"><strong>Quantity:</strong></label>
                                            <input type="number" id="quantity" name="quantity" min="1" value="1">
                                            <br><br>
                                            <button type="submit"><a href="order.php">Buy Now</a></button>
                                            <button><a href="product.php">Select More</a></button>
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
