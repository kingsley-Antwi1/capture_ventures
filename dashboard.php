<?php
require_once __DIR__ . "/core/auth_check.php";
include __DIR__ . "/includes/header.php";
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* Refined Dashboard Styles */
:root {
    --card-bg: var(--card);
    --panel-gap: 24px;
}

.hero-header {
    margin-bottom: 25px;
    padding: 25px;
    background: linear-gradient(135deg, var(--brand), #4f46e5);
    border-radius: var(--radius);
    color: white;
    box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.4);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.hero-header h1 { margin: 0; font-size: 24px; font-weight: 800; letter-spacing: -0.5px; }
.hero-header p { margin: 5px 0 0; opacity: 0.9; font-size: 14px; line-height: 1.4; }

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.stat-card {
    background: var(--card-bg);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    padding: 20px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    border: 1px solid var(--glass-border);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 120px;
}

.stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 20px -5px rgba(0,0,0,0.1); }

.stat-label { font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; display: block; }
.stat-value { font-size: 22px; font-weight: 800; color: var(--text); }
.stat-footer { display: flex; align-items: center; justify-content: space-between; margin-top: 12px; font-size: 11px; }

.dashboard-layout {
    display: grid;
    grid-template-columns: 1.8fr 1fr;
    gap: 25px;
}

.main-panel { 
    background: var(--card-bg); 
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: var(--radius); 
    padding: 20px; 
    box-shadow: var(--shadow); 
    margin-bottom: 20px; 
    border: 1px solid var(--glass-border);
}
.panel-title { margin-top: 0; margin-bottom: 15px; font-size: 16px; display: flex; align-items: center; gap: 8px; font-weight: 700; }

.pulse-feed { max-height: 450px; overflow-y: auto; padding-right: 5px; }
.pulse-item {
    padding: 12px;
    border-left: 3px solid var(--brand);
    background: rgba(255, 255, 255, 0.02);
    border-radius: 0 10px 10px 0;
    margin-bottom: 10px;
    font-size: 12px;
    transition: all 0.2s;
}
.pulse-item:hover { background: rgba(255, 255, 255, 0.05); }

/* Small Resized Panels */
.small-panel-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.small-panel {
    padding: 15px;
    font-size: 13px;
}

.small-panel .panel-title { font-size: 14px; margin-bottom: 10px; }

.list-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #f8fafc;
    font-size: 12px;
}

@media (max-width: 1000px) { 
    .dashboard-layout { grid-template-columns: 1fr; } 
    .small-panel-grid { grid-template-columns: 1fr; }
}
</style>

<div class="hero-header">
    <div style="flex: 1; padding-right: 20px;">
        <h1 id="greeting">Loading Dashboard...</h1>
        <p id="livelySummary" style="font-weight: 500; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">Analyzing your recent activities... Just a moment!</p>
        <div id="liveDate" style="font-size: 12px; opacity: 0.7; margin-top: 5px;"></div>
    </div>
    <div style="text-align: right; min-width: 120px; border-left: 1px solid rgba(255,255,255,0.2); padding-left: 20px;">
        <span style="font-size: 10px; opacity: 0.8; font-weight: 800; display: block; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px;">Live Time</span>
        <div id="liveClock" style="font-size: 28px; font-weight: 900; letter-spacing: -1px;">00:00:00</div>
    </div>
</div>

