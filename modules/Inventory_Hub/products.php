<?php
require_once __DIR__ . "/../../core/auth_check.php";

// Only admin can access
if($_SESSION['role'] != 'admin'){
    echo '<!DOCTYPE html>
    <html>
    <head>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
      <script>
        Swal.fire({
            icon: "error",
            title: "Access Denied",
            text: "You are not allowed to access this page!",
            confirmButtonText: "OK"
        }).then(() => {
            window.location.href = "dashboard.php";
        });
      </script>
    </body>
    </html>';
    exit();
}

// =================== Handle Add Product (PRG) ===================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['product_name']);
    $price = (float)$_POST['product_price'];
    $supplier_id = (int)$_POST['supplier_id'];

    $check_stmt = mysqli_prepare($conn, "SELECT product_id FROM product WHERE product_name = ? AND is_deleted = 0");
    mysqli_stmt_bind_param($check_stmt, "s", $name);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    $count = mysqli_stmt_num_rows($check_stmt);
    mysqli_stmt_close($check_stmt);

    if ($count > 0) {
        $_SESSION['toast_msg'] = "A product with the name <strong>" . htmlspecialchars($name) . "</strong> already exists!";
        $_SESSION['toast_type'] = "error";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO product (product_name, product_price, supplier_id, product_stock) VALUES (?, ?, ?, 0)");
        mysqli_stmt_bind_param($stmt, "sdi", $name, $price, $supplier_id);

        if (mysqli_stmt_execute($stmt)) {
            date_default_timezone_set('Africa/Accra');
            $log_user = $_SESSION['username'];
            $log_role = $_SESSION['role'];
            $log_time = date('Y-m-d H:i:s');
            $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, ?, 'Add Product', ?, ?)");
            $log_desc = "Added new product: $name (Price: ₵$price)";
            $log_stmt->bind_param("ssss", $log_user, $log_role, $log_desc, $log_time);
            $log_stmt->execute();
            $log_stmt->close();

            $_SESSION['toast_msg'] = "Product <strong>" . htmlspecialchars($name) . "</strong> added successfully!";
            $_SESSION['toast_type'] = "success";
        } else {
            $_SESSION['toast_msg'] = "Failed to add product!";
            $_SESSION['toast_type'] = "error";
        }
        mysqli_stmt_close($stmt);
    }

    header("Location: products.php");
    exit();
}

?>
<?php include __DIR__ . "/../../includes/header.php"; ?>
<?php
$msg = $_SESSION['toast_msg'] ?? '';
$msg_type = $_SESSION['toast_type'] ?? '';
unset($_SESSION['toast_msg'], $_SESSION['toast_type']);

// =================== Fetch Suppliers ===================
$supplier_result = mysqli_query($conn, "
    SELECT supplier_id, supplier_name 
    FROM supplier WHERE is_deleted = 0
    ORDER BY supplier_name ASC
");

// =================== Fetch Products ===================
$product_result = mysqli_query($conn, "
    SELECT p.*, s.supplier_name 
    FROM product p 
    LEFT JOIN supplier s ON p.supplier_id = s.supplier_id 
    WHERE p.is_deleted = 0 
    ORDER BY p.product_id DESC
");
?>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.product-grid-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}

.instruction-panel {
    background: linear-gradient(135deg, var(--brand), #4f46e5);
    color: white;
    padding: 20px;
    border-radius: var(--radius);
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.instruction-panel h3 { margin: 0 0 10px; font-size: 18px; }
.instruction-panel p { margin: 0; opacity: 0.9; font-size: 13px; line-height: 1.5; }

@media (max-width: 1000px) {
    .product-grid-layout { grid-template-columns: 1fr; }
}
</style>

<div class="page-header">
    <div>
        <h2 style="margin:0;"> Products Management</h2>
        <p class="muted">Add new products to your system and link them to suppliers.</p>
    </div>
</div>

<?php if($msg): ?>
    <script>
        Swal.fire({
            icon: "<?= $msg_type ?>",
            title: "<?= $msg_type == 'success' ? 'Success!' : 'Error' ?>",
            html: "<?= addslashes($msg) ?>",
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    </script>
<?php endif; ?>

<div class="product-grid-layout">
    <!-- Left: Add Product Form -->
    <div class="panel">
        <h4 class="panel-title"> Add New Product</h4>
        <form method="post">
            <div style="margin-bottom: 15px;">
                <label style="font-size:12px; font-weight:700; color:var(--muted); text-transform:uppercase;">Product Name</label>
                <input class="input" type="text" name="product_name" required>
            </div>
            <div style="margin-bottom: 15px;">
                <label style="font-size:12px; font-weight:700; color:var(--muted); text-transform:uppercase;">Price (₵)</label>
                <input class="input" type="number" step="0.01" name="product_price" required>
            </div>
            <div style="margin-bottom: 15px;">
                <label style="font-size:12px; font-weight:700; color:var(--muted); text-transform:uppercase;">Supplier</label>
                <select class="input" name="supplier_id" required>
                    <option value="">-- Select Supplier --</option>
                    <?php while($s = mysqli_fetch_assoc($supplier_result)): ?>
                        <option value="<?= $s['supplier_id'] ?>"><?= htmlspecialchars($s['supplier_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <button class="btn btn-brand" type="submit" name="add_product" style="width:100%; justify-content:center;"> Add Product</button>
        </form>
    </div>

    <!-- Right: Product List -->
    <div>
        <div class="instruction-panel">
            <h3> Product Catalog</h3>
            <p>View and manage all your products. Use the catalog for detailed operations like archiving and restoring.</p>
            <a href="product_catalog.php" class="btn btn-dark" style="margin-top:15px; align-self:flex-start;"> Open Full Catalog →</a>
        </div>

        <div class="table-wrap" style="margin-top:20px;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Supplier</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($product_result && mysqli_num_rows($product_result) > 0): ?>
                        <?php while($p = mysqli_fetch_assoc($product_result)): ?>
                            <tr>
                                <td>#<?= $p['product_id'] ?></td>
                                <td><?= htmlspecialchars($p['product_name']) ?></td>
                                <td>₵<?= number_format($p['product_price'], 2) ?></td>
                                <td><?= htmlspecialchars($p['supplier_name'] ?? 'N/A') ?></td>
                                <td><?= (int)$p['product_stock'] ?></td>
                                <td>
                                    <?php if($p['is_deleted']): ?>
                                        <span class="badge-low">Archived</span>
                                    <?php elseif($p['product_stock'] < 5): ?>
                                        <span class="badge-low">Low Stock</span>
                                    <?php else: ?>
                                        <span class="badge-ok">Active</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:40px;">No products found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
