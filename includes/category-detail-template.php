<?php
if (!isset($detail_page) || !is_array($detail_page)) {
    http_response_code(500);
    exit('Detail page configuration is missing.');
}

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/functions.php';

$request_state = processProductRequestForm([
    'source_page'       => $detail_page['source_page'],
    'product_name'      => $detail_page['title'],
    'product_reference' => $detail_page['reference'],
    'product_category'  => $detail_page['category'],
]);

$page_title = $detail_page['page_title'];
$page_description = $detail_page['summary'];
$active_page = 'products';
$gallery = $detail_page['gallery'];

/* ---------- the products in this line, from the database ----------
   A page names its categories in 'db_categories' (slugs, in the order they
   should appear). Each product arrives with its specification rows. When the
   database is unreachable, or the page names nothing, the page keeps its
   static overview below. */
$line_products = [];
$line_slugs    = array_values(array_filter((array)($detail_page['db_categories'] ?? [])));
if ($line_slugs && ($line_db = tryGetDB())) {
    try {
        $in   = implode(',', array_fill(0, count($line_slugs), '?'));
        $stmt = $line_db->prepare(
            "SELECT p.*, c.name_en AS cat_name, c.name_ar AS cat_name_ar, c.slug AS cat_slug
               FROM products p
               JOIN categories c ON c.id = p.category_id
              WHERE p.status = 1 AND c.status = 1 AND c.slug IN ($in)
              ORDER BY FIELD(c.slug, $in), p.sort_order, p.id"
        );
        $stmt->execute(array_merge($line_slugs, $line_slugs));
        $line_products = $stmt->fetchAll();
        if ($line_products) {
            $ids  = array_column($line_products, 'id');
            $in2  = implode(',', array_fill(0, count($ids), '?'));
            $spec = $line_db->prepare(
                "SELECT product_id, spec_key, spec_key_ar, spec_value, spec_value_ar FROM product_specs
                  WHERE product_id IN ($in2) ORDER BY sort_order, id"
            );
            $spec->execute($ids);
            $specs_by_product = [];
            foreach ($spec->fetchAll() as $row) {
                $specs_by_product[$row['product_id']][] = $row;
            }
            foreach ($line_products as &$lp) {
                $lp['specs'] = $specs_by_product[$lp['id']] ?? [];
            }
            unset($lp);
        }
    } catch (Throwable $e) {
        $line_products = [];
    }
}

$extra_css = <<<'CSS'
<style>
:root {
  --detail-bg: #f4f7fb;
  --detail-surface: rgba(255,255,255,0.72);
  --detail-surface-strong: #ffffff;
  --detail-line: rgba(15, 23, 42, 0.08);
  --detail-blue: #0a84ff;
  --detail-blue-strong: #0066ff;
  --detail-text: #111827;
  --detail-muted: #54657d;
  --detail-soft: #eef4ff;
}

