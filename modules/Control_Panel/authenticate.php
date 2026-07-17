<?php
session_start();
include __DIR__ . "/../../core/db_connect.php";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // 1. Use Prepared Statement with specific columns for easier bind_result
    $stmt = $conn->prepare("SELECT username, password, role, is_approved FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    
    // More compatible way to fetch result
    $stmt->store_result();
    
    if($stmt->num_rows == 1){
        $stmt->bind_result($db_user, $db_pass, $db_role, $db_approved);
        $stmt->fetch();
        $stmt->close();

        // 2. Use password_verify() for secure password checking
        if (password_verify($password, $db_pass)) {

            if($db_approved == 0){
                header("Location: " . BASE_URL . "index.php?error=" . urlencode("Account pending Admin approval. Please wait."));
                exit();
            }

            $_SESSION['username'] = $db_user;
            $_SESSION['role'] = $db_role;

            // LOG LOGIN ACTIVITY
            date_default_timezone_set('Africa/Accra');
            $log_user = $db_user;
            $log_role = $db_role;
            $log_action = "Login";
            $log_desc = "Logged into the system";
            $log_time = date('Y-m-d H:i:s');

            // 3. Secure activity logging with prepared statement
            $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, ?, ?, ?, ?)");
            $log_stmt->bind_param("sssss", $log_user, $log_role, $log_action, $log_desc, $log_time);
            $log_stmt->execute();
            $log_stmt->close();

            header("Location: " . BASE_URL . "dashboard.php");
            exit();

        }else{
            header("Location: " . BASE_URL . "index.php?error=" . urlencode("Invalid password"));
            exit();
        }

    }else{
        $stmt->close();
        header("Location: " . BASE_URL . "index.php?error=" . urlencode("Invalid username"));
        exit();
    }
}
?>