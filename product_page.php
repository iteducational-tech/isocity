<?php
/* ── Product Detail Page ──
   Usage: product_page.php?id=ISO-T104EDU-A
   In a real app, $product would come from a database.
   For now we use a static lookup array.
*/
$products = [
  'ISO-T104EDU-A' => [
    'name'  => '10.4" IPS FHD Education Tablet',
    'series'=> 'ISO Tab Edu Series',
    'badge' => 'Best Seller',
    'badge_color' => 'green',
    'category' => 'Tablets',
    'stars' => 4,
    'reviews'=> 38,
    'desc'  => 'The flagship education tablet engineered for Jordan\'s classrooms. Pre-loaded with the national curriculum, parental controls, and ISO AI Tutor — a 24/7 Arabic learning assistant. Rugged, fast, and ready to empower every learner.',
    'specs' => [
      'Display'     => '10.4" FHD IPS (2000×1200), 400 nits',
      'Processor'   => 'Octa-Core ARM Cortex-A76 @ 2.0 GHz',
      'RAM / Storage'=> '6 GB LPDDR4X / 128 GB eMMC 5.1',
      'OS'          => 'Android 14 + ISO EDU Launcher',
      'Battery'     => '7,000 mAh Li-Po, 18W USB-C Fast Charge',
      'Camera'      => '8 MP rear AF + 5 MP front',
      'Connectivity'=> 'Wi-Fi 6, Bluetooth 5.2, USB-C 3.1',
      'Audio'       => 'Dual stereo speakers, 3.5 mm jack',
      'Build'       => 'Aluminium unibody, MIL-STD-810G rated',
      'Weight'      => '490 g',
      'Special'     => 'ISO AI Tutor, Arabic NLP Engine, Parental Dashboard',
    ],
    'images' => ['📱','📱','📱'],
  ],
  'ISO-T120GAM-R' => [
    'name'  => '12" QHD Gaming Tablet | 120Hz, 8 GB, HDR',
    'series'=> 'ISO Tab Gaming Edition',
    'badge' => 'Gaming',
    'badge_color' => 'red',
    'category' => 'Tablets',
    'stars' => 5,
    'reviews'=> 21,
    'desc'  => 'The ultimate gaming tablet with a 12" QHD 120Hz display, Snapdragon 8 Gen 2, and dual DTS:X Ultra speakers. Game anywhere with 10,000 mAh and 65W super-fast charging.',
    'specs' => [
      'Display'     => '12" QHD (2560×1600) 120Hz AMOLED, HDR10+',
      'Processor'   => 'Snapdragon 8 Gen 2',
      'RAM / Storage'=> '8 GB LPDDR5X / 256 GB UFS 3.1',
      'OS'          => 'Android 14',
      'Battery'     => '10,000 mAh, 65W Super Fast Charge',
      'Camera'      => '13 MP rear OIS + 8 MP front',
      'Connectivity'=> 'Wi-Fi 6E, Bluetooth 5.3, USB-C 3.2',
      'Audio'       => 'Quad speakers, DTS:X Ultra',
      'Build'       => 'Glass-back, aluminium frame',
      'Weight'      => '565 g',
      'Special'     => 'Game Mode Pro, 240Hz touch sampling, vapour-chamber cooling',
    ],
    'images' => ['🎮','🎮','🎮'],
  ],
  'ISO-T104FHD-B' => [
    'name'  => '10.4" IPS FHD Business Tablet',
    'series'=> 'ISO Tab Business',
    'badge' => 'New 2025',
    'badge_color' => 'blue',
    'category' => 'Tablets',
    'stars' => 4,
    'reviews'=> 14,
    'desc'  => 'Enterprise-grade productivity tablet with 5G connectivity, MDM-ready deployment, and ISO\'s enterprise security suite. Built for the modern workplace.',
    'specs' => [
      'Display'     => '10.4" FHD IPS Anti-Glare (2000×1200)',
      'Processor'   => 'Octa-Core ARM Cortex-A78 @ 2.4 GHz',
      'RAM / Storage'=> '8 GB LPDDR5 / 256 GB UFS 3.1',
      'OS'          => 'Android 14 Enterprise',
      'Battery'     => '8,000 mAh, 25W USB-C PD',
      'Camera'      => '13 MP rear + 8 MP front',
      'Connectivity'=> '5G Sub-6, Wi-Fi 6, Bluetooth 5.2',
      'Audio'       => 'Dual speakers, noise-cancel mic array',
      'Build'       => 'Magnesium alloy, fingerprint reader',
      'Weight'      => '480 g',
      'Special'     => 'MDM-Ready, Knox-equivalent security, eSIM',
    ],
    'images' => ['💼','💼','💼'],
  ],
];

