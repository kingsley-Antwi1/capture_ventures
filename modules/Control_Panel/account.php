<?php
require_once __DIR__ . "/../../includes/header.php";
include __DIR__ . "/../../core/db_connect.php";

$session_user = $_SESSION['username'];
$session_role = $_SESSION['role'];
$msg = $_SESSION['toast_msg'] ?? ''; 
$error = $_SESSION['toast_error'] ?? '';
unset($_SESSION['toast_msg'], $_SESSION['toast_error']);

// Determine target user (Admins can view others via GET)
$target_id = isset($_GET['id']) ? (int)$_GET['id'] : null;
$viewing_self = true;

if ($target_id && $session_role === 'admin') {
    $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->bind_param("i", $target_id); $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $username = $res->fetch_assoc()['username'];
        $viewing_self = ($username === $session_user);
    } else {
        $username = $session_user; // Default back if ID invalid
    }
    $stmt->close();
} else {
    $username = $session_user;
}

// Handle Password Update (PRESERVED LOGIC)
if (isset($_POST['update_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if ($new_pass !== $confirm_pass) {
        $_SESSION['toast_error'] = "New passwords do not match!";
        header("Location: account.php" . ($target_id ? "?id=" . $target_id : ""));
        exit();
    } else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username); $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc(); $stmt->close();

        if (!$viewing_self || password_verify($current_pass, $row['password'])) {
            $hashed_new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $upd = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
            $upd->bind_param("ss", $hashed_new_pass, $username);
            
            if ($upd->execute()) { 
                $_SESSION['toast_msg'] = $viewing_self ? "Password updated successfully!" : "User password updated by Administrative override!"; 
            } else { 
                $_SESSION['toast_error'] = "System error updating password."; 
            }
            
            $upd->close();
            header("Location: account.php" . ($target_id ? "?id=" . $target_id : ""));
            exit();
        } else { 
            $_SESSION['toast_error'] = "Current password is incorrect!"; 
            header("Location: account.php" . ($target_id ? "?id=" . $target_id : ""));
            exit();
        }
    }
}

// Handle Profile Picture Upload
if (isset($_POST['upload_picture']) && isset($_FILES['profile_picture'])) {
    if (!$viewing_self) {
        $_SESSION['toast_error'] = "You cannot change another user's profile picture.";
    } else {
        $file = $_FILES['profile_picture'];
        if ($file['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            if (in_array($file['type'], $allowed_types)) {
                if ($file['size'] <= 5 * 1024 * 1024) { // 5MB limit
                    $target_dir = 'uploads/profiles/';
                    if (!file_exists($target_dir)) {
                        @mkdir($target_dir, 0755, true); // Create directory and subdirectories if needed
                    }
                    
                    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $new_filename = $target_dir . $username . '_' . time() . '.' . $ext;
                    
                    if (move_uploaded_file($file['tmp_name'], $new_filename)) {
                        @chmod($new_filename, 0644); // Fix broken images by making them publicly readable
                        $upd_pic = $conn->prepare("UPDATE users SET profile_picture = ? WHERE username = ?");
                        $upd_pic->bind_param("ss", $new_filename, $username);
                        if ($upd_pic->execute()) {
                            $_SESSION['toast_msg'] = "Profile picture updated successfully!";
                        } else {
                            $_SESSION['toast_error'] = "Database error updating picture.";
                        }
                        $upd_pic->close();
                    } else {
                        $_SESSION['toast_error'] = "Failed to move uploaded file.";
                    }
                } else {
                    $_SESSION['toast_error'] = "File size exceeds 5MB limit.";
                }
            } else {
                $_SESSION['toast_error'] = "Invalid file type. Only JPG, PNG, WEBP, and GIF are allowed.";
            }
        } else {
            $_SESSION['toast_error'] = "Error uploading file.";
        }
    }
    
    header("Location: account.php" . ($target_id ? "?id=" . $target_id : ""));
    exit();
}

// Fetch User Info
$stmt = $conn->prepare("SELECT username, role, is_approved, contact, hometown, religion, country, profile_picture FROM users WHERE username = ?");
$stmt->bind_param("s", $username); $stmt->execute();
$user_info = $stmt->get_result()->fetch_assoc(); $stmt->close();
?>

