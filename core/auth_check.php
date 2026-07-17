<?php
ob_start();
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set timezone
date_default_timezone_set("Africa/Accra");

// Database connection is needed for BASE_URL and other settings
require_once __DIR__ . "/db_connect.php";

// Redirect to login if not authenticated
// Except for login/index pages to avoid loops
$current_page = basename($_SERVER['PHP_SELF']);
$public_pages = ['index.php', 'login.php', 'authenticate.php', 'register.php'];

if (!isset($_SESSION['username']) && !in_array($current_page, $public_pages)) {
    header("Location: " . BASE_URL . "index.php?error=" . urlencode("Please login first"));
    exit();
}
?>
