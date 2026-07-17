<?php
$file = 'c:/xampp/htdocs/nyame_tumiso/v2/includes/header.php';
$content = file_get_contents($file);

// 1. Update includes
$content = str_replace(
    'require_once "auth_check.php";',
    'require_once __DIR__ . "/../core/db_connect.php";' . PHP_EOL . 'require_once __DIR__ . "/../core/auth_check.php";',
    $content
);

// 2. Update Sidebar Links
$links = [
    'dashboard.php' => '<?= BASE_URL ?>dashboard.php',
    'products.php' => '<?= BASE_URL ?>modules/Inventory_Hub/products.php',
    'stock.php' => '<?= BASE_URL ?>modules/Inventory_Hub/stock.php',
    'suppliers.php' => '<?= BASE_URL ?>modules/Inventory_Hub/suppliers.php',
    'sales.php' => '<?= BASE_URL ?>modules/Sales_Hub/sales.php',
    'sales_history.php' => '<?= BASE_URL ?>modules/Sales_Hub/sales_history.php',
    'report.php' => '<?= BASE_URL ?>modules/Reports_Hub/report.php',
    'report_filter.php' => '<?= BASE_URL ?>modules/Reports_Hub/report_filter.php',
    'report_history.php' => '<?= BASE_URL ?>modules/Reports_Hub/report_history.php',
    'account.php' => '<?= BASE_URL ?>modules/Control_Panel/account.php',
    'manage_users.php' => '<?= BASE_URL ?>modules/Control_Panel/manage_users.php',
    'logout.php' => '<?= BASE_URL ?>modules/Control_Panel/logout.php'
];

foreach ($links as $old => $new) {
    $content = str_replace('href="' . $old . '"', 'href="' . $new . '"', $content);
    $content = str_replace('action="' . $old . '"', 'action="' . $new . '"', $content);
}

// 3. Update Images
$content = str_replace('src="logo.png"', 'src="<?= BASE_URL ?>assets/img/logo.png"', $content);
$content = str_replace('src="img.png"', 'src="<?= BASE_URL ?>assets/img/img.png"', $content);

file_put_contents($file, $content);
echo "Header updated successfully!";
?>
