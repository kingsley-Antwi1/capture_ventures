<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: " . BASE_URL . "dashboard.php");
    exit();
}
require_once __DIR__ . "/../../core/db_connect.php";

$error = '';
$success = '';
$step = isset($_SESSION['reset_step']) ? $_SESSION['reset_step'] : 'request';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['request_reset'])) {
        $username = trim($_POST['username'] ?? '');
        if ($username) {
            $stmt = $conn->prepare("SELECT username FROM users WHERE username = ?");
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows === 1) {
                $stmt->close();
                $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $_SESSION['reset_otp'] = $otp;
                $_SESSION['reset_username'] = $username;
                $_SESSION['reset_expires'] = time() + 600;
                $_SESSION['reset_step'] = 'otp';
                $step = 'otp';
            } else {
                $stmt->close();
                $error = 'Username not found';
            }
        } else {
            $error = 'Please enter your username';
        }
    } elseif (isset($_POST['verify_otp'])) {
        $otpInput = trim($_POST['otp_code'] ?? '');
        $storedOtp = $_SESSION['reset_otp'] ?? '';
        $expires = $_SESSION['reset_expires'] ?? 0;

        if (time() > $expires) {
            $error = 'OTP has expired. Please request a new one.';
            $_SESSION['reset_step'] = 'request';
            $step = 'request';
            unset($_SESSION['reset_otp'], $_SESSION['reset_username'], $_SESSION['reset_expires']);
        } elseif ($otpInput === $storedOtp) {
            $_SESSION['reset_step'] = 'reset';
            $step = 'reset';
        } else {
            $error = 'Invalid OTP code';
        }
    } elseif (isset($_POST['reset_password'])) {
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $username = $_SESSION['reset_username'] ?? '';

        if (!$username) {
            $error = 'Session expired. Please start over.';
            $_SESSION['reset_step'] = 'request';
            $step = 'request';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
            $update->bind_param("ss", $hash, $username);
            if ($update->execute()) {
                $success = 'Password reset successfully. Redirecting to login...';
                unset($_SESSION['reset_otp'], $_SESSION['reset_username'], $_SESSION['reset_expires'], $_SESSION['reset_step']);
            } else {
                $error = 'Something went wrong. Please try again.';
            }
            $update->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Forgot Password | Capture Venture</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  <main class="container">
    <div class="form-box">
      <header>
        <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Capture Ventures Logo" style="width: 80px; margin-bottom: 15px; border-radius: 12px;">
        <h1>Reset Password</h1>
      </header>

      <section>
        <?php if ($error): ?>
          <div style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; border: 1px solid rgba(239, 68, 68, 0.2);">
            ⚠️ <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>
        <?php if ($success): ?>
          <div style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; border: 1px solid rgba(16, 185, 129, 0.2);">
            ✅ <?= $success ?>
          </div>
          <script>setTimeout(function(){ window.location.href = '<?= BASE_URL ?>index.php'; }, 2000);</script>
        <?php elseif ($step === 'request'): ?>
          <p style="text-align:center; color:var(--muted); font-size:14px; margin: 0 0 20px;">Enter your username to reset your password</p>
          <form method="post">
            <div class="input-group">
              <input class="input" type="text" name="username" placeholder="Username" required autocomplete="username" autofocus>
            </div>
            <button class="btn" type="submit" name="request_reset">Reset Password</button>
          </form>

        <?php elseif ($step === 'otp'): ?>
          <p style="text-align:center; color:var(--muted); font-size:13px; margin: 0 0 10px;">Use the OTP below to verify your identity</p>
          <div style="text-align:center; font-size:2rem; letter-spacing:12px; font-weight:700; color:var(--brand); margin-bottom:16px; padding:12px; background:#e0e7ff; border-radius:10px;">
            <?= htmlspecialchars($_SESSION['reset_otp'] ?? '------') ?>
          </div>
          <p style="text-align:center; font-size:12px; color:var(--muted); margin-bottom:16px;">(OTP shown here — no email gateway configured)</p>
          <form method="post">
            <div class="input-group">
              <input class="input" type="text" name="otp_code" placeholder="Enter OTP code" required autofocus maxlength="6" style="text-align:center; font-size:1.3rem; letter-spacing:6px;">
            </div>
            <button class="btn" type="submit" name="verify_otp">Verify OTP</button>
          </form>

        <?php elseif ($step === 'reset'): ?>
          <p style="text-align:center; color:var(--muted); font-size:14px; margin: 0 0 20px;">Choose a new password for <strong><?= htmlspecialchars($_SESSION['reset_username'] ?? '') ?></strong></p>
          <form method="post">
            <div class="input-group">
              <input class="input" type="password" name="password" placeholder="New password (min 6 chars)" required minlength="6">
            </div>
            <div class="input-group">
              <input class="input" type="password" name="confirm_password" placeholder="Confirm password" required minlength="6">
            </div>
            <button class="btn" type="submit" name="reset_password">Update Password</button>
          </form>
        <?php endif; ?>

        <div style="text-align:center; margin-top:20px;">
          <a href="<?= BASE_URL ?>index.php" style="color: var(--brand); font-size: 13px; text-decoration: none;">Back to Sign In</a>
        </div>
      </section>

      <footer class="link">
        <p>Secure Enterprise Portal &copy; <?= date("Y") ?></p>
      </footer>
    </div>
  </main>
</body>
</html>
