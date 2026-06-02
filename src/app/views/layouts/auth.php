<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($title ?? 'Auth') ?> - <?= e(config('app.name', 'Expense Management System')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/public/assets/css/app.css" rel="stylesheet">
</head>
<body class="auth-body">
  <div class="auth-wrap">
    <?= $content ?>
  </div>
</body>
</html>
