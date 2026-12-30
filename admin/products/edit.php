<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db = getDB();
$id = (int)($_GET['id'] ?? 0);

if (!$id) { header('Location: index.php'); exit; }

$product = $db->prepare('SELECT * FROM products WHERE id = ?');
$product->execute([$id]);
$product = $product->fetch();
if (!$product) { header('Location: index.php'); exit; }

$specs  = $db->prepare('SELECT * FROM product_specs WHERE product_id = ? ORDER BY sort_order');
$specs->execute([$id]);
$specs  = $specs->fetchAll();

$gallery = $db->prepare('SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order');
$gallery->execute([$id]);
$gallery = $gallery->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token.';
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

        // Unique slug check (excluding current)
        $chk = $db->prepare('SELECT id FROM products WHERE slug = ? AND id != ?');
        $chk->execute([$slug, $id]);
        if ($chk->fetch()) $slug .= '-' . time();

        // New main image
        $main_image = $product['main_image'];
        if (!empty($_FILES['main_image']['name'])) {
            $result = uploadImage($_FILES['main_image'], 'products');
            if ($result === false) {
                $errors[] = 'Main image upload failed. Use JPG/PNG/WebP under 5 MB.';
            } else {
                if ($main_image) deleteUploadedImage($main_image);
                $main_image = $result;
            }
        }

        if (empty($errors)) {
            $db->prepare(
                'UPDATE products SET category_id=?, name_en=?, name_ar=?, slug=?,
                 short_description_en=?, short_description_ar=?, description_en=?, description_ar=?,
                 model=?, price=?, main_image=?, sort_order=?, status=?, is_featured=?, specs_preliminary=?
                 WHERE id=?'
            )->execute([
                $cat_id ?: null, $name_en, $name_ar, $slug, $short_en, $short_ar,
                $desc_en, $desc_ar, $model, $price, $main_image,
                $sort_order, $status, $featured, $preliminary, $id
            ]);

            // Replace specs
            $db->prepare('DELETE FROM product_specs WHERE product_id = ?')->execute([$id]);
            $specKeys     = $_POST['spec_key']      ?? [];
            $specValues   = $_POST['spec_value']    ?? [];
            $specKeysAr   = $_POST['spec_key_ar']   ?? [];
            $specValuesAr = $_POST['spec_value_ar'] ?? [];
            $specOrder    = 1;
            foreach ($specKeys as $i => $key) {
                $key = cleanInput($key);
                $val = cleanInput($specValues[$i] ?? '');
                if ($key !== '' && $val !== '') {
                    $keyAr = cleanInput($specKeysAr[$i] ?? '');
                    $valAr = cleanInput($specValuesAr[$i] ?? '');
                    $db->prepare('INSERT INTO product_specs (product_id, spec_key, spec_value, spec_key_ar, spec_value_ar, sort_order) VALUES (?,?,?,?,?,?)')
                       ->execute([$id, $key, $val, $keyAr !== '' ? $keyAr : null, $valAr !== '' ? $valAr : null, $specOrder++]);
                }
            }

            // Delete selected gallery images
            $delImgs = $_POST['delete_images'] ?? [];
            foreach ($delImgs as $imgId) {
                $imgId = (int)$imgId;
                $imgRow = $db->prepare('SELECT image FROM product_images WHERE id = ? AND product_id = ?');
                $imgRow->execute([$imgId, $id]);
                $imgRow = $imgRow->fetch();
                if ($imgRow) {
                    deleteUploadedImage($imgRow['image']);
                    $db->prepare('DELETE FROM product_images WHERE id = ?')->execute([$imgId]);
                }
            }

            // New gallery images
            if (!empty($_FILES['gallery']['name'][0])) {
                $maxOrder = (int)($db->prepare('SELECT MAX(sort_order) FROM product_images WHERE product_id=?')
                                     ->execute([$id]) ? 0 : 0);
                $maxOrderStmt = $db->prepare('SELECT MAX(sort_order) FROM product_images WHERE product_id=?');
                $maxOrderStmt->execute([$id]);
                $galleryOrder = ((int)$maxOrderStmt->fetchColumn()) + 1;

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
                               ->execute([$id, $imgUrl, $galleryOrder++]);
                        }
                    }
                }
            }

            flashSuccess('Product updated successfully.');
            header('Location: index.php');
            exit;
        }
    }
}

// Merge POST into product for re-rendering on error
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $errors) {
    foreach ($_POST as $k => $v) $product[$k] = $v;
}

$categories = $db->query('SELECT id, name_en FROM categories WHERE status=1 ORDER BY name_en')->fetchAll();

