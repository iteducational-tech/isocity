<?php
require_once __DIR__ . '/app/helpers/i18n.php';
require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/helpers/functions.php';

/* ── The catalog, from the database. When MySQL is unreachable the page keeps
      working: it falls back to the product lines and their landing pages. ── */
$_products_by_cat = [];
$_specs_by_product = [];
$_product_total = 0;
$_db_ok = false;
if ($_db = tryGetDB()) {
    try {
        $_cats = $_db->query(
            'SELECT c.* FROM categories c
             WHERE c.status = 1
               AND EXISTS (SELECT 1 FROM products p WHERE p.category_id = c.id AND p.status = 1)
             ORDER BY c.sort_order ASC, c.id ASC'
        )->fetchAll();
        $_prods = $_db->prepare(
            'SELECT * FROM products WHERE category_id = ? AND status = 1
             ORDER BY sort_order ASC, id ASC'
        );
        foreach ($_cats as $_cat) {
            $_prods->execute([$_cat['id']]);
            $_rows = $_prods->fetchAll();
            $_product_total += count($_rows);
            $_products_by_cat[] = ['category' => $_cat, 'products' => $_rows];
        }
        // every specification row, keyed by its English name, for the card highlights
        $_spec_rows = $_db->query(
            'SELECT s.product_id, s.spec_key, s.spec_key_ar, s.spec_value, s.spec_value_ar
               FROM product_specs s JOIN products p ON p.id = s.product_id
              WHERE p.status = 1 ORDER BY s.sort_order, s.id'
        )->fetchAll();
        foreach ($_spec_rows as $_row) {
            $_specs_by_product[$_row['product_id']][$_row['spec_key']] = $_row;
        }
        $_db_ok = true;
    } catch (Throwable $_e) {
        error_log('[ISO CITY products] ' . $_e->getMessage());
        $_db_ok = false;
    }
}

/* Which three rows of a specification sheet sum a device up, per category. */
$_highlight_keys = [
    'tablets'            => ['Screen', 'Processor', 'Memory'],
    'laptops'            => ['Screen', 'Processor', 'Memory'],
    'mini-pcs'           => ['Processor', 'Memory', 'Storage'],
    'edu-screens'        => ['Screen size', 'Resolution', 'Touches at once'],
    'monitors'           => ['Display', 'Refresh Rate', 'Ports'],
    'desktop-aio'        => ['Screen', 'Processor', 'Memory'],
    'education-products' => ['Board', 'Experiments', 'Projects', 'Age Range'],
];
$_cat_icons = [
    'tablets' => '📱', 'laptops' => '💻', 'mini-pcs' => '🧊', 'edu-screens' => '✍️',
    'monitors' => '📺', 'desktop-aio' => '🖥️', 'education-products' => '🧩',
];
$_pick_highlights = static function (array $specs, array $wanted): array {
    $picked = [];
    foreach ($wanted as $key) {
        if (isset($specs[$key])) {
            $picked[] = $specs[$key];
        }
        if (count($picked) === 3) {
            return $picked;
        }
    }
    foreach ($specs as $row) {           // top up from the head of the sheet
        if (count($picked) === 3) {
            break;
        }
        if (!in_array($row, $picked, true)) {
            $picked[] = $row;
        }
    }
    return $picked;
};

/* The lines shown when the database is down: each has its own landing page. */
$_fallback_lines = [
    ['icon' => '📱', 'name' => t('capacity.cat_tablets'),  'page' => 'tablets-details.php'],
    ['icon' => '💻', 'name' => t('capacity.cat_laptops'),  'page' => 'laptops-details.php'],
    ['icon' => '🧊', 'name' => t('capacity.cat_minipcs'),  'page' => 'mini-pcs-details.php'],
    ['icon' => '✍️', 'name' => t('capacity.cat_screens'),  'page' => 'screens-details.php'],
    ['icon' => '🖥️', 'name' => t('capacity.cat_aio'),      'page' => 'aio-details.php'],
    ['icon' => '🧩', 'name' => t('capacity.cat_kits'),     'page' => 'education-details.php'],
];

