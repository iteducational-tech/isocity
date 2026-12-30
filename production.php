<?php
$page_title = 'Production Line — ISO CITY Education & Technology';
$active_page = 'production';
$extra_css = <<<'CSS'
<style>
  .prod-line-intro{background:#fff}
  .prod-line-intro .two-col{align-items:center}
  .prod-line-img{width:100%;border-radius:8px;overflow:hidden;background:#eef3fc;min-height:280px;display:flex;align-items:center;justify-content:center}
  .prod-line-img img{width:100%;height:100%;object-fit:cover}
  .prod-line-img .fallback{font-size:100px;opacity:0.15}
  .process-flow{display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-top:32px}
  .process-step{text-align:center;padding:28px 16px;background:#fff;border:1px solid #e8e8e8;border-radius:8px;position:relative;transition:box-shadow .25s,transform .2s}
  .process-step:hover{box-shadow:0 6px 28px rgba(26,111,196,0.1);transform:translateY(-3px)}
  .step-num{width:32px;height:32px;border-radius:50%;background:var(--brand-blue);color:#fff;font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:700;display:flex;align-items:center;justify-content:center;margin:0 auto 12px}
  .process-step h4{font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:700;color:#111;text-transform:uppercase;margin-bottom:6px;letter-spacing:0.03em}
  .process-step p{font-size:11.5px;color:#666;line-height:1.5}
  .process-step::after{content:'→';position:absolute;right:-14px;top:50%;transform:translateY(-50%);color:#ccc;font-size:18px;font-weight:700}
  .process-step:last-child::after{display:none}
  .line-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:32px}
  .line-card{background:#fff;border:1px solid #e8e8e8;border-radius:8px;overflow:hidden;transition:box-shadow .25s,transform .2s}
  .line-card:hover{box-shadow:0 6px 28px rgba(26,111,196,0.1);transform:translateY(-3px)}
  .line-card-header{background:linear-gradient(135deg,#0d1b3e,#1a3a6e);padding:24px;color:#fff;text-align:center}
  .line-card-header .line-icon{font-size:40px;margin-bottom:8px}
  .line-card-header h3{font-family:'Rajdhani',sans-serif;font-size:16px;font-weight:700;text-transform:uppercase;letter-spacing:0.04em}
  .line-card-body{padding:20px}
  .line-card-body ul{list-style:none}
  .line-card-body ul li{font-size:12.5px;color:#555;padding:6px 0;border-bottom:1px solid #f5f5f5;padding-inline-start:16px;position:relative}
  .line-card-body ul li::before{content:'•';position:absolute;left:0;color:var(--brand-blue);font-weight:700}
  .cert-row{display:flex;justify-content:center;gap:24px;flex-wrap:wrap;margin-top:32px}
  .cert-badge{padding:16px 28px;background:#fff;border:1px solid #e8e8e8;border-radius:6px;display:flex;align-items:center;gap:12px;transition:border-color .2s}
  .cert-badge:hover{border-color:var(--brand-blue)}
  .cert-badge-icon{font-size:28px}
  .cert-badge-text{font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;color:#111;text-transform:uppercase;letter-spacing:0.04em}
  .cert-badge-sub{font-size:11px;color:#888;font-weight:400;text-transform:none;letter-spacing:0}
  @media(max-width:768px){
    .process-flow{grid-template-columns:repeat(2,1fr)}
    .process-step::after{display:none}
    .line-grid{grid-template-columns:1fr}
  }
  @media(max-width:480px){
    .process-flow{grid-template-columns:1fr}
  }
</style>
CSS;
include 'includes/header.php';
?>

<div class="breadcrumb-bar">
  <a href="index.php">Home</a>
  <span class="sep">›</span>
  <span class="current">Production Line</span>
</div>

<section class="page-hero-dark">
  <h1 data-split>Production <span>Line</span></h1>
  <p>Inside ISO CITY's state-of-the-art manufacturing facilities in Amman, Jordan — where world-class technology is born.</p>
</section>

<!-- INTRO -->
<section class="prod-line-intro">
  <div class="container">
    <div class="two-col">
      <div class="two-col-text">
        <h2 data-split>Jordan's First <span>Tech Factory</span></h2>
        <p>ISO CITY operates a cutting-edge manufacturing hub in Amman, equipped with automated SMT (Surface Mount Technology) lines, precision assembly stations, and rigorous quality control systems.</p>
        <p>Our facility is capable of producing 10,000+ devices per month — including tablets, laptops, mini PCs, AIO machines, monitors, and interactive screens — all under one roof.</p>
        <p>Every device that leaves our production line is tested, certified, and ready for deployment across the MENA region.</p>
      </div>
      <div class="prod-line-img">
        <img src="assets/photos/production-line-2.webp" alt="ISO CITY Factory" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
        <div class="fallback" style="display:none">🏭</div>
      </div>
    </div>
  </div>
</section>

<!-- PROCESS FLOW -->
<section style="background:#f8f9fc;">
  <div class="container">
    <div class="sec-heading">
      <h2 data-split>Manufacturing <span>Process</span></h2>
      <p>From components to finished devices — our 5-stage production pipeline.</p>
    </div>
    <div class="process-flow reveal">
      <div class="process-step">
        <div class="step-num">1</div>
        <h4>Component Sourcing</h4>
        <p>Premium components from Intel, Qualcomm, Samsung &amp; global suppliers.</p>
      </div>
      <div class="process-step">
        <div class="step-num">2</div>
        <h4>SMT Assembly</h4>
        <p>Automated PCB assembly with high-precision surface mount technology.</p>
      </div>
      <div class="process-step">
        <div class="step-num">3</div>
        <h4>Device Assembly</h4>
        <p>Precision mechanical assembly, screen fitting, and OS installation.</p>
      </div>
      <div class="process-step">
        <div class="step-num">4</div>
        <h4>Quality Testing</h4>
        <p>100% device testing — burn-in, display, battery, connectivity checks.</p>
      </div>
      <div class="process-step">
        <div class="step-num">5</div>
        <h4>Packaging &amp; Shipping</h4>
        <p>Custom branded packaging and logistics to 22+ MENA countries.</p>
      </div>
    </div>
  </div>
</section>

<!-- PRODUCTION LINES -->
<section style="background:#fff;">
  <div class="container">
    <div class="sec-heading">
      <h2 data-split>Our Production <span>Lines</span></h2>
      <p>Dedicated manufacturing lines for each product category.</p>
    </div>
    <div class="line-grid reveal">
      <div class="line-card">
        <div class="line-card-header">
          <div class="line-icon">📱</div>
          <h3>Tablet Line</h3>
        </div>
        <div class="line-card-body">
          <ul>
            <li>SP110T, SP119T models</li>
            <li>LCD bonding &amp; touch calibration</li>
            <li>Battery cell integration</li>
            <li>OS flashing &amp; curriculum loading</li>
            <li>Drop &amp; water resistance testing</li>
          </ul>
        </div>
      </div>
      <div class="line-card">
        <div class="line-card-header">
          <div class="line-icon">💻</div>
          <h3>Laptop &amp; PC Line</h3>
        </div>
        <div class="line-card-body">
          <ul>
            <li>Education &amp; Business laptops</li>
            <li>Mini PCs (i5/N100/N150)</li>
            <li>AIO Machine assembly</li>
            <li>Thermal testing &amp; validation</li>
            <li>Keyboard &amp; trackpad integration</li>
          </ul>
        </div>
      </div>
      <div class="line-card">
        <div class="line-card-header">
          <div class="line-icon">🖥️</div>
          <h3>Display Line</h3>
        </div>
        <div class="line-card-body">
          <ul>
            <li>Interactive screens (75" / 86")</li>
            <li>Monitors (24" / 27" / 32")</li>
            <li>Panel calibration &amp; color accuracy</li>
            <li>Touch digitizer integration</li>
            <li>Trolley &amp; mount assembly</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CAPACITY STATS -->
<section style="background:#f8f9fc;">
  <div class="container">
    <div class="sec-heading">
      <h2 data-split>Production <span>Capacity</span></h2>
      <p>Our manufacturing numbers tell the story.</p>
    </div>
    <div class="stats-row reveal">
      <div class="stat-card">
        <div class="stat-num">10K+</div>
        <div class="stat-label">Devices / Month</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">3</div>
        <div class="stat-label">Production Lines</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">99.5%</div>
        <div class="stat-label">QC Pass Rate</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">24/7</div>
        <div class="stat-label">Operations</div>
      </div>
    </div>
  </div>
</section>

<!-- CERTIFICATIONS -->
<section style="background:#fff;">
  <div class="container">
    <div class="sec-heading">
      <h2 data-split>Certifications &amp; <span>Standards</span></h2>
      <p>Every product meets international quality and safety standards.</p>
    </div>
    <div class="cert-row reveal">
      <div class="cert-badge">
        <div class="cert-badge-icon">🏅</div>
        <div>
          <div class="cert-badge-text">ISO 9001</div>
          <div class="cert-badge-sub">Quality Management</div>
        </div>
      </div>
      <div class="cert-badge">
        <div class="cert-badge-icon">🛡️</div>
        <div>
          <div class="cert-badge-text">ISO 14001</div>
          <div class="cert-badge-sub">Environmental</div>
        </div>
      </div>
      <div class="cert-badge">
        <div class="cert-badge-icon">⚡</div>
        <div>
          <div class="cert-badge-text">CE / FCC</div>
          <div class="cert-badge-sub">Safety Compliance</div>
        </div>
      </div>
      <div class="cert-badge">
        <div class="cert-badge-icon">🌾</div>
        <div>
          <div class="cert-badge-text">RoHS</div>
          <div class="cert-badge-sub">Hazardous Substances</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <h2 data-split>Schedule a <span>Factory Tour</span></h2>
  <p>See our production capabilities firsthand. We welcome partners, distributors, and government delegations.</p>
  <a href="contact.php" class="btn-primary">Book a Visit &rarr;</a>
</section>

<script>
(function(){
  var els=document.querySelectorAll('.reveal');
  var obs=new IntersectionObserver(function(entries){entries.forEach(function(e){if(e.isIntersecting){e.target.classList.add('visible');obs.unobserve(e.target);}});},{threshold:0.15});
  els.forEach(function(el){obs.observe(el);});
})();
</script>

<?php include 'includes/footer.php'; ?>
