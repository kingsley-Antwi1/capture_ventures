<?php
require_once __DIR__ . "/../../core/auth_check.php";
include __DIR__ . "/../../includes/header.php";

$role = $_SESSION['role'];
$username = $_SESSION['username'];
$user_id = 0;

// Retrieve user ID (PRESERVED LOGIC)
$u_stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
mysqli_stmt_bind_param($u_stmt, "s", $username);
mysqli_stmt_execute($u_stmt);
mysqli_stmt_bind_result($u_stmt, $db_id);
if(mysqli_stmt_fetch($u_stmt)){
    $user_id = $db_id;
}
mysqli_stmt_close($u_stmt);

// --- AUTO-MARK AS READ ---
if ($role === 'admin') {
    mysqli_query($conn, "UPDATE system_reports SET is_read_admin = 1 WHERE is_read_admin = 0");
} else {
    mysqli_query($conn, "UPDATE system_reports SET is_read_user = 1 WHERE user_id = $user_id AND is_read_user = 0");
}

// --- MARK AS RESOLVED (Admins Only) ---
if (isset($_GET['resolve_id']) && $role === 'admin') {
    $r_id = (int)$_GET['resolve_id'];
    mysqli_query($conn, "UPDATE system_reports SET status = 'resolved' WHERE report_id = $r_id");
    header("Location: report.php"); exit();
}

// --- SUBMIT NEW REPORT ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_report'])) {
    $subject = trim($_POST['subject']); $message = trim($_POST['message']);
    if (!empty($subject) && !empty($message)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO system_reports (user_id, username, subject, message) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isss", $user_id, $username, $subject, $message);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>Swal.fire({icon: 'success', title: 'Submitted', text: 'Report logged successfully!', timer: 2000, showConfirmButton: false}).then(() => { window.location.href='report.php'; });</script>";
        }
        mysqli_stmt_close($stmt);
    }
}

