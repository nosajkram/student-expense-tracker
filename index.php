<?php
/**
 * Student Expense Tracker
 * File: index.php (Dashboard)
 * Description: Overview with stats, charts, recent transactions, budget summary
 */

require_once 'includes/config.php';
require_once 'includes/transactions.php';
require_once 'includes/budgets.php';
require_once 'includes/savings.php';

$page_title  = 'Dashboard';
$active_page = 'dashboard';

// ── Fetch all dashboard data ────────────────────────────────
$summary      = transaction_get_summary();
$recent       = transaction_get_recent(7);
$current_month = (int)date('n');
$current_year  = (int)date('Y');
$budgets      = budget_get_by_month($current_month, $current_year);
$goals        = savings_get_all('active');
$budget_total = budget_total($current_month, $current_year);

// ── Monthly category breakdown for pie chart ────────────────
$pie_data  = transaction_monthly_by_category($current_month, $current_year);
$bar_data  = transaction_last_6_months();

// ── Budget alert: check if any category is over budget ──────
$over_budget = array_filter($budgets, fn($b) => $b['spent'] > $b['amount']);

// ── Build JSON for charts ────────────────────────────────────
$pie_labels = json_encode(array_column($pie_data, 'category'));
$pie_values = json_encode(array_column($pie_data, 'total'));

$bar_labels   = json_encode(array_column($bar_data, 'label'));
$bar_income   = json_encode(array_column($bar_data, 'income'));
$bar_expenses = json_encode(array_column($bar_data, 'expenses'));

require_once 'includes/header.php';
?>

<!-- ─── BUDGET ALERT ─────────────────────────────────────── -->
<?php if (!empty($over_budget)): ?>
<div class="budget-alert mb-4">
  <i class="bi bi-exclamation-triangle-fill fs-4"></i>
  <div>
    <strong>Budget Alert!</strong>
    You've exceeded your budget for:
    <?= implode(', ', array_map(fn($b) => '<strong>' . sanitize($b['category']) . '</strong>', $over_budget)) ?>
    this month.
  </div>
</div>
<?php endif; ?>

<!-- ─── STAT CARDS ──────────────────────────────────────── -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card stat-income">
      <div class="stat-card-icon"><i class="bi bi-arrow-down-circle-fill"></i></div>
      <div class="stat-card-value"><?= format_currency($summary['total_income']) ?></div>
      <div class="stat-card-label">Total Income</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card stat-expense">
      <div class="stat-card-icon"><i class="bi bi-arrow-up-circle-fill"></i></div>
      <div class="stat-card-value"><?= format_currency($summary['total_expenses']) ?></div>
      <div class="stat-card-label">Total Expenses</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card stat-balance">
      <div class="stat-card-icon"><i class="bi bi-wallet2"></i></div>
      <div class="stat-card-value"><?= format_currency($summary['balance']) ?></div>
      <div class="stat-card-label">Available Balance</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card stat-budget">
      <div class="stat-card-icon"><i class="bi bi-pie-chart-fill"></i></div>
      <div class="stat-card-value"><?= format_currency($budget_total) ?></div>
      <div class="stat-card-label">Monthly Budget</div>
    </div>
  </div>
</div>

<!-- ─── CHARTS ROW ──────────────────────────────────────── -->
<div class="row g-3 mb-4">
  <!-- Bar Chart: Income vs Expenses -->
  <div class="col-lg-7">
    <div class="data-card">
      <div class="data-card-header">
        <h6 class="data-card-title"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Income vs Expenses (6 Months)</h6>
      </div>
      <div class="data-card-body chart-container">
        <canvas id="barChart" height="200"></canvas>
      </div>
    </div>
  </div>

  <!-- Pie Chart: Expense Breakdown -->
  <div class="col-lg-5">
    <div class="data-card">
      <div class="data-card-header">
        <h6 class="data-card-title"><i class="bi bi-pie-chart-fill me-2 text-danger"></i>Expense Breakdown (This Month)</h6>
      </div>
      <div class="data-card-body chart-container">
        <?php if (empty($pie_data)): ?>
          <div class="empty-state">
            <div class="empty-state-icon">📊</div>
            <p>No expense data for this month yet.</p>
          </div>
        <?php else: ?>
          <canvas id="pieChart" height="200"></canvas>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- ─── RECENT TRANSACTIONS + BUDGET STATUS ─────────────── -->