<!-- Key Performance Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div>
            <span class="stat-label">Weekly Revenue</span>
            <div class="stat-value" id="weekRev" style="color:var(--brand);">₵0.00</div>
        </div>
        <div class="stat-footer" id="weekGrow">--% vs prev</div>
    </div>
    <div class="stat-card">
        <div>
            <span class="stat-label">Monthly Revenue</span>
            <div class="stat-value" id="monthRev" style="color:#0891b2;">₵0.00</div>
        </div>
        <div class="stat-footer" id="monthGrow">--% vs prev</div>
    </div>
    <div class="stat-card">
        <div>
            <span class="stat-label">Yearly Revenue</span>
            <div class="stat-value" id="yearRev" style="color:#8b5cf6;">₵0.00</div>
        </div>
        <div class="stat-footer" id="yearGrow">--% vs prev</div>
    </div>
    <div class="stat-card">
        <span class="stat-label">Inventory Balance</span>
        <div style="display: flex; justify-content: space-between; align-items: flex-end;">
            <div style="flex: 1;">
                <span style="font-size: 10px; color: var(--muted); font-weight: 700; text-transform: uppercase;">Products</span>
                <div class="stat-value" id="productCount" style="font-size: 20px;">0</div>
            </div>
            <div style="flex: 1; border-left: 1px solid var(--glass-border); padding-left: 10px;">
                <span style="font-size: 10px; color: var(--muted); font-weight: 700; text-transform: uppercase;">Suppliers</span>
                <div class="stat-value" id="supplierCount" style="font-size: 20px; color: #10b981;">0</div>
            </div>
        </div>
    </div>

    <div class="stat-card" style="background: rgba(239, 68, 68, 0.05); border-color: rgba(239, 68, 68, 0.2);">
        <span class="stat-label" style="color: var(--danger);">⚠️ Low Stock Alerts</span>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div class="stat-value" id="lowStockCount" style="color: var(--danger); font-size: 32px;">0</div>
            <a href="<?= BASE_URL ?>modules/Inventory_Hub/stock.php?filter=low" class="btn btn-dark" style="padding: 4px 10px; font-size: 9px; text-transform: uppercase;">Fix Stock →</a>
        </div>
    </div>

    <div class="stat-card" style="background: linear-gradient(135deg, rgba(255,255,255,0.03), rgba(99,102,241,0.05));">
        <div>
            <span class="stat-label">Today's Sales</span>
            <div class="stat-value" id="todaySales" style="color:#f59e0b;">₵0.00</div>
        </div>
        <div class="stat-footer">
            <a href="<?= BASE_URL ?>modules/Sales_Hub/sales_history.php" style="color:var(--text); text-decoration:none; font-weight:700;">Full Records →</a>
        </div>
    </div>
</div>

<div class="dashboard-layout">
    <div class="main-panel-group">
        <div class="main-panel">
            <h4 class="panel-title"><span>📈</span> Performance Trend</h4>
            <canvas id="salesTrendChart" height="100"></canvas>
        </div>

        <div class="small-panel-grid">
            <div class="main-panel small-panel">
                <h4 class="panel-title"><span>👑</span> Top 5 Products</h4>
                <div id="bestSellersList">
                    <!-- Loaded via JS -->
                </div>
            </div>
            <div class="main-panel small-panel">
                <h4 class="panel-title"><span>🏛️</span> Activity Logs</h4>
                <div style="display:flex; flex-direction:column; gap:8px;">
                    <button class="btn btn-brand" onclick="openActivityLog('admin')" style="width:100%; justify-content:center; font-size:11px; padding:6px;">🛡️ Admins (<span id="adminCount">0</span>)</button>
                    <button class="btn btn-accent" onclick="openActivityLog('cashier')" style="width:100%; justify-content:center; font-size:11px; padding:6px;">👥 Cashiers (<span id="cashierCount">0</span>)</button>
                </div>
            </div>
        </div>
    </div>

    <div class="side-panel">
        <div class="main-panel">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                <h4 class="panel-title" style="margin:0;"><span>⚡</span> Business Pulse</h4>
                <select id="pulseLimit" class="input" style="width: auto; padding: 2px 8px; font-size: 11px; background: rgba(255,255,255,0.05); color:#fff; border-color:var(--glass-border); height: 24px;" onchange="updatePulse()">
                    <option value="5">5</option>
                    <option value="10" selected>10</option>
                    <option value="15">15</option>
                    <option value="20">20</option>
                    <option value="25">25</option>
                    <option value="all">All</option>
                </select>
            </div>
            <div class="pulse-feed" id="pulseFeed">
                <div class="pulse-item">Initializing...</div>
            </div>
        </div>
        

    </div>
