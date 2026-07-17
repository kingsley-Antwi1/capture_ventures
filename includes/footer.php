  <?php
  // global toast handler via query params
    if (isset($_GET['msg'])) {
        $msg  = htmlspecialchars($_GET['msg']);
        $type = isset($_GET['type']) ? htmlspecialchars($_GET['type']) : 'success';
        echo "<script>
            showToast(\"$msg\", \"$type\");
            if (window.history.replaceState) {
                const url = new URL(window.location.href);
                url.searchParams.delete('msg');
                url.searchParams.delete('type');
                window.history.replaceState({}, document.title, url.pathname + url.search);
            }
        </script>";
    }
  ?>
</div> <!-- end .main -->
<div id="toast-container"></div>
<script>
function toggleSubmenu(id) {
    const menu = document.getElementById(id);
    const arrow = document.getElementById('arrow-' + id);
    if (menu.style.display === 'block') {
        menu.style.display = 'none';
        arrow.classList.remove('rotate-arrow');
    } else {
        menu.style.display = 'block';
        arrow.classList.add('rotate-arrow');
    }
}
</script>
</body>
</html>
