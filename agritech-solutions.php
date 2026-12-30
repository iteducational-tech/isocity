<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$page_title = t('agritech.page_title');
$page_description = t('agritech.meta_description');
$active_page = 'solutions';
$extra_css = <<<'CSS'
<style>
  :root { --accent: #3b82f6; --accent-2: #60a5fa; --accent-rgb: 59,130,246; }

  .dsol-hero {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding-block: 80px 64px; text-align: center; position: relative; overflow: hidden;
  }
  .dsol-hero::before {
    content: ''; position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%231a6fc4' fill-opacity='0.06'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    pointer-events: none;
  }
  .dsol-hero-inner { max-width: 780px; margin: 0 auto; position: relative; z-index: 1; }
  .dsol-breadcrumb {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Exo 2', sans-serif; font-size: 11px;
    color: rgba(255,255,255,0.35); margin-bottom: 26px;
  }
  .dsol-breadcrumb a { color: rgba(255,255,255,0.45); text-decoration: none; }
  .dsol-breadcrumb a:hover { color: rgba(255,255,255,0.75); }
  .dsol-breadcrumb-sep { color: rgba(255,255,255,0.2); font-size: 13px; }
  .dsol-eyebrow {
    display: inline-block; font-family: 'Exo 2', sans-serif;
    font-size: 11px; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase;
    color: var(--accent-2); background: rgba(var(--accent-rgb), 0.1);
    border: 1px solid rgba(var(--accent-rgb), 0.25); padding: 5px 16px; border-radius: 4px; margin-bottom: 22px;
  }
  .dsol-hero h1 {
    font-family: 'Rajdhani', sans-serif; font-size: clamp(30px, 5vw, 50px);
    font-weight: 700; color: #fff; margin-bottom: 18px; line-height: 1.15;
  }
  .dsol-hero h1 em { color: var(--accent); font-style: normal; }
  .dsol-hero-sub {
    font-family: 'Exo 2', sans-serif; font-size: 14px;
    color: rgba(255,255,255,0.55); line-height: 1.75; max-width: 600px; margin: 0 auto 36px;
  }
  .dsol-hero-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
  .dsol-btn-primary {
    display: inline-block; padding: 11px 28px;
    font-family: 'Rajdhani', sans-serif; font-size: 13px; font-weight: 700;
    letter-spacing: 0.05em; text-transform: uppercase; text-decoration: none;
    border-radius: 4px; background: var(--accent); color: #fff;
    box-shadow: 0 4px 18px rgba(var(--accent-rgb), 0.3); transition: filter .2s, transform .15s;
  }
  .dsol-btn-primary:hover { filter: brightness(1.1); transform: translateY(-2px); }
  .dsol-btn-outline {
    display: inline-block; padding: 11px 28px;
    font-family: 'Rajdhani', sans-serif; font-size: 13px; font-weight: 700;
    letter-spacing: 0.05em; text-transform: uppercase; text-decoration: none;
    border-radius: 4px; background: transparent; color: #fff;
    border: 1.5px solid rgba(255,255,255,0.3); transition: border-color .2s, background .2s, transform .15s;
  }
  .dsol-btn-outline:hover { border-color: rgba(255,255,255,0.65); background: rgba(255,255,255,0.06); transform: translateY(-2px); }

  .dsol-statsbar {
    background: #1a2a4e;
    border-top: 1px solid rgba(255,255,255,0.06); border-bottom: 1px solid rgba(255,255,255,0.06);
    padding: 22px 48px; display: flex; justify-content: center; gap: 0;
  }
  .dsol-stat { padding: 0 48px; border-right: 1px solid rgba(255,255,255,0.08); text-align: center; }
  .dsol-stat:first-child { border-left: 1px solid rgba(255,255,255,0.08); }
  .dsol-stat-num { font-family: 'Rajdhani', sans-serif; font-size: 26px; font-weight: 700; color: var(--accent); display: block; letter-spacing: 0.01em; }
  .dsol-stat-label { font-family: 'Exo 2', sans-serif; font-size: 10.5px; color: rgba(255,255,255,0.35); letter-spacing: 0.08em; text-transform: uppercase; }

  .dsol-label {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: 'Exo 2', sans-serif; font-size: 10.5px; font-weight: 700;
    letter-spacing: 0.16em; text-transform: uppercase; color: var(--accent); margin-bottom: 14px;
  }
  .dsol-label::before { content: ''; width: 18px; height: 2px; background: var(--accent); border-radius: 2px; }
  .dsol-label--center { justify-content: center; }

  .dsol-intro { background: #fff; padding-block: 80px; }
  .dsol-intro-inner {
    display: grid; grid-template-columns: 1fr 1fr; gap: 72px; align-items: center;
  }
  .dsol-intro h2 { font-family: 'Rajdhani', sans-serif; font-size: clamp(26px, 3vw, 40px); font-weight: 700; color: #0a1020; line-height: 1.2; margin-bottom: 18px; }
  .dsol-intro p { font-family: 'Exo 2', sans-serif; font-size: 14px; color: #64748b; line-height: 1.8; margin-bottom: 16px; }
  .dsol-intro p:last-of-type { margin-bottom: 28px; }
  .dsol-intro-visual { border-radius: 14px; overflow: hidden; aspect-ratio: 4/3; box-shadow: 0 24px 64px rgba(0,0,0,0.12); }
  .dsol-intro-visual img { width: 100%; height: 100%; object-fit: cover; display: block; }

  .dsol-caps { background: #f6f8fb; padding-block: 88px; }
  .dsol-caps-header { text-align: center; margin-bottom: 52px; }
  .dsol-caps-header h2 { font-family: 'Rajdhani', sans-serif; font-size: clamp(26px, 3.5vw, 42px); font-weight: 700; color: #0a1020; line-height: 1.15; margin-bottom: 12px; }
  .dsol-caps-header p { font-family: 'Exo 2', sans-serif; font-size: 14px; color: #64748b; max-width: 560px; margin: 0 auto; line-height: 1.75; }
  .dsol-caps-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
  .dsol-cap-card {
    background: #fff; border: 1px solid #e8ecf2; border-radius: 14px;
    padding: 32px 28px; transition: border-color .25s, box-shadow .25s, transform .25s;
    position: relative; overflow: hidden;
  }
  .dsol-cap-card::before {
    content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 3px;
    background: var(--accent); transform: scaleX(0); transform-origin: left; transition: transform .35s ease;
  }
  .dsol-cap-card:hover { border-color: rgba(var(--accent-rgb), 0.3); box-shadow: 0 12px 40px rgba(var(--accent-rgb), 0.08); transform: translateY(-3px); }
  .dsol-cap-card:hover::before { transform: scaleX(1); }
  .dsol-cap-icon { width: 48px; height: 48px; border-radius: 12px; background: rgba(var(--accent-rgb), 0.1); border: 1px solid rgba(var(--accent-rgb), 0.2); display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 20px; }
  .dsol-cap-tag { display: inline-block; font-family: 'Exo 2', sans-serif; font-size: 9.5px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--accent); border: 1px solid rgba(var(--accent-rgb), 0.35); padding: 2px 9px; border-radius: 3px; margin-bottom: 12px; }
  .dsol-cap-card h3 { font-family: 'Rajdhani', sans-serif; font-size: 19px; font-weight: 700; color: #0a1020; margin-bottom: 10px; line-height: 1.25; }
  .dsol-cap-card p { font-family: 'Exo 2', sans-serif; font-size: 13px; color: #64748b; line-height: 1.7; }
  .dsol-cap-card--wide { grid-column: span 2; }

  /* ── IMPACT ── */
  .dsol-impact {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 80%, #0e1d3a 100%);
    padding-block: 88px;
  }
  .dsol-impact-inner { display: grid; grid-template-columns: 1fr 1fr; gap: 72px; align-items: center; }
  .dsol-impact-text h2 { font-family: 'Rajdhani', sans-serif; font-size: clamp(26px, 3vw, 40px); font-weight: 700; color: #fff; line-height: 1.2; margin-bottom: 18px; }
  .dsol-impact-text p { font-family: 'Exo 2', sans-serif; font-size: 14px; color: rgba(255,255,255,0.5); line-height: 1.8; margin-bottom: 16px; }
  .dsol-impact-points { display: flex; flex-direction: column; gap: 12px; }
  .dsol-impact-pt {
    display: flex; align-items: flex-start; gap: 12px;
    background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07);
    border-radius: 10px; padding: 14px 16px;
  }
  .dsol-impact-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--accent); flex-shrink: 0; margin-top: 4px; }
  .dsol-impact-pt p { font-family: 'Exo 2', sans-serif; font-size: 13px; color: rgba(255,255,255,0.6); line-height: 1.6; margin: 0; }

  .dsol-buyers { background: #fff; padding-block: 88px; }
  .dsol-buyers-header { text-align: center; margin-bottom: 52px; }
  .dsol-buyers-header h2 { font-family: 'Rajdhani', sans-serif; font-size: clamp(24px, 3vw, 38px); font-weight: 700; color: #0a1020; margin-bottom: 12px; }
  .dsol-buyers-header p { font-family: 'Exo 2', sans-serif; font-size: 14px; color: #64748b; max-width: 520px; margin: 0 auto; line-height: 1.75; }
  .dsol-buyers-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
  .dsol-buyer-card { border: 1px solid #e8ecf2; border-radius: 14px; padding: 36px 28px; text-align: center; transition: border-color .25s, box-shadow .25s; }
  .dsol-buyer-card:hover { border-color: rgba(var(--accent-rgb), 0.3); box-shadow: 0 8px 32px rgba(var(--accent-rgb), 0.08); }
  .dsol-buyer-icon { font-size: 32px; margin-bottom: 16px; display: block; }
  .dsol-buyer-card h3 { font-family: 'Rajdhani', sans-serif; font-size: 20px; font-weight: 700; color: #0a1020; margin-bottom: 10px; }
  .dsol-buyer-card p { font-family: 'Exo 2', sans-serif; font-size: 13px; color: #64748b; line-height: 1.7; }

  .dsol-cta {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding: 88px 48px; text-align: center; position: relative; overflow: hidden;
  }
  .dsol-cta::before {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(ellipse 70% 55% at 50% 110%, rgba(var(--accent-rgb), 0.14) 0%, transparent 60%);
    pointer-events: none;
  }
  .dsol-cta-inner { position: relative; z-index: 1; max-width: 600px; margin: 0 auto; }
  .dsol-cta h2 { font-family: 'Rajdhani', sans-serif; font-size: clamp(28px, 4vw, 46px); font-weight: 700; color: #fff; margin-bottom: 14px; line-height: 1.15; }
  .dsol-cta h2 em { color: var(--accent); font-style: normal; }
  .dsol-cta p { font-family: 'Exo 2', sans-serif; font-size: 14px; color: rgba(255,255,255,0.45); line-height: 1.75; margin-bottom: 36px; }
  .dsol-cta-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }

  @media(max-width: 1024px) {
    .dsol-intro-inner, .dsol-impact-inner { grid-template-columns: 1fr; gap: 40px; }
    .dsol-caps-grid { grid-template-columns: repeat(2, 1fr); }
    .dsol-cap-card--wide { grid-column: span 2; }
    .dsol-buyers-grid { grid-template-columns: repeat(2, 1fr); }
  }
  @media(max-width: 768px) {
    .dsol-hero { padding-block: 60px 48px; }
    .dsol-statsbar { overflow-x: auto; padding: 16px 24px; justify-content: flex-start; }
    .dsol-stat { padding: 0 20px; }
    .dsol-intro, .dsol-caps, .dsol-impact, .dsol-buyers, .dsol-cta { padding: 64px 24px; }
    .dsol-caps-grid { grid-template-columns: 1fr; }
    .dsol-cap-card--wide { grid-column: span 1; }
    .dsol-buyers-grid { grid-template-columns: 1fr; }
  }
  @media(max-width: 480px) { .dsol-hero h1 { font-size: 28px; } }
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
      <span><?= t('agritech.agritech_smart_farming') ?></span>
    </div>
    <span class="dsol-eyebrow"><?= t('agritech.agritech_smart_farming_2') ?></span>
    <h1 data-split><?= t('agritech.precision_agriculture_powered_by_ai_iot') ?></h1>
    <p class="dsol-hero-sub">
      <?= t('agritech.we_bring_intelligent_field_systems_to') ?>

    </p>
    <div class="dsol-hero-btns">
      <a href="consultation.php?sector=agritech" class="dsol-btn-primary"><?= t('solutions.request_a_consultation') ?></a>
      <a href="contact.php" class="dsol-btn-outline"><?= t('header.contact_us') ?></a>
    </div>
  </div>
</section>

<!-- ══ STATS ══ -->
<div class="dsol-statsbar">
  <div class="dsol-stat">
    <span class="dsol-stat-num"><?= t('agritech.iot') ?></span>
    <span class="dsol-stat-label"><?= t('agritech.sensor_networks') ?></span>
  </div>
  <div class="dsol-stat">
    <span class="dsol-stat-num"><?= t('agritech.ai') ?></span>
    <span class="dsol-stat-label"><?= t('solutions.crop_analytics') ?></span>
  </div>
  <div class="dsol-stat">
    <span class="dsol-stat-num"><?= t('agritech.auto') ?></span>
    <span class="dsol-stat-label"><?= t('agritech.field_robotics') ?></span>
  </div>
  <div class="dsol-stat">
    <span class="dsol-stat-num"><?= t('agritech.smart') ?></span>
    <span class="dsol-stat-label"><?= t('agritech.irrigation_ready') ?></span>
  </div>
</div>

<!-- ══ INTRO ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-intro">
  <div class="dsol-intro-inner">
    <div>
      <div class="dsol-label"><?= t('agritech.field_level_modernization') ?></div>
      <h2 data-split><?= t('agritech.technology_that_works_where_agriculture') ?></h2>
      <p><?= t('agritech.our_agritech_solutions_are_designed_for') ?></p>
      <p><?= t('agritech.from_a_single_farm_deployment_to') ?></p>
      <a href="consultation.php?sector=agritech" class="dsol-btn-primary" style="margin-top:8px;"><?= t('agritech.discuss_your_project') ?></a>
    </div>
    <div class="dsol-intro-visual">
      <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=800&h=600&fit=crop" alt="<?= t('agritech.smart_agriculture_field_operations') ?>">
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
      <h2 data-split><?= t('agritech.four_capabilities_covering_the_full_farm') ?></h2>
      <p><?= t('agritech.each_capability_can_be_deployed_independ') ?></p>
    </div>
    <div class="dsol-caps-grid">

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">🤖</div>
        <span class="dsol-cap-tag"><?= t('agritech.robotics') ?></span>
        <h3><?= t('solutions.agricultural_robots') ?></h3>
        <p><?= t('agritech.autonomous_field_robots_for_planting_spr') ?></p>
      </div>

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">📡</div>
        <span class="dsol-cap-tag"><?= t('agritech.iot') ?></span>
        <h3><?= t('agritech.iot_sensor_networks') ?></h3>
        <p><?= t('agritech.soil_moisture_temperature_humidity_and_e') ?></p>
      </div>

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">💧</div>
        <span class="dsol-cap-tag"><?= t('agritech.irrigation') ?></span>
        <h3><?= t('agritech.smart_irrigation_water_control') ?></h3>
        <p><?= t('agritech.ai_driven_irrigation_scheduling_and_auto') ?></p>
      </div>

      <div class="dsol-cap-card dsol-cap-card--wide">
        <div style="display:grid;grid-template-columns:auto 1fr;gap:24px;align-items:start;">
          <div class="dsol-cap-icon" style="margin-bottom:0;">📊</div>
          <div>
            <span class="dsol-cap-tag"><?= t('agritech.analytics') ?></span>
            <h3><?= t('agritech.crop_analytics_yield_forecasting') ?></h3>
            <p><?= t('agritech.ai_powered_platforms_that_aggregate_sens') ?></p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══ IMPACT ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-impact">
  <div class="dsol-impact-inner">
    <div class="dsol-impact-text">
      <div class="dsol-label" style="color: #60a5fa;"><?= t('agritech.why_precision_agriculture_matters') ?></div>
      <h2 data-split><?= t('agritech.measurable_outcomes_not_just_technology') ?></h2>
      <p><?= t('agritech.we_design_deployments_around_specific_op') ?></p>
    </div>
    <div class="dsol-impact-points">
      <div class="dsol-impact-pt">
        <div class="dsol-impact-dot"></div>
        <p><?= t('agritech.reduced_water_consumption_through_ai_opt') ?></p>
      </div>
      <div class="dsol-impact-pt">
        <div class="dsol-impact-dot"></div>
        <p><?= t('agritech.earlier_pest_and_disease_detection_throu') ?></p>
      </div>
      <div class="dsol-impact-pt">
        <div class="dsol-impact-dot"></div>
        <p><?= t('agritech.reduced_reliance_on_manual_labor_for') ?></p>
      </div>
      <div class="dsol-impact-pt">
        <div class="dsol-impact-dot"></div>
        <p><?= t('agritech.verifiable_data_trails_for_compliance_wi') ?></p>
      </div>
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
      <h2 data-split><?= t('agritech.from_commercial_farms_to_national_develo') ?></h2>
      <p><?= t('agritech.we_work_with_organizations_that_manage') ?></p>
    </div>
    <div class="dsol-buyers-grid">
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🌾</span>
        <h3><?= t('agritech.commercial_farms') ?></h3>
        <p><?= t('agritech.large_scale_farming_operations_looking_t') ?></p>
      </div>
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🏛️</span>
        <h3><?= t('agritech.agricultural_ministries') ?></h3>
        <p><?= t('agritech.national_food_security_programs_rural_de') ?></p>
      </div>
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🌍</span>
        <h3><?= t('agritech.development_programs') ?></h3>
        <p><?= t('agritech.international_development_organizations') ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ══ PROJECT STATUS ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sx-section is-tint" id="project-status">
  <div class="page-inner">
    <div class="sx-head">
      <span class="sx-status"><?= t('agritech.status_pill') ?></span>
      <h2 data-split><?= t('agritech.status_title') ?></h2>
      <p><?= t('agritech.status_text') ?></p>
    </div>
    <div class="sx-facts">
      <div class="sx-fact"><div class="sx-fact-num" dir="ltr">30%</div><div class="sx-fact-label"><?= t('agritech.target_water') ?></div></div>
      <div class="sx-fact"><div class="sx-fact-num" dir="ltr">20%</div><div class="sx-fact-label"><?= t('agritech.target_pesticide') ?></div></div>
      <div class="sx-fact"><div class="sx-fact-num" dir="ltr">6</div><div class="sx-fact-label"><?= t('agritech.fact_offer') ?></div></div>
      <div class="sx-fact"><div class="sx-fact-num" dir="ltr">4</div><div class="sx-fact-label"><?= t('agritech.fact_phases') ?></div></div>
    </div>
  </div>
</section>

<!-- ══ ROADMAP ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sx-section" id="roadmap">
  <div class="page-inner">
    <div class="sx-head">
      <h2 data-split><?= t('agritech.phases_title') ?></h2>
      <p><?= t('agritech.phases_intro') ?></p>
    </div>
    <div class="sx-steps">
      <div class="sx-step"><div class="sx-step-num">1</div><div><h3><?= t('agritech.phase_1_title') ?></h3><p><?= t('agritech.phase_1_text') ?></p></div></div>
      <div class="sx-step"><div class="sx-step-num">2</div><div><h3><?= t('agritech.phase_2_title') ?></h3><p><?= t('agritech.phase_2_text') ?></p></div></div>
      <div class="sx-step"><div class="sx-step-num">3</div><div><h3><?= t('agritech.phase_3_title') ?></h3><p><?= t('agritech.phase_3_text') ?></p></div></div>
      <div class="sx-step"><div class="sx-step-num">4</div><div><h3><?= t('agritech.phase_4_title') ?></h3><p><?= t('agritech.phase_4_text') ?></p></div></div>
    </div>
  </div>
</section>

<!-- ══ BEYOND THE EQUIPMENT ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sx-section is-tint" id="services">
  <div class="page-inner">
    <div class="sx-head">
      <h2 data-split><?= t('agritech.more_title') ?></h2>
      <p><?= t('agritech.more_intro') ?></p>
    </div>
    <div class="sx-cards">
      <div class="sx-card"><h3><?= t('agritech.more_1_title') ?></h3><p><?= t('agritech.more_1_text') ?></p></div>
      <div class="sx-card"><h3><?= t('agritech.more_2_title') ?></h3><p><?= t('agritech.more_2_text') ?></p></div>
      <div class="sx-card"><h3><?= t('agritech.more_3_title') ?></h3><p><?= t('agritech.more_3_text') ?></p></div>
      <div class="sx-card"><h3><?= t('agritech.more_4_title') ?></h3><p><?= t('agritech.more_4_text') ?></p></div>
    </div>
  </div>
</section>

<!-- ══ CTA ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-cta">
  <div class="dsol-cta-inner">
    <h2 data-split><?= t('agritech.ready_to_modernize_your_agricultural_ope') ?></h2>
    <p><?= t('agritech.tell_us_about_your_land_area') ?></p>
    <div class="dsol-cta-btns">
      <a href="consultation.php?sector=agritech" class="dsol-btn-primary"><?= t('solutions.request_a_consultation') ?></a>
      <a href="contact.php" class="dsol-btn-outline"><?= t('header.contact_us') ?></a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
