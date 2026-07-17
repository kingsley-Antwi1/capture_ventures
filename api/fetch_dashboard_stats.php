<?php
header('Content-Type: application/json');
session_start();
include __DIR__ . "/../core/db_connect.php";

if (!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

$response = [];

/* ================= 1. LAST 7 DAYS SALES (For Line Chart) ================= */
$last_7_days_sql = "
    SELECT 
        DATE_FORMAT(dates.date, '%d %b') as day_label,
        IFNULL(SUM(si.total), 0) as total_sales
    FROM (
        SELECT CURDATE() - INTERVAL (a.a + (10 * b.a)) DAY as date
        FROM (SELECT 0 as a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) as a
        CROSS JOIN (SELECT 0 as a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) as b
    ) as dates
    LEFT JOIN sales s ON DATE(s.sale_date) = dates.date
    LEFT JOIN sale_items si ON s.sales_id = si.sale_id
    WHERE dates.date BETWEEN CURDATE() - INTERVAL 6 DAY AND CURDATE()
    GROUP BY dates.date
    ORDER BY dates.date ASC
";
$res_7days = mysqli_query($conn, $last_7_days_sql);
$sales_trend = [];
while ($row = mysqli_fetch_assoc($res_7days)) {
    $sales_trend[] = $row;
}
$response['sales_trend'] = $sales_trend;

/* ================= 2. TOP 5 BEST SELLERS ================= */
$best_sellers_sql = "
    SELECT 
        p.product_name,
        SUM(si.quantity) as total_qty,
        SUM(si.total) as total_revenue
    FROM sale_items si
    JOIN product p ON si.product_id = p.product_id
    GROUP BY si.product_id
    ORDER BY total_revenue DESC
    LIMIT 5
";
$res_best = mysqli_query($conn, $best_sellers_sql);
$best_sellers = [];
while ($row = mysqli_fetch_assoc($res_best)) {
    $best_sellers[] = $row;
}
$response['best_sellers'] = $best_sellers;

/* ================= 3. GROWTH METRICS (Weekly, Monthly, Yearly) ================= */
date_default_timezone_set('Africa/Accra');

function getRevenueForPeriod($conn, $start_date, $end_date) {
    $sql = "SELECT IFNULL(SUM(si.total), 0) as total 
            FROM sale_items si 
            JOIN sales s ON si.sale_id = s.sales_id 
            WHERE s.sale_date BETWEEN '$start_date' AND '$end_date'";
    $res = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($res)['total'];
}

// WEEKLY
$curr_week_start = date('Y-m-d', strtotime('monday this week'));
$prev_week_start = date('Y-m-d', strtotime('monday last week'));
$prev_week_end = date('Y-m-d', strtotime('sunday last week'));
$rev_curr_week = getRevenueForPeriod($conn, $curr_week_start, date('Y-m-d'));
$rev_prev_week = getRevenueForPeriod($conn, $prev_week_start, $prev_week_end);

// MONTHLY
$curr_month_start = date('Y-m-01');
$prev_month_start = date('Y-m-01', strtotime('first day of last month'));
$prev_month_end = date('Y-m-t', strtotime('last day of last month'));
$rev_curr_month = getRevenueForPeriod($conn, $curr_month_start, date('Y-m-d'));
$rev_prev_month = getRevenueForPeriod($conn, $prev_month_start, $prev_month_end);

// YEARLY
$curr_year_start = date('Y-01-01');
$prev_year_start = date('Y-01-01', strtotime('-1 year'));
$prev_year_end = date('Y-12-31', strtotime('-1 year'));
$rev_curr_year = getRevenueForPeriod($conn, $curr_year_start, date('Y-m-d'));
$rev_prev_year = getRevenueForPeriod($conn, $prev_year_start, $prev_year_end);

function calculateGrowth($current, $previous) {
    if ($previous == 0) return ($current > 0) ? 100 : 0;
    return round((($current - $previous) / $previous) * 100, 1);
}

$response['growth'] = [
    'weekly' => [
        'current'  => $rev_curr_week,
        'previous' => $rev_prev_week,
        'percent'  => calculateGrowth($rev_curr_week, $rev_prev_week)
    ],
    'monthly' => [
        'current'  => $rev_curr_month,
        'previous' => $rev_prev_month,
        'percent'  => calculateGrowth($rev_curr_month, $rev_prev_month)
    ],
    'yearly' => [
        'current'  => $rev_curr_year,
        'previous' => $rev_prev_year,
        'percent'  => calculateGrowth($rev_curr_year, $rev_prev_year)
    ]
];

/* ================= 4. LOW STOCK COUNT ================= */
$low_stock_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM product WHERE product_stock < 5 AND is_deleted = 0");
$response['low_stock_count'] = (int)mysqli_fetch_assoc($low_stock_res)['total'];

/* ================= 5. STAFF COUNTS ================= */
$admin_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'admin'");
$cashier_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'cashier'");
$response['staff_counts'] = [
    'admins' => (int)mysqli_fetch_assoc($admin_count_res)['total'],
    'cashiers' => (int)mysqli_fetch_assoc($cashier_count_res)['total']
];

/* ================= 6. PRODUCT & SUPPLIER COUNTS ================= */
$product_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM product WHERE is_deleted = 0");
$supplier_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM supplier");
$response['inventory_counts'] = [
    'products' => (int)mysqli_fetch_assoc($product_count_res)['total'],
    'suppliers' => (int)mysqli_fetch_assoc($supplier_count_res)['total']
];

/* ================= 7. RECENT ACTIVITY LOGS & SMART SUMMARY ================= */
$logs_res = mysqli_query($conn, "SELECT username, role, action, description, timestamp FROM activity_log ORDER BY timestamp DESC LIMIT 50");
$activities = [];
$summary_parts = [];
$time_context = "recently";

$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));

