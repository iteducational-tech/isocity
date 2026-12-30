<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db     = getDB();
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

        // Validate URL if provided
        if ($website && !filter_var($website, FILTER_VALIDATE_URL)) {
            $errors[] = 'Website must be a valid URL (e.g. https://example.com).';
        }

        $logo = null;
        if (!empty($_FILES['logo']['name'])) {
            $result = uploadImage($_FILES['logo'], 'partners', 3);
            if ($result === false) {
                $errors[] = 'Logo upload failed. Use JPG/PNG/WebP under 3 MB.';
            } else {
                $logo = $result;
            }
        }

        if (empty($errors)) {
            $db->prepare(
                'INSERT INTO partners (name, logo, website, sort_order, status) VALUES (?,?,?,?,?)'
            )->execute([$name, $logo, $website ?: null, $sort, $status]);

            flashSuccess('Partner added successfully.');
            header('Location: index.php');
            exit;
        }
    }
}

$pageTitle  = 'Add Partner';
$activeMenu = 'partners';
$breadcrumb = 'Partners / Add New';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div><h1>Add Partner</h1></div>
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
            <input type="text" name="name" class="form-control" value="<?= e($_POST['name'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label>Website URL</label>
            <input type="url" name="website" class="form-control"
                   value="<?= e($_POST['website'] ?? '') ?>" placeholder="https://example.com">
          </div>
          <div class="form-group">
            <label>Logo</label>
            <input type="file" name="logo" class="form-control" accept="image/jpeg,image/png,image/webp"
                   data-preview="logo-preview">
            <span class="form-hint">PNG with transparency recommended, max 3 MB</span>
            <img id="logo-preview" src="" style="display:none;margin-top:10px;height:60px;object-fit:contain;border-radius:4px">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control"
                   value="<?= (int)($_POST['sort_order'] ?? 0) ?>" min="0">
          </div>
          <div class="form-group" style="padding-top:20px">
            <label class="form-check">
              <input type="checkbox" name="status" value="1" <?= ($_POST['status'] ?? '1') ? 'checked' : '' ?>>
              <span>Active (show on site)</span>
            </label>
          </div>
        </div>
      </div>
    </div>
    <div style="display:flex;gap:12px">
      <button type="submit" class="btn btn-primary">Save Partner</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
