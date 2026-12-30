<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$page_title = t('partnerships.page_title');
$page_description = t('partnerships.meta_description');
$active_page = 'partnerships';
$extra_css = <<<'CSS'
<style>
  /* PARTNERSHIPS HERO */
  .pship-hero {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding-block: 80px;
  }
  .pship-hero-inner {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 64px;
    align-items: center;
  }
  .pship-eyebrow {
    display: inline-block;
    font-family: 'Exo 2', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #60a5fa;
    background: rgba(59,130,246,0.12);
    border: 1px solid rgba(59,130,246,0.25);
    padding: 5px 16px;
    border-radius: 20px;
    margin-bottom: 22px;
  }
  .pship-hero h1 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(36px, 5vw, 58px);
    font-weight: 700;
    color: #fff;
    line-height: 1.08;
    margin-bottom: 20px;
  }
  .pship-hero h1 em { color: #3b82f6; font-style: normal; }
  .pship-hero-desc {
    font-family: 'Exo 2', sans-serif;
    font-size: 14px;
    color: rgba(255,255,255,0.55);
    line-height: 1.75;
    margin-bottom: 32px;
    max-width: 480px;
  }
  .pship-hero-btns {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 32px;
  }
  .pship-hero-btns .btn-primary {
    display: inline-block;
    padding: 11px 28px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    text-decoration: none;
    border-radius: 4px;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #fff;
    transition: background .2s, transform .15s;
  }
  .pship-hero-btns .btn-primary:hover { background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%); transform: translateY(-2px); }
  .pship-hero-btns .btn-outline {
    display: inline-block;
    padding: 11px 28px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    text-decoration: none;
    border-radius: 4px;
    background: rgba(255,255,255,0.06);
    color: #fff;
    border: 1.5px solid rgba(255,255,255,0.2);
    transition: border-color .2s, background .2s, transform .15s;
  }
  .pship-hero-btns .btn-outline:hover { border-color: rgba(255,255,255,0.5); background: rgba(255,255,255,0.10); transform: translateY(-2px); }

  /* HERO PILLS */
  .pship-hero-pills {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }
  .pship-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-family: 'Exo 2', sans-serif;
    font-size: 12px;
    font-weight: 500;
    color: rgba(255,255,255,0.55);
    padding: 6px 16px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 20px;
  }
  .pship-pill::before {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #3b82f6;
    flex-shrink: 0;
  }

  /* HERO RIGHT CARD */
  .pship-hero-card {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 20px;
    overflow: hidden;
  }
  .pship-hero-card-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    border-bottom: 1px solid rgba(255,255,255,0.08);
  }
  .pship-hero-stat {
    padding: 28px 28px;
  }
  .pship-hero-stat:first-child {
    border-right: 1px solid rgba(255,255,255,0.08);
  }
  .pship-stat-num {
    font-family: 'Rajdhani', sans-serif;
    font-size: 34px;
    font-weight: 700;
    color: #fff;
    line-height: 1;
    margin-bottom: 8px;
  }
  .pship-stat-label {
    font-family: 'Exo 2', sans-serif;
    font-size: 12px;
    color: rgba(255,255,255,0.45);
    line-height: 1.4;
  }
  .pship-card-approach {
    padding: 28px 28px;
  }
  .pship-card-approach-label {
    font-family: 'Exo 2', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.35);
    margin-bottom: 10px;
  }
  .pship-card-approach p {
    font-family: 'Exo 2', sans-serif;
    font-size: 13px;
    color: rgba(255,255,255,0.55);
    line-height: 1.7;
    margin: 0;
  }

  /* APPROACH */
  .pship-approach {
    background: #fff;
    padding: 56px 48px;
    text-align: center;
  }
  .pship-approach-inner {
    max-width: 640px;
    margin: 0 auto;
  }
  .pship-approach .pship-label {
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
  .pship-approach p {
    font-size: 14px;
    color: #555;
    line-height: 1.8;
  }

  /* MODELS SECTION */
  .pship-models {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding: 72px 48px;
  }
  .pship-models-header {
    text-align: center;
    max-width: 600px;
    margin: 0 auto 48px;
  }
  .pship-models-header .pship-label {
    display: inline-block;
    font-family: 'Rajdhani', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #60a5fa;
    background: rgba(59,130,246,0.12);
    border: 1px solid rgba(59,130,246,0.25);
    padding: 4px 14px;
    border-radius: 3px;
    margin-bottom: 16px;
  }
  .pship-models-header h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 30px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 8px;
  }
  .pship-models-header p {
    font-size: 13px;
    color: rgba(255,255,255,0.5);
    line-height: 1.7;
  }

  /* MODEL CARDS */
  .pship-model-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    max-width: 1000px;
    margin: 0 auto;
  }
  .pship-model-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    padding: 32px 28px;
    transition: transform .3s, box-shadow .3s, border-color .3s, background .3s;
  }
  .pship-model-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 36px rgba(0,0,0,0.25);
    border-color: rgba(59,130,246,0.3);
    background: rgba(255,255,255,0.08);
  }
  .pship-model-num {
    font-family: 'Rajdhani', sans-serif;
    font-size: 11px;
    font-weight: 700;
    color: #60a5fa;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 8px;
  }
  .pship-model-card h3 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 14px;
    line-height: 1.3;
  }
  .pship-model-card p {
    font-size: 13px;
    color: rgba(255,255,255,0.55);
    line-height: 1.7;
    margin-bottom: 12px;
  }
  .pship-model-card p.pship-best {
    font-size: 12px;
    color: #60a5fa;
    font-weight: 600;
  }
  .pship-model-card p.pship-example {
    font-size: 12px;
    color: rgba(255,255,255,0.4);
    font-style: italic;
    border-inline-start: 3px solid rgba(59,130,246,0.3);
    padding-inline-start: 12px;
  }
  .pship-model-card p.pship-capacity {
    font-size: 12px;
    color: rgba(255,255,255,0.5);
    background: rgba(255,255,255,0.05);
    padding: 8px 12px;
    border-radius: 6px;
  }

  /* CTA */
  .pship-cta {
    background: #fff;
    padding: 64px 48px;
    text-align: center;
  }
  .pship-cta h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 28px;
    font-weight: 700;
    color: #111;
    margin-bottom: 12px;
  }
  .pship-cta p {
    font-size: 13px;
    color: #666;
    line-height: 1.7;
    max-width: 500px;
    margin: 0 auto 28px;
  }
  .pship-cta .btn-primary {
    display: inline-block;
    padding: 12px 32px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    text-decoration: none;
    border-radius: 4px;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: #fff;
    box-shadow: 0 4px 16px rgba(59,130,246,0.25);
    transition: background .2s, transform .15s, box-shadow .2s;
  }
  .pship-cta .btn-primary:hover { background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%); transform: translateY(-2px); box-shadow: 0 6px 24px rgba(59,130,246,0.35); }

  /* RESPONSIVE */
  @media(max-width:1024px) {
    .pship-hero-inner { grid-template-columns: 1fr; gap: 40px; }
    .pship-hero { padding-block: 60px; }
    .pship-hero-desc { max-width: 100%; }
  }
  @media(max-width:768px) {
    .pship-hero { padding-block: 52px; }
    .pship-approach, .pship-models { padding: 48px 24px; }
    .pship-model-grid { grid-template-columns: 1fr; }
    .pship-cta { padding: 48px 24px; }
    .pship-hero-card-stats { grid-template-columns: 1fr 1fr; }
  }
  @media(max-width:480px) {
    .pship-hero-btns { flex-direction: column; align-items: flex-start; }
    .pship-stat-num { font-size: 26px; }
    .pship-approach, .pship-models { padding: 36px 16px; }
    .pship-models-header h2 { font-size: 24px; }
    .pship-cta { padding: 36px 16px; }
    .pship-cta h2 { font-size: 22px; }
    .pship-hero-stat { padding: 20px 18px; }
    .pship-card-approach { padding: 20px 18px; }
  }
