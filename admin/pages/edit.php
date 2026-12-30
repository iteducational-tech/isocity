<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$page = $db->prepare('SELECT * FROM pages WHERE id = ?');
$page->execute([$id]);
$page = $page->fetch();
if (!$page) { header('Location: index.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token.';
    } else {
        $title_en   = cleanInput($_POST['title_en']   ?? '');
        $title_ar   = cleanInput($_POST['title_ar']   ?? '');
        $content_en = cleanInput($_POST['content_en'] ?? '');
        $content_ar = cleanInput($_POST['content_ar'] ?? '');
        $meta_desc  = cleanInput($_POST['meta_description'] ?? '');
        $status     = isset($_POST['status']) ? 1 : 0;

        if (empty($title_en)) $errors[] = 'Page title (EN) is required.';

        if (empty($errors)) {
            $db->prepare(
                'UPDATE pages SET title_en=?, title_ar=?, content_en=?, content_ar=?,
                 meta_description=?, status=?, updated_at=NOW() WHERE id=?'
            )->execute([$title_en, $title_ar, $content_en, $content_ar, $meta_desc, $status, $id]);

            flashSuccess('Page updated successfully.');
            header('Location: index.php');
            exit;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $errors) {
    foreach ($_POST as $k => $v) $page[$k] = $v;
}

$pageTitle  = 'Edit Page';
$activeMenu = 'pages';
$breadcrumb = 'Pages / Edit';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div><h1>Edit Page</h1><p>Slug: <code><?= e($page['slug']) ?></code></p></div>
  <a href="index.php" class="btn btn-secondary">← Back</a>
</div>

<?php if ($errors): ?>
<div class="alert alert-error">
  <ul style="padding-left:18px;margin:0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<form method="POST">
  <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
  <div class="form-wrap">
    <div class="form-section">
      <div class="form-section-head"><h3>Page Content</h3></div>
      <div class="form-section-body">
        <div class="form-grid">
          <div class="form-group">
            <label>Title (English)<span class="req">*</span></label>
            <input type="text" name="title_en" class="form-control" value="<?= e($page['title_en']) ?>" required>
          </div>
          <div class="form-group">
            <label>Title (Arabic)</label>
            <input type="text" name="title_ar" class="form-control" dir="rtl" value="<?= e($page['title_ar']) ?>">
          </div>
          <div class="form-group form-full">
            <label>Content (English)</label>
            <textarea name="content_en" class="form-control" rows="8"><?= e($page['content_en']) ?></textarea>
          </div>
          <div class="form-group form-full">
            <label>Content (Arabic)</label>
            <textarea name="content_ar" class="form-control" rows="8" dir="rtl"><?= e($page['content_ar']) ?></textarea>
          </div>
          <div class="form-group form-full">
            <label>Meta Description (SEO)</label>
            <textarea name="meta_description" class="form-control" rows="2"><?= e($page['meta_description']) ?></textarea>
          </div>
          <div class="form-group">
            <label class="form-check">
              <input type="checkbox" name="status" value="1" <?= $page['status'] ? 'checked' : '' ?>>
              <span>Active / Published</span>
            </label>
          </div>
        </div>
      </div>
    </div>
    <div style="display:flex;gap:12px">
      <button type="submit" class="btn btn-primary">Update Page</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