.cd-hero {
  position: relative;
  overflow: hidden;
  padding-block: 90px 28px;
  background: linear-gradient(135deg, #071b2c 0%, #0f233d 35%, #12355d 100%);
}
.cd-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background:
    radial-gradient(circle at 82% 18%, rgba(10,132,255,0.38), transparent 24%),
    linear-gradient(90deg, rgba(255,255,255,0.02), rgba(255,255,255,0.00));
  pointer-events: none;
}
.cd-hero::after {
  content: '';
  position: absolute;
  right: -5%;
  top: 0;
  width: 48%;
  height: 100%;
  background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.02));
  border-left: 1px solid rgba(255,255,255,0.10);
  transform: skewX(-12deg);
}
.cd-hero-inner {
  position: relative;
  z-index: 1;
}
.cd-breadcrumb {
  font-family: 'Exo 2', sans-serif;
  font-size: 13px;
  color: rgba(255,255,255,0.62);
  margin-bottom: 16px;
}
.cd-breadcrumb a {
  color: rgba(255,255,255,0.72);
  text-decoration: none;
}
.cd-breadcrumb a:hover { color: #dfeeff; }
.cd-kicker {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 8px 15px;
  border: 1px solid rgba(116,177,255,0.24);
  border-radius: 999px;
  background: rgba(10,132,255,0.10);
  font-family: 'Rajdhani', sans-serif;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: .14em;
  text-transform: uppercase;
  color: #bfe0ff;
  margin-bottom: 16px;
}
.cd-kicker::before {
  content: '';
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #82c4ff;
  box-shadow: 0 0 16px rgba(130,196,255,0.80);
}
.cd-title {
  font-family: 'Rajdhani', sans-serif;
  font-size: clamp(2.5rem, 5vw, 5rem);
  line-height: 0.98;
  letter-spacing: -0.06em;
  color: #fff;
  margin: 0 0 14px;
}
.cd-summary {
  max-width: 760px;
  font-family: 'Exo 2', sans-serif;
  font-size: 16px;
  line-height: 1.85;
  color: rgba(255,255,255,0.72);
}

.cd-wrap {
  padding-block: 38px 0;
  display: grid;
  grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
  gap: 32px;
  align-items: start;
}
.cd-gallery {
  position: sticky;
  top: 88px;
}
.cd-main-media {
  width: 100%;
  aspect-ratio: 1.18;
  border-radius: 28px;
  overflow: hidden;
  background: linear-gradient(180deg, #eef5ff 0%, #edf3ff 100%);
  border: 1px solid rgba(15, 23, 42, 0.06);
  box-shadow: 0 24px 52px rgba(17, 24, 39, 0.10);
}
.cd-main-media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}
.cd-thumbs {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
  margin-top: 14px;
}
.cd-thumb {
  border: 2px solid transparent;
  border-radius: 16px;
  overflow: hidden;
  background: rgba(255,255,255,0.7);
  cursor: pointer;
  transition: border-color .2s ease, transform .2s ease, box-shadow .2s ease;
  box-shadow: 0 8px 18px rgba(15,23,42,0.04);
}
.cd-thumb img {
  width: 100%;
  height: 90px;
  display: block;
  object-fit: cover;
}
.cd-thumb.active,
.cd-thumb:hover {
  border-color: rgba(10,132,255,0.65);
  transform: translateY(-2px);
  box-shadow: 0 14px 24px rgba(10,132,255,0.12);
}

.cd-info {
  padding: 10px 0 0;
}
.cd-info h2 {
  font-family: 'Rajdhani', sans-serif;
  font-size: clamp(2rem, 2.8vw, 3rem);
  line-height: 1.08;
  letter-spacing: -0.04em;
  color: var(--detail-text);
  margin: 0 0 12px;
}
.cd-info p {
  font-family: 'Exo 2', sans-serif;
  font-size: 15px;
  line-height: 1.85;
  color: var(--detail-muted);
  margin: 0 0 22px;
}
.cd-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 22px;
}
.cd-meta-item {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 8px 12px;
  border-radius: 999px;
  background: rgba(10,132,255,0.08);
  border: 1px solid rgba(10,132,255,0.12);
  color: var(--detail-blue-strong);
  font-family: 'Rajdhani', sans-serif;
  font-size: 11px;
  font-weight: 800;
  letter-spacing: .08em;
  text-transform: uppercase;
}
.cd-highlights {
  list-style: none;
  padding: 0;
  margin: 0;
  display: grid;
  gap: 12px;
}
.cd-highlights li {
  position: relative;
  padding: 16px 18px 16px 42px;
  border: 1px solid var(--detail-line);
  border-radius: 18px;
  background: rgba(255,255,255,0.84);
  box-shadow: 0 10px 26px rgba(15,23,42,0.04);
  font-family: 'Exo 2', sans-serif;
  font-size: 13.5px;
  line-height: 1.7;
  color: #334155;
}
.cd-highlights li::before {
  content: '+';
  position: absolute;
  left: 14px;
  top: 14px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(10,132,255,0.12);
  color: var(--detail-blue-strong);
  font-family: 'Rajdhani', sans-serif;
  font-size: 16px;
  font-weight: 700;
}

