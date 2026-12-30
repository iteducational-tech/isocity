<?php
$page_title = 'ISO College — ISO CITY Education & Technology';
$active_page = 'college';
$extra_css = <<<'CSS'
<style>
  .college-intro{background:#fff}
  .college-intro .two-col{align-items:center}
  .college-img{width:100%;border-radius:8px;overflow:hidden;background:linear-gradient(135deg,#0d1b3e,#1a3a6e);min-height:280px;display:flex;align-items:center;justify-content:center}
  .college-img .fallback{font-size:80px;opacity:0.3;color:#fff}
  .program-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:32px}
  .program{background:#fff;border:1px solid #e8e8e8;border-radius:8px;overflow:hidden;transition:box-shadow .25s,transform .2s}
  .program:hover{box-shadow:0 6px 28px rgba(26,111,196,0.1);transform:translateY(-3px)}
  .program-header{padding:24px;background:linear-gradient(135deg,#eef3fc,#f5f8ff);border-bottom:1px solid #e8e8e8;text-align:center}
  .program-icon{font-size:40px;margin-bottom:8px}
  .program h3{font-family:'Rajdhani',sans-serif;font-size:16px;font-weight:700;color:#111;text-transform:uppercase;letter-spacing:0.03em}
  .program-duration{font-size:11px;color:var(--brand-blue);font-weight:600;margin-top:4px}
  .program-body{padding:20px}
  .program-body p{font-size:13px;color:#555;line-height:1.6;margin-bottom:12px}
  .program-body ul{list-style:none;margin-bottom:16px}
  .program-body ul li{font-size:12px;color:#555;padding:4px 0;padding-inline-start:16px;position:relative;border-bottom:1px solid #f5f5f5}
  .program-body ul li::before{content:'▸';position:absolute;left:0;color:var(--brand-blue)}
  .program-btn{display:block;text-align:center;background:var(--brand-blue);color:#fff;padding:9px;font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;text-decoration:none;border-radius:3px;transition:background .2s;margin:0 20px 20px}
  .program-btn:hover{background:#1558a0}
  .benefits-strip{background:linear-gradient(135deg,#0d1b3e,#1a3a6e);padding:56px 40px}
  .benefits-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
  .benefit{text-align:center;padding:24px 16px}
  .benefit-icon{font-size:36px;margin-bottom:10px}
  .benefit h4{font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:700;color:#fff;text-transform:uppercase;margin-bottom:6px}
  .benefit p{font-size:12px;color:rgba(255,255,255,0.55);line-height:1.5}
  .admission-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:32px}
  .adm-step{text-align:center;padding:28px 16px;background:#f8f9fc;border-radius:8px;border:1px solid #edf0f7}
  .adm-step-num{width:36px;height:36px;border-radius:50%;background:var(--brand-blue);color:#fff;font-family:'Rajdhani',sans-serif;font-size:16px;font-weight:700;display:flex;align-items:center;justify-content:center;margin:0 auto 12px}
  .adm-step h4{font-family:'Rajdhani',sans-serif;font-size:14px;font-weight:700;color:#111;text-transform:uppercase;margin-bottom:6px}
  .adm-step p{font-size:12px;color:#666;line-height:1.5}
  @media(max-width:768px){
    .program-grid{grid-template-columns:1fr}
    .benefits-grid{grid-template-columns:repeat(2,1fr)}
    .admission-steps{grid-template-columns:repeat(2,1fr)}
    .benefits-strip{padding:40px 20px}
  }
  @media(max-width:480px){
    .benefits-grid{grid-template-columns:1fr}
    .admission-steps{grid-template-columns:1fr}
  }
</style>
CSS;
include 'includes/header.php';
?>

<div class="breadcrumb-bar">
  <a href="index.php">Home</a>
  <span class="sep">›</span>
  <span class="current">College</span>
</div>

<section class="page-hero-dark">
  <h1 data-split>ISO <span>College</span></h1>
  <p>Jordan's premier vocational technology training center — building the next generation of tech professionals.</p>
</section>

<!-- INTRO -->
<section class="college-intro">
  <div class="container">
    <div class="two-col">
      <div class="two-col-text">
        <h2 data-split>Learn. Build. <span>Innovate.</span></h2>
        <p>ISO College is ISO CITY's dedicated training and education center, offering hands-on vocational programs in technology manufacturing, AI, programming, and electronics.</p>
        <p>Founded in 2025, ISO College provides practical, job-ready skills training aligned with industry demands — preparing students for careers in Jordan's growing technology sector.</p>
        <p>Our programs combine classroom learning with real-world experience on ISO CITY's production floor, giving students unmatched exposure to modern manufacturing processes.</p>
      </div>
      <div class="college-img">
        <div class="fallback">🎓</div>
      </div>
    </div>
  </div>
</section>

<!-- PROGRAMS -->
<section style="background:#f8f9fc;">
  <div class="container">
    <div class="sec-heading">
      <h2 data-split>Training <span>Programs</span></h2>
      <p>Hands-on programs designed for real-world technology careers.</p>
    </div>
    <div class="program-grid reveal">
      <div class="program">
        <div class="program-header">
          <div class="program-icon">🔧</div>
          <h3>Electronics &amp; Assembly</h3>
          <div class="program-duration">6 Months • Full-Time</div>
        </div>
        <div class="program-body">
          <p>Learn PCB assembly, soldering, component testing, and device manufacturing on ISO CITY's production line.</p>
          <ul>
            <li>SMT assembly techniques</li>
            <li>Quality control &amp; testing</li>
            <li>Device troubleshooting</li>
            <li>Factory floor experience</li>
          </ul>
        </div>
        <a href="contact.php" class="program-btn">Apply Now</a>
      </div>
      <div class="program">
        <div class="program-header">
          <div class="program-icon">💻</div>
          <h3>Software Development</h3>
          <div class="program-duration">9 Months • Full-Time</div>
        </div>
        <div class="program-body">
          <p>Master web development, mobile apps, and AI fundamentals with hands-on projects using ISO CITY platforms.</p>
          <ul>
            <li>Web &amp; mobile development</li>
            <li>Python &amp; AI fundamentals</li>
            <li>Database management</li>
            <li>Industry capstone project</li>
          </ul>
        </div>
        <a href="contact.php" class="program-btn">Apply Now</a>
      </div>
      <div class="program">
        <div class="program-header">
          <div class="program-icon">🤖</div>
          <h3>AI &amp; IoT Engineering</h3>
          <div class="program-duration">12 Months • Full-Time</div>
        </div>
        <div class="program-body">
          <p>Advanced training in AI, machine learning, IoT systems, and edge computing — with hands-on lab work.</p>
          <ul>
            <li>Machine learning with Python</li>
            <li>IoT sensor networks</li>
            <li>Arabic NLP fundamentals</li>
            <li>Smart systems capstone</li>
          </ul>
        </div>
        <a href="contact.php" class="program-btn">Apply Now</a>
      </div>
    </div>
  </div>
</section>

<!-- BENEFITS STRIP -->
<div class="benefits-strip">
  <div class="container">
    <div class="sec-heading" style="margin-bottom:32px;">
      <h2 data-split style="color:#fff;">Why ISO <span>College</span>?</h2>
    </div>
    <div class="benefits-grid reveal">
      <div class="benefit">
        <div class="benefit-icon">🏭</div>
        <h4>Factory Access</h4>
        <p>Learn on a real production floor, not just in a classroom.</p>
      </div>
      <div class="benefit">
        <div class="benefit-icon">💼</div>
        <h4>Job Placement</h4>
        <p>85%+ of graduates are placed within 3 months of completion.</p>
      </div>
      <div class="benefit">
        <div class="benefit-icon">📜</div>
        <h4>Certified</h4>
        <p>Industry-recognized certificates from ISO CITY and partners.</p>
      </div>
      <div class="benefit">
        <div class="benefit-icon">🌍</div>
        <h4>MENA Network</h4>
        <p>Connect with employers across Jordan and the MENA region.</p>
      </div>
    </div>
  </div>
</div>

<!-- STATS -->
<section style="background:#fff;">
  <div class="container">
    <div class="stats-row reveal">
      <div class="stat-card">
        <div class="stat-num">5</div>
        <div class="stat-label">Students Enrolled</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">85%</div>
        <div class="stat-label">Job Placement Rate</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">3</div>
        <div class="stat-label">Programs Offered</div>
      </div>
      <div class="stat-card">
        <div class="stat-num">15+</div>
        <div class="stat-label">Industry Partners</div>
      </div>
    </div>
  </div>
</section>

<!-- ADMISSION STEPS -->
<section style="background:#f8f9fc;">
  <div class="container">
    <div class="sec-heading">
      <h2 data-split>Admission <span>Process</span></h2>
      <p>Getting started is simple.</p>
    </div>
    <div class="admission-steps reveal">
      <div class="adm-step">
        <div class="adm-step-num">1</div>
        <h4>Apply Online</h4>
        <p>Fill out our application form with your details and preferred program.</p>
      </div>
      <div class="adm-step">
        <div class="adm-step-num">2</div>
        <h4>Assessment</h4>
        <p>Complete a brief aptitude test and interview with our admissions team.</p>
      </div>
      <div class="adm-step">
        <div class="adm-step-num">3</div>
        <h4>Enrollment</h4>
        <p>Receive your acceptance and complete the enrollment process.</p>
      </div>
      <div class="adm-step">
        <div class="adm-step-num">4</div>
        <h4>Start Learning</h4>
        <p>Begin your program with hands-on training from day one.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <h2 data-split>Start Your <span>Tech Career</span></h2>
  <p>Applications are open for the next intake. Take the first step toward a career in technology.</p>
  <a href="contact.php" class="btn-primary">Apply Now &rarr;</a>
</section>

<script>
(function(){
  var els=document.querySelectorAll('.reveal');
  var obs=new IntersectionObserver(function(entries){entries.forEach(function(e){if(e.isIntersecting){e.target.classList.add('visible');obs.unobserve(e.target);}});},{threshold:0.15});
  els.forEach(function(el){obs.observe(el);});
})();
</script>

<?php include 'includes/footer.php'; ?>
