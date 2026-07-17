<?php
session_start();
include __DIR__ . "/../../core/db_connect.php";

if(isset($_SESSION['username'])){
    date_default_timezone_set('Africa/Accra');
    $log_user = $_SESSION['username'];
    $log_role = $_SESSION['role'] ?? 'staff';
    $log_action = "Logout";
    $log_desc = "Logged out of the system";
    $log_time = date('Y-m-d H:i:s');
    mysqli_query($conn, "INSERT INTO activity_log (username, role, action, description, timestamp) VALUES ('$log_user', '$log_role', '$log_action', '$log_desc', '$log_time')");
}

session_destroy();
header("Location: " . BASE_URL . "index.php");
exit();
?>