$page_title = t('products.page_title');
$page_description = t('products.meta_description');
$active_page = 'products';
$extra_css = <<<'CSS'
<style>
  /* ── PRODUCTS PAGE ── */
  .products-hero{background:linear-gradient(135deg,#0d1b3e 0%,#1a3a6e 50%,#0e2952 100%);padding-block:52px 44px;padding-inline:var(--edge);text-align:center;position:relative;overflow:hidden}
  .products-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(circle at 20% 10%,rgba(59,130,246,0.18),transparent 46%),radial-gradient(circle at 85% 90%,rgba(10,132,255,0.10),transparent 42%);pointer-events:none}
  .products-hero h1{font-family:'Rajdhani',sans-serif;font-size:40px;font-weight:700;color:#fff;position:relative;z-index:1;margin-bottom:10px}
  .products-hero h1 span{color:var(--brand-blue)}
  .products-hero p{font-size:14px;color:rgba(255,255,255,0.66);max-width:620px;margin:0 auto;line-height:1.75;position:relative;z-index:1}
  .products-chips{position:relative;z-index:1;display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:22px}
  .products-chip{display:inline-flex;align-items:center;gap:8px;padding:7px 16px;border-radius:999px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.16);color:#e5edfb;font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;letter-spacing:0.03em}
  .products-chip::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--brand-blue)}

  .breadcrumb{padding:10px 40px;font-size:11.5px;color:#888;border-bottom:1px solid #f0f0f0;background:#fafafa;display:flex;align-items:center;gap:6px}
  .breadcrumb a{color:#888;text-decoration:none}
  .breadcrumb a:hover{color:var(--brand-blue)}
  .breadcrumb-sep{color:#ccc;font-size:10px}
  .breadcrumb span{color:#333;font-weight:600}

  .products-container{padding-block:36px 56px}

  /* Jump-to-category bar */
  .cat-nav{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:36px;padding:14px 16px;background:#fff;border:1px solid #e8ebf0;border-radius:12px}
  .cat-nav-label{font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#8a93a3;margin-inline-end:6px}
  .cat-nav a{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;border-radius:999px;background:#f3f6fb;border:1px solid #e3e9f3;color:#1f2937;font-family:'Rajdhani',sans-serif;font-size:13.5px;font-weight:700;text-decoration:none;transition:background .2s,border-color .2s,color .2s}
  .cat-nav a:hover{background:#e8f0fe;border-color:#bcd3fb;color:var(--brand-blue-strong)}
  .cat-nav a small{font-family:'Exo 2',sans-serif;font-size:11px;font-weight:600;color:#8a93a3}

  /* Category section */
  .cat-section{scroll-margin-top:96px;margin-bottom:48px}
  .cat-header{display:flex;align-items:center;gap:14px;margin-bottom:22px;padding-bottom:14px;border-bottom:2px solid #e8e8e8}
  .cat-icon{width:48px;height:48px;background:var(--brand-blue);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0}
  .cat-title{font-family:'Rajdhani',sans-serif;font-size:26px;font-weight:700;color:#111;line-height:1.2}
  .cat-count{font-size:12px;color:#888;font-weight:400}
  .cat-more{margin-inline-start:auto;font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;color:var(--brand-blue-strong);text-decoration:none;white-space:nowrap}
  .cat-more:hover{text-decoration:underline}

  /* Product items grid */
  .items-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:18px}
  .item-card{background:#fff;border:1px solid #e8e8e8;border-radius:10px;overflow:hidden;transition:box-shadow .25s,transform .2s,border-color .2s;display:flex;flex-direction:column}
  .item-card:hover{box-shadow:0 6px 28px rgba(26,111,196,0.13);transform:translateY(-3px);border-color:#c8d8ef}
  .item-card-img{height:180px;background:#f7f8fa;display:flex;align-items:center;justify-content:center;border-bottom:1px solid #f0f0f0;overflow:hidden;position:relative}
  .item-card-img img{max-width:85%;max-height:85%;object-fit:contain}
  .item-card-img .placeholder{font-size:56px;opacity:0.5}
  .item-card-flag{position:absolute;top:10px;inset-inline-start:10px;padding:3px 10px;border-radius:999px;background:#fff7e6;border:1px solid #f5d48a;color:#8a5a00;font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;letter-spacing:0.03em}
  .item-card-body{padding:16px;flex:1;display:flex;flex-direction:column}
  .item-card-name{font-family:'Rajdhani',sans-serif;font-size:17px;font-weight:700;color:#111;margin-bottom:4px;line-height:1.3}
  .item-card-model{font-size:11px;color:#999;margin-bottom:10px;letter-spacing:0.04em}
  .item-specs{list-style:none;margin:2px 0 14px;padding:0;display:grid;gap:6px}
  .item-specs li{font-family:'Exo 2',sans-serif;font-size:12px;line-height:1.5;color:#4b5563;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
  .item-specs li b{color:#111827;font-weight:600}
  .item-card-cta{margin-top:auto;display:flex;gap:8px}
  .item-btn{flex:1;text-align:center;padding:9px 0;font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;text-decoration:none;border-radius:6px;cursor:pointer;transition:background .2s,border-color .2s,color .2s}
  .item-btn-primary{background:var(--brand-blue);color:#fff;border:1px solid var(--brand-blue)}
  .item-btn-primary:hover{background:#1558a0;border-color:#1558a0}
  .item-btn-outline{background:transparent;color:#555;border:1px solid #d6dbe4}
  .item-btn-outline:hover{border-color:var(--brand-blue);color:var(--brand-blue)}

  /* Fallback lines (database unavailable) */
  .lines-note{font-family:'Exo 2',sans-serif;font-size:13.5px;color:#667085;line-height:1.7;margin-bottom:22px;text-align:center}
  .line-card{display:flex;align-items:center;gap:14px;padding:20px;background:#fff;border:1px solid #e8e8e8;border-radius:10px;text-decoration:none;color:inherit;transition:box-shadow .25s,transform .2s,border-color .2s}
  .line-card:hover{box-shadow:0 6px 28px rgba(26,111,196,0.13);transform:translateY(-3px);border-color:#c8d8ef}
  .line-card strong{display:block;font-family:'Rajdhani',sans-serif;font-size:18px;font-weight:700;color:#111}
  .line-card span.go{font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:var(--brand-blue-strong)}

  /* How ordering works */
  .how-section{background:#f5f7fb;padding-block:56px}
  .how-head{text-align:center;max-width:640px;margin:0 auto 30px}
  .how-head h2{font-family:'Rajdhani',sans-serif;font-size:30px;font-weight:700;color:#0a0f1c;margin-bottom:8px;line-height:1.2}
  .how-head p{font-family:'Exo 2',sans-serif;font-size:14px;color:#667085;line-height:1.7}
  .how-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
  .how-step{background:#fff;border:1px solid #e6e9ef;border-radius:14px;padding:22px 20px}
  .how-step-num{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;display:flex;align-items:center;justify-content:center;font-family:'Rajdhani',sans-serif;font-size:15px;font-weight:700;margin-bottom:14px}
  .how-step h3{font-family:'Rajdhani',sans-serif;font-size:17px;font-weight:700;color:#0a0f1c;margin-bottom:6px;line-height:1.25}
  .how-step p{font-family:'Exo 2',sans-serif;font-size:13px;color:#5f6470;line-height:1.7}

  .capacity-section{background:#fff;padding-block:56px}

  /* OEM call to action */
  .oem-cta{background:linear-gradient(135deg,#0a1020 0%,#1a2a4e 50%,#0e1d3a 100%);padding-block:56px;text-align:center}
  .oem-cta h2{font-family:'Rajdhani',sans-serif;font-size:30px;font-weight:700;color:#fff;margin-bottom:10px;line-height:1.2}
  .oem-cta p{font-family:'Exo 2',sans-serif;font-size:14px;color:rgba(255,255,255,0.62);line-height:1.8;max-width:640px;margin:0 auto 24px}
  .oem-cta-btns{display:flex;flex-wrap:wrap;gap:12px;justify-content:center}
  .oem-btn{display:inline-block;padding:12px 28px;border-radius:8px;font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;text-decoration:none;transition:transform .15s,background .2s,border-color .2s}
  .oem-btn:hover{transform:translateY(-2px)}
  .oem-btn-fill{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff}
  .oem-btn-ghost{color:#fff;border:1.5px solid rgba(255,255,255,0.35)}
  .oem-btn-ghost:hover{border-color:rgba(255,255,255,0.7);background:rgba(255,255,255,0.06)}

  /* ── RESPONSIVE ── */
  @media(max-width:960px){
    .how-grid{grid-template-columns:repeat(2,1fr)}
  }
  @media(max-width:768px){
    .products-hero{padding-block:36px 32px}
    .products-hero h1{font-size:30px}
    .breadcrumb{padding:10px 16px}
    .products-container{padding-block:28px 40px}
    .how-section,.capacity-section,.oem-cta{padding-block:44px}
    .how-head h2,.oem-cta h2{font-size:24px}
  }
  @media(max-width:480px){
    .products-hero h1{font-size:24px}
    .cat-header{flex-wrap:wrap;gap:10px}
    .cat-more{margin-inline-start:0;flex-basis:100%}
    .how-grid{grid-template-columns:1fr}
  }
</style>
CSS;
include 'includes/header.php';
?>

<!-- BREADCRUMB -->
<div class="breadcrumb">
  <a href="index.php"><?= t('header.home') ?></a>
  <span class="breadcrumb-sep">›</span>
  <span><?= t('products.all_products') ?></span>
</div>

<!-- HERO -->
<section class="products-hero">
  <h1 data-split><?= t('products.our_products') ?></h1>
  <p><?= t('products.explore_iso_city_s_complete_product') ?></p>
  <div class="products-chips">
    <?php if ($_db_ok && $_product_total): ?>
    <span class="products-chip"><?= tn('products.models', $_product_total) ?></span>
    <span class="products-chip"><?= tn('products.cats', count($_products_by_cat)) ?></span>
    <?php endif; ?>
    <span class="products-chip"><?= t('products.chip_specs') ?></span>
    <span class="products-chip"><?= t('products.chip_made') ?></span>
  </div>
</section>

<!-- PRODUCTS -->
<div class="products-container">

<?php if ($_db_ok && $_products_by_cat): ?>
  <div class="cat-nav" role="navigation" aria-label="<?= t('products.jump_to') ?>">
    <span class="cat-nav-label"><?= t('products.jump_to') ?></span>
    <?php foreach ($_products_by_cat as $_group): ?>
    <a href="#cat-<?= e($_group['category']['slug']) ?>"><?= e(tl($_group['category'], 'name')) ?> <small><?= count($_group['products']) ?></small></a>
    <?php endforeach; ?>
  </div>

<?php foreach ($_products_by_cat as $_group):
    $_cat   = $_group['category'];
    $_prods = $_group['products'];
    $_landing = categoryLandingPage($_cat['slug']); ?>
  <div class="cat-section" id="cat-<?= e($_cat['slug']) ?>">
    <div class="cat-header">
      <div class="cat-icon"><?= $_cat_icons[$_cat['slug']] ?? '📦' ?></div>
      <div>
        <div class="cat-title"><?= e(tl($_cat, 'name')) ?></div>
        <div class="cat-count"><?= tn('products.count', count($_prods)) ?></div>
      </div>
      <?php if ($_landing !== 'products.php'): ?>
      <a class="cat-more" href="<?= e($_landing) ?>"><?= t('products.line_overview') ?></a>
      <?php endif; ?>
    </div>
    <div class="items-grid">
      <?php foreach ($_prods as $_p):
          $_highlights = $_pick_highlights($_specs_by_product[$_p['id']] ?? [], $_highlight_keys[$_cat['slug']] ?? []); ?>
      <div class="item-card">
        <a class="item-card-img" href="product-detail.php?slug=<?= urlencode($_p['slug']) ?>" tabindex="-1" aria-hidden="true">
          <?php if ($_p['main_image']): ?>
          <img src="<?= e(imgUrl($_p['main_image'])) ?>" alt="<?= e(tl($_p, 'name')) ?>" loading="lazy">
          <?php else: ?>
          <div class="placeholder">📦</div>
          <?php endif; ?>
          <?php if (!empty($_p['specs_preliminary'])): ?>
          <span class="item-card-flag"><?= t('products.preliminary_tag') ?></span>
          <?php endif; ?>
        </a>
        <div class="item-card-body">
          <div class="item-card-name"><?= e(tl($_p, 'name')) ?></div>
          <?php if ($_p['model']): ?>
          <div class="item-card-model"><?= e($_p['model']) ?></div>
          <?php endif; ?>
          <?php if ($_highlights): ?>
          <ul class="item-specs">
            <?php foreach ($_highlights as $_h): ?>
            <li><b><?= e(tl($_h, 'spec_key')) ?>:</b> <?= e(tl($_h, 'spec_value')) ?></li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
          <div class="item-card-cta">
            <a href="product-detail.php?slug=<?= urlencode($_p['slug']) ?>" class="item-btn item-btn-primary"><?= t('products.view_details') ?></a>
            <a href="product-detail.php?slug=<?= urlencode($_p['slug']) ?>#product-request" class="item-btn item-btn-outline"><?= t('products.enquire') ?></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endforeach; ?>

<?php else: ?>
  <!-- Catalog fallback: the database is unreachable, so link the product lines -->
  <p class="lines-note"><?= t('products.fallback_note') ?></p>
  <div class="items-grid">
    <?php foreach ($_fallback_lines as $_line): ?>
    <a class="line-card" href="<?= e($_line['page']) ?>">
      <div class="cat-icon"><?= $_line['icon'] ?></div>
      <div>
        <strong><?= e($_line['name']) ?></strong>
        <span class="go"><?= t('products.line_overview') ?></span>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

</div><!-- /products-container -->

<!-- HOW ORDERING WORKS -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="how-section">
  <div class="page-inner">
    <div class="how-head">
      <h2 data-split><?= t('products.how_title') ?></h2>
      <p><?= t('products.how_sub') ?></p>
    </div>
    <div class="how-grid">
      <div class="how-step">
        <div class="how-step-num">1</div>
        <h3><?= t('products.how_1_title') ?></h3>
        <p><?= t('products.how_1_text') ?></p>
      </div>
      <div class="how-step">
        <div class="how-step-num">2</div>
        <h3><?= t('products.how_2_title') ?></h3>
        <p><?= t('products.how_2_text') ?></p>
      </div>
      <div class="how-step">
        <div class="how-step-num">3</div>
        <h3><?= t('products.how_3_title') ?></h3>
        <p><?= t('products.how_3_text') ?></p>
      </div>
      <div class="how-step">
        <div class="how-step-num">4</div>
        <h3><?= t('products.how_4_title') ?></h3>
        <p><?= t('products.how_4_text') ?></p>
      </div>
    </div>
  </div>
</section>

<!-- PRODUCTION CAPACITY -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="capacity-section" id="capacity">
  <div class="page-inner">
    <?php include __DIR__ . '/includes/capacity-table.php'; ?>
  </div>
</section>

<!-- OEM / WHITE-LABEL -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="oem-cta">
  <div class="page-inner">
    <h2 data-split><?= t('products.oem_title') ?></h2>
    <p><?= t('products.oem_text') ?></p>
    <div class="oem-cta-btns">
      <a class="oem-btn oem-btn-fill" href="consultation.php"><?= t('solutions.request_a_consultation') ?></a>
      <a class="oem-btn oem-btn-ghost" href="partnerships.php"><?= t('products.oem_models') ?></a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
