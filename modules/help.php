<?php
require_once __DIR__ . "/../core/auth_check.php";
include __DIR__ . "/../includes/header.php";
?>
<style>
.help-container {
    max-width: 900px;
    margin: 0 auto;
}
.help-section {
    background: var(--card);
    border-radius: var(--radius);
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: var(--shadow);
}
.help-section h2 {
    margin: 0 0 15px;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.help-section h3 {
    margin: 20px 0 8px;
    font-size: 15px;
    color: var(--brand);
}
.help-section p, .help-section ul {
    margin: 0 0 12px;
    font-size: 14px;
    line-height: 1.7;
    color: var(--text);
}
.help-section ul { padding-left: 20px; }
.help-section ul li { margin-bottom: 6px; }
.help-badge {
    display: inline-block;
    background: #e0e7ff;
    color: var(--brand);
    font-size: 11px;
    font-weight: 700;
    padding: 2px 10px;
    border-radius: 20px;
    margin-left: 8px;
}
</style>

<div class="help-container">
    <div style="background: #e0f2fe; padding: 25px; border-radius: var(--radius); margin-bottom: 25px;">
        <h2 style="margin: 0 0 8px; font-size: 22px;">Help Center</h2>
        <p style="margin: 0; font-size: 14px; color: var(--text);">Welcome to Capture Venture! This guide explains every part of the system so you can manage inventory, sales, reports, and users with confidence.</p>
    </div>

    <div class="help-section">
        <h2> Dashboard</h2>
        <p>Your command centre. Get a quick snapshot of everything happening in the business at a glance.</p>
        <ul>
            <li><strong>Welcome banner</strong> — shows your role, notifications, and the current shift sales.</li>
            <li><strong>Stats cards</strong> — Weekly, monthly, and yearly revenue; total products, suppliers, low-stock alerts, and today's sales.</li>
            <li><strong>Performance Trend</strong> — A chart that visualises revenue over time.</li>
            <li><strong>Top 5 Products</strong> — Your best-selling products ranked by revenue.</li>
            <li><strong>Activity Logs</strong> — Recent actions like new sales, product additions, and low-stock warnings.</li>
            <li><strong>Business Pulse</strong> — Real-time alerts for low stock and other critical events.</li>
        </ul>
    </div>

    <div class="help-section">
        <h2> Inventory</h2>
        <p>Manage your product catalogue, track stock levels, and keep supplier records up to date.</p>
        <h3> Products</h3>
        <p>Add new products, view all items in a sortable table, search by name/supplier/ID, and edit or delete existing products. Each product has a unique ID, a supplier, a buying price, a selling price, and a stock quantity.</p>
        <h3> Stock</h3>
        <p>Monitor stock quantities across all products. Filter by low stock to quickly identify items that need reordering. The "Fix Stock" button takes you directly here.</p>
        <h3> Suppliers</h3>
        <p>View, add, edit, and delete supplier records. Each supplier stores contact information such as phone, email, location, and TIN.</p>
    </div>

    <div class="help-section">
        <h2> Sales Hub</h2>
        <p>Record sales and view your sales history.</p>
        <h3> New Sale</h3>
        <p>Select a product, set the quantity, and record a sale. The system automatically calculates the total and updates stock levels.</p>
        <h3> View History</h3>
        <p>Browse past sales by date, filter by product, and see revenue totals for any time period.</p>
    </div>

    <div class="help-section">
        <h2> Reports Hub</h2>
        <p>Generate, view, and download business reports.</p>
        <h3> System Reports</h3>
        <p>Report bugs or issues you encounter. Track the status of your tickets (Open / Resolved).</p>
        <h3> Business Reports</h3>
        <p>Filter by date range, month, or year to generate custom reports on sales, inventory, and revenue. Download reports as PDF.</p>
        <h3> Report History</h3>
        <p>View all previously generated PDF reports and download them again.</p>
    </div>

    <div class="help-section">
        <h2> Control Panel</h2>
        <p>Manage your account and administer other users.</p>
        <h3> My Account</h3>
        <p>View your profile details including username, email, role, contact info, and last-seen timestamp.</p>
        <h3> Manage Users <span class="help-badge">Admin only</span></h3>
        <p>View all registered users, edit their details, change roles (Admin / Cashier), or delete accounts. Only admins have access to this page.</p>
    </div>

    <div class="help-section">
        <h2> Login & Logout</h2>
        <p>Accessing and securing your account.</p>
        <h3> Signing In</h3>
        <p>Open the system URL in your browser. Enter your <strong>username</strong> and <strong>password</strong> on the login page, then click <strong>Sign In</strong>. You'll be taken to your dashboard.</p>
        <h3> Forgot Password?</h3>
        <p>Click the <strong>Forgot Password?</strong> link on the login page. Enter your username, verify with the OTP shown on screen, then set a new password. No admin needed.</p>
        <h3> Logging Out</h3>
        <p>Click the <strong>Logout</strong> button at the top-right corner of any page. A confirmation dialog will appear — click <strong>Yes, Logout</strong> to sign out securely.</p>
    </div>

    <div class="help-section">
        <h2> 404 — Page Not Found</h2>
        <p>If you land on a page that doesn't exist, the system will automatically redirect you back to the <a href="<?= BASE_URL ?>dashboard.php" style="color: var(--brand);">Dashboard</a>. This can happen if you follow an old or broken link.</p>
        <p>From the Dashboard, use the <strong>sidebar</strong> or press <kbd>Ctrl</kbd> + <kbd>K</kbd> to search for the page you need.</p>
    </div>

    <div class="help-section">
        <h2> Tips & Shortcuts</h2>
        <ul>
            <li><strong>Search pages</strong> — Press <kbd>Ctrl</kbd> + <kbd>K</kbd> anywhere to quickly jump to any page.</li>
            <li><strong>Low stock alerts</strong> appear on the dashboard and in the Business Pulse widget. Restock early to avoid running out.</li>
            <li><strong>Sales are irreversible</strong> once recorded. Double-check quantities before confirming a sale.</li>
            <li><strong>Use the sidebar</strong> to navigate between modules quickly. Sub-menus expand on click.</li>
        </ul>
    </div>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
