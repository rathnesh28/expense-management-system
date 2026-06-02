<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3">Edit Income</h1>
  <a href="<?= url('incomes') ?>" class="btn btn-outline-secondary">Back</a>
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
    <form method="POST" action="<?= url('incomes/update') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int)$income['id'] ?>">

      <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="<?= e($income['title']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select" required>
          <?php foreach ($categories as $category): ?>
            <option value="<?= (int)$category['id'] ?>" <?= ((int)$income['category_id'] === (int)$category['id']) ? 'selected' : '' ?>>
              <?= e($category['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Amount</label>
        <input type="number" step="0.01" min="0.01" name="amount" class="form-control" value="<?= e($income['amount']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Date</label>
        <input type="date" name="income_date" class="form-control" value="<?= e($income['income_date']) ?>" required>
      </div>
      <button class="btn btn-success">Update Income</button>
    </form>
  </div>
</div>