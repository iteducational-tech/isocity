<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$page_title = t('edusol.page_title');
$page_description = t('edusol.meta_description');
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
    display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'Exo 2', sans-serif; font-size: 11px;
    color: rgba(255,255,255,0.35); margin-bottom: 26px;
  }
  .dsol-breadcrumb a { color: rgba(255,255,255,0.45); text-decoration: none; }
  .dsol-breadcrumb a:hover { color: rgba(255,255,255,0.75); }
  .dsol-breadcrumb-sep { color: rgba(255,255,255,0.2); font-size: 13px; }
  .dsol-eyebrow {
    display: inline-block;
    font-family: 'Exo 2', sans-serif; font-size: 11px; font-weight: 700;
    letter-spacing: 0.14em; text-transform: uppercase;
    color: var(--accent-2);
    background: rgba(var(--accent-rgb), 0.1);
    border: 1px solid rgba(var(--accent-rgb), 0.25);
    padding: 5px 16px; border-radius: 4px; margin-bottom: 22px;
  }
  .dsol-hero h1 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(30px, 5vw, 50px); font-weight: 700;
    color: #fff; margin-bottom: 18px; line-height: 1.15;
  }
  .dsol-hero h1 em { color: var(--accent); font-style: normal; }
  .dsol-hero-sub {
    font-family: 'Exo 2', sans-serif; font-size: 14px;
    color: rgba(255,255,255,0.55); line-height: 1.75;
    max-width: 600px; margin: 0 auto 36px;
  }
  .dsol-hero-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
  .dsol-btn-primary {
    display: inline-block; padding: 11px 28px;
    font-family: 'Rajdhani', sans-serif; font-size: 13px; font-weight: 700;
    letter-spacing: 0.05em; text-transform: uppercase; text-decoration: none;
    border-radius: 4px; background: var(--accent); color: #fff;
    box-shadow: 0 4px 18px rgba(var(--accent-rgb), 0.3);
    transition: filter .2s, transform .15s;
  }
  .dsol-btn-primary:hover { filter: brightness(1.12); transform: translateY(-2px); }
  .dsol-btn-outline {
    display: inline-block; padding: 11px 28px;
    font-family: 'Rajdhani', sans-serif; font-size: 13px; font-weight: 700;
    letter-spacing: 0.05em; text-transform: uppercase; text-decoration: none;
    border-radius: 4px; background: transparent; color: #fff;
    border: 1.5px solid rgba(255,255,255,0.3);
    transition: border-color .2s, background .2s, transform .15s;
  }
  .dsol-btn-outline:hover { border-color: rgba(255,255,255,0.65); background: rgba(255,255,255,0.06); transform: translateY(-2px); }

  /* ── STATS ── */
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

  /* ── LABEL ── */
  .dsol-label {
    display: inline-flex; align-items: center; gap: 8px;
    font-family: 'Exo 2', sans-serif; font-size: 10.5px; font-weight: 700;
    letter-spacing: 0.16em; text-transform: uppercase;
    color: var(--accent); margin-bottom: 14px;
  }
  .dsol-label::before { content: ''; width: 18px; height: 2px; background: var(--accent); border-radius: 2px; }
  .dsol-label--center { justify-content: center; }

  /* ── INTRO ── */
  .dsol-intro { background: #fff; padding-block: 80px; }
  .dsol-intro-inner {
    display: grid; grid-template-columns: 1fr 1fr; gap: 72px; align-items: center;
  }
  .dsol-intro h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(26px, 3vw, 40px); font-weight: 700;
    color: #0a1020; line-height: 1.2; margin-bottom: 18px;
  }
  .dsol-intro p {
    font-family: 'Exo 2', sans-serif; font-size: 14px;
    color: #64748b; line-height: 1.8; margin-bottom: 16px;
  }
  .dsol-intro p:last-of-type { margin-bottom: 28px; }
  .dsol-intro-visual { border-radius: 14px; overflow: hidden; aspect-ratio: 4/3; box-shadow: 0 24px 64px rgba(0,0,0,0.12); }
  .dsol-intro-visual img { width: 100%; height: 100%; object-fit: cover; display: block; }

  /* ── CAPABILITIES ── */
  .dsol-caps { background: #f6f8fb; padding-block: 88px; }
  .dsol-caps-header { text-align: center; margin-bottom: 52px; }
  .dsol-caps-header h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(26px, 3.5vw, 42px); font-weight: 700;
    color: #0a1020; line-height: 1.15; margin-bottom: 12px;
  }
  .dsol-caps-header p {
    font-family: 'Exo 2', sans-serif; font-size: 14px; color: #64748b;
    max-width: 560px; margin: 0 auto; line-height: 1.75;
  }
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
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; margin-bottom: 20px;
  }
  .dsol-cap-tag {
    display: inline-block; font-family: 'Exo 2', sans-serif;
    font-size: 9.5px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase;
    color: var(--accent); border: 1px solid rgba(var(--accent-rgb), 0.35);
    padding: 2px 9px; border-radius: 3px; margin-bottom: 12px;
  }
  .dsol-cap-card h3 {
    font-family: 'Rajdhani', sans-serif; font-size: 19px; font-weight: 700;
    color: #0a1020; margin-bottom: 10px; line-height: 1.25;
  }
  .dsol-cap-card p { font-family: 'Exo 2', sans-serif; font-size: 13px; color: #64748b; line-height: 1.7; }
  .dsol-cap-card--wide { grid-column: span 2; }

  /* ── DEPLOYMENT STEPS ── */
  .dsol-process { background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 80%, #0e1d3a 100%); padding-block: 88px; }
  .dsol-process-header { text-align: center; margin-bottom: 52px; }
  .dsol-process-header h2 {
    font-family: 'Rajdhani', sans-serif; font-size: clamp(26px, 3vw, 40px);
    font-weight: 700; color: #fff; margin-bottom: 12px;
  }
  .dsol-process-header p {
    font-family: 'Exo 2', sans-serif; font-size: 14px;
    color: rgba(255,255,255,0.45); max-width: 520px; margin: 0 auto; line-height: 1.75;
  }
  .dsol-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 4px; }
  .dsol-step {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 12px;
    padding: 28px 22px;
    position: relative;
  }
  .dsol-step-num {
    font-family: 'Rajdhani', sans-serif; font-size: 40px; font-weight: 700;
    color: rgba(var(--accent-rgb), 0.18); line-height: 1;
    margin-bottom: 16px; display: block;
  }
  .dsol-step h4 {
    font-family: 'Rajdhani', sans-serif; font-size: 17px; font-weight: 700;
    color: #fff; margin-bottom: 10px;
  }
  .dsol-step p { font-family: 'Exo 2', sans-serif; font-size: 12.5px; color: rgba(255,255,255,0.45); line-height: 1.65; }

  /* ── WHO WE SERVE ── */
  .dsol-buyers { background: #fff; padding-block: 88px; }
  .dsol-buyers-header { text-align: center; margin-bottom: 52px; }
  .dsol-buyers-header h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: clamp(24px, 3vw, 38px); font-weight: 700; color: #0a1020; margin-bottom: 12px;
  }
  .dsol-buyers-header p {
    font-family: 'Exo 2', sans-serif; font-size: 14px; color: #64748b;
    max-width: 520px; margin: 0 auto; line-height: 1.75;
  }
  .dsol-buyers-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
  .dsol-buyer-card {
    border: 1px solid #e8ecf2; border-radius: 14px; padding: 36px 28px;
    text-align: center; transition: border-color .25s, box-shadow .25s;
  }
  .dsol-buyer-card:hover { border-color: rgba(var(--accent-rgb), 0.3); box-shadow: 0 8px 32px rgba(var(--accent-rgb), 0.08); }
  .dsol-buyer-icon { font-size: 32px; margin-bottom: 16px; display: block; }
  .dsol-buyer-card h3 {
    font-family: 'Rajdhani', sans-serif; font-size: 20px; font-weight: 700;
    color: #0a1020; margin-bottom: 10px;
  }
  .dsol-buyer-card p { font-family: 'Exo 2', sans-serif; font-size: 13px; color: #64748b; line-height: 1.7; }

  /* ── CTA ── */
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
  .dsol-cta h2 {
    font-family: 'Rajdhani', sans-serif; font-size: clamp(28px, 4vw, 46px);
    font-weight: 700; color: #fff; margin-bottom: 14px; line-height: 1.15;
  }
  .dsol-cta h2 em { color: var(--accent); font-style: normal; }
  .dsol-cta p {
    font-family: 'Exo 2', sans-serif; font-size: 14px;
    color: rgba(255,255,255,0.45); line-height: 1.75; margin-bottom: 36px;
  }
  .dsol-cta-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }

  /* ── INSIDE THE CLASSROOM (2026-12-07) ── navy band, two staggered portraits */
  .dsol-room { background: #0f2137; padding-block: 88px; color: #fff; overflow: hidden; }
  .dsol-room-inner {
    max-width: 1200px; margin: 0 auto; padding-inline: 24px;
    display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr); gap: 72px; align-items: center;
  }
  .dsol-room .dsol-label { color: #8ec2ff; }
  .dsol-room .dsol-label::before { background: #0a84ff; }
  .dsol-room h2 {
    font-family: 'Rajdhani', sans-serif; font-size: clamp(26px, 3vw, 40px); font-weight: 700;
    color: #fff; line-height: 1.15; margin-bottom: 18px;
  }
  .dsol-room p {
    font-family: 'Exo 2', sans-serif; font-size: 15px; line-height: 1.8;
    color: rgba(255,255,255,0.72); margin-bottom: 26px; max-width: 48ch;
  }
  .dsol-room-points { list-style: none; margin: 0; padding: 0; display: flex; flex-wrap: wrap; gap: 10px; }
  .dsol-room-points li {
    display: inline-flex; align-items: center; gap: 9px; padding: 9px 16px;
    border: 1px solid rgba(255,255,255,0.18); border-radius: 999px; background: rgba(255,255,255,0.05);
    font-family: 'Exo 2', sans-serif; font-size: 13.5px; font-weight: 600; color: #fff;
  }
  .dsol-room-points li::before {
    content: ''; width: 7px; height: 7px; border-radius: 50%; background: #0a84ff;
    box-shadow: 0 0 0 4px rgba(10,132,255,0.25);
  }
  .dsol-room-photos { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding-bottom: 56px; }
  .dsol-room-photos figure {
    margin: 0; aspect-ratio: 3 / 4; border-radius: 20px; overflow: hidden;
    box-shadow: 0 30px 60px -24px rgba(0,0,0,0.55); outline: 1px solid rgba(255,255,255,0.10); outline-offset: -1px;
  }
  .dsol-room-photos figure:nth-child(2) { transform: translateY(56px); }
  .dsol-room-photos img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 1s cubic-bezier(.2,.7,.2,1); }
  @media (hover: hover) { .dsol-room-photos figure:hover img { transform: scale(1.05); } }
  @media(max-width: 1024px) {
    .dsol-room-inner { grid-template-columns: 1fr; gap: 44px; }
    .dsol-room-photos { max-width: 640px; }
  }
  @media(max-width: 768px) {
    .dsol-room { padding: 64px 0; }
    .dsol-room-photos { gap: 12px; padding-bottom: 28px; }
    .dsol-room-photos figure { border-radius: 14px; }
    .dsol-room-photos figure:nth-child(2) { transform: translateY(28px); }
  }

  /* ── RESPONSIVE ── */
  @media(max-width: 1024px) {
    .dsol-intro-inner { grid-template-columns: 1fr; gap: 40px; }
    .dsol-caps-grid { grid-template-columns: repeat(2, 1fr); }
    .dsol-cap-card--wide { grid-column: span 2; }
    .dsol-steps { grid-template-columns: repeat(2, 1fr); }
    .dsol-buyers-grid { grid-template-columns: repeat(2, 1fr); }
  }
  @media(max-width: 768px) {
    .dsol-hero { padding-block: 60px 48px; }
    .dsol-statsbar { overflow-x: auto; padding: 16px 24px; justify-content: flex-start; }
    .dsol-stat { padding: 0 20px; }
    .dsol-intro, .dsol-caps, .dsol-process, .dsol-buyers, .dsol-cta { padding: 64px 24px; }
    .dsol-caps-grid { grid-template-columns: 1fr; }
    .dsol-cap-card--wide { grid-column: span 1; }
    .dsol-steps { grid-template-columns: 1fr; gap: 12px; }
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
      <span><?= t('edusol.educational_technology') ?></span>
    </div>
    <span class="dsol-eyebrow"><?= t('edusol.educational_technology_2') ?></span>
    <h1 data-split><?= t('edusol.complete_edtech_environments_for_every_l') ?></h1>
    <p class="dsol-hero-sub">
      <?= t('edusol.from_device_provisioning_and_lms_integra') ?>

    </p>
    <div class="dsol-hero-btns">
      <a href="consultation.php?sector=education" class="dsol-btn-primary"><?= t('solutions.request_a_consultation') ?></a>
      <a href="contact.php" class="dsol-btn-outline"><?= t('header.contact_us') ?></a>
    </div>
  </div>
</section>

<!-- ══ STATS ══ -->
<div class="dsol-statsbar">
  <div class="dsol-stat">
    <span class="dsol-stat-num">5</span>
    <span class="dsol-stat-label"><?= t('group.schools_in_network') ?></span>
  </div>
  <div class="dsol-stat">
    <span class="dsol-stat-num"><?= t('edusol.k_uni') ?></span>
    <span class="dsol-stat-label"><?= t('edusol.education_levels') ?></span>
  </div>
  <div class="dsol-stat">
    <span class="dsol-stat-num"><?= t('edusol.lms') ?></span>
    <span class="dsol-stat-label"><?= t('edusol.platform_ready') ?></span>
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
      <div class="dsol-label"><?= t('edusol.institutional_edtech_delivery') ?></div>
      <h2 data-split><?= t('edusol.technology_that_integrates_with_how_inst') ?></h2>
      <p><?= t('edusol.we_don_t_just_supply_devices') ?></p>
      <p><?= t('edusol.our_deployments_follow_a_structured_meth') ?></p>
      <a href="consultation.php?sector=education" class="dsol-btn-primary" style="margin-top:8px;"><?= t('edusol.discuss_your_institution_s_needs') ?></a>
    </div>
    <div class="dsol-intro-visual">
      <img src="assets/photos/classroom-screen.webp?v=<?= filemtime(__DIR__ . '/assets/photos/classroom-screen.webp') ?>" style="object-position: 40% 50%" alt="<?= t('edusol.educational_technology_environment') ?>">
    </div>
  </div>
</section>

<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<!-- ══ INSIDE THE CLASSROOM ══ two of the user's 2026-12-07 campus shots -->
<section class="dsol-room">
  <div class="dsol-room-inner">
    <div class="dsol-room-text">
      <div class="dsol-label"><?= t('edusol.room_label') ?></div>
      <h2 data-split><?= t('edusol.room_title') ?></h2>
      <p><?= t('edusol.room_text') ?></p>
      <ul class="dsol-room-points">
        <li><?= t('edusol.room_point_1') ?></li>
        <li><?= t('edusol.room_point_2') ?></li>
        <li><?= t('edusol.room_point_3') ?></li>
      </ul>
    </div>
    <div class="dsol-room-photos">
      <figure><img src="assets/photos/kit-screen-1.webp?v=<?= filemtime(__DIR__ . '/assets/photos/kit-screen-1.webp') ?>" width="1024" height="1536" loading="lazy" decoding="async" alt="<?= t('edusol.room_img_1_alt') ?>"></figure>
      <figure><img src="assets/photos/kit-screen-2.webp?v=<?= filemtime(__DIR__ . '/assets/photos/kit-screen-2.webp') ?>" width="1024" height="1536" loading="lazy" decoding="async" alt="<?= t('edusol.room_img_2_alt') ?>"></figure>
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
      <h2 data-split><?= t('edusol.five_capabilities_one_integrated_deploym') ?></h2>
      <p><?= t('edusol.each_capability_is_delivered_by_a') ?></p>
    </div>
    <div class="dsol-caps-grid">

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">📦</div>
        <span class="dsol-cap-tag"><?= t('home.hardware') ?></span>
        <h3><?= t('solutions.device_provisioning') ?></h3>
        <p><?= t('edusol.tablets_laptops_and_interactive_screens') ?></p>
      </div>

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">🖥️</div>
        <span class="dsol-cap-tag"><?= t('home.software') ?></span>
        <h3><?= t('edusol.lms_platform_integration') ?></h3>
        <p><?= t('edusol.learning_management_system_selection_cus') ?></p>
      </div>

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">🔬</div>
        <span class="dsol-cap-tag"><?= t('solutions.infrastructure') ?></span>
        <h3><?= t('edusol.digital_labs_classrooms') ?></h3>
        <p><?= t('edusol.full_fit_out_of_computer_labs') ?></p>
      </div>

      <div class="dsol-cap-card">
        <div class="dsol-cap-icon">👩‍🏫</div>
        <span class="dsol-cap-tag"><?= t('about.training') ?></span>
        <h3><?= t('edusol.teacher_staff_training') ?></h3>
        <p><?= t('edusol.on_site_and_remote_training_programs') ?></p>
      </div>

      <div class="dsol-cap-card dsol-cap-card--wide">
        <div style="display:grid;grid-template-columns:auto 1fr;gap:24px;align-items:start;">
          <div class="dsol-cap-icon" style="margin-bottom:0;">🔧</div>
          <div>
            <span class="dsol-cap-tag"><?= t('edusol.support') ?></span>
            <h3><?= t('edusol.after_sales_ongoing_support') ?></h3>
            <p><?= t('edusol.structured_support_contracts_with_define') ?></p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══ DEPLOYMENT PROCESS ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-process">
  <div class="dsol-process-inner">
    <div class="dsol-process-header">
      <div class="dsol-label dsol-label--center" style="color:#60a5fa;"><?= t('edusol.how_we_deploy') ?></div>
      <h2 data-split><?= t('edusol.a_structured_process_from_first_meeting') ?></h2>
      <p><?= t('edusol.institutional_deployments_follow_a_four') ?></p>
    </div>
    <div class="dsol-steps">
      <div class="dsol-step">
        <span class="dsol-step-num">01</span>
        <h4><?= t('edusol.needs_assessment') ?></h4>
        <p><?= t('edusol.we_meet_with_your_team_to') ?></p>
      </div>
      <div class="dsol-step">
        <span class="dsol-step-num">02</span>
        <h4><?= t('edusol.solution_design') ?></h4>
        <p><?= t('edusol.a_full_proposal_is_prepared_hardware') ?></p>
      </div>
      <div class="dsol-step">
        <span class="dsol-step-num">03</span>
        <h4><?= t('edusol.deployment_setup') ?></h4>
        <p><?= t('edusol.on_site_installation_device_imaging_lab') ?></p>
      </div>
      <div class="dsol-step">
        <span class="dsol-step-num">04</span>
        <h4><?= t('edusol.ongoing_support') ?></h4>
        <p><?= t('edusol.active_support_contract_with_sla_backed') ?></p>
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
      <h2 data-split><?= t('edusol.every_level_of_the_education_ecosystem') ?></h2>
      <p><?= t('edusol.from_a_single_school_deploying_devices') ?></p>
    </div>
    <div class="dsol-buyers-grid">
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🏛️</span>
        <h3><?= t('edusol.ministries_of_education') ?></h3>
        <p><?= t('edusol.national_device_programs_centralized_lms') ?></p>
      </div>
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🏫</span>
        <h3><?= t('edusol.k_12_schools_networks') ?></h3>
        <p><?= t('edusol.full_school_device_programs_smart_classr') ?></p>
      </div>
      <div class="dsol-buyer-card">
        <span class="dsol-buyer-icon">🎓</span>
        <h3><?= t('edusol.universities_vocational_centers') ?></h3>
        <p><?= t('edusol.specialized_lab_infrastructure_universit') ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ══ THE SECTOR BEHIND IT ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sx-band">
  <div class="page-inner">
    <div class="sx-band-inner">
      <div>
        <h3><?= t('edusol.network_title') ?></h3>
        <p><?= t('edusol.network_text') ?></p>
      </div>
      <a class="sx-band-link" href="sector-education.php"><?= t('sector.see_sector') ?></a>
    </div>
  </div>
</section>

<!-- ══ CTA ══ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="dsol-cta">
  <div class="dsol-cta-inner">
    <h2 data-split><?= t('edusol.ready_to_transform_your_institution') ?></h2>
    <p><?= t('edusol.tell_us_about_your_institution_current') ?></p>
    <div class="dsol-cta-btns">
      <a href="consultation.php?sector=education" class="dsol-btn-primary"><?= t('solutions.request_a_consultation') ?></a>
      <a href="contact.php" class="dsol-btn-outline"><?= t('header.contact_us') ?></a>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
