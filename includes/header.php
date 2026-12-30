<?php $bp = isset($base_path) ? $base_path : ''; ?>
<?php require_once __DIR__ . '/../app/helpers/i18n.php'; require_once __DIR__ . '/../app/config/database.php'; require_once __DIR__ . '/../app/helpers/functions.php'; ?>
<!DOCTYPE html>
<html lang="<?php echo current_lang(); ?>" dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars(isset($page_title) ? $page_title : t('header.site_title')); ?></title>
<?php
require_once __DIR__ . '/../app/helpers/seo.php';
echo seo_head([
    'title'       => isset($page_title) ? $page_title : t('header.site_title'),
    'description' => (isset($page_description) && $page_description !== '') ? $page_description : t('header.meta_description'),
    'image'       => isset($page_image) && $page_image !== '' ? $page_image : 'assets/og-image.jpg',
    'type'        => isset($page_og_type) ? $page_og_type : 'website',
    'robots'      => isset($page_robots) ? $page_robots : '',
    'jsonld'      => isset($page_jsonld) ? $page_jsonld : [],
]);
?>
<link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Exo+2:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo $bp; ?>assets/css/main.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/main.css'); ?>">
<script>
/* Arms the reveal-on-scroll styles before first paint (see assets/js/reveal.js);
   if that file never runs, everything is shown again after a moment. */