while ($row = mysqli_fetch_assoc($logs_res)) {
    $activities[] = $row;
    
    // Check timing of the most recent action to set context
    if(count($summary_parts) == 0) {
        $log_date = date('Y-m-d', strtotime($row['timestamp']));
        if($log_date == $today) $time_context = "today";
        elseif($log_date == $yesterday) $time_context = "since yesterday";
    }

    // Build unique actions list (top 3 unique actions)
    if(count($summary_parts) < 3) {
        $action_text = "";
        if($row['action'] == 'Sale') $action_text = "recorded new sales";
        elseif($row['action'] == 'Add Product') $action_text = "added new items to the catalog";
        elseif($row['action'] == 'Stock Update') $action_text = "updated stock levels";
        elseif($row['action'] == 'Login') $action_text = "signed into the dashboard";
        elseif($row['action'] == 'Delete Product') $action_text = "cleaned up some old products";
        
        if($action_text != "" && !in_array($action_text, $summary_parts)) {
            $summary_parts[] = $action_text;
        }
    }
}
$response['activity_logs'] = $activities;

// Generate the "Smart Lively" sentence
$summary_text = "HEY " . $_SESSION['username'] . "! ";
if(count($summary_parts) > 0) {
    $last_part = array_pop($summary_parts);
    $intro = (count($summary_parts) > 0) ? implode(", ", $summary_parts) . " and " . $last_part : $last_part;
    
    if($time_context == "today") {
        $summary_text .= "You've been busy today! So far, you have " . $intro . ". What's next on your list?";
    } elseif($time_context == "since yesterday") {
        $summary_text .= "Good to see you back. Since yesterday, you have " . $intro . ". Ready to crush it today?";
    } else {
        $summary_text .= "Welcome back! Recently, you have " . $intro . ". What would you like to achieve today?";
    }
} else {
    $summary_text .= "Everything is quiet in the system right now. Ready to start some business?";
}
$response['lively_summary'] = $summary_text;

echo json_encode($response);
exit();
?>
