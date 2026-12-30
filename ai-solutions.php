<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$page_title = t('ai.page_title');
$page_description = t('ai.meta_description');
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
  .dsol-btn-primary:hover { filter: brightness(1.12); transform: translateY(-2px); }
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
  .dsol-stat-num {
    font-family: 'Rajdhani', sans-serif; font-size: 26px; font-weight: 700;
    color: var(--accent); display: block; letter-spacing: 0.01em;
  }
  .dsol-stat-label {
    font-family: 'Exo 2', sans-serif; font-size: 10.5px;
    color: rgba(255,255,255,0.35); letter-spacing: 0.08em; text-transform: uppercase;
  }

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
  .dsol-intro h2 {
    font-family: 'Rajdhani', sans-serif; font-size: clamp(26px, 3vw, 40px);
    font-weight: 700; color: #0a1020; line-height: 1.2; margin-bottom: 18px;
  }
  .dsol-intro p { font-family: 'Exo 2', sans-serif; font-size: 14px; color: #64748b; line-height: 1.8; margin-bottom: 16px; }
  .dsol-intro p:last-of-type { margin-bottom: 28px; }
  .dsol-intro-visual { border-radius: 14px; overflow: hidden; aspect-ratio: 4/3; box-shadow: 0 24px 64px rgba(0,0,0,0.12); }
  .dsol-intro-visual img { width: 100%; height: 100%; object-fit: cover; display: block; }

  .dsol-caps { background: #f6f8fb; padding-block: 88px; }
  .dsol-caps-header { text-align: center; margin-bottom: 52px; }
  .dsol-caps-header h2 {
    font-family: 'Rajdhani', sans-serif; font-size: clamp(26px, 3.5vw, 42px);
    font-weight: 700; color: #0a1020; line-height: 1.15; margin-bottom: 12px;
  }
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
  .dsol-cap-icon {
    width: 48px; height: 48px; border-radius: 12px;
    background: rgba(var(--accent-rgb), 0.1); border: 1px solid rgba(var(--accent-rgb), 0.2);
    display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 20px;
  }
  .dsol-cap-tag {
    display: inline-block; font-family: 'Exo 2', sans-serif; font-size: 9.5px; font-weight: 700;
    letter-spacing: 0.12em; text-transform: uppercase; color: var(--accent);
    border: 1px solid rgba(var(--accent-rgb), 0.35); padding: 2px 9px; border-radius: 3px; margin-bottom: 12px;
  }
  .dsol-cap-card h3 { font-family: 'Rajdhani', sans-serif; font-size: 19px; font-weight: 700; color: #0a1020; margin-bottom: 10px; line-height: 1.25; }
  .dsol-cap-card p { font-family: 'Exo 2', sans-serif; font-size: 13px; color: #64748b; line-height: 1.7; }
  .dsol-cap-card--wide { grid-column: span 2; }

  /* ── SERVICE MODEL ── */
  .dsol-model {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 80%, #0e1d3a 100%);
    padding-block: 88px;
  }
  .dsol-model-header { text-align: center; margin-bottom: 52px; }
  .dsol-model-header h2 {
    font-family: 'Rajdhani', sans-serif; font-size: clamp(26px, 3vw, 40px);
    font-weight: 700; color: #fff; margin-bottom: 12px;
  }
  .dsol-model-header p { font-family: 'Exo 2', sans-serif; font-size: 14px; color: rgba(255,255,255,0.45); max-width: 520px; margin: 0 auto; line-height: 1.75; }
  .dsol-model-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
  .dsol-model-card {
    background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07);
    border-radius: 12px; padding: 28px 24px;
    transition: background .25s, border-color .25s;
  }
  .dsol-model-card:hover { background: rgba(var(--accent-rgb), 0.08); border-color: rgba(var(--accent-rgb), 0.2); }
  .dsol-model-card h4 { font-family: 'Rajdhani', sans-serif; font-size: 18px; font-weight: 700; color: #fff; margin-bottom: 10px; }
  .dsol-model-card p { font-family: 'Exo 2', sans-serif; font-size: 12.5px; color: rgba(255,255,255,0.45); line-height: 1.65; }
  .dsol-model-icon { font-size: 24px; margin-bottom: 14px; display: block; }

  .dsol-buyers { background: #fff; padding-block: 88px; }
  .dsol-buyers-header { text-align: center; margin-bottom: 52px; }
  .dsol-buyers-header h2 { font-family: 'Rajdhani', sans-serif; font-size: clamp(24px, 3vw, 38px); font-weight: 700; color: #0a1020; margin-bottom: 12px; }
  .dsol-buyers-header p { font-family: 'Exo 2', sans-serif; font-size: 14px; color: #64748b; max-width: 520px; margin: 0 auto; line-height: 1.75; }
  .dsol-buyers-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
  .dsol-buyer-card {
    border: 1px solid #e8ecf2; border-radius: 14px; padding: 36px 28px;
    text-align: center; transition: border-color .25s, box-shadow .25s;
  }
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
    .dsol-intro-inner { grid-template-columns: 1fr; gap: 40px; }
    .dsol-caps-grid { grid-template-columns: repeat(2, 1fr); }
    .dsol-cap-card--wide { grid-column: span 2; }
    .dsol-model-grid { grid-template-columns: repeat(2, 1fr); }
    .dsol-buyers-grid { grid-template-columns: repeat(2, 1fr); }
  }
  @media(max-width: 768px) {
    .dsol-hero { padding-block: 60px 48px; }
    .dsol-statsbar { overflow-x: auto; padding: 16px 24px; justify-content: flex-start; }
    .dsol-stat { padding: 0 20px; }
    .dsol-intro, .dsol-caps, .dsol-model, .dsol-buyers, .dsol-cta { padding: 64px 24px; }
    .dsol-caps-grid { grid-template-columns: 1fr; }
    .dsol-cap-card--wide { grid-column: span 1; }
    .dsol-model-grid { grid-template-columns: 1fr; }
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
      <span><?= t('ai.ai_cyber_cloud') ?></span>
    </div>
    <span class="dsol-eyebrow"><?= t('ai.ai_cyber_cloud_2') ?></span>
    <h1 data-split><?= t('ai.intelligent_secure_infrastructure_for_en') ?></h1>
    <p class="dsol-hero-sub">
      <?= t('ai.from_ai_model_deployment_and_cybersecuri') ?>

    </p>
    <div class="dsol-hero-btns">
      <a href="consultation.php?sector=ai" class="dsol-btn-primary"><?= t('solutions.request_a_consultation') ?></a>
      <a href="contact.php" class="dsol-btn-outline"><?= t('header.contact_us') ?></a>
    </div>
  </div>
</section>

<!-- ══ STATS ══ -->
<div class="dsol-statsbar">
  <div class="dsol-stat">
    <span class="dsol-stat-num"><?= t('agritech.ai') ?></span>
    <span class="dsol-stat-label"><?= t('ai.model_deployment') ?></span>
  </div>
  <div class="dsol-stat">
    <span class="dsol-stat-num"><?= t('ai.soc') ?></span>
    <span class="dsol-stat-label"><?= t('ai.security_operations') ?></span>
  </div>
  <div class="dsol-stat">
    <span class="dsol-stat-num"><?= t('ai.cloud') ?></span>
    <span class="dsol-stat-label"><?= t('ai.migration_ready') ?></span>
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
      <div class="dsol-label"><?= t('ai.digital_transformation') ?></div>
      <h2 data-split><?= t('ai.resilient_systems_built_for_institutions') ?></h2>
      <p><?= t('ai.we_don_t_offer_off_the') ?></p>
      <p><?= t('ai.every_engagement_starts_with_a_thorough') ?></p>
      <a href="consultation.php?sector=ai" class="dsol-btn-primary" style="margin-top:8px;"><?= t('ai.discuss_your_requirements') ?></a>
    </div>
    <div class="dsol-intro-visual">
      <img src="assets/photos/data-center.webp" alt="<?= t('ai.ai_and_cloud_infrastructure') ?>">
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
      <h2 data-split><?= t('ai.four_integrated_capabilities_across_the') ?></h2>
      <p><?= t('ai.ai_security_cloud_and_governance_are') ?></p>
    </div>
    <div class="dsol-caps-grid">

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">🧠</div>
        <span class="dsol-cap-tag"><?= t('agritech.ai') ?></span>
        <h3><?= t('ai.ai_model_deployment') ?></h3>
        <p><?= t('ai.custom_ai_model_selection_fine_tuning') ?></p>
      </div>

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">🔐</div>
        <span class="dsol-cap-tag"><?= t('solutions.cybersecurity') ?></span>
        <h3><?= t('ai.cybersecurity_soc') ?></h3>
        <p><?= t('ai.security_operations_centre_setup_threat') ?></p>
      </div>

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">☁️</div>
        <span class="dsol-cap-tag"><?= t('ai.cloud') ?></span>
        <h3><?= t('ai.cloud_architecture_migration') ?></h3>
        <p><?= t('ai.cloud_readiness_assessment_infrastructur') ?></p>
      </div>

      <div class="dsol-cap-card dsol-cap-card--wide">
        <div style="display:grid;grid-template-columns:auto 1fr;gap:24px;align-items:start;">
          <div class="dsol-cap-icon" style="margin-bottom:0;">📋</div>
          <div>
            <span class="dsol-cap-tag"><?= t('solutions.governance') ?></span>
            <h3><?= t('ai.data_governance_compliance_platforms') ?></h3>
            <p><?= t('ai.institutional_data_governance_frameworks') ?></p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══ SERVICE MODEL ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-model">
  <div class="dsol-model-inner">
    <div class="dsol-model-header">
      <div class="dsol-label dsol-label--center" style="color:#60a5fa;"><?= t('ai.how_we_engage') ?></div>
      <h2 data-split><?= t('ai.three_engagement_models_one_delivery_sta') ?></h2>
      <p><?= t('ai.we_structure_engagements_based_on_what') ?></p>
    </div>
    <div class="dsol-model-grid">
      <div class="dsol-model-card">
        <span class="dsol-model-icon">🎯</span>
        <h4><?= t('ai.project_based_delivery') ?></h4>
        <p><?= t('ai.a_scoped_engagement_with_defined_deliver') ?></p>
      </div>
      <div class="dsol-model-card">
        <span class="dsol-model-icon">🔄</span>
        <h4><?= t('ai.managed_services') ?></h4>
        <p><?= t('ai.ongoing_operational_support_for_deployed') ?></p>
      </div>
      <div class="dsol-model-card">
        <span class="dsol-model-icon">🔗</span>
        <h4><?= t('ai.strategic_advisory') ?></h4>
        <p><?= t('ai.senior_level_technology_advisory_for_dig') ?></p>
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
      <h2 data-split><?= t('ai.organizations_where_security_and_intelli') ?></h2>
      <p><?= t('ai.we_work_with_clients_that_operate') ?></p>
    </div>
    <div class="dsol-buyers-grid">
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🏛️</span>
        <h3><?= t('ai.government_public_sector') ?></h3>
        <p><?= t('ai.national_digital_transformation_programs') ?></p>
      </div>
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🏢</span>
        <h3><?= t('ai.enterprise_financial') ?></h3>
        <p><?= t('ai.ai_powered_operations_cloud_native_infra') ?></p>
      </div>
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🏥</span>
        <h3><?= t('ai.healthcare_critical_infrastructure') ?></h3>
        <p><?= t('ai.secure_health_data_systems_operational_t') ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ══ WHO DELIVERS IT ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sx-section is-tint" id="delivered-by">
  <div class="page-inner">
    <div class="sx-head">
      <h2 data-split><?= t('ai.delivered_title') ?></h2>
      <p><?= t('ai.delivered_intro') ?></p>
    </div>
    <table class="sx-table">
      <thead>
        <tr>
          <th scope="col"><?= t('sector.col_entity') ?></th>
          <th scope="col"><?= t('sector.col_role') ?></th>
          <th scope="col"><?= t('sector.col_context') ?></th>
        </tr>
      </thead>
      <tbody>
        <tr><td class="sx-name"><?= t('scyber.entity_1_name') ?></td><td class="sx-role"><?= t('scyber.entity_1_role') ?></td><td class="sx-meta"><span class="sx-pill"><?= t('scyber.entity_1_meta') ?></span></td></tr>
        <tr><td class="sx-name"><?= t('scyber.entity_2_name') ?></td><td class="sx-role"><?= t('scyber.entity_2_role') ?></td><td class="sx-meta"><span class="sx-pill"><?= t('scyber.entity_2_meta') ?></span></td></tr>
        <tr><td class="sx-name"><?= t('scyber.entity_3_name') ?></td><td class="sx-role"><?= t('scyber.entity_3_role') ?></td><td class="sx-meta"><span class="sx-pill"><?= t('scyber.entity_3_meta') ?></span></td></tr>
      </tbody>
    </table>
    <p class="sx-more"><a href="sector-cyber-ai.php"><?= t('sector.see_sector') ?></a></p>
  </div>
</section>

<!-- ══ CTA ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-cta">
  <div class="dsol-cta-inner">
    <h2 data-split><?= t('ai.ready_to_build_intelligent_infrastructur') ?></h2>
    <p><?= t('ai.tell_us_about_your_current_environment') ?></p>
    <div class="dsol-cta-btns">
      <a href="consultation.php?sector=ai" class="dsol-btn-primary"><?= t('solutions.request_a_consultation') ?></a>
      <a href="contact.php" class="dsol-btn-outline"><?= t('header.contact_us') ?></a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
