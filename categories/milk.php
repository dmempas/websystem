<?php
// Optional: PHP logic for session, DB connection, etc.
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Milk Chocolate</title>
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
                  <span class="item-icon"><i class='bx bxs-home'></i></span>
                  <span class="item-text">Home</span>
                </a>
              </li>
              <li>
                <a href="../product.php" class="nav-link">
                  <span class="item-icon"><i class='bx bx-package'></i></span>
                  <span class="item-text">Products</span>
                </a>
              </li>
              <li>
                <a href="../contact.php" class="nav-link">
                  <span class="item-icon"><i class='bx bxs-contact'></i></span>
                  <span class="item-text">Contact Us</span>
                </a>
              </li>
              <li>
                <a href="../login.php" class="nav-link">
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
        <div>
          <h1 class="header">
            <img src="../chocolate/logo2.png" alt="Logo" width="45px" height="45px">
            <span style="color: darkgreen;">DM's Chocolate Shop</span>
          </h1>
          <hr>
        </div>
      </td>
    </tr>

    <tr align="center">
      <td>
        <div class="carousel">
          <div class="image-container">
            <table align="center">
              <tr>
                <td style="text-align: center;">
                  <a href="../subcategories/cadburymc.php">
                    <img src="../chocolate/cadburymc.jpg" width="250" height="250" alt="Product 1">
                    <h3>Cadbury Milk Chocolate</h3>
                  </a>
                </td>
                <td style="text-align: center;">
                  <a href="../subcategories/hersheysmc.php">
                    <img src="../chocolate/hersheysmc.png" width="250" height="250" alt="Product 2">
                    <h3>Hersheys Milk Chocolate</h3>
                  </a>
                </td>
                <td style="text-align: center;">
                  <a href="..subcategories/milindtmc.php">
                    <img src="../chocolate/milkamc.jpg" width="250" height="250" alt="Product 3">
                    <h3>Milka Milk Chocolate</h3>
                  </a>
                </td>
                <td style="text-align: center;">
                  <a href="../subcategories/kissesmc.php">
                    <img src="../chocolate/kissesmic.jpg" width="250" height="250" alt="Product 4">
                    <h3>Kisses Milk Chocolate</h3>
                  </a>
                </td>
              </tr>
            </table>
          </div>
        </div>
      </td>
    </tr>

    <tr>
      <td>
        <div class="footer" align="center"><br><br><br>
          <footer><pre>&copy; 2025 DM's Chocolate Shop. All rights reserved.</pre></footer>
        </div>
      </td>
    </tr>
  </table>
</body>
</html>
