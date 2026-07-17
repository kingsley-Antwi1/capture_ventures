<?php
require_once __DIR__ . "/../../core/auth_check.php";
include __DIR__ . "/../../includes/header.php";



if (!isset($_GET['id'])) {
    header("Location: product_catalog.php");
    exit();
}

$id = (int)$_GET['id'];

// =================== Fetch Product with Supplier ===================
// =================== Fetch Product with Supplier ===================
$stmt = mysqli_prepare($conn, "SELECT p.product_id, p.product_name, p.product_price, p.product_stock, s.supplier_name FROM product p LEFT JOIN supplier s ON p.supplier_id = s.supplier_id WHERE p.product_id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $p_id, $p_name, $p_price, $p_stock, $s_name);
if(mysqli_stmt_fetch($stmt)){
    $product = [
        'product_id' => $p_id,
        'product_name' => $p_name,
        'product_price' => $p_price,
        'product_stock' => $p_stock,
        'supplier_name' => $s_name ?? 'N/A'
    ];
} else {
    $product = null;
}
mysqli_stmt_close($stmt);

if (!$product) {
    echo "<p style='color:red;'>Product not found!</p>";
    include __DIR__ . "/../../includes/footer.php";
    exit();
}

$stock_label = ($product['product_stock'] <= 5) ? "color:red;font-weight:bold;" : "color:green;";
?>

<h2>📦 Product Details</h2>

<div style="border:1px solid #ddd; padding:25px; border-radius:12px; max-width:600px; background:#fff; box-shadow:0 4px 8px rgba(0,0,0,0.1);">
    <h2 style="margin-top:0;"><?= htmlspecialchars($product['product_name']) ?></h2>
    <p><strong>ID:</strong> <?= $product['product_id'] ?></p>
    <p><strong>Price:</strong> GHS <?= $product['product_price'] ?></p>
    <p><strong>Stock:</strong> <span style="<?= $stock_label ?>"><?= $product['product_stock'] ?></span></p>
    <p><strong>Supplier:</strong> <?= htmlspecialchars($product['supplier_name']) ?></p>

    <div style="margin-top:20px; display:flex; gap:12px; flex-wrap:wrap;">
        <a href="edit_product.php?id=<?= $product['product_id'] ?>" style="padding:10px 15px; background:#f1c40f; color:#fff; border-radius:6px; text-decoration:none; font-weight:bold;">✏ Edit</a>
        <a href="product_catalog.php" style="padding:10px 15px; background:#3498db; color:#fff; border-radius:6px; text-decoration:none; font-weight:bold;">⬅ Back to Catalog</a>
    </div>
</div>

<?php
include __DIR__ . "/../../includes/footer.php";
ob_end_flush();
?>