<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db = getDB();

$stmt = $db->query(
    'SELECT c.*, (SELECT COUNT(*) FROM products WHERE category_id = c.id) AS product_count
     FROM categories c ORDER BY c.sort_order ASC, c.id ASC'
);
$categories = $stmt->fetchAll();

$pageTitle  = 'Categories';
$activeMenu = 'categories';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div><h1>Categories</h1><p><?= count($categories) ?> total</p></div>
  <a href="create.php" class="btn btn-primary">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Add Category
  </a>
</div>

<div class="card">
  <div class="table-wrap">
    <?php if ($categories): ?>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Image</th>
          <th>Name (EN)</th>
          <th>Name (AR)</th>
          <th>Slug</th>
          <th>Products</th>
          <th>Order</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $c): ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td><img src="<?= e(imgUrl($c['image'])) ?>" class="img-thumb" alt=""></td>
          <td><strong><?= e($c['name_en']) ?></strong></td>
          <td style="direction:rtl"><?= e($c['name_ar']) ?></td>
          <td><code style="font-size:12px;color:#6b7280"><?= e($c['slug']) ?></code></td>
          <td><?= $c['product_count'] ?></td>
          <td><?= (int)$c['sort_order'] ?></td>
          <td><?= $c['status'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>' ?></td>
          <td class="td-actions">
            <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-xs">Edit</a>
            <form method="POST" action="delete.php" style="display:inline">
              <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
              <input type="hidden" name="id" value="<?= $c['id'] ?>">
              <button type="submit" class="btn btn-danger btn-xs"
                      data-confirm="Delete category '<?= e(addslashes($c['name_en'])) ?>'?\nProducts in this category will become uncategorised.">Del</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state">
      <p>No categories yet.</p>
      <span><a href="create.php">Add your first category →</a></span>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
