<?php
// Start session
session_start();

// Include database connection
require_once 'database/database.php';
$conn = dbcon();

// Check if user is already logged in
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
    // Redirect to appropriate page based on role
    if ($_SESSION['role'] == 'admin') {
        header("Location: dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

// Handle login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Validate input
    if (empty($username) || empty($password)) {
        $error_msg = "Username and password are required";
    } else {
        // Prepare SQL statement to prevent SQL injection
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            $error_msg = "Database error: " . $conn->error;
        } else {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();
                
                // Direct comparison for plain text passwords
                if ($password === $user['password']) {
                    // Set session variables
                    $_SESSION['logged_in'] = true;
                    $_SESSION['user_id'] = $user['user_id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['email'] = $user['email'];
                    
                    // Redirect based on role
                    if ($user['role'] == 'admin') {
                        // Check if there's a redirect URL stored in session
                        if (isset($_SESSION['redirect_after_login'])) {
                            $redirect_url = $_SESSION['redirect_after_login'];
                            unset($_SESSION['redirect_after_login']); // Clear the stored URL
                            header("Location: $redirect_url");
                        } else {
                            header("Location: dashboard.php");
                        }
                    } else {
                        header("Location: index.php");
                    }
                    exit();
                } else {
                    $error_msg = "Invalid password";
                }
            } else {
                $error_msg = "User not found";
            }
        }
    }
}

// Check if there's an error parameter in the URL
if (isset($_GET['error']) && $_GET['error'] == 'unauthorized') {
    $error_msg = "Please log in to access that page";
    
    // Store the referring page to redirect back after login
    if (isset($_SERVER['HTTP_REFERER'])) {
        $referer = $_SERVER['HTTP_REFERER'];
        $host = $_SERVER['HTTP_HOST'];
        
        // Only store the redirect if it's from the same host (to prevent open redirect vulnerability)
        if (strpos($referer, $host) !== false) {
            $parsed_url = parse_url($referer);
            $path = isset($parsed_url['path']) ? $parsed_url['path'] : '';
            
            // Extract the filename from the path
            $filename = basename($path);
            
            // Only store valid admin pages
            $admin_pages = ['dashboard.php', 'manage_products.php', 'manage_orders.php', 'transactions.php', 'manage_users.php'];
            if (in_array($filename, $admin_pages)) {
                $_SESSION['redirect_after_login'] = $filename;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DM's Chocolate Shop</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/login-style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">
    <script src="script.js"></script>
</head>
<style>/* Form Styling */
form {
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    width: 350px;
    text-align: center;
    margin-left: 550px;
    margin-top: 100px;
}
.header {
    width: 1500px;
    height: 70px;
    justify-content: center;
    align-items: center;
    margin-left:  50px;
}
.header img {
    margin-left: 500px;
    margin-top: 0.5rem;
}
.register {
    text-align: center;
    margin-top: 20px;
    
    
}
form label {
    display: block;
    margin: 10px 0 5px;
    font-weight: bold;
}

form input {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

form button {
    background: #8b5a2b;
    color: white;
    border: none;
    padding: 12px 20px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 5px;
    transition: background 0.3s ease-in-out;
    width: 100%;
}

form button:hover {
    background: #4d2c1d;
}

p {
    text-align: center;
    margin-top: 15px;
}

p a {
    color: #8b5a2b;
    text-decoration: none;
    font-weight: bold;
}

p a:hover {
    text-decoration: underline;
}
/* Footer */
.footer {
    margin-top: 50px;
}
</style>
<body>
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
    
    <h1 class="header">
        <img src="chocolate/logo1.jpg" alt="Logo" width="45px" height="45px">
        <span style="color: darkgreen;">DM's Chocolate Shop</span>
    </h1>
    
    <?php if (isset($error_msg)): ?>
        <p style="color: red; text-align: center; margin-top: 20px;"><?php echo htmlspecialchars($error_msg); ?></p>
    <?php endif; ?>
    
    <form action="login.php" method="POST">
        <h2>Login to Your Account</h2>
        
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
        
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        
        <button type="submit" name="login">Login</button>
        
        
    </form>
    
    <footer class="footer" style="padding: 20px;">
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
        <p style="text-align: center; font-size: 14px; margin-top: 20px;">&copy; 2025 DM's Chocolate Shop. All rights reserved.</p>
    </footer>
</body>
</html>
