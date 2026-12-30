<?php
$page_title = 'Laptops & PCs — ISO CITY Education & Technology';
$active_page = 'laptops';
$extra_css = <<<'CSS'
<style>
  /* ── PAGE-SPECIFIC OVERRIDES (uses main.css vars: --brand-blue, --brand-green, Rajdhani/Exo 2) ── */

  /* ── INTERACTIVE HERO ── */
  .page-hero-section{position:relative;width:100%;height:560px;background:#edf2f8;overflow:hidden;border-bottom:1px solid #dce4ee}
  .wave-bg{position:absolute;inset:0;opacity:0.18}
  .hero-left{position:absolute;inset-inline-start:var(--edge);top:50%;transform:translateY(-50%);z-index:10}
  .hero-tag{font-family:'Exo 2',sans-serif;font-size:12px;color:#888;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:12px}
  .hero-title{font-family:'Rajdhani',sans-serif;font-size:38px;font-weight:700;color:#111;line-height:1.15;margin-bottom:10px;max-width:360px;transition:opacity .15s}
  .hero-title em{font-style:normal;color:var(--brand-blue)}
  .hero-made{font-family:'Rajdhani',sans-serif;font-size:22px;font-weight:700;color:var(--brand-blue);margin-bottom:28px}
  .hero-btns{display:flex;gap:12px;align-items:center}
  .hero-btn-primary{background:var(--brand-blue);color:#fff;border:none;padding:11px 22px;border-radius:3px;font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;cursor:pointer;text-decoration:none;transition:background .2s}
  .hero-btn-primary:hover{background:#1558a0}
  .hero-btn-outline{background:transparent;color:#333;border:1.5px solid #aaa;padding:10px 20px;border-radius:3px;font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:600;cursor:pointer;text-decoration:none;transition:border-color .2s,color .2s}
  .hero-btn-outline:hover{border-color:var(--brand-blue);color:var(--brand-blue)}
  .hero-right{position:absolute;inset-inline-end:2%;top:50%;transform:translateY(-50%);width:56%;height:100%}
  .laptop-wrap{position:absolute;width:600px;height:410px;top:50%;left:50%;transform:translate(-50%,-50%);transition:transform .12s ease-out}
  .laptop-wrap img{width:100%;height:100%;object-fit:contain;transition:opacity .2s ease-out}
  .price-badge{position:absolute;right:60px;bottom:120px;width:160px;height:160px;border-radius:50%;background:var(--brand-blue);display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;font-family:'Rajdhani',sans-serif;font-size:16px;font-weight:600;transition:transform .12s ease-out;z-index:12;box-shadow:0 10px 36px rgba(26,111,196,0.4);line-height:1.2}
  .price-badge .price-val{font-size:34px;font-weight:700}
  .price-badge .price-cur{font-size:12px;letter-spacing:0.06em;opacity:0.8}
  .orb{position:absolute;border-radius:50%;transition:transform .1s ease-out;pointer-events:none}
  .orb1{width:28px;height:28px;top:22%;left:50%;background:var(--brand-blue)}
  .orb2{width:110px;height:110px;top:8%;right:8%;background:rgba(26,111,196,0.22)}
  .orb3{width:85px;height:85px;top:42%;left:30%;background:rgba(26,111,196,0.18)}
  .orb4{width:55px;height:55px;bottom:18%;left:22%;background:rgba(10,132,255,0.22)}
  .orb5{width:22px;height:22px;top:30%;right:16%;background:var(--brand-blue)}
  .orb6{width:40px;height:40px;bottom:25%;right:18%;background:rgba(26,111,196,0.25)}
  .hero-bullets{position:absolute;bottom:20px;inset-inline-start:var(--edge);display:flex;gap:6px;align-items:center;z-index:20}
  .hero-bullet{width:10px;height:10px;border-radius:50%;background:#c8d0dc;cursor:pointer;transition:background .2s,transform .2s;position:relative;border:none}
  .hero-bullet.active{background:var(--brand-blue);transform:scale(1.25)}
  .hero-bullet:hover .bullet-label{opacity:1;transform:translateX(-50%) translateY(-8px)}
  .bullet-label{position:absolute;bottom:100%;left:50%;transform:translateX(-50%) translateY(0);white-space:nowrap;background:#111;color:#fff;font-size:11px;padding:4px 8px;border-radius:3px;opacity:0;pointer-events:none;transition:opacity .2s,transform .2s;margin-bottom:6px}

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
  .slider-visual{flex:0 0 200px;display:flex;align-items:center;justify-content:center}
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
  .sidebar{width:200px;flex-shrink:0}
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
  .sortbar-select{border:1px solid #ccc;border-radius:2px;padding:5px 28px 5px 10px;font-family:'Exo 2',sans-serif;font-size:12px;color:#333;cursor:pointer;appearance:none;background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%231a6fc4'/%3E%3C/svg%3E") no-repeat right 8px center;transition:border-color .2s}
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

  /* ── PRODUCT GRID ── */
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
  .badge-purple{background:#7B2FBE;color:#fff}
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

  /* ── PAGE FOOTER ── */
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

  /* ── BREADCRUMB ── */
  .breadcrumb{padding:10px 32px;font-size:11.5px;color:#888;border-bottom:1px solid #f0f0f0;background:#fafafa;display:flex;align-items:center;gap:6px}
  .breadcrumb a{color:#888;text-decoration:none}
  .breadcrumb a:hover{color:var(--brand-blue)}
  .breadcrumb-sep{color:#ccc;font-size:10px}
  .breadcrumb span{color:#333;font-weight:600}

  /* ── RESPONSIVE ── */
  @media(max-width:960px){
    .page-hero-section{height:auto;min-height:420px}
    .hero-left{position:relative;inset-inline-start:auto;top:auto;transform:none;padding-block:32px 20px;padding-inline:var(--edge);text-align:center}
    .hero-right{position:relative;inset-inline-end:auto;top:auto;transform:none;width:100%;height:320px}
    .laptop-wrap{width:100%;max-width:480px;height:auto;aspect-ratio:600/410}
    .price-badge{right:20px;bottom:20px;width:120px;height:120px}
    .price-badge .price-val{font-size:26px}
    .hero-btns{justify-content:center}
    .hero-bullets{left:50%;transform:translateX(-50%)}
    .orb2{width:70px;height:70px}
    .orb3{width:55px;height:55px}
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
    .page-hero-section{min-height:auto}
    .hero-title{font-size:28px}
    .hero-made{font-size:18px}
    .hero-right{height:240px}
    .laptop-wrap{max-width:340px}
    .price-badge{width:90px;height:90px;font-size:12px}
    .price-badge .price-val{font-size:20px}
    .hero-btns{flex-direction:column;gap:8px}
    .slider-title{font-size:22px}
    .prod-grid{grid-template-columns:1fr}
    .sortbar{flex-direction:column;align-items:flex-start;gap:10px}
    .page-footer-top{grid-template-columns:1fr}
  }
  @media(max-width:480px){
    .hero-left{padding-block:24px 16px;padding-inline:var(--edge)}
    .hero-title{font-size:24px}
    .hero-right{height:200px}
    .price-badge{display:none}
    .page-footer{padding:28px 16px 16px}
    .products-hero{padding-block:32px;padding-inline:var(--edge)}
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
  <span>Laptops &amp; PCs</span>
</div>

<!-- HERO -->
<section class="page-hero-section" id="hero">
  <!-- wave background -->
  <svg class="wave-bg" viewBox="0 0 900 480" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
    <path d="M-80 300 Q200 100 500 280 T1000 200" stroke="#9bb8d8" stroke-width="2.5" fill="none"/>
    <path d="M-80 360 Q250 180 550 340 T1050 260" stroke="#9bb8d8" stroke-width="1.5" fill="none"/>
    <path d="M-80 420 Q300 260 600 400 T1100 310" stroke="#9bb8d8" stroke-width="1" fill="none"/>
  </svg>

  <!-- floating orbs (close to laptop area) -->
  <div class="orb orb1" data-depth="0.04"></div>
  <div class="orb orb2" data-depth="0.06"></div>
  <div class="orb orb3" data-depth="0.05"></div>
  <div class="orb orb4" data-depth="0.03"></div>
  <div class="orb orb5" data-depth="0.04"></div>
  <div class="orb orb6" data-depth="0.05"></div>

  <!-- left: text -->
  <div class="hero-left">
    <div class="hero-tag">ISO CITY · Laptops &amp; PCs 2025</div>
    <h1 data-split class="hero-title" id="slide-title">ISO Book <em>Edu Pro</em> Intel i5 12th Gen</h1>
    <div class="hero-made">Made in Jordan 🇯🇴</div>
    <div class="hero-btns">
      <a href="contact.php" class="hero-btn-primary">🛒 Where to Buy</a>
      <a href="#prod-grid" class="hero-btn-outline">View Details</a>
    </div>
  </div>

  <!-- right: laptop + price badge -->
  <div class="hero-right">
    <div class="laptop-wrap" id="laptop" data-depth="0.08">
      <img src="assets/lapp1112.png" alt="ISO City Laptop" style="width:100%;height:100%;object-fit:contain;">
    </div>
    <div class="price-badge" id="price" data-depth="0.12">
      <span class="price-cur">JD</span>
      <span class="price-val" id="price-val">399</span>
    </div>
  </div>

  <!-- bullet navigation -->
  <div class="hero-bullets" id="hero-bullets"></div>
</section>

<!-- FEATURED BANNER SLIDER -->


<!-- SUBCAT NAV -->
<div class="subcat-wrap">
  <div class="subcat-inner">
    <a href="javascript:void(0)" class="subcat-tab active" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">🎓</span> Edu Laptops <span class="subcat-count">7</span></a>
    <a href="javascript:void(0)" class="subcat-tab" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">💼</span> Business Laptops <span class="subcat-count">5</span></a>
    <a href="javascript:void(0)" class="subcat-tab" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">🎮</span> Gaming Laptops <span class="subcat-count">3</span></a>
    <a href="javascript:void(0)" class="subcat-tab" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">🖥️</span> Mini PCs <span class="subcat-count">4</span></a>
    <a href="javascript:void(0)" class="subcat-tab" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">🖱️</span> Desktop PCs <span class="subcat-count">3</span></a>
    <a href="javascript:void(0)" class="subcat-tab" onclick="this.parentElement.querySelector('.active')?.classList.remove('active');this.classList.add('active');"><span class="subcat-icon">⚡</span> Workstations <span class="subcat-count">2</span></a>
  </div>
</div>

<!-- MAIN LAYOUT -->
<div class="layout">
  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-section">
      <div class="sidebar-title">Type <a href="javascript:void(0)" class="sidebar-clear" onclick="this.closest('.sidebar-section').querySelectorAll('input[type=checkbox]').forEach(c=>c.checked=false)">Clear</a></div>
      <div class="filter-row"><input type="checkbox" id="f1" checked><label for="f1">Education Laptops <span class="filter-n">7</span></label></div>
      <div class="filter-row"><input type="checkbox" id="f2"><label for="f2">Business Laptops <span class="filter-n">5</span></label></div>
      <div class="filter-row"><input type="checkbox" id="f3"><label for="f3">Gaming Laptops <span class="filter-n">3</span></label></div>
      <div class="filter-row"><input type="checkbox" id="f4"><label for="f4">Mini PCs <span class="filter-n">4</span></label></div>
      <div class="filter-row"><input type="checkbox" id="f5"><label for="f5">Desktop PCs <span class="filter-n">3</span></label></div>
      <div class="filter-row"><input type="checkbox" id="f6"><label for="f6">Workstations <span class="filter-n">2</span></label></div>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-title">Processor</div>
      <div class="filter-row"><input type="checkbox" id="p1"><label for="p1">Intel Core i3 <span class="filter-n">4</span></label></div>
      <div class="filter-row"><input type="checkbox" id="p2" checked><label for="p2">Intel Core i5 <span class="filter-n">8</span></label></div>
      <div class="filter-row"><input type="checkbox" id="p3"><label for="p3">Intel Core i7 <span class="filter-n">5</span></label></div>
      <div class="filter-row"><input type="checkbox" id="p4"><label for="p4">Intel Core i9 <span class="filter-n">2</span></label></div>
      <div class="filter-row"><input type="checkbox" id="p5"><label for="p5">AMD Ryzen 5 <span class="filter-n">3</span></label></div>
      <div class="filter-row"><input type="checkbox" id="p6"><label for="p6">AMD Ryzen 7 <span class="filter-n">2</span></label></div>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-title">RAM</div>
      <div class="filter-row"><input type="checkbox" id="r1"><label for="r1">4 GB <span class="filter-n">3</span></label></div>
      <div class="filter-row"><input type="checkbox" id="r2" checked><label for="r2">8 GB <span class="filter-n">9</span></label></div>
      <div class="filter-row"><input type="checkbox" id="r3"><label for="r3">16 GB <span class="filter-n">6</span></label></div>
      <div class="filter-row"><input type="checkbox" id="r4"><label for="r4">32 GB <span class="filter-n">3</span></label></div>
      <div class="filter-row"><input type="checkbox" id="r5"><label for="r5">64 GB <span class="filter-n">1</span></label></div>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-title">Screen Size</div>
      <div class="filter-row"><input type="checkbox" id="s1"><label for="s1">13" – 14" <span class="filter-n">5</span></label></div>
      <div class="filter-row"><input type="checkbox" id="s2" checked><label for="s2">15" – 15.6" <span class="filter-n">8</span></label></div>
      <div class="filter-row"><input type="checkbox" id="s3"><label for="s3">16" – 17" <span class="filter-n">4</span></label></div>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-title">GPU</div>
      <div class="filter-row"><input type="checkbox" id="g1" checked><label for="g1">Integrated <span class="filter-n">10</span></label></div>
      <div class="filter-row"><input type="checkbox" id="g2"><label for="g2">NVIDIA RTX <span class="filter-n">5</span></label></div>
      <div class="filter-row"><input type="checkbox" id="g3"><label for="g3">AMD Radeon <span class="filter-n">3</span></label></div>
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
      <div class="sortbar-right"><strong>24</strong> products found</div>
    </div>
    <div class="active-filters">
      <div class="filter-tag">Education Laptops <button>×</button></div>
      <div class="filter-tag">Intel Core i5 <button>×</button></div>
      <div class="filter-tag">8 GB RAM <button>×</button></div>
      <div class="filter-tag">15" – 15.6" <button>×</button></div>
    </div>

    <div class="prod-grid" id="prod-grid">
      <!-- CARD 1: Education Laptop -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-green">Best Seller</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img">
            <svg viewBox="0 0 220 155" xmlns="http://www.w3.org/2000/svg" width="170" height="122">
              <defs>
                <linearGradient id="el_scr" x1="0" y1="0" x2="0.5" y2="1"><stop offset="0%" stop-color="#F0F4F8"/><stop offset="100%" stop-color="#D0DFF0"/></linearGradient>
                <linearGradient id="el_lid" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#D0D0D4"/><stop offset="100%" stop-color="#A8A8B0"/></linearGradient>
              </defs>
              <rect x="12" y="5" width="196" height="118" rx="8" fill="url(#el_lid)"/>
              <rect x="18" y="11" width="184" height="106" rx="4" fill="#111"/>
              <rect x="20" y="13" width="180" height="102" rx="2" fill="url(#el_scr)"/>
              <circle cx="110" cy="8.5" r="2.5" fill="#888"/>
              <path d="M4 126 Q4 130 8 130 L212 130 Q216 130 216 126 L216 122 Q216 119 212 119 L8 119 Q4 119 4 122 Z" fill="#A8A8B0"/>
              <rect x="4" y="126" width="212" height="18" rx="4" fill="#B8B8C0"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-LB156EDU-A</span><span class="card-series-tag">Edu Series</span></div>
          <div class="card-name">15.6" FHD Education Laptop | i5 12th Gen</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star">★</span>
            <span class="review-n">44 reviews</span>
          </div>
          <ul class="card-specs">
            <li>15.6" FHD IPS Anti-Glare (1920×1080)</li>
            <li>Intel Core i5-1235U · 8 GB DDR4 · 256 GB SSD</li>
            <li>Jordan National Curriculum Pre-loaded</li>
            <li>ISO AI Tutor · 12-Hour Battery Life</li>
          </ul>
        </div>
        <div class="card-footer">
          <a href="contact.php" class="btn-buy">🛒 Where to Buy</a>
          <a href="contact.php" class="btn-compare">⊕ Add to Compare</a>
        </div>
      </div>

      <!-- CARD 2: Business Laptop -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-blue">New 2025</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img">
            <svg viewBox="0 0 220 155" xmlns="http://www.w3.org/2000/svg" width="170" height="122">
              <defs>
                <linearGradient id="bl_scr" x1="0" y1="0" x2="0.5" y2="1"><stop offset="0%" stop-color="#DCEEFF"/><stop offset="100%" stop-color="#B0C8E8"/></linearGradient>
                <linearGradient id="bl_lid" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#2E2E32"/><stop offset="100%" stop-color="#1A1A1E"/></linearGradient>
              </defs>
              <rect x="12" y="5" width="196" height="118" rx="8" fill="url(#bl_lid)"/>
              <rect x="18" y="11" width="184" height="106" rx="4" fill="#0A0A0C"/>
              <rect x="20" y="13" width="180" height="102" rx="2" fill="url(#bl_scr)"/>
              <circle cx="110" cy="8.5" r="2.5" fill="#111"/>
              <path d="M4 126 Q4 130 8 130 L212 130 Q216 130 216 126 L216 122 Q216 119 212 119 L8 119 Q4 119 4 122 Z" fill="#1E1E22"/>
              <rect x="4" y="126" width="212" height="18" rx="4" fill="#1E1E22"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-LB140BIZ-X</span><span class="card-series-tag" style="background:#F0F4FF;color:#0057FF;">Business</span></div>
          <div class="card-name">14" Ultra-Slim Business Laptop | i7 13th Gen</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span>
            <span class="review-n">29 reviews</span>
          </div>
          <ul class="card-specs">
            <li>14" QHD IPS · 2560×1440 · 100% sRGB</li>
            <li>Intel Core i7-1360P · 16 GB LPDDR5 · 512 GB NVMe</li>
            <li>Thunderbolt 4 · Wi-Fi 6E · Fingerprint Reader</li>
            <li>MDM-Ready · Enterprise TPM 2.0 Security</li>
          </ul>
        </div>
        <div class="card-footer">
          <a href="contact.php" class="btn-buy">🛒 Where to Buy</a>
          <a href="contact.php" class="btn-compare">⊕ Add to Compare</a>
        </div>
      </div>

      <!-- CARD 3: Gaming Laptop -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-red">Gaming</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img" style="background:linear-gradient(145deg,#0A0A0F 0%,#12121A 100%);">
            <svg viewBox="0 0 240 162" xmlns="http://www.w3.org/2000/svg" width="185" height="126">
              <defs>
                <linearGradient id="gl_lid" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#1E1E22"/><stop offset="100%" stop-color="#0E0E12"/></linearGradient>
                <linearGradient id="gl_rgb" x1="0" y1="0" x2="1" y2="0"><stop offset="0%" stop-color="#FF3B6E"/><stop offset="50%" stop-color="#FF6B1A"/><stop offset="100%" stop-color="#0057FF"/></linearGradient>
              </defs>
              <rect x="10" y="4" width="220" height="128" rx="6" fill="url(#gl_lid)"/>
              <rect x="18" y="10" width="204" height="114" rx="3" fill="#0A0A0C"/>
              <rect x="10" y="130" width="220" height="2.5" rx="1" fill="url(#gl_rgb)" opacity="0.7"/>
              <circle cx="120" cy="7" r="2.8" fill="#0A0A0C"/>
              <path d="M2 136 Q2 141 6 141 L234 141 Q238 141 238 136 L238 132 Q238 128 234 128 L6 128 Q2 128 2 132 Z" fill="#111114"/>
              <rect x="2" y="136" width="236" height="20" rx="4" fill="#0E0E12"/>
              <rect x="2" y="154" width="236" height="2" rx="1" fill="url(#gl_rgb)" opacity="0.4"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-LB176GAM-R</span><span class="card-series-tag" style="background:#FFF0F0;color:#E74C3C;">Gaming</span></div>
          <div class="card-name">17.3" QHD Gaming Laptop | RTX 4060, 144Hz</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span>
            <span class="review-n">18 reviews</span>
          </div>
          <ul class="card-specs">
            <li>17.3" QHD 144Hz IPS · 100% DCI-P3</li>
            <li>Intel Core i7-13700H · 16 GB DDR5 · 1TB NVMe</li>
            <li>NVIDIA GeForce RTX 4060 8GB GDDR6</li>
            <li>Per-Key RGB · Dual-Fan Cooling · Wi-Fi 6E</li>
          </ul>
        </div>
        <div class="card-footer">
          <a href="contact.php" class="btn-buy">🛒 Where to Buy</a>
          <a href="contact.php" class="btn-compare">⊕ Add to Compare</a>
        </div>
      </div>

      <!-- CARD 4: Mini PC -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-dark">AI-Powered</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img">
            <svg viewBox="0 0 200 160" xmlns="http://www.w3.org/2000/svg" width="155" height="124">
              <defs>
                <linearGradient id="mp_body" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#2C2C2E"/><stop offset="100%" stop-color="#1C1C1E"/></linearGradient>
              </defs>
              <rect x="52" y="28" width="96" height="90" rx="10" fill="url(#mp_body)"/>
              <rect x="54" y="30" width="92" height="40" rx="8" fill="#333336"/>
              <rect x="54" y="74" width="92" height="42" rx="3" fill="#222224"/>
              <circle cx="100" cy="87" r="8" fill="#1A1A1C" stroke="#3A3A3C" stroke-width="1"/>
              <circle cx="100" cy="87" r="3" fill="#0057FF" opacity="0.8"/>
              <rect x="62" y="95" width="10" height="7" rx="1" fill="#111" stroke="#333" stroke-width="0.5"/>
              <rect x="74" y="95" width="10" height="7" rx="1" fill="#111" stroke="#333" stroke-width="0.5"/>
              <rect x="62" y="118" width="76" height="8" rx="4" fill="#1A1A1C"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-MPC-AI8-PRO</span><span class="card-series-tag" style="background:#F0F0FF;color:#5B2FFF;">Mini PC</span></div>
          <div class="card-name">ISO Mini PC Pro | AI Turbo, i7, 32 GB</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star">★</span>
            <span class="review-n">12 reviews</span>
          </div>
          <ul class="card-specs">
            <li>Intel Core i7-1360P · 32 GB LPDDR5</li>
            <li>1 TB NVMe SSD · Intel Iris Xe Graphics</li>
            <li>4x USB-A · 2x USB-C · HDMI · DP · 2.5GbE</li>
            <li>ISO AI Engine Chip · Fanless Option Available</li>
          </ul>
        </div>
        <div class="card-footer">
          <a href="contact.php" class="btn-buy">🛒 Where to Buy</a>
          <a href="contact.php" class="btn-compare">⊕ Add to Compare</a>
        </div>
      </div>

      <!-- CARD 5: All-in-One -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-yellow">School Kit</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img">
            <svg viewBox="0 0 200 165" xmlns="http://www.w3.org/2000/svg" width="155" height="128">
              <defs>
                <linearGradient id="aio_scr" x1="0" y1="0" x2="0.5" y2="1"><stop offset="0%" stop-color="#E8F4FF"/><stop offset="100%" stop-color="#C8D8F0"/></linearGradient>
                <linearGradient id="aio_body" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#D0D0D4"/><stop offset="100%" stop-color="#A8A8B0"/></linearGradient>
              </defs>
              <rect x="18" y="8" width="164" height="116" rx="10" fill="url(#aio_body)"/>
              <rect x="24" y="14" width="152" height="104" rx="5" fill="#111"/>
              <rect x="26" y="16" width="148" height="100" rx="3" fill="url(#aio_scr)"/>
              <circle cx="100" cy="11" r="3" fill="#888"/>
              <rect x="90" y="124" width="20" height="18" rx="4" fill="#C0C0C4"/>
              <rect x="60" y="140" width="80" height="10" rx="5" fill="#C0C0C4"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-AIO215EDU-S</span><span class="card-series-tag">Edu Series</span></div>
          <div class="card-name">21.5" All-in-One Education PC | FHD Touch</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span>
            <span class="review-n">36 reviews</span>
          </div>
          <ul class="card-specs">
            <li>21.5" FHD IPS Touchscreen (1920×1080)</li>
            <li>Intel Core i5-1235U · 8 GB RAM · 512 GB SSD</li>
            <li>Pre-loaded Jordan Curriculum + ISO AI Tutor</li>
            <li>Built-in Webcam · Wi-Fi 6 · Keyboard &amp; Mouse Included</li>
          </ul>
        </div>
        <div class="card-footer">
          <a href="contact.php" class="btn-buy">🛒 Where to Buy</a>
          <a href="contact.php" class="btn-compare">⊕ Add to Compare</a>
        </div>
      </div>

      <!-- CARD 6: Workstation -->
      <div class="prod-card">
        <div class="card-top">
          <div class="card-badge badge-purple">Workstation</div>
          <div class="card-actions"><button class="card-act">♡</button><button class="card-act">⊕</button></div>
          <div class="card-img" style="background:linear-gradient(145deg,#F4F0FF 0%,#EDE8FF 100%);">
            <svg viewBox="0 0 200 165" xmlns="http://www.w3.org/2000/svg" width="155" height="128">
              <defs>
                <linearGradient id="ws_body" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#1E1E22"/><stop offset="100%" stop-color="#0E0E12"/></linearGradient>
                <linearGradient id="ws_rgb" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#7B2FBE"/><stop offset="100%" stop-color="#0057FF"/></linearGradient>
              </defs>
              <rect x="48" y="10" width="90" height="148" rx="8" fill="url(#ws_body)"/>
              <rect x="96" y="20" width="4" height="118" rx="2" fill="url(#ws_rgb)" opacity="0.6"/>
              <rect x="100" y="12" width="36" height="144" rx="3" fill="#111114"/>
              <circle cx="118" cy="28" r="7" fill="#1A1A1C" stroke="#333" stroke-width="0.8"/>
              <circle cx="118" cy="28" r="2.5" fill="#7B2FBE" opacity="0.9"/>
              <rect x="108" y="52" width="20" height="6" rx="1" fill="#111" stroke="#333" stroke-width="0.4"/>
              <rect x="108" y="60" width="20" height="6" rx="1" fill="#111" stroke="#333" stroke-width="0.4"/>
            </svg>
          </div>
        </div>
        <div class="card-body">
          <div class="card-meta"><span class="card-model">ISO-WS-PRO-X9</span><span class="card-series-tag" style="background:#F4F0FF;color:#7B2FBE;">Workstation</span></div>
          <div class="card-name">ISO WorkStation Pro X9 | i9, RTX 4080, 64 GB</div>
          <div class="card-stars">
            <span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star on">★</span><span class="star">★</span>
            <span class="review-n">7 reviews</span>
          </div>
          <ul class="card-specs">
            <li>Intel Core i9-13900K · 64 GB DDR5-5600</li>
            <li>NVIDIA RTX 4080 16 GB · 4 TB NVMe RAID</li>
            <li>1200W 80+ Platinum PSU · Liquid Cooling</li>
            <li>ISO AI Accelerator Card · ECC Memory Option</li>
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
      <button class="pgbtn">6</button>
      <button class="pgbtn arrow">›</button>
    </div>
  </div><!-- /products -->
</div><!-- /layout -->

<?php include 'includes/footer.php'; ?>

<!-- HERO PARALLAX + SLIDER SCRIPT -->
<script>
(function(){
  const slides = [
    { title: "ISO Book Edu Pro\nIntel i5 12th Gen",    price: "399", label: "Edu Laptop",   img: "assets/lapp1112.png" },
    { title: "ISO Ultra-Slim 14\"\nIntel i7 13th Gen", price: "699", label: "Business",     img: "assets/lap1.jpg" },
    { title: "ISO Gaming 17.3\"\nRTX 4060 · 144Hz",   price: "899", label: "Gaming",       img: "assets/lap2.jpg" },
    { title: "ISO Mini PC Pro\ni7 · AI Turbo · 32 GB", price: "549", label: "Mini PC",      img: "assets/mini_pcs.webp" },
    { title: "ISO All-in-One 21.5\"\nFHD Touchscreen", price: "479", label: "All-in-One",   img: "assets/mon1.jpg" },
    { title: "ISO WorkStation X9\ni9 · RTX 4080",      price: "1,299", label: "Workstation", img: "assets/cpu.jpg" }
  ];

  let current = 0;
  const bulletsEl = document.getElementById('hero-bullets');
  const titleEl   = document.getElementById('slide-title');
  const priceEl   = document.getElementById('price-val');
  const heroImg   = document.querySelector('#laptop img');

  slides.forEach(function(s, i) {
    var b = document.createElement('button');
    b.className = 'hero-bullet' + (i === 0 ? ' active' : '');
    b.setAttribute('aria-label', s.label);
    var lbl = document.createElement('span');
    lbl.className = 'bullet-label';
    lbl.textContent = s.label;
    b.appendChild(lbl);
    b.addEventListener('click', function() { goTo(i); });
    bulletsEl.appendChild(b);
  });

  function goTo(i) {
    current = i;
    var all = bulletsEl.querySelectorAll('.hero-bullet');
    all.forEach(function(b, idx) { b.classList.toggle('active', idx === i); });
    titleEl.style.opacity = '0';
    heroImg.style.opacity = '0';
    setTimeout(function() {
      titleEl.innerHTML = slides[i].title.replace('\n', ' <em>') + '</em>';
      priceEl.textContent = slides[i].price;
      heroImg.src = slides[i].img;
      titleEl.style.opacity = '1';
      heroImg.style.opacity = '1';
    }, 160);
  }

  setInterval(function() { goTo((current + 1) % slides.length); }, 4200);

  /* ── Parallax on mousemove ── */
  var hero   = document.getElementById('hero');
  var laptop = document.getElementById('laptop');
  var price  = document.getElementById('price');
  var orbs   = document.querySelectorAll('.orb');

  hero.addEventListener('mousemove', function(e) {
    var r  = hero.getBoundingClientRect();
    var cx = (e.clientX - r.left - r.width  / 2) / r.width;
    var cy = (e.clientY - r.top  - r.height / 2) / r.height;

    var ld = parseFloat(laptop.dataset.depth);
    laptop.style.transform = 'translate(calc(-50% + ' + (cx * ld * 220) + 'px), calc(-52% + ' + (cy * ld * 120) + 'px))';

    var pd = parseFloat(price.dataset.depth);
    price.style.transform = 'translate(' + (cx * pd * 220) + 'px, ' + (cy * pd * 120) + 'px)';

    orbs.forEach(function(o) {
      var d = parseFloat(o.dataset.depth);
      o.style.transform = 'translate(' + (cx * d * 220) + 'px, ' + (cy * d * 120) + 'px)';
    });
  });

  hero.addEventListener('mouseleave', function() {
    laptop.style.transform = 'translate(-50%, -52%)';
    price.style.transform  = '';
    orbs.forEach(function(o) { o.style.transform = ''; });
  });
})();
</script>
