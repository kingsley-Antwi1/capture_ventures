<?php
session_start();
include __DIR__ . "/../../core/db_connect.php";

if(!isset($_SESSION['username'])){
    header("Location: " . BASE_URL . "index.php?error=Please login first");
    exit();
}

// Get sale ID from URL
$sale_id = isset($_GET['sale_id']) ? (int)$_GET['sale_id'] : 0;
if($sale_id === 0){
    die("Invalid sale ID.");
}

// Fetch sale info (use correct column name: sales_id)
$sale_res = $conn->query("SELECT * FROM sales WHERE sales_id='$sale_id'");
$sale = $sale_res->fetch_assoc();
if(!$sale){
    die("Sale not found.");
}

// Fetch sale items
$items_res = $conn->query("
    SELECT si.*, p.product_name 
    FROM sale_items si
    LEFT JOIN product p ON si.product_id = p.product_id
    WHERE si.sale_id='$sale_id'
");

// Company info
$company_name = "🌟 Capture Venture";
$company_address = "Kumasi-Tanoso, Asht, Ghana";
$company_phone = "+233 24 559 9539";

// Seller and customer names
$seller_name = $_SESSION['username']; // use logged-in user automatically
$customer_name = $sale['customer_name'] ?? "Unknown Customer";

// Current date
date_default_timezone_set('Africa/Accra');
$current_date = date("d M Y, g:i A");

// Calculate grand total
$grand_total = 0;
$items = [];
while($row = $items_res->fetch_assoc()){
    $grand_total += $row['total'];
    $items[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Receipt #<?= $sale['sales_id'] ?></title>
<style>
    body { font-family: Arial, sans-serif; max-width: 480px; margin: auto; }
    h2, h3 { text-align: center; margin: 0; }
    .company-info { text-align: center; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border-bottom: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
    tfoot td { border-top: 2px solid #000; font-weight: bold; }
    .total-row td { border-top: 2px solid #000; font-size: 1.1em; }
    .right { text-align: right; }
</style>
</head>
<body>

<div class="company-info">
    <h2><?= $company_name ?></h2>
    <p><?= $company_address ?></p>
    <p>📞 <?= $company_phone ?></p>
</div>

<h3>🧾 Receipt #<?= $sale['sales_id'] ?></h3>
<p>Date: <?= $current_date ?></p>
<p>Seller: <?= htmlspecialchars($seller_name) ?></p>
<p>Customer: <?= htmlspecialchars($customer_name) ?></p>

<table>
    <thead>
        <tr>
            <th>Product</th>
            <th class="right">Price</th>
            <th class="right">Qty</th>
            <th class="right">Total</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($items as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['product_name']) ?></td>
            <td class="right"><?= number_format($item['price'], 2) ?></td>
            <td class="right"><?= $item['quantity'] ?></td>
            <td class="right"><?= number_format($item['total'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr class="total-row">
            <td colspan="3" class="right">Grand Total</td>
            <td class="right"><?= number_format($grand_total, 2) ?></td>
        </tr>
    </tfoot>
</table>

<p style="text-align:center; margin-top:20px;">💖 Thank you for shopping with us! 💖</p>

<style>
    /* Remove browser header/footer (URL, date, page number) from printed page */
    @page {
        margin: 0;
    }
    /* Hide the button when actually printing */
    @media print {
        .no-print { display: none !important; }
        body { margin: 15px; }
    }
</style>

<div class="no-print" style="text-align:center; margin-top:30px;">
    <button onclick="window.close()" style="padding:10px 20px; font-size:16px; background:#e74c3c; color:white; border:none; border-radius:5px; cursor:pointer;">
        ⬅️ Back to Sales
    </button>
</div>

<script>
window.onload = function() {
    window.print(); // Automatically open print dialog
};
</script>

</body>
</html>