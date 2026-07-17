<?php
require_once __DIR__ . "/../../core/auth_check.php";
$success_message = $_SESSION['success_message'] ?? '';
unset($_SESSION['success_message']);

// Only admin can access
if($_SESSION['role'] != 'admin'){
    // Output JS for SweetAlert and redirect
    echo '<!DOCTYPE html>
    <html>
    <head>
      <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
      <script>
        Swal.fire({
            icon: "error",
            title: "Access Denied",
            text: "You are not allowed to access this page!",
            confirmButtonText: "OK"
        }).then(() => {
            window.location.href = "dashboard.php";
        });
      </script>
    </body>
    </html>';
    exit();
}

// ✅ If admin, rest of page loads normally




/* ===============================
   SETTINGS
=================================*/
$allowed_limits = [5,10,25,50,'All'];
$limit = isset($_GET['limit']) && in_array($_GET['limit'],$allowed_limits) ? $_GET['limit'] : 5;

$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if($page<1) $page=1;
$offset = ($page-1)*($limit=='All'?0:$limit);

/* ===============================
   SORTING
=================================*/
$allowed_sort = ['supplier_id','supplier_name','supplier_contact'];
$sort = isset($_GET['sort']) && in_array($_GET['sort'],$allowed_sort) ? $_GET['sort'] : 'supplier_id';
$order = (isset($_GET['order']) && $_GET['order']=='asc') ? 'asc' : 'desc';
$next_order = ($order=='asc') ? 'desc' : 'asc';

/* ===============================
   SEARCH & FILTER
=================================*/
$where = "WHERE 1=1";
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn,$_GET['search']) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

if($status_filter === 'archived'){
    $where .= " AND s.is_deleted=1";
} else {
    $where .= " AND s.is_deleted=0";
    if($status_filter === 'active'){
        $where .= " AND EXISTS (SELECT 1 FROM product p WHERE p.supplier_id=s.supplier_id AND p.is_deleted=0)";
    } elseif($status_filter === 'inactive'){
        $where .= " AND NOT EXISTS (SELECT 1 FROM product p WHERE p.supplier_id=s.supplier_id AND p.is_deleted=0)";
    }
}

if($search !== '') {
    $where .= " AND (s.supplier_name LIKE '%$search%' OR s.supplier_contact LIKE '%$search%' OR s.supplier_id LIKE '%$search%')";
}

/* ===============================
   ARCHIVE/RESTORE LOGIC
=================================*/
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['supplier_ids'])){
    $ids = $_POST['supplier_ids'];
    $bulk_action = isset($_POST['bulk_action']) ? $_POST['bulk_action'] : 'archive';
    
    if(!empty($ids)){
        $ids_list = implode(',', array_map('intval', $ids));
        if ($bulk_action == 'restore') {
            mysqli_query($conn, "UPDATE supplier SET is_deleted=0 WHERE supplier_id IN ($ids_list)");
            $action = "Bulk Restore Supplier";
            $desc = "Admin {$_SESSION['username']} performed bulk restore on " . count($ids) . " supplier(s) (IDs: $ids_list)";
        } else {
            mysqli_query($conn, "UPDATE supplier SET is_deleted=1 WHERE supplier_id IN ($ids_list)");
            $action = "Bulk Archive Supplier";
            $desc = "Admin {$_SESSION['username']} performed bulk archive on " . count($ids) . " supplier(s) (IDs: $ids_list)";
        }
        
        date_default_timezone_set('Africa/Accra');
        $admin = $_SESSION['username'];
        $log_time = date('Y-m-d H:i:s');
        
        $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, 'admin', ?, ?, ?)");
        $log_stmt->bind_param("ssss", $admin, $action, $desc, $log_time);
        $log_stmt->execute();
        $log_stmt->close();
        
        $_SESSION['success_message'] = count($ids) . " supplier(s) updated successfully!";
    }
    
    header("Location: suppliers.php");
    exit();
}

if(isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])){
    $del_id = (int)$_GET['delete_id'];
    mysqli_query($conn,"UPDATE supplier SET is_deleted=1 WHERE supplier_id=$del_id");

    date_default_timezone_set('Africa/Accra');
    $admin = $_SESSION['username'];
    $log_time = date('Y-m-d H:i:s');
    $log_desc = "Admin $admin archived supplier ID: $del_id";
    
    $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, 'admin', 'Archive Supplier', ?, ?)");
    $log_stmt->bind_param("sss", $admin, $log_desc, $log_time);
    $log_stmt->execute();
    $log_stmt->close();

    $_SESSION['success_message'] = "Supplier ID $del_id archived successfully!";
    header("Location: suppliers.php");
    exit();
}

