<?php
// ============================================================
// DATABASE CONNECTION - AUTO-DETECT ENVIRONMENT
// ============================================================
if(!defined('BASE_PATH')) define('BASE_PATH', dirname(__DIR__) . '/');
if(!defined('BASE_URL')) define('BASE_URL', '/capture_ventures/');

$is_localhost = in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1']) || $_SERVER['HTTP_HOST'] == 'localhost';

if ($is_localhost) {
    // 🏠 LOCALHOST / XAMPP SETTINGS
    $servername = "127.0.0.1";
    $username = "root";
    $password = "";
    $database = "capture_ventures_db";
}
else {
    // 🚀 PRODUCTION / ONLINE SETTINGS (InfinityFree)
    // Update these once you have your hosting account details
    $servername = "sql300.infinityfree.com"; 
    $username   = "if0_41461146";      
    $password   = "ZunO4rARG8b6c";   
    $database   = "if0_41461146_captureventures";     
}

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    error_log("DB Connection failed: " . $conn->connect_error);
    die("Database connection error. Please contact admin.");
}
// Note: No closing PHP tag - prevents whitespace output that corrupts binary downloads
?>