<div class="row g-3 mb-4">
  <!-- Recent Transactions -->
  <div class="col-lg-7">
    <div class="data-card">
      <div class="data-card-header">
        <h6 class="data-card-title"><i class="bi bi-clock-history me-2"></i>Recent Transactions</h6>
        <a href="pages/transactions.php" class="btn-primary-custom text-decoration-none" style="padding:6px 14px;font-size:13px;">
          View All
        </a>
      </div>
      <div class="data-card-body p-0">
        <?php if (empty($recent)): ?>
          <div class="empty-state">
            <div class="empty-state-icon">💸</div>
            <p>No transactions yet. <a href="pages/transactions.php?action=add">Add one!</a></p>
          </div>
        <?php else: ?>
        <table class="table-custom">
          <thead>
            <tr>
              <th>Description</th>
              <th>Category</th>
              <th>Date</th>
              <th>Amount</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recent as $tx): ?>
            <tr>
              <td>
                <span class="badge-<?= $tx['type'] ?> me-2">
                  <?= $tx['type'] === 'income' ? '↓' : '↑' ?>
                </span>
                <?= sanitize($tx['description']) ?>
              </td>
              <td><span class="badge-category"><?= sanitize($tx['category']) ?></span></td>
              <td style="color:#6b7280;font-size:13px;"><?= date('M j', strtotime($tx['date'])) ?></td>
              <td class="amount-<?= $tx['type'] ?>">
                <?= $tx['type'] === 'income' ? '+' : '-' ?>
                <?= format_currency($tx['amount']) ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Budget Status -->
  <div class="col-lg-5">
    <div class="data-card">
      <div class="data-card-header">
        <h6 class="data-card-title"><i class="bi bi-speedometer2 me-2"></i>Budget Status — <?= date('F Y') ?></h6>
        <a href="pages/budgets.php" class="btn-edit-custom text-decoration-none" style="font-size:13px;">Manage</a>
      </div>
      <div class="data-card-body">
        <?php if (empty($budgets)): ?>
          <div class="empty-state">
            <div class="empty-state-icon">📋</div>
            <p>No budgets set. <a href="pages/budgets.php">Create one!</a></p>
          </div>
        <?php else: ?>
        <?php foreach ($budgets as $b):
          $pct     = $b['amount'] > 0 ? min(100, round(($b['spent'] / $b['amount']) * 100, 0)) : 0;
          $over    = $b['spent'] > $b['amount'];
          $color   = $over ? 'danger' : ($pct >= 75 ? 'warning' : ($pct >= 50 ? 'info' : 'success'));
        ?>
        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span style="font-size:13px;font-weight:600;"><?= sanitize($b['category']) ?></span>
            <span style="font-size:12px;color:#6b7280;">
              <?= format_currency($b['spent']) ?> / <?= format_currency($b['amount']) ?>
              <?php if ($over): ?>
                <span class="badge-expense ms-1">Over!</span>
              <?php endif; ?>
            </span>
          </div>
          <div class="progress-custom">
            <div class="progress-bar-custom bg-<?= $color ?>"
                 style="width:<?= $pct ?>%;"></div>
          </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- ─── SAVINGS GOALS PREVIEW ────────────────────────────── -->
