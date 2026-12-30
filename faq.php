<?php
require_once __DIR__ . '/app/helpers/i18n.php';
require_once __DIR__ . '/app/helpers/seo.php';

/* ── The questions, by topic. Every string lives in app/lang/<lang>/faq.php ── */
$faq_groups = [
    [
        'id'    => 'about',
        'title' => t('faq.cat_1_title'),
        'items' => [
            [t('faq.q_1_1'), t('faq.a_1_1')],
            [t('faq.q_1_2'), t('faq.a_1_2')],
            [t('faq.q_1_3'), t('faq.a_1_3')],
            [t('faq.q_1_4'), t('faq.a_1_4')],
            [t('faq.q_1_5'), t('faq.a_1_5')],
        ],
    ],
    [
        'id'    => 'products',
        'title' => t('faq.cat_2_title'),
        'items' => [
            [t('faq.q_2_1'), t('faq.a_2_1')],
            [t('faq.q_2_2'), t('faq.a_2_2')],
            [t('faq.q_2_3'), t('faq.a_2_3')],
            [t('faq.q_2_4'), t('faq.a_2_4')],
            [t('faq.q_2_5'), t('faq.a_2_5')],
        ],
    ],
    [
        'id'    => 'manufacturing',
        'title' => t('faq.cat_3_title'),
        'items' => [
            [t('faq.q_3_1'), t('faq.a_3_1')],
            [t('faq.q_3_2'), t('faq.a_3_2')],
            [t('faq.q_3_3'), t('faq.a_3_3')],
            [t('faq.q_3_4'), t('faq.a_3_4')],
        ],
    ],
    [
        'id'    => 'solutions',
        'title' => t('faq.cat_4_title'),
        'items' => [
            [t('faq.q_4_1'), t('faq.a_4_1')],
            [t('faq.q_4_2'), t('faq.a_4_2')],
            [t('faq.q_4_3'), t('faq.a_4_3')],
            [t('faq.q_4_4'), t('faq.a_4_4')],
        ],
    ],
    [
        'id'    => 'contact',
        'title' => t('faq.cat_5_title'),
        'items' => [
            [t('faq.q_5_1'), t('faq.a_5_1')],
            [t('faq.q_5_2'), t('faq.a_5_2')],
            [t('faq.q_5_3'), t('faq.a_5_3')],
            [t('faq.q_5_4'), t('faq.a_5_4')],
        ],
    ],
];
$faq_total = 0;
$faq_entities = [];
foreach ($faq_groups as $faq_group) {
    foreach ($faq_group['items'] as [$faq_q, $faq_a]) {
        $faq_total++;
        $faq_entities[] = [
            '@type'          => 'Question',
            'name'           => seo_text($faq_q, 300),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => seo_text($faq_a, 1200)],
        ];
    }
}

