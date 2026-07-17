<?php
// =================== Process Actions BEFORE any HTML output ===================
session_start();
include __DIR__ . "/../../core/db_connect.php";

if(!isset($_SESSION['username'])){
    header("Location: index.php?error=Please login first");
    exit();
}

// =================== Handle Archive ===================
// Supports both GET (old links) and POST (new form approach)
$archive_id = 0;
if (isset($_GET['archive_id'])) $archive_id = (int)$_GET['archive_id'];
elseif (isset($_GET['delete_id'])) $archive_id = (int)$_GET['delete_id'];
elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['archive_product'])) $archive_id = (int)$_POST['archive_id'];

if ($archive_id > 0) {
    // Get product name for log
    $name_res = mysqli_query($conn, "SELECT product_name FROM product WHERE product_id = $archive_id");
    $name_row = mysqli_fetch_assoc($name_res);
    $p_name = $name_row['product_name'] ?? "Unknown Product";

    $stmt = $conn->prepare("UPDATE product SET is_active=0, is_deleted=0 WHERE product_id=?");
    $stmt->bind_param("i", $archive_id);
    $stmt->execute();
    $stmt->close();

    // LOG ARCHIVE ACTIVITY
    date_default_timezone_set('Africa/Accra');
    $log_user = $_SESSION['username'];
    $log_role = $_SESSION['role'];
    $log_time = date('Y-m-d H:i:s');
    $log_action = "Archive Product";
    $log_desc = "Archived product: $p_name (ID: $archive_id)";
    
    $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, ?, ?, ?, ?)");
    $log_stmt->bind_param("sssss", $log_user, $log_role, $log_action, $log_desc, $log_time);
    $log_stmt->execute();
    $log_stmt->close();

    header("Location: product_catalog.php?msg=Product+archived&type=warning&view=active");
    exit();
}

// =================== Handle Restore ===================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['restore_product'])) {
    $restore_id = isset($_POST['restore_id']) ? (int)$_POST['restore_id'] : 0;

    if ($restore_id > 0) {
        // Get product name for log
        $name_res = mysqli_query($conn, "SELECT product_name FROM product WHERE product_id = $restore_id");
        $name_row = mysqli_fetch_assoc($name_res);
        $p_name = $name_row['product_name'] ?? "Unknown Product";

        $stmt = mysqli_prepare($conn, "UPDATE product SET is_active=1, is_deleted=0 WHERE product_id=?");
        mysqli_stmt_bind_param($stmt, "i", $restore_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        // LOG RESTORE ACTIVITY
        date_default_timezone_set('Africa/Accra');
        $log_user = $_SESSION['username'];
        $log_role = $_SESSION['role'];
        $log_time = date('Y-m-d H:i:s');
        $log_action = "Restore Product";
        $log_desc = "Restored product: $p_name (ID: $restore_id)";
        
        $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, ?, ?, ?, ?)");
        $log_stmt->bind_param("sssss", $log_user, $log_role, $log_action, $log_desc, $log_time);
        $log_stmt->execute();
        $log_stmt->close();

        header("Location: product_catalog.php?msg=Product+restored&type=success&view=archived");
        exit();
    }
}

// =================== Now include the header (outputs HTML) ===================
include __DIR__ . "/../../includes/header.php";

// =================== Filter & Pagination ===================
$view = isset($_GET['view']) && $_GET['view'] === 'archived' ? 'archived' : 'active';
$is_active_val = ($view === 'active') ? 1 : 0;

$limit_options = [5, 10, 20, 30, 40, 50, 'ALL'];
$limit_raw = $_GET['limit'] ?? 10;

if ($limit_raw === 'ALL') {
    $limit = 999999; // Large number to fetch all
    $selected_limit = 'ALL';
} else {
    $limit = in_array((int)$limit_raw, $limit_options, true) ? (int)$limit_raw : 10;
    $selected_limit = $limit;
}

$page  = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// =================== Fetch Total Count ===================
$count_sql = "SELECT COUNT(*) AS total FROM product WHERE is_active = $is_active_val AND (is_deleted = 0 OR is_deleted IS NULL)";
$total_result = mysqli_query($conn, $count_sql);
$total_row = mysqli_fetch_assoc($total_result);
$total_products = (int)$total_row['total'];
$total_pages = ceil($total_products / $limit);

// =================== Fetch Products (direct query - all vars are integers, safe) ===================
$sql = "SELECT p.*, s.supplier_name 
        FROM product p 
        LEFT JOIN supplier s ON p.supplier_id = s.supplier_id
        WHERE p.is_active = $is_active_val AND (p.is_deleted = 0 OR p.is_deleted IS NULL)
        ORDER BY p.product_id ASC
        LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);
?>

