<?php
require_once __DIR__ . "/../../core/auth_check.php";

/* ===============================
   HANDLE FORM SUBMISSION (PRG)
=================================*/
if (isset($_POST['save'])) {
    $name    = trim($_POST['supplier_name']);
    $contact = trim($_POST['supplier_contact']);

    if ($name == "") {
        $_SESSION['toast_msg'] = "Supplier name is required";
        $_SESSION['toast_type'] = "error";
    } else {
        $check_stmt = mysqli_prepare($conn, "SELECT supplier_id FROM supplier WHERE supplier_name = ?");
        mysqli_stmt_bind_param($check_stmt, "s", $name);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if(mysqli_stmt_num_rows($check_stmt) > 0) {
            $_SESSION['toast_msg'] = "A supplier exactly named '$name' already exists!";
            $_SESSION['toast_type'] = "error";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO supplier (supplier_name, supplier_contact) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, "ss", $name, $contact);
            if (mysqli_stmt_execute($stmt)) {
                date_default_timezone_set('Africa/Accra');
                $log_user = $_SESSION['username'];
                $log_role = $_SESSION['role'];
                $log_action = "Add Supplier";
                $log_desc = "Added new supplier: $name";
                $log_time = date('Y-m-d H:i:s');
                $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, ?, ?, ?, ?)");
                $log_stmt->bind_param("sssss", $log_user, $log_role, $log_action, $log_desc, $log_time);
                $log_stmt->execute();
                $log_stmt->close();

                $_SESSION['toast_msg'] = "Supplier added successfully!";
                $_SESSION['toast_type'] = "success";
            } else {
                $_SESSION['toast_msg'] = "Error adding supplier. Please try again.";
                $_SESSION['toast_type'] = "error";
            }
        }
        mysqli_stmt_close($check_stmt);
    }

    header("Location: add_supplier.php");
    exit();
}

?>
<?php include __DIR__ . "/../../includes/header.php"; ?>
<?php
$feedback_msg = $_SESSION['toast_msg'] ?? '';
$feedback_type = $_SESSION['toast_type'] ?? '';
unset($_SESSION['toast_msg'], $_SESSION['toast_type']);
?>

<style>
.page-title{color:var(--text);margin:40px 0 20px 0;text-align:center;font-size:28px;font-weight:700;}
.panel{
    background:var(--card);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding:40px;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    max-width:550px;
    margin:40px auto;
    border: 1px solid var(--glass-border);
    transition:0.3s;
}
.panel:hover{box-shadow:0 12px 25px rgba(0,0,0,0.15);}
.panel h2{margin-bottom:25px;text-align:center;color:var(--brand);font-size:24px;}
.input{
    width:100%;
    padding:12px 15px;
    margin:8px 0 18px 0;
    border:1px solid var(--glass-border);
    background:rgba(255,255,255,0.05);
    color:#fff;
    border-radius:8px;
    font-size:15px;
    box-sizing:border-box;
    transition:0.2s;
}
.input:focus{border-color:var(--brand);outline:none;}
.btn{
    padding:12px 20px;
    border-radius:8px;
    border:none;
    font-size:15px;
    cursor:pointer;
    margin-right:10px;
    transition:0.3s;
}
.btn:hover{opacity:0.9;}
.btn-brand{background:var(--brand);color:#fff;}
.btn-dark{background:var(--nav);color:#fff;text-decoration:none;display:inline-block;text-align:center;border:1px solid var(--glass-border);}
.feedback{
    padding:12px 15px;
    border-radius:8px;
    margin-bottom:20px;
    text-align:center;
    font-weight:bold;
    font-size:15px;
    opacity:1;
    transition: opacity 0.5s ease-in-out;
}
.feedback.success{background:#27ae60;color:#fff;}
.feedback.error{background:#e74c3c;color:#fff;}
@media(max-width:550px){
    .panel{padding:25px;margin:20px;}
    .btn{width:100%;margin-bottom:10px;}
}
</style>

<div class="page-title"> Add New Supplier</div>

<div class="panel">

    <?php if($feedback_msg): ?>
        <div class="feedback <?php echo $feedback_type; ?>" id="feedbackMessage">
            <?php echo $feedback_msg; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <label style="color:var(--muted); font-size:12px; font-weight:700; text-transform:uppercase;"> Supplier Name</label>
        <input class="input" type="text" name="supplier_name" placeholder="Enter supplier name" required>

        <label style="color:var(--muted); font-size:12px; font-weight:700; text-transform:uppercase;"> Contact</label>
        <input class="input" type="text" name="supplier_contact" placeholder="Enter contact info">

        <div style="margin-top:18px; text-align:center;">
            <button class="btn btn-brand" type="submit" name="save"> Save Supplier</button>
            <a class="btn btn-dark" href="suppliers.php?view=1"> Back to Suppliers</a>
        </div>
    </form>
</div>

<script>
window.addEventListener('DOMContentLoaded', (event) => {
    const msg = document.getElementById('feedbackMessage');
    if(msg){
        setTimeout(() => {
            msg.style.opacity = '0';
            setTimeout(() => msg.style.display='none', 500);
        }, 3000);
    }
});
</script>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
