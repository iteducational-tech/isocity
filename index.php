<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
require_once __DIR__ . '/app/helpers/i18n.php';
$page_title = t('home.page_title');
$page_description = t('home.meta_description');
$active_page = 'home';
include 'includes/header.php';
?>
<!-- ==========================================================================
     DESIGN TOKENS + PAGE-LEVEL STYLES
     ملاحظة: انقل هذا البلوك لاحقاً إلى ملف CSS الرئيسي (style.css)
     كل الألوان هنا مشتقة من مقياس واحد: أزرق العلامة + رمادي Slate
     ========================================================================== -->
<style>
:root{
  /* Brand */
  --brand-700:#1d4ed8;
  --brand-600:#2563eb;
  --brand-500:#3b82f6;
  --brand-soft:rgba(59,130,246,.09);
  --brand-line:rgba(59,130,246,.20);

  /* Ink / text */
  --ink-900:#0f172a;
  --ink-700:#334155;
  --ink-500:#64748b;
  --ink-400:#94a3b8;
  --ink-on-dark:#ffffff;
  --ink-on-dark-soft:#cbd5e1;
  --ink-on-dark-muted:rgba(203,213,225,.72);

  /* Surfaces */
  --surface:#ffffff;
  --surface-alt:#e7edf4;     /* 2026-12-07: softer than white, cool not cream */
  --surface-muted:#e7edf4;
  --line:#e2e8f0;

  /* Dark sections */
  --dark-1:#0a1020;
  --dark-2:#152647;
  --dark-3:#0e1d3a;

  /* Radii */
  --r-sm:8px;
  --r-md:12px;
  --r-lg:18px;
  --r-pill:999px;

  /* Elevation */
  --shadow-1:0 2px 12px rgba(15,23,42,.06);
  --shadow-2:0 10px 30px rgba(15,23,42,.10);
  --shadow-3:0 20px 50px rgba(15,23,42,.18);

  /* Motion */
  --t-fast:.18s ease;
  --t-base:.25s ease;

  /* Type scale */
  --h2-size:clamp(28px,3.4vw,40px);
  --h2-size-lg:clamp(32px,4.4vw,48px);
  --label-size:11px;
  --label-track:.12em;
}

/* ---------- Shared utilities ---------- */
h2.section-title{margin-top:0;}

.eyebrow{
  display:inline-block;
  font-family:'Rajdhani',sans-serif;
  font-size:var(--label-size);
  font-weight:700;
  letter-spacing:var(--label-track);
  text-transform:uppercase;
  color:var(--brand-600);
  background:var(--brand-soft);
  border:1px solid var(--brand-line);
  padding:5px 14px;
  border-radius:var(--r-pill);
  margin-bottom:20px;
}
.eyebrow--on-dark{color:var(--brand-500);}

.icon-badge{
  width:56px;height:56px;
  border-radius:var(--r-md);
  background:var(--brand-soft);
  border:1px solid var(--brand-line);
  display:flex;align-items:center;justify-content:center;
  flex-shrink:0;
}
.icon-badge svg{
  width:26px;height:26px;
  fill:none;stroke:var(--brand-600);
  stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;
}

