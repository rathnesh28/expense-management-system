<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3">Edit Expense</h1>
  <a href="<?= url('expenses') ?>" class="btn btn-outline-secondary">Back</a>
</div>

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
    <form method="POST" action="<?= url('expenses/update') ?>">
    <?= csrf_field() ?>

      <input type="hidden" name="id" value="<?= (int)$expense['id'] ?>">

      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="<?= e($expense['title']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select" required>
          <?php foreach ($categories as $category): ?>
            <option value="<?= (int)$category['id'] ?>" <?= ((int)$expense['category_id'] === (int)$category['id']) ? 'selected' : '' ?>>
              <?= e($category['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Amount</label>
        <input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="<?= e($expense['amount']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="expense_date" class="form-control" value="<?= e($expense['expense_date']) ?>" required>
      </div>
      <button class="btn btn-primary">Update Expense</button>
    </form>
  </div>
</div>