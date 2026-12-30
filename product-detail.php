<?php
require_once __DIR__ . '/app/helpers/i18n.php';
require_once __DIR__ . '/app/config/database.php';
require_once __DIR__ . '/app/helpers/functions.php';
require_once __DIR__ . '/app/helpers/seo.php';

/* ── Resolve the product from the database by its slug ── */
$slug = isset($_GET['slug']) ? trim((string)$_GET['slug']) : '';
$prod   = null;
$related = [];

// Database lookup by slug. With MySQL down the visitor lands on the catalog,
// which still lists the product lines.
if ($slug !== '' && ($_pdb = tryGetDB())) {
    try {
        $_pstmt  = $_pdb->prepare(
            'SELECT p.*, c.name_en AS cat_name, c.name_ar AS cat_name_ar, c.slug AS cat_slug FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = ? AND p.status = 1 LIMIT 1'
        );
        $_pstmt->execute([$slug]);
        $_prow = $_pstmt->fetch();
        if ($_prow) {
            // Fetch specs
            $_specs = $_pdb->prepare('SELECT spec_key, spec_key_ar, spec_value, spec_value_ar FROM product_specs WHERE product_id = ? ORDER BY sort_order');
            $_specs->execute([$_prow['id']]);
            $_specsArr = [];
            foreach ($_specs->fetchAll() as $_s) {
                $_specsArr[] = [tl($_s, 'spec_key'), tl($_s, 'spec_value')];
            }
            // Fetch gallery
            $_gallery = $_pdb->prepare('SELECT image FROM product_images WHERE product_id = ? ORDER BY sort_order');
            $_gallery->execute([$_prow['id']]);
            $_galleryArr = array_column($_gallery->fetchAll(), 'image');
            if ($_prow['main_image']) array_unshift($_galleryArr, $_prow['main_image']);
            if (empty($_galleryArr)) $_galleryArr = ['https://placehold.co/640x480/e2e8f0/94a3b8?text=No+Image'];

            // Fetch related products (same category)
            $_relStmt = $_pdb->prepare(
                'SELECT * FROM products WHERE category_id = ? AND id != ? AND status = 1
                 ORDER BY sort_order ASC LIMIT 3'
            );
            $_relStmt->execute([$_prow['category_id'], $_prow['id']]);
            foreach ($_relStmt->fetchAll() as $_r) {
                $related[$_r['slug']] = [
                    'name'        => tl($_r, 'name'),
                    'cat'         => $_prow['cat_name'] ?? '',
                    'series'      => '',
                    'badge'       => $_r['is_featured'] ? t('product.featured') : '',
                    'badge_color' => 'blue',
                    'price'       => $_r['price'] ?? 0,
                    'img'         => $_r['main_image'] ?: 'https://placehold.co/640x480/e2e8f0/94a3b8?text=No+Image',
                    'slug'        => $_r['slug'],
                ];
            }

            $prod = [
                'name'        => tl($_prow, 'name'),
                'cat'         => $_prow['cat_name'] ?? '',
                'cat_label'   => tl($_prow, 'cat_name'),
                'cat_slug'    => (string)($_prow['cat_slug'] ?? ''),
                'model'       => (string)($_prow['model'] ?? ''),
                'preliminary' => !empty($_prow['specs_preliminary']),
                'series'      => tl($_prow, 'short_description'),
                'badge'       => $_prow['is_featured'] ? t('product.featured') : '',
                'badge_color' => 'blue',
                'price'       => $_prow['price'] ?? 0,
                'rating'      => 4,
                'reviews'     => 0,
                'img'         => $_galleryArr[0],
                'gallery'     => $_galleryArr,
                'desc'        => nl2br(htmlspecialchars(tl($_prow, 'description') ?: tl($_prow, 'short_description'), ENT_QUOTES, 'UTF-8')),
                'specs'       => $_specsArr,
                'related'     => array_keys($related),
                '_db'         => true,
            ];
        }
    } catch (Throwable $_e) {
        error_log('[ISO CITY product] ' . $_e->getMessage());
        $prod = null;
    }
}

  $local_galleries = [
    'tablets' => [
      'assets/tablet/tablets.png',
      'assets/tablet/WhatsApp Image 2026-04-24 at 3.23.28 PM (1).jpeg',
      'assets/tablet/WhatsApp Image 2026-04-24 at 3.23.29 PM (1).jpeg',
    ],
    'laptops' => [
      'assets/laptop/laptops.png',
      'assets/laptop/laptops_2.jpeg',
      'assets/laptop/WhatsApp Image 2026-04-23 at 5.46.55 PM (2).jpeg',
    ],
    'mini pcs' => [
      'uploads/products/img_6b33548f317ee5.05176198.png',
      'assets/minipc/WhatsApp Image 2026-04-23 at 5.46.53 PM.jpeg',
      'assets/minipc/WhatsApp Image 2026-04-24 at 3.23.28 PM.jpeg',
    ],
    'desktops' => [
      'assets/cpu.jpg',
      'assets/products.png',
      'assets/minipc/mini_pc.png',
    ],
    'screens' => [
      'assets/edu__screen/edu_screens.png',
      'assets/edu__screen/WhatsApp Image 2026-04-23 at 5.46.55 PM.jpeg',
      'assets/monitor/WhatsApp Image 2026-04-24 at 3.23.30 PM (1).jpeg',
    ],
    'monitors' => [
      'assets/monitor/WhatsApp Image 2026-04-23 at 5.46.54 PM (2).jpeg',
      'assets/monitor/WhatsApp Image 2026-04-23 at 5.46.55 PM (1).jpeg',
      'assets/monitor/WhatsApp Image 2026-04-24 at 3.23.30 PM (1).jpeg',
    ],
    'education' => [
      'assets/development.png',
      'assets/ai.png',
      'assets/ai2.png',
    ],
  ];
  // DB category names that differ from the gallery keys above
  $local_galleries['edu screens']   = $local_galleries['screens'];
  $local_galleries['desktop / aio'] = $local_galleries['desktops'];
  $local_galleries['education products'] = $local_galleries['education'];

  $resolve_local_product_image = static function (array $product) use ($local_galleries): string {
    $category_key = strtolower((string)($product['cat'] ?? ''));
    if (isset($local_galleries[$category_key][0])) {
      return $local_galleries[$category_key][0];
    }

    return (string)($product['img'] ?? '');
  };

