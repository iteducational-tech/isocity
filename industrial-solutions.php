<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$page_title = t('industrial.page_title');
$page_description = t('industrial.meta_description');
$active_page = 'solutions';
$extra_css = <<<'CSS'
<style>
  :root { --accent: #3b82f6; --accent-2: #60a5fa; --accent-rgb: 59,130,246; }

  /* ── HERO ── */
  .dsol-hero {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding-block: 80px 64px;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .dsol-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%231a6fc4' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    pointer-events: none;
  }
  .dsol-hero-inner { max-width: 780px; margin: 0 auto; position: relative; z-index: 1; }
  .dsol-breadcrumb {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: 'Exo 2', sans-serif;
    font-size: 11px;
    color: rgba(255,255,255,0.35);
    margin-bottom: 26px;
  }
  .dsol-breadcrumb a { color: rgba(255,255,255,0.45); text-decoration: none; }
  .dsol-breadcrumb a:hover { color: rgba(255,255,255,0.75); }
  .dsol-breadcrumb-sep { color: rgba(255,255,255,0.2); font-size: 13px; }
  .dsol-eyebrow {
    display: inline-block;
    font-family: 'Exo 2', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--accent-2);
    background: rgba(var(--accent-rgb), 0.1);
    border: 1px solid rgba(var(--accent-rgb), 0.25);
    padding: 5px 16px;
    border-radius: 4px;
    margin-bottom: 22px;
  }
  .dsol-hero h1 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(30px, 5vw, 50px);
    font-weight: 700;
    color: #fff;
    margin-bottom: 18px;
    line-height: 1.15;
  }
  .dsol-hero h1 em { color: var(--accent); font-style: normal; }
  .dsol-hero-sub {
    font-family: 'Exo 2', sans-serif;
    font-size: 14px;
    color: rgba(255,255,255,0.55);
    line-height: 1.75;
    max-width: 600px;
    margin: 0 auto 36px;
  }
  .dsol-hero-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
  .dsol-btn-primary {
    display: inline-block;
    padding: 11px 28px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    text-decoration: none;
    border-radius: 4px;
    background: var(--accent);
    color: #fff;
    box-shadow: 0 4px 18px rgba(var(--accent-rgb), 0.3);
    transition: filter .2s, transform .15s;
  }
  .dsol-btn-primary:hover { filter: brightness(1.12); transform: translateY(-2px); }
  .dsol-btn-outline {
    display: inline-block;
    padding: 11px 28px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    text-decoration: none;
    border-radius: 4px;
    background: transparent;
    color: #fff;
    border: 1.5px solid rgba(255,255,255,0.3);
    transition: border-color .2s, background .2s, transform .15s;
  }
  .dsol-btn-outline:hover { border-color: rgba(255,255,255,0.65); background: rgba(255,255,255,0.06); transform: translateY(-2px); }

  /* ── STATS BAR ── */
  .dsol-statsbar {
    background: #1a2a4e;
    border-top: 1px solid rgba(255,255,255,0.06);
    border-bottom: 1px solid rgba(255,255,255,0.06);
    padding: 22px 48px;
    display: flex;
    justify-content: center;
    gap: 0;
  }
  .dsol-stat { padding: 0 48px; border-right: 1px solid rgba(255,255,255,0.08); text-align: center; }
  .dsol-stat:first-child { border-left: 1px solid rgba(255,255,255,0.08); }
  .dsol-stat-num {
    font-family: 'Rajdhani', sans-serif;
    font-size: 26px;
    font-weight: 700;
    color: var(--accent);
    display: block;
    letter-spacing: 0.01em;
  }
  .dsol-stat-label {
    font-family: 'Exo 2', sans-serif;
    font-size: 10.5px;
    color: rgba(255,255,255,0.35);
    letter-spacing: 0.08em;
    text-transform: uppercase;
  }

  /* ── SHARED LABEL ── */
  .dsol-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'Exo 2', sans-serif;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 14px;
  }
  .dsol-label::before {
    content: '';
    width: 18px; height: 2px;
    background: var(--accent);
    border-radius: 2px;
  }
  .dsol-label--center { justify-content: center; }

  /* ── INTRO ── */
  .dsol-intro { background: #fff; padding-block: 80px; }
  .dsol-intro-inner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 72px;
    align-items: center;
  }
  .dsol-intro h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(26px, 3vw, 40px);
    font-weight: 700;
    color: #0a1020;
    line-height: 1.2;
    margin-bottom: 18px;
  }
  .dsol-intro p {
    font-family: 'Exo 2', sans-serif;
    font-size: 14px;
    color: #64748b;
    line-height: 1.8;
    margin-bottom: 16px;
  }
  .dsol-intro p:last-of-type { margin-bottom: 28px; }
  .dsol-intro-visual {
    border-radius: 14px;
    overflow: hidden;
    aspect-ratio: 4/3;
    box-shadow: 0 24px 64px rgba(0,0,0,0.12);
  }
  .dsol-intro-visual img { width: 100%; height: 100%; object-fit: cover; display: block; }

  /* ── CAPABILITIES ── */
  .dsol-caps { background: #f6f8fb; padding-block: 88px; }
  .dsol-caps-header { text-align: center; margin-bottom: 52px; }
  .dsol-caps-header h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(26px, 3.5vw, 42px);
    font-weight: 700;
    color: #0a1020;
    line-height: 1.15;
    margin-bottom: 12px;
  }
  .dsol-caps-header p {
    font-family: 'Exo 2', sans-serif;
    font-size: 14px;
    color: #64748b;
    max-width: 560px;
    margin: 0 auto;
    line-height: 1.75;
  }
  .dsol-caps-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
  }
  .dsol-cap-card {
    background: #fff;
    border: 1px solid #e8ecf2;
    border-radius: 14px;
    padding: 32px 28px;
    transition: border-color .25s, box-shadow .25s, transform .25s;
    position: relative;
    overflow: hidden;
  }
  .dsol-cap-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; width: 100%; height: 3px;
    background: var(--accent);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform .35s ease;
  }
  .dsol-cap-card:hover { border-color: rgba(var(--accent-rgb), 0.3); box-shadow: 0 12px 40px rgba(var(--accent-rgb), 0.08); transform: translateY(-3px); }
  .dsol-cap-card:hover::before { transform: scaleX(1); }
  .dsol-cap-icon {
    width: 48px; height: 48px;
    border-radius: 12px;
    background: rgba(var(--accent-rgb), 0.1);
    border: 1px solid rgba(var(--accent-rgb), 0.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 22px;
    margin-bottom: 20px;
  }
  .dsol-cap-tag {
    display: inline-block;
    font-family: 'Exo 2', sans-serif;
    font-size: 9.5px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--accent);
    border: 1px solid rgba(var(--accent-rgb), 0.35);
    padding: 2px 9px;
    border-radius: 3px;
    margin-bottom: 12px;
  }
  .dsol-cap-card h3 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 19px;
    font-weight: 700;
    color: #0a1020;
    margin-bottom: 10px;
    line-height: 1.25;
  }
  .dsol-cap-card p {
    font-family: 'Exo 2', sans-serif;
    font-size: 13px;
    color: #64748b;
    line-height: 1.7;
  }
  .dsol-cap-card--wide { grid-column: span 2; }

  /* ── PRODUCT LINE ── */
  .dsol-products {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 80%, #0e1d3a 100%);
    padding-block: 88px;
  }
  .dsol-products-head {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 40px;
    align-items: end;
    margin-bottom: 44px;
  }
  .dsol-products-head h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(24px, 3vw, 40px);
    font-weight: 700;
    color: #fff;
    line-height: 1.2;
  }
  .dsol-products-note {
    font-family: 'Exo 2', sans-serif;
    font-size: 12px;
    color: rgba(255,255,255,0.35);
    line-height: 1.7;
    max-width: 240px;
    text-align: right;
  }
  .dsol-products .cap-notes p { color: rgba(255,255,255,0.5); }
  .dsol-products-more { margin-top: 22px; text-align: center; }
  .dsol-products-more a { font-family: 'Rajdhani', sans-serif; font-size: 14px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; color: #93c5fd; text-decoration: none; }
  .dsol-products-more a:hover { color: #fff; }
  .dsol-prod-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
  }
  .dsol-prod-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 12px;
    padding: 24px 20px;
    transition: background .25s, border-color .25s;
  }
  .dsol-prod-card:hover {
    background: rgba(var(--accent-rgb), 0.08);
    border-color: rgba(var(--accent-rgb), 0.25);
  }
  .dsol-prod-icon { font-size: 26px; margin-bottom: 14px; display: block; }
  .dsol-prod-card h4 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 6px;
    line-height: 1.2;
  }
  .dsol-prod-skus {
    font-family: 'Exo 2', sans-serif;
    font-size: 11px;
    color: var(--accent);
    font-weight: 600;
    margin-bottom: 4px;
  }
  .dsol-prod-cap {
    font-family: 'Exo 2', sans-serif;
    font-size: 11px;
    color: rgba(255,255,255,0.35);
  }

  /* ── WHO WE SERVE ── */
  .dsol-buyers { background: #fff; padding-block: 88px; }
  .dsol-buyers-header { text-align: center; margin-bottom: 52px; }
  .dsol-buyers-header h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(24px, 3vw, 38px);
    font-weight: 700;
    color: #0a1020;
    margin-bottom: 12px;
  }
  .dsol-buyers-header p {
    font-family: 'Exo 2', sans-serif;
    font-size: 14px;
    color: #64748b;
    max-width: 520px;
    margin: 0 auto;
    line-height: 1.75;
  }
  .dsol-buyers-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }
  .dsol-buyer-card {
    border: 1px solid #e8ecf2;
    border-radius: 14px;
    padding: 36px 28px;
    text-align: center;
    transition: border-color .25s, box-shadow .25s;
  }
  .dsol-buyer-card:hover {
    border-color: rgba(var(--accent-rgb), 0.3);
    box-shadow: 0 8px 32px rgba(var(--accent-rgb), 0.08);
  }
  .dsol-buyer-icon { font-size: 32px; margin-bottom: 16px; display: block; }
  .dsol-buyer-card h3 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: #0a1020;
    margin-bottom: 10px;
  }
  .dsol-buyer-card p {
    font-family: 'Exo 2', sans-serif;
    font-size: 13px;
    color: #64748b;
    line-height: 1.7;
  }

  /* ── CTA ── */
  .dsol-cta {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding: 88px 48px;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .dsol-cta::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 70% 55% at 50% 110%, rgba(var(--accent-rgb), 0.14) 0%, transparent 60%);
    pointer-events: none;
  }
  .dsol-cta-inner { position: relative; z-index: 1; max-width: 600px; margin: 0 auto; }
  .dsol-cta h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(28px, 4vw, 46px);
    font-weight: 700;
    color: #fff;
    margin-bottom: 14px;
    line-height: 1.15;
  }
  .dsol-cta h2 em { color: var(--accent); font-style: normal; }
  .dsol-cta p {
    font-family: 'Exo 2', sans-serif;
    font-size: 14px;
    color: rgba(255,255,255,0.45);
    line-height: 1.75;
    margin-bottom: 36px;
  }
  .dsol-cta-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }

  /* ── RESPONSIVE ── */
  @media(max-width: 1024px) {
    .dsol-intro-inner { grid-template-columns: 1fr; gap: 40px; }
    .dsol-caps-grid { grid-template-columns: repeat(2, 1fr); }
    .dsol-cap-card--wide { grid-column: span 2; }
    .dsol-prod-grid { grid-template-columns: repeat(2, 1fr); }
    .dsol-buyers-grid { grid-template-columns: repeat(2, 1fr); }
    .dsol-products-head { grid-template-columns: 1fr; gap: 16px; }
    .dsol-products-note { text-align: left; max-width: 100%; }
  }
  @media(max-width: 768px) {
    .dsol-hero { padding-block: 60px 48px; }
    .dsol-statsbar { overflow-x: auto; padding: 16px 24px; justify-content: flex-start; }
    .dsol-stat { padding: 0 20px; }
    .dsol-intro, .dsol-caps, .dsol-products, .dsol-buyers, .dsol-cta { padding: 64px 24px; }
    .dsol-caps-grid { grid-template-columns: 1fr; }
    .dsol-cap-card--wide { grid-column: span 1; }
    .dsol-buyers-grid { grid-template-columns: 1fr; }
  }
  @media(max-width: 480px) {
    .dsol-hero h1 { font-size: 28px; }
    .dsol-prod-grid { grid-template-columns: 1fr 1fr; }
  }
