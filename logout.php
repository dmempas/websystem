<?php
// Start the session (if not already started)
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to index.php
header("Location: index.php");
exit;
?>
<a href="login.php">Logout </a>