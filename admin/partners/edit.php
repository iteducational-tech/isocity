<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$partner = $db->prepare('SELECT * FROM partners WHERE id = ?');
$partner->execute([$id]);
$partner = $partner->fetch();
if (!$partner) { header('Location: index.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token.';
    } else {
        $name    = cleanInput($_POST['name']    ?? '');
        $website = cleanInput($_POST['website'] ?? '');
        $sort    = (int)($_POST['sort_order']   ?? 0);
        $status  = isset($_POST['status']) ? 1 : 0;

        if (empty($name)) $errors[] = 'Partner name is required.';
        if ($website && !filter_var($website, FILTER_VALIDATE_URL)) {
            $errors[] = 'Website must be a valid URL.';
        }

        $logo = $partner['logo'];
        if (!empty($_FILES['logo']['name'])) {
            $result = uploadImage($_FILES['logo'], 'partners', 3);
            if ($result === false) {
                $errors[] = 'Logo upload failed.';
            } else {
                if ($logo) deleteUploadedImage($logo);
                $logo = $result;
            }
        }

        if (empty($errors)) {
            $db->prepare(
                'UPDATE partners SET name=?, logo=?, website=?, sort_order=?, status=? WHERE id=?'
            )->execute([$name, $logo, $website ?: null, $sort, $status, $id]);

            flashSuccess('Partner updated successfully.');
            header('Location: index.php');
            exit;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $errors) {
    foreach ($_POST as $k => $v) $partner[$k] = $v;
}

$pageTitle  = 'Edit Partner';
$activeMenu = 'partners';
$breadcrumb = 'Partners / Edit';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div><h1>Edit Partner</h1><p>ID #<?= $id ?></p></div>
  <a href="index.php" class="btn btn-secondary">← Back</a>
</div>

<?php if ($errors): ?>
<div class="alert alert-error">
  <ul style="padding-left:18px;margin:0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
  <div class="form-wrap">
    <div class="form-section">
      <div class="form-section-head"><h3>Partner Details</h3></div>
      <div class="form-section-body">
        <div class="form-grid">
          <div class="form-group">
            <label>Partner Name<span class="req">*</span></label>
            <input type="text" name="name" class="form-control" value="<?= e($partner['name']) ?>" required>
          </div>
          <div class="form-group">
            <label>Website URL</label>
            <input type="url" name="website" class="form-control"
                   value="<?= e($partner['website']) ?>" placeholder="https://example.com">
          </div>
          <div class="form-group">
            <label>Logo</label>
            <?php if ($partner['logo']): ?>
            <img src="<?= e(imgUrl($partner['logo'])) ?>" id="logo-preview"
                 style="height:60px;object-fit:contain;border-radius:4px;margin-bottom:8px;display:block;background:#f9fafb;padding:4px">
            <?php else: ?>
            <img id="logo-preview" src="" style="display:none;height:60px;object-fit:contain;border-radius:4px;margin-bottom:8px">
            <?php endif; ?>
            <input type="file" name="logo" class="form-control" accept="image/jpeg,image/png,image/webp"
                   data-preview="logo-preview">
            <span class="form-hint">Leave empty to keep current logo</span>
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="<?= (int)$partner['sort_order'] ?>" min="0">
          </div>
          <div class="form-group" style="padding-top:20px">
            <label class="form-check">
              <input type="checkbox" name="status" value="1" <?= $partner['status'] ? 'checked' : '' ?>>
              <span>Active (show on site)</span>
            </label>
          </div>
        </div>
      </div>
    </div>
    <div style="display:flex;gap:12px">
      <button type="submit" class="btn btn-primary">Update Partner</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