</style>
CSS;
include 'includes/header.php';
?>

<!-- ══ HERO ══ -->
<section class="dsol-hero">
  <div class="dsol-hero-inner">
    <div class="dsol-breadcrumb">
      <a href="solutions.php"><?= t('header.solutions') ?></a>
      <span class="dsol-breadcrumb-sep">›</span>
      <span><?= t('industrial.industrial_manufacturing') ?></span>
    </div>
    <span class="dsol-eyebrow"><?= t('industrial.industrial_manufacturing_2') ?></span>
    <h1 data-split><?= t('industrial.institutional_scale_production_backed_by') ?></h1>
    <p class="dsol-hero-sub">
      <?= t('industrial.iso_city_s_assembly_line_in') ?>

    </p>
    <div class="dsol-hero-btns">
      <a href="consultation.php?sector=industrial" class="dsol-btn-primary"><?= t('industrial.request_a_quote') ?></a>
      <a href="contact.php" class="dsol-btn-outline"><?= t('header.contact_us') ?></a>
    </div>
  </div>
</section>

<!-- ══ STATS ══ -->
<div class="dsol-statsbar">
  <div class="dsol-stat">
    <span class="dsol-stat-num">18</span>
    <span class="dsol-stat-label"><?= t('industrial.skus_in_production') ?></span>
  </div>
  <div class="dsol-stat">
    <span class="dsol-stat-num">7</span>
    <span class="dsol-stat-label"><?= t('industrial.product_categories') ?></span>
  </div>
  <div class="dsol-stat">
    <span class="dsol-stat-num"><?= t('industrial.20k') ?></span>
    <span class="dsol-stat-label"><?= t('industrial.max_units_month') ?></span>
  </div>
  <div class="dsol-stat">
    <span class="dsol-stat-num"><?= t('common.qa') ?></span>
    <span class="dsol-stat-label"><?= t('common.managed_by_mena_qual') ?></span>
  </div>
