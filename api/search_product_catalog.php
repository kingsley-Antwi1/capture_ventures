<?php
session_start();
include __DIR__ . "/../core/db_connect.php";

if(!isset($_SESSION['username'])){
    header("HTTP/1.1 401 Unauthorized");
    echo json_encode([]);
    exit();
}

header('Content-Type: application/json');

if(isset($_GET['term'])){
    $term = "%" . $_GET['term'] . "%";
    $view = isset($_GET['view']) && $_GET['view'] === 'archived' ? 'archived' : 'active';
    $is_active_val = ($view === 'active') ? 1 : 0;

    // Fetch matching products by name, supplier, or ID
    $stmt = mysqli_prepare($conn, "
        SELECT p.product_id, p.product_name, p.product_price, p.product_stock, 
               p.is_active, s.supplier_name
        FROM product p
        LEFT JOIN supplier s ON p.supplier_id = s.supplier_id
        WHERE (p.product_name LIKE ? OR s.supplier_name LIKE ? OR p.product_id LIKE ?) 
          AND p.is_active = ? 
          AND (p.is_deleted = 0 OR p.is_deleted IS NULL)
        ORDER BY p.product_id ASC
        LIMIT 15
    ");

    mysqli_stmt_bind_param($stmt, "sssi", $term, $term, $term, $is_active_val);
    mysqli_stmt_execute($stmt);
    
    // Bind results for max compatibility
    mysqli_stmt_bind_result($stmt, $p_id, $p_name, $p_price, $p_stock, $p_active, $s_name);

    $products = [];
    while(mysqli_stmt_fetch($stmt)){
        $products[] = [
            'product_id' => $p_id,
            'product_name' => $p_name,
            'product_price' => floatval($p_price),
            'product_stock' => intval($p_stock),
            'is_active' => (int)$p_active,
            'supplier_name' => $s_name ?? 'N/A',
            'is_archived' => ($p_active == 0)
        ];
    }

    mysqli_stmt_close($stmt);
    echo json_encode($products);
    exit;
}

echo json_encode([]);
exit;
?>