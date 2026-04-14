```php
<?php
$page_title  = $page_title  ?? APP_NAME;
$active_page = $active_page ?? 'dashboard';
$flash       = flash_get();

// 🔥 Base URL (change if your folder name changes)
$base_url = '/student_expense_tracker/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= sanitize($page_title) ?> – <?= APP_NAME ?></title>

  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- App CSS -->
  <link rel="stylesheet" href="<?= $base_url ?>style.css">
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- SIDEBAR -->
<nav class="sidebar" id="sidebar">

  <div class="sidebar-brand">
    <div class="brand-icon">💰</div>
    <div class="brand-text">
      <div class="brand-name"><?= APP_NAME ?></div>
      <div class="brand-sub">Student Finance</div>
    </div>
  </div>

  <div class="nav-section-label">Main</div>

  <a href="<?= $base_url ?>index.php" class="nav-link-item <?= $active_page === 'dashboard' ? 'active' : '' ?>">
    <span class="nav-icon"><i class="bi bi-grid-1x2-fill"></i></span>
    Dashboard
  </a>

  <a href="<?= $base_url ?>pages/transactions.php" class="nav-link-item <?= $active_page === 'transactions' ? 'active' : '' ?>">
    <span class="nav-icon"><i class="bi bi-arrow-left-right"></i></span>
    Transactions
  </a>

  <a href="<?= $base_url ?>pages/transactions.php?type=income" class="nav-link-item <?= $active_page === 'income' ? 'active' : '' ?>">
    <span class="nav-icon"><i class="bi bi-graph-up-arrow"></i></span>
    Income
  </a>

  <a href="<?= $base_url ?>pages/transactions.php?type=expense" class="nav-link-item <?= $active_page === 'expenses' ? 'active' : '' ?>">
    <span class="nav-icon"><i class="bi bi-graph-down-arrow"></i></span>
    Expenses
  </a>

  <div class="nav-section-label">Planning</div>

  <a href="<?= $base_url ?>pages/budgets.php" class="nav-link-item <?= $active_page === 'budgets' ? 'active' : '' ?>">
    <span class="nav-icon"><i class="bi bi-pie-chart-fill"></i></span>
    Budgets
  </a>

  <a href="<?= $base_url ?>pages/savings.php" class="nav-link-item <?= $active_page === 'savings' ? 'active' : '' ?>">
    <span class="nav-icon"><i class="bi bi-piggy-bank-fill"></i></span>
    Savings Goals
  </a>

  <!-- Footer -->
  <div style="position:absolute;bottom:0;left:0;right:0;padding:16px 20px;border-top:1px solid rgba(255,255,255,0.08)">
    <div style="font-size:11px;color:rgba(255,255,255,0.3);text-align:center;">
      <?= APP_NAME ?> v<?= APP_VERSION ?> · <?= date('Y') ?>
    </div>
  </div>

</nav>

<!-- MAIN CONTENT -->
<div class="main-content">

  <div class="topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
      </button>
      <span class="topbar-title"><?= sanitize($page_title) ?></span>
    </div>

    <div class="d-flex align-items-center gap-3">
      <span class="text-muted" style="font-size:13px;">
        <i class="bi bi-calendar3 me-1"></i>
        <?= date('l, F j, Y') ?>
      </span>

      <!-- 🌙 THEME TOGGLE -->
      <button onclick="toggleTheme()" id="themeBtn" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-moon-fill" id="themeIcon"></i>
      </button>

      <a href="<?= $base_url ?>pages/transactions.php?action=add"
         class="btn-primary-custom d-none d-md-inline-block text-decoration-none">
        <i class="bi bi-plus-lg me-1"></i> Add Transaction
      </a>
    </div>
  </div>

  <!-- Flash Messages -->
  <?php if ($flash): ?>
  <div class="content-area pb-0">
    <div class="alert-custom alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?>-custom
                d-flex align-items-center justify-content-between">
      <span>
        <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>-fill me-2"></i>
        <?= sanitize($flash['message']) ?>
      </span>
      <button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-size:18px;opacity:0.6;">&times;</button>
    </div>
  </div>
  <?php endif; ?>

  <div class="content-area">

<!-- 🌙 DARK MODE SCRIPT -->
<script>
function toggleTheme() {
    document.body.classList.toggle("dark-mode");

    const icon = document.getElementById("themeIcon");

    if (document.body.classList.contains("dark-mode")) {
        localStorage.setItem("theme", "dark");
        icon.classList.remove("bi-moon-fill");
        icon.classList.add("bi-sun-fill");
    } else {
        localStorage.setItem("theme", "light");
        icon.classList.remove("bi-sun-fill");
        icon.classList.add("bi-moon-fill");
    }
}

// Load saved theme
window.onload = function () {
    const savedTheme = localStorage.getItem("theme");
    const icon = document.getElementById("themeIcon");

    if (savedTheme === "dark") {
        document.body.classList.add("dark-mode");
        icon.classList.remove("bi-moon-fill");
        icon.classList.add("bi-sun-fill");
    }
};
</script>
```
