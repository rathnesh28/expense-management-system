
<div class="d-flex justify-content-between align-items-center mb-4">
<h1 class="h3">Expenses</h1>
<a href="<?= url('expenses/create') ?>" class="btn btn-primary">Add Expense</a>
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
        <?php if (empty($expenses)): ?>
          <tr>
            <td colspan="5" class="text-center text-muted py-4">No expenses found.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($expenses as $expense): ?>
            <tr>
              <td><?= e($expense['title']) ?></td>
              <td><?= e($expense['category_name'] ?? '-') ?></td>
              <td>$<?= e(number_format((float)$expense['amount'], 2)) ?></td>
              <td><?= e($expense['expense_date']) ?></td>
              <td>
                <a href="<?= url('expenses/edit?id=' . (int)$expense['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                <form method="POST" action="<?= url('expenses/delete') ?>" class="d-inline" onsubmit="return confirm('Delete this expense?');">
                <?= csrf_field() ?>

                <input type="hidden" name="id" value="<?= (int)$expense['id'] ?>">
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