.btn-outline{
  background:transparent;
  border:1.5px solid var(--brand-500);
  color:var(--brand-500);
  box-shadow:none;
  transition:background var(--t-fast),color var(--t-fast),transform var(--t-fast);
}
.btn-outline:hover{background:var(--brand-500);color:#fff;transform:translateY(-2px);}

/* ---------- Why cards ---------- */
.why-card .why-icon{
  width:56px;height:56px;border-radius:var(--r-md);
  background:var(--brand-soft);border:1px solid var(--brand-line);
  display:flex;align-items:center;justify-content:center;
  font-size:inherit;
}
.why-card .why-icon svg{
  width:26px;height:26px;fill:none;stroke:var(--brand-600);
  stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;
}

/* ---------- Partnerships CTA ---------- */
.partner-cta-section{background:var(--surface-muted);padding-block:80px;}
.partner-cta-wrap{
  display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;
}
.partner-cta-left h2{
  font-family:'Rajdhani',sans-serif;font-size:var(--h2-size);font-weight:800;
  color:var(--ink-900);line-height:1.15;margin-bottom:18px;
}
.partner-cta-left h2 em{font-style:normal;color:var(--brand-600);}
.partner-cta-left p{
  font-size:14px;color:var(--ink-500);line-height:1.8;
  margin-bottom:32px;max-width:460px;
}
.partner-cta-new-btn{
  display:inline-block;padding:13px 32px;
  font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;
  letter-spacing:.06em;text-transform:uppercase;text-decoration:none;
  border-radius:var(--r-sm);
  background:var(--ink-900);color:#fff;
  transition:background var(--t-fast),transform var(--t-fast);
}
.partner-cta-new-btn:hover{background:var(--brand-600);transform:translateY(-2px);}
.partner-cta-new-btn:focus-visible{outline:2px solid var(--brand-500);outline-offset:3px;}
.partner-cta-right{display:flex;flex-direction:column;gap:16px;}
.partner-cta-item{
  display:flex;align-items:flex-start;gap:18px;
  background:var(--surface);border:1px solid var(--line);
  border-radius:var(--r-md);padding:20px 22px;
  transition:box-shadow var(--t-fast),border-color var(--t-fast);
}
.partner-cta-item:hover{box-shadow:var(--shadow-1);border-color:var(--brand-line);}
.partner-cta-item-icon{
  width:44px;height:44px;border-radius:var(--r-sm);
  background:var(--brand-soft);border:1px solid var(--brand-line);
  display:flex;align-items:center;justify-content:center;flex-shrink:0;
}
.partner-cta-item-icon svg{
  width:22px;height:22px;fill:none;stroke:var(--brand-600);
  stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round;
}
.partner-cta-item-text h4{
  font-family:'Rajdhani',sans-serif;font-size:16px;font-weight:700;
  color:var(--ink-900);margin-bottom:4px;
}
.partner-cta-item-text p{font-size:12.5px;color:var(--ink-400);line-height:1.55;margin:0;}
@media(max-width:768px){
  .partner-cta-wrap{grid-template-columns:1fr;gap:40px;}
  .partner-cta-section{padding:56px var(--page-gutter);}
}

/* ---------- Ready section ----------
   The "Ready to start?" heading keeps its dark band; the two panels below it
   share the light surface of the Partnerships block (one token, so the two can
   never drift apart), with their copy recoloured for a light background. */
.ready-section{
  grid-template-rows:auto 1fr;
  background:var(--surface-muted);
}
.ready-section .ready-panel h2{color:var(--ink-900);}
.ready-section .ready-panel-desc{color:var(--ink-500);}
.ready-section .ready-panel-bg-num{
  color:var(--ink-900);opacity:.05;
  right:auto;inset-inline-end:32px;
}
.ready-head{
  grid-column:1 / -1;text-align:center;
  padding:64px var(--page-gutter) 52px;
  border-bottom:1px solid var(--brand-line);
  background:linear-gradient(135deg,#0a1020 0%,#1a2a4e 50%,#0e1d3a 100%);
}
.ready-head h2{
  font-family:'Rajdhani',sans-serif;font-size:var(--h2-size-lg);font-weight:800;
  color:var(--ink-on-dark);margin-bottom:10px;line-height:1.05;
}
.ready-kicker{
  font-family:'Rajdhani',sans-serif;font-size:17px;font-weight:600;
  color:var(--brand-500);margin-bottom:14px;letter-spacing:.02em;
}
.ready-head p:last-child{
  font-size:14px;color:var(--ink-on-dark-muted);
  max-width:540px;margin:0 auto;line-height:1.85;
}
.ready-panel-kicker{
  font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:600;
  letter-spacing:.1em;text-transform:uppercase;
  color:var(--brand-600);margin-bottom:20px;
}

/* ---------- Reduced motion ---------- */
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{
    animation-duration:.01ms !important;
    transition-duration:.01ms !important;
  }
}
</style>

<!-- HERO
     Editorial split (assets/css/main.css, "HOME HERO"): the nav on a white
     strip, then one rounded card cut into a solid navy copy panel on the start
     side and the campus photograph on the end side, bright and untouched,
     melting into the panel along one soft seam. The group logos live in their
     own band right under the card. -->
<section class="hero" id="hero">
  <div class="hero__card">
    <?php include __DIR__ . '/includes/nav.php'; ?>

    <div class="hero__split">
      <div class="hero__copy">
        <div class="hero__main">
          <p class="hero__eyebrow"><span><?= str_replace('SFG Holding', '<strong>SFG Holding</strong>', t('home.technology_manufacturing_innovation_arm')) ?></span></p>
          <h1 class="hero__title" data-i18n="hero_title" data-split><?= t('nav.iso_city') ?></h1>
          <p class="hero__desc" data-i18n="hero_desc"><?= t('home.hero_desc') ?></p>
          <div class="hero__actions">
            <a class="hero__btn hero__btn--primary" href="consultation.php">
              <span data-i18n="hero_btn_consult"><?= t('home.request_a_consultation') ?></span>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
            </a>
            <a class="hero__btn hero__btn--ghost" href="solutions.php" data-i18n="hero_btn_solutions"><?= t('home.explore_our_solutions') ?></a>
          </div>
        </div>
        <ul class="hero__figures" aria-label="<?= t('home.iso_city_key_figures') ?>">
          <li><span class="hero__num"><?= t('home.hero_fig_skus') ?></span><span class="hero__lbl"><?= t('home.hero_fig_skus_label') ?></span></li>
          <li><span class="hero__num"><bdi dir="ltr">15+</bdi></span><span class="hero__lbl"><?= t('home.hero_fig_entities_label') ?></span></li>
          <li><span class="hero__num"><bdi dir="ltr">4</bdi></span><span class="hero__lbl"><?= t('home.hero_fig_markets_label') ?></span></li>
        </ul>
      </div>
      <figure class="hero__photo">
        <!-- the campus tour (client footage, 75 s loop). Phones take the 720p
             copy; the poster is the film's first frame, so nothing jumps when
             playback starts. Paused off-screen and for reduced motion (reveal.js). -->
        <video class="hero__video" autoplay muted loop playsinline preload="auto" poster="<?= asset_url('assets/photos/hero-video-poster.webp') ?>" role="img" aria-label="<?= t('home.iso_city_manufacturing_and_education_cam') ?>" tabindex="-1">
          <source src="<?= asset_url('assets/videos/hero-720.mp4') ?>" type="video/mp4" media="(max-width: 760px)">
          <source src="<?= asset_url('assets/videos/hero-1080.mp4') ?>" type="video/mp4">
        </video>
      </figure>
    </div>
  </div>
</section>

<!-- SFG GROUP BAND: the group's seven marks and its four partners (the same
     eleven as the About logo wall) in two calm rows under the hero, 6 + 5.
     The second, aria-hidden track only shows on phones, where the row runs as
     a quiet marquee (see "SFG GROUP BAND" in main.css). Logos are the
     ink-trimmed copies in assets/partners/trimmed; the pl-* class is each
     mark's measured size inside the cell. A mark with no link is a plain
     cell, not an anchor. -->
