<?php
require_once __DIR__ . '/app/helpers/i18n.php';
$page_title = t('about.page_title');
$page_description = t('about.meta_description');
$active_page = 'about';
$extra_css = <<<'CSS'
<style>
  /* ABOUT HERO */
  .about-hero-section {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding-block: 80px 60px;
    text-align: center;
  }
  .about-hero-section h1 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 40px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 12px;
    line-height: 1.2;
  }
  .about-hero-section h1 em { color: #3b82f6; font-style: normal; }
  .about-hero-page-title {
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
  .about-hero-section p {
    font-size: 14px;
    color: rgba(255,255,255,0.6);
    max-width: 500px;
    margin: 0 auto 28px;
    line-height: 1.7;
  }
  .about-hero-section .btn-primary {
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
  .about-hero-section .btn-primary:hover { background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%); transform: translateY(-2px); }
  .about-hero-section .btn-outline {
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
    margin-inline-start: 12px;
    transition: border-color .2s, background .2s, transform .15s;
  }
  .about-hero-section .btn-outline:hover { border-color: rgba(255,255,255,0.7); background: rgba(255,255,255,0.06); transform: translateY(-2px); }

  /* SIDEBAR PILLS */
  .about-pills {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    gap: 10px;
    margin-top: 24px;
  }
  .about-pill {
    font-family: 'Rajdhani', sans-serif;
    font-size: 12px;
    font-weight: 600;
    color: rgba(255,255,255,0.6);
    padding: 7px 18px;
    background: transparent;
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 20px;
    letter-spacing: 0.02em;
  }

  /* HERO STATS */
  .about-hero-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px 28px;
    margin: 28px 0 32px;
    padding: 20px 0;
    border-top: 1px solid rgba(255,255,255,0.08);
    border-bottom: 1px solid rgba(255,255,255,0.08);
  }
  .about-hero-stat { display: flex; flex-direction: column; gap: 5px; }
  .about-hero-stat-num {
    font-family: 'Rajdhani', sans-serif;
    font-size: 30px;
    font-weight: 700;
    color: #3b82f6;
    line-height: 1;
    letter-spacing: -0.02em;
  }
  .about-hero-stat-desc {
    font-family: 'Exo 2', sans-serif;
    font-size: 12px;
    color: rgba(255,255,255,0.50);
    line-height: 1.5;
  }
  @media (max-width: 640px) {
    .about-hero-stats { grid-template-columns: 1fr 1fr; gap: 14px 20px; margin: 20px 0 24px; }
    .about-hero-stat-num { font-size: 24px; }
  }

  /* ABOUT GALLERY IN HERO */
  .about-hero-inner {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 48px;
    align-items: center;
    text-align: left;
  }
  .about-hero-gallery {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 14px;
    padding: 16px;
  }
  .about-hero-gallery-item {
    position: relative;
    border-radius: 10px;
    overflow: hidden;
    aspect-ratio: 4/3;
  }
  .about-hero-gallery-item video {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .about-hero-gallery-item::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.5) 0%, transparent 50%);
    pointer-events: none;
  }
  .about-hero-gallery-label {
    position: absolute;
    bottom: 10px;
    left: 12px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 12px;
    font-weight: 700;
    color: #fff;
    z-index: 2;
    text-shadow: 0 1px 4px rgba(0,0,0,0.4);
  }

  /* STORY SECTION */
  .story-section {
    background: #fff;
    padding: 72px 48px;
  }
  .story-inner {
    max-width: 820px;
    margin: 0 auto;
  }
  .story-label {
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
  .story-inner h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 32px;
    font-weight: 700;
    color: #111;
    margin-bottom: 24px;
    line-height: 1.25;
  }
  .story-inner p {
    font-size: 14px;
    color: #555;
    line-height: 1.8;
    margin-bottom: 18px;
  }

  /* STORY IMAGE BREAK */
  .story-image-break {
    margin: 40px 0;
    border-radius: 12px;
    overflow: hidden;
    position: relative;
  }
  .story-image-break img {
    width: 100%;
    height: 320px;
    object-fit: cover;
    object-position: 50% 60%;   /* atrium band: hall and columns, not only ceiling */
    display: block;
  }
  .story-image-break::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.45) 0%, transparent 50%);
  }
  .story-image-caption {
    position: absolute;
    bottom: 16px;
    left: 20px;
    z-index: 2;
  }
  .story-image-caption h3 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 2px;
  }
  .story-image-caption p {
    font-size: 12px;
    color: rgba(255,255,255,0.7);
    margin: 0;
  }

  /* STRATEGIC DIRECTION */
  .strategic-section {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding: 72px 48px;
  }
  .strategic-inner {
    max-width: 820px;
    margin: 0 auto;
  }
  .strategic-inner h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 32px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 12px;
  }
  .strategic-inner > p {
    font-size: 14px;
    color: rgba(255,255,255,0.55);
    line-height: 1.8;
    margin-bottom: 32px;
  }
  .strategic-cards {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
  }
  .strategic-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 12px;
    padding: 32px 24px;
    transition: transform .3s, box-shadow .3s, background .3s;
  }
  .strategic-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 32px rgba(0,0,0,0.25);
    background: rgba(255,255,255,0.08);
  }
  .strategic-card h3 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: #60a5fa;
    margin-bottom: 10px;
  }
  .strategic-card p {
    font-size: 13px;
    color: rgba(255,255,255,0.55);
    line-height: 1.7;
  }

  /* MISSION & VISION */
  .mv-section {
    background: #fff;
    padding: 72px 48px;
  }
  .mv-inner {
    max-width: 820px;
    margin: 0 auto;
  }
  .mv-inner h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 32px;
    font-weight: 700;
    color: #111;
    margin-bottom: 32px;
  }
  .mv-cards {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
  }
  .mv-card {
    padding: 32px 24px;
    border-radius: 12px;
    border: 1px solid #e8eaef;
    background: #f8f9fc;
  }
  .mv-card h3 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: #111;
    margin-bottom: 12px;
  }
  .mv-card p {
    font-size: 13px;
    color: #555;
    line-height: 1.7;
  }

  /* RESPONSIVE */

  /* -- Tablet (max 1024px) -- */
  @media (max-width: 1024px) {
    .about-hero-inner { gap: 32px; }
    .about-hero-section { padding-block: 60px 48px; }
    .about-hero-section h1 { font-size: 34px; }
    .story-section, .origin-section, .strategic-section, .mv-section { padding: 56px 32px; }
    .campus-section { padding: 56px 32px; }
  }

  /* -- Small tablet / large phone (max 768px) -- */
  @media (max-width: 768px) {
    .about-hero-inner { grid-template-columns: 1fr; gap: 32px; text-align: center; }
    .about-pills { flex-direction: row; flex-wrap: wrap; justify-content: center; }
    .about-hero-section { padding-block: 48px 40px; }
    .about-hero-section h1 { font-size: 30px; }
    .about-hero-section p { max-width: 100%; }
    .about-hero-section .btn-primary,
    .about-hero-section .btn-outline { padding: 10px 22px; font-size: 12px; }
    .about-hero-section .btn-outline { margin-inline-start: 8px; }
    .about-hero-gallery { grid-template-columns: 1fr 1fr; }

    /* Center the inline-styled paragraphs in hero */
    .about-hero-inner > div:first-child p { max-width: 100% !important; margin-inline: auto !important; }
    .about-hero-inner > div:first-child p[style*="border-left"] { text-align: left; display: inline-block; }

    .story-section, .origin-section, .strategic-section, .mv-section { padding: 48px 24px; }
    .campus-section { padding: 48px 24px; }
    .story-inner, .strategic-inner, .mv-inner { max-width: 100%; }
    .story-inner h2, .strategic-inner h2, .mv-inner h2 { font-size: 28px; }
    .campus-header h2 { font-size: 26px; }
    .campus-grid { grid-template-columns: 1fr; gap: 20px; }
    .strategic-cards, .mv-cards { grid-template-columns: 1fr; }
    .story-image-break img { height: 220px; }
    .strategic-card, .mv-card { padding: 24px 20px; }
  }

  /* -- Phone (max 640px) -- */
  @media (max-width: 640px) {
    .about-hero-section { padding-block: 40px 32px; }
    .about-hero-section h1 { font-size: 26px; }
    .about-hero-section h1 br { display: none; }
    .about-hero-page-title { font-size: 10px; padding: 4px 12px; margin-bottom: 16px; }
    .about-hero-section .btn-primary,
    .about-hero-section .btn-outline { display: block; width: 100%; text-align: center; margin: 0 0 10px 0; }
    .about-hero-section .btn-outline { margin-inline-start: 0; }
    .about-hero-gallery { gap: 8px; padding: 12px; }
    .about-hero-gallery-label { font-size: 10px; bottom: 6px; left: 8px; }

    .story-section, .origin-section, .strategic-section, .mv-section { padding: 36px 16px; }
    .campus-section { padding: 36px 16px; }
    .campus-header h2 { font-size: 22px; }
    .campus-card-img { height: 180px; }
    .story-inner h2, .strategic-inner h2, .mv-inner h2 { font-size: 24px; }
    .story-inner p { font-size: 13px; line-height: 1.7; }
    .story-image-break img { height: 180px; }
    .story-image-caption h3 { font-size: 16px; }
    .story-image-caption p { font-size: 11px; }

    .strategic-card h3, .mv-card h3 { font-size: 16px; }
    .strategic-card p, .mv-card p { font-size: 12px; }
    .strategic-inner > p { font-size: 13px; }
  }

  /* -- Small phone (max 480px) -- */
  @media (max-width: 480px) {
    .about-hero-section { padding-block: 32px 24px; }
    .about-hero-section h1 { font-size: 22px; }
    .about-hero-gallery { grid-template-columns: 1fr; gap: 8px; padding: 10px; }
    .about-hero-gallery-item { aspect-ratio: 16/9; }

    .story-section, .origin-section, .strategic-section, .mv-section { padding: 28px 12px; }
    .campus-section { padding: 28px 12px; }
    .campus-header h2 { font-size: 20px; }
    .campus-card-img { height: 160px; }
    .story-inner h2, .strategic-inner h2, .mv-inner h2 { font-size: 20px; }
    .story-label { font-size: 10px; padding: 3px 10px; }
    .story-image-break img { height: 150px; }
    .story-image-caption { bottom: 10px; left: 12px; }
    .story-image-caption h3 { font-size: 14px; }

    .strategic-card, .mv-card { padding: 20px 16px; }
    .mv-cards { grid-template-columns: 1fr; }
  }

  /* THE STORY SECTION */
  .origin-section {
    background: linear-gradient(135deg, #0a1020 0%, #1a2a4e 50%, #0e1d3a 100%);
    padding: 80px 48px;
  }
  .origin-inner {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 72px;
    align-items: center;
  }
  .origin-text .story-label {
    color: #60a5fa;
    background: rgba(59,130,246,0.1);
    border-color: rgba(59,130,246,0.2);
  }
  .origin-text h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 36px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 24px;
    line-height: 1.2;
  }
  .origin-text > p {
    font-size: 14px;
    color: rgba(255,255,255,0.6);
    line-height: 1.85;
    margin-bottom: 18px;
  }
  .origin-quote {
    margin: 28px 0 0;
    padding: 18px 22px;
    border-left: 3px solid #3b82f6;
    background: rgba(59,130,246,0.07);
    border-radius: 0 8px 8px 0;
  }
  .origin-quote p {
    font-family: 'Rajdhani', sans-serif;
    font-size: 16px;
    font-weight: 600;
    color: #93c5fd;
    line-height: 1.7;
    margin: 0;
    font-style: italic;
  }
  .origin-img-frame {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,0.1);
    box-shadow: 0 28px 64px rgba(0,0,0,0.45);
  }
  .origin-img-frame img {
    width: 100%;
    height: 460px;
    object-fit: cover;
    display: block;
  }
  .origin-img-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 64px 24px 24px;
    background: linear-gradient(to top, rgba(8,20,38,0.92) 0%, rgba(8,20,38,0.7) 55%, transparent 100%);
  }
  .origin-img-overlay-label {
    display: block;
    font-family: 'Exo 2', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #8ec2ff;
    margin-bottom: 8px;
  }
  .origin-img-overlay p {
    font-family: 'Rajdhani', sans-serif;
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    margin: 0;
    line-height: 1.3;
  }
  @media (max-width: 768px) {
    .origin-inner { grid-template-columns: 1fr; gap: 36px; }
    .origin-img-frame img { height: 280px; }
    .origin-text h2 { font-size: 28px; }
  }
  @media (max-width: 480px) {
    .origin-img-frame img { height: 220px; }
    .origin-text h2 { font-size: 24px; }
    .origin-quote p { font-size: 14px; }
  }

  /* CAMPUS SECTION */
  .campus-section {
    background: #f8f9fc;
    padding: 72px 48px;
  }
  .campus-inner {
    max-width: 1100px;
    margin: 0 auto;
  }
  .campus-header {
    max-width: 640px;
    margin: 0 auto 48px;
    text-align: center;
  }
  .campus-eyebrow {
    display: inline-block;
    font-family: 'Exo 2', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #3b82f6;
    background: rgba(59,130,246,0.08);
    border: 1px solid rgba(59,130,246,0.18);
    padding: 4px 14px;
    border-radius: 4px;
    margin-bottom: 16px;
  }
  .campus-header h2 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 34px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 14px;
    line-height: 1.2;
  }
  .campus-header > p {
    font-size: 14px;
    color: #555;
    line-height: 1.8;
  }
  .campus-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 28px;
  }
  .campus-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    transition: transform .3s, box-shadow .3s;
  }
  .campus-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 36px rgba(0,0,0,0.09);
  }
  .campus-card-img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    display: block;
    background: #e2e8f0;
  }
  .campus-card-body {
    padding: 24px 26px 28px;
  }
  .campus-card-badge {
    display: inline-block;
    font-family: 'Exo 2', sans-serif;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #3b82f6;
    background: rgba(59,130,246,0.08);
    border: 1px solid rgba(59,130,246,0.15);
    padding: 3px 10px;
    border-radius: 4px;
    margin-bottom: 12px;
  }
  .campus-card-body h3 {
    font-family: 'Rajdhani', sans-serif;
    font-size: 19px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 8px;
    line-height: 1.3;
  }
  .campus-card-body p {
    font-size: 13px;
    color: #555;
    line-height: 1.75;
    margin: 0;
  }

  /* -- Very small phone (max 360px) -- */
  @media (max-width: 360px) {
    .about-hero-section h1 { font-size: 20px; }
    .about-hero-section .btn-primary,
    .about-hero-section .btn-outline { font-size: 11px; padding: 8px 16px; }
    .story-inner h2, .strategic-inner h2, .mv-inner h2 { font-size: 18px; }
  }
