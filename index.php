<?php
// You can add any dynamic logic here, such as fetching products or customer data
// Example: Retrieve product data from database, if needed
// $products = fetchProductsFromDatabase(); // Example function to fetch products

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Home</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/styleindex.css">
    <script src="js/scriptindex.js"></script>
</head>

<body>
    <!-- Fixed sidebar outside the table -->
    <div class="sidebar">
        <ul>
            <li>
                <a href="index.php" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bxs-home'></i>
                    </span>
                    <span class="item-text">Home</span>
                </a>
            </li>
            <li>
                <a href="product.php" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bx-package'></i>
                    </span>
                    <span class="item-text">Products</span>
                </a>
            </li>
            <li>
                <a href="contact.php" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bxs-contact'></i>
                    </span>
                    <span class="item-text">Contact Us</span>
                </a>
            </li>
            <li>
                <a href="login.php" class="nav-link">
                    <span class="item-icon">
                        <i class='bx bx-log-in-circle'></i>
                    </span>
                    <span class="item-text">Login</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main content with margin to accommodate sidebar -->
    <div class="main-content">
        <table class="main-table">
            <tr align="center">
                <td>
                    <h1 class="header">
                        <img src="./chocolate/logo2.png" alt="Logo" width="45px" height="45px">
                        <span style="color: darkgreen;">DM's Chocolate Shop</span>
                    </h1>
                </td>
            </tr>

            <tr align="center">
                <td>
                    <div class="carousel">
                        <div id="slideshow-container" class="slideshow-container">
                            <!-- Images will be inserted here by JavaScript -->
                        </div>
                        <div class="description">
                            <table align="center">
                                <tr>
                                    <td width="900">
                                        <p>
                                            We are a leading provider of quality chocolates. Our mission is to provide the best services to our customers.
                                            At DM's Chocolate Shop, we bring you a world of chocolate delights, offering a diverse selection to satisfy every taste.
                                            From rich dark chocolate and creamy milk chocolate to exquisite white, ruby, vegan, bitter, sweetened, and unsweetened,
                                            we have something for every chocolate lover. Whether you're looking for handcrafted treats, premium truffles, 
                                            or the perfect gift, our shop is dedicated to delivering high-quality, delicious chocolates made with passion and the finest ingredients.
                                            Experience the joy of chocolate in every bite at DM's Chocolate Shop, where every piece tells a story of indulgence and craftsmanship!
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </td>
            </tr>

            <tr>
                <td align="center">
                    <footer style="padding: 20px;">
                        <div style="display: flex; justify-content: center; align-items: center;">
                            <div style="margin-right: 20px;">
                                <h3>Get in Touch</h3>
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
                        <p style="text-align: center;">&copy; 2025 DM's Chocolate Shop. All rights reserved.</p>
                    </footer>
                </td>
            </tr>
        </table>
    </div>

    <script>
        $(document).ready(function() {
            // Array of image paths
            let images = [
                "chocolate/choco3.webp",
                "chocolate/chocoin.jpg",
                "chocolate/chocoind.jpg",
                "chocolate/dark.jpg",
            ];
            
            // Add all images to the container
            $.each(images, function(index, src) {
                let imgClass = index === 0 ? 'active' : ''; // First image is active
                $('#slideshow-container').append(`<img src="${src}" class="${imgClass}" alt="Chocolate Image ${index+1}">`);
            });
            
            // Function to rotate images
            function rotateImages() {
                let $active = $('.slideshow-container img.active');
                let $next = $active.next('img').length ? $active.next('img') : $('.slideshow-container img:first');
                
                $active.removeClass('active');
                $next.addClass('active');
            }
            
            // Set the interval for the slideshow
            setInterval(rotateImages, 3000);
        });
    </script>
</body>
</html>
