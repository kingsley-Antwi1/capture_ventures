<?php
include __DIR__ . "/../core/db_connect.php";

header("Content-Type: application/json");
session_start();
if(!isset($_SESSION['username'])){
    header("Location: index.php?error=Please login first");
    exit();
}

// Read JSON data
$data = json_decode(file_get_contents("php://input"), true);

if(!$data || !isset($data['items']) || count($data['items']) === 0){
    echo json_encode(["status"=>"error","message"=>"Cart is empty"]);
    exit;
}

// Seller
$seller = isset($data['seller']) ? $data['seller'] : "Unknown Seller";

// Customer
$customer = isset($data['customer']) ? $data['customer'] : "Walk-in Customer";

$conn->begin_transaction();

try{

    // 1️⃣ Insert into sales table (NOW includes customer_name)
    $stmt = $conn->prepare("INSERT INTO sales (sale_date, seller, customer_name) VALUES (NOW(), ?, ?)");
    $stmt->bind_param("ss", $seller, $customer);
    $stmt->execute();

    $sale_id = $conn->insert_id;

    // 2️⃣ Insert sale items
    $stmt = $conn->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, price, total) VALUES (?, ?, ?, ?, ?)");

    foreach($data['items'] as $item){

        $product_id = $item['id'];
        $quantity   = (int)$item['qty'];   // from JS cart
        $price      = (float)$item['price'];
        $total      = (float)$item['total'];

        // 2️⃣.1️⃣ Fetch current stock and name before reduction
        $stock_stmt = $conn->prepare("SELECT product_name, product_stock FROM product WHERE product_id = ?");
        $stock_stmt->bind_param("i", $product_id);
        $stock_stmt->execute();
        $stock_stmt->bind_result($p_name, $p_stock);
        $found_product = $stock_stmt->fetch();
        $stock_stmt->close();

        if (!$found_product) {
            throw new Exception("Product ID $product_id not found in inventory.");
        }

        $old_stock = (int)$p_stock;
        $product_name = $p_name ?? "Product ID: $product_id";

        // 🟢 VALIDATION: Ensure enough stock exists
        if ($quantity > $old_stock) {
            throw new Exception("Insufficient stock for $product_name. (Requested: $quantity, Available: $old_stock)");
        }

        $new_stock = $old_stock - $quantity;

        // 2️⃣.2️⃣ Record sale item
        $stmt->bind_param("iiidd", $sale_id, $product_id, $quantity, $price, $total);
        $stmt->execute();

        // 3️⃣ Reduce product stock
        $update = $conn->prepare("UPDATE product SET product_stock = ? WHERE product_id = ?");
        $update->bind_param("ii", $new_stock, $product_id);
        $update->execute();

        // 4️⃣ Record in stock_entry (as a reduction)
        $history_stmt = $conn->prepare("
            INSERT INTO stock_entry 
            (product_id, old_stock, quantity_added, new_stock, total_amount, notes, date_added)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");
        $neg_quantity = (int)(-$quantity);
        $note = "Sale (Receipt ID: $sale_id)";
        // Types: i (product_id), i (old_stock), i (quantity_added), i (new_stock), d (total_amount), s (notes)
        $history_stmt->bind_param("iiiids", $product_id, $old_stock, $neg_quantity, $new_stock, $total, $note);
        $history_stmt->execute();
        $history_stmt->close();
    }

    // LOG SALE ACTIVITY
    date_default_timezone_set('Africa/Accra');
    $log_user = $_SESSION['username'];
    $log_role = $_SESSION['role'] ?? 'staff';
    $log_action = "Sale";
    
    // Collect product names for the log
    $item_details = [];
    foreach($data['items'] as $it) {
        // Fetch name for ID
        $name_res = mysqli_query($conn, "SELECT product_name FROM product WHERE product_id = " . (int)$it['id']);
        $name_row = mysqli_fetch_assoc($name_res);
        $p_name = $name_row['product_name'] ?? "Unknown Product";
        $item_details[] = $p_name . " (x" . $it['qty'] . ")";
    }
    
    $items_list = implode(", ", $item_details);
    $final_total = 0;
    foreach($data['items'] as $it) { $final_total += $it['total']; }
    
    $log_desc = "Completed Sale #$sale_id. Items: $items_list. Total: " . number_format($final_total, 2) . " GHS";
    $log_time = date('Y-m-d H:i:s');
    $log_stmt = $conn->prepare("INSERT INTO activity_log (username, role, action, description, timestamp) VALUES (?, ?, ?, ?, ?)");
    $log_stmt->bind_param("sssss", $log_user, $log_role, $log_action, $log_desc, $log_time);
    $log_stmt->execute();
    $log_stmt->close();

    $conn->commit();

    echo json_encode([
        "status"=>"success",
        "sale_id"=>$sale_id
    ]);

}catch(Exception $e){

    $conn->rollback();

    echo json_encode([
        "status"=>"error",
        "message"=>$e->getMessage()
    ]);
}
?>