<style>
    .account-grid {
        display: grid; 
        grid-template-columns: 1fr 1.2fr; 
        gap: 30px; 
        align-items: start;
    }
    .profile-header-flex {
        display: flex; 
        align-items: flex-end; 
        gap: 20px; 
        margin-bottom: 20px;
    }
    .upload-action-flex {
        display: flex;
        gap: 10px;
    }

    @media (max-width: 900px) {
        .account-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }
    
    @media (max-width: 480px) {
        .profile-header-flex {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        .upload-action-flex {
            flex-wrap: wrap;
        }
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="margin: 0; display: flex; align-items: center; gap: 10px;">
        <span>👤</span> <?= $viewing_self ? "My Profile Control" : "Staff Profile: " . htmlspecialchars($username) ?>
    </h2>
    <div style="display: flex; gap: 10px;">
        <?php if(!$viewing_self): ?>
            <a href="manage_users.php" class="btn btn-dark" style="font-size: 11px; padding: 6px 14px; text-transform: uppercase;">Back to Users</a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-dark" style="font-size: 11px; padding: 6px 14px; text-transform: uppercase; letter-spacing: 0.5px;">Return to Hub</a>
    </div>
</div>

<div class="account-grid">
    
    <!-- PROFILE IDENTIFICATION CARD -->
    <div style="background: var(--card); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--glass-border); overflow: hidden;">
        <div style="background: linear-gradient(135deg, var(--brand), #4f46e5); height: 100px; position: relative;"></div>
        <div style="padding: 0 25px 30px; margin-top: -40px; position: relative;">
            <div class="profile-header-flex">
                <div style="width: 80px; height: 80px; background: #000; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 35px; box-shadow: 0 4px 12px rgba(0,0,0,0.6); border: 4px solid var(--glass-border); overflow: hidden; flex-shrink: 0;">
                    <?php if (!empty($user_info['profile_picture']) && file_exists($user_info['profile_picture'])): ?>
                        <img src="<?= htmlspecialchars($user_info['profile_picture']) ?>" alt="Profile Picture" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        👤
                    <?php endif; ?>
                </div>
                
                <?php if($viewing_self): ?>
                <form method="post" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 8px; width: 100%;">
                    <label style="font-size: 10px; font-weight: 800; color: var(--muted); text-transform: uppercase;">Update Avatar</label>
                    <div class="upload-action-flex">
                        <input type="file" name="profile_picture" accept="image/*" required style="font-size: 11px; color: var(--muted); max-width: 100%; flex: 1;">
                        <button type="submit" name="upload_picture" class="btn btn-brand" style="padding: 4px 12px; font-size: 11px; white-space: nowrap;">Upload</button>
                    </div>
                </form>
                <?php endif; ?>
            </div>

            <h3 style="margin: 0; font-size: 20px; font-weight: 800;"><?= htmlspecialchars($user_info['username']) ?></h3>
            <div style="font-size: 12px; color: var(--muted); font-weight: 700; text-transform: uppercase; margin-bottom: 20px;"><?= ucfirst($user_info['role']) ?> Level Access</div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; border-top: 1px solid var(--glass-border); padding-top: 20px;">
                <div>
                    <label style="display:block; font-size:10px; font-weight:800; color:var(--muted); text-transform:uppercase; margin-bottom:4px;">Verification</label>
                    <?php if($user_info['is_approved']): ?>
                        <span style="display: inline-flex; align-items: center; gap: 4px; color: #10b981; font-weight: 800; font-size: 11px; background: rgba(16,185,129,0.1); padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(16,185,129,0.2);">✓ Approved</span>
                    <?php else: ?>
                        <span style="display: inline-flex; align-items: center; gap: 4px; color: var(--danger); font-weight: 800; font-size: 11px; background: rgba(239,68,68,0.1); padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(239,68,68,0.2);">🕙 Pending</span>
                    <?php endif; ?>
                </div>
                <div>
                    <label style="display:block; font-size:10px; font-weight:800; color:var(--muted); text-transform:uppercase; margin-bottom:4px;">Direct Contact</label>
                    <span style="font-weight: 700; font-size: 14px;"><?= htmlspecialchars($user_info['contact']) ?></span>
                </div>
                <div>
                    <label style="display:block; font-size:10px; font-weight:800; color:var(--muted); text-transform:uppercase; margin-bottom:4px;">Home Base</label>
                    <span style="font-weight: 700; font-size: 14px;"><?= htmlspecialchars($user_info['hometown'] ?: 'N/A') ?></span>
                </div>
                <div>
                    <label style="display:block; font-size:10px; font-weight:800; color:var(--muted); text-transform:uppercase; margin-bottom:4px;">Region/Nation</label>
                    <span style="font-weight: 700; font-size: 14px;"><?= htmlspecialchars($user_info['country'] ?: 'Ghana') ?></span>
                </div>
                <div style="grid-column: span 2;">
                    <label style="display:block; font-size:10px; font-weight:800; color:var(--muted); text-transform:uppercase; margin-bottom:4px;">Religious Identity</label>
                    <span style="font-weight: 700; font-size: 14px;"><?= htmlspecialchars($user_info['religion'] ?: 'Unspecified') ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- SECURITY / PASSWORD PANEL -->
    <div style="background: var(--card); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--glass-border); padding: 30px;">
        <h4 style="margin: 0 0 20px; font-size: 18px; display: flex; align-items: center; gap: 10px;">
            <span>🛡️</span> <?= $viewing_self ? "Security Credentials" : "Admin Override: Reset Password" ?>
        </h4>
        
        <?php if($msg): ?>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: '<?= addslashes($msg) ?>',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                });
            </script>
        <?php endif; ?>

        <?php if($error): ?>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: '<?= addslashes($error) ?>',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 4000
                    });
                });
            </script>
        <?php endif; ?>

        <form method="post" style="display: flex; flex-direction: column; gap: 20px;">
            <?php if($viewing_self): ?>
            <div>
                <label style="display: block; font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Existing Password</label>
                <input type="password" name="current_password" class="input" placeholder="••••••••" required>
            </div>
            <?php else: ?>
                <div style="background: rgba(99, 102, 241, 0.05); padding: 12px; border-radius: 8px; font-size: 12px; color: var(--brand); border-left: 3px solid var(--brand);">
                    ℹ️ You are performing an Administrative reset. Existing password is not required.
                </div>
            <?php endif; ?>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">New Secure Password</label>
                    <input type="password" name="new_password" class="input" placeholder="New Secret" required>
                </div>
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Verify Password</label>
                    <input type="password" name="confirm_password" class="input" placeholder="Repeat Secret" required>
                </div>
            </div>

            <button type="submit" name="update_password" class="btn btn-brand" style="justify-content: center; padding: 16px; margin-top: 10px; font-weight: 800; font-size: 14px; box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.2);">
                <?= $viewing_self ? "Update Login Credentials →" : "Direct Override: Update User Password →" ?>
            </button>
        </form>
    </div>
</div>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
