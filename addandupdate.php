<?php
// You can include PHP code here to handle form submission if needed
// Example:
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     // Handle form data
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./cssstyle.css">
    <script src="script.js"></script>
    <style>
        /* Paste your style block here from original HTML */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .sidebar { top: 0; }
        .container {
            margin-left: 370px;
            padding: 30px;
            background: white;
            max-width: 800px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        h2 {
            color: #4A2C2A;
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #4A2C2A;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 5px;
            margin-top: 30px;
            cursor: pointer;
        }
        button:hover {
            background-color: #A35D5D;
        }
        .header {
            margin-left: 570px;
        }
        footer {
            text-align: center;
            padding: 10px;
            color: black;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
    </style>
</head>
<body>

<div class="sidebar">
        <ul>
            <li>
                <a href="index.html" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bxs-home'></i>
                    
                    </span><span class="item-text">Home</span>
                </a>
            </li>

            <li>
                <a href="product.html" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bx-package'></i>
                    <span class="item-text">Products</span>
                    </span>
                </a>
            </li>

            <li>
                <a href="contact.html" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bxs-contact'></i>
                    <span class="item-text">Contact Us</span>
                    </span>
                </a>
            </li>

            <li>
                <a href="login.html" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bx-log-in-circle'></i>
                    <span class="item-text">Login</span>
                    </span>
                </a>
            </li>
        </ul>
    </div>

<h1 class="header">
    <img src="chocolate/logo1.jpg" alt="logo" width="45px" height="45px">
    <font color="darkgreen">DM's Chocolate Shop</font>
</h1>

<div class="container">
    <h2>Add New Product</h2>
    <form action="process_add_product.php" method="POST" enctype="multipart/form-data">
        <label for="product-name">Chocolate Name:</label>
        <input type="text" name="product_name" id="product-name" placeholder="Enter product name" required>

        <label for="category">Category:</label>
        <select name="category" id="category">
            <option value="dark">Dark Chocolate</option>
            <option value="milk">Milk Chocolate</option>
            <option value="white">White Chocolate</option>
            <option value="bittersweet">Bittersweet Chocolate</option>
            <option value="semisweet">Semisweet Chocolate</option>
            <option value="unsweetened">Unsweetened Chocolate</option>
            <option value="vegan">Vegan Chocolate</option>
        </select>

        <label for="product-price">Product Price:</label>
        <input type="text" name="product_price" id="product-price" placeholder="Enter price (₱)" required>

        <label for="product-details">Product Details:</label>
        <textarea name="product_details" id="product-details" rows="4" cols="30" placeholder="Enter product details"></textarea>

        <label for="product-stock">Product Stock:</label>
        <input type="number" name="product_stock" id="product-stock" placeholder="Enter stock quantity" required>

        <label for="product-image">Product Image:</label>
        <input type="file" name="product_image" id="product-image" required>

        <button type="submit">Add Product</button>
        <button type="button" onclick="window.location.href='billing.php'">Back</button>
    </form>
</div>

<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
<hr>
<footer>
    <p>&copy; 2025 DM's Chocolate Shop. All rights reserved.</p>
</footer>

</body>
</html>
