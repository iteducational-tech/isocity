<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db = getDB();
ensureProductRequestsTable($db);

$search = cleanInput($_GET['search'] ?? '');
$status = cleanInput($_GET['status'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$where = '1=1';
$params = [];

if ($search !== '') {
    $where .= ' AND (full_name LIKE ? OR email LIKE ? OR product_name LIKE ? OR product_reference LIKE ?)';
    $like = "%{$search}%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if (in_array($status, ['new', 'reviewed', 'closed'], true)) {
    $where .= ' AND status = ?';
    $params[] = $status;
}

$countStmt = $db->prepare("SELECT COUNT(*) FROM product_requests WHERE {$where}");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));

$stmt = $db->prepare(
    "SELECT * FROM product_requests
     WHERE {$where}
     ORDER BY created_at DESC, id DESC
     LIMIT {$perPage} OFFSET {$offset}"
);
$stmt->execute($params);
$requests = $stmt->fetchAll();

$summary = [
    'new' => (int)$db->query("SELECT COUNT(*) FROM product_requests WHERE status = 'new'")->fetchColumn(),
    'reviewed' => (int)$db->query("SELECT COUNT(*) FROM product_requests WHERE status = 'reviewed'")->fetchColumn(),
    'closed' => (int)$db->query("SELECT COUNT(*) FROM product_requests WHERE status = 'closed'")->fetchColumn(),
];

$pageTitle = 'Product Requests';
$activeMenu = 'product-requests';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div>
    <h1>Product Requests</h1>
    <p><?= $total ?> request<?= $total !== 1 ? 's' : '' ?> stored from the site forms</p>
  </div>
</div>

<div class="stats-row" style="grid-template-columns:repeat(3,1fr)">
  <div class="stat-card">
    <div class="stat-icon-wrap green">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    </div>
    <div>
      <div class="stat-num"><?= $summary['new'] ?></div>
      <div class="stat-lbl">New</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-wrap blue">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg>
    </div>
    <div>
      <div class="stat-num"><?= $summary['reviewed'] ?></div>
      <div class="stat-lbl">Reviewed</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-wrap orange">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </div>
    <div>
      <div class="stat-num"><?= $summary['closed'] ?></div>
      <div class="stat-lbl">Closed</div>
    </div>
  </div>
</div>

<div class="card" style="margin-bottom:20px">
  <div class="card-body" style="padding:16px 24px">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center">
      <input type="text" name="search" class="form-control" placeholder="Search requester, email, product, reference..."
             value="<?= e($search) ?>" style="max-width:320px">
      <select name="status" class="form-control" style="max-width:180px">
        <option value="">All Statuses</option>
        <option value="new" <?= $status === 'new' ? 'selected' : '' ?>>New</option>
        <option value="reviewed" <?= $status === 'reviewed' ? 'selected' : '' ?>>Reviewed</option>
        <option value="closed" <?= $status === 'closed' ? 'selected' : '' ?>>Closed</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Filter</button>
      <?php if ($search !== '' || $status !== ''): ?>
      <a href="index.php" class="btn btn-secondary btn-sm">Clear</a>
      <?php endif; ?>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-wrap">
    <?php if ($requests): ?>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Requester</th>
          <th>Contact</th>
          <th>Product</th>
          <th>Category</th>
          <th>Reference</th>
          <th>Qty</th>
          <th>Message</th>
          <th>Status</th>
          <th>Created</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($requests as $request): ?>
        <tr>
          <td><?= (int)$request['id'] ?></td>
          <td><strong><?= e($request['full_name']) ?></strong><br><small style="color:#9ca3af"><?= e($request['organization'] ?: '—') ?></small></td>
          <td>
            <div><?= e($request['email']) ?></div>
            <small style="color:#9ca3af"><?= e($request['phone'] ?: '—') ?></small>
          </td>
          <td><?= e($request['product_name']) ?></td>
          <td><?= e($request['product_category'] ?: '—') ?></td>
          <td><code style="font-size:12px;color:#6b7280"><?= e($request['product_reference']) ?></code></td>
          <td><?= (int)$request['quantity'] ?></td>
          <td style="min-width:260px;line-height:1.6"><?= nl2br(e($request['message'])) ?></td>
          <td>
            <?php if ($request['status'] === 'new'): ?>
              <span class="badge badge-success">New</span>
            <?php elseif ($request['status'] === 'reviewed'): ?>
              <span class="badge badge-blue">Reviewed</span>
            <?php else: ?>
              <span class="badge badge-danger">Closed</span>
            <?php endif; ?>
          </td>
          <td style="white-space:nowrap;font-size:12px;color:#6b7280"><?= date('d M Y H:i', strtotime($request['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state">
      <p>No product requests found.</p>
      <span>Requests submitted from the product detail forms will appear in this table.</span>
    </div>
    <?php endif; ?>
  </div>

  <?php if ($pages > 1): ?>
  <div style="padding:16px 24px;border-top:1px solid #f3f4f6;display:flex;gap:6px;align-items:center;flex-wrap:wrap">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>"
       class="btn btn-sm <?= $i === $page ? 'btn-primary' : 'btn-secondary' ?>"
       style="min-width:36px;justify-content:center"><?= $i ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>