<?php
require_once __DIR__ . "/../../core/auth_check.php";
include __DIR__ . "/../../includes/header.php";

$query_string = $_SERVER['QUERY_STRING'];
$report_url = "generate_report.php?" . $query_string;
?>

<style>
    .view-container {
        max-width: 1200px;
        margin: 20px auto;
        display: flex;
        flex-direction: column;
        gap: 20px;
        height: 85vh;
    }
    .action-bar {
        background: var(--card);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        border: 1px solid var(--glass-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: var(--shadow);
    }
    .btn-back {
        background: #64748b;
        color: white;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: 0.3s;
    }
    .btn-back:hover {
        background: #1e293b;
        transform: translateX(-5px);
        color: #fff;
    }
    .btn-download {
        background: var(--brand);
        color: white;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    iframe {
        width: 100%;
        flex-grow: 1;
        border: none;
        border-radius: 12px;
        box-shadow: var(--shadow);
        background: #fff;
        border: 1px solid var(--glass-border);
    }
</style>

<div class="view-container">
    <div class="action-bar">
        <a href="<?= BASE_URL ?>dashboard.php" class="btn-back">
            ← Back to Dashboard
        </a>
        <div style="text-align: center;">
            <h3 style="margin:0; color:var(--text);">Report Preview</h3>
            <div style="display:flex; gap:10px; justify-content:center; margin-top:5px;">
                <button onclick="window.frames[0].print()" style="background:#3b82f6; color:white; border:none; padding:5px 12px; border-radius:4px; cursor:pointer; font-size:12px; font-weight:700;">🖨️ Print Now</button>
                <span style="font-size:12px; color:var(--muted);">Report generated successfully</span>
            </div>
        </div>
        <a href="<?= $report_url ?>" class="btn-download" target="_blank">
            📥 Download PDF
        </a>
    </div>

    <iframe src="<?= $report_url ?>"></iframe>
</div>

<?php include __DIR__ . "/../../includes/footer.php"; ?>
