<?php
include __DIR__ . "/../../includes/header.php";

if(isset($_POST['save'])){

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];
$price = $_POST['price'];

$total = $quantity * $price;

$date = date("Y-m-d");

mysqli_query($conn,"INSERT INTO sales(product_id,quantity,price,total,sales_date)
VALUES('$product_id','$quantity','$price','$total','$date')");

header("Location:sales.php");

}
?>

<h2>🛒 Make Sale</h2>

<form method="POST">

<label>Product ID</label>
<input type="number" name="product_id" required>

<label>Quantity</label>
<input type="number" name="quantity" required>

<label>Price</label>
<input type="number" step="0.01" name="price" required>

<button class="btn btn-brand" name="save">Save Sale</button>

</form>

<?php
include __DIR__ . "/../../includes/footer.php";
?>