(function(){if(!('IntersectionObserver' in window))return;if(window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;var r=document.documentElement;r.classList.add('js-reveal');window.addEventListener('load',function(){setTimeout(function(){if(!window.__isoReveal||!window.__isoSplit)r.classList.remove('js-reveal');},1500);});})();
</script>
<?php if (is_rtl()): ?>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo $bp; ?>assets/css/rtl.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/rtl.css'); ?>">
<?php endif; ?>
<?php if (isset($extra_css)): ?>
<?php echo $extra_css; ?>
<?php endif; ?>
</head>
<?php
$body_classes = [];
if (isset($active_page) && $active_page === 'home') { $body_classes[] = 'page-home'; }
if (is_rtl()) { $body_classes[] = 'rtl-mode'; }
?>
<body<?php echo $body_classes ? ' class="' . implode(' ', $body_classes) . '"' : ''; ?>>

<!-- TOP BAR -->
<div class="topbar">
  <div class="topbar-inner container">
    <div style="display:flex;gap:16px;align-items:center;">
      <span data-i18n="topbar_made"><?= t('header.made_in_jordan_for_the_mena') ?></span>
    </div>
    <div class="topbar-badges">
      <a href="<?php echo $bp; ?>contact.php" data-i18n="topbar_business"><svg class="topbar-business-icon" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg><?= t('header.for_business') ?></a>
    </div>
  </div>
</div>

<?php /* On the home page the nav is rendered inside the hero card so it can
   use the card's container units; every other page emits it here. */ ?>
<?php if (!(isset($active_page) && $active_page === 'home')): ?>
<?php include __DIR__ . '/nav.php'; ?>
<?php endif; ?>

<!-- MOBILE OVERLAY -->
<div class="mobile-overlay" id="mobileOverlay"></div>
<div class="mobile-drawer" id="mobileDrawer">
  <div class="mobile-drawer-head">
    <div class="nav-logo-text" style="font-size:20px;"><?= t('header.iso_city') ?></div>
    <button class="mobile-close" id="mobileClose" aria-label="<?= t('header.close') ?>">&times;</button>
  </div>
  <div class="mobile-drawer-links">
    <a href="<?php echo $bp; ?>index.php"<?php echo (isset($active_page) && $active_page === 'home') ? ' class="active"' : ''; ?> data-i18n="nav_home"><?= t('header.home') ?></a>
    <a href="<?php echo $bp; ?>about.php"<?php echo (isset($active_page) && $active_page === 'about') ? ' class="active"' : ''; ?> data-i18n="nav_about"><?= t('header.about_us') ?></a>
    <a href="<?php echo $bp; ?>partners.php"<?php echo (isset($active_page) && $active_page === 'partners') ? ' class="active"' : ''; ?> data-i18n="nav_group"><?= t('header.the_group') ?></a>
    <a href="<?php echo $bp; ?>solutions.php"<?php echo (isset($active_page) && $active_page === 'solutions') ? ' class="active"' : ''; ?> data-i18n="nav_solutions"><?= t('header.solutions') ?></a>
    <a href="<?php echo $bp; ?>partnerships.php"<?php echo (isset($active_page) && $active_page === 'partnerships') ? ' class="active"' : ''; ?> data-i18n="nav_partnerships"><?= t('header.partnerships') ?></a>
    <a href="<?php echo $bp; ?>faq.php"<?php echo (isset($active_page) && $active_page === 'faq') ? ' class="active"' : ''; ?> data-i18n="nav_faq"><?= t('header.faq') ?></a>
    <a href="<?php echo $bp; ?>contact.php"<?php echo (isset($active_page) && $active_page === 'contact') ? ' class="active"' : ''; ?> data-i18n="nav_contact"><?= t('header.contact_us') ?></a>
  </div>
</div>
<script>
(function(){
  // the home page renders the nav further down (inside the hero card), so wait
  // for the document before wiring the drawer
  function init(){
    var btn=document.getElementById('hamburgerBtn'),ov=document.getElementById('mobileOverlay'),dr=document.getElementById('mobileDrawer'),cl=document.getElementById('mobileClose');
    if(!btn||!ov||!dr||!cl) return;
    function toggle(){btn.classList.toggle('open');dr.classList.toggle('open');ov.classList.toggle('open');document.body.classList.toggle('drawer-open');}
    btn.addEventListener('click',toggle);ov.addEventListener('click',toggle);cl.addEventListener('click',toggle);
  }
  if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',init);}else{init();}
})();
</script>

<!-- SEARCH OVERLAY - Commented for later use
<div class="search-overlay" id="searchOverlay">
  <div class="search-overlay-inner">
    <button class="search-close" id="searchClose" aria-label="Close search">&times;</button>
    <div class="search-box">
      <svg class="search-box-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="text" id="searchInput" class="search-input" placeholder="Search pages, products, solutions..." autocomplete="off">
    </div>
    <div class="search-results" id="searchResults"></div>
    <div class="search-hint">Press <kbd>ESC</kbd> to close &middot; <kbd>↵</kbd> to go</div>
  </div>
</div>
-->

<script>
(function(){
  var pages = [
    { title: 'Home', desc: 'ISO CITY main page — products, solutions, manufacturing hub overview', url: '<?php echo $bp; ?>index.php', tags: 'home main landing' },
    { title: 'About Us', desc: 'Our story, mission, vision, strategic direction and SFG Holding', url: '<?php echo $bp; ?>about.php', tags: 'about story mission vision sfg holding' },
    { title: 'The Group', desc: 'SFG Holding group companies and partner entities', url: '<?php echo $bp; ?>partners.php', tags: 'group partners sfg holding companies entities' },
    { title: 'Solutions', desc: 'Education, cybersecurity, AI, and industrial technology solutions', url: '<?php echo $bp; ?>solutions.php', tags: 'solutions education cybersecurity ai technology edtech' },
    { title: 'Partnerships', desc: 'Strategic partnerships and collaboration opportunities', url: '<?php echo $bp; ?>partnerships.php', tags: 'partnerships collaboration strategic investment' },
    { title: 'FAQ', desc: 'Frequently asked questions about ISO CITY and our products', url: '<?php echo $bp; ?>faq.php', tags: 'faq questions answers help support' },
    { title: 'Contact Us', desc: 'Get in touch — phone, email, location in Al-Fuheis, Jordan', url: '<?php echo $bp; ?>contact.php', tags: 'contact email phone location jordan fuheis' },
    { title: 'Products', desc: 'Full product catalog — laptops, tablets, screens, mini PCs', url: '<?php echo $bp; ?>products.php', tags: 'products catalog devices hardware screens monitors mini pc' },
  ];

  // SEARCH FUNCTIONALITY - Commented for later use
  /*
  var overlay = document.getElementById('searchOverlay');
  var input   = document.getElementById('searchInput');
  var results = document.getElementById('searchResults');
  var togBtn  = document.getElementById('searchToggle');
  var closeBtn= document.getElementById('searchClose');

  function openSearch() {
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(function(){ input.focus(); }, 150);
  }
  function closeSearch() {
    overlay.classList.remove('open');
    document.body.style.overflow = '';
    input.value = '';
    results.innerHTML = '';
  }

  togBtn.addEventListener('click', openSearch);
  closeBtn.addEventListener('click', closeSearch);
  overlay.addEventListener('click', function(e) {
    if (e.target === overlay) closeSearch();
  });

  document.addEventListener('keydown', function(e) {
    // Ctrl+K or Cmd+K to open
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') { e.preventDefault(); openSearch(); }
    // ESC to close
    if (e.key === 'Escape' && overlay.classList.contains('open')) closeSearch();
    // Enter to navigate to first result
    if (e.key === 'Enter' && overlay.classList.contains('open')) {
      var first = results.querySelector('.search-result-item');
      if (first) window.location.href = first.getAttribute('href');
    }
  });

  input.addEventListener('input', function() {
    var q = input.value.trim().toLowerCase();
    results.innerHTML = '';
    if (q.length < 1) return;

    var matched = pages.filter(function(p) {
      return p.title.toLowerCase().indexOf(q) !== -1 ||
             p.desc.toLowerCase().indexOf(q) !== -1 ||
             p.tags.toLowerCase().indexOf(q) !== -1;
    });

    if (matched.length === 0) {
      results.innerHTML = '<div class="search-no-results">No results found for "<strong>' + q.replace(/</g,'&lt;') + '</strong>"</div>';
      return;
    }

    matched.forEach(function(p) {
      var a = document.createElement('a');
      a.href = p.url;
      a.className = 'search-result-item';
      a.innerHTML = '<div class="search-result-title">' + highlight(p.title, q) + '</div>' +
                    '<div class="search-result-desc">' + highlight(p.desc, q) + '</div>';
      results.appendChild(a);
    });
  });

  function highlight(text, q) {
    var idx = text.toLowerCase().indexOf(q);
    if (idx === -1) return text;
    return text.substring(0, idx) + '<mark>' + text.substring(idx, idx + q.length) + '</mark>' + text.substring(idx + q.length);
  }
  */
})();
</script>