.cd-specs {
  margin-block: 42px 0;
}
.cd-section-head {
  margin-bottom: 18px;
}
.cd-section-head h3 {
  font-family: 'Rajdhani', sans-serif;
  font-size: clamp(2rem, 3vw, 2.8rem);
  line-height: 1;
  letter-spacing: -0.04em;
  color: var(--detail-text);
  margin: 0 0 8px;
}
.cd-section-head p {
  font-family: 'Exo 2', sans-serif;
  font-size: 15px;
  color: var(--detail-muted);
  line-height: 1.75;
  max-width: 760px;
  margin: 0;
}
.cd-spec-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
}
.cd-spec-card {
  background: rgba(255,255,255,0.84);
  border: 1px solid var(--detail-line);
  border-radius: 22px;
  padding: 20px 20px 18px;
  box-shadow: 0 14px 28px rgba(17,24,39,0.04);
}
.cd-spec-label {
  font-family: 'Rajdhani', sans-serif;
  font-size: 11px;
  font-weight: 800;
  letter-spacing: .10em;
  text-transform: uppercase;
  color: var(--detail-blue-strong);
  margin-bottom: 8px;
}
.cd-spec-value {
  font-family: 'Exo 2', sans-serif;
  font-size: 14px;
  line-height: 1.8;
  color: #334155;
}

.cd-request {
  margin-block: 42px 60px;
}
.cd-request-card {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr);
  gap: 0;
  background: rgba(255,255,255,0.9);
  border: 1px solid var(--detail-line);
  border-radius: 28px;
  overflow: hidden;
  box-shadow: 0 22px 52px rgba(15,23,42,0.08);
}
.cd-request-copy {
  padding: 30px;
  background: linear-gradient(180deg, #edf5ff 0%, #f7faff 100%);
}
.cd-request-copy h3,
.cd-request-form h3 {
  font-family: 'Rajdhani', sans-serif;
  font-size: clamp(2rem, 2.6vw, 2.8rem);
  line-height: 1;
  letter-spacing: -0.04em;
  color: var(--detail-text);
  margin: 0 0 12px;
}
.cd-request-copy p,
.cd-request-form p {
  font-family: 'Exo 2', sans-serif;
  font-size: 14px;
  line-height: 1.8;
  color: var(--detail-muted);
  margin: 0 0 18px;
}
.cd-request-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: grid;
  gap: 12px;
}
.cd-request-list li {
  position: relative;
  font-family: 'Exo 2', sans-serif;
  font-size: 13.5px;
  line-height: 1.7;
  color: #334155;
  padding-inline-start: 18px;
}
.cd-request-list li::before {
  content: '•';
  position: absolute;
  inset-inline-start: 0;
  top: 0;
  color: var(--detail-blue-strong);
  font-weight: 700;
}
.cd-request-form {
  padding: 30px;
}
.cd-alert {
  border-radius: 14px;
  padding: 14px 16px;
  font-family: 'Exo 2', sans-serif;
  font-size: 13px;
  line-height: 1.7;
  margin-bottom: 16px;
}
.cd-alert-success {
  background: #eaf2ff;
  border: 1px solid #bfdbfe;
  color: #1e3a8a;
}
.cd-alert-error {
  background: #fef2f2;
  border: 1px solid #fecaca;
  color: #991b1b;
}
.cd-form-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px;
}
.cd-field {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 14px;
}
.cd-field-full { grid-column: 1 / -1; }
.cd-field label {
  font-family: 'Rajdhani', sans-serif;
  font-size: 11px;
  font-weight: 800;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: #334155;
}
.cd-field input,
.cd-field textarea {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid #d8e2ef;
  border-radius: 12px;
  background: #f8fafc;
  color: #0f172a;
  font-family: 'Exo 2', sans-serif;
  font-size: 13px;
  outline: none;
  transition: border-color .2s ease, box-shadow .2s ease;
}
.cd-field input:focus,
.cd-field textarea:focus {
  border-color: rgba(10,132,255,0.7);
  box-shadow: 0 0 0 3px rgba(10,132,255,0.12);
}
.cd-field textarea {
  min-height: 132px;
  resize: vertical;
}
.cd-submit {
  width: 100%;
  border: none;
  border-radius: 14px;
  padding: 15px 18px;
  background: linear-gradient(135deg, var(--detail-blue) 0%, var(--detail-blue-strong) 100%);
  color: #fff;
  font-family: 'Rajdhani', sans-serif;
  font-size: 15px;
  font-weight: 800;
  letter-spacing: .06em;
  text-transform: uppercase;
  cursor: pointer;
  transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
  box-shadow: 0 18px 30px rgba(0,102,255,0.20);
}
.cd-submit:hover {
  transform: translateY(-2px);
  filter: brightness(1.03);
  box-shadow: 0 22px 34px rgba(0,102,255,0.28);
}

