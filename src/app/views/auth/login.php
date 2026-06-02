<div class="card shadow-sm border-0 auth-card">
  <div class="card-body p-4">
    <h1 class="h4 mb-3 text-center">Login</h1>

    <?php if (!empty($flash)): ?>
      <div class="alert alert-success"><?= e($flash) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="POST" action="<?= url('login') ?>">
    <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
    <p class="text-center mt-3 mb-0">
  Don't have an account? <a href="<?= url('register') ?>">Register</a>
</p>
  </div>
  
</div>
