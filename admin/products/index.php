<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db = getDB();

// Search / filter
$search   = cleanInput($_GET['search'] ?? '');
$catFilter = (int)($_GET['cat'] ?? 0);
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 15;
$offset   = ($page - 1) * $perPage;

$where  = '1=1';
$params = [];
if ($search) {
    $where   .= ' AND (p.name_en LIKE ? OR p.name_ar LIKE ? OR p.model LIKE ?)';
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}
if ($catFilter) {
    $where   .= ' AND p.category_id = ?';
    $params[] = $catFilter;
}

$total = (int)$db->prepare("SELECT COUNT(*) FROM products p WHERE {$where}")->execute($params) ? 0 : 0;
$countStmt = $db->prepare("SELECT COUNT(*) FROM products p WHERE {$where}");
$countStmt->execute($params);
$total    = (int)$countStmt->fetchColumn();
$pages    = max(1, ceil($total / $perPage));

$stmt = $db->prepare(
    "SELECT p.*, c.name_en AS cat_name FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE {$where}
     ORDER BY p.sort_order ASC, p.id DESC
     LIMIT {$perPage} OFFSET {$offset}"
);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = $db->query('SELECT id, name_en FROM categories ORDER BY name_en')->fetchAll();

$pageTitle  = 'Products';
$activeMenu = 'products';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div>
    <h1>Products</h1>
    <p><?= $total ?> product<?= $total !== 1 ? 's' : '' ?> total</p>
  </div>
  <a href="create.php" class="btn btn-primary">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Add Product
  </a>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px">
  <div class="card-body" style="padding:16px 24px">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center">
      <input type="text" name="search" class="form-control" placeholder="Search name, model…"
             value="<?= e($search) ?>" style="max-width:260px">
      <select name="cat" class="form-control" style="max-width:200px">
        <option value="">All Categories</option>
        <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $catFilter === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name_en']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Filter</button>
      <?php if ($search || $catFilter): ?>
      <a href="index.php" class="btn btn-secondary btn-sm">Clear</a>
      <?php endif; ?>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <?php if ($products): ?>
    <table>
      <thead>
        <tr>
          <th style="width:50px">#</th>
          <th style="width:75px">Image</th>
          <th>Name</th>
          <th>Category</th>
          <th>Model</th>
          <th>Price</th>
          <th>Order</th>
          <th>Status</th>
          <th style="width:120px">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><img src="<?= e(imgUrl($p['main_image'])) ?>" class="img-thumb" alt=""></td>
          <td>
            <strong><?= e($p['name_en']) ?></strong><br>
            <small style="color:#9ca3af;direction:rtl"><?= e($p['name_ar']) ?></small>
          </td>
          <td><?= e($p['cat_name'] ?? '—') ?></td>
          <td><?= e($p['model'] ?? '—') ?></td>
          <td><?= $p['price'] ? 'JD ' . number_format($p['price'], 2) : '—' ?></td>
          <td><?= (int)$p['sort_order'] ?></td>
          <td>
            <?= $p['status'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>' ?>
            <?php if ($p['is_featured']): ?>
            <span class="badge badge-blue" style="margin-left:4px">Featured</span>
            <?php endif; ?>
          </td>
          <td class="td-actions">
            <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-xs">Edit</a>
            <form method="POST" action="delete.php" style="display:inline">
              <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
              <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <button type="submit" class="btn btn-danger btn-xs"
                      data-confirm="Delete '<?= e(addslashes($p['name_en'])) ?>'? This cannot be undone.">Del</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M20 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/></svg>
      <p>No products found.</p>
      <span><a href="create.php">Add your first product →</a></span>
    </div>
    <?php endif; ?>
  </div>

  <?php if ($pages > 1): ?>
  <div style="padding:16px 24px;border-top:1px solid #f3f4f6;display:flex;gap:6px;align-items:center;flex-wrap:wrap">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&cat=<?= $catFilter ?>"
       class="btn btn-sm <?= $i === $page ? 'btn-primary' : 'btn-secondary' ?>"
       style="min-width:36px;justify-content:center"><?= $i ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
