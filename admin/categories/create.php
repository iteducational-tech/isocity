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
        $name_en = cleanInput($_POST['name_en'] ?? '');
        $name_ar = cleanInput($_POST['name_ar'] ?? '');
        $slug    = cleanInput($_POST['slug']    ?? '');
        $desc_en = cleanInput($_POST['description_en'] ?? '');
        $desc_ar = cleanInput($_POST['description_ar'] ?? '');
        $sort    = (int)($_POST['sort_order'] ?? 0);
        $status  = isset($_POST['status']) ? 1 : 0;

        if (empty($name_en)) $errors[] = 'Category name (EN) is required.';
        if (empty($slug))    $slug = generateSlug($name_en);

        // Unique slug
        if (empty($errors)) {
            $chk = $db->prepare('SELECT id FROM categories WHERE slug = ?');
            $chk->execute([$slug]);
            if ($chk->fetch()) $slug .= '-' . time();
        }

        $image = null;
        if (!empty($_FILES['image']['name'])) {
            $result = uploadImage($_FILES['image'], 'categories');
            if ($result === false) {
                $errors[] = 'Image upload failed. Use JPG/PNG/WebP under 5 MB.';
            } else {
                $image = $result;
            }
        }

        if (empty($errors)) {
            $db->prepare(
                'INSERT INTO categories (name_en, name_ar, slug, description_en, description_ar, image, sort_order, status)
                 VALUES (?,?,?,?,?,?,?,?)'
            )->execute([$name_en, $name_ar, $slug, $desc_en, $desc_ar, $image, $sort, $status]);

            flashSuccess('Category created successfully.');
            header('Location: index.php');
            exit;
        }
    }
}

$pageTitle  = 'Add Category';
$activeMenu = 'categories';
$breadcrumb = 'Categories / Add New';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div><h1>Add Category</h1></div>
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
      <div class="form-section-head"><h3>Category Details</h3></div>
      <div class="form-section-body">
        <div class="form-grid">
          <div class="form-group">
            <label>Name (English)<span class="req">*</span></label>
            <input type="text" id="name_en" name="name_en" class="form-control"
                   value="<?= e($_POST['name_en'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label>Name (Arabic)</label>
            <input type="text" name="name_ar" class="form-control" dir="rtl"
                   value="<?= e($_POST['name_ar'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Slug</label>
            <input type="text" id="slug" name="slug" class="form-control"
                   value="<?= e($_POST['slug'] ?? '') ?>" placeholder="auto-generated">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control"
                   value="<?= (int)($_POST['sort_order'] ?? 0) ?>" min="0">
          </div>
          <div class="form-group">
            <label>Description (EN)</label>
            <textarea name="description_en" class="form-control" rows="3"><?= e($_POST['description_en'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label>Description (AR)</label>
            <textarea name="description_ar" class="form-control" rows="3" dir="rtl"><?= e($_POST['description_ar'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label>Category Image</label>
            <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp"
                   data-preview="cat-preview">
            <img id="cat-preview" src="" style="display:none;margin-top:10px;height:80px;border-radius:6px;object-fit:cover">
          </div>
          <div class="form-group" style="justify-content:flex-end;padding-bottom:8px">
            <label class="form-check">
              <input type="checkbox" name="status" value="1" <?= ($_POST['status'] ?? '1') ? 'checked' : '' ?>>
              <span>Active</span>
            </label>
          </div>
        </div>
      </div>
    </div>
    <div style="display:flex;gap:12px">
      <button type="submit" class="btn btn-primary">Save Category</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
