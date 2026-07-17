<?php
include __DIR__ . "/../core/db_connect.php";

$low_stock_res = mysqli_query($conn,"SELECT product_id, product_name, product_stock FROM product WHERE product_stock < 5 AND is_deleted = 0");
$items = [];
while($row = mysqli_fetch_assoc($low_stock_res)){
    $items[] = $row;
}

echo json_encode(['count' => count($items), 'items' => $items]);