<?php
$group_marks = [
  ['https://isocity.ai/',                  'assets/brand/isocity-logo.svg',                 'pl-wide',            t('home.iso_city'),            false],
  ['https://silverwolf.ai/',               'assets/partners/trimmed/silverwolf-logo.svg',   'pl-xwide pl-sparse', t('home.silver_wolf'),         true],
  ['https://www.isoeducation.edu.jo/',     'assets/partners/trimmed/isoeducation-logo.png', 'pl-mid',             t('home.iso_education'),       false],
  ['https://skylark-ies.org/website/',     'assets/partners/trimmed/skylark-logo.png',      'pl-sparse',          t('home.skylark'),             false],
  ['https://www.conversionmep.com',        'assets/partners/trimmed/conversionmep-logo.png','pl-xwide',           t('home.conversion_mep'),      false],
  ['https://eqratech.com/',                'assets/partners/trimmed/eqratech-logo.png',     'pl-tall',            t('home.eqra_tech'),           false],
  ['',                                     'assets/partners/trimmed/mena-logo.png',         'pl-wide',            t('home.mena_qualifications'), false],
  ['',                                     'assets/partners/trimmed/camb-logo.png',         'pl-xwide',           'Cambridge Scientific Standard Academy', false],
  ['',                                     'assets/partners/trimmed/global-ed-logo.png',    'pl-sparse',          'GlobalED',                    false],
  ['',                                     'assets/partners/trimmed/qts-logo.png',          'pl-sparse',          'Global QTS',                  false],
  ['',                                     'assets/partners/trimmed/brc-logo.png',          'pl-full',            'B.R.C Art Line Factory',      false],
];
?>
<section class="group-band" aria-labelledby="groupBandLabel">
  <div class="group-band__inner">
    <div class="group-band__frame">
      <p class="group-band__label" id="groupBandLabel" data-i18n="partners_heading"><?= t('home.jordan_s_technology_group') ?></p>
      <div class="group-band__row" data-reveal="up">
        <?php foreach ([false, true] as $gb_dup):
          /* the first row loads at once (low priority, after the hero film's
             poster): on phones the marquee carries cells in from off-screen,
             and a lazy logo would only start loading as its cell arrived.
             The duplicate track reuses the same files from the cache. */
          $gb_load = $gb_dup ? ' loading="lazy"' : ' fetchpriority="low" decoding="async"'; ?>
        <div class="group-band__track<?= $gb_dup ? ' group-band__track--dup' : '' ?>"<?= $gb_dup ? ' aria-hidden="true"' : '' ?>>
          <?php foreach ($group_marks as $gm): ?>
          <?php if ($gm[0] !== ''): ?>
          <a href="<?= $gm[0] ?>" target="_blank" rel="noopener" class="partner-pill<?= $gm[4] ? ' partner-pill-dark' : '' ?>"<?= $gb_dup ? ' tabindex="-1"' : '' ?>><img class="<?= $gm[2] ?>" src="<?= $gm[1] ?>" alt="<?= $gm[3] ?>"<?= $gb_load ?>></a>
          <?php else: ?>
          <span class="partner-pill<?= $gm[4] ? ' partner-pill-dark' : '' ?>"><img class="<?= $gm[2] ?>" src="<?= $gm[1] ?>" alt="<?= $gm[3] ?>"<?= $gb_load ?>></span>
          <?php endif; ?>
          <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- PRODUCT CATEGORIES -->