if(isset($_GET['restore_id']) && is_numeric($_GET['restore_id'])){
    $res_id = (int)$_GET['restore_id'];
    mysqli_query($conn,"UPDATE supplier SET is_deleted=0 WHERE supplier_id=$res_id");

    // LOG SINGLE RESTORE
    date_default_timezone_set('Africa/Accra');
    $admin = $_SESSION['username'];
    $log_time = date('Y-m-d H:i:s');
    $log_desc = "Admin $admin restored supplier ID: $res_id";
    
    $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, 'admin', 'Restore Supplier', ?, ?)");
    $log_stmt->bind_param("sss", $admin, $log_desc, $log_time);
    $log_stmt->execute();
    $log_stmt->close();

    $_SESSION['success_message'] = "Supplier ID $res_id restored successfully!";
    header("Location: suppliers.php");
    exit();
}

/* ===============================
   TOTAL RECORDS & FETCH DATA
=================================*/
$count_q = mysqli_query($conn,"SELECT COUNT(*) as total FROM supplier s $where");
$count_r = mysqli_fetch_assoc($count_q);
$total_records = $count_r['total'];
$total_pages = ($limit=='All') ? 1 : ceil($total_records/$limit);
if($page>$total_pages && $total_pages>0){ $page=$total_pages; $offset=($page-1)*$limit; }