</style>
CSS;
include 'includes/header.php';
?>

<!-- HERO -->
<section class="about-hero-section">
  <div class="about-hero-inner">
    <div>
      <p class="about-hero-page-title"><?= t('about.about_iso_city') ?></p>
      <h1 data-split><?= t('about.a_technology_campus_where_students_train') ?></h1>
      <p style="font-size:16px;color:rgba(255,255,255,0.65);line-height:1.85;margin:20px 0 18px;max-width:520px;font-family:'Rajdhani',sans-serif;"><?= t('about.iso_city_is_an_integrated_campus') ?></p>
      <div class="about-pills">
        <span class="about-pill"><?= t('about.campus_based_learning') ?></span>
        <span class="about-pill"><?= t('about.student_training') ?></span>
        <span class="about-pill"><?= t('about.real_production_environment') ?></span>
      </div>
      <div class="about-hero-stats">
        <div class="about-hero-stat">
          <span class="about-hero-stat-num">300+</span>
          <span class="about-hero-stat-desc"><?= t('about.total_workforce_across_campus_operations') ?></span>
        </div>
        <div class="about-hero-stat">
          <span class="about-hero-stat-num">250</span>
          <span class="about-hero-stat-desc"><?= t('about.student_trainees_learning_in_a_practical') ?></span>
        </div>
        <div class="about-hero-stat">
          <span class="about-hero-stat-num">50+</span>
          <span class="about-hero-stat-desc"><?= t('about.core_professionals_supporting_education') ?></span>
        </div>
        <div class="about-hero-stat">
          <span class="about-hero-stat-num">1,000+</span>
          <span class="about-hero-stat-desc"><?= t('about.units_per_day_capacity_in_an') ?></span>
        </div>
      </div>
    
    </div>
    <div class="about-map-wrap">
        <style>
          .about-map-wrap{position:relative;width:100%;max-width:430px;margin:0 auto;animation:aboutMapFloat 6s ease-in-out infinite}
          .about-map-wrap svg{width:100%;height:auto;display:block;overflow:visible;filter:drop-shadow(0 0 30px rgba(59,130,246,0.22))}
          .about-map-wrap .hm-grid line{stroke:rgba(125,211,252,0.16);stroke-width:1;stroke-dasharray:4 8}
          .about-map-wrap .hm-region{fill:url(#hmMapFill);stroke:rgba(125,211,252,0.28);stroke-width:1;transition:.25s ease;cursor:pointer}
          .about-map-wrap .hm-region:hover{fill:rgba(96,165,250,0.22);stroke:rgba(191,219,254,0.75)}
          .about-map-wrap .hm-outline{fill:none;stroke:url(#hmMapStroke);stroke-width:2.2;stroke-linejoin:round;stroke-linecap:round;filter:url(#hmSoftGlow);pointer-events:none}
          .about-map-wrap .hm-links line{stroke:rgba(125,211,252,0.42);stroke-width:1.2}
          .about-map-wrap .hm-node{pointer-events:none}
          .about-map-wrap .hm-node text{fill:#c7e6ff;font-size:10.5px;font-weight:600;letter-spacing:0.2px;font-family:'Rajdhani',sans-serif}
          .about-map-wrap .hm-node .pulse{fill:rgba(59,130,246,0.10);animation:hmPing 2.6s cubic-bezier(0,0,0.2,1) infinite;transform-origin:center;transform-box:fill-box}
          .about-map-wrap .hm-node .pulse.mid{animation-delay:.35s}
          .about-map-wrap .hm-node .pulse.big{animation-delay:.15s}
          .about-map-wrap .hm-node .pulse.small{animation-duration:2s}
          .about-map-wrap .hm-node .ring{fill:rgba(96,165,250,0.14);stroke:rgba(191,219,254,0.35);stroke-width:1}
          .about-map-wrap .hm-node .core{fill:#3b82f6}
          .about-map-wrap .hm-node .inner{fill:#fff}
          .about-map-wrap .hm-node-alt .ring{fill:rgba(129,140,248,0.14)}
          .about-map-wrap .hm-node-alt .core{fill:#6366f1}
          .about-map-wrap .hm-label-top{fill:rgba(199,230,255,0.72);font-size:10px;letter-spacing:2px;font-family:'Rajdhani',sans-serif}
          .about-map-wrap .hm-label-bottom{fill:rgba(199,230,255,0.38);font-size:10px;font-family:'Rajdhani',sans-serif}
          .about-map-wrap .hm-attrib{fill:rgba(199,230,255,0.28);font-size:8px;font-family:'Rajdhani',sans-serif}
          .hm-badge{position:absolute;z-index:2;padding:8px 14px;border-radius:12px;font-size:12px;font-family:'Rajdhani',sans-serif;font-weight:700;line-height:1;white-space:nowrap;backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);box-shadow:0 10px 30px rgba(0,0,0,.14)}
          .hm-badge-left{top:12%;left:-16px;background:rgba(37,99,235,0.92);color:#fff}
          .hm-badge-right{top:42%;right:-24px;background:rgba(255,255,255,0.08);color:#dbeafe;border:1px solid rgba(255,255,255,0.16)}
          .hm-badge-bottom{bottom:16%;left:-8px;background:rgba(99,102,241,0.88);color:#fff}
          .hm-tooltip{position:absolute;z-index:5;pointer-events:none;opacity:0;transform:translate(-50%,-120%);transition:opacity .16s ease;background:rgba(8,15,30,0.88);color:#e0f2fe;border:1px solid rgba(125,211,252,0.25);border-radius:10px;padding:8px 10px;font-family:'Rajdhani',sans-serif;font-size:12px;white-space:nowrap;box-shadow:0 16px 40px rgba(0,0,0,.24)}
          @keyframes aboutMapFloat{0%{transform:translateY(0)}50%{transform:translateY(-10px)}100%{transform:translateY(0)}}
          @keyframes hmPing{0%{transform:scale(1);opacity:.65}70%{transform:scale(2.3);opacity:0}100%{transform:scale(2.3);opacity:0}}
          @media(max-width:768px){.about-map-wrap{max-width:320px}.hm-badge{display:none}}
        </style>
        <svg id="hmJordanSvg" viewBox="0 0 420 520" xmlns="http://www.w3.org/2000/svg" aria-label="<?= t('about.map_aria') ?>">
          <defs>
            <radialGradient id="hmBgGlow" cx="50%" cy="50%" r="62%">
              <stop offset="0%" stop-color="#3b82f6" stop-opacity="0.18"/>
              <stop offset="100%" stop-color="#3b82f6" stop-opacity="0"/>
            </radialGradient>
            <linearGradient id="hmMapStroke" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#7dd3fc"/>
              <stop offset="55%" stop-color="#3b82f6"/>
              <stop offset="100%" stop-color="#2563eb"/>
            </linearGradient>
            <linearGradient id="hmMapFill" x1="0%" y1="0%" x2="0%" y2="100%">
              <stop offset="0%" stop-color="#60a5fa" stop-opacity="0.22"/>
              <stop offset="100%" stop-color="#2563eb" stop-opacity="0.08"/>
            </linearGradient>
            <filter id="hmSoftGlow" x="-50%" y="-50%" width="200%" height="200%">
              <feGaussianBlur stdDeviation="8" result="blur"/>
              <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
            </filter>
          </defs>
          <circle cx="210" cy="260" r="190" fill="url(#hmBgGlow)"></circle>
          <g class="hm-grid">
            <line x1="50" y1="120" x2="370" y2="120"/>
            <line x1="50" y1="210" x2="370" y2="210"/>
            <line x1="50" y1="300" x2="370" y2="300"/>
            <line x1="50" y1="390" x2="370" y2="390"/>
            <line x1="120" y1="60" x2="120" y2="460"/>
            <line x1="210" y1="60" x2="210" y2="460"/>
            <line x1="300" y1="60" x2="300" y2="460"/>
          </g>
          <g id="hmMapLayer"></g>
          <g id="hmNetworkLayer"></g>
          <g id="hmNodesLayer"></g>
          <text x="22" y="28" class="hm-label-top"><?= t('about.map_label') ?></text>
          <text x="398" y="498" text-anchor="end" class="hm-label-bottom">ISO CITY &copy; 2026</text>
          <text x="398" y="482" text-anchor="end" class="hm-attrib">Map data &copy; simplemaps.com</text>
        </svg>
        <div class="hm-badge hm-badge-left"><?= t('about.made_in_jordan') ?></div>
        <div class="hm-badge hm-badge-right"><?= t('about.map_badge_location') ?></div>
        <div class="hm-badge hm-badge-bottom"><?= t('about.regional_reach') ?></div>
        <div class="hm-tooltip" id="hmTooltip"></div>
      </div>
  </div>
</section>

<!-- THE STORY -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="story-section" id="story">
  <div class="story-inner">
    <span class="story-label"><?= t('about.our_team') ?></span>
    <h2 data-split><?= t('about.the_people_behind_iso_city') ?></h2>
    <p><?= t('about.a_structured_workforce_of_300_personnel') ?></p>

<?php
  // The group and partner marks that replaced the atrium photo (2026-12-08).
  // Each logo gets the same visual weight: its width comes from its aspect
  // ratio (equal ink area), capped so very wide or tall marks stay in the tile.
  $lw_logo_width = function (string $path): float {
      $file = __DIR__ . '/' . $path;
      $ratio = 2.0;
      if (substr($path, -4) === '.svg') {
          if (preg_match('/viewBox="[\d.\-]+\s+[\d.\-]+\s+([\d.]+)\s+([\d.]+)"/', (string)@file_get_contents($file), $m) && (float)$m[2] > 0) {
              $ratio = (float)$m[1] / (float)$m[2];
          }
      } elseif ($s = @getimagesize($file)) {
          $ratio = $s[0] / max(1, $s[1]);
      }
      $w = sqrt(3600 * $ratio);              // % of tile width for equal area
      return round(min($w, 86, 58 * $ratio), 1); // never wider than 86%, never taller than 58%
  };
  $lw_marks = [
    // [logo, name, link, dark tile]
    ['assets/partners/trimmed/isoeducation-logo.png', t('home.iso_education'),       'https://www.isoeducation.edu.jo/',    false],
    ['assets/partners/trimmed/skylark-logo.png',      t('home.skylark'),             'https://skylark-ies.org/website/',    false],
    ['assets/partners/trimmed/conversionmep-logo.png',t('home.conversion_mep'),      'https://www.conversionmep.com',       false],
    ['assets/partners/trimmed/eqratech-logo.png',     t('home.eqra_tech'),           'https://eqratech.com/',               false],
    ['assets/partners/trimmed/mena-logo.png',         t('home.mena_qualifications'), 'https://menaqualification.com/mena/', false],
    ['assets/partners/trimmed/camb-logo.png',         'Cambridge Scientific Standard Academy', '',                          false],
    ['assets/partners/trimmed/global-ed-logo.png',    'GlobalED',                    '',                                    false],
    ['assets/partners/trimmed/silverwolf-logo.svg',   t('home.silver_wolf'),         'https://silverwolf.ai/',              true],
    ['assets/partners/trimmed/qts-logo.png',          'Global QTS',                  '',                                    false],
    ['assets/partners/trimmed/brc-logo.png',          'B.R.C Art Line Factory',      '',                                    false],
  ];
?>
    <div class="lwall" aria-label="<?= e(t('about.logo_wall_caption')) ?>">
      <div class="lwall__lead">
        <img src="<?= asset_url('assets/brand/isocity-logo-white.svg') ?>" alt="<?= e(t('home.iso_city')) ?>" width="1067" height="363" decoding="async">
        <span class="lwall__caption"><?= t('about.logo_wall_caption') ?></span>
      </div>
<?php foreach ($lw_marks as [$logo, $name, $href, $dark]):
        $tag = $href !== '' ? 'a' : 'div';
        $attrs = $href !== '' ? ' href="' . e($href) . '" target="_blank" rel="noopener"' : ''; ?>
      <<?= $tag ?> class="lwall__tile<?= $dark ? ' lwall__tile--dark' : '' ?>"<?= $attrs ?> title="<?= e($name) ?>">
        <img src="<?= asset_url($logo) ?>" alt="<?= e($name) ?>" style="width: <?= $lw_logo_width($logo) ?>%" loading="lazy" decoding="async">
      </<?= $tag ?>>
<?php endforeach; ?>
    </div>
  </div>
</section>

<!-- THE STORY -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="origin-section" id="the-story">
  <div class="origin-inner">
    <div class="origin-text">
      <span class="story-label"><?= t('about.the_story') ?></span>
      <h2 data-split><?= t('about.the_story') ?></h2>
      <p><?= t('about.iso_city_was_born_from_a') ?></p>
      <p><?= t('about.our_parent_group_operated_across_diverse') ?></p>
      <div class="origin-quote">
        <p><?= t('about.today_iso_city_represents_more_than') ?></p>
      </div>
    </div>
    <div class="origin-visual">
      <div class="origin-img-frame">
        <img src="assets/photos/stairs-skylight.webp?v=<?= filemtime(__DIR__ . '/assets/photos/stairs-skylight.webp') ?>" style="object-position: 50% 38%" alt="<?= t('about.iso_city_building') ?>">
        <div class="origin-img-overlay">
          <span class="origin-img-overlay-label"><?= t('about.from_infrastructure_to_technology') ?></span>
          <p><?= t('about.a_group_built_in_the_field') ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CAMPUS SECTION -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="campus-section" id="campus">
  <div class="campus-inner">
    <div class="campus-header">
      <span class="campus-eyebrow"><?= t('about.our_campus') ?></span>
      <h2 data-split><?= t('about.where_learning_meets_industry') ?></h2>
      <p><?= t('about.iso_city_is_not_only_a') ?></p>
    </div>
    <div class="campus-grid">

      <div class="campus-card">
        <img class="campus-card-img" src="assets/photos/lobby-2.webp?v=<?= filemtime(__DIR__ . '/assets/photos/lobby-2.webp') ?>" alt="<?= t('about.iso_city_campus_building') ?>">
        <div class="campus-card-body">
          <span class="campus-card-badge"><?= t('about.campus') ?></span>
          <h3><?= t('about.a_modern_campus_built_for_innovation') ?></h3>
          <p><?= t('about.our_campus_brings_together_education_res') ?></p>
        </div>
      </div>

      <div class="campus-card">
        <img class="campus-card-img" src="assets/photos/classroom-wide.webp?v=<?= filemtime(__DIR__ . '/assets/photos/classroom-wide.webp') ?>" style="object-position: 50% 58%" alt="<?= t('about.iso_city_student_training_classroom') ?>">
        <div class="campus-card-body">
          <span class="campus-card-badge"><?= t('about.training') ?></span>
          <h3><?= t('about.training_students_for_real_world_work') ?></h3>
          <p><?= t('about.students_train_in_structured_learning_sp') ?></p>
        </div>
      </div>

      <div class="campus-card">
        <img class="campus-card-img" src="assets/photos/production-line-2.webp" alt="<?= t('about.iso_city_production_line') ?>">
        <div class="campus-card-body">
          <span class="campus-card-badge"><?= t('about.production') ?></span>
          <h3><?= t('about.from_classroom_knowledge_to_applied_prod') ?></h3>
          <p><?= t('about.our_production_environment_gives_learner') ?></p>
        </div>
      </div>

      <div class="campus-card">
        <img class="campus-card-img" src="assets/photos/atrium-skylight.webp" alt="<?= t('about.iso_city_reception_area') ?>">
        <div class="campus-card-body">
          <span class="campus-card-badge"><?= t('about.environment') ?></span>
          <h3><?= t('about.a_professional_space_for_students_and') ?></h3>
          <p><?= t('about.the_campus_experience_reflects_our_stand') ?></p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- STRATEGIC DIRECTION -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="strategic-section">
  <div class="strategic-inner">
    <span class="story-label"><?= t('about.strategic_direction') ?></span>
    <h2 data-split><?= t('about.strategic_direction') ?></h2>
    <p><?= t('about.iso_city_and_sfg_holding_operate') ?></p>
    <div class="strategic-cards">
      <div class="strategic-card">
        <h3><?= t('about.jordan_s_economic_modernization_vision') ?></h3>
        <p><?= t('about.shifting_the_country_from_a_consumer') ?></p>
      </div>
      <div class="strategic-card">
        <h3><?= t('about.regional_digital_sovereignty') ?></h3>
        <p><?= t('about.as_governments_across_the_mena_region') ?></p>
      </div>
    </div>
  </div>
</section>

<!-- MISSION & VISION -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="rdy rdy--mv" id="mission" aria-labelledby="mv-title">
  <div class="rdy__inner">
    <header class="rdy__head" data-reveal="up">
      <p class="rdy__eyebrow"><?= t('about.who_we_are') ?></p>
      <h2 class="rdy__h2" id="mv-title" data-split><?= t('about.mission_vision') ?></h2>
    </header>

    <div class="rdy__stage">
      <svg class="rdy__ribbon" viewBox="-200 -200 400 665" aria-hidden="true" focusable="false">
        <defs>
          <linearGradient id="mvGrad" gradientUnits="userSpaceOnUse" x1="140" y1="-120" x2="-140" y2="380">
            <stop offset="0" stop-color="#3b9dff"/>
            <stop offset=".38" stop-color="#0a6cff"/>
            <stop offset=".62" stop-color="#173f72"/>
            <stop offset="1" stop-color="#0f2137"/>
          </linearGradient>
        </defs>
        <path fill="url(#mvGrad)" d="M0-200A200 200 0 0 1 0 200ZM0 65A200 200 0 0 0 0 465Z"/>
      </svg>

      <span class="rdy__badge rdy__badge--1" aria-hidden="true">
        <svg viewBox="0 0 24 24"><circle cx="11" cy="13" r="8"/><circle cx="11" cy="13" r="4.5"/><circle cx="11" cy="13" r="1.2"/><path d="M11 13 16.5 3"/><path d="M16.5 3h4.5l-1.5 2 1.5 2h-5.3"/></svg>
      </span>
      <span class="rdy__badge rdy__badge--2" aria-hidden="true">
        <svg viewBox="0 0 24 24"><path d="M9 17.5h6"/><path d="M9.5 20.5h5"/><path d="M8.6 14.6A5.6 5.6 0 1 1 15.4 14.6c-.7.6-1.1 1.4-1.1 2.3v.6H9.7v-.6c0-.9-.4-1.7-1.1-2.3Z"/><path d="M12 1.5v1.5"/><path d="M3.5 9H2"/><path d="M22 9h-1.5"/><path d="m5.6 3.6 1 1"/><path d="m18.4 3.6-1 1"/></svg>
      </span>

      <div class="rdy__slot rdy__slot--1">
        <article class="rdy__card" data-reveal="start">
          <span class="rdy__num" aria-hidden="true">01</span>
          <h3 class="rdy__title"><?= t('about.our_mission') ?></h3>
          <p class="rdy__kicker"><?= t('about.from_consumer_to_creator') ?></p>
          <p class="rdy__desc"><?= t('about.to_transform_jordan_from_a_technology') ?></p>
          <p class="rdy__desc"><?= t('about.we_exist_to_give_jordan_and') ?></p>
        </article>
      </div>

      <div class="rdy__slot rdy__slot--2">
        <article class="rdy__card" data-reveal="end">
          <span class="rdy__num" aria-hidden="true">02</span>
          <h3 class="rdy__title"><?= t('about.our_vision') ?></h3>
          <p class="rdy__kicker"><?= t('about.leading_the_middle_east_in_tech') ?></p>
          <p class="rdy__desc"><?= t('about.to_be_the_leading_technology_manufacturi') ?></p>
          <p class="rdy__desc"><?= t('about.we_envision_a_future_where_made') ?></p>
        </article>
      </div>
    </div>
  </div>
</section>

<!-- Jordan GeoJSON Map -->
<script>
(async function(){
  const svg = document.getElementById('hmJordanSvg');
  if(!svg) return;
  const mapLayer = document.getElementById('hmMapLayer');
  const netLayer = document.getElementById('hmNetworkLayer');
  const nodesLayer = document.getElementById('hmNodesLayer');
  const tooltip = document.getElementById('hmTooltip');

  // the governorate outlines; under assets/ so the static export ships them too
  const resp = await fetch(<?= json_encode(asset_url('assets/data/jordan-governorates.json'), JSON_UNESCAPED_SLASHES) ?>);
  const geo = await resp.json();

  let minLon=Infinity,maxLon=-Infinity,minLat=Infinity,maxLat=-Infinity;
  geo.features.forEach(f=>{
    const coords = f.geometry.type==='Polygon'?[f.geometry.coordinates]:f.geometry.coordinates;
    coords.forEach(poly=>poly.forEach(ring=>ring.forEach(([lo,la])=>{
      if(lo<minLon)minLon=lo;if(lo>maxLon)maxLon=lo;
      if(la<minLat)minLat=la;if(la>maxLat)maxLat=la;
    })));
  });

  const pad=30,vW=420,vH=520;
  const scaleX=(vW-pad*2)/(maxLon-minLon),scaleY=(vH-pad*2)/(maxLat-minLat),sc=Math.min(scaleX,scaleY);
  const offX=(vW-(maxLon-minLon)*sc)/2,offY=(vH-(maxLat-minLat)*sc)/2;
  function proj([lo,la]){return[offX+(lo-minLon)*sc, vH-offY-(la-minLat)*sc];}

  function ringToD(ring){return ring.map(([lo,la],i)=>{const[x,y]=proj([lo,la]);return(i?'L':'M')+x.toFixed(1)+' '+y.toFixed(1);}).join('')+'Z';}

  let outlineD='';
  geo.features.forEach(f=>{
    const coords=f.geometry.type==='Polygon'?[f.geometry.coordinates]:f.geometry.coordinates;
    coords.forEach(poly=>{
      const d=ringToD(poly[0]);
      outlineD+=d;
      const path=document.createElementNS('http://www.w3.org/2000/svg','path');
      path.setAttribute('d',d);path.setAttribute('class','hm-region');
      path.addEventListener('mouseenter',e=>{
        tooltip.textContent=f.properties.name||f.properties.NAME||'';
        tooltip.style.left=e.offsetX+'px';tooltip.style.top=e.offsetY+'px';tooltip.style.opacity='1';
      });
      path.addEventListener('mouseleave',()=>{tooltip.style.opacity='0';});
      mapLayer.appendChild(path);
    });
  });
  const outline=document.createElementNS('http://www.w3.org/2000/svg','path');
  outline.setAttribute('d',outlineD);outline.setAttribute('class','hm-outline');
  mapLayer.appendChild(outline);

  const cities=[
    {name:'Irbid',lon:35.85,lat:32.56,cls:''},
    {name:'Amman HQ',lon:35.93,lat:31.95,cls:''},
    {name:'Zarqa',lon:36.09,lat:32.07,cls:' hm-node-alt'},
    {name:'Aqaba',lon:35.01,lat:29.53,cls:' hm-node-alt'}
  ];
  const pts=cities.map(c=>({...c,xy:proj([c.lon,c.lat])}));

  for(let i=0;i<pts.length;i++)for(let j=i+1;j<pts.length;j++){
    const ln=document.createElementNS('http://www.w3.org/2000/svg','line');
    ln.setAttribute('x1',pts[i].xy[0]);ln.setAttribute('y1',pts[i].xy[1]);
    ln.setAttribute('x2',pts[j].xy[0]);ln.setAttribute('y2',pts[j].xy[1]);
    netLayer.appendChild(ln);
  }
  netLayer.setAttribute('class','hm-links');

  pts.forEach(p=>{
    const g=document.createElementNS('http://www.w3.org/2000/svg','g');
    g.setAttribute('class','hm-node'+p.cls);
    ['big','mid',''].forEach(s=>{
      const c=document.createElementNS('http://www.w3.org/2000/svg','circle');
      c.setAttribute('cx',p.xy[0]);c.setAttribute('cy',p.xy[1]);c.setAttribute('r',s==='big'?18:s==='mid'?14:10);
      c.setAttribute('class','pulse'+(s?' '+s:''));g.appendChild(c);
    });
    [{cls:'ring',r:10},{cls:'core',r:5},{cls:'inner',r:2}].forEach(o=>{
      const c=document.createElementNS('http://www.w3.org/2000/svg','circle');
      c.setAttribute('cx',p.xy[0]);c.setAttribute('cy',p.xy[1]);c.setAttribute('r',o.r);
      c.setAttribute('class',o.cls);g.appendChild(c);
    });
    const t=document.createElementNS('http://www.w3.org/2000/svg','text');
    t.setAttribute('x',p.xy[0]+14);t.setAttribute('y',p.xy[1]+4);
    t.textContent=p.name;g.appendChild(t);
    nodesLayer.appendChild(g);
  });
})();
</script>

<?php include 'includes/footer.php'; ?>