$pageTitle  = 'Edit Product';
$activeMenu = 'products';
$breadcrumb = 'Products / Edit';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div><h1>Edit Product</h1><p>ID #<?= $id ?></p></div>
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
                   value="<?= e($product['name_en']) ?>" required>
          </div>
          <div class="form-group">
            <label>Name (Arabic)</label>
            <input type="text" name="name_ar" class="form-control" dir="rtl"
                   value="<?= e($product['name_ar']) ?>">
          </div>
          <div class="form-group">
            <label>Slug</label>
            <input type="text" id="slug" name="slug" class="form-control"
                   value="<?= e($product['slug']) ?>" data-manual="1">
          </div>
          <div class="form-group">
            <label>Category</label>
            <select name="category_id" class="form-control">
              <option value="">— Select Category —</option>
              <?php foreach ($categories as $c): ?>
              <option value="<?= $c['id'] ?>" <?= $product['category_id'] == $c['id'] ? 'selected' : '' ?>>
                <?= e($c['name_en']) ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Model / SKU</label>
            <input type="text" name="model" class="form-control" value="<?= e($product['model']) ?>">
          </div>
          <div class="form-group">
            <label>Price (JD)</label>
            <input type="number" name="price" class="form-control" step="0.01" min="0"
                   value="<?= e($product['price']) ?>">
          </div>
        </div>
        <div class="form-grid" style="margin-top:18px">
          <div class="form-group">
            <label>Short Description (EN)</label>
            <textarea name="short_desc_en" class="form-control" rows="3"><?= e($product['short_description_en']) ?></textarea>
          </div>
          <div class="form-group">
            <label>Short Description (AR)</label>
            <textarea name="short_desc_ar" class="form-control" rows="3" dir="rtl"><?= e($product['short_description_ar']) ?></textarea>
          </div>
          <div class="form-group form-full">
            <label>Full Description (EN)</label>
            <textarea name="description_en" class="form-control" rows="5"><?= e($product['description_en']) ?></textarea>
          </div>
          <div class="form-group form-full">
            <label>Full Description (AR)</label>
            <textarea name="description_ar" class="form-control" rows="5" dir="rtl"><?= e($product['description_ar']) ?></textarea>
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
            <?php if ($product['main_image']): ?>
            <img src="<?= e(imgUrl($product['main_image'])) ?>" id="main-preview"
                 style="height:80px;border-radius:6px;object-fit:cover;margin-bottom:8px;display:block">
            <?php else: ?>
            <img id="main-preview" src="" style="display:none;height:80px;border-radius:6px;object-fit:cover;margin-bottom:8px">
            <?php endif; ?>
            <input type="file" name="main_image" class="form-control" accept="image/jpeg,image/png,image/webp"
                   data-preview="main-preview">
            <span class="form-hint">Leave empty to keep current image</span>
          </div>
          <div class="form-group">
            <label>Add Gallery Images</label>
            <input type="file" name="gallery[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
          </div>
        </div>

        <?php if ($gallery): ?>
        <div style="margin-top:16px">
          <p style="font-size:13px;font-weight:600;color:#374151;margin-bottom:10px">Current Gallery (check to delete)</p>
          <div style="display:flex;flex-wrap:wrap;gap:12px">
            <?php foreach ($gallery as $img): ?>
            <label style="position:relative;cursor:pointer">
              <img src="<?= e(imgUrl($img['image'])) ?>" style="width:80px;height:60px;object-fit:cover;border-radius:6px;border:2px solid #e5e7eb">
              <input type="checkbox" name="delete_images[]" value="<?= $img['id'] ?>"
                     style="position:absolute;top:4px;right:4px;accent-color:#ef4444">
            </label>
            <?php endforeach; ?>
          </div>
          <span class="form-hint">Tick images to remove them on save</span>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Specs -->
    <div class="form-section">
      <div class="form-section-head"><h3>Technical Specifications</h3></div>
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
            <?php if ($specs): foreach ($specs as $spec): ?>
            <tr class="spec-row">
              <td><input type="text" name="spec_key[]"   class="form-control" value="<?= e($spec['spec_key']) ?>"></td>
              <td><input type="text" name="spec_value[]" class="form-control" value="<?= e($spec['spec_value']) ?>"></td>
              <td><input type="text" name="spec_key_ar[]"   class="form-control" dir="rtl" value="<?= e($spec['spec_key_ar'] ?? '') ?>"></td>
              <td><input type="text" name="spec_value_ar[]" class="form-control" dir="rtl" value="<?= e($spec['spec_value_ar'] ?? '') ?>"></td>
              <td><button type="button" class="btn-remove-spec" onclick="this.closest('tr').remove()">×</button></td>
            </tr>
            <?php endforeach; else: ?>
            <tr class="spec-row">
              <td><input type="text" name="spec_key[]"   class="form-control" placeholder="e.g. Processor"></td>
              <td><input type="text" name="spec_value[]" class="form-control" placeholder="e.g. Intel Core i5"></td>
              <td><input type="text" name="spec_key_ar[]"   class="form-control" dir="rtl" placeholder="مثال: المعالج"></td>
              <td><input type="text" name="spec_value_ar[]" class="form-control" dir="rtl" placeholder="مثال: Intel Core i5"></td>
              <td><button type="button" class="btn-remove-spec" onclick="this.closest('tr').remove()">×</button></td>
            </tr>
            <?php endif; ?>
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
            <input type="number" name="sort_order" class="form-control" value="<?= (int)$product['sort_order'] ?>" min="0">
          </div>
          <div class="form-group" style="justify-content:center;padding-top:24px">
            <label class="form-check">
              <input type="checkbox" name="status" value="1" <?= $product['status'] ? 'checked' : '' ?>>
              <span>Active (visible on site)</span>
            </label>
          </div>
          <div class="form-group" style="justify-content:center;padding-top:24px">
            <label class="form-check">
              <input type="checkbox" name="is_featured" value="1" <?= $product['is_featured'] ? 'checked' : '' ?>>
              <span>Featured Product</span>
            </label>
            <label class="form-check" style="margin-top:10px" title="Shows a 'Preliminary specs' label on the site until the sheet is confirmed">
              <input type="checkbox" name="specs_preliminary" value="1" <?= !empty($product['specs_preliminary']) ? 'checked' : '' ?>>
              <span>Specifications are preliminary</span>
            </label>
          </div>
        </div>
      </div>
    </div>

    <div style="display:flex;gap:12px">
      <button type="submit" class="btn btn-primary">Update Product</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
