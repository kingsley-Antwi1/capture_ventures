<?php
session_start();
include __DIR__ . "/../core/db_connect.php";

if(!isset($_SESSION['username'])){
    header('Content-Type: application/json');
    echo json_encode([]);
    exit();
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$limit  = isset($_GET['limit']) ? $_GET['limit'] : 5;
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$status = isset($_GET['status']) ? $_GET['status'] : '';

$where = "WHERE 1=1";

if($status === 'archived'){
    $where .= " AND s.is_deleted=1";
} else {
    $where .= " AND s.is_deleted=0";
    if($status === 'active'){
        $where .= " AND EXISTS (SELECT 1 FROM product p WHERE p.supplier_id=s.supplier_id AND p.is_deleted=0)";
    } elseif($status === 'inactive'){
        $where .= " AND NOT EXISTS (SELECT 1 FROM product p WHERE p.supplier_id=s.supplier_id AND p.is_deleted=0)";
    }
}

if($search !== '') {
    $where .= " AND (s.supplier_name LIKE '%$search%' OR s.supplier_contact LIKE '%$search%' OR s.supplier_id LIKE '%$search%')";
}

// Total records for pagination
$count_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM supplier s $where");
$count_r = mysqli_fetch_assoc($count_q);
$total_records = (int)$count_r['total'];
$total_pages = ($limit == 'All') ? 1 : ceil($total_records / (int)$limit);

if($page > $total_pages && $total_pages > 0) $page = $total_pages;
$offset = ($page - 1) * ($limit == 'All' ? 0 : (int)$limit);
$limit_sql = ($limit == 'All') ? "" : "LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

// Main Query using bind_result for compatibility
$sql = "SELECT s.supplier_id, s.supplier_name, s.supplier_contact, s.is_deleted,
          (SELECT COUNT(*) FROM product p WHERE p.supplier_id=s.supplier_id AND p.is_deleted=0) as used_count
        FROM supplier s $where 
        ORDER BY s.supplier_id DESC $limit_sql";

$stmt = $conn->prepare($sql);
$stmt->execute();
$stmt->bind_result($id, $name, $contact, $deleted, $used_count);

$suppliers = [];
while($stmt->fetch()){
    $suppliers[] = [
        'supplier_id' => $id,
        'supplier_name' => $name,
        'supplier_contact' => $contact,
        'is_deleted' => $deleted,
        'used_count' => $used_count
    ];
}
$stmt->close();

header('Content-Type: application/json');
echo json_encode([
    'suppliers' => $suppliers,
    'total_records' => $total_records,
    'total_pages' => $total_pages,
    'current_page' => $page
]);
