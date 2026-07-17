<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
include __DIR__ . "/../../core/db_connect.php";

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_res = $check_stmt->get_result();

    if ($check_res->num_rows > 0) {
        $check_stmt->close();
        header("Location: register.php?error=" . urlencode("Username already exists"));
        exit();
    }
    $check_stmt->close();

    $insert_stmt = $conn->prepare("INSERT INTO users (username, password, role, is_approved, contact, hometown, religion, country) VALUES (?, ?, 'cashier', 0, ?, ?, ?, ?)");
    $contact = trim($_POST['contact']);
    $hometown = trim($_POST['hometown']);
    $religion = trim($_POST['religion']);
    $country = trim($_POST['country']);
    $insert_stmt->bind_param("ssssss", $username, $password, $contact, $hometown, $religion, $country);
    $insert_stmt->execute();
    $insert_stmt->close();
    
    // LOG REGISTRATION ACTIVITY
    date_default_timezone_set('Africa/Accra');
    $log_time = date('Y-m-d H:i:s');
    $log_action = "Registration";
    $log_desc = "New staff account created (Pending Approval): $username";
    
    $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, 'cashier', ?, ?, ?)");
    $log_stmt->bind_param("ssss", $username, $log_action, $log_desc, $log_time);
    $log_stmt->execute();
    $log_stmt->close();
    
    header("Location: index.php?msg=" . urlencode("Account created. Please wait for Admin approval."));
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .container { max-width: 450px !important; }
    .input { margin-bottom: 12px; }
  </style>
</head>
<body>
<div class="container">
  <div class="form-box">
    <h2>Staff Registration</h2>
    <?php if(isset($_GET['error'])) echo "<p style='color:red;'>".htmlspecialchars($_GET['error'])."</p>"; ?>
    <form method="post">
      <input class="input" type="text" name="username" placeholder="Username" required>
      <input class="input" type="password" name="password" placeholder="Password" required>
      <input class="input" type="text" name="contact" placeholder="Contact Number (e.g. 024xxxxxxx)" required>
      <input class="input" type="text" name="hometown" placeholder="Home Town" required>
      <input class="input" type="text" name="religion" placeholder="Religion (e.g. Christian, Muslim)" required>
      <input class="input" type="text" name="country" placeholder="Country" value="Ghana" required>
      <button class="btn" type="submit" name="register" style="width:100%; margin-top:10px;">Register Account</button>
    </form>
    <div class="link"><a href="index.php">Already have account? Sign in</a></div>
  </div>
</div>
</body>
</html>
