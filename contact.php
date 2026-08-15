<?php
// You can add PHP logic here if needed, such as displaying dynamic content or retrieving data from a database.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="css/contact-styles.css">
    <script src="script.js"></script>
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
        <tr align="center">
            <td>
                <!-- Header -->
                <h1 class="header" style="padding-right: 200px;">
                    <img src="chocolate/logo1.jpg" alt="Logo" width="45px" height="45px">
                    <span style="color: darkgreen;">DM's Chocolate Shop</span>
                </h1>
            </td>
        </tr>
        <tr>
            <td align="center" style="padding-right: 200px;">
                <!-- Contact Section -->
                <h2>Owner's Information</h2>
                <img src="chocolate/me.jpg" alt="Owner Image" width="250" height="250">
                <p><strong>Name:</strong> DM Dapar Empas</p>
                <p><strong>Contact:</strong> dmchocolateshop@gmail.com</p>
                <p><strong>Facebook:</strong> 
                    <a href="https://www.facebook.com/dm.empas.9">DM's Chocolate Shop</a>
                </p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td align="center">
                <br><br><br>
                <footer style="padding-right: 200px; padding:  20px 200px 10px 0;">
                    <div style="display: flex; justify-content: center; align-items: center;">
                        <div>
                            <h3 style="margin-left: 250px;">Get in Touch</h3>
                            <p>Phone: 09350624599</p>
                            <p>Email: <a href="mailto:dmdaparempas@gmail.com">dmchocolateshop@gmail.com</a></p>
                            <p>Address: Brgy. Salimpono, Panaon, Mis. Occ, Philippines</p>
                        </div>
                        <div>
                            <h3>Follow Us</h3>
                            <a href="https://www.facebook.com/dm.empas.9" target="_blank"><i class='bx bxl-facebook'></i></a>
                            <a href="https://twitter.com/dm_empas" target="_blank"><i class='bx bxl-twitter'></i></a>
                            <a href="https://www.instagram.com/dm.empas/" target="_blank"><i class='bx bxl-instagram'></i></a>
                        </div>
                    </div>
                    <p style="text-align: center; font-size: 14px; margin-top: 10px;">&copy; 2025 DM's Chocolate Shop. All rights reserved.</p>
                </footer>
            </td>
        </tr>
    </table>
</body>
</html>
