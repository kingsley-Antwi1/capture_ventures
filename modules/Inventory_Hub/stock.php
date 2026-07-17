<?php
require_once __DIR__ . "/../../core/auth_check.php";
include __DIR__ . "/../../core/db_connect.php";

// LOG PAGE VIEW ACTIVITY
$log_user = $_SESSION['username'];
$log_role = $_SESSION['role'] ?? 'staff';
$log_time = date('Y-m-d H:i:s');
mysqli_query($conn, "INSERT INTO activity_log (username, role, action, description, timestamp) VALUES ('$log_user', '$log_role', 'View Page', 'Viewed Stock Management', '$log_time')");

// Only admin can access
if ($_SESSION['role'] != 'admin') {
    echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script><script>Swal.fire({icon: "error", title: "Access Denied", text: "Admin access required!"}).then(() => { window.location.href = "dashboard.php"; });</script>';
    exit();
}

include __DIR__ . "/../../includes/header.php";

// =========================
// HANDLE ADD STOCK (POST)
// =========================
// Only process if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_stock'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $notes = trim($_POST['notes']);

    if ($quantity <= 0) {
        $_SESSION['stock_error'] = "Invalid quantity.";
        header("Location: stock.php"); exit();
    }

    // Robust fetch without get_result (for older PHP/non-mysqlnd)
    $stmt = mysqli_prepare($conn, "SELECT product_name, product_price, product_stock FROM product WHERE product_id = ? AND is_deleted = 0");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $p_name, $p_price, $p_stock);
    $found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($found) {
        $price = (float)$p_price;
        $old_stock = (int)$p_stock;
        $new_stock = $old_stock + $quantity;
        $total_amount = $price * $quantity;

        $stmt2 = mysqli_prepare($conn, "INSERT INTO stock_entry (product_id, old_stock, quantity_added, new_stock, total_amount, notes, date_added) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        mysqli_stmt_bind_param($stmt2, "iiiids", $product_id, $old_stock, $quantity, $new_stock, $total_amount, $notes);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_close($stmt2);

        mysqli_query($conn, "UPDATE product SET product_stock = $new_stock WHERE product_id = $product_id");

        mysqli_query($conn, "INSERT INTO activity_log (username, role, action, description, timestamp) VALUES ('$log_user', '$log_role', 'Stock Update', 'Added $quantity units to $p_name', NOW())");

        $_SESSION['stock_success'] = "Updated stock for " . $p_name;
        header("Location: stock.php"); exit();
    }
}

// =========================
// PAGINATION & FILTERS
// =========================
$filter = isset($_GET['filter']) && $_GET['filter'] === 'low' ? 'low' : 'all';
$limit = isset($_GET['limit']) ? ($_GET['limit'] === 'All' ? 'All' : (int)$_GET['limit']) : 10;
$page = (int)(isset($_GET['page']) ? $_GET['page'] : 1);

// Stock Summary Data
$summary_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(product_stock) as total_units, COUNT(*) as unique_items FROM product WHERE is_deleted = 0"));
$total_units = $summary_data['total_units'] ?? 0;
$total_items = $summary_data['unique_items'] ?? 0;

// Current Stock Data
$stock_status_sql = "SELECT product_name, product_stock, product_price, product_id FROM product WHERE is_deleted = 0" . ($filter === 'low' ? " AND product_stock < 5" : "") . " ORDER BY product_stock ASC";
$status_result = mysqli_query($conn, $stock_status_sql);

// Stock History Pagination
$hist_limit = 10;
$hist_page = (int)(isset($_GET['hpage']) ? $_GET['hpage'] : 1);
$hist_start = ($hist_page - 1) * $hist_limit;
$hist_total_rows = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM stock_entry"))['total'];
$hist_total_pages = ceil($hist_total_rows / $hist_limit);

$stock_history = mysqli_query($conn, "SELECT s.*, p.product_name FROM stock_entry s JOIN product p ON s.product_id = p.product_id ORDER BY s.date_added DESC LIMIT $hist_start, $hist_limit");
?>

<style>
/* Premium Stock Layout */
.stock-header { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px; }
.stat-mini { 
    background: var(--card); 
    padding: 20px; 
    border-radius: 16px; 
    box-shadow: var(--shadow); 
    border: 1px solid var(--glass-border); 
}
.stat-mini label { font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; display: block; }
.stat-mini .val { font-size: 24px; font-weight: 800; color: var(--text); }

.stock-grid { display: grid; grid-template-columns: 350px 1fr; gap: 25px; align-items: start; }
.panel { background: var(--card); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); padding: 25px; border-radius: var(--radius); box-shadow: var(--shadow); border: 1px solid var(--glass-border); }
.panel-title { font-size: 16px; font-weight: 800; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }

