<?php
// Start the session to access session variables
session_start();
// You can add PHP logic here if needed, such as displaying dynamic content or retrieving data from a database.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dark Chocolate</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../css/category-styles.css">
    <script src="../js/category-script.js"></script>
</head>
<body>
    <table align="center">
        <tr>
            <td rowspan="4" valign="center" width="250px">
                <div class="container">
                    <div class="sidebar">
                        <ul>
                            <li>
                                <a href="../index.php" class="nav-link">
                                    <span class="item-icon">
                                        <i class='bx bxs-home'></i>
                                    </span><span class="item-text">Home</span>
                                </a>
                            </li>

                            <li>
                                <a href="../product.php" class="nav-link active">
                                    <span class="item-icon">
                                        <i class='bx bx-package'></i>
                                    </span><span class="item-text">Products</span>
                                </a>
                            </li>

                            <li>
                                <a href="../contact.php" class="nav-link">
                                    <span class="item-icon">
                                        <i class='bx bxs-contact'></i>
                                    </span><span class="item-text">Contact Us</span>
                                </a>
                            </li>

                            <li>
                                <a href="../cart.php" class="nav-link">
                                    <span class="item-icon">
                                        <i class='bx bx-cart'></i>
                                    </span><span class="item-text">Cart</span>
                                </a>
                            </li>

                            <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
                                <li>
                                    <a href="../profile.php" class="nav-link">
                                        <span class="item-icon">
                                            <i class='bx bx-user'></i>
                                        </span><span class="item-text">Profile</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="../logout.php" class="nav-link">
                                        <span class="item-icon">
                                            <i class='bx bx-log-out-circle'></i>
                                        </span><span class="item-text">Logout</span>
                                    </a>
                                </li>
                            <?php else: ?>
                                <li>
                                    <a href="../login.php" class="nav-link">
                                        <span class="item-icon">
                                            <i class='bx bx-log-in-circle'></i>
                                        </span><span class="item-text">Login</span>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </td>
        </tr>
        <tr align="center">
            <td>
                <div>
                    <h1 class="header">
                        <img src="../chocolate/logo2.png" alt="Logo" width="45px" height="45px">
                        <span style="color: darkgreen;">DM's Chocolate Shop</span>
                    </h1>
                    <hr>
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
                                    <td style="text-align: center;">
                                        <a href="../subcategories/cadburydc.php">
                                            <img src="../chocolate/cadburydarc.jpg" width="250" height="250" alt="Product 1"> 
                                            <h3>Cadbury Royal Dark Chocolate</h3>
                                        </a>
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="../subcategories/hersheysdc.php">
                                            <img src="../chocolate/hersheysdarc.png" width="250" height="250" alt="Product 2">
                                            <h3> Hersheys Special Dark Chocolate</h3>
                                        </a>
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="../subcategories/dutchedc.php">
                                            <img src="../chocolate/dutchedc.png" width="250" height="250" alt="Product 3">
                                            <h3>Dutche Dark Chocolate</h3> 
                                        </a>
                                    </td>
                                    <td style="text-align: center;">
                                        <a href="../subcategories/amuldc.php">
                                            <img src="../chocolate/amuldc.jpg" width="250" height="250" alt="Product 4">
                                            <h3>Amul Dark Chocolate</h3> 
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </td>
            </tr>
            <td>
                <div class="footer" align="center">
                    <br><br><br>
                    <footer><pre>&copy; 2025 DM's Chocolate Shop. All rights reserved.</pre></footer>
                </div>
            </td>
        </center> 
    </table>
</body>
</html>
<style>
    /* Sidebar specific styles for category pages */
    .sidebar {
        background-color: #f5efe6;
        width: 250px;
        height: 100%;
        padding: 20px 0;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar ul li {
        margin-bottom: 10px;
    }

    .sidebar .nav-link {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: #5c3d2e;
        text-decoration: none;
        transition: all 0.3s ease;
        border-radius: 5px;
        margin: 0 10px;
    }

    .sidebar .nav-link:hover {
        background-color: #e0d3c3;
    }

    .sidebar .nav-link.active {
        background-color: #8b5a2b;
        color: white;
    }

    .sidebar .item-icon {
        margin-right: 10px;
        font-size: 20px;
        width: 20px;
        text-align: center;
    }

    .sidebar .item-text {
        font-size: 16px;
    }

    /* Fix for the container */
    .container {
        height: 100%;
        display: flex;
        flex-direction: column;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get the current page filename
        const currentPage = window.location.pathname.split('/').pop();
        
        // Set active class for the appropriate sidebar link
        const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');
        sidebarLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href.includes('product.php') || href.includes('categories')) {
                // This is a product-related link, so make it active
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    });
</script>
