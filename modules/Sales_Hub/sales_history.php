<?php
require_once __DIR__ . "/../../core/auth_check.php";
include __DIR__ . "/../../core/db_connect.php";

// LOG PAGE VIEW ACTIVITY
$log_user = $_SESSION['username'];
$log_role = $_SESSION['role'] ?? 'staff';
$log_time = date('Y-m-d H:i:s');
$log_action = "View Page";
$log_desc = "Viewed Sales History";
$log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, ?, ?, ?, ?)");
$log_stmt->bind_param("sssss", $log_user, $log_role, $log_action, $log_desc, $log_time);
$log_stmt->execute();
$log_stmt->close();

include __DIR__ . "/../../includes/header.php";

// =========================
// PAGINATION LOGIC
// =========================
$limit_options = [5, 10, 15, 20, 25, 30, 35, 50, 'All'];
$limit_raw = isset($_GET['limit']) ? $_GET['limit'] : 10;
$limit = in_array($limit_raw, $limit_options) ? $limit_raw : 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

$total_sales_res = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sales");
$total_sales = mysqli_fetch_assoc($total_sales_res)['total'];

if ($limit === 'All') {
    $current_limit = $total_sales; $start = 0; $total_pages = 1;
} else {
    $current_limit = (int)$limit; $start = ($page - 1) * $current_limit; $total_pages = ceil($total_sales / $current_limit);
}
?>

