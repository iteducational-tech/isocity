<?php
/**
 * ISO CITY — shared template of the legal pages (Privacy Policy, Terms of Use).
 *
 * A page builds a $legal array (texts already translated with t()) and includes
 * this file:
 *   page_title, meta_description, title, intro
 *   updated   => 'YYYY-MM-DD'   the date of the current version
 *   sections  => [[title, [html block, ...]], ...]
 */
if (!isset($legal) || !is_array($legal)) {
    http_response_code(500);
    exit('Legal page configuration is missing.');
}

$page_title       = $legal['page_title'];
$page_description = $legal['meta_description'];
$active_page      = 'legal';

$legal_nav = [
    'privacy.php' => t('footer.privacy_policy'),
    'terms.php'   => t('footer.terms_of_use'),
];
$legal_self = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));

$extra_css = <<<'CSS'
<style>
/* ══════════ LEGAL PAGES ══════════ */
.lg-hero{background:linear-gradient(135deg,#0a1020 0%,#1a2a4e 50%,#0e1d3a 100%);padding-block:64px 48px;text-align:center}
.lg-hero h1{font-family:'Rajdhani',sans-serif;font-size:40px;font-weight:700;line-height:1.15;color:#fff;margin-bottom:10px}
.lg-hero h1 em{font-style:normal;color:#3b82f6}
.lg-updated{font-family:'Exo 2',sans-serif;font-size:13px;color:rgba(255,255,255,0.55)}
.lg-main{background:#f7f8fa;padding-block:48px 72px}
.lg-wrap{max-width:820px;margin:0 auto}
.lg-switch{display:flex;gap:8px;margin-bottom:22px}
.lg-switch a{padding:8px 16px;border-radius:999px;background:#fff;border:1px solid #e3e9f3;color:#475467;font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:700;text-decoration:none}
.lg-switch a.is-current{background:#eaf2ff;border-color:#bcd3fb;color:#1d4ed8}
.lg-card{background:#fff;border:1px solid #e6e9ef;border-radius:16px;padding:40px 44px;box-shadow:0 4px 24px rgba(15,23,42,0.04)}
.lg-intro{font-family:'Exo 2',sans-serif;font-size:15px;line-height:1.9;color:#344054;padding-bottom:24px;margin-bottom:8px;border-bottom:1px solid #eef1f5}
.lg-section{padding-top:24px}
.lg-section h2{font-family:'Rajdhani',sans-serif;font-size:21px;font-weight:700;color:#0a0f1c;margin-bottom:10px;line-height:1.3}
.lg-section p,.lg-section li{font-family:'Exo 2',sans-serif;font-size:14.5px;line-height:1.9;color:#4b5563}
.lg-section p{margin-bottom:10px}
.lg-section ul{margin:0 0 10px;padding-inline-start:22px;display:grid;gap:8px}
.lg-section a{color:#2563eb}
@media(max-width:640px){
  .lg-hero{padding-block:48px 36px}
  .lg-hero h1{font-size:30px}
  .lg-card{padding:26px 22px}
  .lg-main{padding-block:32px 52px}
}
</style>
CSS;

include __DIR__ . '/header.php';
?>

<div class="breadcrumb-bar">
  <a href="index.php"><?= t('header.home') ?></a>
  <span class="sep">›</span>
  <span class="current"><?= e($legal_nav[$legal_self] ?? strip_tags($legal['title'])) ?></span>
</div>

<section class="lg-hero">
  <div class="page-inner">
    <h1 data-split><?= $legal['title'] ?></h1>
    <p class="lg-updated"><?= t('legal.updated_label') ?>: <?= e(long_date($legal['updated'])) ?></p>
  </div>
</section>

<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="lg-main">
  <div class="page-inner">
    <div class="lg-wrap">
      <div class="lg-switch">
        <?php foreach ($legal_nav as $legal_href => $legal_label): ?>
        <a href="<?= $legal_href ?>"<?= $legal_href === $legal_self ? ' class="is-current" aria-current="page"' : '' ?>><?= $legal_label ?></a>
        <?php endforeach; ?>
      </div>
      <article class="lg-card">
        <p class="lg-intro"><?= $legal['intro'] ?></p>
        <?php foreach ($legal['sections'] as [$legal_title, $legal_blocks]): ?>
        <div class="lg-section">
          <h2 data-split><?= $legal_title ?></h2>
          <?php foreach ($legal_blocks as $legal_block): ?>
          <?php if (strpos($legal_block, '<ul') === 0): ?>
          <?= $legal_block ?>

          <?php else: ?>
          <p><?= $legal_block ?></p>
          <?php endif; ?>
          <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
      </article>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
