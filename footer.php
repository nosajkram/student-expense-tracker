<?php
/**
 * Student Expense Tracker
 * File: includes/footer.php
 * Description: Shared page footer with scripts
 */
?>
  </div><!-- /content-area -->
</div><!-- /main-content -->

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<!-- App JS -->
<script src="js/app.js"></script>

<script>
// ── Sidebar toggle (mobile) ──────────────────────────────────
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('show');
  document.getElementById('sidebarOverlay').classList.toggle('show');
}

// ── Auto-dismiss flash messages ──────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
  const flash = document.querySelector('.alert-custom');
  if (flash) {
    setTimeout(() => {
      flash.style.transition = 'opacity 0.5s';
      flash.style.opacity = '0';
      setTimeout(() => flash.remove(), 500);
    }, 4000);
  }
});
</script>

<?php if (isset($extra_scripts)) echo $extra_scripts; ?>
</body>
</html>