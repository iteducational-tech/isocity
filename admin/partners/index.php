<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db       = getDB();
$partners = $db->query('SELECT * FROM partners ORDER BY sort_order ASC, id ASC')->fetchAll();

$pageTitle  = 'Partners';
$activeMenu = 'partners';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div><h1>Partners</h1><p><?= count($partners) ?> total</p></div>
  <a href="create.php" class="btn btn-primary">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    Add Partner
  </a>
</div>

<div class="card">
  <div class="table-wrap">
    <?php if ($partners): ?>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Logo</th>
          <th>Name</th>
          <th>Website</th>
          <th>Order</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($partners as $p): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><img src="<?= e(imgUrl($p['logo'])) ?>" class="img-thumb" alt="" style="object-fit:contain;background:#f9fafb"></td>
          <td><strong><?= e($p['name']) ?></strong></td>
          <td><?= $p['website'] ? '<a href="'.e($p['website']).'" target="_blank" style="color:#3b82f6;font-size:13px">'.e($p['website']).'</a>' : '—' ?></td>
          <td><?= (int)$p['sort_order'] ?></td>
          <td><?= $p['status'] ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>' ?></td>
          <td class="td-actions">
            <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-xs">Edit</a>
            <form method="POST" action="delete.php" style="display:inline">
              <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
              <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <button type="submit" class="btn btn-danger btn-xs"
                      data-confirm="Delete partner '<?= e(addslashes($p['name'])) ?>'?">Del</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php else: ?>
    <div class="empty-state">
      <p>No partners yet.</p>
      <span><a href="create.php">Add your first partner →</a></span>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