</div>

<!-- Modal Logic (Activity History) -->
<div id="activityModal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.8); backdrop-filter:blur(20px); -webkit-backdrop-filter:blur(20px);">
    <div style="background:var(--bg); width:90%; max-width:850px; margin:40px auto; border-radius:24px; box-shadow:0 40px 60px rgba(0,0,0,0.5); overflow:hidden; border:1px solid var(--glass-border); animation: slideDown 0.4s cubic-bezier(0.22, 1, 0.36, 1);">
        <div style="padding:20px; border-bottom:1px solid var(--glass-border); display:flex; justify-content:space-between; align-items:center;">
            <h2 style="margin:0; font-size:18px; color:var(--text);" id="modalTitle">Activity History</h2>
            <button onclick="closeActivityModal()" style="background:none; border:none; font-size:28px; cursor:pointer; color:#94a3b8; line-height:1;">&times;</button>
        </div>
        <div style="padding:20px; max-height:60vh; overflow-y:auto;" id="modalBody">
            <!-- Loaded via JS -->
        </div>
        <div style="padding:15px; background:rgba(255,255,255,0.02); text-align:right; border-top:1px solid var(--glass-border);">
            <button onclick="closeActivityModal()" class="btn btn-dark" style="padding:8px 16px; font-size:12px;">Close Log</button>
        </div>
    </div>
</div>

<script>
let salesChart = null;

function initCharts(labels, data) {
    const ctx = document.getElementById('salesTrendChart').getContext('2d');
    if (salesChart) salesChart.destroy();
    
    salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Revenue (₵)',
                data: data,
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99, 102, 241, 0.05)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#6366f1',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: { font: { size: 10 }, callback: val => '₵' + val.toLocaleString() }
                },
                x: { ticks: { font: { size: 10 } }, grid: { display: false } }
            }
        }
    });
}

function updatePulse() {
    const limit = document.getElementById('pulseLimit').value;
    fetch(`<?= BASE_URL ?>api/fetch_recent_activities.php?limit=${limit}`)
        .then(res => res.json())
        .then(data => {
            let pulseHtml = '';
            data.forEach(item => {
                let color = '#6366f1';
                if(item.type === 'alert') color = '#ef4444';
                if(item.type === 'product') color = '#10b981';
                pulseHtml += `
                    <div class="pulse-item" style="border-left-color: ${color}">
                        <strong>${item.title}</strong>
                        <p style="margin:2px 0; opacity:0.8;">${item.desc}</p>
                        <span style="font-size:10px; color:var(--muted); font-weight:700;">${item.time}</span>
                    </div>`;
            });
            document.getElementById('pulseFeed').innerHTML = pulseHtml || '<p class="muted">System clear.</p>';
        });
}

function updateDashboardData() {
    fetch('<?= BASE_URL ?>api/fetch_dashboard_stats.php')
        .then(res => res.json())
        .then(data => {
            initCharts(data.sales_trend.map(i => i.day_label), data.sales_trend.map(i => i.total_sales));

            const updateStat = (idPrefix, stat) => {
                document.getElementById(idPrefix + 'Rev').innerText = '₵' + parseFloat(stat.current).toLocaleString(undefined, {minimumFractionDigits: 2});
                const growEl = document.getElementById(idPrefix + 'Grow');
                const isUp = stat.percent >= 0;
                growEl.style.color = isUp ? '#10b981' : '#ef4444';
                growEl.innerHTML = `<strong>${isUp ? '📈 +' : '📉 '}${Math.abs(stat.percent)}%</strong>`;
            };

            updateStat('week', data.growth.weekly);
            updateStat('month', data.growth.monthly);
            updateStat('year', data.growth.yearly);

            document.getElementById('lowStockCount').innerText = data.low_stock_count;
            document.getElementById('productCount').innerText = data.inventory_counts.products.toLocaleString();
            document.getElementById('supplierCount').innerText = data.inventory_counts.suppliers;
            document.getElementById('adminCount').innerText = data.staff_counts.admins;
            document.getElementById('cashierCount').innerText = data.staff_counts.cashiers;
            window.allLogs = data.activity_logs;

            // DISPLAY THE LIVELY SUMMARY
            if(data.lively_summary) {
                document.getElementById('livelySummary').innerText = data.lively_summary;
            }

            let sellersHtml = '';
            data.best_sellers.forEach(s => {
                sellersHtml += `<div class="list-item">
                    <span style="font-weight:600;">${s.product_name}</span>
                    <span style="color:var(--brand); font-weight:800;">₵${parseFloat(s.total_revenue).toLocaleString()}</span>
                </div>`;
            });
            document.getElementById('bestSellersList').innerHTML = sellersHtml || '<p class="muted">No sales yet.</p>';
        });

    updatePulse();

    fetch('<?= BASE_URL ?>api/fetch_today_sales.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('todaySales').innerText = '₵' + parseFloat(data.today_sales || 0).toLocaleString(undefined, {minimumFractionDigits: 2});
        });
}

