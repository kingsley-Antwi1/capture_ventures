<?php 
include __DIR__ . "/../core/db_connect.php"; 

if (isset($_GET['term'])) {
    $term = trim($_GET['term']);
    file_put_contents("search_log.txt", date("[Y-m-d H:i:s] ") . "Search term: " . $term . "\n", FILE_APPEND);
    $searchTerm = "%" . $term . "%";

    // Search by Name, ID, or Supplier Name
    $stmt = mysqli_prepare($conn, "
        SELECT p.product_id, p.product_name, p.product_price, p.product_stock, p.is_active, s.supplier_name
        FROM product p
        LEFT JOIN supplier s ON p.supplier_id = s.supplier_id
        WHERE (p.product_name LIKE ? OR p.product_id LIKE ? OR s.supplier_name LIKE ?) 
          AND (p.is_deleted = 0 OR p.is_deleted IS NULL)
        ORDER BY p.product_name ASC
        LIMIT 15
    ");

    mysqli_stmt_bind_param($stmt, "sss", $searchTerm, $searchTerm, $searchTerm);
    mysqli_stmt_execute($stmt);
    
    mysqli_stmt_bind_result($stmt, $p_id, $p_name, $p_price, $p_stock, $p_active, $s_name);
    
    $found = false;
    while (mysqli_stmt_fetch($stmt)) {
        $found = true;
        $name = htmlspecialchars($p_name, ENT_QUOTES);
        $supplier = htmlspecialchars($s_name ?? 'N/A', ENT_QUOTES);
        $archived_class = ($p_active == 0) ? 'archived' : '';
        $archived_text = ($p_active == 0) ? ' (Archived)' : '';
        $archived_style = ($p_active == 0) ? 'cursor:not-allowed; color:#94a3b8; font-style:italic;' : '';

        echo '<div class="stock-search-item '.$archived_class.'" 
                   data-id="'.$p_id.'" 
                   data-price="'.$p_price.'" 
                   data-stock="'.$p_stock.'"
                   style="'.$archived_style.'">
                <div class="details-part">
                    <span class="name-part" style="font-weight:700;">'.$name.$archived_text.'</span>
                    <span style="font-size:11px; opacity:0.7; margin-left:8px;">ID: #'.$p_id.' | '.$supplier.'</span>
                </div>
                <div class="stock-part" style="font-weight:800; color:var(--brand);">'.$p_stock.' units</div>
              </div>';
    }

    if(!$found && $term != "") {
        echo '<div style="padding:15px; text-align:center; color:#94a3b8; font-size:13px;">No matching products found for "'.htmlspecialchars($term).'".</div>';
    }

    mysqli_stmt_close($stmt);
}
?>