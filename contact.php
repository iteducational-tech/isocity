<?php
require_once __DIR__ . '/app/helpers/i18n.php';
require_once __DIR__ . '/app/helpers/forms.php';

/* ── the contact form. The page sends it with fetch() and gets JSON back;
      without JavaScript the same POST works as a normal form submission. ── */
$form = processMessageForm('contact', 'contact_subject');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json; charset=utf-8');
    if ($form['saved_id'] || $form['spam']) {
        echo json_encode(['ok' => true, 'ref' => $form['saved_id'] ? formReference('MSG', $form['saved_id']) : '']);
    } else {
        echo json_encode(['ok' => false, 'errors' => array_values($form['errors'])], JSON_UNESCAPED_UNICODE);
    }
    exit;
}
if ($form['saved_id'] || $form['spam']) {
    header('Location: contact.php?sent=' . ($form['saved_id'] ?: 'ok') . '#ct-form', true, 303);
    exit;
}
$sent     = isset($_GET['sent']);
$sent_ref = ($sent && ctype_digit((string)$_GET['sent']) && (int)$_GET['sent'] > 0)
    ? formReference('MSG', (int)$_GET['sent'])
    : '';
$v      = $form['values'];
$errors = $form['errors'];
$ct_social = siteSocialLinks();

$page_title = t('contact.page_title');
$page_description = t('contact.meta_description');
$active_page = 'contact';
$extra_css = <<<'CSS'
<style>
/* ══════════════════════════════════════════════
   CONTACT PAGE — FULL REBUILD
   ══════════════════════════════════════════════ */