// Neither found
if (!$prod) {
    header('Location: products.php');
    exit;
}

  $gallery_key = strtolower((string)($prod['cat'] ?? ''));
  if (isset($local_galleries[$gallery_key])) {
    $prod['gallery'] = $local_galleries[$gallery_key];
    $prod['img'] = $resolve_local_product_image($prod);
}

$product_reference = $slug;
  $request_state = processProductRequestForm([
    'source_page'       => 'product-detail.php',
    'product_name'      => $prod['name'],
    'product_reference' => $product_reference,
    'product_category'  => $prod['cat'] ?? '',
  ]);
$product_desc_html = (string)$prod['desc'];

$page_title  = $prod['name'] . ' — ISO CITY';
$page_description = $prod['name'] . ($prod['series'] !== '' ? ' — ' . $prod['series'] : '');
$page_image  = (string)$prod['img'];
$page_og_type = 'product';
$page_jsonld = [[
    '@context' => 'https://schema.org',
    '@type'    => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => t('product.products'), 'item' => page_address('products.php', current_lang())],
        ['@type' => 'ListItem', 'position' => 2, 'name' => (string)($prod['cat_label'] ?? $prod['cat']), 'item' => page_address('products.php', current_lang()) . '#cat-' . ($prod['cat_slug'] ?? '')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $prod['name']],
    ],
]];
$active_page = 'products';

