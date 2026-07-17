<?php
$_SERVER['REMOTE_ADDR'] = '127.0.0.1';
$_SERVER['HTTP_HOST'] = 'localhost';
$_GET['term'] = 'Cement';
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "--- STARTING SEARCH TEST ---\n";
include 'search_product.php';
echo "\n--- ENDING SEARCH TEST ---\n";
?>
