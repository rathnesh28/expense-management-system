<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Dashboard</h1>
  <span class="text-muted">Welcome, <?= e($user['name'] ?? 'User') ?></span>
</div>

<!-- Stat cards -->
<div class="row g-3 mb-4">
  <div class="col-md-6 col-lg-3">
    <div class="card shadow-sm border-0 stat-card">
      <div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon bg-success-subtle text-success">
          <i class="bi bi-cash-coin"></i>
        </div>
        <div>
          <h6 class="text-muted mb-1">Total Income</h6>
          <h4 class="mb-0 text-success">$<?= e(number_format($totalIncome, 2)) ?></h4>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card shadow-sm border-0 stat-card">
      <div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon bg-danger-subtle text-danger">
          <i class="bi bi-wallet2"></i>
        </div>
        <div>
          <h6 class="text-muted mb-1">Total Expenses</h6>
          <h4 class="mb-0 text-danger">$<?= e(number_format($totalExpenses, 2)) ?></h4>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card shadow-sm border-0 stat-card">
      <div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon bg-primary-subtle text-primary">
          <i class="bi bi-piggy-bank"></i>
        </div>
        <div>
          <h6 class="text-muted mb-1">Net Balance</h6>
          <h4 class="mb-0 <?= $balance >= 0 ? 'text-success' : 'text-danger' ?>">
            $<?= e(number_format($balance, 2)) ?>
          </h4>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="card shadow-sm border-0 stat-card">
      <div class="card-body d-flex align-items-center gap-3">
        <div class="stat-icon bg-warning-subtle text-warning">
          <i class="bi bi-tags"></i>
        </div>
        <div>
          <h6 class="text-muted mb-1">Categories</h6>
          <h4 class="mb-0"><?= e($categoryCount) ?></h4>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- This month -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h6 class="text-muted mb-1">Income this month</h6>
        <h4 class="mb-0 text-success">$<?= e(number_format($monthIncome, 2)) ?></h4>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h6 class="text-muted mb-1">Expenses this month</h6>
        <h4 class="mb-0 text-danger">$<?= e(number_format($monthExpenses, 2)) ?></h4>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm border-0">
      <div class="card-body">
        <h6 class="text-muted mb-1">Balance this month</h6>
        <h4 class="mb-0 <?= $monthBalance >= 0 ? 'text-success' : 'text-danger' ?>">
          $<?= e(number_format($monthBalance, 2)) ?>
        </h4>
      </div>
    </div>
  </div>
</div>

<!-- Charts -->
<div class="row g-3">
  <div class="col-lg-8">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-body">
        <h5 class="card-title mb-3"><i class="bi bi-bar-chart-line me-2"></i>Monthly Spending</h5>
        <?php if (empty($monthValues)): ?>
          <p class="text-muted mb-0">No expense data yet for the chart.</p>
        <?php else: ?>
          <canvas id="monthlyBarChart" height="120"></canvas>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card shadow-sm border-0 h-100">
      <div class="card-body">
        <h5 class="card-title mb-3"><i class="bi bi-pie-chart me-2"></i>By Category</h5>
        <?php if (empty($categoryValues)): ?>
          <p class="text-muted mb-0">Add expenses with categories to see the pie chart.</p>
        <?php else: ?>
          <canvas id="categoryPieChart"></canvas>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($monthValues) || !empty($categoryValues)): ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const monthLabels = <?= json_encode($monthLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const monthValues = <?= json_encode($monthValues) ?>;
const categoryLabels = <?= json_encode($categoryLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const categoryValues = <?= json_encode($categoryValues) ?>;

const colors = ['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1','#fd7e14','#20c997','#0dcaf0'];

<?php if (!empty($monthValues)): ?>
new Chart(document.getElementById('monthlyBarChart'), {
  type: 'bar',
  data: {
    labels: monthLabels,
    datasets: [{
      label: 'Spent ($)',
      data: monthValues,
      backgroundColor: '#0d6efd',
      borderRadius: 6
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true } }
  }
});
<?php endif; ?>

<?php if (!empty($categoryValues)): ?>
new Chart(document.getElementById('categoryPieChart'), {
  type: 'pie',
  data: {
    labels: categoryLabels,
    datasets: [{
      data: categoryValues,
      backgroundColor: colors
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { position: 'bottom' } }
  }
});
<?php endif; ?>
</script>
<?php endif; ?>