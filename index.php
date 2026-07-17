<?php
session_start();
if (isset($_SESSION['username'])) {
  header("Location: dashboard.php");
  exit();
}
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Capture Venture</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
  <main class="container">
    <div class="form-box">
      <header>
        <img src="assets/img/logo.png" alt="Capture Ventures Logo" style="width: 100px; margin-bottom: 20px; border-radius: 12px; filter: drop-shadow(0 0 15px rgba(99, 102, 241, 0.4));">
        <h1>Capture Ventures</h1>
        <p>Enterprise Management System</p>
      </header>
      
      <section>
        <h2>🔐 Sign In</h2>
        <?php if ($error): ?>
          <div style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; border: 1px solid rgba(239, 68, 68, 0.2);">
            ⚠️ <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['msg'])): ?>
          <div style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; border: 1px solid rgba(16, 185, 129, 0.2);">
            ✅ <?= htmlspecialchars($_GET['msg']) ?>
          </div>
        <?php endif; ?>

        <form method="post" action="modules/Control_Panel/authenticate.php">
          <div class="input-group">
            <input class="input" type="text" name="username" placeholder="Username" required autocomplete="username">
          </div>
          <div class="input-group">
            <input class="input" type="password" name="password" placeholder="Password" required autocomplete="current-password">
          </div>
          <button class="btn" type="submit" name="login">Login to Dashboard</button>
          <div style="text-align:center; margin-top:12px;">
            <a href="modules/Control_Panel/forgot_password.php" style="color: var(--brand); font-size: 13px; text-decoration: none;">Forgot Password?</a>
          </div>
        </form>
      </section>

      <footer class="link">
        <p>Secure Enterprise Portal &copy; <?= date("Y") ?></p>
        <span style="opacity: 0.6; font-size: 11px;">Contact Admin to create an account</span>
      </footer>
    </div>
  </main>
</body>

</html>