$limit_sql = ($limit=='All') ? "" : "LIMIT $limit OFFSET $offset";
$data_q = mysqli_query($conn,"SELECT s.*,
   (SELECT COUNT(*) FROM product p WHERE p.supplier_id=s.supplier_id AND p.is_deleted=0) as used_count
   FROM supplier s $where ORDER BY $sort $order $limit_sql");

?>
<?php include __DIR__ . "/../../includes/header.php"; ?>


<style>
/* Modernized Suppliers Styles */
.suppliers-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.controls-card {
    background: var(--card);
    padding: 20px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    flex-wrap: wrap;
}

.search-wrap {
    flex: 1;
    position: relative;
    min-width: 250px;
}

.search-wrap span {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
}

.search-wrap .input { padding-left: 40px; }

.table-panel {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
}

.premium-table {
    width: 100%;
    border-collapse: collapse;
}

.premium-table thead {
    background: var(--nav);
    color: white;
}

.premium-table th {
    padding: 15px 20px;
    text-align: left;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.premium-table td {
    padding: 15px 20px;
    border-bottom: 1px solid var(--glass-border);
    font-size: 14px;
}

.premium-table tr:hover { background: rgba(255, 255, 255, 0.05); }

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.status-badge.active { background: rgba(16, 185, 129, 0.1); color: #10b981; }
.status-badge.inactive { background: rgba(100, 116, 139, 0.1); color: var(--muted); }

.bulk-actions {
    background: rgba(255, 255, 255, 0.02);
    padding: 15px 20px;
    border-top: 1px solid var(--glass-border);
    display: flex;
    gap: 15px;
    align-items: center;
}

@media (max-width: 768px) {
    .controls-card { flex-direction: column; align-items: stretch; }
}
/* Pagination Black Theme handled in header.php */
</style>

<div class="suppliers-header">
    <div>
        <h2 style="margin:0;">🚚 Supplier Directory</h2>
        <p class="muted">Manage your business partnerships and delivery contacts.</p>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-dark">⬅ Dashboard</a>
        <a href="add_supplier.php" class="btn btn-brand">➕ Add Supplier</a>
    </div>
</div>

<?php if($success_message): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= htmlspecialchars($success_message) ?>',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    </script>
<?php endif; ?>

<div class="controls-card">
    <div class="search-wrap">
        <span>🔍</span>
        <input type="text" id="searchInput" class="input" placeholder="Search suppliers by name or contact..." value="<?= htmlspecialchars($search) ?>">
    </div>

    <div style="display:flex; gap:10px;">
        <select id="limitSelect" class="input" style="width: auto;">
            <?php foreach($allowed_limits as $l): ?>
                <option value="<?= $l ?>" <?= $limit == $l ? 'selected' : '' ?>>Show <?= $l ?></option>
            <?php endforeach; ?>
        </select>

        <select id="statusSelect" class="input" style="width: auto;">
            <option value="">All Status</option>
            <option value="active" <?= $status_filter === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= $status_filter === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            <option value="archived" <?= $status_filter === 'archived' ? 'selected' : '' ?>>Archived</option>
        </select>
    </div>
</div>

<form method="post" id="bulkDeleteForm">
    <div class="table-panel">
        <div style="overflow-x:auto;">
            <table class="premium-table" id="supplierTable">
                <thead>
                    <tr>
                        <th style="width: 40px;"><input type="checkbox" id="selectAll"></th>
                        <th>#</th>
                        <th>🆔 ID</th>
                        <th>🏷 Supplier Name</th>
                        <th>📧 Contact Info</th>
                        <th>System Status</th>
                        <th>⚙ Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php if($data_q && mysqli_num_rows($data_q)>0): ?>
                        <?php $row_number=$offset+1; ?>
                        <?php while($row=mysqli_fetch_assoc($data_q)): ?>
                            <tr <?= $row['is_deleted'] == 1 ? 'style="opacity:0.5; background:rgba(0,0,0,0.2);"' : '' ?>>
                                <td><input type="checkbox" name="supplier_ids[]" value="<?= $row['supplier_id'] ?>"></td>
                                <td><?= $row_number++ ?></td>
                                <td><code style="background:rgba(255,255,255,0.05); color:var(--brand-light); padding:2px 6px; border-radius:4px;"><?= $row['supplier_id'] ?></code></td>
                                <td style="font-weight:700; color:var(--text);"><?= htmlspecialchars($row['supplier_name']) ?></td>
                                <td><?= htmlspecialchars($row['supplier_contact']) ?></td>
                                <td>
                                    <?php if($row['is_deleted'] == 1): ?>
                                        <span class="status-badge inactive">Archived</span>
                                    <?php else: ?>
                                        <?= ($row['used_count']>0) ? '<span class="status-badge active">Active</span>' : '<span class="status-badge inactive">Inactive</span>' ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($row['is_deleted'] == 1): ?>
                                        <button type="button" class="btn btn-brand" onclick="openSupplierModal('restore', <?= $row['supplier_id'] ?>)">♻ Restore</button>
                                    <?php else: ?>
                                        <a href="edit_supplier.php?id=<?= $row['supplier_id'] ?>" class="btn btn-warn">✏ Edit</a>
                                        <button type="button" class="btn btn-danger" onclick="openSupplierModal('archive', <?= $row['supplier_id'] ?>)">📦 Archive</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align:center; padding:40px; color:var(--muted);">No suppliers found matching your criteria.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div id="ajaxResults" style="display:none;"></div>
        <div id="paginationContainer" style="margin-top: 25px; display: flex; justify-content: center; gap: 8px;"></div>
    </div>
</form>



<script>
function openSupplierModal(action, id){
    let title = "";
    let text = "";
    let btnText = "";
    let btnColor = "";
    
    if(action === 'bulk_archive') {
        title = "Bulk Archive?";
        text = "Are you sure you want to archive all selected suppliers?";
        btnText = "Yes, Archive";
        btnColor = "#ef4444";
    } else if(action === 'bulk_restore') {
        title = "Bulk Restore?";
        text = "Restore all selected suppliers to the active list?";
        btnText = "Yes, Restore";
        btnColor = "#6366f1";
    } else if(action === 'archive') {
        title = "Archive Supplier?";
        text = "This supplier will be archived. Their products will remain safe.";
        btnText = "Yes, Archive";
        btnColor = "#ef4444";
    } else if(action === 'restore') {
        title = "Restore Supplier?";
        text = "This supplier will reappear in your active lists.";
        btnText = "Yes, Restore";
        btnColor = "#6366f1";
    }

    Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: btnColor,
        cancelButtonColor: '#94a3b8',
        confirmButtonText: btnText
    }).then((result) => {
        if (result.isConfirmed) {
            if(action === 'bulk_archive') {
                document.getElementById('bulkActionInput').value = 'archive';
                document.getElementById('bulkDeleteForm').submit();
            } else if (action === 'bulk_restore') {
                document.getElementById('bulkActionInput').value = 'restore';
                document.getElementById('bulkDeleteForm').submit();
            } else if (action === 'archive') {
                window.location.href = `suppliers.php?delete_id=${id}&page=<?= $page ?>&limit=<?= $limit ?>&search=<?= urlencode($search) ?>&status=<?= $status_filter ?>`;
            } else if (action === 'restore') {
                window.location.href = `suppliers.php?restore_id=${id}&page=<?= $page ?>&limit=<?= $limit ?>&search=<?= urlencode($search) ?>&status=<?= $status_filter ?>`;
            }
        }
    });
}

// Select All Logic
document.getElementById('selectAll').addEventListener('change', function(){
    document.querySelectorAll('input[name="supplier_ids[]"]').forEach(cb => cb.checked = this.checked);
});

// --- AJAX Performance Logic ---
let currentPage = 1;

function performSearch(page = 1) {
    currentPage = page;
    const search = encodeURIComponent(document.getElementById('searchInput').value);
    const limit = document.getElementById('limitSelect').value;
    const status = document.getElementById('statusSelect').value;

    fetch(`search_suppliers.php?search=${search}&limit=${limit}&status=${status}&page=${page}`)
        .then(res => res.json())
        .then(data => {
            renderSuppliers(data);
        });
}

function renderSuppliers(data) {
    const tableBody = document.getElementById('tableBody');
    const paginationContainer = document.getElementById('paginationContainer');
    
    // 1. Render Table Rows
    if (data.suppliers.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:40px; color:var(--muted);">No suppliers found matching your criteria.</td></tr>';
    } else {
        let rowNum = (data.current_page - 1) * (document.getElementById('limitSelect').value === 'All' ? 0 : document.getElementById('limitSelect').value) + 1;
        tableBody.innerHTML = data.suppliers.map(s => `
            <tr ${s.is_deleted == 1 ? 'style="opacity:0.5; background:rgba(0,0,0,0.2);"' : ''}>
                <td><input type="checkbox" name="supplier_ids[]" value="${s.supplier_id}"></td>
                <td>${rowNum++}</td>
                <td><code style="background:rgba(255,255,255,0.05); color:var(--brand-light); padding:2px 6px; border-radius:4px;">${s.supplier_id}</code></td>
                <td style="font-weight:700; color:var(--text);">${s.supplier_name}</td>
                <td>${s.supplier_contact}</td>
                <td>
                    ${s.is_deleted == 1 ? '<span class="status-badge inactive">Archived</span>' : 
                      (s.used_count > 0 ? '<span class="status-badge active">Active</span>' : '<span class="status-badge inactive">Inactive</span>')}
                </td>
                <td>
                    ${s.is_deleted == 1 ? 
                      `<button type="button" class="btn btn-brand" onclick="openSupplierModal('restore', ${s.supplier_id})">♻ Restore</button>` : 
                      `<a href="edit_supplier.php?id=${s.supplier_id}" class="btn btn-warn">✏ Edit</a>
                       <button type="button" class="btn btn-danger" onclick="openSupplierModal('archive', ${s.supplier_id})">📦 Archive</button>`
                    }
                </td>
            </tr>
        `).join('');
    }

    // 2. Render Bulk Actions & Footer
    const bulkHtml = `
        <div class="bulk-actions">
            <span style="font-size:13px; color:var(--muted); margin-right:auto;">Total Suppliers: <strong>${data.total_records}</strong></span>
            <input type="hidden" name="bulk_action" id="bulkActionInput" value="archive">
            <button type="button" class="btn btn-danger" style="opacity:0.8;" onclick="openSupplierModal('bulk_archive', null)">📦 Archive Selected</button>
            <button type="button" class="btn btn-brand" style="opacity:0.8;" onclick="openSupplierModal('bulk_restore', null)">♻ Restore Selected</button>
        </div>
    `;
    
    // Replace old bulk-actions if it exists, or append
    let existingBulk = document.querySelector('.bulk-actions');
    if(existingBulk) existingBulk.remove();
    document.querySelector('.table-panel').insertAdjacentHTML('beforeend', bulkHtml);

    // 3. Render Pagination
    if (data.total_pages > 1) {
        let pagHtml = '';
        for (let i = 1; i <= data.total_pages; i++) {
            pagHtml += `<button type="button" onclick="performSearch(${i})" 
                        class="btn pagination-btn ${data.current_page == i ? 'active' : ''}" 
                        style="width: 40px; height: 40px; justify-content: center; padding:0;">${i}</button>`;
        }
        paginationContainer.innerHTML = pagHtml;
    } else {
        paginationContainer.innerHTML = '';
    }
}

let searchTimeout = null;
document.getElementById('searchInput').addEventListener('input', () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => performSearch(1), 500);
});
document.getElementById('limitSelect').addEventListener('change', () => performSearch(1));
document.getElementById('statusSelect').addEventListener('change', () => performSearch(1));

// Initial load to set the bulk-actions Correctly
window.addEventListener('load', () => performSearch(1));
</script>

<?php
include __DIR__ . "/../../includes/footer.php";
ob_end_flush();
?>