</div>

<!-- ══ INTRO ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-intro">
  <div class="dsol-intro-inner">
    <div>
      <div class="dsol-label"><?= t('industrial.assembly_line_fuheis_jordan') ?></div>
      <h2 data-split><?= t('industrial.hardware_built_for_institutional_deploym') ?></h2>
      <p><?= t('industrial.our_facility_in_fuheis_brings_together') ?></p>
      <p><?= t('industrial.we_work_directly_with_ministries_univers') ?></p>
      <a href="consultation.php?sector=industrial" class="dsol-btn-primary" style="margin-top:8px;"><?= t('industrial.inquire_about_procurement') ?></a>
    </div>
    <div class="dsol-intro-visual">
      <img src="assets/photos/production-line-2.webp" alt="<?= t('industrial.iso_city_assembly_line_in_fuheis') ?>">
    </div>
  </div>
</section>

<!-- ══ CAPABILITIES ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-caps">
  <div class="dsol-caps-inner">
    <div class="dsol-caps-header">
      <div class="dsol-label dsol-label--center"><?= t('agritech.capabilities') ?></div>
      <h2 data-split><?= t('industrial.five_integrated_manufacturing_capabiliti') ?></h2>
      <p><?= t('industrial.from_device_assembly_and_oem_production') ?></p>
    </div>
    <div class="dsol-caps-grid">

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">💻</div>
        <span class="dsol-cap-tag"><?= t('industrial.assembly') ?></span>
        <h3><?= t('industrial.device_assembly') ?></h3>
        <p><?= t('industrial.tablets_laptops_mini_pcs_aio_machines') ?></p>
      </div>

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">⚙️</div>
        <span class="dsol-cap-tag"><?= t('industrial.oem') ?></span>
        <h3><?= t('industrial.oem_white_label_production') ?></h3>
        <p><?= t('industrial.your_brand_on_our_hardware_we') ?></p>
      </div>

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">🔌</div>
        <span class="dsol-cap-tag"><?= t('industrial.spectra') ?></span>
        <h3><?= t('industrial.fiber_optic_manufacturing') ?></h3>
        <p><?= t('industrial.spectra_s_dedicated_facility_produces_fi') ?></p>
      </div>

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">🏢</div>
        <span class="dsol-cap-tag"><?= t('industrial.dc_mep') ?></span>
        <h3><?= t('industrial.data_centre_construction') ?></h3>
        <p><?= t('industrial.dc_mep_delivers_turnkey_data_centre') ?></p>
      </div>

      <div class="dsol-cap-card dsol-cap-card--wide">
        <div style="display:grid;grid-template-columns:auto 1fr;gap:24px;align-items:start;">
          <div class="dsol-cap-icon" style="margin-bottom:0;color:#2563eb;"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12.5l5 5L20 6.5"/></svg></div>
          <div>
            <span class="dsol-cap-tag"><?= t('industrial.mena_qual') ?></span>
            <h3><?= t('solutions.quality_assurance') ?></h3>
            <p><?= t('industrial.mena_qual_provides_iso_standard_quality') ?></p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══ PRODUCT LINE ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-products">
  <div class="dsol-products-inner">
    <div class="dsol-products-head">
      <div>
        <div class="dsol-label"><?= t('industrial.current_product_line') ?></div>
        <h2 data-split><?= t('industrial.18_skus_across_7_product_categories') ?></h2>
      </div>
      <p class="dsol-products-note"><?= t('industrial.full_catalog_with_specifications_and_cap') ?></p>
    </div>
    <?php $capacity_show_head = false; include __DIR__ . '/includes/capacity-table.php'; ?>
    <p class="dsol-products-more"><a href="products.php"><?= t('industrial.open_the_catalog') ?></a></p>
  </div>
