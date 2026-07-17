<?php
$baseDir = realpath('c:/xampp/htdocs/nyame_tumiso/v2/');
$baseDir = str_replace('\\', '/', $baseDir);
if (substr($baseDir, -1) !== '/') $baseDir .= '/';

function getRelativeDepth($path, $baseDir) {
    $path = str_replace('\\', '/', realpath($path));
    $relPath = str_ireplace($baseDir, '', $path);
    return substr_count($relPath, '/');
}

$directory = new RecursiveDirectoryIterator($baseDir);
$iterator = new RecursiveIteratorIterator($directory);

foreach ($iterator as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') {
        $filePath = str_replace('\\', '/', $file->getRealPath());
        if (strpos($filePath, 'scratch_') !== false || strpos($filePath, 'fpdf') !== false) continue;

        $content = file_get_contents($filePath);
        $depth = getRelativeDepth($filePath, $baseDir);
        $prefix = str_repeat('../', $depth);
        if ($depth == 0) $prefix = '';

        // 1. Update Includes
        $content = preg_replace('/(require_once|include)(_once)?\s+"auth_check\.php";/', '$1$2 __DIR__ . "/' . $prefix . 'core/auth_check.php";', $content);
        $content = preg_replace('/(require_once|include)(_once)?\s+"db_connect\.php";/', '$1$2 __DIR__ . "/' . $prefix . 'core/db_connect.php";', $content);
        $content = preg_replace('/(require_once|include)(_once)?\s+"header\.php";/', '$1$2 __DIR__ . "/' . $prefix . 'includes/header.php";', $content);
        $content = preg_replace('/(require_once|include)(_once)?\s+"footer\.php";/', '$1$2 __DIR__ . "/' . $prefix . 'includes/footer.php";', $content);

        // 2. Update API calls
        $api_files = ['fetch_', 'Save_sale', 'search_product', 'get_sales', 'suppliers_ajax'];
        foreach($api_files as $api) {
            $content = str_replace("fetch('$api", "fetch('<?= BASE_URL ?>api/$api", $content);
            $content = str_replace('fetch("' . $api, 'fetch("<?= BASE_URL ?>api/' . $api, $content);
        }
        
        // 3. Update common links
        if (strpos($content, 'BASE_URL') === false) {
             $content = str_replace('href="dashboard.php"', 'href="<?= BASE_URL ?>dashboard.php"', $content);
             $content = str_replace('href="products.php"', 'href="<?= BASE_URL ?>modules/Inventory_Hub/products.php"', $content);
        }

        file_put_contents($filePath, $content);
    }
}
echo "Batch refactor completed successfully!";
?>
