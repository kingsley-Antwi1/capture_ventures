<?php
include __DIR__ . "/../core/db_connect.php";

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn,$_GET['search']) : '';
$limit = isset($_GET['limit']) ? mysqli_real_escape_string($conn, $_GET['limit']) : 5;
$status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : '';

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
    // Sanitize search input for LIKE clause
    $search_sanitized = mysqli_real_escape_string($conn, $search);
    $where .= " AND (s.supplier_name LIKE '%$search_sanitized%' OR s.supplier_contact LIKE '%$search_sanitized%' OR s.supplier_id LIKE '%$search_sanitized%')";
}

// Sanitize limit input
$limit_sql = '';
if ($limit === 'All') {
    $limit_sql = '';
} else {
    $limit_int = (int)$limit; // Cast to integer for safety
    if ($limit_int > 0) {
        $limit_sql = "LIMIT $limit_int";
    }
}


$q = mysqli_query($conn,"SELECT s.*, (SELECT COUNT(*) FROM product p WHERE p.supplier_id=s.supplier_id AND p.is_deleted=0) as used_count FROM supplier s $where ORDER BY supplier_id DESC $limit_sql");

$html = '';
$row_number = 1;
if(mysqli_num_rows($q)>0){
    while($row=mysqli_fetch_assoc($q)){
        $statusBadge = $row['used_count']>0 ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-inactive">Inactive</span>';
        $html .= '<tr>
            <td><input type="checkbox" name="supplier_ids[]" value="'.$row['supplier_id'].'"></td>
            <td>'.$row_number++.'</td>
            <td><strong>#'.$row['supplier_id'].'</strong></td>
            <td><strong>'.htmlspecialchars($row['supplier_name']).'</strong></td>
            <td>'.htmlspecialchars($row['supplier_contact']).'</td>
            <td>'.$statusBadge.'</td>
            <td style="display:flex; gap:8px;">';
        if($row['is_deleted'] == 1) {
            $html .= '<button type="button" class="btn btn-success" onclick="openModal(\'restore\', '.$row['supplier_id'].')">♻ Restore</button>';
        } else {
            $html .= '<a href="edit_supplier.php?id='.$row['supplier_id'].'" class="btn btn-warning">✏ Edit</a>
                      <button type="button" class="btn btn-danger" onclick="openModal(\'archive\', '.$row['supplier_id'].')">📦 Archive</button>';
        }
        $html .= '</td>
        </tr>';
    }
}else{
    $html = '<tr><td colspan="7" class="text-center" style="padding:40px; color:var(--muted); font-weight:600;">No suppliers found in the directory.</td></tr>';
}

$total_q = mysqli_query($conn,"SELECT COUNT(*) as total FROM supplier s $where");
$total_r = mysqli_fetch_assoc($total_q);
$total = $total_r['total'];

echo json_encode(['html'=>$html,'total'=>$total]);