</style>
CSS;
include 'includes/header.php';
?>

<!-- HERO -->
<section class="pship-hero">
  <div class="pship-hero-inner">

    <!-- Left -->
    <div class="pship-hero-left">
      <span class="pship-eyebrow"><?= t('header.partnerships') ?></span>
      <h1 data-split><?= t('partnerships.structured_ways_to_work_with_the') ?></h1>
      <p class="pship-hero-desc"><?= t('partnerships.sfg_holding_works_with_governments_insti') ?></p>
      <div class="pship-hero-btns">
        <a href="#models" class="btn-primary"><?= t('partnerships.explore_partnership_models') ?></a>
        <a href="contact.php?subject=consultation" class="btn-outline"><?= t('solutions.request_a_consultation') ?></a>
      </div>
      <div class="pship-hero-pills">
        <span class="pship-pill"><?= t('partnerships.oem_white_label') ?></span>
        <span class="pship-pill"><?= t('partnerships.joint_ventures') ?></span>
        <span class="pship-pill"><?= t('partnerships.technology_integration') ?></span>
      </div>
    </div>

    <!-- Right card -->
    <div class="pship-hero-right">
      <div class="pship-hero-card">
        <div class="pship-hero-card-stats">
          <div class="pship-hero-stat">
            <div class="pship-stat-num">4</div>
            <div class="pship-stat-label"><?= t('partnerships.partnership_models') ?></div>
          </div>
          <div class="pship-hero-stat">
            <div class="pship-stat-num"><?= t('partnerships.18_skus') ?></div>
            <div class="pship-stat-label"><?= t('partnerships.assembly_line_capacity_base') ?></div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- APPROACH -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="pship-approach">
  <div class="pship-approach-inner">
    <span class="pship-label"><?= t('partnerships.approach') ?></span>
    <p><?= t('partnerships.not_a_vague_collaboration_message_each') ?></p>
  </div>