@media (max-width: 960px) {
  .cd-wrap {
    grid-template-columns: 1fr;
  }
  .cd-gallery {
    position: static;
  }
  .cd-spec-grid,
  .cd-request-card {
    grid-template-columns: 1fr;
  }
}
@media (max-width: 640px) {
  .cd-hero {
    padding-block: 76px 20px;
  }
  .cd-wrap,
  .cd-specs,
  .cd-request {
    padding-inline: var(--page-gutter);
  }
  .cd-thumbs {
    grid-template-columns: repeat(2, 1fr);
  }
  .cd-spec-grid,
  .cd-form-grid {
    grid-template-columns: 1fr;
  }
  .cd-request-copy,
  .cd-request-form {
    padding: 22px 18px;
  }
}

/* ---------- the products in this line ---------- */
.cd-products {
  margin-block: 42px 0;
}
.cd-product {
  display: grid;
  grid-template-columns: 300px minmax(0, 1fr);
  gap: 26px;
  padding: 24px;
  margin-bottom: 18px;
  background: rgba(255,255,255,0.88);
  border: 1px solid var(--detail-line);
  border-radius: 24px;
  box-shadow: 0 14px 28px rgba(17,24,39,0.04);
}
.cd-product-media {
  align-self: start;
  aspect-ratio: 1.1;
  border-radius: 18px;
  overflow: hidden;
  background: linear-gradient(180deg, #eef5ff 0%, #edf3ff 100%);
  border: 1px solid rgba(15,23,42,0.06);
}
.cd-product-media img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  padding: 14px;
  display: block;
  box-sizing: border-box;
}
.cd-product-head {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: flex-start;
  gap: 14px 20px;
  margin-bottom: 16px;
}
.cd-product-kicker {
  font-family: 'Rajdhani', sans-serif;
  font-size: 11px;
  font-weight: 800;
  letter-spacing: .10em;
  text-transform: uppercase;
  color: var(--detail-blue-strong);
  margin-bottom: 6px;
}
.cd-product-name {
  font-family: 'Rajdhani', sans-serif;
  font-size: clamp(1.6rem, 2.2vw, 2.2rem);
  line-height: 1.05;
  letter-spacing: -0.03em;
  color: var(--detail-text);
  margin: 0 0 8px;
}
.cd-product-flag {
  display: inline-block;
  vertical-align: middle;
  margin-inline-start: 6px;
  padding: 2px 10px;
  border-radius: 999px;
  background: #fff7e6;
  border: 1px solid #f5d48a;
  color: #8a5a00;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0;
  white-space: nowrap;
}
.cd-product-summary {
  font-family: 'Exo 2', sans-serif;
  font-size: 14px;
  line-height: 1.75;
  color: var(--detail-muted);
  margin: 0;
  max-width: 640px;
}
.cd-product-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}
.cd-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 11px 16px;
  border-radius: 12px;
  font-family: 'Rajdhani', sans-serif;
  font-size: 13px;
  font-weight: 800;
  letter-spacing: .06em;
  text-transform: uppercase;
  text-decoration: none;
  transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease;
}
.cd-btn-primary {
  background: linear-gradient(135deg, var(--detail-blue) 0%, var(--detail-blue-strong) 100%);
  color: #fff;
  box-shadow: 0 12px 22px rgba(0,102,255,0.18);
}
.cd-btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 16px 26px rgba(0,102,255,0.26);
}
.cd-btn-ghost {
  background: #fff;
  color: var(--detail-blue-strong);
  border: 1px solid rgba(10,132,255,0.28);
}
.cd-btn-ghost:hover { background: var(--detail-soft); }
.cd-product-specs {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 0 24px;
  margin: 0;
}
.cd-product-spec {
  display: grid;
  grid-template-columns: minmax(120px, 38%) minmax(0, 1fr);
  gap: 12px;
  padding: 9px 0;
  border-top: 1px solid var(--detail-line);
  font-family: 'Exo 2', sans-serif;
  font-size: 13.5px;
  line-height: 1.6;
}
.cd-product-spec dt { margin: 0; font-weight: 600; color: #0f172a; }
.cd-product-spec dd { margin: 0; color: #334155; }
.cd-product-note { margin: 10px 0 0; font-size: 12.5px; line-height: 1.6; color: #8a5a00; }
.cd-product-spec.is-extra { display: none; }
.cd-product-specs.show-all .cd-product-spec.is-extra { display: grid; }
.cd-spec-toggle {
  margin-top: 12px;
  background: none;
  border: 1px solid rgba(10,132,255,0.28);
  border-radius: 999px;
  padding: 8px 14px;
  font-family: 'Rajdhani', sans-serif;
  font-size: 12px;
  font-weight: 800;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: var(--detail-blue-strong);
  cursor: pointer;
}
.cd-spec-toggle:hover { background: var(--detail-soft); }
@media (max-width: 960px) {
  .cd-product { grid-template-columns: 1fr; }
  .cd-product-media { max-width: 360px; }
}
@media (max-width: 640px) {
  .cd-products { padding-inline: var(--page-gutter); }
  .cd-product { padding: 16px; }
  .cd-product-specs { grid-template-columns: 1fr; }
}
</style>
CSS;

include __DIR__ . '/header.php';
?>

<section class="cd-hero">
  <div class="cd-hero-inner">
    <div class="cd-breadcrumb">
      <a href="index.php"><?= t('header.home') ?></a> / <a href="products.php"><?= t('product.products') ?></a> / <?php echo e($detail_page['category']); ?>
    </div>
    <div class="cd-kicker"><?php echo e($detail_page['eyebrow']); ?></div>
    <h1 data-split class="cd-title"><?php echo e($detail_page['title']); ?></h1>
    <p class="cd-summary"><?php echo e($detail_page['summary']); ?></p>
  </div>
</section>

<div class="cd-wrap">
  <div class="cd-gallery">
    <div class="cd-main-media">
      <img src="<?php echo e(asset_url($gallery[0])); ?>" alt="<?php echo e($detail_page['title']); ?>" id="cdMainPhoto">
    </div>
    <?php if (count($gallery) > 1): ?>
    <div class="cd-thumbs">
      <?php foreach ($gallery as $index => $image): ?>
      <button type="button" class="cd-thumb<?php echo $index === 0 ? ' active' : ''; ?>" onclick="switchCategoryImage(this, '<?php echo e(asset_url($image)); ?>')">
        <img src="<?php echo e(asset_url($image)); ?>" alt="<?php echo e(t('category.image_view', ['title' => $detail_page['title'], 'n' => $index + 1])); ?>">
      </button>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <div class="cd-info">
    <div class="cd-meta">
      <span class="cd-meta-item"><?php echo e($detail_page['category']); ?></span>
      <span class="cd-meta-item"><?php echo e($detail_page['reference']); ?></span>
    </div>
    <h2 data-split><?php echo e($detail_page['info_title']); ?></h2>
    <p><?php echo e($detail_page['description']); ?></p>
    <ul class="cd-highlights">
      <?php foreach ($detail_page['highlights'] as $highlight): ?>
      <li><?php echo e($highlight); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
</div>

<?php if ($line_products): ?>
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="cd-products" id="line-products">
  <div class="cd-section-head">
    <h3><?= t('category.products_in_this_line') ?></h3>
    <p><?= tn('category.devices', count($line_products)) ?></p>
  </div>
  <?php foreach ($line_products as $lp): $lp_specs = $lp['specs'] ?? []; $lp_visible = 12; ?>
  <article class="cd-product" id="product-<?php echo e($lp['slug']); ?>">
    <div class="cd-product-media">
      <img src="<?php echo e(imgUrl($lp['main_image'])); ?>" alt="<?php echo e(tl($lp, 'name')); ?>" loading="lazy">
    </div>
    <div class="cd-product-body">
      <div class="cd-product-head">
        <div>
          <div class="cd-product-kicker"><?php echo e(tl($lp, 'cat_name')); ?><?php if (!empty($lp['model'])): ?> &middot; <?php echo e($lp['model']); ?><?php endif; ?></div>
          <h4 class="cd-product-name"><?php echo e(tl($lp, 'name')); ?><?php if (!empty($lp['specs_preliminary'])): ?> <span class="cd-product-flag"><?= t('products.preliminary_tag') ?></span><?php endif; ?></h4>
          <?php if (tl($lp, 'short_description') !== ''): ?>
          <p class="cd-product-summary"><?php echo e(tl($lp, 'short_description')); ?></p>
          <?php endif; ?>
        </div>
        <div class="cd-product-actions">
          <a class="cd-btn cd-btn-primary" href="product-detail.php?slug=<?php echo e($lp['slug']); ?>"><?= t('category.product_page') ?></a>
          <a class="cd-btn cd-btn-ghost" href="#detail-request"><?= t('product.request') ?></a>
        </div>
      </div>
      <?php if ($lp_specs): ?>
      <dl class="cd-product-specs" id="specs-<?php echo e($lp['slug']); ?>">
        <?php foreach ($lp_specs as $i => $spec): ?>
        <div class="cd-product-spec<?php echo $i >= $lp_visible ? ' is-extra' : ''; ?>">
          <dt><?php echo e(tl($spec, 'spec_key')); ?></dt>
          <dd><?php echo e(tl($spec, 'spec_value')); ?></dd>
        </div>
        <?php endforeach; ?>
      </dl>
      <?php if (!empty($lp['specs_preliminary'])): ?>
      <p class="cd-product-note"><?= t('product.preliminary_note') ?></p>
      <?php endif; ?>
      <?php if (count($lp_specs) > $lp_visible): ?>
      <button type="button" class="cd-spec-toggle" data-target="specs-<?php echo e($lp['slug']); ?>" data-more="<?= htmlspecialchars(t('category.show_all_n', ['n' => count($lp_specs)]), ENT_QUOTES, 'UTF-8') ?>" data-less="<?= t('category.show_fewer') ?>"><?= t('category.show_all_n', ['n' => count($lp_specs)]) ?></button>
      <?php endif; ?>
      <?php endif; ?>
    </div>
  </article>
  <?php endforeach; ?>
</section>
<?php else: ?>
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="cd-specs">
  <div class="cd-section-head">
    <h3><?php echo e($detail_page['specs_title']); ?></h3>
    <p><?php echo e($detail_page['specs_intro']); ?></p>
  </div>
  <div class="cd-spec-grid">
    <?php foreach ($detail_page['specs'] as $spec): ?>
    <div class="cd-spec-card">
      <div class="cd-spec-label"><?php echo e($spec[0]); ?></div>
      <div class="cd-spec-value"><?php echo e($spec[1]); ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="cd-request" id="detail-request">
  <div class="cd-request-card">
    <div class="cd-request-copy">
      <h3><?php echo e($detail_page['request_title']); ?></h3>
      <p><?php echo e($detail_page['request_intro']); ?></p>
      <ul class="cd-request-list">
        <?php foreach ($detail_page['request_points'] as $point): ?>
        <li><?php echo e($point); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="cd-request-form">
      <h3><?= t('product.product_request_form') ?></h3>
      <p><?= t('category.submit_your_requirement_for_this_product') ?></p>

      <?php if ($request_state['submitted']): ?>
      <div class="cd-alert cd-alert-success"><?= t('category.your_request_has_been_saved_successfully') ?></div>
      <?php elseif ($request_state['errors']): ?>
      <div class="cd-alert cd-alert-error"><?php echo e(implode(' ', $request_state['errors'])); ?></div>
      <?php endif; ?>

      <form method="POST" action="#detail-request">
        <div class="cd-form-grid">
          <div class="cd-field">
            <label for="full-name"><?= t('contact.full_name') ?></label>
            <input id="full-name" name="full_name" type="text" required value="<?php echo e($request_state['values']['full_name']); ?>" placeholder="<?= t('contact.your_full_name') ?>">
          </div>
          <div class="cd-field">
            <label for="organization"><?= t('product.organization') ?></label>
            <input id="organization" name="organization" type="text" value="<?php echo e($request_state['values']['organization']); ?>" placeholder="<?= t('product.company_or_institution') ?>">
          </div>
          <div class="cd-field">
            <label for="email"><?= t('contact.email_2') ?></label>
            <input id="email" name="email" type="email" required value="<?php echo e($request_state['values']['email']); ?>" placeholder="you@example.com">
          </div>
          <div class="cd-field">
            <label for="phone"><?= t('contact.phone') ?></label>
            <input id="phone" name="phone" type="tel" value="<?php echo e($request_state['values']['phone']); ?>" placeholder="<?= t('consultation.962_7x_xxx_xxxx') ?>">
          </div>
          <div class="cd-field">
            <label for="quantity"><?= t('product.requested_quantity') ?></label>
            <input id="quantity" name="quantity" type="number" min="1" value="<?php echo e($request_state['values']['quantity']); ?>">
          </div>
          <div class="cd-field">
            <label for="product-reference"><?= t('category.reference') ?></label>
            <input id="product-reference" type="text" value="<?php echo e($detail_page['reference']); ?>" readonly>
          </div>
          <div class="cd-field cd-field-full">
            <label for="message"><?= t('product.request_details') ?></label>
            <textarea id="message" name="message" required placeholder="<?= t('category.tell_us_about_the_use_case') ?>"><?php echo e($request_state['values']['message']); ?></textarea>
          </div>
          <div class="cd-field cd-field-full">
            <button type="submit" class="cd-submit"><?= t('product.send_product_request') ?></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<script>
function switchCategoryImage(button, src) {
  document.getElementById('cdMainPhoto').src = src;
  document.querySelectorAll('.cd-thumb').forEach(function (thumb) {
    thumb.classList.remove('active');
  });
  button.classList.add('active');
}
document.querySelectorAll('.cd-spec-toggle').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var list = document.getElementById(btn.getAttribute('data-target'));
    if (!list) return;
    var open = list.classList.toggle('show-all');
    btn.textContent = open ? btn.getAttribute('data-less') : btn.getAttribute('data-more');
  });
});
</script>

<?php include __DIR__ . '/footer.php'; ?>