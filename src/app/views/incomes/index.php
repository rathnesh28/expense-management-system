<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3">Income</h1>
  <a href="<?= url('incomes/create') ?>" class="btn btn-success">Add Income</a>
</div>

<?php if (!empty($flash)): ?>
  <div class="alert alert-success"><?= e($flash) ?></div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table mb-0">
      <thead>
        <tr>
          <th>Title</th>
          <th>Category</th>
          <th>Amount</th>
          <th>Date</th>
          <th width="140">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($incomes)): ?>
          <tr>
            <td colspan="5" class="text-center text-muted py-4">No income found.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($incomes as $income): ?>
            <tr>
              <td><?= e($income['title']) ?></td>
              <td><?= e($income['category_name'] ?? '-') ?></td>
              <td class="text-success">$<?= e(number_format((float)$income['amount'], 2)) ?></td>
              <td><?= e($income['income_date']) ?></td>
              <td>
                <a href="<?= url('incomes/edit?id=' . (int)$income['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="POST" action="<?= url('incomes/delete') ?>" class="d-inline" onsubmit="return confirm('Delete this income?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int)$income['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>