/* ─── HERO ─── */
.ct-hero{position:relative;background:linear-gradient(135deg,#0a1020 0%,#1a2a4e 50%,#0e1d3a 100%);overflow:hidden;padding:100px 0 80px}
.ct-hero::before{content:'';position:absolute;top:-200px;right:-100px;width:600px;height:600px;background:radial-gradient(circle,rgba(59,130,246,0.08) 0%,transparent 70%);pointer-events:none}
.ct-hero::after{content:'';position:absolute;bottom:-200px;left:-100px;width:500px;height:500px;background:radial-gradient(circle,rgba(99,102,241,0.06) 0%,transparent 70%);pointer-events:none}
.ct-container{position:relative;z-index:2}
.ct-hero-grid{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center}
.ct-hero-content{}

/* ─── TRACK CARDS (hero right) ─── */
.ct-tracks{display:flex;flex-direction:column;gap:16px}
.ct-tracks-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.ct-track{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:16px;padding:28px 24px;transition:all .35s;position:relative;overflow:hidden}
.ct-track::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#3b82f6,#6366f1);opacity:0;transition:opacity .35s}
.ct-track:hover{background:rgba(59,130,246,0.06);border-color:rgba(59,130,246,0.2);transform:translateY(-3px)}
.ct-track:hover::before{opacity:1}
.ct-track-num{font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:#3b82f6;margin-bottom:6px;display:flex;align-items:center;gap:6px}
.ct-track-num::before{content:'';width:16px;height:1px;background:#3b82f6}
.ct-track h3{font-family:'Rajdhani',sans-serif;font-size:22px;font-weight:700;color:#fff;line-height:1.2;margin-bottom:4px}
.ct-track p{font-family:'Exo 2',sans-serif;font-size:12px;color:rgba(255,255,255,0.4);line-height:1.5}
.ct-track-icon{position:absolute;top:20px;right:20px;width:32px;height:32px;border-radius:8px;background:rgba(59,130,246,0.08);display:flex;align-items:center;justify-content:center}
.ct-track-icon svg{width:16px;height:16px;stroke:#3b82f6;stroke-width:2;fill:none}
.ct-flow{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:16px;padding:24px 28px;position:relative;overflow:hidden}
.ct-flow::before{content:'';position:absolute;bottom:0;left:0;right:0;height:2px;background:linear-gradient(90deg,#6366f1,#3b82f6);opacity:.4}
.ct-flow-label{font-family:'Rajdhani',sans-serif;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.14em;color:rgba(255,255,255,0.3);margin-bottom:10px;display:flex;align-items:center;gap:8px}
.ct-flow-label svg{width:14px;height:14px;stroke:rgba(255,255,255,0.3);stroke-width:2;fill:none}
.ct-flow p{font-family:'Exo 2',sans-serif;font-size:13px;color:rgba(255,255,255,0.52);line-height:1.75}
.ct-pill{display:inline-flex;align-items:center;gap:8px;background:rgba(59,130,246,0.1);border:1px solid rgba(59,130,246,0.2);border-radius:100px;padding:6px 20px;font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:#60a5fa;margin-bottom:28px}
.ct-pill-dot{width:6px;height:6px;border-radius:50%;background:#3b82f6;box-shadow:0 0 10px #3b82f6;animation:blink 2s infinite}
@keyframes blink{0%,100%{opacity:1}50%{opacity:.3}}
.ct-hero h1{font-family:'Rajdhani',sans-serif;font-size:52px;font-weight:700;color:#fff;line-height:1.08;margin-bottom:18px}
.ct-hero h1 em{font-style:normal;background:linear-gradient(135deg,#3b82f6,#6366f1);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.ct-hero-desc{font-family:'Exo 2',sans-serif;font-size:15px;color:rgba(255,255,255,0.45);line-height:1.85;margin-bottom:36px;max-width:440px}
.ct-hero-actions{display:flex;gap:14px;flex-wrap:wrap}
.ct-btn-fill{display:inline-flex;align-items:center;gap:8px;padding:14px 32px;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;font-family:'Rajdhani',sans-serif;font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:0.06em;border-radius:10px;text-decoration:none;border:none;transition:all .25s;box-shadow:0 4px 20px rgba(59,130,246,0.3)}
.ct-btn-fill:hover{transform:translateY(-2px);box-shadow:0 8px 32px rgba(59,130,246,0.4)}
.ct-btn-ghost{display:inline-flex;align-items:center;gap:8px;padding:14px 32px;border:1px solid rgba(255,255,255,0.12);border-radius:10px;color:rgba(255,255,255,0.6);font-family:'Rajdhani',sans-serif;font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:0.06em;text-decoration:none;transition:all .25s}
.ct-btn-ghost:hover{border-color:#3b82f6;color:#60a5fa;background:rgba(59,130,246,0.05)}



/* ─── STATS ─── */
.ct-stats{background:#0a0f1c;border-top:1px solid rgba(59,130,246,0.08);border-bottom:1px solid rgba(59,130,246,0.08)}
.ct-stats-grid{display:grid;grid-template-columns:repeat(4,1fr)}
.ct-stat{padding:36px 24px;text-align:center;border-right:1px solid rgba(255,255,255,0.04);transition:background .3s}
.ct-stat:last-child{border-right:none}
.ct-stat:hover{background:rgba(59,130,246,0.04)}
.ct-consent{font-family:'Exo 2',sans-serif;font-size:12px;color:#8a93a3;line-height:1.7;margin:0 0 12px}
.ct-consent a{color:#2563eb}
.ct-stat-num{font-family:'Rajdhani',sans-serif;font-size:32px;font-weight:700;color:#3b82f6;line-height:1;margin-bottom:6px}
.ct-stat-label{font-family:'Exo 2',sans-serif;font-size:11px;color:rgba(255,255,255,0.35);text-transform:uppercase;letter-spacing:0.1em}

/* ─── MAIN SECTION ─── */
.ct-main{padding:80px 0;background:#f7f8fa}
.ct-section-head{text-align:center;margin-bottom:56px}
.ct-section-head h2{font-family:'Rajdhani',sans-serif;font-size:38px;font-weight:700;color:#0a0f1c}
.ct-section-head h2 em{font-style:normal;color:#3b82f6}
.ct-section-head p{font-family:'Exo 2',sans-serif;font-size:14px;color:#888;margin-top:10px}
.ct-grid{display:grid;grid-template-columns:1fr 1.2fr;gap:40px;align-items:start}

/* Left: Info */
.ct-info-card{display:flex;gap:18px;padding:22px 24px;background:#fff;border-radius:14px;border:1px solid #eaecf0;margin-bottom:14px;align-items:center;transition:all .3s;position:relative;overflow:hidden}
.ct-info-card::after{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:#3b82f6;border-radius:3px 0 0 3px;opacity:0;transition:opacity .3s}
.ct-info-card:hover{box-shadow:0 8px 28px rgba(0,0,0,0.06);transform:translateY(-2px)}
.ct-info-card:hover::after{opacity:1}
.ct-ic-icon{width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,rgba(59,130,246,0.1),rgba(99,102,241,0.06));display:flex;align-items:center;justify-content:center;flex-shrink:0}
.ct-ic-icon svg{width:22px;height:22px;stroke:#3b82f6;stroke-width:1.8;fill:none}
.ct-ic-text h4{font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;color:#0a0f1c;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:3px}
.ct-ic-text p,.ct-ic-text a{font-family:'Exo 2',sans-serif;font-size:13px;color:#555;line-height:1.5;text-decoration:none}
.ct-ic-text a:hover{color:#3b82f6}

/* Social */
.ct-social{display:flex;gap:10px;margin-top:24px}
.ct-social a{width:42px;height:42px;border-radius:10px;background:#fff;border:1px solid #eaecf0;display:flex;align-items:center;justify-content:center;transition:all .25s;text-decoration:none}
.ct-social a{color:#333}
.ct-social a svg{width:18px;height:18px;transition:all .25s}
.ct-social a:hover{background:#3b82f6;border-color:#3b82f6;transform:translateY(-2px);box-shadow:0 6px 18px rgba(59,130,246,0.25)}
.ct-social a:hover{color:#fff}

/* Directions button */
.ct-dir-btn{display:inline-flex;align-items:center;gap:8px;margin-top:20px;padding:12px 24px;background:#0a0f1c;color:#fff;font-family:'Rajdhani',sans-serif;font-weight:700;font-size:12px;text-transform:uppercase;letter-spacing:0.06em;border-radius:10px;text-decoration:none;border:1px solid rgba(59,130,246,0.15);transition:all .25s}
.ct-dir-btn:hover{border-color:#3b82f6;box-shadow:0 8px 24px rgba(59,130,246,0.2);transform:translateY(-2px)}
.ct-dir-btn svg{stroke:#3b82f6}

/* Right: Form */
.ct-form-card{background:#fff;border:1px solid #eaecf0;border-radius:16px;padding:42px;box-shadow:0 4px 24px rgba(0,0,0,0.04);position:relative;overflow:hidden}
.ct-form-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#3b82f6,#6366f1)}
.ct-form-card h3{font-family:'Rajdhani',sans-serif;font-size:22px;font-weight:700;color:#0a0f1c;text-transform:uppercase;margin-bottom:4px}
.ct-form-card>p{font-family:'Exo 2',sans-serif;font-size:13px;color:#888;margin-bottom:28px}
.ct-form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
.ct-fg{display:flex;flex-direction:column}
.ct-fl{font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:#444;margin-bottom:6px}
.ct-fi,.ct-fta{border:1px solid #e0e3e8;border-radius:10px;padding:12px 16px;font-family:'Exo 2',sans-serif;font-size:13px;color:#333;background:#fafbfc;outline:none;transition:border-color .2s,box-shadow .2s}
.ct-fi:focus,.ct-fta:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,0.1)}
.ct-fta{resize:vertical}
.ct-submit{width:100%;padding:14px;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;font-family:'Rajdhani',sans-serif;font-weight:700;font-size:14px;text-transform:uppercase;letter-spacing:0.06em;border:none;border-radius:10px;cursor:pointer;margin-top:8px;transition:all .25s;box-shadow:0 4px 16px rgba(59,130,246,0.25)}
.ct-submit:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(59,130,246,0.35)}

/* ─── MAP SECTION ─── */
.ct-map-section{background:linear-gradient(135deg,#0a1020 0%,#1a2a4e 50%,#0e1d3a 100%);padding:72px 0}
.ct-map-inner{max-width:700px;margin:0 auto;padding:0 32px;text-align:center}
.ct-map-label{display:inline-flex;align-items:center;gap:8px;margin-bottom:24px;background:rgba(59,130,246,0.1);border:1px solid rgba(59,130,246,0.2);padding:6px 16px;border-radius:8px}
.ct-map-label svg{stroke:#60a5fa;width:16px;height:16px;stroke-width:2;fill:none}
.ct-map-label span{font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;color:#dbeafe;text-transform:uppercase;letter-spacing:0.08em}
.ct-map-frame{width:100%;height:280px;border-radius:16px;overflow:hidden;border:1px solid rgba(59,130,246,0.15);position:relative;box-shadow:0 4px 30px rgba(0,0,0,0.25)}
.ct-map-frame iframe{width:100%;height:100%;border:0}
.ct-map-frame-badge{position:absolute;bottom:12px;left:12px;background:rgba(10,15,28,0.88);backdrop-filter:blur(10px);color:#fff;padding:6px 12px;border-radius:8px;font-family:'Rajdhani',sans-serif;font-size:10px;font-weight:700;letter-spacing:0.04em;display:flex;align-items:center;gap:6px;border:1px solid rgba(255,255,255,0.1);z-index:2}
.ct-map-frame-badge .pulse{width:6px;height:6px;border-radius:50%;background:#3b82f6;box-shadow:0 0 6px #3b82f6;animation:blink 2s infinite}

/* ─── CTA ─── */
.ct-cta{background:#fff;padding:80px 48px;text-align:center;position:relative;overflow:hidden;border-top:1px solid #eaecf0}
.ct-cta::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 50% 0%,rgba(59,130,246,0.04) 0%,transparent 60%);pointer-events:none}
.ct-cta h2{font-family:'Rajdhani',sans-serif;font-size:38px;font-weight:700;color:#0a0f1c;position:relative;z-index:1;margin-bottom:14px}
.ct-cta h2 em{font-style:normal;color:#3b82f6}
.ct-cta p{font-family:'Exo 2',sans-serif;font-size:14px;color:#777;max-width:520px;margin:0 auto 32px;position:relative;z-index:1;line-height:1.8}
.ct-cta-btns{display:flex;justify-content:center;gap:14px;position:relative;z-index:1}
.ct-cta .ct-btn-ghost{border-color:#d1d5db;color:#444}
.ct-cta .ct-btn-ghost:hover{border-color:#3b82f6;color:#3b82f6;background:rgba(59,130,246,0.04)}

/* ─── RESPONSIVE ─── */
@media(max-width:960px){
  .ct-hero-grid{grid-template-columns:1fr;gap:40px}
  .ct-grid{grid-template-columns:1fr}
  .ct-container{padding:0 24px}
  .ct-map-inner{padding:0 20px}
}
@media(max-width:640px){
  .ct-hero{padding:70px 0 50px}
  .ct-hero h1{font-size:36px}
  .ct-stats-grid{grid-template-columns:1fr 1fr}
  .ct-stat{border-bottom:1px solid rgba(255,255,255,0.04)}
  .ct-form-row{grid-template-columns:1fr}
  .ct-form-card{padding:28px 22px}
  .ct-hero-actions{flex-direction:column}
  .ct-cta{padding:56px 24px}
  .ct-cta h2{font-size:28px}
  .ct-map-frame{height:220px}
  .ct-main{padding:56px 0}
}
@media(max-width:420px){
  .ct-stats-grid{grid-template-columns:1fr}

}
</style>
CSS;
include 'includes/header.php';
?>

<!-- ═══════════════ HERO ═══════════════ -->
<section class="ct-hero">
  <div class="ct-container">
    <div class="ct-hero-grid">

      <div class="ct-hero-content">
        <div class="ct-pill"><?= t('contact.contact_iso_city') ?></div>
        <h1 data-split><?= t('contact.let_s_build_something_great') ?></h1>
        <p class="ct-hero-desc"><?= t('contact.connect_with_jordan_s_premier_technology') ?></p>
        <div class="ct-hero-actions">
          <a href="#ct-form" class="ct-btn-fill">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <?= t('contact.send_a_message') ?>

          </a>
          <a href="https://www.google.com/maps/dir/?api=1&amp;destination=32.0270661,35.7902334&amp;destination_place_id=ChIJ__3FWgCjHBURPqZ1oROlKf4" target="_blank" rel="noopener" class="ct-btn-ghost">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
            <?= t('contact.get_directions') ?>

          </a>
        </div>
      </div>

      <!-- RIGHT: Track Cards -->
      <div class="ct-tracks">
        <div class="ct-tracks-row">
          <a href="general-inquiry.php" class="ct-track" style="text-decoration:none;color:inherit;">
            <div class="ct-track-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
            <div class="ct-track-num"><?= t('contact.track_1') ?></div>
            <h3><?= t('contact.general_inquiry') ?></h3>
            <p><?= t('contact.product_info_pricing_availability') ?></p>
          </a>
          <a href="consultation.php" class="ct-track" style="text-decoration:none;color:inherit;">
            <div class="ct-track-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
            <div class="ct-track-num"><?= t('contact.track_2') ?></div>
            <h3><?= t('contact.consultation') ?></h3>
            <p><?= t('contact.custom_solutions_partnerships') ?></p>
          </a>
        </div>
        <div class="ct-flow">
          <div class="ct-flow-label"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> <?= t('contact.response_flow') ?></div>
          <p><?= t('contact.confirmation_within_1_business_day_follo') ?></p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════ STATS BAR ═══════════════ -->
<div class="ct-stats">
  <div class="ct-container">
    <div class="ct-stats-grid">
      <div class="ct-stat"><div class="ct-stat-num">1</div><div class="ct-stat-label"><?= t('contact.stat_confirm') ?></div></div>
      <div class="ct-stat"><div class="ct-stat-num">3</div><div class="ct-stat-label"><?= t('contact.stat_consult') ?></div></div>
      <div class="ct-stat"><div class="ct-stat-num">4</div><div class="ct-stat-label"><?= t('group.regional_markets') ?></div></div>
      <div class="ct-stat"><div class="ct-stat-num">300+</div><div class="ct-stat-label"><?= t('contact.team_members') ?></div></div>
    </div>
  </div>
</div>

<!-- ═══════════════ CONTACT INFO + FORM ═══════════════ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="ct-main" id="ct-form">
  <div class="ct-container">
    <div class="ct-section-head">
      <h2 data-split><?= t('contact.get_in_touch') ?></h2>
      <p><?= t('contact.fill_out_the_form_and_our') ?></p>
    </div>

    <div class="ct-grid">
      <!-- LEFT: Info cards -->
      <div>
        <div class="ct-info-card">
          <div class="ct-ic-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
          <div class="ct-ic-text"><h4><?= t('contact.location') ?></h4><p><?= t('footer.al_fuheis_balqa_jordan') ?></p></div>
        </div>
        <div class="ct-info-card">
          <div class="ct-ic-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg></div>
          <div class="ct-ic-text"><h4><?= t('contact.phone') ?></h4><p><a href="tel:+962798008400">+962 79 800 8400</a></p></div>
        </div>
        <div class="ct-info-card">
          <div class="ct-ic-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
          <div class="ct-ic-text"><h4><?= t('contact.email') ?></h4><p><a href="mailto:info@isocity.ai">info@isocity.ai</a></p></div>
        </div>
        <div class="ct-info-card">
          <div class="ct-ic-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
          <div class="ct-ic-text"><h4><?= t('contact.business_days') ?></h4><p><?= t('contact.business_days_value') ?></p></div>
        </div>

        <?php if ($ct_social): ?>
        <div class="ct-social">
          <?php foreach ($ct_social as $ct_network => $ct_url): ?>
          <a href="<?= e($ct_url) ?>" target="_blank" rel="noopener" title="<?= e(socialNetworkName($ct_network)) ?>" aria-label="<?= e(socialNetworkName($ct_network)) ?>"><?= socialNetworkIcon($ct_network) ?></a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <a href="https://www.google.com/maps/search/?api=1&amp;query=ISO+City&amp;query_place_id=ChIJ__3FWgCjHBURPqZ1oROlKf4" target="_blank" rel="noopener" class="ct-dir-btn">
          <svg width="16" height="16" viewBox="0 0 24 24" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
          <?= t('contact.open_in_google_maps') ?>

        </a>
      </div>

      <!-- RIGHT: Form -->
      <div class="ct-form-card">
        <div class="form-done" id="form-success" role="status"<?= $sent ? '' : ' hidden' ?>>
          <div class="form-done-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
          <h3><?= t('inquiry.success_title') ?></h3>
          <p class="form-done-ref" id="form-success-ref"<?= $sent_ref !== '' ? '' : ' hidden' ?>><?= t('common.reference') ?> <strong dir="ltr"><?= e($sent_ref) ?></strong></p>
          <p><?= t('inquiry.success_text') ?></p>
          <div class="form-done-actions">
            <a class="form-done-btn" href="contact.php#ct-form"><?= t('inquiry.success_again') ?></a>
          </div>
        </div>

        <div id="contact-form-wrap"<?= $sent ? ' hidden' : '' ?>>
        <h3><?= t('contact.send_us_a_message') ?></h3>
        <p><?= t('contact.fill_out_the_form_and_our_2') ?></p>

        <div class="form-alert" id="form-errors" role="alert"<?= $errors ? '' : ' hidden' ?>>
          <strong><?= t('common.form_errors_title') ?></strong>
          <ul>
            <?php foreach ($errors as $message): ?>
            <li><?= e($message) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <form action="contact.php#ct-form" method="post" id="contact-form"
              data-sending="<?= e(t('common.sending')) ?>"
              data-network-error="<?= e(t('common.err_network')) ?>"
              data-generic-error="<?= e(t('common.err_generic')) ?>">
          <?= formTrapFields() ?>

          <div class="ct-form-row">
            <div class="ct-fg"><label class="ct-fl" for="cf-name"><?= t('contact.full_name') ?></label><input class="ct-fi" type="text" id="cf-name" name="name" required maxlength="150" autocomplete="name" value="<?= e($v['name']) ?>" placeholder="<?= t('contact.your_full_name') ?>"></div>
            <div class="ct-fg"><label class="ct-fl" for="cf-email"><?= t('contact.email_2') ?></label><input class="ct-fi" type="email" id="cf-email" name="email" required maxlength="190" autocomplete="email" dir="ltr" value="<?= e($v['email']) ?>" placeholder="your@email.com"></div>
          </div>
          <div class="ct-form-row">
            <div class="ct-fg"><label class="ct-fl" for="cf-phone"><?= t('contact.phone') ?></label><input class="ct-fi" type="tel" id="cf-phone" name="phone" maxlength="40" autocomplete="tel" dir="ltr" value="<?= e($v['phone']) ?>" placeholder="<?= t('contact.962_7xx_xxx_xxx') ?>"></div>
            <div class="ct-fg">
              <label class="ct-fl" for="cf-subject"><?= t('contact.subject') ?></label>
              <select class="ct-fi" id="cf-subject" name="subject" required>
                <option value=""><?= t('contact.select_a_topic') ?></option>
                <?= formOptionTags('contact_subject', $v['subject']) ?>
              </select>
            </div>
          </div>
          <div class="ct-fg" style="margin-bottom:18px;">
            <label class="ct-fl" for="cf-msg"><?= t('contact.message') ?></label>
            <textarea class="ct-fta" id="cf-msg" name="message" rows="5" required maxlength="5000" placeholder="<?= t('contact.how_can_we_help_you') ?>"><?= e($v['message']) ?></textarea>
          </div>
          <p class="ct-consent"><?= t('common.consent_note') ?></p>
          <button type="submit" class="ct-submit" id="btn-submit"><?= t('contact.send_message') ?></button>
        </form>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════ MAP SECTION ═══════════════ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="ct-map-section">
  <div class="ct-map-inner">
    <div class="ct-map-label">
      <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
      <span><?= t('contact.iso_city_headquarters_al_fuheis_jordan') ?></span>
    </div>
    <div class="ct-map-frame">
      <?php /* the ISO City listing on Google Maps (place 0x151ca3005ac5fdff:0xfe29a513a175a63e, 32.0270661 N 35.7902334 E), not the town centre it used to show; the map speaks the page's language */ ?>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3383.4!2d35.7902334!3d32.0270661!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x151ca3005ac5fdff%3A0xfe29a513a175a63e!2zSVNPIENpdHk!5e0!3m2!1s<?= is_rtl() ? 'ar' : 'en' ?>!2sjo!4v1765000000000!5m2!1s<?= is_rtl() ? 'ar' : 'en' ?>!2sjo" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      <div class="ct-map-frame-badge"><?= t('contact.iso_city_al_fuheis_balqa') ?></div>
    </div>
  </div>
</section>

<!-- ═══════════════ CTA ═══════════════ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="ct-cta">
  <h2 data-split><?= t('contact.ready_to_build_the_future_together') ?></h2>
  <p><?= t('contact.whether_you_need_devices_for_10') ?></p>
  <div class="ct-cta-btns">
    <a href="partnerships.php" class="ct-btn-fill"><?= t('contact.become_a_partner') ?></a>
  </div>
</section>

<script>
(function () {
  var form = document.getElementById('contact-form');
  if (!form || !window.fetch || !window.FormData) return;   // the plain POST still works
  var btn   = document.getElementById('btn-submit');
  var label = btn.innerHTML;
  var box   = document.getElementById('form-errors');

  function showErrors(list) {
    var ul = box.querySelector('ul');
    ul.innerHTML = '';
    list.forEach(function (text) {
      var li = document.createElement('li');
      li.textContent = text;
      ul.appendChild(li);
    });
    box.hidden = false;
    box.scrollIntoView({ block: 'center', behavior: 'smooth' });
  }
  function ready() { btn.disabled = false; btn.innerHTML = label; }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!form.checkValidity()) { form.reportValidity(); return; }
    btn.disabled = true;
    btn.textContent = form.dataset.sending;
    box.hidden = true;

    fetch(form.getAttribute('action').split('#')[0], {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: new FormData(form)
    })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res.ok) {
          document.getElementById('contact-form-wrap').hidden = true;
          var done = document.getElementById('form-success');
          var ref  = document.getElementById('form-success-ref');
          if (res.ref) { ref.querySelector('strong').textContent = res.ref; ref.hidden = false; }
          done.hidden = false;
          done.scrollIntoView({ block: 'center', behavior: 'smooth' });
        } else {
          ready();
          showErrors(res.errors && res.errors.length ? res.errors : [form.dataset.genericError]);
        }
      })
      .catch(function () { ready(); showErrors([form.dataset.networkError]); });
  });
})();
</script>

<?php include 'includes/footer.php'; ?>
