<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$page_title = t('group.page_title');
$page_description = t('group.meta_description');
$active_page = 'partners';
$extra_css = <<<'CSS'
<style>
  /* GROUP HERO */
  .group-hero {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding-block: 80px 64px;
    text-align: center;
  }
  .group-hero-inner {
    max-width: 700px;
    margin: 0 auto;
  }
  .group-hero h1 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 40px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 14px;
  }
  .group-hero h1 em { color: #3b82f6; font-style: normal; }
  .group-hero > .group-hero-inner > p {
    font-size: 14px;
    color: rgba(255,255,255,0.6);
    line-height: 1.7;
    margin-bottom: 28px;
  }
  .group-hero-desc {
    font-size: 13px;
    color: rgba(255,255,255,0.45);
    line-height: 1.7;
    max-width: 600px;
    margin: 0 auto 32px;
  }
  .group-hero-btns {
    display: flex;
    gap: 12px;
    justify-content: center;
    margin-bottom: 48px;
  }
  .group-hero-btns .btn-primary {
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
  .group-hero-btns .btn-primary:hover { background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%); transform: translateY(-2px); }
  .group-hero-btns .btn-outline {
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
    border: 1.5px solid rgba(255,255,255,0.35);
    transition: border-color .2s, background .2s, transform .15s;
  }
  .group-hero-btns .btn-outline:hover { border-color: rgba(255,255,255,0.7); background: rgba(255,255,255,0.06); transform: translateY(-2px); }

  /* GROUP STATS */
  .group-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    max-width: 800px;
    margin: 0 auto;
  }
  .group-stat {
    text-align: center;
  }
  .group-stat-num {
    font-family: 'Rajdhani', sans-serif;
    font-size: 36px;
    font-weight: 700;
    color: #3b82f6;
    line-height: 1;
    margin-bottom: 6px;
  }
  .group-stat-label {
    font-size: 11px;
    color: rgba(255,255,255,0.5);
    line-height: 1.4;
  }

  /* OUR GROUP */
  .group-about {
    background: #fff;
    padding: 64px 48px;
  }
  .group-about-inner {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 56px;
    align-items: center;
  }
  .group-about-text .grp-label {
    display: inline-block;
    font-family: 'Rajdhani', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #3b82f6;
    background: rgba(59,130,246,0.08);
    border: 1px solid rgba(59,130,246,0.15);
    padding: 4px 14px;
    border-radius: 3px;
    margin-bottom: 18px;
  }
  .group-about-text h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 34px;
    font-weight: 700;
    color: #111;
    margin-bottom: 14px;
    line-height: 1.15;
  }
  .group-about-text h2 em { color: #3b82f6; font-style: normal; }
  .group-about-text p {
    font-family: 'Exo 2', sans-serif;
    font-size: 14px;
    color: #555;
    line-height: 1.8;
    margin-bottom: 12px;
  }
  .group-about-text p.grp-italic {
    font-family: 'Exo 2', sans-serif;
    font-size: 13px;
    color: #999;
    font-style: italic;
  }
  .group-about-visual {
    border-radius: 16px;
    overflow: hidden;
    aspect-ratio: 4/3;
    box-shadow: 0 20px 56px rgba(0,0,0,0.10);
  }
  .group-about-visual img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  /* GROUP NAV */
  .group-nav-section {
    background: #f8f9fc;
    padding: 72px 48px;
  }
  .group-nav-header {
    text-align: center;
    max-width: 600px;
    margin: 0 auto 40px;
  }
  .group-nav-header .grp-label {
    display: inline-block;
    font-family: 'Rajdhani', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #3b82f6;
    background: rgba(59,130,246,0.08);
    border: 1px solid rgba(59,130,246,0.15);
    padding: 4px 14px;
    border-radius: 3px;
    margin-bottom: 16px;
  }
  .group-nav-header h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 30px;
    font-weight: 700;
    color: #111;
    margin-bottom: 8px;
  }
  .group-nav-header p {
    font-size: 13px;
    color: #888;
    line-height: 1.7;
  }
  .group-nav-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    max-width: 1000px;
    margin: 0 auto;
  }
  /* the four cards are for display only (the user's call, 2026-12-14): no
     link, no "Open the page" line, no hover. The sector pages and Value
     Creation stay reachable from the footer's Group column. */
  .group-nav-card {
    background: #fff;
    border: 1px solid #e8eaef;
    border-radius: 12px;
    overflow: hidden;
    color: inherit;
  }
  .group-nav-card-img {
    height: 160px;
    overflow: hidden;
    position: relative;
  }
  .group-nav-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .group-nav-card-img::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.4) 0%, transparent 50%);
  }
  .group-nav-card-tag {
    position: absolute;
    top: 12px;
    left: 12px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #fff;
    background: rgba(59,130,246,0.8);
    padding: 3px 10px;
    border-radius: 3px;
    z-index: 2;
  }
  .group-nav-card-body {
    padding: 20px 18px;
  }
  .group-nav-card-body h3 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: #111;
    margin-bottom: 8px;
  }
  .group-nav-card-body p {
    font-size: 12px;
    color: #777;
    line-height: 1.6;
  }
  .group-nav-card { display: flex; flex-direction: column; }
  .group-nav-card-body { display: flex; flex-direction: column; flex: 1; }

  /* ENTITIES BY SECTOR */
  .group-glance { background: #fff; padding: 72px 48px; }
  .group-glance-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    max-width: 1100px;
    margin: 0 auto;
  }
  .group-glance-card {
    border: 1px solid #e8eaef;
    border-radius: 14px;
    padding: 26px 24px;
    border-top: 3px solid #3b82f6;
  }
  .group-glance-card h3 { font-family: 'Rajdhani', sans-serif; font-size: 20px; font-weight: 700; margin-bottom: 4px; }
  .group-glance-card h3 a { color: #111; text-decoration: none; }
  .group-glance-card h3 a:hover { color: #2563eb; }
  .group-glance-count { font-size: 12px; color: #8a93a3; margin-bottom: 16px; }
  .group-glance-list { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; gap: 8px; }
  .group-glance-list li {
    padding: 6px 12px;
    border-radius: 999px;
    background: #f3f6fb;
    border: 1px solid #e3e9f3;
    font-family: 'Rajdhani', sans-serif;
    font-size: 13.5px;
    font-weight: 700;
    color: #1f2937;
  }

  /* RESPONSIVE */
  @media(max-width:768px) {
    .group-hero { padding-block: 60px 48px; }
    .group-hero h1 { font-size: 30px; }
    .group-stats { grid-template-columns: repeat(2, 1fr); gap: 24px; }
    .group-about-inner { grid-template-columns: 1fr; gap: 32px; }
    .group-about { padding: 48px 24px; }
    .group-nav-section { padding: 48px 24px; }
    .group-nav-grid { grid-template-columns: 1fr 1fr; }
    .group-glance { padding: 48px 24px; }
    .group-glance-grid { grid-template-columns: 1fr; }
  }
  @media(max-width:480px) {
    .group-hero h1 { font-size: 24px; }
    .group-hero-btns { flex-direction: column; align-items: center; }
    .group-stats { grid-template-columns: repeat(2, 1fr); gap: 16px; }
    .group-stat-num { font-size: 28px; }
    .group-about { padding: 36px 16px; }
    .group-nav-section { padding: 36px 16px; }
    .group-glance { padding: 36px 16px; }
    .group-nav-grid { grid-template-columns: 1fr; }
    .group-about-text h2, .group-nav-header h2 { font-size: 24px; }
  }
</style>
CSS;
include 'includes/header.php';
?>

<!-- HERO -->
<section class="group-hero">
  <div class="group-hero-inner">
    <h1 data-split><?= t('group.the_group') ?></h1>
    <p><?= t('group.a_multi_sector_group_with_real') ?></p>
    <p class="group-hero-desc"><?= t('group.sfg_holding_is_an_integrated_technology') ?></p>
    <div class="group-hero-btns">
      <a href="#sectors" class="btn-primary"><?= t('group.explore_the_sectors') ?></a>
      <a href="value-creation.php" class="btn-outline"><?= t('group.see_how_value_is_created') ?></a>
    </div>
    <div class="group-stats">
      <div class="group-stat">
        <div class="group-stat-num">15+</div>
        <div class="group-stat-label"><?= t('group.entities_across_the_group') ?></div>
      </div>
      <div class="group-stat">
        <div class="group-stat-num">3</div>
        <div class="group-stat-label"><?= t('group.integrated_sectors') ?></div>
      </div>
      <div class="group-stat">
        <div class="group-stat-num">4</div>
        <div class="group-stat-label"><?= t('group.regional_markets') ?></div>
      </div>
      <div class="group-stat">
        <div class="group-stat-num">5</div>
        <div class="group-stat-label"><?= t('group.schools_in_network') ?></div>
      </div>
    </div>
  </div>
</section>

<!-- OUR GROUP -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="group-about">
  <div class="group-about-inner">
    <div class="group-about-text">
      <span class="grp-label"><?= t('group.our_group') ?></span>
      <h2 data-split><?= t('group.iso_city_does_not_operate_alone') ?></h2>
      <p><?= t('group.its_strength_comes_from_drawing_on') ?></p>
      <p><?= t('group.history') ?></p>
      <p class="grp-italic"><?= t('group.this_page_acts_as_a_landing') ?></p>
    </div>
    <div class="group-about-visual">
      <img src="assets/photos/stairs-1.webp" alt="<?= t('group.group_structure_visual') ?>">
    </div>
  </div>
</section>

<!-- GROUP NAVIGATION -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="group-nav-section" id="sectors">
  <div class="group-nav-header">
    <span class="grp-label"><?= t('group.group_navigation') ?></span>
    <h2 data-split><?= t('group.explore_the_structure_in_dedicated_pages') ?></h2>
    <p><?= t('group.each_section_below_links_to_its') ?></p>
  </div>
  <div class="group-nav-grid">
    <article class="group-nav-card">
      <div class="group-nav-card-img">
        <img src="assets/photos/classroom.webp" alt="<?= t('group.education_sector') ?>">
        <span class="group-nav-card-tag"><?= t('group.education') ?></span>
      </div>
      <div class="group-nav-card-body">
        <h3><?= t('group.education_sector') ?></h3>
        <p><?= t('group.schools_accreditation_frameworks_edtech') ?></p>
      </div>
    </article>
    <article class="group-nav-card">
      <div class="group-nav-card-img">
        <img src="assets/photos/data-center.webp" alt="<?= t('group.cyber_ai_sector') ?>">
        <span class="group-nav-card-tag"><?= t('group.cyber_ai') ?></span>
      </div>
      <div class="group-nav-card-body">
        <h3><?= t('group.cyber_ai_sector') ?></h3>
        <p><?= t('group.managed_security_cloud_transformation_ai') ?></p>
      </div>
    </article>
    <article class="group-nav-card">
      <div class="group-nav-card-img">
        <img src="assets/photos/production-line-1.webp" alt="<?= t('group.industrial_sector') ?>">
        <span class="group-nav-card-tag"><?= t('group.industrial') ?></span>
      </div>
      <div class="group-nav-card-body">
        <h3><?= t('group.industrial_sector') ?></h3>
        <p><?= t('group.manufacturing_fiber_optics_data_centre_i') ?></p>
      </div>
    </article>
    <article class="group-nav-card">
      <div class="group-nav-card-img">
        <img src="assets/photos/atrium-skylight.webp" alt="<?= t('group.value_creation') ?>">
        <span class="group-nav-card-tag"><?= t('group.integration') ?></span>
      </div>
      <div class="group-nav-card-body">
        <h3><?= t('group.how_value_is_created') ?></h3>
        <p><?= t('group.the_integration_logic_that_turns_separat') ?></p>
      </div>
    </article>
  </div>
</section>

<!-- ENTITIES BY SECTOR -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="group-glance" id="entities">
  <div class="group-nav-header">
    <span class="grp-label"><?= t('group.glance_label') ?></span>
    <h2 data-split><?= t('group.glance_title') ?></h2>
    <p><?= t('group.glance_intro') ?></p>
  </div>
  <div class="group-glance-grid">
    <div class="group-glance-card">
      <h3><a href="sector-education.php"><?= t('group.education_sector') ?></a></h3>
      <div class="group-glance-count"><?= tn('group.entity_count', 5) ?></div>
      <ul class="group-glance-list">
        <li><?= t('sedu.entity_1_name') ?></li>
        <li><?= t('sedu.entity_2_name') ?></li>
        <li><?= t('sedu.entity_3_name') ?></li>
        <li><?= t('sedu.entity_4_name') ?></li>
        <li><?= t('sedu.entity_5_name') ?></li>
      </ul>
    </div>
    <div class="group-glance-card">
      <h3><a href="sector-cyber-ai.php"><?= t('group.cyber_ai_sector') ?></a></h3>
      <div class="group-glance-count"><?= tn('group.entity_count', 3) ?></div>
      <ul class="group-glance-list">
        <li><?= t('scyber.entity_1_name') ?></li>
        <li><?= t('scyber.entity_2_name') ?></li>
        <li><?= t('scyber.entity_3_name') ?></li>
      </ul>
    </div>
    <div class="group-glance-card">
      <h3><a href="sector-industrial.php"><?= t('group.industrial_sector') ?></a></h3>
      <div class="group-glance-count"><?= tn('group.entity_count', 7) ?></div>
      <ul class="group-glance-list">
        <li><?= t('sind.entity_1_name') ?></li>
        <li><?= t('sind.entity_2_name') ?></li>
        <li><?= t('sind.entity_3_name') ?></li>
        <li><?= t('sind.entity_4_name') ?></li>
        <li><?= t('sind.entity_5_name') ?></li>
        <li><?= t('sind.entity_6_name') ?></li>
        <li><?= t('sind.entity_7_name') ?></li>
      </ul>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