</section>

<!-- ══ THE SECTOR BEHIND IT ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sx-band">
  <div class="page-inner">
    <div class="sx-band-inner">
      <div>
        <h3><?= t('group.industrial_sector') ?></h3>
        <p><?= t('industrial.sector_text') ?></p>
      </div>
      <a class="sx-band-link" href="sector-industrial.php"><?= t('sector.see_sector') ?></a>
    </div>
  </div>
</section>

<!-- ══ WHO WE SERVE ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-buyers">
  <div class="dsol-buyers-inner">
    <div class="dsol-buyers-header">
      <div class="dsol-label dsol-label--center"><?= t('agritech.who_we_serve') ?></div>
      <h2 data-split><?= t('industrial.direct_procurement_for_institutions_and') ?></h2>
      <p><?= t('industrial.we_work_with_buyers_who_need') ?></p>
    </div>
    <div class="dsol-buyers-grid">
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🏛️</span>
        <h3><?= t('industrial.governments_ministries') ?></h3>
        <p><?= t('industrial.national_device_procurement_programs_min') ?></p>
      </div>
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🎓</span>
        <h3><?= t('industrial.education_institutions') ?></h3>
        <p><?= t('industrial.school_and_university_device_programs_pr') ?></p>
      </div>
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🔗</span>
        <h3><?= t('industrial.oem_technology_partners') ?></h3>
        <p><?= t('industrial.white_label_production_co_development_ag') ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ══ CTA ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-cta">
  <div class="dsol-cta-inner">
    <h2 data-split><?= t('industrial.ready_to_discuss_procurement_or_producti') ?></h2>
    <p><?= t('industrial.tell_us_about_your_volume_requirements') ?></p>
    <div class="dsol-cta-btns">
      <a href="consultation.php?sector=industrial" class="dsol-btn-primary"><?= t('solutions.request_a_consultation') ?></a>
      <a href="contact.php" class="dsol-btn-outline"><?= t('header.contact_us') ?></a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