function updateGhanaTime(){
    const now = new Date();
    const formatter = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Africa/Accra',
        hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
    });
    const ghana = formatter.format(now);
    
    const dateStr = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Africa/Accra',
        weekday: 'short', day: 'numeric', month: 'short', year: 'numeric'
    }).format(now);

    document.getElementById("liveClock").innerText = ghana;
    document.getElementById("liveDate").innerText = dateStr;

    const hour = now.getHours();
    let greet = "Good Day";
    if(hour < 12) greet = "Good Morning";
    else if(hour < 17) greet = "Good Afternoon";
    else greet = "Good Evening";
    
    // NEW LIVELY GREETING
    document.getElementById("greeting").innerText = `${greet}, <?= $_SESSION['username'] ?>! What's our goal for today? 🚀`;
}

function openActivityLog(role) {
    const modal = document.getElementById('activityModal');
    const title = document.getElementById('modalTitle');
    const body = document.getElementById('modalBody');
    
    title.innerText = role === 'admin' ? "🛡️ Admin Command Log" : "👥 Staff Activity Stream";
    let logs = (window.allLogs || []).filter(l => l.role.toLowerCase() === role.toLowerCase());

    let html = `
        <table style="width:100%; border-collapse:collapse; font-size:13px;">
            <tr style="text-align:left; background:rgba(255,255,255,0.03);">
                <th style="padding:10px; color:var(--muted); text-transform:uppercase; font-size:11px;">User</th>
                <th style="padding:10px; color:var(--muted); text-transform:uppercase; font-size:11px;">Action</th>
                <th style="padding:10px; color:var(--muted); text-transform:uppercase; font-size:11px;">Details</th>
            </tr>
    `;

    if(logs.length === 0) {
        html += `<tr><td colspan="3" style="padding:40px; text-align:center; color:var(--muted);">No logs found.</td></tr>`;
    } else {
        logs.forEach(l => {
            html += `<tr style="border-bottom:1px solid rgba(255,255,255,0.05);">
                <td style="padding:10px; font-weight:700;">${l.username}</td>
                <td style="padding:10px;"><span class="role-badge ${l.role}" style="font-size:10px;">${l.action}</span></td>
                <td style="padding:10px;">
                    <div>${l.description}</div>
                    <div style="font-size:10px; color:var(--muted);">${l.timestamp}</div>
                </td>
            </tr>`;
        });
    }
    html += `</table>`;
    body.innerHTML = html;
    modal.style.display = 'block';
}

function closeActivityModal() { document.getElementById('activityModal').style.display = 'none'; }
window.onclick = e => { if(e.target == document.getElementById('activityModal')) closeActivityModal(); }

setInterval(updateGhanaTime, 1000);
updateGhanaTime();
updateDashboardData();
setInterval(updateDashboardData, 60000);
</script>

<?php include __DIR__ . "/includes/footer.php"; ?>