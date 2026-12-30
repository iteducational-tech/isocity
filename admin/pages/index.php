<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db    = getDB();
$pages = $db->query('SELECT * FROM pages ORDER BY id ASC')->fetchAll();

$pageTitle  = 'Pages';
$activeMenu = 'pages';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div><h1>Pages</h1><p>Manage static page content</p></div>
</div>

<div class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Page Slug</th>
          <th>Title (EN)</th>
          <th>Title (AR)</th>
          <th>Status</th>
          <th>Last Updated</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pages as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><code style="font-size:12px;color:#6b7280"><?= e($p['slug']) ?></code></td>
          <td><?= e($p['title_en']) ?></td>
          <td style="direction:rtl"><?= e($p['title_ar']) ?></td>
          <td><?= $p['status'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Draft</span>' ?></td>
          <td style="font-size:12px;color:#9ca3af"><?= date('d M Y', strtotime($p['updated_at'])) ?></td>
          <td>
            <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-xs">Edit</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
