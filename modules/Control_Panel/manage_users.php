<?php
require_once __DIR__ . "/../../core/auth_check.php";

// HANDLE POST ACTIONS BEFORE HEADER OUTPUT (PRG Pattern)
$msg = isset($_GET['msg']) ? $_GET['msg'] : "";
$error = isset($_GET['error']) ? $_GET['error'] : "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $redirect_msg = "";
    $redirect_err = "";

    if (isset($_POST['create_user'])) {
        $username = trim($_POST['username']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];

        $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $redirect_err = "Username already exists!";
            $check_stmt->close();
        } else {
            $check_stmt->close();
            $insert_stmt = $conn->prepare("INSERT INTO users (username, password, role, is_approved, contact, hometown, religion, country) VALUES (?, ?, ?, 1, ?, ?, ?, ?)");
            $contact = trim($_POST['contact']);
            $hometown = trim($_POST['hometown']);
            $religion = trim($_POST['religion']);
            $country = trim($_POST['country']);
            $insert_stmt->bind_param("sssssss", $username, $password, $role, $contact, $hometown, $religion, $country);
            $insert_stmt->execute();
            $insert_stmt->close();
            
            // LOG CREATION ACTIVITY
            date_default_timezone_set('Africa/Accra');
            $admin = $_SESSION['username'];
            $log_time = date('Y-m-d H:i:s');
            $log_action = "User Creation";
            $log_desc = "Admin $admin created account for $username with role $role";
            
            $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, 'admin', ?, ?, ?)");
            $log_stmt->bind_param("ssss", $admin, $log_action, $log_desc, $log_time);
            $log_stmt->execute();
            $log_stmt->close();
            
            $redirect_msg = "Account for $username created successfully!";
        }
    }

    if (isset($_POST['approve'])) {
        $uid = (int)$_POST['user_id'];
        $u_name = $_POST['username'];
        
        $upd_stmt = $conn->prepare("UPDATE users SET is_approved = 1 WHERE id = ?");
        $upd_stmt->bind_param("i", $uid);
        $upd_stmt->execute();
        $upd_stmt->close();
        
        date_default_timezone_set('Africa/Accra');
        $admin = $_SESSION['username'];
        $log_time = date('Y-m-d H:i:s');
        $log_action = "User Approval";
        $log_desc = "Admin $admin approved account for $u_name";
        
        $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, 'admin', ?, ?, ?)");
        $log_stmt->bind_param("ssss", $admin, $log_action, $log_desc, $log_time);
        $log_stmt->execute();
        $log_stmt->close();
        
        $redirect_msg = "Account for $u_name has been approved!";
    }

    if (isset($_POST['suspend'])) {
        $uid = (int)$_POST['user_id'];
        $u_name = $_POST['username'];
        
        $upd_stmt = $conn->prepare("UPDATE users SET is_approved = 0 WHERE id = ?");
        $upd_stmt->bind_param("i", $uid);
        $upd_stmt->execute();
        $upd_stmt->close();
        
        date_default_timezone_set('Africa/Accra');
        $admin = $_SESSION['username'];
        $log_time = date('Y-m-d H:i:s');
        $log_action = "User Suspension";
        $log_desc = "Admin $admin suspended account for $u_name";

        $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, 'admin', ?, ?, ?)");
        $log_stmt->bind_param("ssss", $admin, $log_action, $log_desc, $log_time);
        $log_stmt->execute();
        $log_stmt->close();
        
        $redirect_msg = "Account for $u_name has been suspended!";
    }

    if (isset($_POST['delete'])) {
        $uid = (int)$_POST['user_id'];
        $u_name = $_POST['username'];
        if ($u_name == $_SESSION['username']) {
            $redirect_err = "You cannot delete your own account!";
        } else {
            $del_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $del_stmt->bind_param("i", $uid);
            $del_stmt->execute();
            $del_stmt->close();
            
            date_default_timezone_set('Africa/Accra');
            $admin = $_SESSION['username'];
            $log_time = date('Y-m-d H:i:s');
            $log_action = "User Deletion";
            $log_desc = "Admin $admin deleted account for $u_name";
            
            $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, 'admin', ?, ?, ?)");
            $log_stmt->bind_param("ssss", $admin, $log_action, $log_desc, $log_time);
            $log_stmt->execute();
            $log_stmt->close();
            
            $redirect_msg = "Account for $u_name has been deleted.";
        }
    }

    header("Location: manage_users.php?msg=" . urlencode($redirect_msg) . "&error=" . urlencode($redirect_err));
    exit();
}

