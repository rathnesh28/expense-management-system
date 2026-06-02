<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3">Categories</h1>
</div>

<?php if (!empty($flash)): ?>
  <div class="alert alert-success"><?= e($flash) ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h5 mb-3">Add Category</h2>
        <form method="POST" action="<?= url('categories') ?>">
        <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input
              type="text"
              name="name"
              class="form-control"
              value="<?= e($old['name'] ?? '') ?>"
              placeholder="e.g. Food, Transport"
              required
            >
          </div>
          <button class="btn btn-primary w-100">Add Category</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="table-responsive">
        <table class="table mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Created</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($categories)): ?>
              <tr>
                <td colspan="3" class="text-center text-muted py-4">No categories found.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($categories as $category): ?>
                <tr>
                  <td><?= e($category['id']) ?></td>
                  <td><?= e($category['name']) ?></td>
                  <td><?= e($category['created_at']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>