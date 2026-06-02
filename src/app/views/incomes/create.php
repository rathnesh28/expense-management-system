<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3">Add Income</h1>
  <a href="<?= url('incomes') ?>" class="btn btn-outline-secondary">Back</a>
</div>

<?php if (empty($categories)): ?>
  <div class="alert alert-warning">
    You need at least one category first (e.g. Salary, Freelance).
    <a href="<?= url('categories') ?>">Add category</a>
  </div>
<?php else: ?>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $error): ?>
          <li><?= e($error) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <div class="card shadow-sm">
    <div class="card-body">
      <form method="POST" action="<?= url('incomes') ?>">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Title</label>
          <input type="text" name="title" class="form-control" value="<?= e($old['title'] ?? '') ?>" placeholder="e.g. Salary" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Category</label>
          <select name="category_id" class="form-select" required>
            <option value="">Select category</option>
            <?php foreach ($categories as $category): ?>
              <option value="<?= (int)$category['id'] ?>" <?= ((int)($old['category_id'] ?? 0) === (int)$category['id']) ? 'selected' : '' ?>>
                <?= e($category['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Amount</label>
          <input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="<?= e($old['amount'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Date</label>
          <input type="date" name="income_date" class="form-control" value="<?= e($old['income_date'] ?? date('Y-m-d')) ?>" required>
        </div>
        <button class="btn btn-success">Save Income</button>
      </form>
    </div>
  </div>

<?php endif; ?>