$page_title = t('faq.page_title');
$page_description = t('faq.meta_description');
$page_jsonld = [[
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => $faq_entities,
]];
$active_page = 'faq';
$extra_css = <<<'CSS'
<style>
/* ══════════ FAQ PAGE ══════════ */
.faq-hero{background:linear-gradient(135deg,#0a1020 0%,#1a2a4e 50%,#0e1d3a 100%);padding-block:76px 60px;text-align:center}
.faq-hero-inner{max-width:720px;margin:0 auto}
.faq-hero-page-title{font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#3b82f6;margin-bottom:14px}
.faq-hero h1{font-family:'Rajdhani',sans-serif;font-size:42px;font-weight:700;color:#fff;margin-bottom:12px;line-height:1.15}
.faq-hero-sub{font-size:15px;color:rgba(255,255,255,0.66);line-height:1.7;margin-bottom:8px}
.faq-hero-desc{font-size:13px;color:rgba(255,255,255,0.45);line-height:1.7;max-width:560px;margin:0 auto 26px}
.faq-search{position:relative;max-width:520px;margin:0 auto}
.faq-search input{width:100%;padding:14px 20px;padding-inline-start:48px;border-radius:12px;border:1px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.08);color:#fff;font-family:'Exo 2',sans-serif;font-size:14px;outline:none;transition:border-color .2s,background .2s}
.faq-search input::placeholder{color:rgba(255,255,255,0.5)}
.faq-search input:focus{border-color:#3b82f6;background:rgba(255,255,255,0.12)}
.faq-search svg{position:absolute;inset-inline-start:18px;top:50%;transform:translateY(-50%);width:18px;height:18px;stroke:rgba(255,255,255,0.6);stroke-width:2;fill:none;pointer-events:none}

.faq-section{background:#f7f8fa;padding-block:48px 80px}
.faq-wrap{max-width:820px;margin:0 auto}
.faq-topics{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:34px}
.faq-topics-label{font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#8a93a3;margin-inline-end:4px}
.faq-topics a{padding:8px 16px;border-radius:999px;background:#fff;border:1px solid #e3e9f3;color:#1f2937;font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:700;text-decoration:none;transition:background .2s,border-color .2s,color .2s}
.faq-topics a:hover{background:#e8f0fe;border-color:#bcd3fb;color:#1d4ed8}
.faq-count{margin-inline-start:auto;font-family:'Exo 2',sans-serif;font-size:12.5px;color:#8a93a3}

.faq-group{margin-bottom:38px;scroll-margin-top:96px}
.faq-group h2{font-family:'Rajdhani',sans-serif;font-size:24px;font-weight:700;color:#0a0f1c;margin-bottom:14px;padding-bottom:10px;border-bottom:2px solid #e6e9ef}
.faq-list{display:flex;flex-direction:column;gap:10px}
.faq-item{background:#fff;border:1px solid #eaecf0;border-radius:14px;overflow:hidden;transition:border-color .3s,box-shadow .3s}
.faq-item.active{border-color:rgba(59,130,246,0.3);box-shadow:0 4px 20px rgba(59,130,246,0.07)}
.faq-qh{margin:0}
.faq-q{display:flex;align-items:center;justify-content:space-between;gap:16px;width:100%;padding:19px 24px;background:none;border:none;cursor:pointer;text-align:start;font-family:'Rajdhani',sans-serif;font-size:16px;font-weight:700;color:#0a0f1c;line-height:1.4;transition:background .2s}
.faq-q:hover{background:rgba(59,130,246,0.03)}
.faq-q:focus-visible{outline:2px solid #3b82f6;outline-offset:-2px}
.faq-toggle{width:32px;height:32px;border-radius:8px;background:rgba(59,130,246,0.07);display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:background .3s}
.faq-toggle svg{width:14px;height:14px;stroke:#3b82f6;stroke-width:2.2;fill:none;transition:transform .3s,stroke .3s}
.faq-item.active .faq-toggle{background:#3b82f6}
.faq-item.active .faq-toggle svg{stroke:#fff;transform:rotate(45deg)}
.faq-a{max-height:0;overflow:hidden;transition:max-height .35s ease}
.faq-a-inner{padding:0 24px 20px;font-family:'Exo 2',sans-serif;font-size:14px;color:#4b5563;line-height:1.85}
.faq-a-inner a{color:#2563eb;text-decoration:underline}
.faq-empty{display:none;text-align:center;padding:36px 20px;background:#fff;border:1px dashed #d5dbe6;border-radius:14px;font-family:'Exo 2',sans-serif;font-size:14px;color:#667085}
.faq-item[hidden],.faq-group[hidden]{display:none}

.faq-still{text-align:center;margin-top:48px;padding:38px 32px;background:linear-gradient(135deg,#0a1020 0%,#1a2a4e 50%,#0e1d3a 100%);border-radius:16px}
.faq-still h3{font-family:'Rajdhani',sans-serif;font-size:22px;font-weight:700;color:#fff;margin-bottom:8px}
.faq-still p{font-family:'Exo 2',sans-serif;font-size:13.5px;color:rgba(255,255,255,0.6);line-height:1.7;margin:0 auto 22px;max-width:480px}
.faq-still-btns{display:flex;flex-wrap:wrap;gap:12px;justify-content:center}
.faq-btn{display:inline-flex;align-items:center;gap:8px;padding:12px 26px;border-radius:10px;font-family:'Rajdhani',sans-serif;font-weight:700;font-size:13px;text-transform:uppercase;letter-spacing:0.06em;text-decoration:none;transition:transform .2s,background .2s,border-color .2s}
.faq-btn:hover{transform:translateY(-2px)}
.faq-btn-fill{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff}
.faq-btn-ghost{color:#fff;border:1.5px solid rgba(255,255,255,0.35)}
.faq-btn-ghost:hover{border-color:rgba(255,255,255,0.7);background:rgba(255,255,255,0.06)}

@media(max-width:640px){
  .faq-hero{padding-block:56px 44px}
  .faq-hero h1{font-size:30px}
  .faq-section{padding-block:36px 56px}
  .faq-group h2{font-size:21px}
  .faq-q{font-size:15px;padding:16px 18px}
  .faq-a-inner{padding:0 18px 18px}
  .faq-count{margin-inline-start:0;flex-basis:100%}
  .faq-still{padding:30px 20px}
}
</style>
CSS;
include 'includes/header.php';
?>

<!-- ═══════════════ HERO ═══════════════ -->
<section class="faq-hero">
  <div class="faq-hero-inner">
    <p class="faq-hero-page-title"><?= t('header.faq') ?></p>
    <h1 data-split><?= t('faq.frequently_asked_questions') ?></h1>
    <p class="faq-hero-sub"><?= t('faq.clear_answers_for_common_questions') ?></p>
    <p class="faq-hero-desc"><?= t('faq.answers_you_may_need_before_reaching') ?></p>
    <div class="faq-search">
      <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" id="faqSearch" placeholder="<?= e(t('faq.search_placeholder')) ?>" aria-label="<?= e(t('faq.search_placeholder')) ?>" autocomplete="off">
    </div>
  </div>
</section>

<!-- ═══════════════ QUESTIONS ═══════════════ -->
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="faq-section">
  <div class="faq-container">
    <div class="faq-wrap">

      <div class="faq-topics" role="navigation" aria-label="<?= e(t('faq.topics')) ?>">
        <span class="faq-topics-label"><?= t('faq.topics') ?></span>
        <?php foreach ($faq_groups as $faq_group): ?>
        <a href="#faq-<?= e($faq_group['id']) ?>"><?= $faq_group['title'] ?></a>
        <?php endforeach; ?>
        <span class="faq-count"><?= tn('faq.questions', $faq_total) ?></span>
      </div>

      <?php foreach ($faq_groups as $faq_gi => $faq_group): ?>
      <div class="faq-group" id="faq-<?= e($faq_group['id']) ?>">
        <h2 data-split><?= $faq_group['title'] ?></h2>
        <div class="faq-list">
          <?php foreach ($faq_group['items'] as $faq_qi => [$faq_q, $faq_a]):
              $faq_key = ($faq_gi + 1) . '-' . ($faq_qi + 1); ?>
          <div class="faq-item">
            <h3 class="faq-qh">
              <button type="button" class="faq-q" id="faq-q-<?= $faq_key ?>" aria-expanded="false" aria-controls="faq-a-<?= $faq_key ?>">
                <span><?= $faq_q ?></span>
                <span class="faq-toggle" aria-hidden="true"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg></span>
              </button>
            </h3>
            <div class="faq-a" id="faq-a-<?= $faq_key ?>" role="region" aria-labelledby="faq-q-<?= $faq_key ?>">
              <div class="faq-a-inner"><?= $faq_a ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>

      <div class="faq-empty" id="faqEmpty"><?= t('faq.no_results') ?></div>

      <div class="faq-still">
        <h3><?= t('faq.still_need_something_specific') ?></h3>
        <p><?= t('faq.if_your_question_is_not_covered') ?></p>
        <div class="faq-still-btns">
          <a class="faq-btn faq-btn-fill" href="general-inquiry.php"><?= t('faq.ask_a_question') ?></a>
          <a class="faq-btn faq-btn-ghost" href="consultation.php"><?= t('solutions.request_a_consultation') ?></a>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
(function () {
  var items = Array.prototype.slice.call(document.querySelectorAll('.faq-item'));

  function setOpen(item, open) {
    var btn = item.querySelector('.faq-q');
    var panel = item.querySelector('.faq-a');
    item.classList.toggle('active', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    panel.style.maxHeight = open ? panel.querySelector('.faq-a-inner').scrollHeight + 'px' : '0';
  }

  items.forEach(function (item) {
    item.querySelector('.faq-q').addEventListener('click', function () {
      var open = !item.classList.contains('active');
      items.forEach(function (other) { if (other !== item) setOpen(other, false); });
      setOpen(item, open);
    });
  });

  // filter as the visitor types; a topic with no match is hidden altogether
  var search = document.getElementById('faqSearch');
  var empty  = document.getElementById('faqEmpty');
  function normalise(text) {
    return text.toLowerCase()
      .replace(/[ً-ْـ]/g, '')      // Arabic marks and tatweel
      .replace(/[أإآ]/g, 'ا')  // alef forms
      .replace(/ى/g, 'ي')                // alef maqsura
      .replace(/ة/g, 'ه');               // ta marbuta
  }
  search.addEventListener('input', function () {
    var q = normalise(search.value.trim());
    var shown = 0;
    document.querySelectorAll('.faq-group').forEach(function (group) {
      var inGroup = 0;
      group.querySelectorAll('.faq-item').forEach(function (item) {
        var match = q === '' || normalise(item.textContent).indexOf(q) !== -1;
        item.hidden = !match;
        if (!match) setOpen(item, false);
        if (match) inGroup++;
      });
      group.hidden = inGroup === 0;
      shown += inGroup;
    });
    empty.style.display = shown === 0 ? 'block' : 'none';
  });

  // a link such as faq.php#faq-q-2-1 opens that question
  if (location.hash.indexOf('#faq-q-') === 0) {
    var target = document.getElementById(location.hash.slice(1));
    if (target) setOpen(target.closest('.faq-item'), true);
  }
})();
</script>

<?php include 'includes/footer.php'; ?>
