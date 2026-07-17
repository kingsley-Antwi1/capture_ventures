<?php
require_once __DIR__ . "/../core/db_connect.php";
require_once __DIR__ . "/../core/auth_check.php";
$last_seen = date("l, F j, Y - h:i A");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Capture Venture</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/dashboard.css">

  <script>
    function showToast(message, type = "success") {
      let container = document.getElementById("toast-container");
      if (!container) {
        container = document.createElement("div");
        container.id = "toast-container";
        document.body.appendChild(container);
      }
      const t = document.createElement("div");
      t.className = "toast " + type;
      t.textContent = message;
      container.appendChild(t);
      setTimeout(() => t.remove(), 5200);
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
</head>

<body class="sidebar-mini">

  <script>
    // INITIAL SIDEBAR STATE (BEFORE PAGE RENDERS)
    (function() {
      const state = localStorage.getItem('sidebarState');
      if (state === 'hidden') {
        document.write('<style>.sidebar.hidden { left: -260px !important; transition: none; } .main.full { margin-left: 0 !important; transition: none; }</style>');
      } else if (state === 'collapsed') {
        document.write('<style>.sidebar.collapsed { width: 80px !important; transition: none; } .main.expanded { margin-left: 80px !important; transition: none; }</style>');
      }
    })();
  </script>

  <!-- Mobile Overlay -->
  <div id="sidebarOverlay" class="sidebar-overlay"></div>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <button class="close-sidebar" id="closeSidebar" title="Hide Sidebar">✕</button>
    <!-- Sidebar Logo Removed -->

    <?php
    // --- Notification Count Logic ---
    $unread_count = 0;
    $header_profile_pic = null;
    
    $unread_count = 0;
    $header_profile_pic = null;

    if (isset($conn) && isset($_SESSION['username'])) {
        if (!isset($_SESSION['_cache_time']) || time() - $_SESSION['_cache_time'] > 15) {
            $_SESSION['_cache_time'] = time();

            $role_filter = ($_SESSION['role'] == 'admin') ? "is_read_admin = 0" : "username = '".mysqli_real_escape_string($conn, $_SESSION['username'])."' AND is_read_user = 0";
            $notif_q = mysqli_query($conn, "SELECT COUNT(*) as count FROM system_reports WHERE $role_filter");
            $_SESSION['_unread_count'] = ($notif_q && ($d = mysqli_fetch_assoc($notif_q))) ? (int)$d['count'] : 0;

            $pic_q = mysqli_query($conn, "SELECT profile_picture FROM users WHERE username = '".mysqli_real_escape_string($conn, $_SESSION['username'])."'");
            $_SESSION['_profile_pic'] = null;
            if ($pic_q && ($d = mysqli_fetch_assoc($pic_q)) && !empty($d['profile_picture']) && file_exists($d['profile_picture'])) {
                $_SESSION['_profile_pic'] = $d['profile_picture'];
            }

            if ($_SESSION['role'] === 'admin') {
                $ls_q = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM product WHERE product_stock < 5 AND is_deleted = 0");
                $_SESSION['_low_stock'] = ($ls_q && ($d = mysqli_fetch_assoc($ls_q))) ? (int)$d['cnt'] : 0;
            }

            $t_day = date('Y-m-d');
            $h = (int)date('G');
            if ($h >= 6 && $h < 23) {
                $s_q = $conn->prepare("SELECT COALESCE(SUM(si.total),0) FROM sale_items si JOIN sales s ON si.sale_id = s.sales_id WHERE DATE(s.sale_date) = ?");
                $s_q->bind_param("s", $t_day);
                $s_q->execute();
                $s_q->bind_result($ts);
                $s_q->fetch();
                $_SESSION['_today_sales'] = (float)($ts ?? 0);
                $s_q->close();
            } else {
                $_SESSION['_today_sales'] = 0;
            }
        }

        $unread_count = (int)($_SESSION['_unread_count'] ?? 0);
        $header_profile_pic = $_SESSION['_profile_pic'] ?? null;
    }

    $ticker_items = [];
    $t_hour = (int)date('G');
    $greet = $t_hour < 12 ? "Good Morning" : ($t_hour < 17 ? "Good Afternoon" : "Good Evening");
    $ticker_items[] = "🌅 $greet, " . htmlspecialchars($_SESSION['username']) . "! Welcome to the Capture Venture System.";

    if ($unread_count > 0) {
        $mtype = ($_SESSION['role'] === 'admin') ? "System Reports" : "Messages";
        $ticker_items[] = "🔔 Attention: You have $unread_count Unread $mtype waiting in your inbox.";
    } else {
        $ticker_items[] = "✅ All system notifications have been read and cleared.";
    }

    $low_stock = (int)($_SESSION['_low_stock'] ?? 0);
    if ($low_stock > 0) {
        $ticker_items[] = "⚠️ Critical Alert: $low_stock products are experiencing extremely low stock levels.";
    } else {
        $ticker_items[] = "📦 All inventory products are adequately stocked right now.";
    }

    $today_sales = (float)($_SESSION['_today_sales'] ?? 0);
    $ticker_items[] = "💰 Active Shift Sales: ₵" . number_format($today_sales, 2);

    $ticker_items[] = "🚀 Capture Venture is operating securely at optimal speeds.";
    $global_ticker_text = implode(" &nbsp;&nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp;&nbsp; ", $ticker_items);
    ?>

    <div id="sidebar-links">
    <a href="<?= BASE_URL ?>dashboard.php">
      <span class="icon">🏠</span> <span>Dashboard</span>
    </a>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
            <div class="menu-item-group">
          <a class="has-submenu" onclick="toggleSubmenu('inventoryMenu')">
            <span class="icon">📦</span> <span>Inventory</span>
            <span class="arrow-icon" id="arrow-inventoryMenu">❯</span>
          </a>
          <div class="submenu" id="inventoryMenu">
              <a href="<?= BASE_URL ?>modules/Inventory_Hub/products.php">
                <span class="icon">🛍️</span> <span>Products</span>
              </a>
              <a href="<?= BASE_URL ?>modules/Inventory_Hub/stock.php">
                <span class="icon">📉</span> <span>Stock</span>
              </a>
              <a href="<?= BASE_URL ?>modules/Inventory_Hub/suppliers.php">
                <span class="icon">🚚</span> <span>Suppliers</span>
              </a>
          </div>
      </div>
    <?php } ?>

          <div class="menu-item-group">
          <a class="has-submenu" onclick="toggleSubmenu('salesMenu')">
            <span class="icon">💰</span> <span>Sales Hub</span>
            <span class="arrow-icon" id="arrow-salesMenu">❯</span>
          </a>
          <div class="submenu" id="salesMenu">
              <a href="<?= BASE_URL ?>modules/Sales_Hub/sales.php">
                <span class="icon">💰</span> <span>New Sale</span>
              </a>
              <a href="<?= BASE_URL ?>modules/Sales_Hub/sales_history.php">
                <span class="icon">📜</span> <span>View History</span>
              </a>
          </div>
      </div>
          <div class="menu-item-group">
          <a class="has-submenu" onclick="toggleSubmenu('reportsMenu')">
            <span class="icon">📊</span> <span>Reports Hub</span>
            <span class="arrow-icon" id="arrow-reportsMenu">❯</span>
          </a>
          <div class="submenu" id="reportsMenu">
              <a href="<?= BASE_URL ?>modules/Reports_Hub/report.php">
                <span class="icon">🔔</span> <span>System Reports</span>
              </a>
              <a href="<?= BASE_URL ?>modules/Reports_Hub/report_filter.php">
                <span class="icon">📊</span> <span>Business Reports</span>
              </a>
              <?php if ($_SESSION['role'] == 'admin') { ?>
                <a href="<?= BASE_URL ?>modules/Reports_Hub/report_history.php">
                  <span class="icon">📜</span> <span>Report History</span>
                </a>
              <?php } ?>
          </div>
      </div>
      <div class="menu-item-group">
          <a class="has-submenu" onclick="toggleSubmenu('adminMenu')">
            <span class="icon">⚙️</span> <span>Control Panel</span>
            <span class="arrow-icon" id="arrow-adminMenu">❯</span>
          </a>
          <div class="submenu" id="adminMenu">
              <a href="<?= BASE_URL ?>modules/Control_Panel/account.php">
                <span class="icon">👤</span> <span>My Account</span>
              </a>
              <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
                  <a href="<?= BASE_URL ?>modules/Control_Panel/manage_users.php">
                    <span class="icon">👥</span> <span>Manage Users</span>
                  </a>
              <?php } ?>
          </div>
      </div>

      <a href="<?= BASE_URL ?>modules/help.php">
        <span class="icon">👋</span> <span>Help Center</span>
      </a>

    </div>


    <!-- Copyright & Contact -->
    <div
      style="padding: 25px 20px; text-align: center; border-top: 1px solid rgba(255,255,255,0.05); margin-top: 15px; background: rgba(0,0,0,0.1);">
      <div
        style="color: var(--brand-light); font-weight: 700; font-size: 14px; margin-bottom: 8px; display: flex; align-items: center; justify-content: center; gap: 6px;">
        📞 0245599539
      </div>
      <div style="font-size: 11px; color: rgba(255,255,255,0.5); line-height: 1.5;">
        &copy; <?php echo date("Y"); ?> Capture Venture.<br>
        All rights reserved.
      </div>
    </div>
  </div>
  <div class="main" id="main-content">
    <div class="topbar">
      <div class="topbar-logo">
        <button id="sidebarToggle" class="mobile-toggle-btn">☰</button>
        <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Logo">
        <div class="topbar-search-trigger" onclick="openQuickSearch()" title="Search Pages (Ctrl + K)">
            🔍 <span>Search pages...</span>
            <span class="search-shortcut-hint">Ctrl K</span>
        </div>
        <h2>Welcome to Capture Venture, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h2>
      </div>
      <div class="profile">

        <div class="avatar" style="overflow: hidden;">
            <?php if ($header_profile_pic): ?>
                <img src="<?= htmlspecialchars($header_profile_pic) ?>" style="width: 100%; height: 100%; object-fit: cover;" alt="Profile Picture">
            <?php else: ?>
                <img src="<?= BASE_URL ?>assets/img/img.png" alt="Default Profile">
            <?php endif; ?>
        </div>
        <div>
          <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong><br>
          <span class="muted">Last seen: <?php echo $last_seen; ?></span>
        </div>
        <form action="<?= BASE_URL ?>modules/Control_Panel/logout.php" id="logoutForm" method="post" style="margin-left: 10px;">
          <button type="button" class="btn btn-danger" style="padding: 8px 12px; font-size: 13px;" onclick="confirmLogout()">
            🚪 Logout
          </button>
        </form>
      </div>
    </div>
    
    <!-- ====== GLOBAL NEWS TICKER ====== -->
    <style>
      .global-ticker-wrapper {
          background: #ffffff;
          border: 1px solid var(--glass-border);
          overflow: hidden;
          white-space: nowrap;
          padding: 8px 0;
          margin-bottom: 20px;
          position: relative;
          box-shadow: var(--shadow);
          border-radius: var(--radius);
      }
      .ticker-content {
          display: inline-block;
          padding-left: 100vw;
          animation: ticker-slide 80s linear infinite;
          font-size: 13px;
          font-weight: 600;
          color: var(--brand);
          letter-spacing: 0.5px;
      }
      .ticker-content:hover {
          animation-play-state: paused;
      }
      @keyframes ticker-slide {
          0% { transform: translate3d(0, 0, 0); }
          100% { transform: translate3d(-100%, 0, 0); }
      }
  
  </style>
    <div class="global-ticker-wrapper" title="Hover to pause the news feed">
       <div class="ticker-content">
           <?= str_repeat("<span>" . $global_ticker_text . " &nbsp;&nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp;&nbsp; </span>", 2) ?>
       </div>
    </div>
    <!-- ================================ -->

    <script>
      // SIDEBAR TOGGLE SCRIPT
      document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');
        const closeSidebar = document.getElementById('closeSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function updateLayout() {
            const state = localStorage.getItem('sidebarState');
            
            // Handle legacy "collapsed" state by migrating to "hidden"
            if (state === 'collapsed') {
                localStorage.setItem('sidebarState', 'hidden');
                location.reload(); // One-time reload to clear injected styles
                return;
            }

            if (state === 'hidden') {
                sidebar.classList.add('hidden');
                mainContent.classList.add('full');
            } else {
                sidebar.classList.remove('hidden');
                mainContent.classList.remove('full');
            }
        }

        updateLayout();

        // Helper to control mobile menu
        function toggleMobileMenu(show) {
            if (show) {
                sidebar.classList.remove('hidden'); // Ensure desktop 'hidden' class doesn't block it
                sidebar.classList.add('mobile-open');
                sidebarOverlay.classList.add('active');
                document.body.style.overflow = 'hidden'; 
            } else {
                sidebar.classList.remove('mobile-open');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        }

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                if (window.innerWidth <= 900) {
                    const isOpen = sidebar.classList.contains('mobile-open');
                    toggleMobileMenu(!isOpen);
                } else {
                    if (sidebar.classList.contains('hidden')) {
                        localStorage.setItem('sidebarState', 'visible');
                    } else {
                        localStorage.setItem('sidebarState', 'hidden');
                    }
                    updateLayout();
                }
            });
        }

        if (closeSidebar) {
            closeSidebar.addEventListener('click', () => {
                if (window.innerWidth <= 900) {
                    toggleMobileMenu(false);
                } else {
                    localStorage.setItem('sidebarState', 'hidden');
                    updateLayout();
                }
            });
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                toggleMobileMenu(false);
            });
        }
      });
      function confirmLogout() {
          Swal.fire({
              title: 'Ready to Leave?',
              text: "Are you sure you want to log out of the system?",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#e74c3c',
              cancelButtonColor: '#95a5a6',
              confirmButtonText: 'Yes, Logout',
              cancelButtonText: 'Cancel'
          }).then((result) => {
              if (result.isConfirmed) {
                  document.getElementById('logoutForm').submit();
              }
          })
      }
    </script>
  <!-- Quick Search Modal -->
  <div id="quickSearchOverlay" class="search-overlay">
    <div class="search-modal" onclick="event.stopPropagation()">
      <div class="search-header">
        <span>🔍</span>
        <input type="text" id="quickSearchInput" class="search-input" placeholder="Where do you want to go?" autocomplete="off">
        <span class="muted" style="font-size: 12px;">ESC to close</span>
      </div>
      <div id="searchResults" class="search-results">
        <!-- Results will be injected here -->
      </div>
    </div>
  </div>

  <script>
    const searchPages = [
      { title: 'Dashboard', path: '<?= BASE_URL ?>dashboard.php', icon: '🏠', tags: 'home main' },
      { title: 'Suppliers', path: '<?= BASE_URL ?>modules/Inventory_Hub/suppliers.php', icon: '🚚', tags: 'vendors companies', admin: true },
      { title: 'Products', path: '<?= BASE_URL ?>modules/Inventory_Hub/products.php', icon: '🛍️', tags: 'items inventory', admin: true },
      { title: 'Stock Entry', path: '<?= BASE_URL ?>modules/Inventory_Hub/stock.php', icon: '📉', tags: 'add adjust inventory', admin: true },
      { title: 'Manage Users', path: '<?= BASE_URL ?>modules/Control_Panel/manage_users.php', icon: '👥', tags: 'staff permissions accounts', admin: true },
      { title: 'Sales', path: '<?= BASE_URL ?>modules/Sales_Hub/sales.php', icon: '💰', tags: 'sell cart transaction' },
      { title: 'Sales History', path: '<?= BASE_URL ?>modules/Sales_Hub/sales_history.php', icon: '📜', tags: 'records past transactions' },
      { title: 'System Reports', path: '<?= BASE_URL ?>modules/Reports_Hub/report.php', icon: '🔔', tags: 'notifications issues' },
      { title: 'Business Reports', path: '<?= BASE_URL ?>modules/Reports_Hub/report_filter.php', icon: '📊', tags: 'analytics data stats' },
      { title: 'Report History', path: '<?= BASE_URL ?>modules/Reports_Hub/report_history.php', icon: '📜', tags: 'old reports', admin: true },
      { title: 'Account Settings', path: '<?= BASE_URL ?>modules/Control_Panel/account.php', icon: '👤', tags: 'profile me password security update' },
      { title: 'Help Center', path: '<?= BASE_URL ?>modules/help.php', icon: '📖', tags: 'guide tutorial help assistance' },
    ];

    const isUserAdmin = <?= ($_SESSION['role'] == 'admin') ? 'true' : 'false' ?>;
    const searchOverlay = document.getElementById('quickSearchOverlay');
    const searchInput = document.getElementById('quickSearchInput');
    const searchResults = document.getElementById('searchResults');

    function openQuickSearch() {
      searchOverlay.classList.add('active');
      searchInput.value = '';
      renderResults('');
      setTimeout(() => searchInput.focus(), 50);
    }

    function closeQuickSearch() {
      searchOverlay.classList.remove('active');
    }

    function renderResults(query) {
      const q = query.toLowerCase();
      const filtered = searchPages.filter(p => {
        if (p.admin && !isUserAdmin) return false;
        return p.title.toLowerCase().includes(q) || p.tags.toLowerCase().includes(q);
      });

      if (filtered.length === 0) {
        searchResults.innerHTML = '<div style="padding: 20px; text-align: center; color: var(--muted);">No pages found for "' + query + '"</div>';
        return;
      }

      searchResults.innerHTML = filtered.map(p => `
        <a href="${p.path}" class="search-item">
          <div class="icon">${p.icon}</div>
          <div class="details">
            <div class="title">${p.title}</div>
          </div>
        </a>
      `).join('');
    }

    searchInput.addEventListener('input', (e) => renderResults(e.target.value));

    // Keyboard Shortcuts
    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        openQuickSearch();
      }
      if (e.key === 'Escape') {
        closeQuickSearch();
      }
    });

    searchOverlay.addEventListener('click', closeQuickSearch);
  </script>