.search-results { background: var(--bg); border: 1px solid var(--glass-border); border-radius: 12px; max-height: 200px; overflow-y: auto; margin-top: 5px; box-shadow: 0 10px 25px rgba(0,0,0,0.4); }
.search-item { padding: 12px; cursor: pointer; border-bottom: 1px solid var(--glass-border); font-size: 13px; color: var(--text); }
.search-item:hover { background: rgba(255,255,255,0.05); }

.badge-low { background: #fef2f2; color: #dc2626; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; white-space: nowrap; display: inline-block; }
.badge-ok { background: #f0fdf4; color: #16a34a; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; white-space: nowrap; display: inline-block; }
.badge-warn { background: #fffbeb; color: #d97706; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 800; white-space: nowrap; display: inline-block; }

@media (max-width: 1000px) { .stock-grid { grid-template-columns: 1fr; } }
</style>

<?php if (isset($_SESSION['stock_success'])): ?>
    <script>Swal.fire({icon: 'success', title: 'Success', text: '<?= $_SESSION['stock_success'] ?>'});</script>
<?php unset($_SESSION['stock_success']); endif; ?>

<h2 style="margin-bottom: 25px;">📉 Stock Inventory Hub</h2>

<!-- Top Stats Row -->
<div class="stock-header">
    <div class="stat-mini">
        <label>Total Units In Stock</label>
        <div class="val"><?= number_format($total_units) ?></div>
    </div>
    <div class="stat-mini">
        <label>Active Products</label>
        <div class="val"><?= $total_items ?></div>
    </div>
    <div class="stat-mini">
        <label>Low Stock Warnings</label>
        <div class="val" style="color: var(--danger);"><?= mysqli_num_rows(mysqli_query($conn, "SELECT product_id FROM product WHERE product_stock < 5 AND is_deleted = 0")) ?></div>
    </div>
</div>

<div class="stock-grid">
    <!-- ADD STOCK SIDEBAR -->
    <div class="panel">
        <h4 class="panel-title"><span>➕</span> Manual Stock Entry</h4>
        <form method="post" id="stockUpdateForm">
            <div style="margin-bottom: 15px;">
                <label style="font-size: 12px; font-weight: 700; color: var(--muted);">Find Product</label>
                <div style="position: relative;">
                    <input type="text" id="searchProduct" class="input" placeholder="Search by name, ID or supplier..." autocomplete="off">
                    <div id="results" class="search-results" style="display:none;"></div>
                </div>
            </div>

            <input type="hidden" name="product_id" id="product_id">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px;">
                <div>
                    <label style="font-size: 11px; font-weight: 700; color: var(--muted);">Unit Price</label>
                    <input type="text" id="priceInput" class="input" readonly style="color:var(--brand-light); border-color:var(--glass-border); font-weight:800;">
                </div>
                <div>
                    <label style="font-size: 11px; font-weight: 700; color: var(--muted);">Current Qty</label>
                    <input type="text" id="stockInput" class="input" readonly style="color:var(--text); border-color:var(--glass-border); font-weight:800;">
                </div>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="font-size: 12px; font-weight: 700; color: var(--muted);">Quantity to Add</label>
                <input type="number" name="quantity" id="quantity" class="input" required min="1">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="font-size: 12px; font-weight: 700; color: var(--muted);">Reference/Notes</label>
                <input type="text" name="notes" placeholder="e.g. New Shipment" class="input">
            </div>

            <button type="submit" name="add_stock" id="addStockBtn" class="btn btn-brand" style="width:100%; justify-content:center; padding:15px; font-weight:800;">Perform Stock Entry →</button>
        </form>
    </div>

    <!-- CURRENT STOCK TABLE -->
    <div class="panel">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h4 class="panel-title" style="margin:0;"><span>📦</span> Current Inventory Balance</h4>
            <div style="display:flex; gap:10px;">
                <a href="?filter=all" class="btn <?= $filter == 'all' ? 'btn-brand' : 'btn-dark' ?>" style="font-size:11px; padding:6px 12px;">All Items</a>
                <a href="?filter=low" class="btn <?= $filter == 'low' ? 'btn-danger' : 'btn-dark' ?>" style="font-size:11px; padding:6px 12px;">Low Stock Only</a>
            </div>
        </div>

        <div class="table-wrap" style="max-height: 500px; overflow-y:auto; border: 1px solid var(--glass-border); border-radius:12px;">
            <table style="width:100%; border-collapse: collapse; background:transparent;">
                <thead style="background:rgba(255,255,255,0.02); position:sticky; top:0;">
                    <tr>
                        <th style="padding:12px; text-align:left; font-size:12px; color:var(--muted); text-transform:uppercase;">Product Name</th>
                        <th style="padding:12px; text-align:center; font-size:12px; color:var(--muted); text-transform:uppercase;">Price</th>
                        <th style="padding:12px; text-align:center; font-size:12px; color:var(--muted); text-transform:uppercase;">Balance</th>
                        <th style="padding:12px; text-align:right; font-size:12px; color:var(--muted); text-transform:uppercase;">Action</th>
                    </tr>
                </thead>
                <tbody style="font-size:14px;">
                    <?php while($row = mysqli_fetch_assoc($status_result)): ?>
                        <tr style="border-bottom: 1px solid var(--glass-border);">
                            <td style="padding:15px; font-weight:600; color:var(--text);"><?= htmlspecialchars($row['product_name']) ?></td>
                            <td style="padding:15px; text-align:center;">₵<?= number_format($row['product_price'], 2) ?></td>
                            <td style="padding:15px; text-align:center;">
                                <span class="<?= $row['product_stock'] < 5 ? 'badge-low' : 'badge-ok' ?>"><?= $row['product_stock'] ?> units</span>
                            </td>
                            <td style="padding:15px; text-align:right;">
                                <button class="btn btn-brand" onclick="prefillStock(<?= $row['product_id'] ?>, '<?= addslashes($row['product_name']) ?>', <?= $row['product_price'] ?>, <?= $row['product_stock'] ?>)" style="padding:6px 12px; font-size:11px; border-radius:8px;">Select</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- AUDIT HISTORY -->
<div class="panel" style="margin-top:25px; padding:0; overflow:hidden;">
    <div onclick="toggleHistory()" style="padding:20px; cursor:pointer; display:flex; justify-content:space-between; align-items:center; background:rgba(255,255,255,0.02); border-bottom:1px solid var(--glass-border); transition:all 0.3s;">
        <h4 style="margin:0; display:flex; align-items:center; gap:10px;">
            <span style="font-size:18px;">📜</span> Stock Transaction History (Recent)
        </h4>
        <div id="histCaret" style="transition:transform 0.3s; font-size:12px; opacity:0.5;">▼</div>
    </div>
    
    <div id="historyContent" style="max-height:0; overflow:hidden; transition:max-height 0.5s ease-out; padding:0 20px;">
        <div style="padding:20px 0;">
            <div class="table-wrap">
                <table style="width:100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background:rgba(255,255,255,0.02); border-bottom: 1px solid var(--glass-border);">
                            <th style="padding:15px; text-align:left; font-size:11px; color:var(--muted); text-transform:uppercase;">Ref Data</th>
                            <th style="padding:15px; text-align:center; font-size:11px; color:var(--muted); text-transform:uppercase;">Old</th>
                            <th style="padding:15px; text-align:center; font-size:11px; color:var(--muted); text-transform:uppercase;">Change</th>
                            <th style="padding:15px; text-align:center; font-size:11px; color:var(--muted); text-transform:uppercase;">New Balance</th>
                            <th style="padding:15px; text-align:center; font-size:11px; color:var(--muted); text-transform:uppercase;">Value</th>
                            <th style="padding:15px; text-align:left; font-size:11px; color:var(--muted); text-transform:uppercase;">Notes</th>
                        </tr>
                    </thead>
                    <tbody style="font-size:13px;">
                        <?php while($row = mysqli_fetch_assoc($stock_history)): ?>
                            <tr style="border-bottom: 1px solid var(--glass-border); height: 60px;">
                                <td style="padding:15px;">
                                    <div style="font-weight:700;"><?= htmlspecialchars($row['product_name']) ?></div>
                                    <div style="font-size:10px; color:var(--muted);"><?= date("d M Y | H:i", strtotime($row['date_added'])) ?></div>
                                </td>
                                <td style="padding:15px; text-align:center; color:var(--muted);"><?= $row['old_stock'] ?></td>
                                <td style="padding:15px; text-align:center;">
                                    <?php $q = $row['quantity_added']; if($q>0) echo "<span style='color:#10b981; font-weight:800;'>+$q</span>"; else echo "<span style='color:#ef4444; font-weight:800;'>$q</span>"; ?>
                                </td>
                                <td style="padding:15px; text-align:center; font-weight:800;"><?= $row['new_stock'] ?></td>
                                <td style="padding:15px; text-align:center;">₵<?= number_format(abs($row['total_amount']), 2) ?></td>
                                <td style="padding:15px; color:var(--muted);"><em><?= htmlspecialchars($row['notes']) ?></em></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Simple Pagination for History -->
            <div style="display:flex; justify-content:center; gap:8px; margin-top:20px;">
                <?php for($i=1; $i<=$hist_total_pages; $i++): ?>
                    <a href="?hpage=<?= $i ?>" class="pagination-btn <?= $i==$hist_page ? 'active' : '' ?>" style="padding:8px 14px; font-size:12px;"><?= $i ?></a>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>

<script>
function toggleHistory() {
    const content = document.getElementById("historyContent");
    const caret = document.getElementById("histCaret");
    
    if (content.style.maxHeight === "0px" || content.style.maxHeight === "") {
        content.style.maxHeight = "2000px"; // Large enough for content
        caret.style.transform = "rotate(180deg)";
        localStorage.setItem("showHistory", "true");
    } else {
        content.style.maxHeight = "0px";
        caret.style.transform = "rotate(0deg)";
        localStorage.setItem("showHistory", "false");
    }
}

document.addEventListener("DOMContentLoaded", function() {
    // Persist history state
    if (localStorage.getItem("showHistory") === "true" || window.location.search.includes("hpage")) {
        const content = document.getElementById("historyContent");
        const caret = document.getElementById("histCaret");
        if(content) content.style.maxHeight = "2000px";
        if(caret) caret.style.transform = "rotate(180deg)";
    }
});

/**
 * LEGACY COMPATIBLE SELECT FUNCTION
 */
function selectProduct(id, name, price, stock) {
    console.log("Selecting product:", id);
    
    const productIdInput = document.getElementById("product_id");
    const searchInput = document.getElementById("searchProduct");
    const priceInput = document.getElementById("priceInput");
    const stockInput = document.getElementById("stockInput");
    const resultsDiv = document.getElementById("results");
    const quantityInput = document.getElementById("quantity");

    if (productIdInput) productIdInput.value = id;
    if (searchInput) searchInput.value = name;
    if (priceInput) priceInput.value = "₵" + parseFloat(price).toFixed(2);
    if (stockInput) stockInput.value = stock;
    
    if (resultsDiv) resultsDiv.style.display = "none";
    if (quantityInput) quantityInput.focus();
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Global alias for compatibility
const prefillStock = selectProduct;

document.addEventListener("DOMContentLoaded", function() {
    const search = document.getElementById("searchProduct");
    const results = document.getElementById("results");
    
    if(search) {
        search.addEventListener("keyup", function() {
            const term = this.value.trim();
            if(term.length < 1) { 
                if(results) results.style.display="none"; 
                return; 
            }
            
            fetch("<?= BASE_URL ?>api/search_product.php?term=" + encodeURIComponent(term))
            .then(res => res.text())
            .then(data => {
                if(results) {
                    results.innerHTML = data;
                    results.style.display = data.trim() !== "" ? "block" : "none";
                }
            })
            .catch(err => {
                console.error("Search fetch failed:", err);
            });
        });
    }

    if(results) {
        results.addEventListener("click", function(e) {
            const item = e.target.closest(".stock-search-item");
            if(item && !item.classList.contains('archived')) {
                const namePart = item.querySelector('.name-part');
                const name = namePart ? namePart.innerText : item.innerText;
                selectProduct(
                    item.dataset.id, 
                    name.replace('(Archived)', '').trim(), 
                    item.dataset.price, 
                    item.dataset.stock
                );
            }
        });
    }

    // Prevent double submission and show confirmation
    const stockForm = document.getElementById("stockUpdateForm");
    const addBtn = document.getElementById("addStockBtn");
    
    if(stockForm && addBtn) {
        stockForm.addEventListener("submit", function(e) {
            e.preventDefault(); // Stop immediate submission
            
            const pName = document.getElementById("searchProduct").value;
            const qty = document.getElementById("quantity").value;

            Swal.fire({
                title: 'Confirm Stock Entry',
                html: `Are you sure you want to add <b>${qty} units</b> to <b>${pName}</b>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Add Now!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Add a hidden input to ensure 'add_stock' is sent
                    const hidden = document.createElement("input");
                    hidden.type = "hidden";
                    hidden.name = "add_stock";
                    hidden.value = "1";
                    stockForm.appendChild(hidden);
                    
                    addBtn.innerHTML = "Processing...";
                    addBtn.disabled = true;
                    stockForm.submit(); // Submit the form programmatically
                }
            });
        });
    }
});
</script>

<?php include __DIR__ . "/../../includes/footer.php"; ?>