// --- SUBMIT ADMIN REPLY ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_reply']) && $role === 'admin') {
    $report_id = (int)$_POST['report_id']; $reply = trim($_POST['admin_reply']);
    if (!empty($reply)) {
        $stmt = mysqli_prepare($conn, "UPDATE system_reports SET admin_reply = ?, status = 'replied', is_read_user = 0 WHERE report_id = ?");
        mysqli_stmt_bind_param($stmt, "si", $reply, $report_id);
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>Swal.fire({icon: 'success', title: 'Replied!', text: 'Response sent to user.', timer: 2000, showConfirmButton: false}).then(() => { window.location.href='report.php'; });</script>";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<style>
.report-item { background: var(--card); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 12px; border: 1px solid var(--glass-border); padding: 25px; margin-bottom: 25px; box-shadow: var(--shadow); position: relative; }
.status-pill { font-size: 10px; font-weight: 800; text-transform: uppercase; padding: 4px 10px; border-radius: 20px; }
.status-pending { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
.status-replied { background: rgba(16, 185, 129, 0.1); color: #10b981; }
.status-resolved { background: rgba(255, 255, 255, 0.05); color: #94a3b8; }

.reply-tray { background: rgba(99, 102, 241, 0.05); border-radius: 12px; padding: 15px; margin-top: 15px; border-left: 4px solid var(--brand); }
.admin-reply-form { border-top: 1px dashed var(--glass-border); margin-top: 20px; padding-top: 20px; }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="margin: 0; display: flex; align-items: center; gap: 10px;"><span>🔔</span> Enterprise Communication</h2>
    <?php if($role !== 'admin'): ?>
        <button class="btn btn-brand" onclick="document.getElementById('newReportForm').scrollIntoView({behavior:'smooth'})" style="font-size: 11px; padding: 6px 14px; text-transform: uppercase;">Submit New Issue</button>
    <?php endif; ?>
</div>

<!-- MAIN FEED -->
<div style="max-width: 900px; margin: 0 auto;">

    <?php if ($role !== 'admin'): ?>
        <!-- NEW REPORT SUBMISSION -->
        <div class="report-item" id="newReportForm" style="border: 2px solid #e2e8f0; border-top-color: var(--brand);">
            <h4 style="margin: 0 0 20px; font-size: 18px; color: var(--text);">Submit System Report</h4>
            <form method="POST" style="display: grid; gap: 15px;">
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Subject / Category</label>
                    <input type="text" name="subject" class="input" required placeholder="e.g. Sales Bug, Low Stock..." style="padding: 12px;">
                </div>
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Detailed Message</label>
                    <textarea name="message" rows="4" class="input" required style="padding: 12px; resize: none;" placeholder="Describe the situation in detail..."></textarea>
                </div>
                <button type="submit" name="submit_report" class="btn btn-brand" style="justify-content: center; padding: 15px; font-weight: 800;">Log Official Report →</button>
            </form>
        </div>
        <h3 style="margin: 40px 0 20px; font-size: 16px; color: var(--muted); font-weight: 800; text-transform: uppercase;">Tracking History</h3>
    <?php else: ?>
        <h3 style="margin: 0 0 20px; font-size: 16px; color: var(--muted); font-weight: 800; text-transform: uppercase;">All Incoming Reports</h3>
    <?php endif; ?>

    <?php
    if ($role === 'admin'):
        $res = mysqli_query($conn, "SELECT * FROM system_reports ORDER BY status ASC, created_at DESC");
        while ($row = mysqli_fetch_assoc($res)): ?>
            <div class="report-item">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div>
                        <div style="font-weight: 800; font-size: 16px; color: var(--text);"><?= htmlspecialchars($row['subject']) ?></div>
                        <div style="font-size: 11px; color: var(--muted); font-weight: 500; margin-top: 2px;">
                            <span>👤 <?= htmlspecialchars($row['username']) ?></span>
                            <span style="margin: 0 8px;">•</span>
                            <span>📅 <?= date("d M Y | H:i", strtotime($row['created_at'])) ?></span>
                        </div>
                    </div>
                    <span class="status-pill status-<?= $row['status'] ?>"><?= $row['status'] ?></span>
                </div>
                
                <p style="font-size: 14px; line-height: 1.6; color: var(--text); background: rgba(255,255,255,0.02); padding: 15px; border-radius: 8px; border: 1px solid var(--glass-border); margin: 15px 0;"><?= nl2br(htmlspecialchars($row['message'])) ?></p>

                <?php if ($row['admin_reply']): ?>
                    <div class="reply-tray">
                        <div style="font-size: 10px; font-weight: 800; color: var(--brand); text-transform: uppercase; margin-bottom: 5px;">Administrator Feedback</div>
                        <p style="font-size: 13px; font-weight: 600; color: var(--text); margin: 0;"><?= nl2br(htmlspecialchars($row['admin_reply'])) ?></p>
                    </div>
                <?php endif; ?>

                <?php if ($role === 'admin' && $row['status'] !== 'resolved'): ?>
                    <div class="admin-reply-form">
                        <form method="POST">
                            <input type="hidden" name="report_id" value="<?= $row['report_id'] ?>">
                            <label style="display: block; font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Post Response</label>
                            <textarea name="admin_reply" class="input" rows="2" style="padding: 12px; margin-bottom: 12px;" required placeholder="Type reply here..."></textarea>
                            <div style="display: flex; gap: 10px;">
                                <button type="submit" name="submit_reply" class="btn btn-brand" style="font-size: 11px; padding: 8px 16px;">Send Message</button>
                                <a href="report.php?resolve_id=<?= $row['report_id'] ?>" class="btn btn-dark" style="font-size: 11px; padding: 8px 16px; background: #10b981; border: none;">Close Ticket</a>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile;
    else: ?>
        <div class="report-item" style="background: var(--card); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); padding: 25px; border-radius: var(--radius); margin-bottom: 25px; border: 1px solid var(--glass-border); transition: transform 0.3s; position: relative; text-align: center;">
            <div style="font-size: 40px;">📪</div>
            <p style="font-weight: 700; color: var(--muted);">No active communications found.</p>
        </div>
    <?php endif; ?>

</div>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
