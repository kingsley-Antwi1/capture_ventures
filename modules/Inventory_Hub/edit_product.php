<?php
require_once __DIR__ . "/../../core/auth_check.php";

// Make sure we have a valid product ID
if (!isset($_GET['id'])) {
    header("Location: products.php?msg=Missing product ID&type=error");
    exit();
}
$id = (int)$_GET['id'];

// Handle Update form BEFORE output
if (isset($_POST['update'])) {
    $name     = trim($_POST['product_name']);
    $price    = (float)$_POST['product_price'];
    $supplier = (int)$_POST['supplier_id'];

    // Check if name is taken by ANOTHER product
    $check_stmt = mysqli_prepare($conn, "SELECT product_id FROM product WHERE product_name = ? AND product_id != ? AND is_deleted = 0");
    mysqli_stmt_bind_param($check_stmt, "si", $name, $id);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    $count = mysqli_stmt_num_rows($check_stmt);
    mysqli_stmt_close($check_stmt);

    if ($count > 0) {
        $msg = urlencode("Error: A product with the name '$name' already exists.");
        header("Location: edit_product.php?id=$id&msg=$msg&type=error");
        exit();
    }

    $stmt = mysqli_prepare($conn, "UPDATE product SET product_name=?, product_price=?, supplier_id=? WHERE product_id=?");
    mysqli_stmt_bind_param($stmt, "sdii", $name, $price, $supplier, $id);
    $ok = mysqli_stmt_execute($stmt);
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        // LOG EDIT PRODUCT ACTIVITY
        date_default_timezone_set('Africa/Accra');
        $log_user = $_SESSION['username'];
        $log_role = $_SESSION['role'];
        $log_time = date('Y-m-d H:i:s');
        $log_action = "Edit Product";
        $log_desc = "Updated product details for: $name (ID: $id)";
        
        $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, ?, ?, ?, ?)");
        $log_stmt->bind_param("sssss", $log_user, $log_role, $log_action, $log_desc, $log_time);
        $log_stmt->execute();
        $log_stmt->close();

        header("Location: product_catalog.php?msg=Product updated successfully&type=success");
        exit();
    } else {
        $msg = urlencode("Error: $err");
        header("Location: edit_product.php?id=$id&msg=$msg&type=error");
        exit();
    }
}

// Fetch existing product
$stmt = mysqli_prepare($conn, "SELECT product_id, product_name, product_price, supplier_id FROM product WHERE product_id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $p_id, $p_name, $p_price, $s_id);
if(mysqli_stmt_fetch($stmt)){
    $product = [
        'product_id' => $p_id,
        'product_name' => $p_name,
        'product_price' => $p_price,
        'supplier_id' => $s_id
    ];
} else {
    $product = null;
}
mysqli_stmt_close($stmt);

if (!$product) {
    header("Location: products.php?msg=Product not found&type=error");
    exit();
}

?>
<?php include __DIR__ . "/../../includes/header.php"; ?>




<h2 style="margin: 0 0 16px 0;">✏ Edit Product (ID: <?php echo htmlspecialchars($product['product_id']); ?>)</h2>

<div class="panel" style="max-width:560px; margin:auto;">
  <form method="post" action="">
    <div style="display:grid; gap:12px;">
      <div>
        <label style="font-weight:700;">Product Name</label>
        <input class="input" type="text" name="product_name" 
               value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
      </div>
      <div>
        <label style="font-weight:700;">Product Price</label>
        <input class="input" type="number" step="0.01" name="product_price" 
               value="<?php echo htmlspecialchars($product['product_price']); ?>" required>
      </div>
      <div>
        <label style="font-weight:700;">Supplier</label>
        <select class="input" name="supplier_id" required>
          <option value="">-- Select Supplier --</option>
          <?php
          $suppliers = mysqli_query($conn, "SELECT supplier_id, supplier_name FROM supplier WHERE is_deleted = 0 ORDER BY supplier_name ASC");
          while ($sup = mysqli_fetch_assoc($suppliers)) {
              $selected = ($sup['supplier_id'] == $product['supplier_id']) ? "selected" : "";
              echo "<option value='{$sup['supplier_id']}' $selected>[{$sup['supplier_id']}] {$sup['supplier_name']}</option>";
          }
          ?>
        </select>
      </div>
    </div>

    <div style="display:flex; gap:10px; margin-top:16px;">
      <button class="btn btn-warn" type="submit" name="update">💾 Update</button>
      <a class="btn btn-dark" href="<?= BASE_URL ?>modules/Inventory_Hub/products.php">⬅ Back</a>
    </div>
  </form>
</div>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