<style>
.history-card { background: #000; padding: 25px; border-radius: var(--radius); box-shadow: var(--shadow); margin-bottom: 25px; border: 1px solid var(--glass-border); }
.sale-group-header { background: #111; border-left: 4px solid var(--brand); padding: 12px 20px; font-weight: 800; font-size: 14px; display: flex; justify-content: space-between; align-items: center; margin-top: 20px; border-radius: 8px 8px 0 0; color: #fff; border: 1px solid var(--glass-border); border-bottom: none; }
.sale-table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
.sale-table th { font-size: 11px; color: var(--muted); text-transform: uppercase; padding: 12px; text-align: left; border-bottom: 1px solid var(--glass-border); }
.sale-table td { padding: 12px; font-size: 13px; border-bottom: 1px solid var(--glass-border); color: var(--text); }
.sale-total-row { background: rgba(0,0,0,0.1); font-weight: 800; color: var(--text); }
.summary-ribbon { background: var(--nav); color: white; padding: 20px; border-radius: 16px; display: flex; justify-content: space-between; align-items: center; margin-top: 30px; box-shadow: var(--shadow); }

/* Pagination Black Theme */
.pagination-btn {
    padding: 10px 18px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 800;
    transition: all 0.2s;
    background: #000 !important;
    border: 1px solid var(--glass-border) !important;
    color: rgba(255,255,255,0.6) !important;
}
.pagination-btn:hover {
    background: #111 !important;
    color: #fff !important;
    transform: translateY(-2px);
}
.pagination-btn.active {
    background: var(--brand) !important;
    border-color: var(--brand) !important;
    color: #fff !important;
    box-shadow: 0 4px 6px rgba(99, 102, 241, 0.3);
}
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="margin:0;">📜 Sales Ledger History</h2>
    <form method="get" id="limitForm" style="display:flex; align-items:center; gap:10px;">
        <label style="font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase;">Show per page:</label>
        <select name="limit" onchange="this.form.submit()" class="input" style="width: auto; padding: 8px 12px; font-weight: 700;">
            <?php foreach($limit_options as $opt): ?>
                <option value="<?= $opt ?>" <?= $opt == $limit ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<?php
$sql = "
    SELECT s.sales_id, s.sale_date, si.quantity, si.price, si.total, p.product_name, s.customer_name
    FROM (
        SELECT sales_id, sale_date, customer_name 
        FROM sales 
        ORDER BY sales_id DESC 
        LIMIT " . (int)$current_limit . " OFFSET " . (int)$start . "
    ) s
    JOIN sale_items si ON s.sales_id = si.sale_id
    JOIN product p ON si.product_id = p.product_id
    ORDER BY s.sales_id DESC, si.item_id ASC
";

$result = mysqli_query($conn, $sql);
$rows = [];
$page_grand_total = 0;
while($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
    $page_grand_total += $row['total'];
}

if(!empty($rows)): 
    $current_sale_id = -1;
    foreach($rows as $i => $row):
        if($current_sale_id != $row['sales_id']):
            if($current_sale_id != -1) echo "</table></div>"; // Close previous group
            $current_sale_id = $row['sales_id'];
?>
            <div class="history-item" style="margin-bottom: 30px;">
                <div class="sale-group-header">
                    <div>
                        <span style="opacity: 0.6; font-weight: 500;">Invoice #</span><?= $row['sales_id'] ?>
                        <span style="margin: 0 15px; background: #e2e8f0; width: 1px; height: 15px; display: inline-block; vertical-align: middle;"></span>
                        <span style="opacity: 0.6; font-weight: 500;">Customer:</span> <?= htmlspecialchars($row['customer_name'] ?? 'Walk-in') ?>
                    </div>
                    <div style="font-size: 12px; opacity: 0.7;">📅 <?= date("d M Y, H:i", strtotime($row['sale_date'])) ?></div>
                </div>
                <div class="history-card" style="background: var(--card); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--glass-border); padding: 25px; margin-bottom: 30px;">
                    <table class="sale-table">
                        <thead>
                            <tr>
                                <th style="width: 50%;">Product Details</th>
                                <th style="text-align: center;">Qty</th>
                                <th style="text-align: center;">Unit Price</th>
                                <th style="text-align: right;">Total Price</th>
                            </tr>
                        </thead>
<?php endif; ?>
                        <tr>
                            <td style="font-weight: 600; color: var(--text);"><?= htmlspecialchars($row['product_name']) ?></td>
                            <td style="text-align: center; color: var(--muted);"><?= $row['quantity'] ?></td>
                            <td style="text-align: center;">₵<?= number_format($row['price'], 2) ?></td>
                            <td style="text-align: right; font-weight: 700;">₵<?= number_format($row['total'], 2) ?></td>
                        </tr>
<?php
        // Check if next row is a different sale or end of rows to print total
        if(!isset($rows[$i+1]) || $rows[$i+1]['sales_id'] != $current_sale_id):
            // Calculate total for this specific sale group
            $sale_total = 0;
            foreach($rows as $r) { if($r['sales_id'] == $current_sale_id) $sale_total += $r['total']; }
?>
                        <tr class="sale-total-row">
                            <td colspan="3" style="text-align: right; padding: 15px;">TOTAL INVOICE AMOUNT:</td>
                            <td style="text-align: right; padding: 15px; font-size: 16px; color: var(--brand);">₵<?= number_format($sale_total, 2) ?></td>
                        </tr>
<?php endif; ?>
    <?php endforeach; echo "</table></div></div>"; ?>

<?php else: ?>
    <div class="history-card" style="text-align: center; padding: 80px; opacity: 0.8; background: #000;">
        <div style="font-size: 40px; margin-bottom: 15px;">🔍</div>
        <p>No sales records found on this ledger.</p>
    </div>
<?php endif; ?>

<div class="summary-ribbon">
    <div style="display: flex; align-items: center; gap: 15px;">
        <div style="background: rgba(255,255,255,0.1); padding: 10px; border-radius: 12px;">📄</div>
        <div>
            <div style="font-size: 11px; opacity: 0.6; font-weight: 800; text-transform: uppercase;">Reporting Page Summary</div>
            <div style="font-size: 14px; font-weight: 600;">Showing <?= count($rows) ?> items from current sales</div>
        </div>
    </div>
    <div style="text-align: right;">
        <div style="font-size: 11px; opacity: 0.6; font-weight: 800; text-transform: uppercase;">Cash Flow (Page)</div>
        <div style="font-size: 24px; font-weight: 900;">₵<?= number_format($page_grand_total, 2) ?></div>
    </div>
</div>

<div style="display: flex; justify-content: center; gap: 10px; margin-top: 30px;">
    <?php for($i=1; $i<=$total_pages; $i++): ?>
        <a href="?page=<?= $i ?>&limit=<?= $limit ?>" class="pagination-btn <?= $i==$page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
</div>

<?php include __DIR__ . "/../../includes/footer.php"; ?>