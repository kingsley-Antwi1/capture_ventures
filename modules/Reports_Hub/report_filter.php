<?php
require_once __DIR__ . "/../../core/auth_check.php";
include __DIR__ . "/../../includes/header.php";

$cashier_res = mysqli_query($conn, "SELECT id, username FROM users WHERE role = 'cashier' AND is_approved = 1 ORDER BY username ASC");
$product_res = mysqli_query($conn, "SELECT product_id, product_name FROM product WHERE is_deleted = 0 ORDER BY product_name ASC");
$supplier_res = mysqli_query($conn, "SELECT supplier_id, supplier_name FROM supplier ORDER BY supplier_name ASC");
?>

<div style="text-align: center; margin-bottom: 40px;">
    <h2 style="margin: 0; font-size: 32px; font-weight: 900; color: var(--text);">📑 Business Intelligence Reports</h2>
    <p style="color: var(--muted); margin-top: 10px; font-weight: 500;">Configure your filters below to generate high-fidelity audit reports.</p>
</div>

<div style="max-width: 600px; margin: 40px auto; background: var(--card); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); padding: 35px; border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--glass-border);">
        <form action="view_report.php" method="GET" target="_blank">
            
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 25px; color: var(--brand); font-weight: 800; font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">
                <span>🕒</span> Date Range Configuration
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px;">
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Analysis Start</label>
                    <input type="date" name="start_date" class="input" value="<?= date('Y-m-01') ?>" style="padding: 14px; font-weight: 700;">
                </div>
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Analysis End</label>
                    <input type="date" name="end_date" class="input" value="<?= date('Y-m-t') ?>" style="padding: 14px; font-weight: 700;">
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 25px; color: #6366f1; font-weight: 800; font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">
                <span>🔍</span> Advanced Scope Filters
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 40px;">
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Report Taxonomy</label>
                    <select name="type" class="input" style="padding: 14px; font-weight: 700;">
                        <option value="all">Full Business Summary (All Tables)</option>
                        <option value="sales_history">Detailed Sales Report</option>
                        <option value="stock_entry">Stock & Inventory History</option>
                        <option value="product">Product Catalog List</option>
                        <option value="system_reports">Messaging & Feedback Reports</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Staff Attribution</label>
                    <select name="cashier_id" class="input" style="padding: 14px; font-weight: 700;">
                        <option value="">All Active Cashiers</option>
                        <?php while($c = mysqli_fetch_assoc($cashier_res)): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['username']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Specific Product Filter</label>
                    <select name="product_id" class="input" style="padding: 14px; font-weight: 700;">
                        <option value="">All Inventory Items</option>
                        <?php while($p = mysqli_fetch_assoc($product_res)): ?>
                            <option value="<?= $p['product_id'] ?>"><?= htmlspecialchars($p['product_name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; margin-bottom: 8px;">Supplier Origin</label>
                    <select name="supplier_id" class="input" style="padding: 14px; font-weight: 700;">
                        <option value="">All Registered Suppliers</option>
                        <?php while($s = mysqli_fetch_assoc($supplier_res)): ?>
                            <option value="<?= $s['supplier_id'] ?>"><?= htmlspecialchars($s['supplier_name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-brand" style="width: 100%; justify-content: center; padding: 20px; font-size: 18px; font-weight: 900; border-radius: 16px; box-shadow: 0 15px 25px -5px rgba(99, 102, 241, 0.3);">
                🚀 Run Intel Report Processor
            </button>
        </form>
    </div>
</div>

<p style="text-align: center; margin-top: 30px; font-size: 12px; color: var(--muted); font-weight: 600; opacity: 0.6;">
    Reports are generated in secure PDF format for offline storage and auditing.
</p>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
