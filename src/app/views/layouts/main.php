<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($title ?? 'App') ?> - <?= e(config('app.name', 'Expense Management System')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/public/assets/css/app.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="<?= url('dashboard') ?>">ExpenseMS</a>
    <div class="navbar-nav ms-auto">
      <a class="nav-link" href="<?= url('dashboard') ?>">Dashboard</a>
      <a class="nav-link" href="<?= url('expenses') ?>">Expenses</a>
      <a class="nav-link" href="<?= url('incomes') ?>">Income</a>
      <a class="nav-link" href="<?= url('categories') ?>">Categories</a>
      <form method="POST" action="<?= url('logout') ?>" class="d-inline">
  <?= csrf_field() ?>
  <button type="submit" class="nav-link">Logout</button>
</form>
    </div>
  </div>
</nav>
<main class="container py-4">
  <?= $content ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
