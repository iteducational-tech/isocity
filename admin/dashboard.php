<?php
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/functions.php';
requireAdminLogin();

$db = getDB();
ensureProductRequestsTable($db);
ensureContactMessagesTable($db);

// Fetch stats
$stats = [
  'products'         => (int)$db->query('SELECT COUNT(*) FROM products')->fetchColumn(),
  'categories'       => (int)$db->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
  'pages'            => (int)$db->query('SELECT COUNT(*) FROM pages')->fetchColumn(),
  'partners'         => (int)$db->query('SELECT COUNT(*) FROM partners')->fetchColumn(),
  'product_requests' => (int)$db->query('SELECT COUNT(*) FROM product_requests')->fetchColumn(),
  'contact_messages' => (int)$db->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'")->fetchColumn(),
];

// Recent 5 products
$recentProducts = $db->query(
    'SELECT p.*, c.name_en AS cat_name FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     ORDER BY p.created_at DESC LIMIT 5'
)->fetchAll();

// Recent 5 categories
$recentCategories = $db->query(
    'SELECT *, (SELECT COUNT(*) FROM products WHERE category_id = categories.id) AS product_count
     FROM categories ORDER BY sort_order ASC LIMIT 5'
)->fetchAll();

$recentRequests = $db->query(
  'SELECT * FROM product_requests ORDER BY created_at DESC LIMIT 5'
)->fetchAll();

$pageTitle  = 'Dashboard';
$activeMenu = 'dashboard';
include __DIR__ . '/includes/admin_header.php';
?>

<!-- Stats Row -->
<div class="stats-row">
  <div class="stat-card">
    <div class="stat-icon-wrap blue">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20 7H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/><path d="M16 3H8a2 2 0 0 0-2 2v2h12V5a2 2 0 0 0-2-2z"/></svg>
    </div>
    <div>
      <div class="stat-num"><?= $stats['products'] ?></div>
      <div class="stat-lbl">Total Products</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-wrap green">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
    </div>
    <div>
      <div class="stat-num"><?= $stats['categories'] ?></div>
      <div class="stat-lbl">Categories</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-wrap orange">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
    </div>
    <div>
      <div class="stat-num"><?= $stats['pages'] ?></div>
      <div class="stat-lbl">Static Pages</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-wrap purple">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    </div>
    <div>
      <div class="stat-num"><?= $stats['partners'] ?></div>
      <div class="stat-lbl">Partners</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-wrap orange">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-9 5h16a2 2 0 002-2V7a2 2 0 00-2-2h-3.586a1 1 0 01-.707-.293l-1.414-1.414A1 1 0 0013.586 3h-3.172a1 1 0 00-.707.293L8.293 4.707A1 1 0 017.586 5H4a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    </div>
    <div>
      <div class="stat-num"><?= $stats['product_requests'] ?></div>
      <div class="stat-lbl">Product Requests</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-wrap blue">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    </div>
    <div>
      <div class="stat-num"><?= $stats['contact_messages'] ?></div>
      <div class="stat-lbl">New Messages</div>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div style="display:flex;gap:12px;margin-bottom:28px;flex-wrap:wrap;">
  <a href="products/create.php" class="btn btn-primary">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Add Product
  </a>
  <a href="categories/create.php" class="btn btn-success">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Add Category
  </a>
  <a href="partners/create.php" class="btn btn-secondary">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Add Partner
  </a>
  <a href="product-requests/index.php" class="btn btn-secondary">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-9 5h16a2 2 0 002-2V7a2 2 0 00-2-2h-3.586a1 1 0 01-.707-.293l-1.414-1.414A1 1 0 0013.586 3h-3.172a1 1 0 00-.707.293L8.293 4.707A1 1 0 017.586 5H4a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    View Requests
  </a>
  <a href="settings/index.php" class="btn btn-secondary">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33"/></svg>
    Site Settings
  </a>
</div>

<!-- Recent Products -->
<div class="card" style="margin-bottom:24px">
  <div class="card-header">
    <h3>Recent Products</h3>
    <a href="products/index.php" class="btn btn-secondary btn-sm">View All</a>
  </div>
  <div class="table-wrap">
    <?php if ($recentProducts): ?>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Image</th>
          <th>Name</th>
          <th>Category</th>
          <th>Model</th>
          <th>Price</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentProducts as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><img src="<?= e(imgUrl($p['main_image'])) ?>" class="img-thumb" alt=""></td>
          <td><strong><?= e($p['name_en']) ?></strong><br><small style="color:#9ca3af"><?= e($p['name_ar']) ?></small></td>
          <td><?= e($p['cat_name'] ?? '—') ?></td>
          <td><?= e($p['model'] ?? '—') ?></td>
          <td><?= $p['price'] ? 'JD ' . number_format($p['price'], 2) : '—' ?></td>
          <td>
            <?php if ($p['status']): ?>
              <span class="badge badge-success">Active</span>
            <?php else: ?>
              <span class="badge badge-danger">Inactive</span>
            <?php endif; ?>
            <?php if ($p['is_featured']): ?>
              <span class="badge badge-blue" style="margin-left:4px">Featured</span>
            <?php endif; ?>
          </td>
          <td class="td-actions">
            <a href="products/edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-xs">Edit</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state">
      <p>No products yet.</p>
      <span><a href="products/create.php">Add your first product →</a></span>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Recent Categories -->
<div class="card">
  <div class="card-header">
    <h3>Categories</h3>
    <a href="categories/index.php" class="btn btn-secondary btn-sm">Manage All</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name (EN)</th>
          <th>Name (AR)</th>
          <th>Slug</th>
          <th>Products</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentCategories as $c): ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td><strong><?= e($c['name_en']) ?></strong></td>
          <td><?= e($c['name_ar']) ?></td>
          <td><code style="font-size:12px;color:#6b7280"><?= e($c['slug']) ?></code></td>
          <td><?= $c['product_count'] ?></td>
          <td><?= $c['status'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>' ?></td>
          <td class="td-actions">
            <a href="categories/edit.php?id=<?= $c['id'] ?>" class="btn btn-warning btn-xs">Edit</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card" style="margin-top:24px">
  <div class="card-header">
    <h3>Recent Product Requests</h3>
    <a href="product-requests/index.php" class="btn btn-secondary btn-sm">View All</a>
  </div>
  <div class="table-wrap">
    <?php if ($recentRequests): ?>
    <table>
      <thead>
        <tr>
          <th>Requester</th>
          <th>Product</th>
          <th>Reference</th>
          <th>Quantity</th>
          <th>Status</th>
          <th>Created</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentRequests as $request): ?>
        <tr>
          <td><strong><?= e($request['full_name']) ?></strong><br><small style="color:#9ca3af"><?= e($request['email']) ?></small></td>
          <td><?= e($request['product_name']) ?></td>
          <td><code style="font-size:12px;color:#6b7280"><?= e($request['product_reference']) ?></code></td>
          <td><?= (int)$request['quantity'] ?></td>
          <td>
            <?php if ($request['status'] === 'new'): ?>
              <span class="badge badge-success">New</span>
            <?php elseif ($request['status'] === 'reviewed'): ?>
              <span class="badge badge-blue">Reviewed</span>
            <?php else: ?>
              <span class="badge badge-danger">Closed</span>
            <?php endif; ?>
          </td>
          <td style="font-size:12px;color:#6b7280"><?= date('d M Y H:i', strtotime($request['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state">
      <p>No product requests yet.</p>
      <span>Submitted requests from the detail pages will appear here.</span>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>
