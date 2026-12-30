<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db     = getDB();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please try again.';
    } else {
        $name_en    = cleanInput($_POST['name_en']    ?? '');
        $name_ar    = cleanInput($_POST['name_ar']    ?? '');
        $slug       = cleanInput($_POST['slug']       ?? '');
        $cat_id     = (int)($_POST['category_id']    ?? 0);
        $short_en   = cleanInput($_POST['short_desc_en'] ?? '');
        $short_ar   = cleanInput($_POST['short_desc_ar'] ?? '');
        $desc_en    = cleanInput($_POST['description_en'] ?? '');
        $desc_ar    = cleanInput($_POST['description_ar'] ?? '');
        $model      = cleanInput($_POST['model']      ?? '');
        $price      = !empty($_POST['price']) ? (float)$_POST['price'] : null;
        $sort_order = (int)($_POST['sort_order']     ?? 0);
        $status     = isset($_POST['status'])      ? 1 : 0;
        $featured   = isset($_POST['is_featured']) ? 1 : 0;
        $preliminary = isset($_POST['specs_preliminary']) ? 1 : 0;

        if (empty($name_en)) $errors[] = 'Product name (EN) is required.';
        if (empty($slug))    $slug = generateSlug($name_en);

        // Unique slug check
        if (empty($errors)) {
            $chk = $db->prepare('SELECT id FROM products WHERE slug = ?');
            $chk->execute([$slug]);
            if ($chk->fetch()) {
                $slug .= '-' . time();
            }
        }

        // Main image
        $main_image = null;
        if (!empty($_FILES['main_image']['name'])) {
            $result = uploadImage($_FILES['main_image'], 'products');
            if ($result === false) {
                $errors[] = 'Main image upload failed. Use JPG/PNG/WebP under 5 MB.';
            } else {
                $main_image = $result;
            }
        }

        if (empty($errors)) {
            $db->prepare(
                'INSERT INTO products
                 (category_id, name_en, name_ar, slug, short_description_en, short_description_ar,
                  description_en, description_ar, model, price, main_image,
                  sort_order, status, is_featured, specs_preliminary)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
            )->execute([
                $cat_id ?: null, $name_en, $name_ar, $slug, $short_en, $short_ar,
                $desc_en, $desc_ar, $model, $price, $main_image,
                $sort_order, $status, $featured, $preliminary
            ]);
            $productId = (int)$db->lastInsertId();

            // Specs
            $specKeys     = $_POST['spec_key']      ?? [];
            $specValues   = $_POST['spec_value']    ?? [];
            $specKeysAr   = $_POST['spec_key_ar']   ?? [];
            $specValuesAr = $_POST['spec_value_ar'] ?? [];
            $specOrder    = 1;
            foreach ($specKeys as $i => $key) {
                $key   = cleanInput($key);
                $val   = cleanInput($specValues[$i] ?? '');
                $keyAr = cleanInput($specKeysAr[$i] ?? '');
                $valAr = cleanInput($specValuesAr[$i] ?? '');
                if ($key !== '' && $val !== '') {
                    $db->prepare('INSERT INTO product_specs (product_id, spec_key, spec_value, spec_key_ar, spec_value_ar, sort_order) VALUES (?,?,?,?,?,?)')
                       ->execute([$productId, $key, $val, $keyAr !== '' ? $keyAr : null, $valAr !== '' ? $valAr : null, $specOrder++]);
                }
            }

            // Gallery images
            if (!empty($_FILES['gallery']['name'][0])) {
                $galleryOrder = 1;
                $count = count($_FILES['gallery']['name']);
                for ($gi = 0; $gi < $count; $gi++) {
                    $file = [
                        'name'     => $_FILES['gallery']['name'][$gi],
                        'type'     => $_FILES['gallery']['type'][$gi],
                        'tmp_name' => $_FILES['gallery']['tmp_name'][$gi],
                        'error'    => $_FILES['gallery']['error'][$gi],
                        'size'     => $_FILES['gallery']['size'][$gi],
                    ];
                    if ($file['error'] === UPLOAD_ERR_OK) {
                        $imgUrl = uploadImage($file, 'products');
                        if ($imgUrl) {
                            $db->prepare('INSERT INTO product_images (product_id, image, sort_order) VALUES (?,?,?)')
                               ->execute([$productId, $imgUrl, $galleryOrder++]);
                        }
                    }
                }
            }

            flashSuccess('Product created successfully.');
            header('Location: index.php');
            exit;
        }
    }
}

$categories = $db->query('SELECT id, name_en FROM categories WHERE status=1 ORDER BY name_en')->fetchAll();

$pageTitle  = 'Add Product';
$activeMenu = 'products';
$breadcrumb = 'Products / Add New';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div><h1>Add Product</h1></div>
  <a href="index.php" class="btn btn-secondary">← Back</a>
</div>

