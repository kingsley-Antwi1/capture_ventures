<?php

if(!isset($_SESSION['username'])){
    header("Location: index.php?error=Please login first");
    exit();
}

header('Content-Type: application/json');
include __DIR__ . "/../core/db_connect.php"; // Established connection

$term = isset($_GET['term']) ? $_GET['term'] : '';
$search_term = "%" . $term . "%";

// Only fetch products with stock > 0 and that are active/not deleted
$stmt = $conn->prepare("SELECT product_id, product_name, product_price, product_stock
        FROM product
        WHERE (product_name LIKE ? OR product_id LIKE ?)
        AND product_stock > 0
        AND is_active = 1
        AND (is_deleted = 0 OR is_deleted IS NULL)
        ORDER BY product_name ASC");

$stmt->bind_param("ss", $search_term, $search_term);
$stmt->execute();
$result = $stmt->get_result();

$products = [];
if($result){
    while($row = $result->fetch_assoc()){
        $products[] = $row;
    }
}

// Return JSON
echo json_encode($products);
?>