$extra_css = <<<'CSS'
<style>
/* ───── DETAIL HERO ───── */
.pd-hero{background:linear-gradient(135deg,#0a1020 0%,#1a2a4e 50%,#0e1d3a 100%);padding-block:80px 16px;padding-inline:var(--edge);text-align:center;}
.pd-breadcrumb{font-family:'Exo 2',sans-serif;font-size:13px;color:rgba(255,255,255,.4);margin-bottom:0;}
.pd-breadcrumb a{color:rgba(255,255,255,.55);text-decoration:none;transition:color .2s;}
.pd-breadcrumb a:hover{color:#3b82f6;}

/* ───── PRODUCT LAYOUT ───── */
.pd-wrap{max-width:1160px;margin:0 auto;padding:36px 24px 60px;display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start;}
.pd-gallery{position:sticky;top:80px;}
.pd-main-img{width:100%;border-radius:16px;overflow:hidden;background:#f1f4f9;aspect-ratio:4/3;}
.pd-main-img img{width:100%;height:100%;object-fit:cover;display:block;}
.pd-thumbs{display:flex;gap:10px;margin-top:12px;}
.pd-thumb{width:72px;height:54px;border-radius:10px;overflow:hidden;cursor:pointer;border:2px solid transparent;transition:border-color .2s;background:#f1f4f9;}
.pd-thumb.active,.pd-thumb:hover{border-color:#3b82f6;}
.pd-thumb img{width:100%;height:100%;object-fit:cover;}

/* ───── INFO COLUMN ───── */
.pd-info{}
.pd-badge{display:inline-block;font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;padding:4px 12px;border-radius:6px;color:#fff;letter-spacing:.04em;text-transform:uppercase;margin-bottom:10px;}
.pd-badge.green{background:#3b82f6;} .pd-badge.red{background:#c0392b;} .pd-badge.blue{background:#1a6fc4;} .pd-badge.yellow{background:#f5c518;color:#1a1a1a;} .pd-badge.dark{background:#111;} .pd-badge.purple{background:#7B2FBE;}
.pd-series{font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:600;color:#3b82f6;letter-spacing:.08em;text-transform:uppercase;margin-bottom:4px;}
.pd-name{font-family:'Rajdhani',sans-serif;font-size:28px;font-weight:700;color:#0f172a;line-height:1.2;margin-bottom:8px;}
.pd-sku{font-family:'Exo 2',sans-serif;font-size:12px;color:#94a3b8;margin-bottom:14px;}
.pd-prelim{margin:0 0 12px;padding:10px 14px;border-radius:8px;background:#fff7e6;border:1px solid #f5d48a;color:#8a5a00;font-family:'Exo 2',sans-serif;font-size:12.5px;line-height:1.6;}
.pd-desc{font-family:'Exo 2',sans-serif;font-size:14px;color:#475569;line-height:1.75;margin-bottom:24px;}
.pd-actions{display:flex;gap:10px;margin-bottom:28px;}
.pd-btn-primary{flex:1;font-family:'Rajdhani',sans-serif;font-size:15px;font-weight:700;padding:14px 24px;border:none;border-radius:12px;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;cursor:pointer;transition:opacity .2s,transform .15s;letter-spacing:.03em;text-decoration:none;text-align:center;}
.pd-btn-primary:hover{opacity:.9;transform:translateY(-1px);}

/* ───── REQUEST FORM ───── */
.pd-request{max-width:1160px;margin:0 auto 60px;padding:0 24px;}
.pd-request-card{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);gap:28px;background:#fff;border:1px solid #e8ecf2;border-radius:20px;box-shadow:0 16px 36px rgba(15,23,42,.06);overflow:hidden;}
.pd-request-copy{padding:30px 30px 32px;background:linear-gradient(180deg,#f8fbff 0%,#eef5ff 100%);}
.pd-request-kicker{display:inline-block;font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#3b82f6;margin-bottom:12px;}
.pd-request-copy h3{font-family:'Rajdhani',sans-serif;font-size:28px;font-weight:700;color:#0f172a;line-height:1.15;margin-bottom:12px;}
.pd-request-copy p{font-family:'Exo 2',sans-serif;font-size:14px;line-height:1.75;color:#475569;margin-bottom:20px;}
.pd-request-list{list-style:none;margin:0;padding:0;display:grid;gap:10px;}
.pd-request-list li{font-family:'Exo 2',sans-serif;font-size:13px;color:#334155;padding-inline-start:18px;position:relative;}
.pd-request-list li::before{content:'•';position:absolute;left:0;color:#3b82f6;font-size:16px;line-height:1;top:0;}
.pd-request-form{padding:30px;}
.pd-request-form h3{font-family:'Rajdhani',sans-serif;font-size:24px;font-weight:700;color:#0f172a;margin-bottom:4px;}
.pd-request-form > p{font-family:'Exo 2',sans-serif;font-size:13px;color:#64748b;margin-bottom:22px;}
.pd-alert{border-radius:12px;padding:14px 16px;font-family:'Exo 2',sans-serif;font-size:13px;line-height:1.6;margin-bottom:18px;}
.pd-alert-success{background:#eaf2ff;border:1px solid #bfdbfe;color:#1e3a8a;}
.pd-alert-error{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;}
.pd-request-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.pd-field{display:flex;flex-direction:column;gap:6px;margin-bottom:14px;}
.pd-field label{font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#334155;}
.pd-field input,.pd-field textarea{width:100%;border:1px solid #dbe3ee;border-radius:12px;padding:12px 14px;background:#f8fafc;color:#0f172a;font-family:'Exo 2',sans-serif;font-size:13px;outline:none;transition:border-color .2s, box-shadow .2s;}
.pd-field input:focus,.pd-field textarea:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.12);}
.pd-field textarea{min-height:126px;resize:vertical;}
.pd-field-full{grid-column:1 / -1;}
.pd-submit{width:100%;border:none;border-radius:12px;padding:14px 18px;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;font-family:'Rajdhani',sans-serif;font-size:15px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;cursor:pointer;transition:opacity .2s, transform .15s;}
.pd-submit:hover{opacity:.94;transform:translateY(-1px);}

/* ───── SPECS TABLE ───── */
.pd-specs{margin-bottom:28px;}
.pd-specs h3{font-family:'Rajdhani',sans-serif;font-size:17px;font-weight:700;color:#0f172a;margin-bottom:12px;}
.pd-specs table{width:100%;border-collapse:collapse;font-family:'Exo 2',sans-serif;font-size:13px;}
.pd-specs tr{border-bottom:1px solid #f0f2f7;}
.pd-specs td{padding:10px 12px;vertical-align:top;}
.pd-specs td:first-child{font-weight:600;color:#334155;width:140px;white-space:nowrap;}
.pd-specs td:last-child{color:#475569;}

/* ───── RELATED PRODUCTS ───── */
.pd-related{max-width:1160px;margin:0 auto;padding:0 24px 60px;}
.pd-related h3{font-family:'Rajdhani',sans-serif;font-size:20px;font-weight:700;color:#0f172a;margin-bottom:20px;}
.pd-related-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px;}
.pd-rel-card{background:#fff;border-radius:14px;overflow:hidden;border:1px solid #e8ecf2;transition:transform .25s,box-shadow .25s;text-decoration:none;color:inherit;display:block;}
.pd-rel-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,0,0,.07);}
.pd-rel-img{height:160px;overflow:hidden;background:#f1f4f9;}
.pd-rel-img img{width:100%;height:100%;object-fit:cover;}
.pd-rel-body{padding:14px 16px;}
.pd-rel-series{font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:600;color:#3b82f6;letter-spacing:.08em;text-transform:uppercase;}
.pd-rel-name{font-family:'Rajdhani',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:4px 0 8px;line-height:1.3;}
.pd-rel-link{font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;color:#2563eb;letter-spacing:.06em;text-transform:uppercase;}

/* ───── RESPONSIVE ───── */
@media(max-width:960px){.pd-hero{padding-block:70px 14px;padding-inline:var(--edge);} .pd-wrap{grid-template-columns:1fr;gap:32px;} .pd-gallery{position:static;} .pd-request-card{grid-template-columns:1fr;}}
@media(max-width:640px){.pd-name{font-size:22px;} .pd-wrap{padding:24px 16px 40px;} .pd-related{padding:0 16px 40px;} .pd-request{padding:0 16px;} .pd-request-copy,.pd-request-form{padding:22px 18px;} .pd-request-grid{grid-template-columns:1fr;} .pd-specs td:first-child{width:110px;} .pd-actions{flex-direction:column;}}
</style>
CSS;

include 'includes/header.php';
?>

<!-- ───── BREADCRUMB HERO ───── -->
<section class="pd-hero">
  <p class="pd-breadcrumb">
    <a href="products.php"><?= t('product.products') ?></a> &nbsp;/&nbsp;
    <a href="products.php#cat-<?php echo htmlspecialchars($prod['cat_slug'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($prod['cat_label'] ?? $prod['cat']); ?></a> &nbsp;/&nbsp;
    <?php echo htmlspecialchars($prod['name']); ?>
  </p>
</section>

<!-- ───── PRODUCT DETAIL ───── -->
<div class="pd-wrap">
  <!-- Gallery -->
  <div class="pd-gallery">
    <div class="pd-main-img" id="pdMainImg">
      <img src="<?php echo htmlspecialchars(asset_url($prod['img'])); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" id="pdMainPhoto">
    </div>
    <?php if (count($prod['gallery']) > 1): ?>
    <div class="pd-thumbs">
      <?php foreach ($prod['gallery'] as $gi => $gimg): ?>
      <div class="pd-thumb<?php echo $gi===0?' active':''; ?>" onclick="switchImg(this,'<?php echo htmlspecialchars(asset_url($gimg), ENT_QUOTES); ?>')">
        <img src="<?php echo htmlspecialchars(asset_url($gimg)); ?>" alt="<?php echo htmlspecialchars(t('product.image_view', ['n' => $gi + 1]), ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Info -->
  <div class="pd-info">
    <?php if ($prod['badge']): ?>
    <span class="pd-badge <?php echo htmlspecialchars($prod['badge_color']); ?>"><?php echo htmlspecialchars($prod['badge']); ?></span>
    <?php endif; ?>
    <div class="pd-series"><?php echo htmlspecialchars($prod['series']); ?></div>
    <h1 data-split class="pd-name"><?php echo htmlspecialchars($prod['name']); ?></h1>
    <div class="pd-sku"><?= t('product.reference') ?> <?php echo htmlspecialchars($product_reference); ?></div>

    <div class="pd-desc"><?php echo $product_desc_html; ?></div>

    <div class="pd-actions">
      <a href="#product-request" class="pd-btn-primary"><?= t('product.request_this_product') ?></a>
    </div>

    <!-- Specs -->
    <div class="pd-specs">
      <h3><?= t('inquiry.technical_specifications') ?></h3>
      <?php if (!empty($prod['preliminary'])): ?>
      <p class="pd-prelim"><?= t('product.preliminary_note') ?></p>
      <?php endif; ?>
      <table>
        <?php foreach ($prod['specs'] as $sp): ?>
        <tr><td><?php echo htmlspecialchars($sp[0]); ?></td><td><?php echo htmlspecialchars($sp[1]); ?></td></tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>

<div class="pd-request" id="product-request">
  <div class="pd-request-card">
    <div class="pd-request-copy">
      <span class="pd-request-kicker"><?= t('product.request_product') ?></span>
      <h3><?= t('product.request') ?> <?php echo htmlspecialchars($prod['name']); ?></h3>
      <p><?= t('product.use_this_form_to_ask_for') ?></p>
      <ul class="pd-request-list">
        <li><?= t('product.share_the_quantity_and_use_case') ?></li>
        <li><?= t('product.request_school_enterprise_or_project_spe') ?></li>
        <li><?= t('product.receive_follow_up_from_the_sales') ?></li>
      </ul>
    </div>
    <div class="pd-request-form">
      <h3><?= t('product.product_request_form') ?></h3>
      <p><?= t('product.tell_us_what_you_need_and') ?></p>

      <?php if ($request_state['submitted']): ?>
      <div class="pd-alert pd-alert-success"><?= t('product.your_request_for') ?> <?php echo htmlspecialchars($prod['name']); ?> <?= t('product.has_been_received_our_team_will') ?></div>
      <?php elseif ($request_state['errors']): ?>
      <div class="pd-alert pd-alert-error"><?php echo htmlspecialchars(implode(' ', $request_state['errors']), ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <form method="POST" action="#product-request">
        <div class="pd-request-grid">
          <div class="pd-field">
            <label for="pd-full-name"><?= t('contact.full_name') ?></label>
            <input id="pd-full-name" name="full_name" type="text" required value="<?php echo htmlspecialchars($request_state['values']['full_name'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?= t('contact.your_full_name') ?>">
          </div>
          <div class="pd-field">
            <label for="pd-organization"><?= t('product.organization') ?></label>
            <input id="pd-organization" name="organization" type="text" value="<?php echo htmlspecialchars($request_state['values']['organization'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?= t('product.company_or_institution') ?>">
          </div>
          <div class="pd-field">
            <label for="pd-email"><?= t('contact.email_2') ?></label>
            <input id="pd-email" name="email" type="email" required value="<?php echo htmlspecialchars($request_state['values']['email'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="you@example.com">
          </div>
          <div class="pd-field">
            <label for="pd-phone"><?= t('contact.phone') ?></label>
            <input id="pd-phone" name="phone" type="tel" value="<?php echo htmlspecialchars($request_state['values']['phone'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="<?= t('consultation.962_7x_xxx_xxxx') ?>">
          </div>
          <div class="pd-field">
            <label for="pd-quantity"><?= t('product.requested_quantity') ?></label>
            <input id="pd-quantity" name="quantity" type="number" min="1" value="<?php echo htmlspecialchars($request_state['values']['quantity'], ENT_QUOTES, 'UTF-8'); ?>">
          </div>
          <div class="pd-field">
            <label for="pd-product-ref"><?= t('product.product_reference') ?></label>
            <input id="pd-product-ref" type="text" value="<?php echo htmlspecialchars($product_reference, ENT_QUOTES, 'UTF-8'); ?>" readonly>
          </div>
          <div class="pd-field pd-field-full">
            <label for="pd-message"><?= t('product.request_details') ?></label>
            <textarea id="pd-message" name="message" required placeholder="<?= t('product.tell_us_about_your_use_case') ?>"><?php echo htmlspecialchars($request_state['values']['message'], ENT_QUOTES, 'UTF-8'); ?></textarea>
          </div>
          <div class="pd-field pd-field-full">
            <button type="submit" class="pd-submit"><?= t('product.send_product_request') ?></button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ───── RELATED PRODUCTS ───── -->
<?php if ($related): ?>
<div class="pd-related">
  <h3><?= t('product.you_may_also_like') ?></h3>
  <div class="pd-related-grid">
    <?php foreach ($related as $rsku => $rp): ?>
    <?php $_rlink = 'product-detail.php?slug=' . urlencode($rp['slug'] ?? $rsku); ?>
    <?php $_rimg = $resolve_local_product_image($rp); ?>
    <a href="<?php echo $_rlink; ?>" class="pd-rel-card">
      <div class="pd-rel-img"><img src="<?php echo htmlspecialchars(asset_url($_rimg)); ?>" alt="<?php echo htmlspecialchars($rp['name']); ?>" loading="lazy"></div>
      <div class="pd-rel-body">
        <div class="pd-rel-series"><?php echo htmlspecialchars($rp['series']); ?></div>
        <div class="pd-rel-name"><?php echo htmlspecialchars($rp['name']); ?></div>
        <div class="pd-rel-link"><?= t('products.view_details') ?></div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<script>
/* Gallery switch */
function switchImg(thumb, src){
  document.getElementById('pdMainPhoto').src = src;
  document.querySelectorAll('.pd-thumb').forEach(function(t){t.classList.remove('active');});
  thumb.classList.add('active');
}
</script>

<?php include 'includes/footer.php'; ?>