<?php if (!empty($goals)): ?>
<div class="data-card mb-4">
  <div class="data-card-header">
    <h6 class="data-card-title"><i class="bi bi-piggy-bank-fill me-2 text-success"></i>Active Savings Goals</h6>
    <a href="pages/savings.php" class="btn-primary-custom text-decoration-none" style="padding:6px 14px;font-size:13px;">View All</a>
  </div>
  <div class="data-card-body">
    <div class="row g-3">
    <?php foreach (array_slice($goals, 0, 3) as $g):
      $pct   = savings_progress($g);
      $color = savings_color($pct);
      $days  = (int)ceil((strtotime($g['deadline']) - time()) / 86400);
    ?>
    <div class="col-md-4">
      <div class="goal-card">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <strong style="font-size:14px;"><?= sanitize($g['title']) ?></strong>
          <span class="goal-status-badge status-<?= $g['status'] ?>"><?= $g['status'] ?></span>
        </div>
        <div class="d-flex justify-content-between mb-2" style="font-size:13px;color:#6b7280;">
          <span><?= format_currency($g['saved_amount']) ?> saved</span>
          <span>Goal: <?= format_currency($g['target_amount']) ?></span>
        </div>
        <div class="progress-custom mb-2">
          <div class="progress-bar-custom bg-<?= $color ?>" style="width:<?= $pct ?>%;"></div>
        </div>
        <div class="d-flex justify-content-between" style="font-size:12px;color:#9ca3af;">
          <span><?= $pct ?>% complete</span>
          <span><?= $days > 0 ? $days . ' days left' : 'Past deadline' ?></span>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ─── Chart JS ─────────────────────────────────────────── -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  // ── Bar Chart ──────────────────────────────
  const barCtx = document.getElementById('barChart');
  if (barCtx) {
    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: <?= $bar_labels ?>,
        datasets: [
          {
            label: 'Income',
            data: <?= $bar_income ?>,
            backgroundColor: 'rgba(45,198,83,0.7)',
            borderColor:     'rgba(45,198,83,1)',
            borderWidth: 1.5,
            borderRadius: 6,
          },
          {
            label: 'Expenses',
            data: <?= $bar_expenses ?>,
            backgroundColor: 'rgba(230,57,70,0.7)',
            borderColor:     'rgba(230,57,70,1)',
            borderWidth: 1.5,
            borderRadius: 6,
          }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'top', labels: { font: { family: 'Inter', size: 12 } } },
          tooltip: {
            callbacks: {
              label: ctx => ' ₱' + ctx.parsed.y.toLocaleString('en-PH', {minimumFractionDigits:2})
            }
          }
        },
        scales: {
          x: { grid: { display: false }, ticks: { font: { family: 'Inter', size: 11 } } },
          y: {
            grid: { color: '#f0f2f5' },
            ticks: {
              font: { family: 'Inter', size: 11 },
              callback: v => '₱' + v.toLocaleString()
            }
          }
        }
      }
    });
  }

  // ── Pie Chart ──────────────────────────────
  const pieCtx = document.getElementById('pieChart');
  if (pieCtx) {
    const labels = <?= $pie_labels ?>;
    const values = <?= $pie_values ?>;
    if (labels.length > 0) {
      const palette = ['#4361ee','#e63946','#f4a261','#2dc653','#4cc9f0','#7209b7','#f72585','#3a0ca3'];
      new Chart(pieCtx, {
        type: 'doughnut',
        data: {
          labels,
          datasets: [{
            data: values,
            backgroundColor: palette.slice(0, labels.length),
            borderWidth: 2,
            borderColor: '#fff',
          }]
        },
        options: {
          responsive: true,
          cutout: '62%',
          plugins: {
            legend: { position: 'bottom', labels: { font: { family: 'Inter', size: 11 }, padding: 12 } },
            tooltip: {
              callbacks: {
                label: ctx => ' ₱' + ctx.parsed.toLocaleString('en-PH', {minimumFractionDigits:2})
              }
            }
          }
        }
      });
    }
  }
});
</script>

<?php require_once 'includes/footer.php'; ?>