$pending = mysqli_query($conn, "SELECT * FROM users WHERE is_approved = 0");
$approved = mysqli_query($conn, "SELECT * FROM users WHERE is_approved = 1 AND username != '".$_SESSION['username']."'");

?>
<?php include __DIR__ . "/../../includes/header.php"; ?>

<style>
/* Modernized User Management Styles */
.users-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.create-card {
    background: var(--card);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 25px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    margin-bottom: 35px;
    border: 1px solid var(--glass-border);
}

.create-card h3 { margin-top: 0; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: var(--brand); }

.user-form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    align-items: flex-end;
}

.form-group label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 6px;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.staff-section {
    background: var(--card);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    margin-bottom: 30px;
    overflow: hidden;
    border: 1px solid var(--glass-border);
}

.section-header {
    padding: 15px 20px;
    background: rgba(255, 255, 255, 0.02);
    border-bottom: 1px solid var(--glass-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-header h3 { margin: 0; font-size: 16px; color: var(--text); }

.user-table {
    width: 100%;
    border-collapse: collapse;
}

.user-table th {
    padding: 12px 20px;
    text-align: left;
    background: rgba(255, 255, 255, 0.02);
    color: var(--muted);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-bottom: 1px solid var(--glass-border);
}

.user-table td {
    padding: 15px 20px;
    border-bottom: 1px solid var(--glass-border);
}

.user-table tr:hover { background: rgba(255, 255, 255, 0.05); }

.user-info { display: flex; flex-direction: column; }
.user-info strong { font-size: 15px; color: var(--text); }
.user-info span { font-size: 12px; color: var(--muted); }

.role-badge {
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
}
.role-badge.admin { background: rgba(99, 102, 241, 0.1); color: var(--brand); }
.role-badge.cashier { background: rgba(14, 165, 233, 0.1); color: var(--accent); }

@media (max-width: 600px) {
    .users-header { flex-direction: column; align-items: flex-start; gap: 15px; }
}
</style>

<div class="users-header">
    <div>
        <h2 style="margin:0;">👤 User Management</h2>
        <p class="muted">Manage staff accounts, permissions, and registration approvals.</p>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-dark">⬅ Dashboard</a>
    </div>
</div>

<!-- Create New User Card -->
<div class="create-card">
    <h3><span>➕</span> Create New User</h3>
    <form method="post" class="user-form-grid">
        <div class="form-group">
            <label>Username</label>
            <input class="input" type="text" name="username" placeholder="e.g. jdoe" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input class="input" type="password" name="password" placeholder="••••••••" required>
        </div>
        <div class="form-group">
            <label>Contact</label>
            <input class="input" type="text" name="contact" placeholder="024XXXXXXX" required>
        </div>
        <div class="form-group">
            <label>Role</label>
            <select name="role" class="input" style="background:rgba(255,255,255,0.05); color:#fff; border-color:var(--glass-border);">
                <option value="cashier">Cashier</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="form-group">
            <label>Home Town</label>
            <input class="input" type="text" name="hometown" placeholder="Home Town" required>
        </div>
        <div class="form-group">
            <label>Religion</label>
            <input class="input" type="text" name="religion" placeholder="Religion" required>
        </div>
        <div class="form-group">
            <label>Country</label>
            <input class="input" type="text" name="country" value="Ghana" required>
        </div>
        <button type="submit" name="create_user" class="btn btn-brand" style="height:42px;">Create Account</button>
    </form>
</div>

<!-- Pending Approvals Section -->
<div class="staff-section">
    <div class="section-header">
        <h3>⏳ Pending Approvals</h3>
        <span class="status-badge" style="background: rgba(245, 158, 11, 0.1); color: var(--warn);"><?php echo mysqli_num_rows($pending); ?> Waiting</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="user-table">
            <thead>
                <tr>
                    <th>Staff Info</th>
                    <th>Contact</th>
                    <th>Location Details</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($pending) == 0): ?>
                    <tr><td colspan="4" style="padding:40px; text-align:center; color:var(--muted);">No pending registration approvals.</td></tr>
                <?php else: ?>
                    <?php while($u = mysqli_fetch_assoc($pending)): ?>
                    <tr>
                        <td>
                            <div class="user-info">
                                <strong><?php echo htmlspecialchars($u['username']); ?></strong>
                                <span class="role-badge <?php echo $u['role']; ?>"><?php echo $u['role']; ?></span>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($u['contact']); ?></td>
                        <td>
                            <div class="user-info">
                                <span>🏠 <?php echo htmlspecialchars($u['hometown']); ?>, <?php echo htmlspecialchars($u['country']); ?></span>
                                <span style="font-size:11px;">🛐 <?php echo htmlspecialchars($u['religion']); ?></span>
                            </div>
                        </td>
                        <td>
                            <form method="post" style="display:flex; gap:8px;">
                                <a href="account.php?id=<?= $u['id'] ?>" class="btn" style="background: rgba(99, 102, 241, 0.1); color: var(--brand); padding: 4px 12px; font-size: 12px; text-decoration: none;">📋 Profile</a>
                                <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                <input type="hidden" name="username" value="<?php echo htmlspecialchars($u['username']); ?>">
                                <button type="button" class="btn btn-brand" style="padding:4px 12px; font-size:12px;" onclick="confirmUserAction(this.form, 'approve', '<?php echo htmlspecialchars(addslashes($u['username'])); ?>')">Approve</button>
                                <button type="button" class="btn btn-danger" style="padding:4px 12px; font-size:12px;" onclick="confirmUserAction(this.form, 'deny', '<?php echo htmlspecialchars(addslashes($u['username'])); ?>')">Deny</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Active Staff Section -->
<div class="staff-section">
    <div class="section-header">
        <h3>✅ Active Staff</h3>
        <span class="status-badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981;"><?php echo mysqli_num_rows($approved); ?> Staff</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="user-table">
            <thead>
                <tr>
                    <th>Staff Info</th>
                    <th>Contact</th>
                    <th>Location Details</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($u = mysqli_fetch_assoc($approved)): ?>
                <tr>
                    <td>
                        <div class="user-info">
                            <strong><?php echo htmlspecialchars($u['username']); ?></strong>
                            <span class="role-badge <?php echo $u['role']; ?>"><?php echo $u['role']; ?></span>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($u['contact']); ?></td>
                    <td>
                        <div class="user-info">
                            <span>🏠 <?php echo htmlspecialchars($u['hometown']); ?>, <?php echo htmlspecialchars($u['country']); ?></span>
                            <span style="font-size:11px;">🛐 <?php echo htmlspecialchars($u['religion']); ?></span>
                        </div>
                    </td>
                    <td>
                        <form method="post" style="display:flex; gap:8px;">
                            <a href="account.php?id=<?= $u['id'] ?>" class="btn" style="background: rgba(99, 102, 241, 0.1); color: var(--brand); padding: 4px 12px; font-size: 12px; text-decoration: none;">📋 Profile</a>
                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                            <input type="hidden" name="username" value="<?php echo htmlspecialchars($u['username']); ?>">
                            <button type="button" class="btn btn-warn" style="padding:4px 12px; font-size:12px;" onclick="confirmUserAction(this.form, 'suspend', '<?php echo htmlspecialchars(addslashes($u['username'])); ?>')">Suspend</button>
                            <button type="button" class="btn btn-danger" style="padding:4px 12px; font-size:12px;" onclick="confirmUserAction(this.form, 'delete', '<?php echo htmlspecialchars(addslashes($u['username'])); ?>')">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function confirmUserAction(form, action, username) {
    let title = "";
    let text = "";
    let btnText = "";
    let btnColor = "";
    let actionKey = action;

    if (action === 'approve') {
        title = "Approve Account?";
        text = `Allow ${username} to access the system?`;
        btnText = "Yes, Approve";
        btnColor = "#6366f1";
    } else if (action === 'deny' || action === 'delete') {
        title = action === 'deny' ? "Deny Registration?" : "Delete User?";
        text = `Are you sure you want to remove ${username}? This cannot be undone.`;
        btnText = "Yes, Remove";
        btnColor = "#ef4444";
        actionKey = 'delete';
    } else if (action === 'suspend') {
        title = "Suspend Account?";
        text = `Revoke access for ${username} temporarily?`;
        btnText = "Yes, Suspend";
        btnColor = "#f59e0b";
    }

    Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: btnColor,
        cancelButtonColor: '#94a3b8',
        confirmButtonText: btnText
    }).then((result) => {
        if (result.isConfirmed) {
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = actionKey;
            hiddenInput.value = '1';
            form.appendChild(hiddenInput);
            form.submit();
        }
    });
}

// Show feedback messages
<?php if($msg): ?>
Swal.fire({
    icon: 'success',
    title: 'Done!',
    text: '<?= addslashes($msg) ?>',
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000
});
<?php endif; ?>

<?php if($error): ?>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '<?= addslashes($error) ?>',
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 4000
});
<?php endif; ?>
</script>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