$pid = isset($_GET['id']) ? htmlspecialchars($_GET['id'], ENT_QUOTES, 'UTF-8') : 'ISO-T104EDU-A';
$product = $products[$pid] ?? $products['ISO-T104EDU-A'];
$related = array_filter($products, fn($k) => $k !== $pid, ARRAY_FILTER_USE_KEY);

$page_title = $product['name'] . ' — ISO CITY Education & Technology';
$active_page = 'products';
$extra_css = <<<'CSS'
<style>
  /* ── PRODUCT DETAIL ── */
  .pd-layout{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start}
  .pd-gallery{position:sticky;top:calc(var(--nav-h) + 24px)}
  .pd-main-img{width:100%;aspect-ratio:1/1;background:#f7f8fa;border:1px solid #e8e8e8;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:140px;margin-bottom:12px;overflow:hidden}
  .pd-thumbs{display:flex;gap:8px}
  .pd-thumb{width:64px;height:64px;background:#f7f8fa;border:2px solid #e8e8e8;border-radius:4px;display:flex;align-items:center;justify-content:center;font-size:28px;cursor:pointer;transition:border-color .2s}
  .pd-thumb:hover,.pd-thumb.active{border-color:var(--brand-blue)}
  .pd-info{}
  .pd-badge{display:inline-block;font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;padding:3px 10px;border-radius:3px;margin-bottom:10px;color:#fff}
  .pd-badge.green{background:var(--brand-blue)}
  .pd-badge.blue{background:var(--brand-blue)}
  .pd-badge.red{background:#c0392b}
  .pd-badge.yellow{background:#e6a800}
  .pd-series{font-size:12px;color:var(--brand-blue);font-weight:600;margin-bottom:4px;text-transform:uppercase;letter-spacing:0.04em}
  .pd-name{font-family:'Rajdhani',sans-serif;font-size:28px;font-weight:700;color:#111;line-height:1.2;margin-bottom:6px}
  .pd-model{font-size:11px;color:#aaa;margin-bottom:12px;letter-spacing:0.04em}
  .pd-stars{display:flex;align-items:center;gap:2px;margin-bottom:16px}
  .pd-stars .star{font-size:14px;color:#ddd}
  .pd-stars .star.on{color:#f5a623}
  .pd-stars .rev{font-size:12px;color:#888;margin-inline-start:6px}
  .pd-desc{font-size:13.5px;color:#555;line-height:1.7;margin-bottom:24px;max-width:500px}
  .pd-highlights{list-style:none;margin-bottom:24px}
  .pd-highlights li{font-size:12.5px;color:#444;padding:6px 0;padding-inline-start:18px;position:relative;border-bottom:1px solid #f5f5f5}
  .pd-highlights li::before{content:'✓';position:absolute;left:0;color:var(--brand-blue);font-weight:700;font-size:11px}
  .pd-actions{display:flex;gap:10px;margin-bottom:24px}
  .pd-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:12px 24px;font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;border:none;border-radius:4px;cursor:pointer;text-decoration:none;transition:background .2s,transform .15s}
  .pd-btn-primary{background:var(--brand-blue);color:#fff}
  .pd-btn-primary:hover{background:#1558a0;transform:translateY(-1px)}
  .pd-btn-outline{background:transparent;color:#555;border:1.5px solid #ddd}
  .pd-btn-outline:hover{border-color:var(--brand-blue);color:var(--brand-blue)}
  .pd-share{display:flex;gap:8px;margin-bottom:20px}
  .pd-share span{font-size:12px;color:#888;margin-inline-end:4px}
  .pd-share a{width:32px;height:32px;border-radius:50%;border:1px solid #e0e0e0;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:12px;color:#888;transition:background .2s,color .2s,border-color .2s}
  .pd-share a:hover{background:var(--brand-blue);color:#fff;border-color:var(--brand-blue)}

  /* SPECS TABLE */
  .specs-section{background:#f8f9fc}
  .specs-table{width:100%;border-collapse:collapse;background:#fff;border:1px solid #e8e8e8;border-radius:8px;overflow:hidden}
  .specs-table tr:nth-child(even){background:#fafbfd}
  .specs-table td{padding:12px 16px;font-size:13px;border-bottom:1px solid #f0f0f0}
  .specs-table td:first-child{font-family:'Rajdhani',sans-serif;font-weight:700;color:#111;text-transform:uppercase;letter-spacing:0.03em;width:160px;font-size:12px;background:rgba(26,111,196,0.03)}
  .specs-table td:last-child{color:#555}

  /* RELATED PRODUCTS */
  .related-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:24px}
  .rel-card{background:#fff;border:1px solid #e8e8e8;border-radius:6px;overflow:hidden;transition:box-shadow .25s,transform .2s;text-decoration:none;display:block}
  .rel-card:hover{box-shadow:0 6px 24px rgba(26,111,196,0.1);transform:translateY(-3px)}
  .rel-img{height:140px;background:#f7f8fa;display:flex;align-items:center;justify-content:center;font-size:56px;border-bottom:1px solid #f0f0f0}
  .rel-body{padding:14px}
  .rel-series{font-size:10px;color:var(--brand-blue);font-weight:600;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:2px}
  .rel-name{font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:700;color:#111;line-height:1.3;margin-bottom:6px}
  .rel-link{font-size:11px;color:var(--brand-blue);font-weight:600;text-transform:uppercase;letter-spacing:0.04em}

  @media(max-width:768px){
    .pd-layout{grid-template-columns:1fr}
    .pd-gallery{position:static}
    .related-grid{grid-template-columns:1fr}
    .pd-name{font-size:22px}
    .pd-actions{flex-direction:column}
    .specs-table td:first-child{width:120px;font-size:11px}
  }
</style>
CSS;
include 'includes/header.php';
?>

<div class="breadcrumb-bar">
  <a href="index.php">Home</a>
  <span class="sep">›</span>
  <a href="isocity-tablets.php">Tablets</a>
  <span class="sep">›</span>
  <span class="current"><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></span>
</div>

<!-- PRODUCT DETAIL -->
<section style="background:#fff;">
  <div class="container" style="padding-top:32px;padding-bottom:48px;">
    <div class="pd-layout">
      <!-- LEFT: Gallery -->
      <div class="pd-gallery reveal">
        <div class="pd-main-img" id="pdMainImg"><?php echo $product['images'][0]; ?></div>
        <div class="pd-thumbs">
          <?php foreach ($product['images'] as $i => $img): ?>
            <div class="pd-thumb <?php echo $i === 0 ? 'active' : ''; ?>" onclick="document.getElementById('pdMainImg').textContent='<?php echo $img; ?>';document.querySelectorAll('.pd-thumb').forEach(t=>t.classList.remove('active'));this.classList.add('active');"><?php echo $img; ?></div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- RIGHT: Info -->
      <div class="pd-info reveal">
        <span class="pd-badge <?php echo htmlspecialchars($product['badge_color'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($product['badge'], ENT_QUOTES, 'UTF-8'); ?></span>
        <div class="pd-series"><?php echo htmlspecialchars($product['series'], ENT_QUOTES, 'UTF-8'); ?></div>
        <h1 data-split class="pd-name"><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <div class="pd-model"><?php echo htmlspecialchars($pid, ENT_QUOTES, 'UTF-8'); ?></div>

        <div class="pd-stars">
          <?php for ($s = 1; $s <= 5; $s++): ?>
            <span class="star <?php echo $s <= $product['stars'] ? 'on' : ''; ?>">★</span>
          <?php endfor; ?>
          <span class="rev">(<?php echo $product['reviews']; ?> reviews)</span>
        </div>

        <p class="pd-desc"><?php echo htmlspecialchars($product['desc'], ENT_QUOTES, 'UTF-8'); ?></p>

        <ul class="pd-highlights">
          <?php
          $top_specs = array_slice($product['specs'], 0, 5, true);
          foreach ($top_specs as $val): ?>
            <li><?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?></li>
          <?php endforeach; ?>
        </ul>

        <div class="pd-actions">
          <a href="contact.php" class="pd-btn pd-btn-primary">Request a Quote &rarr;</a>
          <a href="contact.php" class="pd-btn pd-btn-outline">Contact Sales</a>
        </div>

        <div class="pd-share">
          <span>Share:</span>
          <a href="javascript:void(0)" onclick="window.open('https://www.linkedin.com/sharing/share-offsite/?url='+encodeURIComponent(location.href),'_blank','width=600,height=400')" title="LinkedIn">in</a>
          <a href="javascript:void(0)" onclick="window.open('https://twitter.com/intent/tweet?url='+encodeURIComponent(location.href)+'&text='+encodeURIComponent(document.title),'_blank','width=600,height=400')" title="Twitter">𝕏</a>
          <a href="javascript:void(0)" onclick="window.open('https://www.facebook.com/sharer/sharer.php?u='+encodeURIComponent(location.href),'_blank','width=600,height=400')" title="Facebook">f</a>
          <a href="javascript:void(0)" onclick="location.href='mailto:?subject='+encodeURIComponent(document.title)+'&body='+encodeURIComponent(location.href)" title="Email">✉</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SPECIFICATIONS -->
<section class="specs-section">
  <div class="container">
    <div class="sec-heading">
      <h2 data-split>Full <span>Specifications</span></h2>
    </div>
    <table class="specs-table reveal">
      <?php foreach ($product['specs'] as $label => $value): ?>
        <tr>
          <td><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</section>

<!-- RELATED PRODUCTS -->
<?php if (!empty($related)): ?>
<section style="background:#fff;">
  <div class="container">
    <div class="sec-heading">
      <h2 data-split>Related <span>Products</span></h2>
      <p>Explore more ISO CITY devices built for education and enterprise.</p>
    </div>
    <div class="related-grid reveal">
      <?php foreach ($related as $rid => $rp): ?>
        <a href="product_page.php?id=<?php echo urlencode($rid); ?>" class="rel-card">
          <div class="rel-img"><?php echo $rp['images'][0]; ?></div>
          <div class="rel-body">
            <div class="rel-series"><?php echo htmlspecialchars($rp['series'], ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="rel-name"><?php echo htmlspecialchars($rp['name'], ENT_QUOTES, 'UTF-8'); ?></div>
            <span class="rel-link">View Details →</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="cta-section">
  <h2 data-split>Need Bulk <span>Pricing</span>?</h2>
  <p>ISO CITY offers volume discounts for schools, governments, and distributors across the MENA region.</p>
  <a href="contact.php" class="btn-primary">Get a Quote &rarr;</a>
</section>

<script>
(function(){
  var els=document.querySelectorAll('.reveal');
  var obs=new IntersectionObserver(function(entries){entries.forEach(function(e){if(e.isIntersecting){e.target.classList.add('visible');obs.unobserve(e.target);}});},{threshold:0.15});
  els.forEach(function(el){obs.observe(el);});
})();
</script>

<?php include 'includes/footer.php'; ?>
