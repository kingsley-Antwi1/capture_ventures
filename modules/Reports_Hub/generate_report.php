<?php
ob_start(); // Buffer any accidental output (e.g. PHP notices) that would corrupt the PDF
require_once __DIR__ . "/../../core/auth_check.php";
require_once __DIR__ . "/../../core/db_connect.php";

// LOG REPORT GENERATION
$log_user = $_SESSION['username'] ?? 'unknown';
$log_table = $_GET['table'] ?? 'all';
$log_filters = json_encode($_GET);
$log_sql = "INSERT INTO system_report_logs (username, report_type, filters) VALUES ('$log_user', '$log_table', '$log_filters')";
mysqli_query($conn, $log_sql);

require(__DIR__ . '/../../includes/fpdf/fpdf.php');

class PDF extends FPDF {

    function Header() {
        $this->SetFont('Arial','B',16);
        $this->Cell(0,10,'Capture Venture - Full Report',0,1,'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-20); // slightly higher to be fully visible
        $this->SetFont('Arial','I',10);

        // Set timezone to Ghana
        date_default_timezone_set('Africa/Accra');

        // Exact day, date, and time
        $currentDateTime = date('l, d-m-Y H:i:s'); // e.g., Wednesday, 19-08-2025 15:32:45
        $this->Cell(0,5,'Report generated on: '.$currentDateTime,0,1,'C');

        // Page number
        $this->Cell(0,5,'Page '.$this->PageNo(),0,0,'C');
    }

    function NbLines($w, $txt) {
        $cw = &$this->CurrentFont['cw'];
        if($w == 0) $w = $this->w - $this->rMargin - $this->x;
        $wmax = ($w - 2*$this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r",'',$txt);
        $nb = strlen($s);
        if($nb > 0 and $s[$nb-1] == "\n") $nb--;
        $sep = -1;
        $i = $j = $l = 0;
        $nl = 1;
        while($i < $nb){
            $c = $s[$i];
            if($c == "\n"){ $i++; $sep = -1; $j = $i; $l = 0; $nl++; continue; }
            if($c == ' ') $sep = $i;
            $l += $cw[$c];
            if($l > $wmax){
                if($sep == -1){
                    if($i == $j) $i++;
                } else $i = $sep + 1;
                $sep = -1; $j = $i; $l = 0; $nl++;
            } else $i++;
        }
        return $nl;
    }

    function CheckPageBreak($h) {
        if($this->GetY() + $h > $this->PageBreakTrigger) {
            $this->AddPage($this->CurOrientation);
        }
    }

    function createSection($title, $columns, $data, $totalColIndex = -1, $categoryColIndex = -1) {
        $this->AddPage();

        $this->SetFont('Arial', 'B', 14);
        $this->SetFillColor(52, 152, 219);
        $this->SetTextColor(255, 255, 255);
        $this->Cell(0, 10, $title, 0, 1, 'L', true);
        $this->Ln(2);

        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(0, 0, 0);

        $pageWidth = $this->w - $this->lMargin - $this->rMargin;
        $colWidths = [];

        foreach ($columns as $i => $col) {
            $maxLen = strlen($col);
            foreach ($data as $row) {
                if (isset($row[$i])) {
                    $maxLen = max($maxLen, strlen($row[$i]));
                }
            }
            if ($maxLen <= 4) $colWidths[] = 20;
            elseif ($maxLen <= 8) $colWidths[] = 30;
            elseif ($maxLen <= 15) $colWidths[] = 45;
            else $colWidths[] = 60;
        }

        $totalWidth = array_sum($colWidths);
        if ($totalWidth > $pageWidth) {
            $scale = $pageWidth / $totalWidth;
            foreach ($colWidths as $i => $w) {
                $colWidths[$i] = $w * $scale;
            }
        } else {
            $extra = $pageWidth - $totalWidth;
            $colWidths[count($colWidths) - 1] += $extra;
        }

        $cellHeight = 8;
        $globalSum = 0;
        $categorySums = [];

        $xStart = $this->GetX();
        $yStart = $this->GetY();
        foreach ($columns as $i => $col) {
            $nb = $this->NbLines($colWidths[$i], $col);
            $h = $nb * $cellHeight;
            $this->Rect($xStart, $yStart, $colWidths[$i], $h);
            $this->MultiCell($colWidths[$i], $cellHeight, $col, 0, 'C');
            $xStart += $colWidths[$i];
            $this->SetXY($xStart, $yStart);
        }
        $this->Ln(max(array_map(fn($col, $i) => $this->NbLines($colWidths[$i], $col), $columns, array_keys($columns))) * $cellHeight);

        $this->SetFont('Arial', '', 10);
        foreach ($data as $row) {
            $maxHeight = $cellHeight;
            foreach ($row as $i => $cell) {
                $nb = $this->NbLines($colWidths[$i], (string)$cell);
                $maxHeight = max($maxHeight, $nb * $cellHeight);
                if ($i === $totalColIndex) {
                    $val = (float)$cell;
                    $globalSum += $val;
                    if ($categoryColIndex !== -1) {
                        $cat = isset($row[$categoryColIndex]) ? $row[$categoryColIndex] : 'Other';
                        // Simplify category (e.g. "Sale (Receipt ID: 45)" -> "Sale")
                        if (stripos($cat, 'Sale') !== false) $cat = 'Sales';
                        elseif (stripos($cat, 'Balanced') !== false || stripos($cat, 'Added') !== false) $cat = 'Additions';
                        else $cat = 'Other';

                        if (!isset($categorySums[$cat])) $categorySums[$cat] = 0;
                        $categorySums[$cat] += $val;
                    }
                }
            }

            $this->CheckPageBreak($maxHeight);

            foreach ($row as $i => $cell) {
                $x = $this->GetX();
                $y = $this->GetY();
                $this->Rect($x, $y, $colWidths[$i], $maxHeight);
                $this->MultiCell($colWidths[$i], $cellHeight, (string)$cell, 0, 'C');
                $this->SetXY($x + $colWidths[$i], $y);
            }
            $this->Ln($maxHeight);
        }

        // --- Add Footer Totals ---
        if ($totalColIndex !== -1) {
            $this->SetFont('Arial', 'B', 10);
            $this->SetFillColor(240, 240, 240);
            
            if (!empty($categorySums)) {
                foreach ($categorySums as $cat => $sum) {
                    $this->Cell(0, 8, "Sub-Total ($cat): GHS " . number_format($sum, 2), 1, 1, 'R', true);
                }
            }
            $this->SetFillColor(220, 220, 220);
            $this->Cell(0, 10, "GRAND TOTAL IN SECTION: GHS " . number_format($globalSum, 2), 1, 1, 'R', true);
        }
        $this->Ln(5);
    }
}

function fetchTableData($conn, $table) {
    $columns = [];
    $data = [];
    $res = mysqli_query($conn, "SHOW COLUMNS FROM $table");
    while($col = mysqli_fetch_assoc($res)){
        $columns[] = $col['Field'];
    }
    $result = mysqli_query($conn, "SELECT * FROM $table");
    while($row = mysqli_fetch_assoc($result)){
        $rowData = [];
        foreach($columns as $colName){
            $rowData[] = $row[$colName];
        }
        $data[] = $rowData;
    }
    return [$columns, $data];
}

$pdf = new PDF();
$pdf->SetFont('Arial','',12);

// Map of valid selection types
$valid_selections = ['supplier', 'product', 'sales', 'stock_entry', 'system_reports', 'sales_history'];

$selection = isset($_GET['table']) ? $_GET['table'] : 'all';
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';
$cashier_id = isset($_GET['cashier_id']) ? (int)$_GET['cashier_id'] : 0;
$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
$supplier_id = isset($_GET['supplier_id']) ? (int)$_GET['supplier_id'] : 0;

// --- Helper for Date Formatting ---
$filter_desc = "Period: " . ($start_date ?: "Begin") . " to " . ($end_date ?: "Today");

// --- Pre-fetch names for Summary and Filtering ---
$cashier_name = "";
if($cashier_id) {
    $c_res = mysqli_query($conn, "SELECT username FROM users WHERE id = $cashier_id");
    if ($row = mysqli_fetch_assoc($c_res)) {
        $cashier_name = $row['username'];
    }
}

// --- Generate Summary Page First ---
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Report Summary & Filters',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Ln(5);
$pdf->Cell(0,8,'Applied Filters:',0,1,'L');
$pdf->SetFont('Arial','I',11);
$pdf->Cell(0,7,'- Dates: ' . $filter_desc, 0, 1, 'L');
if($cashier_name) {
    $pdf->Cell(0,7,'- Cashier: ' . $cashier_name, 0, 1, 'L');
}
if($product_id) {
    $p_res = mysqli_query($conn, "SELECT product_name FROM product WHERE product_id = $product_id");
    $p_name = ($row = mysqli_fetch_assoc($p_res)) ? $row['product_name'] : "Unknown";
    $pdf->Cell(0,7,'- Product: ' . $p_name, 0, 1, 'L');
}
if($supplier_id) {
    $s_res = mysqli_query($conn, "SELECT supplier_name FROM supplier WHERE supplier_id = $supplier_id");
    $s_name = ($row = mysqli_fetch_assoc($s_res)) ? $row['supplier_name'] : "Unknown";
    $pdf->Cell(0,7,'- Supplier: ' . $s_name, 0, 1, 'L');
}

// --- Quick Stats Query ---
$stats_where = "WHERE 1=1";
if($start_date) $stats_where .= " AND s.sale_date >= '$start_date'";
if($end_date) $stats_where .= " AND s.sale_date <= '$end_date'";
if($cashier_name) $stats_where .= " AND s.seller = '$cashier_name'";
if($product_id) $stats_where .= " AND si.product_id = $product_id";
if($supplier_id) $stats_where .= " AND p.supplier_id = $supplier_id";

$total_rev = 0;
$total_tx = 0;
$rev_q_sql = "SELECT SUM(si.total) as total, COUNT(DISTINCT s.sales_id) as tx 
              FROM sales s
              JOIN sale_items si ON s.sales_id = si.sale_id
              JOIN product p ON si.product_id = p.product_id
              $stats_where";
$rev_q = mysqli_query($conn, $rev_q_sql);
if($row = mysqli_fetch_assoc($rev_q)){
    $total_rev = $row['total'] ?: 0;
    $total_tx = $row['tx'] ?: 0;
}

// --- Stock Inflow (Additions/Adjustments) ---
$inflow_where = "WHERE notes NOT LIKE '%Sale%'";
if($start_date) $inflow_where .= " AND date_added >= '$start_date'";
if($end_date) $inflow_where .= " AND date_added <= '$end_date'";
if($product_id) $inflow_where .= " AND product_id = $product_id";
if($supplier_id) $inflow_where .= " AND product_id IN (SELECT product_id FROM product WHERE supplier_id = $supplier_id)";

$total_inflow = 0;
$inflow_q = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM stock_entry $inflow_where");
if($row = mysqli_fetch_assoc($inflow_q)) $total_inflow = $row['total'] ?: 0;

$pdf->Ln(10);
$pdf->SetFont('Arial','B',14);
$pdf->SetFillColor(241, 196, 15);
$pdf->Cell(0,10,'Business Totals (For Selected Period)',0,1,'L', true);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(95,10,'TOTAL SALES REVENUE: ',1,0);
$pdf->Cell(95,10,'GHS ' . number_format($total_rev, 2),1,1,'R');
$pdf->SetFont('Arial','',11);
$pdf->Cell(95,8,'Total Transactions: ',1,0);
$pdf->Cell(95,8, $total_tx, 1, 1, 'R');
$pdf->Cell(95,8,'Total Stock Inflow Value: ',1,0);
$pdf->Cell(95,8,'GHS ' . number_format($total_inflow, 2), 1, 1, 'R');

if ($selection !== 'all' && in_array($selection, $valid_selections)) {
    $to_generate = [$selection];
} else {
    $to_generate = ['supplier', 'product', 'sales_history', 'stock_entry', 'system_reports'];
}

foreach($to_generate as $type){
    $where = " WHERE 1=1 ";
    $order = " ORDER BY 1 DESC "; // Default sort by first col (usually ID)

    if ($type === 'sales_history') {
        if($start_date) $where .= " AND s.sale_date >= '$start_date'";
        if($end_date) $where .= " AND s.sale_date <= '$end_date'";
        if($cashier_name) $where .= " AND s.seller = '$cashier_name'";
        if($product_id) $where .= " AND si.product_id = $product_id";
        if($supplier_id) $where .= " AND p.supplier_id = $supplier_id";

        $columns = ['ID', 'Date', 'Product','Qty', 'Price', 'Total'];
        $data = [];
        $sql = "SELECT s.sales_id, s.sale_date, p.product_name, si.quantity, si.price, si.total 
                FROM sales s 
                JOIN sale_items si ON s.sales_id = si.sale_id 
                JOIN product p ON si.product_id = p.product_id 
                $where
                ORDER BY s.sales_id DESC";
        $res = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_row($res)) $data[] = $row;
        $pdf->createSection("Filtered Sales History", $columns, $data, 5);

    } elseif ($type === 'product') {
        if($product_id) $where .= " AND product_id = $product_id";
        if($supplier_id) $where .= " AND supplier_id = $supplier_id";
        
        $res = mysqli_query($conn, "SHOW COLUMNS FROM product");
        $cols = []; while($c = mysqli_fetch_assoc($res)) $cols[] = $c['Field'];
        $res = mysqli_query($conn, "SELECT * FROM product $where ORDER BY product_name ASC");
        $data = []; while($r = mysqli_fetch_assoc($res)) $data[] = array_values($r);
        $pdf->createSection("Product Catalog", $cols, $data);

    } elseif ($type === 'supplier') {
        if($supplier_id) $where .= " AND supplier_id = $supplier_id";
        if($product_id) {
            $where .= " AND supplier_id IN (SELECT supplier_id FROM product WHERE product_id = $product_id)";
        }
        
        $res = mysqli_query($conn, "SHOW COLUMNS FROM supplier");
        $cols = []; while($c = mysqli_fetch_assoc($res)) $cols[] = $c['Field'];
        $res = mysqli_query($conn, "SELECT * FROM supplier $where ORDER BY supplier_name ASC");
        $data = []; while($r = mysqli_fetch_assoc($res)) $data[] = array_values($r);
        $pdf->createSection("Suppliers", $cols, $data);

    } elseif ($type === 'stock_entry') {
        if($start_date) $where .= " AND date_added >= '$start_date'";
        if($end_date) $where .= " AND date_added <= '$end_date'";
        if($product_id) $where .= " AND product_id = $product_id";
        if($supplier_id) {
            $where .= " AND product_id IN (SELECT product_id FROM product WHERE supplier_id = $supplier_id)";
        }

        $res = mysqli_query($conn, "SHOW COLUMNS FROM stock_entry");
        $cols = []; while($c = mysqli_fetch_assoc($res)) $cols[] = $c['Field'];
        $res = mysqli_query($conn, "SELECT * FROM stock_entry $where ORDER BY stock_id DESC");
        $data = []; while($r = mysqli_fetch_assoc($res)) $data[] = array_values($r);
        $pdf->createSection("Stock History", $cols, $data, 5, 7);

    } elseif ($type === 'system_reports') {
        if($start_date) $where .= " AND created_at >= '$start_date'";
        if($end_date) $where .= " AND created_at <= '$end_date'";
        if($cashier_id) $where .= " AND user_id = $cashier_id";

        $res = mysqli_query($conn, "SHOW COLUMNS FROM system_reports");
        $cols = []; while($c = mysqli_fetch_assoc($res)) $cols[] = $c['Field'];
        $res = mysqli_query($conn, "SELECT * FROM system_reports $where ORDER BY report_id DESC");
        $data = []; while($r = mysqli_fetch_assoc($res)) $data[] = array_values($r);
        $pdf->createSection("Messaging & Feedback", $cols, $data);
    }
}

// Get the PDF as a raw string (most reliable approach for all PHP servers)
ob_end_clean(); // Discard any buffered notices/warnings

$pdfContent = $pdf->Output('S', 'Nyame_Tumiso_Full_Report.pdf');

// Manually send all required headers
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="Nyame_Tumiso_Full_Report.pdf"');
header('Content-Length: ' . strlen($pdfContent));
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

echo $pdfContent;
exit();
