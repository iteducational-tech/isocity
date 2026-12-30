<?php
$page_title = 'Tablets — ISO CITY Education & Technology';
$active_page = 'tablets';
$extra_css = <<<'CSS'
<style>
  /* ── PAGE-SPECIFIC OVERRIDES (uses main.css vars: --brand-blue, --brand-green, Rajdhani/Exo 2) ── */
  /* ── HERO (page-specific layout — no hero section in main.css for this page type) ── */
  .page-hero-section{background:#fff;border-bottom:1px solid #f0f0f0;position:relative;overflow:hidden}
  .hero-inner{display:flex;align-items:center;min-height:300px;padding-block:40px;gap:48px}
  .hero-text{flex:1.1}
  .hero-eyebrow{display:inline-flex;align-items:center;gap:7px;background:#e8f0fb;color:var(--brand-blue);font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:5px 12px;border-radius:20px;margin-bottom:18px}
  .hero-title{font-family:'Rajdhani',sans-serif;font-size:44px;font-weight:700;line-height:1.1;color:#111;margin-bottom:14px;letter-spacing:0.01em}
  .hero-title em{font-style:normal;color:var(--brand-blue)}
  .hero-desc{font-size:13.5px;color:#666;line-height:1.7;max-width:440px;margin-bottom:24px}
  .hero-stats{display:flex;gap:32px}
  .hero-stat-num{font-family:'Rajdhani',sans-serif;font-size:26px;font-weight:700;color:#111;line-height:1}
  .hero-stat-num span{color:var(--brand-blue)}
  .hero-stat-label{font-size:11px;color:#888;margin-top:3px}
  .hero-visual{flex:0.9;display:flex;align-items:center;justify-content:center;position:relative}
  .hero-device{filter:drop-shadow(0 24px 48px rgba(26,111,196,0.18));animation:floatT 4s ease-in-out infinite;position:relative;z-index:2}
  @keyframes floatT{0%,100%{transform:translateY(0)}50%{transform:translateY(-10px)}}
  .hero-glow{position:absolute;width:300px;height:300px;background:radial-gradient(circle,rgba(26,111,196,0.07) 0%,transparent 70%);border-radius:50%}
  .hero-ring{position:absolute;width:340px;height:340px;border:1.5px dashed rgba(26,111,196,0.1);border-radius:50%;animation:spinT 28s linear infinite}
  @keyframes spinT{to{transform:rotate(360deg)}}

  /* ── FEATURED SLIDER BANNER ── */
  .slider-section{background:linear-gradient(135deg,#0a1628 0%,#1a3a6e 50%,#0e2952 100%);position:relative;overflow:hidden}
  .slider-inner{padding-block:40px;display:flex;align-items:center;gap:48px;position:relative;z-index:1;min-height:200px}
  .slider-text{flex:1}
  .slider-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.18);color:rgba(255,255,255,0.9);font-size:10.5px;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;padding:4px 12px;border-radius:2px;margin-bottom:12px;width:fit-content}
  .slider-title{font-family:'Rajdhani',sans-serif;font-size:30px;font-weight:700;color:#fff;line-height:1.15;margin-bottom:10px}
  .slider-title em{font-style:normal;color:var(--brand-blue)}
  .slider-desc{font-size:13px;color:rgba(255,255,255,0.65);line-height:1.65;max-width:420px}
  .slider-cta{display:inline-block;margin-top:20px;background:var(--brand-blue);color:#fff;font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;padding:10px 22px;text-decoration:none;transition:background .2s}
  .slider-cta:hover{background:#1558a0}
  .slider-dots{display:flex;gap:7px;margin-top:20px}
  .sdot{width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,0.25);cursor:pointer;transition:background .3s}
  .sdot.active{background:var(--brand-blue)}
  .slider-visual{flex:0 0 160px;display:flex;align-items:center;justify-content:center}
  .slider-visual svg{filter:drop-shadow(0 12px 32px rgba(0,0,0,0.3))}
  .slider-arrows{position:absolute;right:32px;top:50%;transform:translateY(-50%);display:flex;gap:8px}
  .sarrow{width:36px;height:36px;border-radius:50%;border:1px solid rgba(255,255,255,0.25);background:rgba(255,255,255,0.08);color:rgba(255,255,255,0.8);font-size:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s,border-color .2s}
  .sarrow:hover{background:var(--brand-blue);border-color:var(--brand-blue)}

  /* ── SUBCAT TABS ── */
  .subcat-wrap{background:#fff;border-bottom:1px solid #e8e8e8;position:sticky;top:var(--nav-h);z-index:100}
  .subcat-inner{display:flex;gap:4px;overflow-x:auto}
  .subcat-tab{display:flex;align-items:center;gap:8px;padding:14px 16px;font-size:12.5px;font-weight:600;color:#666;text-decoration:none;white-space:nowrap;border-bottom:3px solid transparent;margin-bottom:-1px;transition:color .2s,border-color .2s;font-family:'Exo 2',sans-serif;text-transform:uppercase;letter-spacing:0.03em}
  .subcat-tab:hover{color:var(--brand-blue);border-bottom-color:var(--brand-blue)}
  .subcat-tab.active{color:var(--brand-blue);border-bottom-color:var(--brand-blue)}
  .subcat-icon{font-size:16px}
  .subcat-count{font-size:10.5px;font-weight:700;background:#e8f0fb;color:var(--brand-blue);padding:1px 7px;border-radius:2px}
  .subcat-tab.active .subcat-count{background:var(--brand-blue);color:#fff}

  /* ── LAYOUT ── */
  .layout{padding-block:28px;display:flex;gap:28px;align-items:flex-start}
  .sidebar{width:190px;flex-shrink:0}
  .sidebar-section{margin-bottom:22px}
  .sidebar-title{font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:#111;margin-bottom:10px;padding-bottom:6px;border-bottom:2px solid #e8e8e8;display:flex;align-items:center;justify-content:space-between}
  .sidebar-clear{font-size:11px;font-weight:600;color:var(--brand-blue);cursor:pointer;text-decoration:underline;letter-spacing:0;text-transform:none}
  .filter-row{display:flex;align-items:center;gap:8px;margin-bottom:7px;cursor:pointer}
  .filter-row input[type="checkbox"]{width:13px;height:13px;accent-color:var(--brand-blue);cursor:pointer;flex-shrink:0}
  .filter-row label{font-size:12px;color:#555;cursor:pointer;flex:1;display:flex;align-items:center;justify-content:space-between;transition:color .15s}
  .filter-row:hover label{color:var(--brand-blue)}
  .filter-n{font-size:11px;color:#aaa}
  .discontinued-btn{width:100%;padding:8px 10px;background:none;border:1px solid #ddd;font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:0.05em;cursor:pointer;text-align:left;display:flex;align-items:center;justify-content:space-between;transition:border-color .2s,color .2s;margin-top:8px}
  .discontinued-btn:hover{border-color:var(--brand-blue);color:var(--brand-blue)}
  .products{flex:1;min-width:0}

  /* ── SORT BAR ── */
  .sortbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #eee}
  .sortbar-left{display:flex;align-items:center;gap:10px}
  .sortbar-label{font-size:12px;color:#555;font-weight:500}
  .sortbar-select{border:1px solid #ccc;border-radius:2px;padding:5px 28px 5px 10px;font-family:'Exo 2',sans-serif;font-size:12px;color:#333;cursor:pointer;appearance:none;background:#fff url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'10\' height=\'6\'%3E%3Cpath d=\'M0 0l5 6 5-6z\' fill=\'%231a6fc4\'/%3E%3C/svg%3E") no-repeat right 8px center;transition:border-color .2s}
  .sortbar-select:focus{outline:none;border-color:var(--brand-blue)}
  .sortbar-view{display:flex;gap:4px}
  .view-btn{width:28px;height:28px;border:1px solid #ddd;background:none;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:12px;color:#888;transition:all .2s}
  .view-btn.active,.view-btn:hover{background:var(--brand-blue);color:#fff;border-color:var(--brand-blue)}
  .sortbar-right{font-size:12px;color:#888}
  .sortbar-right strong{color:var(--brand-blue);font-weight:700}
  .active-filters{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px}
  .filter-tag{display:inline-flex;align-items:center;gap:6px;background:#e8f0fb;color:var(--brand-blue);font-size:11.5px;font-weight:600;padding:4px 10px;border-radius:2px;border:1px solid rgba(26,111,196,0.2)}
  .filter-tag button{background:none;border:none;cursor:pointer;color:var(--brand-blue);font-size:13px;padding:0 0 0 2px;opacity:0.7;transition:opacity .2s}
  .filter-tag button:hover{opacity:1}

  /* ── PRODUCT GRID (cards) ── */
  .prod-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
  .prod-card{background:#fff;border:1px solid #e8e8e8;border-radius:3px;overflow:hidden;display:flex;flex-direction:column;position:relative;transition:box-shadow .25s,transform .2s,border-color .2s}
  .prod-card:hover{box-shadow:0 6px 28px rgba(26,111,196,0.13);transform:translateY(-3px);border-color:#c8d8ef}
  .card-top{position:relative}
  .card-img{background:#f7f8fa;height:172px;display:flex;align-items:center;justify-content:center;border-bottom:1px solid #f0f0f0;overflow:hidden;padding:14px 0 8px}
  .card-img svg{filter:drop-shadow(0 8px 20px rgba(0,0,0,0.12))}
  .card-badge{position:absolute;top:10px;left:10px;font-family:'Rajdhani',sans-serif;font-size:10px;font-weight:700;padding:2px 8px;border-radius:2px;letter-spacing:0.06em;text-transform:uppercase;z-index:2}
  .badge-blue{background:var(--brand-blue);color:#fff}
  .badge-green{background:var(--brand-blue);color:#fff}
  .badge-yellow{background:var(--brand-yellow);color:#fff}
  .badge-red{background:#c0392b;color:#fff}
  .badge-dark{background:#111;color:#fff}
  .card-actions{position:absolute;top:10px;right:10px;display:flex;gap:6px;z-index:3}
  .card-act{width:28px;height:28px;background:#fff;border:1px solid #e8e8e8;border-radius:50%;cursor:pointer;color:#bbb;font-size:13px;display:flex;align-items:center;justify-content:center;transition:all .2s}
  .card-act:hover{background:var(--brand-blue);color:#fff;border-color:var(--brand-blue)}
  .card-body{padding:14px 14px 10px;flex:1;display:flex;flex-direction:column}
  .card-meta{display:flex;align-items:center;justify-content:space-between;margin-bottom:4px}
  .card-model{font-size:10px;color:#aaa;font-weight:500;letter-spacing:0.04em}
  .card-series-tag{font-size:10px;font-weight:700;color:var(--brand-blue);background:#e8f0fb;padding:2px 7px;border-radius:2px;letter-spacing:0.04em;font-family:'Rajdhani',sans-serif}
  .card-name{font-family:'Rajdhani',sans-serif;font-size:14.5px;font-weight:700;color:#111;line-height:1.3;margin-bottom:8px}
  .card-stars{display:flex;align-items:center;gap:2px;margin-bottom:10px}
  .star{font-size:11px;color:#ddd}
  .star.on{color:var(--brand-yellow)}
  .review-n{font-size:10.5px;color:#999;margin-inline-start:4px}
  .card-specs{list-style:none;flex:1;margin-bottom:12px}
  .card-specs li{font-size:11.5px;color:#555;padding:3px 0;border-bottom:1px solid #f5f5f5;padding-inline-start:12px;position:relative;line-height:1.4}
  .card-specs li::before{content:'–';position:absolute;left:0;color:#bbb}
  .card-footer{padding:0 14px 14px}
  .btn-buy{display:block;width:100%;background:var(--brand-blue);color:#fff;text-align:center;padding:9px 0;font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;border:none;cursor:pointer;text-decoration:none;transition:background .2s;border-radius:2px;margin-bottom:8px}
  .btn-buy:hover{background:#1558a0}
  .btn-compare{display:block;width:100%;background:transparent;color:#666;text-align:center;padding:6px 0;font-size:11px;font-weight:500;border:1px solid #ddd;cursor:pointer;text-decoration:none;border-radius:2px;transition:border-color .2s,color .2s}
  .btn-compare:hover{border-color:var(--brand-blue);color:var(--brand-blue)}

  /* ── PAGINATION ── */
  .pagination{display:flex;justify-content:center;align-items:center;gap:4px;margin-top:36px}
  .pgbtn{width:32px;height:32px;border:1px solid #ddd;border-radius:2px;background:#fff;cursor:pointer;font-size:12px;color:#555;display:flex;align-items:center;justify-content:center;transition:all .2s}
  .pgbtn:hover{border-color:var(--brand-blue);color:var(--brand-blue)}
  .pgbtn.active{background:var(--brand-blue);color:#fff;border-color:var(--brand-blue);font-weight:700}
  .pgbtn.arrow{font-size:14px}
  .pg-dots{color:#999;font-size:13px;padding:0 4px}

  /* ── PAGE FOOTER (same style as index/main) ── */
  .page-footer{background:#0a0e1a;color:rgba(255,255,255,0.65);padding:48px 48px 24px;margin-top:48px}
  .page-footer-top{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:32px;padding-bottom:32px;border-bottom:1px solid rgba(255,255,255,0.08)}
  .page-footer-brand h4{font-family:'Rajdhani',sans-serif;font-size:22px;font-weight:700;color:#fff;margin-bottom:4px}
  .page-footer-brand .sub{font-size:11px;color:var(--brand-blue);font-weight:600;letter-spacing:0.05em;text-transform:uppercase;margin-bottom:12px}
  .page-footer-brand .desc{font-size:12px;color:rgba(255,255,255,0.45);line-height:1.6;max-width:260px}
  .page-footer-col h5{font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#fff;margin-bottom:14px}
  .page-footer-col ul{list-style:none}
  .page-footer-col ul li{margin-bottom:8px}
  .page-footer-col ul li a{color:rgba(255,255,255,0.5);text-decoration:none;font-size:12px;transition:color .2s}
  .page-footer-col ul li a:hover{color:var(--brand-blue)}
  .page-footer-bottom{display:flex;justify-content:space-between;align-items:center;padding-top:20px;font-size:11px;color:rgba(255,255,255,0.3)}
  .page-footer-bottom a{color:rgba(255,255,255,0.3);text-decoration:none;margin-inline-start:16px}
  .page-footer-bottom a:hover{color:rgba(255,255,255,0.6)}

  /* ─ BREADCRUMB ─ */
  .breadcrumb{padding:10px 32px;font-size:11.5px;color:#888;border-bottom:1px solid #f0f0f0;background:#fafafa;display:flex;align-items:center;gap:6px}
  .breadcrumb a{color:#888;text-decoration:none}
  .breadcrumb a:hover{color:var(--brand-blue)}
  .breadcrumb-sep{color:#ccc;font-size:10px}
  .breadcrumb span{color:#333;font-weight:600}

  /* ── RESPONSIVE ── */
  @media(max-width:960px){
    .hero-inner{flex-direction:column;text-align:center;gap:24px;padding-block:32px}
    .hero-visual{flex:0 0 auto}
    .hero-desc{margin-inline:auto}
    .hero-stats{justify-content:center}
    .hero-ring{width:240px;height:240px}
    .hero-glow{width:220px;height:220px}
    .slider-inner{flex-direction:column;text-align:center;gap:24px;padding:32px 20px}
    .slider-visual{flex:0 0 auto}
    .slider-arrows{position:static;transform:none;justify-content:center;margin-top:16px}
    .layout{flex-direction:column;padding:20px 16px}
    .sidebar{width:100%;order:-1}
    .prod-grid{grid-template-columns:repeat(2,1fr)}
    .page-footer-top{grid-template-columns:1fr 1fr;gap:24px}
    .page-footer{padding:36px 24px 20px}
    .page-footer-bottom{flex-direction:column;gap:10px;text-align:center}
    .subcat-inner{padding:0 16px}
    .breadcrumb{padding:10px 16px}
  }
  @media(max-width:640px){
    .hero-title{font-size:32px}
    .hero-stats{flex-wrap:wrap;gap:16px}
    .slider-title{font-size:22px}
    .prod-grid{grid-template-columns:1fr}
    .sortbar{flex-direction:column;align-items:flex-start;gap:10px}
    .page-footer-top{grid-template-columns:1fr}
  }
  @media(max-width:480px){
    .hero-inner{padding-block:24px}
    .hero-title{font-size:26px}
    .hero-stat-num{font-size:22px}
    .page-footer{padding:28px 16px 16px}
  }

</style>
CSS;
include 'includes/header.php';
?>

<!-- BREADCRUMB -->
<div class="breadcrumb">
  <a href="index.php">Home</a>
  <span class="breadcrumb-sep">›</span>
  <a href="products.php">IT Products</a>
  <span class="breadcrumb-sep">›</span>
  <span>Tablets</span>
</div>

<!-- HERO -->
<section class="page-hero-section">
  <div class="hero-inner">
    <div class="hero-text">
      <div class="hero-eyebrow">ISO CITY Tablet Range 2025</div>
      <h1 data-split class="hero-title">
        Tablets for Every<br>
        <em>Learner</em> <span class="line2">&amp; Leader</span>
      </h1>
      <p class="hero-desc">
        Jordan's most complete tablet lineup — engineered with AI, built for Arabic-first education, and certified for enterprise. From classroom to boardroom.
      </p>
      <div class="hero-stats">
        <div>
          <div class="hero-stat-num">20<span>+</span></div>
          <div class="hero-stat-label">Models Available</div>
        </div>
        <div>
          <div class="hero-stat-num">6<span>+</span></div>
          <div class="hero-stat-label">Product Lines</div>
        </div>
        <div>
          <div class="hero-stat-num">ISO</div>
          <div class="hero-stat-label">Certified Quality</div>
        </div>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-glow"></div>
      <div class="hero-ring"></div>
      <div class="hero-device">
        <svg viewBox="0 0 160 210" xmlns="http://www.w3.org/2000/svg" width="110" height="145">
          <defs>
            <linearGradient id="t_scr" x1="0" y1="0" x2="0.6" y2="1">
              <stop offset="0%" stop-color="#DCEEFF"/><stop offset="100%" stop-color="#B8CCEE"/>
            </linearGradient>
            <linearGradient id="t_body" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#2C2C2E"/><stop offset="100%" stop-color="#1C1C1E"/>
            </linearGradient>
          </defs>
          <rect x="18" y="6" width="124" height="198" rx="16" fill="url(#t_body)"/>
          <rect x="18" y="6" width="124" height="198" rx="16" fill="none" stroke="#3A3A3C" stroke-width="1"/>
          <rect x="26" y="30" width="108" height="152" rx="3" fill="url(#t_scr)"/>
          <circle cx="80" cy="17" r="4" fill="#111"/>
          <circle cx="80" cy="17" r="2.2" fill="#0A0A0A"/>
          <rect x="18" y="75" width="3.5" height="24" rx="1.5" fill="#3A3A3C"/>
          <rect x="138.5" y="62" width="3.5" height="16" rx="1.5" fill="#3A3A3C"/>
          <rect x="138.5" y="83" width="3.5" height="16" rx="1.5" fill="#3A3A3C"/>
          <rect x="70" y="200" width="20" height="3" rx="1.5" fill="#3A3A3C"/>
        </svg>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED BANNER SLIDER -->


<!-- SUBCAT NAV -->
<div class="subcat-wrap">
  <div class="subcat-inner">
    <a href="javascript:void(0)" class="subcat-tab active" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">📚</span> Education <span class="subcat-count">8</span></a>
    <a href="javascript:void(0)" class="subcat-tab" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">💼</span> Business <span class="subcat-count">4</span></a>
    <a href="javascript:void(0)" class="subcat-tab" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">🎮</span> Entertainment <span class="subcat-count">5</span></a>
    <a href="javascript:void(0)" class="subcat-tab" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">🧒</span> Kids Series <span class="subcat-count">3</span></a>
    <a href="javascript:void(0)" class="subcat-tab" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">🏢</span> Enterprise <span class="subcat-count">3</span></a>
    <a href="javascript:void(0)" class="subcat-tab" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">🖊️</span> Stylus Pro <span class="subcat-count">2</span></a>
  </div>
</div>

<!-- MAIN LAYOUT -->
<div class="layout">
  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-section">
      <div class="sidebar-title">Type <a href="javascript:void(0)" class="sidebar-clear" onclick="this.closest('.sidebar-section').querySelectorAll('input[type=checkbox]').forEach(c=>c.checked=false)">Clear</a></div>
      <div class="filter-row"><input type="checkbox" id="f1" checked><label for="f1">Education Tablets <span class="filter-n">8</span></label></div>
      <div class="filter-row"><input type="checkbox" id="f2"><label for="f2">Business Tablets <span class="filter-n">4</span></label></div>
      <div class="filter-row"><input type="checkbox" id="f3"><label for="f3">Kids Tablets <span class="filter-n">3</span></label></div>
      <div class="filter-row"><input type="checkbox" id="f4"><label for="f4">Stylus Pro <span class="filter-n">2</span></label></div>
      <div class="filter-row"><input type="checkbox" id="f5"><label for="f5">Enterprise <span class="filter-n">3</span></label></div>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-title">Screen Size</div>
      <div class="filter-row"><input type="checkbox" id="s1"><label for="s1">7″ – 8″ <span class="filter-n">3</span></label></div>
      <div class="filter-row"><input type="checkbox" id="s2" checked><label for="s2">9″ – 10.5″ <span class="filter-n">9</span></label></div>
      <div class="filter-row"><input type="checkbox" id="s3"><label for="s3">11″ – 12″ <span class="filter-n">5</span></label></div>
      <div class="filter-row"><input type="checkbox" id="s4"><label for="s4">13″ and above <span class="filter-n">3</span></label></div>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-title">RAM</div>
      <div class="filter-row"><input type="checkbox" id="r1"><label for="r1">4 GB <span class="filter-n">4</span></label></div>
      <div class="filter-row"><input type="checkbox" id="r2" checked><label for="r2">6 GB <span class="filter-n">7</span></label></div>
      <div class="filter-row"><input type="checkbox" id="r3"><label for="r3">8 GB <span class="filter-n">6</span></label></div>
      <div class="filter-row"><input type="checkbox" id="r4"><label for="r4">12 GB <span class="filter-n">3</span></label></div>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-title">Connectivity</div>
      <div class="filter-row"><input type="checkbox" id="c1"><label for="c1">Wi-Fi Only <span class="filter-n">8</span></label></div>
      <div class="filter-row"><input type="checkbox" id="c2"><label for="c2">Wi-Fi + 4G LTE <span class="filter-n">6</span></label></div>
      <div class="filter-row"><input type="checkbox" id="c3"><label for="c3">Wi-Fi + 5G <span class="filter-n">4</span></label></div>
    </div>
    <button class="discontinued-btn">Discontinued Products <span>→</span></button>
  </aside>

  <!-- PRODUCTS -->
  <div class="products">
    <div class="sortbar">
      <div class="sortbar-left">
        <span class="sortbar-label">Sort by</span>
        <select class="sortbar-select">
          <option>Newest First</option>
          <option>Best Selling</option>
          <option>Price: Low to High</option>
          <option>Price: High to Low</option>
          <option>Top Rated</option>
        </select>
        <div class="sortbar-view">
          <button class="view-btn active">▦</button>
          <button class="view-btn">☰</button>
        </div>
      </div>
      <div class="sortbar-right"><strong>20</strong> products found</div>
    </div>
    <div class="active-filters">
      <div class="filter-tag">Education Tablets <button>×</button></div>
      <div class="filter-tag">9″ – 10.5″ <button>×</button></div>
      <div class="filter-tag">6 GB RAM <button>×</button></div>
    </div>

    <div class="prod-grid" id="prod-grid">
      <!-- Card 1 -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-green">Best Seller</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img">
            <svg viewBox="0 0 160 210" xmlns="http://www.w3.org/2000/svg" width="110" height="145">
              <defs>
                <linearGradient id="c1_scr" x1="0" y1="0" x2="0.6" y2="1"><stop offset="0%" stop-color="#DCEEFF"/><stop offset="100%" stop-color="#B8CCEE"/></linearGradient>
                <linearGradient id="c1_body" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#2C2C2E"/><stop offset="100%" stop-color="#1C1C1E"/></linearGradient>
              </defs>
              <rect x="18" y="6" width="124" height="198" rx="16" fill="url(#c1_body)"/>
              <rect x="18" y="6" width="124" height="198" rx="16" fill="none" stroke="#3A3A3C" stroke-width="1"/>
              <rect x="26" y="30" width="108" height="152" rx="3" fill="url(#c1_scr)"/>
              <circle cx="80" cy="17" r="4" fill="#111"/>
              <rect x="18" y="75" width="3.5" height="24" rx="1.5" fill="#3A3A3C"/>
              <rect x="138.5" y="62" width="3.5" height="16" rx="1.5" fill="#3A3A3C"/>
              <rect x="70" y="200" width="20" height="3" rx="1.5" fill="#3A3A3C"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-T104EDU-A</span><span class="card-series-tag">Edu Series</span></div>
          <div class="card-name">10.4" IPS FHD Education Tablet</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star">★</span>
            <span class="review-n">38 reviews</span>
          </div>
          <ul class="card-specs">
            <li>10.4" FHD IPS Display (2000×1200)</li>
            <li>Octa-Core 2.0GHz · 6 GB RAM · 128 GB</li>
            <li>Jordan National Curriculum Pre-loaded</li>
            <li>ISO AI Tutor — Arabic NLP Engine</li>
          </ul>
        </div>
        <div class="card-footer">
          <a href="contact.php" class="btn-buy">🛒 Where to Buy</a>
          <a href="contact.php" class="btn-compare">⊕ Add to Compare</a>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-red">Gaming</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img">
            <svg viewBox="0 0 220 160" xmlns="http://www.w3.org/2000/svg" width="150" height="110">
              <defs>
                <linearGradient id="c2_scr" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#1a1a2e"/><stop offset="100%" stop-color="#16213e"/></linearGradient>
                <linearGradient id="c2_body" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#2C2C2E"/><stop offset="100%" stop-color="#1C1C1E"/></linearGradient>
              </defs>
              <rect x="6" y="14" width="208" height="132" rx="16" fill="url(#c2_body)"/>
              <rect x="28" y="20" width="164" height="120" rx="3" fill="url(#c2_scr)"/>
              <circle cx="15" cy="80" r="3.5" fill="#111"/>
              <rect x="75" y="6" width="16" height="3.5" rx="1.5" fill="#3A3A3C"/>
              <rect x="108" y="152.5" width="5" height="3.5" rx="1.5" fill="#3A3A3C"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-T120GAM-R</span><span class="card-series-tag" style="background:#FFF0F0;color:#E74C3C;">Gaming</span></div>
          <div class="card-name">12" QHD Gaming Tablet | 120Hz, 8 GB, HDR</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span>
            <span class="review-n">21 reviews</span>
          </div>
          <ul class="card-specs">
            <li>12" QHD (2560×1600) 120Hz Display</li>
            <li>Snapdragon 8 Gen 2 · 8 GB RAM</li>
            <li>10,000 mAh · 65W Super Fast Charge</li>
            <li>Dual Speakers — DTS:X Ultra Audio</li>
          </ul>
        </div>
        <div class="card-footer">
          <a href="contact.php" class="btn-buy">🛒 Where to Buy</a>
          <a href="contact.php" class="btn-compare">⊕ Add to Compare</a>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-blue">New 2025</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img">
            <svg viewBox="0 0 160 210" xmlns="http://www.w3.org/2000/svg" width="110" height="145">
              <defs>
                <linearGradient id="c3_scr" x1="0" y1="0" x2="0.5" y2="1"><stop offset="0%" stop-color="#F0F4F8"/><stop offset="100%" stop-color="#D8E4F0"/></linearGradient>
                <linearGradient id="c3_body" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#D4D4D8"/><stop offset="100%" stop-color="#A8A8B0"/></linearGradient>
              </defs>
              <rect x="18" y="6" width="124" height="198" rx="16" fill="url(#c3_body)"/>
              <rect x="18" y="6" width="124" height="198" rx="16" fill="none" stroke="#B0B0B8" stroke-width="1"/>
              <rect x="26" y="30" width="108" height="152" rx="3" fill="url(#c3_scr)"/>
              <circle cx="80" cy="17" r="4" fill="#888"/>
              <rect x="18" y="75" width="3.5" height="24" rx="1.5" fill="#B0B0B8"/>
              <rect x="70" y="200" width="20" height="3" rx="1.5" fill="#B0B0B8"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-T104FHD-B</span><span class="card-series-tag" style="background:#F0F7FF;color:#0057FF;">Business</span></div>
          <div class="card-name">10.4" IPS FHD Business Tablet</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star">★</span>
            <span class="review-n">14 reviews</span>
          </div>
          <ul class="card-specs">
            <li>10.4" FHD IPS Anti-Glare Display</li>
            <li>Octa-Core · 8 GB RAM · 256 GB Storage</li>
            <li>MDM-Ready · Enterprise Security Suite</li>
            <li>5G + Wi-Fi 6 Dual Connectivity</li>
          </ul>
        </div>
        <div class="card-footer">
          <a href="contact.php" class="btn-buy">🛒 Where to Buy</a>
          <a href="contact.php" class="btn-compare">⊕ Add to Compare</a>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-yellow">School Kit</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img">
            <svg viewBox="0 0 170 220" xmlns="http://www.w3.org/2000/svg" width="115" height="150">
              <defs>
                <linearGradient id="c4_scr" x1="0" y1="0" x2="0.5" y2="1"><stop offset="0%" stop-color="#FFF9E6"/><stop offset="100%" stop-color="#FFE8B0"/></linearGradient>
              </defs>
              <rect x="4" y="4" width="162" height="212" rx="24" fill="#F0B429"/>
              <rect x="10" y="10" width="150" height="200" rx="20" fill="#1C1C1E"/>
              <rect x="20" y="34" width="130" height="152" rx="3" fill="url(#c4_scr)"/>
              <circle cx="85" cy="20" r="4.5" fill="#111"/>
              <rect x="10" y="82" width="4" height="26" rx="2" fill="#3A3A3C"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-T80KID-G</span><span class="card-series-tag" style="background:#FFFBE6;color:#B08800;">Kids</span></div>
          <div class="card-name">8" Kids Learning Tablet — Rugged Edition</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span>
            <span class="review-n">57 reviews</span>
          </div>
          <ul class="card-specs">
            <li>8" HD Display · Blue Light Filter Mode</li>
            <li>Drop-Proof Casing · Waterproof IP67</li>
            <li>Parental Dashboard App (iOS &amp; Android)</li>
            <li>5,000 mAh · 12-Hour Battery Life</li>
          </ul>
        </div>
        <div class="card-footer">
          <a href="contact.php" class="btn-buy">🛒 Where to Buy</a>
          <a href="contact.php" class="btn-compare">⊕ Add to Compare</a>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-dark">AI-Powered</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img">
            <svg viewBox="0 0 170 220" xmlns="http://www.w3.org/2000/svg" width="115" height="150">
              <defs>
                <linearGradient id="c5_scr" x1="0" y1="0" x2="0.4" y2="1"><stop offset="0%" stop-color="#E8F4FF"/><stop offset="100%" stop-color="#C8D8F0"/></linearGradient>
                <linearGradient id="c5_body" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#1E1E20"/><stop offset="100%" stop-color="#111112"/></linearGradient>
              </defs>
              <rect x="22" y="5" width="126" height="210" rx="14" fill="url(#c5_body)"/>
              <rect x="28" y="26" width="114" height="164" rx="2" fill="url(#c5_scr)"/>
              <circle cx="85" cy="15" r="3.5" fill="#0A0A0A"/>
              <rect x="22" y="76" width="3" height="22" rx="1.5" fill="#222"/>
              <rect x="155" y="40" width="6" height="130" rx="3" fill="#1E1E20" stroke="#333" stroke-width="0.5"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-T130STY-P</span><span class="card-series-tag" style="background:#e8f0fb;color:#2563eb;">Stylus Pro</span></div>
          <div class="card-name">13" AMOLED Stylus Pro Tablet</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star">★</span>
            <span class="review-n">9 reviews</span>
          </div>
          <ul class="card-specs">
            <li>13" 2K AMOLED 120Hz Adaptive Display</li>
            <li>ISO Smart Pen included — 4,096 pressure levels</li>
            <li>12 GB RAM · 512 GB UFS 3.1 Storage</li>
            <li>AI Handwriting — Arabic &amp; English OCR</li>
          </ul>
        </div>
        <div class="card-footer">
          <a href="contact.php" class="btn-buy">🛒 Where to Buy</a>
          <a href="contact.php" class="btn-compare">⊕ Add to Compare</a>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-green">Enterprise</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img">
            <svg viewBox="0 0 170 220" xmlns="http://www.w3.org/2000/svg" width="115" height="150">
              <defs>
                <linearGradient id="c6_scr" x1="0" y1="0" x2="0.5" y2="1"><stop offset="0%" stop-color="#E8F4FF"/><stop offset="100%" stop-color="#C8D8F0"/></linearGradient>
                <linearGradient id="c6_body" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#2C3038"/><stop offset="100%" stop-color="#1C2028"/></linearGradient>
              </defs>
              <rect x="12" y="5" width="146" height="210" rx="10" fill="#444A52"/>
              <rect x="16" y="9" width="138" height="202" rx="8" fill="url(#c6_body)"/>
              <rect x="26" y="30" width="118" height="154" rx="3" fill="url(#c6_scr)"/>
              <circle cx="85" cy="17" r="4" fill="#111"/>
              <rect x="16" y="78" width="4" height="28" rx="2" fill="#3A4048"/>
              <rect x="115" y="32" width="24" height="8" rx="2" fill="#111" opacity="0.6"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-T110ENT-X</span><span class="card-series-tag" style="background:#e8f0fb;color:#2563eb;">Enterprise</span></div>
          <div class="card-name">11" Enterprise Rugged Tablet | 5G</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star">★</span>
            <span class="review-n">6 reviews</span>
          </div>
          <ul class="card-specs">
            <li>11" FHD Sunlight-Readable Display</li>
            <li>MIL-STD-810H Certified Rugged Build</li>
            <li>5G + Integrated Barcode Scanner + NFC</li>
            <li>Hot-Swap Battery · 16-Hour Runtime</li>
          </ul>
        </div>
        <div class="card-footer">
          <a href="contact.php" class="btn-buy">🛒 Where to Buy</a>
          <a href="contact.php" class="btn-compare">⊕ Add to Compare</a>
        </div>
      </div>
    </div><!-- /prod-grid -->

    <!-- PAGINATION -->
    <div class="pagination">
      <button class="pgbtn arrow">‹</button>
      <button class="pgbtn active">1</button>
      <button class="pgbtn">2</button>
      <button class="pgbtn">3</button>
      <span class="pg-dots">•••</span>
      <button class="pgbtn">8</button>
      <button class="pgbtn arrow">›</button>
    </div>
  </div><!-- /products -->
</div><!-- /layout -->

<?php include 'includes/footer.php'; ?>

</body>
</html>
