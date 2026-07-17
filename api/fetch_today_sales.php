<?php
include __DIR__ . "/../core/db_connect.php";

/* Recent Products */
$recent_products_res = mysqli_query($conn,"SELECT product_name, product_price FROM product WHERE is_deleted = 0 ORDER BY created_at DESC LIMIT 5");
$products = mysqli_fetch_all($recent_products_res, MYSQLI_ASSOC);

/* Recent Suppliers */
$recent_suppliers_res = mysqli_query($conn,"SELECT supplier_name, supplier_contact FROM supplier ORDER BY created_at DESC LIMIT 5");
$suppliers = mysqli_fetch_all($recent_suppliers_res, MYSQLI_ASSOC);

/* Recent Stock */
$recent_stock_res = mysqli_query($conn,"SELECT product_name, product_stock FROM product WHERE is_deleted = 0 ORDER BY product_id DESC LIMIT 5");
$stock = mysqli_fetch_all($recent_stock_res, MYSQLI_ASSOC);

/* Today's Sales (Shift Logic: 6am to 10pm Ghana Time) */
date_default_timezone_set('Africa/Accra');
$current_hour = (int)date('G'); // 0 to 23
$today = date('Y-m-d');

$today_sales = 0;

// ONLY calculate if we are within the shift (6 AM to 11 PM / 22:59)
if ($current_hour >= 6 && $current_hour < 23) {
    $sales_stmt = $conn->prepare("
        SELECT SUM(si.total) as total_today 
        FROM sale_items si 
        JOIN sales s ON si.sale_id = s.sales_id 
        WHERE DATE(s.sale_date) = ?
    ");
    $sales_stmt->bind_param("s", $today);
    $sales_stmt->execute();
    $sales_stmt->bind_result($today_sales_sum);
    $sales_stmt->fetch();
    $today_sales = $today_sales_sum ?? 0;
    $sales_stmt->close();
} 
// If it's outside 6am-11pm, $today_sales stays 0

echo json_encode([
    "products"=>$products,
    "suppliers"=>$suppliers,
    "stock"=>$stock,
    "today_sales"=>$today_sales
]);
exit();
?>