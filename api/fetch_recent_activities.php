<?php
header('Content-Type: application/json');
include __DIR__ . "/../core/db_connect.php";

// Set timezone for consistent timestamps
date_default_timezone_set("Africa/Accra");

/* ================= RECENT ACTIVITIES (Combined for Pulse) ================= */
$activities = [];

// 1. Recent Sales
$sales_res = mysqli_query($conn, "
    SELECT s.sales_id, s.sale_date, SUM(si.total) AS total_amount
    FROM sales s
    JOIN sale_items si ON s.sales_id = si.sale_id
    GROUP BY s.sales_id
    ORDER BY s.sale_date DESC
    LIMIT 10
");
while($row = mysqli_fetch_assoc($sales_res)){
    $activities[] = [
        'type' => 'sale',
        'title' => 'New Sale #'.$row['sales_id'],
        'desc' => 'Total revenue: ₵'.number_format($row['total_amount'], 2),
        'time' => $row['sale_date'],
        'timestamp' => strtotime($row['sale_date'])
    ];
}

// 2. Recent Stock Updates (Low stock warnings)
$stock_res = mysqli_query($conn, "
    SELECT product_name, product_stock
    FROM product
    WHERE product_stock < 5 AND is_deleted = 0
    ORDER BY product_stock ASC
");
while($row = mysqli_fetch_assoc($stock_res)){
    $activities[] = [
        'type' => 'alert',
        'title' => 'Low Stock Warning',
        'desc' => $row['product_name'] . ' is low ('.$row['product_stock'].' left)',
        'time' => 'Action required',
        'timestamp' => time() // Assume current for alerts
    ];
}

// 3. New Products Added
$prod_res = mysqli_query($conn, "
    SELECT product_name, created_at
    FROM product
    WHERE is_deleted = 0
    ORDER BY created_at DESC
    LIMIT 5
");
while($row = mysqli_fetch_assoc($prod_res)){
    $activities[] = [
        'type' => 'product',
        'title' => 'New Product Added',
        'desc' => $row['product_name'],
        'time' => $row['created_at'],
        'timestamp' => strtotime($row['created_at'])
    ];
}

// Get limit from request
$limit = isset($_GET['limit']) ? $_GET['limit'] : 15;

// Sort all activities by timestamp DESC
usort($activities, function($a, $b) {
    return $b['timestamp'] - $a['timestamp'];
});

if ($limit === 'all') {
    echo json_encode($activities);
} else {
    $limit = (int)$limit;
    echo json_encode(array_slice($activities, 0, $limit));
}
exit();