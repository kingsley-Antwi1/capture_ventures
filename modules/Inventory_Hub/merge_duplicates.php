<?php
// merge_duplicates.php - One-time utility to consolidate duplicate products
include __DIR__ . "/../../core/db_connect.php";

echo "<h2>Starting Product Consolidation...</h2>";

// 1. Find all product names that have more than 1 active entry
$dupes_sql = "
    SELECT product_name, COUNT(*) as c 
    FROM product 
    WHERE is_deleted = 0 
    GROUP BY product_name 
    HAVING c > 1
";
$dupes_res = mysqli_query($conn, $dupes_sql);

while ($row = mysqli_fetch_assoc($dupes_res)) {
    $name = $row['product_name'];
    echo "<h3>Consolidating: " . htmlspecialchars($name) . "</h3>";
    
    // 2. Get all IDs for this product name, ordered by ID ascending (oldest is Master)
    $stmt = $conn->prepare("SELECT product_id, product_stock FROM product WHERE product_name = ? AND is_deleted = 0 ORDER BY product_id ASC");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $ids_res = $stmt->get_result();
    
    $master_id = 0;
    $total_stock = 0;
    $duplicate_ids = [];
    
    $first = true;
    while ($p = $ids_res->fetch_assoc()) {
        $total_stock += $p['product_stock']; // Add up all stock
        
        if ($first) {
            $master_id = $p['product_id'];
            $first = false;
        } else {
            $duplicate_ids[] = $p['product_id'];
        }
    }
    $stmt->close();
    
    echo "<p>Master ID: <b>$master_id</b></p>";
    echo "<p>Duplicates to merge: " . implode(', ', $duplicate_ids) . "</p>";
    echo "<p>Total Combined Stock: $total_stock</p>";
    
    // 3. Move all relationships to Master ID before deleting duplicates
    $stmt_sale_items = $conn->prepare("UPDATE sale_items SET product_id = ? WHERE product_id = ?");
    $stmt_stock = $conn->prepare("UPDATE stock_entry SET product_id = ? WHERE product_id = ?");
    $stmt_delete = $conn->prepare("UPDATE product SET is_deleted = 1, is_active = 0 WHERE product_id = ?");

    foreach ($duplicate_ids as $dup_id) {
        // A. Move Sale Items
        $stmt_sale_items->bind_param("ii", $master_id, $dup_id);
        $stmt_sale_items->execute();
        
        // B. Move Stock Entry History
        $stmt_stock->bind_param("ii", $master_id, $dup_id);
        $stmt_stock->execute();
        
        // C. Mark duplicate as deleted so it no longer shows up
        $stmt_delete->bind_param("i", $dup_id);
        $stmt_delete->execute();
    }
    
    // 4. Update the Master Product with the combined stock amount
    $stmt_master_update = $conn->prepare("UPDATE product SET product_stock = ? WHERE product_id = ?");
    $stmt_master_update->bind_param("ii", $total_stock, $master_id);
    $stmt_master_update->execute();
    
    echo "<p>✅ Successfully merged <b>$name</b> into ID $master_id with a total stock of $total_stock.</p><hr>";
}

echo "<h2>Consolidation Complete!</h2>";
?>