<?php if ($errors): ?>
<div class="alert alert-error">
  <ul style="padding-left:18px;margin:0">
    <?php foreach ($errors as $err): ?>
    <li><?= e($err) ?></li>
    <?php endforeach; ?>
  </ul>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
  <div class="form-wrap">

    <!-- Basic Info -->
    <div class="form-section">
      <div class="form-section-head"><h3>Basic Information</h3></div>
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
            <span class="form-hint">URL-friendly identifier (auto-generated from name)</span>
          </div>
          <div class="form-group">
            <label>Category</label>
            <select name="category_id" class="form-control">
              <option value="">— Select Category —</option>
              <?php foreach ($categories as $c): ?>
              <option value="<?= $c['id'] ?>" <?= ($_POST['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                <?= e($c['name_en']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Model / SKU</label>
            <input type="text" name="model" class="form-control"
                   value="<?= e($_POST['model'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Price (JD)</label>
            <input type="number" name="price" class="form-control" step="0.01" min="0"
                   value="<?= e($_POST['price'] ?? '') ?>" placeholder="0.00">
          </div>
        </div>

        <div class="form-grid" style="margin-top:18px">
          <div class="form-group">
            <label>Short Description (EN)</label>
            <textarea name="short_desc_en" class="form-control" rows="3"><?= e($_POST['short_desc_en'] ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label>Short Description (AR)</label>
            <textarea name="short_desc_ar" class="form-control" rows="3" dir="rtl"><?= e($_POST['short_desc_ar'] ?? '') ?></textarea>
          </div>
          <div class="form-group form-full">
            <label>Full Description (EN)</label>
            <textarea name="description_en" class="form-control" rows="5"><?= e($_POST['description_en'] ?? '') ?></textarea>
          </div>
          <div class="form-group form-full">
            <label>Full Description (AR)</label>
            <textarea name="description_ar" class="form-control" rows="5" dir="rtl"><?= e($_POST['description_ar'] ?? '') ?></textarea>
          </div>
        </div>
      </div>
    </div>

    <!-- Images -->
    <div class="form-section">
      <div class="form-section-head"><h3>Images</h3></div>
      <div class="form-section-body">
        <div class="form-grid">
          <div class="form-group">
            <label>Main Image</label>
            <input type="file" name="main_image" class="form-control" accept="image/jpeg,image/png,image/webp"
                   data-preview="main-preview">
            <span class="form-hint">JPG/PNG/WebP, max 5 MB</span>
            <img id="main-preview" src="" style="display:none;margin-top:10px;height:80px;border-radius:6px;object-fit:cover">
          </div>
          <div class="form-group">
            <label>Gallery Images</label>
            <input type="file" name="gallery[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
            <span class="form-hint">Multiple files allowed</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Specs -->
    <div class="form-section">
      <div class="form-section-head">
        <h3>Technical Specifications</h3>
        <p>Key/value pairs for the product spec table</p>
      </div>
      <div class="form-section-body">
        <table style="width:100%;margin-bottom:12px">
          <thead>
            <tr>
              <th style="padding:6px;font-size:12px;color:#6b7280;font-weight:600">Specification Name</th>
              <th style="padding:6px;font-size:12px;color:#6b7280;font-weight:600">Value</th>
              <th style="padding:6px;font-size:12px;color:#6b7280;font-weight:600">Name (Arabic)</th>
              <th style="padding:6px;font-size:12px;color:#6b7280;font-weight:600">Value (Arabic)</th>
              <th style="width:40px"></th>
            </tr>
          </thead>
          <tbody id="specsBody">
            <tr class="spec-row">
              <td><input type="text" name="spec_key[]"   class="form-control" placeholder="e.g. Processor"></td>
              <td><input type="text" name="spec_value[]" class="form-control" placeholder="e.g. Intel Core i5"></td>
              <td><input type="text" name="spec_key_ar[]"   class="form-control" dir="rtl" placeholder="مثال: المعالج"></td>
              <td><input type="text" name="spec_value_ar[]" class="form-control" dir="rtl" placeholder="مثال: Intel Core i5"></td>
              <td><button type="button" class="btn-remove-spec" onclick="this.closest('tr').remove()">×</button></td>
            </tr>
          </tbody>
        </table>
        <button type="button" class="btn btn-secondary btn-sm" onclick="addSpec()">+ Add Spec Row</button>
      </div>
    </div>

    <!-- Publishing -->
    <div class="form-section">
      <div class="form-section-head"><h3>Publishing</h3></div>
      <div class="form-section-body">
        <div class="form-grid-3">
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="<?= e($_POST['sort_order'] ?? '0') ?>" min="0">
          </div>
          <div class="form-group" style="justify-content:center;padding-top:24px">
            <label class="form-check">
              <input type="checkbox" name="status" value="1" <?= ($_POST['status'] ?? '1') ? 'checked' : '' ?>>
              <span>Active (visible on site)</span>
            </label>
          </div>
          <div class="form-group" style="justify-content:center;padding-top:24px">
            <label class="form-check">
              <input type="checkbox" name="is_featured" value="1" <?= !empty($_POST['is_featured']) ? 'checked' : '' ?>>
              <span>Featured Product</span>
            </label>
            <label class="form-check" style="margin-top:10px" title="Shows a 'Preliminary specs' label on the site until the sheet is confirmed">
              <input type="checkbox" name="specs_preliminary" value="1" <?= !empty($_POST['specs_preliminary']) ? 'checked' : '' ?>>
              <span>Specifications are preliminary</span>
            </label>
          </div>
        </div>
      </div>
    </div>

    <div style="display:flex;gap:12px">
      <button type="submit" class="btn btn-primary">Save Product</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
