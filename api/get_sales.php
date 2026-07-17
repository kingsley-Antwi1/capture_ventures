<?php
include __DIR__ . "/../core/db_connect.php";

// Today's sales
$today_sales_res = mysqli_query($conn, "
    SELECT IFNULL(SUM(si.total),0) AS today_total 
    FROM sale_items si 
    INNER JOIN sales s ON si.sale_id = s.sales_id 
    WHERE DATE(s.sale_date) = CURDATE()
");
$today_sales = mysqli_fetch_assoc($today_sales_res)['today_total'];

// Total revenue (all time)
$total_revenue_res = mysqli_query($conn, "
    SELECT IFNULL(SUM(si.total),0) AS revenue 
    FROM sale_items si
");
$total_revenue = mysqli_fetch_assoc($total_revenue_res)['revenue'];

// Return as JSON
echo json_encode([
    'today_sales' => number_format($today_sales, 2),
    'total_revenue' => number_format($total_revenue, 2)
]);