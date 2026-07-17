<?php
include __DIR__ . "/../core/db_connect.php";
header('Content-Type: application/json');

$term = isset($_GET['term']) ? trim($_GET['term']) : '';
if ($term === '') { echo json_encode([]); exit; }

$sql = $conn->prepare("SELECT product_id, product_name, product_price, product_stock
                       FROM product
                       WHERE (product_name LIKE ? OR product_id LIKE ?)
                       AND product_stock > 0
                       AND is_active = 1
                       AND (is_deleted = 0 OR is_deleted IS NULL)
                       ORDER BY product_name ASC
                       LIMIT 10");
$searchTerm = "%{$term}%";
$sql->bind_param("ss", $searchTerm, $searchTerm);
$sql->execute();

// Use bind_result for maximum compatibility
$sql->bind_result($p_id, $p_name, $p_price, $p_stock);

$products = [];
while ($sql->fetch()) {
    $products[] = [
        'product_id' => $p_id,
        'product_name' => $p_name,
        'product_price' => floatval($p_price),
        'product_stock' => intval($p_stock)
    ];
}
$sql->close();
echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
exit;
?>