<style>
/* Modernized Catalog Styles */
.catalog-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.filter-bar {
    background: var(--card);
    padding: 15px 20px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    display: flex;
    gap: 15px;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.search-container {
    flex: 1;
    position: relative;
    min-width: 200px;
}

.search-container span {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
}

.search-container .input { padding-left: 40px; }

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}

.product-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 20px;
    box-shadow: var(--shadow);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid var(--glass-border);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 200px;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.3);
    background: rgba(255, 255, 255, 0.05);
}

.product-card.archived {
    opacity: 0.5;
    background: rgba(0,0,0,0.2);
}

.product-card h3 { margin: 0 0 10px; font-size: 18px; color: var(--text); }
.product-card .price { font-size: 20px; font-weight: 800; color: var(--brand); margin-bottom: 15px; display: block; }

.product-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 15px;
}

.stock-tag {
    padding: 4px 10px;
    border-radius: 20px;
    font-weight: 700;
}

.stock-tag.low { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
.stock-tag.in { background: rgba(16, 185, 129, 0.1); color: #10b981; }

.stock-text-low { color: var(--danger); font-weight: 900; }
.stock-text-in { color: #10b981; font-weight: 900; }

.status-dot {
    height: 8px;
    width: 8px;
    display: inline-block;
    border-radius: 50%;
    margin-right: 5px;
}
.dot-low { background-color: var(--danger); box-shadow: 0 0 8px var(--danger); }
.dot-in { background-color: #10b981; box-shadow: 0 0 8px #10b981; }

.card-actions {
    display: flex;
    gap: 10px;
    border-top: 1px solid var(--glass-border);
    padding-top: 15px;
}

.card-actions .btn { flex: 1; justify-content: center; }

@media (max-width: 600px) {
    .catalog-header { flex-direction: column; align-items: flex-start; gap: 10px; }
    .filter-bar { flex-direction: column; align-items: stretch; }
}
/* Pagination Black Theme handled in header.php */
</style>

<div class="catalog-header">
    <div>
        <h2 style="margin:0;">📦 Product Catalog</h2>
        <p class="muted">Browse and manage all products defined in the system.</p>
    </div>
    <a href="products.php" class="btn btn-brand">➕ Add New Product</a>
</div>

<!-- High-Density Filter Bar -->
<div class="filter-bar">
    <div class="search-container">
        <span>🔍</span>
        <input type="text" id="catalogSearch" class="input" placeholder="Search by name or supplier..." value="<?= htmlspecialchars($search ?? '') ?>">
    </div>

    <div style="display:flex; gap:10px;">
        <a href="?view=active" class="btn <?= $view === 'active' ? 'btn-brand' : 'btn-dark' ?>">Active</a>
        <a href="?view=archived" class="btn <?= $view === 'archived' ? 'btn-brand' : 'btn-dark' ?>">Archived</a>
    </div>

    <form method="get" style="display:flex; align-items:center; gap:10px;">
        <input type="hidden" name="view" value="<?= $view ?>">
        <select name="limit" class="input" onchange="this.form.submit()" style="width: auto; background:rgba(255,255,255,0.05); color:#fff; border-color:var(--glass-border);">
            <?php foreach($limit_options as $opt): ?>
                <option value="<?= $opt ?>" <?= $selected_limit === $opt ? 'selected' : '' ?>>Show <?= $opt ?></option>
            <?php endforeach; ?>
        </select>
    </form>

    <a href="product_catalog.php" class="btn btn-secondary">🔄 Reset</a>
</div>

<?php if(isset($_GET['msg'])): ?>
    <script>
        Swal.fire({
            icon: "<?= htmlspecialchars($_GET['type'] ?? 'info') ?>",
            title: "Notification",
            text: "<?= htmlspecialchars($_GET['msg']) ?>",
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    </script>
<?php endif; ?>

<div class="product-grid" id="productContainer">
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <?php 
                $stock = (int)$row['product_stock'];
                $stockClass = ($stock <= 5) ? 'low' : 'in';
                $stockText = ($stock <= 5) ? 'Low Stock' : 'In Stock';
                $archivedClass = ($row['is_active'] == 0) ? 'archived' : '';
            ?>
            <div class="product-card <?= $archivedClass ?>" data-id="<?= $row['product_id'] ?>">
                <div>
                    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                        <h3 style="margin:0;"><?= htmlspecialchars($row['product_name']) ?></h3>
                        <span class="stock-tag <?= $stockClass ?>"><?= $stockText ?></span>
                    </div>
                    <span class="price">₵<?= number_format($row['product_price'], 2) ?></span>
                    
                    <div class="product-meta">
                        <span>🏷️ <?= htmlspecialchars($row['supplier_name']) ?></span>
                        <span>📦 Stock: <i class="status-dot dot-<?= $stockClass ?>"></i><strong class="stock-text-<?= $stockClass ?>"><?= $stock ?></strong></span>
                    </div>
                </div>

                <div class="card-actions">
                    <?php if ($row['is_active'] == 0): ?>
                        <form method="post" style="width:100%;">
                            <input type="hidden" name="restore_id" value="<?= $row['product_id'] ?>">
                            <button type="submit" name="restore_product" class="btn btn-brand" style="width:100%;">♻️ Restore</button>
                        </form>
                    <?php else: ?>
                        <a href="edit_product.php?id=<?= $row['product_id'] ?>" class="btn btn-warn">✏️ Edit</a>
                        <form method="post" style="display:inline; flex:1;">
                            <input type="hidden" name="archive_id" value="<?= $row['product_id'] ?>">
                            <button type="submit" name="archive_product" class="btn btn-danger" style="width:100%;">📦 Archive</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="grid-column: 1 / -1; text-align: center; padding: 50px; background: var(--card); border-radius: var(--radius); border: 1px solid var(--glass-border); box-shadow: var(--shadow);">
            <div style="font-size: 50px; margin-bottom: 20px;">🕵️‍♂️</div>
            <h3>No products found</h3>
            <p class="muted">Try adjusting your search or filters to find what you're looking for.</p>
        </div>
    <?php endif; ?>
</div>

<div id="catalogSearchResults" class="product-grid" style="display:none;"></div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
    <div style="margin-top: 30px; display: flex; justify-content: center; gap: 8px;">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?= $i ?>&limit=<?= $limit ?>&view=<?= $view ?>" 
               class="pagination-btn <?= $page == $i ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>

<script>
// Live Search Logic
const catalogSearchInput = document.getElementById('catalogSearch');
const catalogSearchResults = document.getElementById('catalogSearchResults');
const productContainer = document.getElementById('productContainer');

function performSearch() {
    const term = catalogSearchInput.value.trim();
    if(term.length < 1){
        catalogSearchResults.style.display = 'none';
        productContainer.style.display = 'grid';
        return;
    }

    fetch('<?= BASE_URL ?>api/search_product_catalog.php?term=' + encodeURIComponent(term) + '&view=<?= $view ?>')
        .then(res => res.json())
        .then(data => {
            let html = '';
            const esc = (str) => String(str).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
            
            if(data.length > 0){
                data.forEach(p => {
                    let stock = parseInt(p.product_stock);
                    let stockClass = stock <= 5 ? 'low' : 'in';
                    let stockText = stock <= 5 ? 'Low Stock' : 'In Stock';
                    let archivedClass = p.is_archived ? 'archived' : '';

                    html += `
                    <div class="product-card ${archivedClass}">
                        <div>
                            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                                <h3 style="margin:0;">${esc(p.product_name)}</h3>
                                <span class="stock-tag ${stockClass}">${stockText}</span>
                            </div>
                            <span class="price">₵${parseFloat(p.product_price).toFixed(2)}</span>
                            
                            <div class="product-meta">
                                <span>🏷️ ${esc(p.supplier_name)}</span>
                                <span>📦 Stock: <i class="status-dot dot-${stockClass}"></i><strong class="stock-text-${stockClass}">${stock}</strong></span>
                            </div>
                        </div>

                        <div class="card-actions">
                            ${p.is_archived ? `
                                <form method="post" style="width:100%;">
                                    <input type="hidden" name="restore_id" value="${p.product_id}">
                                    <button type="submit" name="restore_product" class="btn btn-brand" style="width:100%;">♻️ Restore</button>
                                </form>
                            ` : `
                                <a href="edit_product.php?id=${p.product_id}" class="btn btn-warn">✏️ Edit</a>
                                <form method="post" style="display:inline; flex:1;">
                                    <input type="hidden" name="archive_id" value="${p.product_id}">
                                    <button type="submit" name="archive_product" class="btn btn-danger" style="width:100%;">📦 Archive</button>
                                </form>
                            `}
                        </div>
                    </div>`;
                });
            } else {
                html = `
                <div style="grid-column: 1 / -1; text-align: center; padding: 50px; background: var(--card); border-radius: var(--radius); border: 1px solid var(--glass-border);">
                    <div style="font-size: 40px; margin-bottom: 20px;">🕵️‍♂️</div>
                    <h3>No items match your search</h3>
                </div>`;
            }

            catalogSearchResults.innerHTML = html;
            catalogSearchResults.style.display = 'grid';
            productContainer.style.display = 'none';
        });
}

let timeout = null;
catalogSearchInput.addEventListener('input', () => {
    clearTimeout(timeout);
    timeout = setTimeout(performSearch, 500);
});
</script>

<?php
include __DIR__ . "/../../includes/footer.php";
?>