</section>

<!-- MODELS -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="pship-models" id="models">
  <div class="pship-models-header">
    <span class="pship-label"><?= t('partnerships.our_models') ?></span>
    <h2 data-split><?= t('partnerships.four_partnership_structures') ?></h2>
    <p><?= t('partnerships.below_are_the_four_partnership_models') ?></p>
  </div>
  <div class="pship-model-grid">

    <!-- Model 1 -->
    <div class="pship-model-card">
      <div class="pship-model-num"><?= t('partnerships.model_1') ?></div>
      <h3><?= t('partnerships.oem_white_label_manufacturing') ?></h3>
      <p><?= t('partnerships.you_define_the_specifications_we_manufac') ?></p>
      <p><?= t('partnerships.custom_device_configuration_branded_pack') ?></p>
      <p class="pship-best"><?= t('partnerships.best_for_technology_distributors_educati') ?></p>
      <p class="pship-capacity"><?= t('partnerships.capacity_iso_city_assembly_line_18') ?></p>
      <p class="pship-example"><?= t('partnerships.example_ministry_of_education_bulk_table') ?></p>
    </div>

    <!-- Model 2 -->
    <div class="pship-model-card">
      <div class="pship-model-num"><?= t('partnerships.model_2') ?></div>
      <h3><?= t('partnerships.joint_ventures_co_investment') ?></h3>
      <p><?= t('partnerships.shared_ownership_shared_risk_shared_retu') ?></p>
      <p class="pship-example"><?= t('partnerships.current_precedent_agritech_city_factory') ?></p>
      <p class="pship-best"><?= t('partnerships.best_for_international_technology_compan') ?></p>
      <p><?= t('partnerships.focus_long_term_collaboration_with_share') ?></p>
    </div>

    <!-- Model 3 -->
    <div class="pship-model-card">
      <div class="pship-model-num"><?= t('partnerships.model_3') ?></div>
      <h3><?= t('partnerships.technology_integration_licensing') ?></h3>
      <p><?= t('partnerships.your_technology_our_deployment_infrastru') ?></p>
      <p class="pship-example"><?= t('partnerships.current_precedent_edibon_collaboration_e') ?></p>
      <p class="pship-best"><?= t('partnerships.best_for_edtech_companies_ai_ml') ?></p>
      <p><?= t('partnerships.fit_ideal_where_the_partner_already') ?></p>
    </div>

    <!-- Model 4 -->
    <div class="pship-model-card">
      <div class="pship-model-num"><?= t('partnerships.model_4') ?></div>
      <h3><?= t('partnerships.institutional_government_partnerships') ?></h3>
      <p><?= t('partnerships.multi_sector_engagements_where_the_group') ?></p>
      <p class="pship-example"><?= t('partnerships.current_precedent_university_of_jordan_m') ?></p>
      <p class="pship-example"><?= t('partnerships.also_zain_ksa_mssp_agreement_silver') ?></p>
      <p class="pship-best"><?= t('partnerships.best_for_government_ministries_developme') ?></p>
      <p><?= t('partnerships.strength_one_integrated_engagement_model') ?></p>
    </div>

  </div>
</section>

<!-- CTA -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="pship-cta">
  <h2 data-split><?= t('partnerships.have_a_project_in_mind') ?></h2>
  <p><?= t('partnerships.tell_us_about_your_sector_scale') ?></p>
  <a href="contact.php?subject=consultation" class="btn-primary"><?= t('solutions.request_a_consultation') ?></a>
</section>

<?php include 'includes/footer.php'; ?>