<!-- Four columns: the standing title column, two TALL cards, then one column
     holding two WIDE cards stacked. The tall pair take the compact renders that
     read well upright; the wide pair take the two devices that are broad by
     nature, and set their render BESIDE the label rather than above it - which
     is the only thing that justifies a wide card in the first place.

     DOM order is Laptops, Tablets, Mini PCs, Edu screens: that is the order the
     single-column layout wants, and every desktop position is set explicitly.

     LAYERING (this is what lets the button straddle the card's edge):
       .pc-card        the link. position:relative, overflow:VISIBLE.
       .pc-card__body  the shape: clip-path + background + overflow:hidden.
                       The render and the label both live in here.
       .pc-card__go    a SIBLING of the body, so it is not clipped away. Its
                       position is derived from --pc-notch, the same variable
                       shape() bites the notch with, from the same corner -
                       which is what keeps the disc and the bite concentric. -->
<section class="pg" id="products" aria-labelledby="pg-title">
  <div class="pg__inner">
    <div class="pg__layout">

    <div class="pg__stack">
      <div class="pg__lede" data-reveal="up">
        <h2 class="pg__title" id="pg-title" data-i18n="products_title" data-split><?= t('home.our_products') ?></h2>
        <p class="pg__origin"><svg class="pg__flag" viewBox="0 0 24 16" aria-hidden="true" focusable="false"><rect width="24" height="16" fill="#fff"/><rect width="24" height="5.34" fill="#000"/><rect y="10.66" width="24" height="5.34" fill="#007a3d"/><path d="M0 0 12 8 0 16Z" fill="#ce1126"/><path d="M5.40,5.95 5.83,7.12 7.00,6.72 6.36,7.78 7.40,8.46 6.17,8.61 6.29,9.85 5.40,8.98 4.51,9.85 4.63,8.61 3.40,8.46 4.44,7.78 3.80,6.72 4.97,7.12Z" fill="#fff"/></svg><span data-i18n="products_tag_jordan"><?= t('home.made_in_jordan') ?></span></p>
      </div>

        <a class="pc-card pc-card--tall pg__cell--tablets" data-reveal="start" href="tablets-details.php">
          <span class="pc-card__body">
            <span class="pc-card__media">
              <img src="<?= asset_url('assets/tablet/tablets-trim.png') ?>" alt="" width="448" height="242" loading="lazy" decoding="async">
            </span>
            <span class="pc-card__text">
              <span class="pc-card__name" data-i18n="products_tablets_name"><?= t('home.tablets') ?></span>
              <span class="pc-card__desc" data-i18n="products_tablets_desc"><?= t('home.classroom_and_exam_devices_for_a') ?></span>
            </span>
          </span>
          <span class="pc-card__go" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
          </span>
        </a>
        <a class="pc-card pc-card--tall pg__cell--minipcs" data-reveal="start" data-reveal-delay="120" href="mini-pcs-details.php">
          <span class="pc-card__body">
            <span class="pc-card__media">
              <img src="<?= asset_url('uploads/products/img_6b33548f317ee5.05176198.png') ?>" alt="" width="373" height="277" loading="lazy" decoding="async">
            </span>
            <span class="pc-card__text">
              <span class="pc-card__name" data-i18n="products_minipcs_name"><?= t('home.mini_pcs') ?></span>
              <span class="pc-card__desc" data-i18n="products_minipcs_desc"><?= t('home.compact_desktops_for_labs_and_service') ?></span>
            </span>
          </span>
          <span class="pc-card__go" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
          </span>
        </a>
    </div>

      <a class="pc-card pc-card--hero pc-card--wide pg__cell--laptops" data-reveal="end" href="laptops-details.php">
        <span class="pc-card__body">
          <span class="pc-card__media">
            <img src="<?= asset_url('uploads/categories/img_6b336e45864a32.40676773.png') ?>" alt="" width="442" height="310" loading="lazy" decoding="async">
          </span>
          <span class="pc-card__text">
            <span class="pc-card__name" data-i18n="products_laptops_name"><?= t('home.laptops') ?></span>
            <span class="pc-card__desc" data-i18n="products_laptops_desc"><?= t('home.everyday_machines_for_students_faculty_a') ?></span>
          </span>
        </span>
        <span class="pc-card__go" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
        </span>
      </a>

      <a class="pc-card pc-card--wide pg__cell--edu" data-reveal="end" data-reveal-delay="120" href="screens-details.php">
        <span class="pc-card__body">
          <span class="pc-card__media">
            <img src="<?= asset_url('assets/edu__screen/edu_screens-trim.png') ?>" alt="" width="475" height="329" loading="lazy" decoding="async">
          </span>
          <span class="pc-card__text">
            <span class="pc-card__name" data-i18n="products_screens_name"><?= t('home.edu_screens_monitors') ?></span>
            <span class="pc-card__desc" data-i18n="products_screens_desc"><?= t('home.front_of_class_displays_and_the') ?></span>
          </span>
        </span>
        <span class="pc-card__go" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
        </span>
      </a>

    </div>

    <!-- The feature row: one card on the band's full width. The All-in-one is
         the only real photograph in the section, so its card is photo-forward -
         label at the reading start, the photograph filling the end edge to
         edge, cut by the same bite as every other card. -->
    <div class="pg__more">
      <a class="pc-card pc-card--hero pc-card--wide pg__cell--aio" data-reveal="up" href="aio-details.php">
        <span class="pc-card__body">
          <span class="pc-card__media">
            <img src="<?= asset_url('assets/thumbs/aio-desk.jpg') ?>" alt="" width="900" height="662" loading="lazy" decoding="async">
          </span>
          <span class="pc-card__text">
            <span class="pc-card__name" data-i18n="products_aio_name"><?= t('home.all_in_one_pcs') ?></span>
            <span class="pc-card__desc" data-i18n="products_aio_desc"><?= t('home.a_screen_and_a_computer_in') ?></span>
          </span>
        </span>
        <span class="pc-card__go" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
        </span>
      </a>
    </div>
  </div>
</section>
<!-- OUR STORY -->
<!-- Two independent cards side by side with a real gap between them, and one
  notch cut three times: the text card's inner top corner, the photograph's
  inner top corner facing it across the gap, and the photograph's outer foot.
  The notch is the hero partners card's construction - an edge on two levels
  stepped by a symmetric S with horizontal tangents at both ends - and all
  three read the same height and curve, differing only in width. The group
  line sits in the third; the first is cut empty, answering the second, and
  the title stands above the cards. Every cut is a clip-path:
  shape() measured in the section's own container units, and every RTL path
  is written out mirrored rather than transformed. -->
<!-- the railing's circuit, as the hand-over from the products to Our Story -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="os" aria-labelledby="os-title">
  <div class="os__inner">
    <div class="os__stage">

      <!-- The section heading, on its own grid row above the two cards and on
           the text card's start edge. A child of the STAGE so it can be a row
           of the same grid at every width. -->
      <p class="os__tab" data-reveal="up"><span class="os__tab-text" data-i18n="os_tab"><?= t('home.our_story') ?></span></p>

      <article class="os__card" data-reveal="start">
        <h2 class="os__title" id="os-title" data-i18n="os_title" data-split><?= t('home.building_jordan_s_technology_instead_of') ?></h2>
        <a class="os__btn" href="about.php">
          <span data-i18n="os_btn"><?= t('home.read_our_full_story') ?></span>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg>
        </a>
      </article>

      <figure class="os__media" data-reveal="end">

        <!-- The photograph's own box. The badges are placed as shares of THIS,
             which is the whole card, so every percentage means a share of the
             picture. Notch (2) at its inner top corner carries nothing - it is
             there to answer the text card's notch across the gap. -->
        <div class="os__frame">
          <img class="os__img" src="<?= asset_url('assets/photos/lobby-1-story.webp') ?>" alt="<?= t('home.the_iso_city_campus_in_al') ?>" width="1580" height="1010" loading="lazy" decoding="async">

          <!-- Positions are shares of this frame, never pixels, and the frame is
             the photograph exactly. The binding constraint is the foot cut, which
             is far wider now that it carries two sizes of type: the two lowest
             badges are held above its roof and the rest sit clear of its span. -->
          <b class="os-badge os-badge--circle os-badge--light os-badge--place" data-reveal="scale" data-reveal-delay="450">
            <svg class="os-badge__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            <span data-i18n="os_badge_place"><?= t('home.al_fuheis_jordan') ?></span>
          </b>

          <b class="os-badge os-badge--pill os-badge--blue os-badge--campus" data-reveal="scale" data-reveal-delay="540">
            <svg class="os-badge__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 21h18"/><path d="M5 21V11l5-2.6V21"/><path d="M10 21V6.4L19 2v19"/><path d="M13.6 9.5h1.8M13.6 13.5h1.8M13.6 17.5h1.8"/></svg>
            <span data-i18n="os_badge_campus"><?= t('home.campus_factory') ?></span>
          </b>

          <b class="os-badge os-badge--pill os-badge--light os-badge--line" data-reveal="scale" data-reveal-delay="630">
            <svg class="os-badge__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="6" width="20" height="8" rx="2"/><circle cx="6" cy="18" r="2"/><circle cx="12" cy="18" r="2"/><circle cx="18" cy="18" r="2"/><path d="M4 14h16"/></svg>
            <span data-i18n="os_badge_line"><?= t('home.assembly_line') ?></span>
          </b>

          <b class="os-badge os-badge--pill os-badge--blue os-badge--labs" data-reveal="scale" data-reveal-delay="720">
            <svg class="os-badge__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M10 2v7.5L4.5 18A2 2 0 0 0 6.2 21h11.6a2 2 0 0 0 1.7-3L14 9.5V2"/><path d="M8.5 2h7"/><path d="M7 16h10"/></svg>
            <span data-i18n="os_badge_labs"><?= t('home.learning_labs') ?></span>
          </b>

          <!-- The stat card the reference does not have, folded back in as one
               more sticker so the figure survives without a second panel. -->
          <b class="os-badge os-badge--pill os-badge--light os-badge--entities" data-reveal="scale" data-reveal-delay="810">
            <svg class="os-badge__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 2 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 17 9 5 9-5"/></svg>
            <span><span class="os-badge__num" data-i18n="os_stat_num">15+</span> <span data-i18n="os_stat_label"><?= t('home.group_entities') ?></span></span>
          </b>

          <b class="os-badge os-badge--drop os-badge--blue os-badge--origin" data-reveal="scale" data-reveal-delay="900">
            <svg class="os-badge__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 6.5 6.2 10 12 3.5 17.8 10 22 6.5 20 18H4L2 6.5Z"/><path d="M4 21h16"/></svg>
            <span data-i18n="os_badge_origin"><?= t('home.jordan') ?></span>
          </b>

        </div>

        <!-- Lives in the foot cut, so it reads as page rather than as a caption
             printed over the photograph. -->
        <figcaption class="os__group">
          <b class="os__group-title" data-i18n="os_group_title"><?= t('home.operating_group') ?></b>
          <span class="os__group-line" data-i18n="os_group_line"><?= t('home.real_facilities_real_products_real_partn') ?></span>
        </figcaption>
      </figure>

    </div>
  </div>
</section>

<!-- WHAT WE BUILD -->
<!-- the railing's circuit, as the hand-over from Our Story to What we build -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="wwb" aria-labelledby="wwb-title">
  <div class="wwb__inner">
    <header class="wwb__head" data-reveal="up">
      <div class="wwb__head-main">
        <p class="wwb__eyebrow" data-i18n="build_label"><?= t('home.what_we_build') ?></p>
        <h2 class="wwb__h2" id="wwb-title" data-i18n="build_title" data-split><?= t('home.technology_built_for_real_institutional') ?></h2>
      </div>
      <p class="wwb__lede" data-i18n="build_desc"><?= t('home.at_iso_city_we_combine_manufacturing') ?></p>
    </header>

<?php
  // one row per card: photo, the two image widths, focal point, then the copy keys
  $build_cards = [
    ['build-hardware',       '50% 60%', 'home.smart_device_manufacturing_at_iso_city',       'home.hardware',                'home.smart_device_design_manufacturing',  'home.at_iso_city_innovation_begins_as',       1],
    ['build-transformation', '52% 50%', 'home.digital_transformation_solutions_for_ins',     'home.transformation',          'home.ai_powered_digital_transformation',  'home.we_develop_solutions_that_reshape_how',  2],
    ['build-software',       '38% 50%', 'home.smart_software_development_and_digital_i',     'home.software',                'home.smart_software_development',         'home.we_build_software_that_is_adaptive',     3],
    ['build-ai',             '86% 50%', 'home.artificial_intelligence_and_advanced_tec',     'home.artificial_intelligence', 'home.artificial_intelligence_engineering', 'home.we_create_intelligent_systems_that_under', 4],
  ];
?>
    <div class="wwb__grid" data-reveal-children="up 110">
<?php foreach ($build_cards as [$img, $focus, $alt, $tag, $title, $desc, $n]): ?>
      <article class="wwb__card">
        <span class="wwb__media">
          <img src="<?= asset_url("assets/photos/$img.webp") ?>"
               srcset="<?= asset_url("assets/photos/$img-900.webp") ?> 900w, <?= asset_url("assets/photos/$img.webp") ?> 1536w"
               sizes="(max-width: 700px) 100vw, (max-width: 1100px) 50vw, 60vw"
               width="1536" height="1024" style="object-position: <?= $focus ?>"
               alt="<?= t($alt) ?>" loading="lazy" decoding="async">
        </span>
        <span class="wwb__top">
          <span class="wwb__tag" data-i18n="build<?= $n ?>_kicker"><?= t($tag) ?></span>
          <span class="wwb__num" aria-hidden="true">0<?= $n ?></span>
        </span>
        <div class="wwb__body">
          <h3 class="wwb__title" data-i18n="build<?= $n ?>_title"><?= t($title) ?></h3>
          <p class="wwb__desc" data-i18n="build<?= $n ?>_desc"><?= t($desc) ?></p>
        </div>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<!-- <section class="section-pad">
  <div class="container">
    <h2 class="section-title" data-i18n="section_featured">Featured <span>Devices</span></h2>
    <div class="prod-grid">
      <div class="prod-card">
        <div class="prod-img-wrap"><img src="<?= asset_url('assets/laptop/laptops_2.jpeg') ?>" alt="ISO Laptop Pro" loading="lazy"></div>
        <div class="prod-body">
          <div class="prod-name" data-i18n="prod_laptop">ISO Laptop Pro</div>
          <div class="prod-sub" data-i18n="prod_laptop_sub">14" FHD display &middot; Intel Core i5 &middot; 16GB RAM &middot; Made in Jordan</div>
          <span class="prod-tag" data-i18n="prod_laptop_tag">For programming</span>
        </div>
      </div>
      <div class="prod-card">
        <div class="prod-img-wrap"><img src="<?= asset_url('assets/tablet/tablet_1.png') ?>" alt="ISO Tab Edu" loading="lazy"></div>
        <div class="prod-body">
          <div class="prod-name" data-i18n="prod_tab">ISO Tab Edu</div>
          <div class="prod-sub" data-i18n="prod_tab_sub">10.4" display &middot; Education OS &middot; Parental controls &middot; Rugged build</div>
          <span class="prod-tag" data-i18n="prod_tab_tag">For education</span>
        </div>
      </div>
      <div class="prod-card">
        <div class="prod-img-wrap"><img src="<?= asset_url('assets/monitor/monitor_1.png') ?>" alt="ISO Screen" loading="lazy"></div>
        <div class="prod-body">
          <div class="prod-name" data-i18n="prod_screen">ISO Screen</div>
          <div class="prod-sub" data-i18n="prod_screen_sub">4K interactive panel &middot; Built-in whiteboard &middot; AI teaching assistant</div>
          <span class="prod-tag" data-i18n="prod_screen_tag">For schools</span>
        </div>
      </div>
    </div>
  </div>
</section> -->

<!-- WHY ISO CITY -->
<!-- the railing's circuit, as the hand-over from What we build to Why -->
<div class="circuit-divider circuit-divider--why" aria-hidden="true"></div>
<section class="section-pad" style="background:var(--home-ground);">
  <div class="container">
    <h2 class="section-title" data-i18n="section_why" data-split><?= t('home.why_iso_city') ?></h2>
    <p class="section-subtitle" data-i18n="section_why_sub" data-reveal="up" data-reveal-delay="90"><?= t('home.why_institutions_work_with_us') ?></p>
    <p class="section-intro" data-i18n="section_why_intro" data-reveal="up" data-reveal-delay="180"><?= t('home.we_bring_together_education_manufacturin') ?></p>

    <div class="why-grid" data-reveal-children="up 100">
      <div class="why-card">
        <div class="why-icon">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M12 3 3 8l9 5 9-5-9-5Z"/><path d="m3 12.5 9 5 9-5"/><path d="m3 17 9 5 9-5"/>
          </svg>
        </div>
        <div class="why-title" data-i18n="why1_title"><?= t('home.vertically_integrated') ?></div>
        <div class="why-desc" data-i18n="why1_desc"><?= t('home.hardware_software_ai_cybersecurity_and_e') ?></div>
      </div>

      <div class="why-card">
        <div class="why-icon">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M2 21h20"/><path d="M4 21V10l6 4v-4l6 4V7h4v14"/><path d="M8 21v-3"/><path d="M14 21v-3"/>
          </svg>
        </div>
        <div class="why-title" data-i18n="why2_title"><?= t('home.locally_manufactured') ?></div>
        <div class="why-desc" data-i18n="why2_desc"><?= t('home.our_assembly_capabilities_in_fuheis_jord') ?></div>
      </div>

      <div class="why-card">
        <div class="why-icon">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M3 21h18"/><path d="M5 21V10l7-5 7 5v11"/><path d="M10 21v-6h4v6"/>
          </svg>
        </div>
        <div class="why-title" data-i18n="why3_title"><?= t('home.institutionally_grounded') ?></div>
        <div class="why-desc" data-i18n="why3_desc"><?= t('home.our_work_is_rooted_in_schools') ?></div>
      </div>

      <div class="why-card">
        <div class="why-icon">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a15 15 0 0 1 0 18a15 15 0 0 1 0-18Z"/>
          </svg>
        </div>
        <div class="why-title" data-i18n="why4_title"><?= t('home.regionally_networked') ?></div>
        <div class="why-desc" data-i18n="why4_desc"><?= t('home.with_operational_reach_across_jordan_ksa') ?></div>
      </div>
    </div>
  </div>
</section>

<!-- KEY FIGURES -->
<!-- the railing's circuit again, as the hand-over from Why to the key figures -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="key-figures-section">
  <div class="key-figures-inner">
    <div class="key-figures-header" data-reveal="up">
      <span class="key-figures-label" data-i18n="kf_label"><?= t('home.key_figures') ?></span>
      <h2 data-i18n="kf_title" data-split><?= t('home.scale_you_can_understand_at_a') ?></h2>
      <p data-i18n="kf_desc"><?= t('home.a_snapshot_of_the_group_s') ?></p>
    </div>

    <div class="kf-bento" data-reveal-children="up 90">
      <div class="kf-bento-img">
        <img src="<?= asset_url('assets/photos/assembly-line-blue.webp') ?>" alt="<?= t('home.assembly_line_in_fuheis_jordan') ?>" loading="lazy">
        <div class="kf-bento-img-badge" data-i18n="kf_img_badge"><?= t('home.assembly_line_fuheis_jordan') ?></div>
      </div>

      <article class="kf-card">
        <div class="kf-num">18</div>
        <div class="kf-card-text">
          <h3 data-i18n="kf1_title"><?= t('home.assembly_line_skus') ?></h3>
          <p data-i18n="kf1_desc"><?= t('home.across_7_product_categories_in_the') ?></p>
        </div>
      </article>

      <article class="kf-card">
        <div class="kf-num">200</div>
        <div class="kf-card-text">
          <h3 data-i18n="kf2_title"><?= t('home.phase_1_hiring_target') ?></h3>
          <p data-i18n="kf2_desc"><?= t('home.initial_workforce_target_40_female_for') ?></p>
        </div>
      </article>

      <article class="kf-card">
        <div class="kf-num"><bdi dir="ltr">600+</bdi></div>
        <div class="kf-card-text">
          <h3 data-i18n="kf3_title"><?= t('home.phase_2_hiring_target') ?></h3>
          <p data-i18n="kf3_desc"><?= t('home.additional_hires_projected_within_the_fi') ?></p>
        </div>
      </article>

      <article class="kf-card">
        <div class="kf-num">4</div>
        <div class="kf-card-text">
          <h3 data-i18n="kf4_title"><?= t('home.regional_markets') ?></h3>
          <p data-i18n="kf4_desc"><?= t('home.jordan_ksa_uae_and_qatar_across') ?></p>
        </div>
      </article>

      <article class="kf-card kf-card-wide">
        <div class="kf-num"><bdi dir="ltr">15+</bdi></div>
        <div class="kf-card-text">
          <h3 data-i18n="kf5_title"><?= t('home.group_entities') ?></h3>
          <p data-i18n="kf5_desc"><?= t('home.manufacturing_education_ai_cyber_and_inf') ?></p>
        </div>
      </article>
    </div>
  </div>
</section>

<div class="circuit-divider" aria-hidden="true"></div>
<!-- SOLUTIONS OVERVIEW
     Redesigned 2026-12-07 (main.css, "HOME SOLUTIONS"): the hero's navy, a
     split header (title / paragraph + one button) over four equal cards that
     all carry the same five parts in the same places. -->
<section class="hsol" aria-labelledby="hsol-title">
  <div class="hsol__inner">
    <header class="hsol__head" data-reveal="up">
      <div class="hsol__head-main">
        <p class="hsol__eyebrow"><?= t('home.solutions_overview') ?></p>
        <h2 class="hsol__h2" id="hsol-title" data-split><?= t('home.what_we_can_do_for_institutions') ?></h2>
      </div>
      <div class="hsol__head-side">
        <p class="hsol__lede"><?= t('home.each_domain_combines_multiple_entities_i') ?></p>
        <a class="hsol__btn" href="solutions.php"><?= t('home.explore_our_solutions') ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M8 7h9v9"/></svg></a>
      </div>
    </header>
    <div class="hsol__grid" data-reveal-children="up 110">
    <article class="hsol__card">
      <span class="hsol__media">
        <video autoplay muted loop playsinline preload="metadata" aria-hidden="true" tabindex="-1"><source src="<?= asset_url('assets/videos/card-classroom.mp4') ?>" type="video/mp4"></video>
      </span>
      <span class="hsol__meta"><span class="hsol__num">01</span><span class="hsol__tag"><?= t('home.educational_technology') ?></span></span>
      <span class="hsol__title"><?= t('home.devices_platforms_labs_and_deployment') ?></span>
      <span class="hsol__desc"><?= t('home.complete_educational_technology_environm') ?></span>
    </article>
    <article class="hsol__card">
      <span class="hsol__media">
        <video autoplay muted loop playsinline preload="metadata" aria-hidden="true" tabindex="-1"><source src="<?= asset_url('assets/videos/card-assembly-line.mp4') ?>" type="video/mp4"></video>
      </span>
      <span class="hsol__meta"><span class="hsol__num">02</span><span class="hsol__tag"><?= t('home.industrial_manufacturing') ?></span></span>
      <span class="hsol__title"><?= t('home.assembly_oem_fiber_and_infrastructure') ?></span>
      <span class="hsol__desc"><?= t('home.assembly_line_production_oem_manufacturi') ?></span>
    </article>
    <article class="hsol__card">
      <span class="hsol__media">
        <video autoplay muted loop playsinline preload="metadata" aria-hidden="true" tabindex="-1"><source src="<?= asset_url('assets/videos/card-robot.mp4') ?>" type="video/mp4"></video>
      </span>
      <span class="hsol__meta"><span class="hsol__num">03</span><span class="hsol__tag"><?= t('home.ai_cyber_cloud') ?></span></span>
      <span class="hsol__title"><?= t('home.secure_infrastructure_and_intelligent_sy') ?></span>
      <span class="hsol__desc"><?= t('home.secure_infrastructure_intelligent_system') ?></span>
    </article>
    <article class="hsol__card">
      <span class="hsol__media">
        <video autoplay muted loop playsinline preload="metadata" aria-hidden="true" tabindex="-1"><source src="<?= asset_url('assets/videos/card-test-chambers.mp4') ?>" type="video/mp4"></video>
      </span>
      <span class="hsol__meta"><span class="hsol__num">04</span><span class="hsol__tag"><?= t('home.agritech_smart_farming') ?></span></span>
      <span class="hsol__title"><?= t('home.iot_robotics_and_ai_for_agriculture') ?></span>
      <span class="hsol__desc"><?= t('home.ai_iot_robotics_and_field_level') ?></span>
    </article>
    </div>
  </div>
</section>

<div class="circuit-divider" aria-hidden="true"></div>
<!-- PARTNERSHIP CTA -->
<section class="partner-cta-section">
  <div class="partner-cta-wrap container">
    <div class="partner-cta-left" data-reveal="start">
      <span class="eyebrow" data-i18n="partner_label"><?= t('header.partnerships') ?></span>
      <h2 data-i18n="partner_title" data-split><?= t('home.we_work_with_governments_institutions_co') ?></h2>
      <p data-i18n="partner_desc"><?= t('home.whether_you_need_an_oem_manufacturing') ?></p>
      <a href="partnerships.php" class="partner-cta-new-btn" data-i18n="partner_cta_btn"><?= t('home.view_partnership_models') ?></a>
    </div>

    <div class="partner-cta-right" data-reveal-children="end 120">
      <div class="partner-cta-item">
        <div class="partner-cta-item-icon">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M3 21h18"/><path d="M4 21V9l8-5 8 5v12"/><path d="M9 21v-6h6v6"/>
          </svg>
        </div>
        <div class="partner-cta-item-text">
          <h4 data-i18n="partner1_title"><?= t('home.governments_ministries') ?></h4>
          <p data-i18n="partner1_desc"><?= t('home.national_deployment_programs_institution') ?></p>
        </div>
      </div>

      <div class="partner-cta-item">
        <div class="partner-cta-item-icon">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <rect x="4" y="3" width="10" height="18" rx="1.5"/><path d="M14 8h6v13H4"/><path d="M7 7h4M7 11h4M7 15h4"/>
          </svg>
        </div>
        <div class="partner-cta-item-text">
          <h4 data-i18n="partner2_title"><?= t('home.institutions_universities') ?></h4>
          <p data-i18n="partner2_desc"><?= t('home.education_technology_environments_lab_in') ?></p>
        </div>
      </div>

      <div class="partner-cta-item">
        <div class="partner-cta-item-icon">
          <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M10 13a5 5 0 0 0 7 0l2-2a5 5 0 0 0-7-7l-1 1"/>
            <path d="M14 11a5 5 0 0 0-7 0l-2 2a5 5 0 0 0 7 7l1-1"/>
          </svg>
        </div>
        <div class="partner-cta-item-text">
          <h4 data-i18n="partner3_title"><?= t('home.technology_companies_investors') ?></h4>
          <p data-i18n="partner3_desc"><?= t('home.oem_agreements_joint_ventures_and_co') ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="circuit-divider" aria-hidden="true"></div>
<!-- READY TO START - the S-curve (2026-12-08): two half-discs in the brand
     blue running into navy, a white badge at each disc's centre, and one card
     on either side of the curve. Mirrors itself in Arabic. -->
<section class="rdy" aria-labelledby="rdy-title">
  <div class="rdy__inner">
    <header class="rdy__head" data-reveal="up">
      <p class="rdy__eyebrow" data-i18n="ready_kicker"><?= t('home.choose_the_path_that_fits_your') ?></p>
      <h2 class="rdy__h2" id="rdy-title" data-i18n="ready_title" data-split><?= t('home.ready_to_start') ?></h2>
      <p class="rdy__lede" data-i18n="ready_desc"><?= t('home.start_with_a_general_inquiry_or') ?></p>
    </header>

    <div class="rdy__stage">
      <svg class="rdy__ribbon" viewBox="-200 -200 400 665" aria-hidden="true" focusable="false">
        <defs>
          <linearGradient id="rdyGrad" gradientUnits="userSpaceOnUse" x1="140" y1="-120" x2="-140" y2="380">
            <stop offset="0" stop-color="#3b9dff"/>
            <stop offset=".38" stop-color="#0a6cff"/>
            <stop offset=".62" stop-color="#173f72"/>
            <stop offset="1" stop-color="#0f2137"/>
          </linearGradient>
        </defs>
        <path fill="url(#rdyGrad)" d="M0-200A200 200 0 0 1 0 200ZM0 65A200 200 0 0 0 0 465Z"/>
      </svg>

      <span class="rdy__badge rdy__badge--1" aria-hidden="true">
        <svg viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.9A8 8 0 1 1 21 12Z"/><path d="M8.5 10.5h7"/><path d="M8.5 14h4.5"/></svg>
      </span>
      <span class="rdy__badge rdy__badge--2" aria-hidden="true">
        <svg viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 10h17"/><path d="M8 3v4"/><path d="M16 3v4"/><path d="m9 15 2 2 4-4"/></svg>
      </span>

      <div class="rdy__slot rdy__slot--1">
        <article class="rdy__card" data-reveal="start">
          <span class="rdy__num" aria-hidden="true">01</span>
          <h3 class="rdy__title" data-i18n="ready1_title"><?= t('home.general_inquiry') ?></h3>
          <p class="rdy__kicker" data-i18n="ready1_kicker"><?= t('home.questions_introductions_or_general_infor') ?></p>
          <p class="rdy__desc" data-i18n="ready1_desc"><?= t('home.reach_out_if_you_want_to') ?></p>
          <a href="general-inquiry.php" class="rdy__btn rdy__btn--navy" data-i18n="ready1_btn"><?= t('home.contact_us') ?></a>
        </article>
      </div>

      <div class="rdy__slot rdy__slot--2">
        <article class="rdy__card" data-reveal="end">
          <span class="rdy__num" aria-hidden="true">02</span>
          <h3 class="rdy__title" data-i18n="ready2_title"><?= t('home.request_a_consultation') ?></h3>
          <p class="rdy__kicker" data-i18n="ready2_kicker"><?= t('home.for_serious_projects_and_tailored_discus') ?></p>
          <p class="rdy__desc" data-i18n="ready2_desc"><?= t('home.tell_us_about_your_sector_timeline') ?></p>
          <a href="consultation.php" class="rdy__btn" data-i18n="ready2_btn"><?= t('home.request_a_consultation_2') ?></a>
        </article>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>