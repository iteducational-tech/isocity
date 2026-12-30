<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$page_title = t('solutions.page_title');
$page_description = t('solutions.meta_description');
$active_page = 'solutions';
$extra_css = <<<'CSS'
<style>
  /* ─── SOLUTIONS HERO ─── */
  .sol-hero {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding-block: 80px 64px;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .sol-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%231a6fc4' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    pointer-events: none;
  }
  .sol-hero-inner {
    max-width: 760px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
  }
  .sol-hero-eyebrow {
    display: inline-block;
    font-family: 'Exo 2', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #60a5fa;
    background: rgba(59,130,246,0.1);
    border: 1px solid rgba(59,130,246,0.2);
    padding: 5px 16px;
    border-radius: 4px;
    margin-bottom: 22px;
  }
  .sol-hero h1 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(32px, 5vw, 52px);
    font-weight: 700;
    color: #fff;
    margin-bottom: 16px;
    line-height: 1.15;
  }
  .sol-hero h1 em { color: #3b82f6; font-style: normal; }
  .sol-hero-sub {
    font-size: 14px;
    color: rgba(255,255,255,0.55);
    line-height: 1.75;
    max-width: 580px;
    margin: 0 auto 36px;
  }
  .sol-hero-btns {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 44px;
  }
  .sol-hero-btns .btn-primary {
    display: inline-block;
    padding: 10px 28px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    text-decoration: none;
    border-radius: 4px;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #fff;
    transition: background .2s, transform .15s;
  }
  .sol-hero-btns .btn-primary:hover { background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%); transform: translateY(-2px); }
  .sol-hero-btns .btn-outline {
    display: inline-block;
    padding: 10px 28px;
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
  .sol-hero-btns .btn-outline:hover { border-color: rgba(255,255,255,0.65); background: rgba(255,255,255,0.06); transform: translateY(-2px); }

  .sol-hero-pills {
    display: flex;
    gap: 10px;
    justify-content: center;
    flex-wrap: wrap;
  }
  .sol-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 12px;
    font-weight: 600;
    color: rgba(255,255,255,0.65);
    padding: 7px 16px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 20px;
    text-decoration: none;
    transition: background .2s, border-color .2s, color .2s;
  }
  .sol-pill:hover {
    background: rgba(59,130,246,0.15);
    border-color: rgba(59,130,246,0.35);
    color: #fff;
  }

  /* ─── STATS BAR ─── */
  .sol-statsbar {
    background: #1a2a4e;
    border-top: 1px solid rgba(255,255,255,0.07);
    border-bottom: 1px solid rgba(255,255,255,0.07);
    padding: 22px 48px;
    display: flex;
    justify-content: center;
    gap: 0;
  }
  .sol-stat {
    padding: 0 44px;
    border-right: 1px solid rgba(255,255,255,0.08);
    text-align: center;
  }
  .sol-stat:first-child { border-left: 1px solid rgba(255,255,255,0.08); }
  .sol-stat-num {
    font-family: 'Rajdhani', sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: #fff;
    display: block;
    letter-spacing: 0.01em;
  }
  .sol-stat-label {
    font-family: 'Exo 2', sans-serif;
    font-size: 10.5px;
    color: rgba(255,255,255,0.35);
    letter-spacing: 0.08em;
    text-transform: uppercase;
  }

  /* ─── SECTION LABEL ─── */
  .sol-section-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'Exo 2', sans-serif;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #3b82f6;
    margin-bottom: 16px;
  }
  .sol-section-label::before {
    content: '';
    width: 18px;
    height: 2px;
    background: #3b82f6;
    border-radius: 2px;
  }

  /* ─── OVERVIEW ─── */
  .sol-overview {
    padding-block: 96px;
    background: #fff;
  }
  .sol-overview-head {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 56px;
    align-items: end;
    margin-bottom: 64px;
  }
  .sol-overview-head h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(26px, 3vw, 42px);
    font-weight: 700;
    color: #0a1020;
    line-height: 1.15;
  }
  .sol-overview-head h2 em { color: #3b82f6; font-style: normal; }
  .sol-overview-head p {
    font-family: 'Exo 2', sans-serif;
    font-size: 14px;
    color: #64748b;
    line-height: 1.8;
  }

  /* ─── CARDS GRID ─── */
  .sol-cards {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
  }
  /* the four domain cards are for display only (the user's call,
     2026-12-14): no link, no "Explore Solutions" line, no hover. The
     detail pages stay reachable from the sector pages, Value Creation,
     the FAQ and the sitemap. */
  .sol-card {
    background: #fff;
    border: 1px solid #e8ecf2;
    border-radius: 14px;
    padding: 36px 32px;
    color: inherit;
    display: block;
    overflow: hidden;
    position: relative;
  }
  .sol-card[data-domain="education"] { --c: #3b82f6; }
  .sol-card[data-domain="industrial"] { --c: #3b82f6; }
  .sol-card[data-domain="ai"]         { --c: #3b82f6; }
  .sol-card[data-domain="agri"]       { --c: #3b82f6; }

  .sol-card-img {
    width: 100%;
    height: 185px;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 28px;
    position: relative;
  }
  .sol-card-img img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
  }
  .sol-card-num {
    position: absolute;
    top: 12px; left: 12px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 11px;
    font-weight: 700;
    color: #fff;
    background: rgba(0,0,0,0.5);
    border: 1px solid rgba(255,255,255,0.14);
    padding: 3px 10px;
    border-radius: 4px;
    letter-spacing: 0.1em;
    z-index: 1;
  }
  .sol-card-tag {
    display: inline-block;
    font-family: 'Exo 2', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--c, #3b82f6);
    border: 1px solid var(--c, #3b82f6);
    padding: 3px 10px;
    border-radius: 3px;
    margin-bottom: 12px;
    opacity: 0.85;
  }
  .sol-card h3 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: #0a1020;
    margin-bottom: 10px;
    line-height: 1.25;
  }
  .sol-card p {
    font-family: 'Exo 2', sans-serif;
    font-size: 13.5px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 24px;
  }
  .sol-card-features {
    list-style: none;
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-bottom: 0;
  }
  .sol-card-features li {
    font-family: 'Exo 2', sans-serif;
    font-size: 11px;
    font-weight: 600;
    color: #3b82f6;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    padding: 4px 12px;
    border-radius: 20px;
  }

  /* ─── DOMAIN STRIPS ─── */
  .sol-strip {
    padding-block: 88px;
    position: relative;
    overflow: hidden;
  }
  .sol-strip--dark  { background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 80%, #0e1d3a 100%); }
  .sol-strip--light { background: #fff; }
  .sol-strip--gray  { background: #f6f8fb; }

  .sol-strip-inner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 72px;
    align-items: center;
  }
  .sol-strip--alt .sol-strip-inner { direction: rtl; }
  .sol-strip--alt .sol-strip-inner > * { direction: ltr; }

  .sol-strip-visual {
    border-radius: 14px;
    overflow: hidden;
    aspect-ratio: 4/3;
    position: relative;
    box-shadow: 0 24px 64px rgba(0,0,0,0.18);
  }
  .sol-strip-visual img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
  }
  .sol-strip-badge {
    position: absolute;
    bottom: 16px; left: 16px;
    background: rgba(0,0,0,0.65);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 10px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
  }
  .sol-strip-badge-icon {
    width: 34px; height: 34px;
    border-radius: 7px;
    background: var(--c, #3b82f6);
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
  }
  .sol-strip-badge strong {
    display: block;
    font-family: 'Rajdhani', sans-serif;
    font-size: 13px;
    font-weight: 700;
    color: #fff;
  }
  .sol-strip-badge span {
    font-family: 'Exo 2', sans-serif;
    font-size: 11px;
    color: rgba(255,255,255,0.45);
  }

  /* strip text */
  .sol-strip-text h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(24px, 2.8vw, 38px);
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 14px;
  }
  .sol-strip--dark  .sol-strip-text h2 { color: #fff; }
  .sol-strip--light .sol-strip-text h2 { color: #0a1020; }
  .sol-strip--gray  .sol-strip-text h2 { color: #0a1020; }

  .sol-strip-text > p {
    font-family: 'Exo 2', sans-serif;
    font-size: 14px;
    line-height: 1.8;
    margin-bottom: 28px;
  }
  .sol-strip--dark  .sol-strip-text > p { color: rgba(255,255,255,0.5); }
  .sol-strip--light .sol-strip-text > p { color: #64748b; }
  .sol-strip--gray  .sol-strip-text > p { color: #64748b; }

  .sol-strip--dark  .sol-section-label { color: #60a5fa; }
  .sol-strip--dark  .sol-section-label::before { background: #60a5fa; }

  /* caps */
  .sol-caps {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 32px;
  }
  .sol-cap {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px;
    border-radius: 8px;
  }
  .sol-strip--dark  .sol-cap { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.07); }
  .sol-strip--light .sol-cap { background: #f6f8fb; border: 1px solid #e8ecf2; }
  .sol-strip--gray  .sol-cap { background: #fff; border: 1px solid #e8ecf2; box-shadow: 0 1px 4px rgba(0,0,0,0.04); }
  .sol-cap-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--c, #3b82f6);
    flex-shrink: 0;
    margin-top: 5px;
  }
  .sol-cap-text {
    font-family: 'Exo 2', sans-serif;
    font-size: 12.5px;
    line-height: 1.55;
  }
  .sol-strip--dark  .sol-cap-text { color: rgba(255,255,255,0.6); }
  .sol-strip--light .sol-cap-text { color: #334155; }
  .sol-strip--gray  .sol-cap-text { color: #334155; }

  /* buttons */
  .sol-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 26px;
    border-radius: 5px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-decoration: none;
    text-transform: uppercase;
    transition: all .22s ease;
  }
  .sol-btn--primary {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #fff;
    box-shadow: 0 4px 18px rgba(59,130,246,0.3);
  }
  .sol-btn--primary:hover { background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(59,130,246,0.4); }
  .sol-btn--ghost {
    background: rgba(255,255,255,0.06);
    color: rgba(255,255,255,0.8);
    border: 1.5px solid rgba(255,255,255,0.2);
  }
  .sol-btn--ghost:hover { background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.4); transform: translateY(-2px); }
  .sol-btn svg { width: 14px; height: 14px; }

  /* ─── CTA ─── */
  .sol-cta {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding: 88px 48px;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .sol-cta::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 70% 55% at 50% 110%, rgba(59,130,246,0.18) 0%, transparent 60%);
    pointer-events: none;
  }
  .sol-cta-inner { position: relative; z-index: 1; max-width: 600px; margin: 0 auto; }
  .sol-cta h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(26px, 4vw, 46px);
    font-weight: 700;
    color: #fff;
    margin-bottom: 14px;
    line-height: 1.15;
  }
  .sol-cta h2 em { color: #3b82f6; font-style: normal; }
  .sol-cta p {
    font-family: 'Exo 2', sans-serif;
    font-size: 14px;
    color: rgba(255,255,255,0.45);
    line-height: 1.75;
    margin-bottom: 36px;
  }
  .sol-cta-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }

  /* ─── RESPONSIVE ─── */
  @media(max-width: 1024px) {
    .sol-overview-head { grid-template-columns: 1fr; gap: 20px; }
    .sol-strip-inner { grid-template-columns: 1fr; gap: 40px; }
    .sol-strip--alt .sol-strip-inner { direction: ltr; }
  }
  @media(max-width: 768px) {
    .sol-hero { padding-block: 60px 48px; }
    .sol-statsbar { overflow-x: auto; padding: 16px 24px; justify-content: flex-start; }
    .sol-stat { padding: 0 20px; }
    .sol-overview { padding: 64px 24px; }
    .sol-cards { grid-template-columns: 1fr; }
    .sol-strip { padding: 56px 24px; }
    .sol-caps { grid-template-columns: 1fr; }
    .sol-cta { padding: 64px 24px; }
  }
  @media(max-width: 480px) {
    .sol-hero h1 { font-size: 30px; }
    .sol-hero-pills { flex-direction: column; align-items: center; }
    .sol-stat { padding: 0 14px; }
  }
</style>
CSS;
include 'includes/header.php';
?>

<!-- ═══════════════════════════════════════ HERO ═══ -->
<section class="sol-hero">
  <div class="sol-hero-inner">
    <span class="sol-hero-eyebrow"><?= t('solutions.iso_city_sfg_holding_integrated_solution') ?></span>
    <h1 data-split><?= t('solutions.built_for_the_industries_that_matter') ?></h1>
    <p class="sol-hero-sub">
      <?= t('solutions.from_smart_classrooms_to_ai_powered') ?>

    </p>
    <div class="sol-hero-btns">
      <a href="contact.php" class="btn-primary"><?= t('solutions.get_a_consultation') ?></a>
      <a href="#overview" class="btn-outline"><?= t('solutions.explore_solutions') ?></a>
    </div>
    <div class="sol-hero-pills">
      <a href="#education" class="sol-pill"><?= t('solutions.education') ?></a>
      <a href="#industrial" class="sol-pill"><?= t('solutions.manufacturing') ?></a>
      <a href="#cyber" class="sol-pill"><?= t('solutions.artificial_intelligence') ?></a>
      <a href="#agritech" class="sol-pill"><?= t('solutions.smart_agriculture') ?></a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════ STATS ═══ -->
<div class="sol-statsbar">
  <div class="sol-stat">
    <span class="sol-stat-num">4</span>
    <span class="sol-stat-label"><?= t('solutions.solution_domains') ?></span>
  </div>
  <div class="sol-stat">
    <span class="sol-stat-num">4</span>
    <span class="sol-stat-label"><?= t('group.regional_markets') ?></span>
  </div>
  <div class="sol-stat">
    <span class="sol-stat-num">15+</span>
    <span class="sol-stat-label"><?= t('home.group_entities') ?></span>
  </div>
  <div class="sol-stat">
    <span class="sol-stat-num">18</span>
    <span class="sol-stat-label"><?= t('industrial.skus_in_production') ?></span>
  </div>
</div>

<!-- ═══════════════════════════════════════ OVERVIEW ═══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sol-overview" id="overview">
  <div class="sol-overview-inner">
    <div class="sol-overview-head">
      <div>
        <div class="sol-section-label"><?= t('solutions.our_solutions') ?></div>
        <h2 data-split><?= t('solutions.choose_the_domain_that_fits_your') ?></h2>
      </div>
      <p>
        <?= t('solutions.each_solution_is_built_around_what') ?>

      </p>
    </div>

    <div class="sol-cards">

      <article class="sol-card" data-domain="education" id="education">
        <div class="sol-card-img">
          <span class="sol-card-num">01</span>
          <img src="assets/photos/classroom.webp" alt="<?= t('solutions.education_technology') ?>">
        </div>
        <span class="sol-card-tag"><?= t('group.education') ?></span>
        <h3><?= t('solutions.educational_technology_solutions') ?></h3>
        <p><?= t('solutions.complete_edtech_environments_for_k_12') ?></p>
        <ul class="sol-card-features">
          <li><?= t('solutions.device_provisioning') ?></li>
          <li><?= t('solutions.lms_platforms') ?></li>
          <li><?= t('solutions.teacher_training') ?></li>
          <li><?= t('solutions.after_sales_support') ?></li>
        </ul>
      </article>

      <article class="sol-card" data-domain="industrial" id="industrial">
        <div class="sol-card-img">
          <span class="sol-card-num">02</span>
          <img src="assets/photos/production-line-2.webp" alt="<?= t('solutions.industrial_manufacturing') ?>">
        </div>
        <span class="sol-card-tag"><?= t('solutions.manufacturing_2') ?></span>
        <h3><?= t('solutions.industrial_manufacturing_solutions') ?></h3>
        <p><?= t('solutions.assembly_line_production_oem_manufacturi') ?></p>
        <ul class="sol-card-features">
          <li><?= t('solutions.oem_production') ?></li>
          <li><?= t('solutions.data_centers') ?></li>
          <li><?= t('solutions.quality_assurance') ?></li>
          <li><?= t('solutions.infrastructure') ?></li>
        </ul>
      </article>

      <article class="sol-card" data-domain="ai" id="cyber">
        <div class="sol-card-img">
          <span class="sol-card-num">03</span>
          <img src="assets/photos/data-center.webp" alt="<?= t('solutions.ai_and_cybersecurity') ?>">
        </div>
        <span class="sol-card-tag"><?= t('solutions.ai_cyber') ?></span>
        <h3><?= t('solutions.ai_cyber_cloud_solutions') ?></h3>
        <p><?= t('solutions.secure_infrastructure_intelligent_system') ?></p>
        <ul class="sol-card-features">
          <li><?= t('solutions.ai_models') ?></li>
          <li><?= t('solutions.cybersecurity') ?></li>
          <li><?= t('solutions.cloud_migration') ?></li>
          <li><?= t('solutions.governance') ?></li>
        </ul>
      </article>

      <article class="sol-card" data-domain="agri" id="agritech">
        <div class="sol-card-img">
          <span class="sol-card-num">04</span>
          <img src="https://images.unsplash.com/photo-1560493676-04071c5f467b?w=700&h=400&fit=crop" alt="<?= t('solutions.smart_agriculture_2') ?>">
        </div>
        <span class="sol-card-tag"><?= t('solutions.agritech') ?></span>
        <h3><?= t('solutions.agritech_smart_farming_solutions') ?></h3>
        <p><?= t('solutions.ai_iot_robotics_and_field_level') ?></p>
        <ul class="sol-card-features">
          <li><?= t('solutions.agricultural_robots') ?></li>
          <li><?= t('solutions.iot_sensors') ?></li>
          <li><?= t('solutions.smart_irrigation') ?></li>
          <li><?= t('solutions.crop_analytics') ?></li>
        </ul>
      </article>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════ EDUCATION STRIP ═══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sol-strip sol-strip--dark" style="--c:#2563eb">
  <div class="sol-strip-inner">
    <div class="sol-strip-visual">
      <img src="assets/photos/classroom.webp" alt="<?= t('group.education') ?>">
      <div class="sol-strip-badge">
        <div class="sol-strip-badge-icon" style="background:#2563eb">📚</div>
        <div>
          <strong><?= t('solutions.edtech_deployments') ?></strong>
          <span><?= t('solutions.k_12_to_university_level') ?></span>
        </div>
      </div>
    </div>
    <div class="sol-strip-text">
      <div class="sol-section-label"><?= t('solutions.education_domain') ?></div>
      <h2 data-split><?= t('solutions.transforming_classrooms_into_digital_lea') ?></h2>
      <p><?= t('solutions.we_design_supply_and_deploy_complete') ?></p>
      <div class="sol-caps">
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#2563eb"></span><span class="sol-cap-text"><?= t('solutions.device_supply_management_for_k_12') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#2563eb"></span><span class="sol-cap-text"><?= t('solutions.lms_platform_integration_customization') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#2563eb"></span><span class="sol-cap-text"><?= t('solutions.ministry_level_deployment_compliance') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#2563eb"></span><span class="sol-cap-text"><?= t('solutions.on_site_training_continuous_support') ?></span></div>
      </div>
      <a href="education-solutions.php" class="sol-btn sol-btn--ghost">
        <?= t('solutions.view_education_solutions') ?>

        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════ INDUSTRIAL STRIP ═══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sol-strip sol-strip--light" style="--c:#3b82f6">
  <div class="sol-strip-inner">
    <div class="sol-strip-visual">
      <img src="assets/photos/production-line-1.webp" alt="<?= t('solutions.manufacturing_2') ?>">
      <div class="sol-strip-badge">
        <div class="sol-strip-badge-icon" style="background:#3b82f6">🏭</div>
        <div>
          <strong><?= t('solutions.mena_qual_quality_management') ?></strong>
          <span><?= t('solutions.standards_compliance_across_production') ?></span>
        </div>
      </div>
    </div>
    <div class="sol-strip-text">
      <div class="sol-section-label"><?= t('solutions.manufacturing_domain') ?></div>
      <h2 data-split><?= t('solutions.precision_manufacturing_at_industrial_sc') ?></h2>
      <p><?= t('solutions.our_manufacturing_arm_delivers_oem_devic') ?></p>
      <div class="sol-caps">
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.oem_device_design_mass_production') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.data_center_build_out_integration') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.quality_assurance_mena_qual') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.infrastructure_logistics_delivery') ?></span></div>
      </div>
      <a href="industrial-solutions.php" class="sol-btn sol-btn--primary">
        <?= t('solutions.view_manufacturing_solutions') ?>

        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════ AI STRIP ═══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sol-strip sol-strip--gray" style="--c:#3b82f6">
  <div class="sol-strip-inner">
    <div class="sol-strip-visual">
      <img src="assets/photos/data-center.webp" alt="<?= t('solutions.ai_cloud_cyber') ?>">
      <div class="sol-strip-badge">
        <div class="sol-strip-badge-icon" style="background:#3b82f6">🔐</div>
        <div>
          <strong><?= t('solutions.zero_trust_architecture') ?></strong>
          <span><?= t('solutions.enterprise_grade_security') ?></span>
        </div>
      </div>
    </div>
    <div class="sol-strip-text">
      <div class="sol-section-label"><?= t('solutions.ai_cyber_cloud_domain') ?></div>
      <h2 data-split><?= t('solutions.intelligent_secure_and_cloud_native_infr') ?></h2>
      <p><?= t('solutions.we_architect_and_deploy_end_to') ?></p>
      <div class="sol-caps">
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.custom_ai_model_deployment_integration') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.soc_setup_cybersecurity_operations') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.cloud_architecture_migration_strategy') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.data_governance_compliance_platforms') ?></span></div>
      </div>
      <a href="ai-solutions.php" class="sol-btn sol-btn--primary" style="background:#3b82f6;box-shadow:0 4px 20px rgba(59,130,246,.3)">
        <?= t('solutions.view_ai_cloud_solutions') ?>

        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════ AGRI STRIP ═══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sol-strip sol-strip--dark" style="--c:#2563eb">
  <div class="sol-strip-inner">
    <div class="sol-strip-visual">
      <img src="https://images.unsplash.com/photo-1560493676-04071c5f467b?w=800&h=600&fit=crop" alt="<?= t('solutions.smart_agriculture_2') ?>">
      <div class="sol-strip-badge">
        <div class="sol-strip-badge-icon" style="background:#3b82f6">🌾</div>
        <div>
          <strong><?= t('solutions.precision_agriculture') ?></strong>
          <span><?= t('solutions.ai_iot_robotics') ?></span>
        </div>
      </div>
    </div>
    <div class="sol-strip-text">
      <div class="sol-section-label"><?= t('solutions.agritech_domain') ?></div>
      <h2 data-split><?= t('solutions.modernizing_agriculture_with_intelligent') ?></h2>
      <p><?= t('solutions.we_bring_precision_agriculture_to_scale') ?></p>
      <div class="sol-caps">
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.autonomous_field_robots_harvesting_syste') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.iot_sensor_networks_for_real_time') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.ai_powered_smart_irrigation_water_contro') ?></span></div>
        <div class="sol-cap"><span class="sol-cap-dot" style="background:#3b82f6"></span><span class="sol-cap-text"><?= t('solutions.crop_analytics_dashboards_yield_forecast') ?></span></div>
      </div>
      <a href="agritech-solutions.php" class="sol-btn sol-btn--ghost" style="border-color:rgba(59,130,246,.3);color:#60a5fa">
        <?= t('solutions.view_agritech_solutions') ?>

        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════ CTA ═══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sol-cta">
  <div class="sol-cta-inner">
    <h2 data-split><?= t('solutions.ready_to_build_something_that_lasts') ?></h2>
    <p><?= t('solutions.connect_with_our_solutions_team_to') ?></p>
    <div class="sol-cta-btns">
      <a href="consultation.php" class="sol-btn sol-btn--primary">
        <?= t('solutions.request_a_consultation') ?>

        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </a>
      <a href="value-creation.php" class="sol-btn sol-btn--ghost"><?= t('group.see_how_value_is_created') ?></a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

