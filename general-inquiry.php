<?php
require_once __DIR__ . '/app/helpers/i18n.php';
require_once __DIR__ . '/app/helpers/forms.php';

/* ── the inquiry form: validate, store, then Post/Redirect/Get so a refresh
      can never send the same message twice ── */
$form = processMessageForm('general-inquiry', 'inquiry_subject');
if ($form['saved_id'] || $form['spam']) {
    header('Location: general-inquiry.php?sent=' . ($form['saved_id'] ?: 'ok') . '#inquiry-form', true, 303);
    exit;
}
$sent     = isset($_GET['sent']);
$sent_ref = ($sent && ctype_digit((string)$_GET['sent']) && (int)$_GET['sent'] > 0)
    ? formReference('MSG', (int)$_GET['sent'])
    : '';
$v      = $form['values'];
$errors = $form['errors'];
$bad = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? ' has-error' : '';
};

$page_title = t('inquiry.page_title');
$page_description = t('inquiry.meta_description');
$active_page = 'contact';
$extra_css = <<<'CSS'
<style>
.gi-hero{position:relative;background:linear-gradient(135deg,#0a1020 0%,#1a2a4e 50%,#0e1d3a 100%);overflow:hidden;padding:100px 0 60px}
.gi-hero::before{content:'';position:absolute;top:-200px;right:-100px;width:600px;height:600px;background:radial-gradient(circle,rgba(59,130,246,0.08) 0%,transparent 70%);pointer-events:none}
.gi-container{position:relative;z-index:2}
.gi-pill{display:inline-flex;align-items:center;gap:8px;background:rgba(59,130,246,0.1);border:1px solid rgba(59,130,246,0.2);border-radius:100px;padding:6px 20px;font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:#60a5fa;margin-bottom:28px}
.gi-pill-dot{width:6px;height:6px;border-radius:50%;background:#3b82f6;box-shadow:0 0 10px #3b82f6;animation:giblink 2s infinite}
@keyframes giblink{0%,100%{opacity:1}50%{opacity:.3}}
.gi-hero h1{font-family:'Rajdhani',sans-serif;font-size:48px;font-weight:700;color:#fff;line-height:1.1;margin-bottom:16px}
.gi-hero h1 em{font-style:normal;background:linear-gradient(135deg,#3b82f6,#6366f1);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.gi-hero p{font-family:'Exo 2',sans-serif;font-size:15px;color:rgba(255,255,255,0.45);line-height:1.85;max-width:560px}
.gi-hero-copy{margin-inline:auto}

.gi-main{padding:80px 0;background:#f7f8fa}
.gi-grid{display:grid;grid-template-columns:1fr 1.4fr;gap:40px;align-items:start}

.gi-info-card{display:flex;gap:18px;padding:22px 24px;background:#fff;border-radius:14px;border:1px solid #eaecf0;margin-bottom:14px;align-items:center;transition:all .3s;position:relative;overflow:hidden}
.gi-info-card::after{content:'';position:absolute;inset-inline-start:0;top:0;bottom:0;width:3px;background:#3b82f6;opacity:0;transition:opacity .3s}
.gi-info-card:hover{box-shadow:0 8px 28px rgba(0,0,0,0.06);transform:translateY(-2px)}
.gi-info-card:hover::after{opacity:1}
.gi-ic-icon{width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,rgba(59,130,246,0.1),rgba(99,102,241,0.06));display:flex;align-items:center;justify-content:center;flex-shrink:0}
.gi-ic-icon svg{width:22px;height:22px;stroke:#3b82f6;stroke-width:1.8;fill:none}
.gi-ic-text h4{font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;color:#0a0f1c;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:3px}
.gi-ic-text p,.gi-ic-text a{font-family:'Exo 2',sans-serif;font-size:13px;color:#555;line-height:1.5;text-decoration:none}
.gi-ic-text a:hover{color:#3b82f6}

.gi-expect{background:#fff;border:1px solid #eaecf0;border-radius:14px;padding:28px;margin-top:20px}
.gi-expect h4{font-family:'Rajdhani',sans-serif;font-size:16px;font-weight:700;color:#0a0f1c;margin-bottom:14px;text-transform:uppercase;letter-spacing:0.04em}
.gi-expect ul{list-style:none;padding:0;margin:0}
.gi-expect li{font-family:'Exo 2',sans-serif;font-size:13px;color:#555;padding:8px 0;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:10px}
.gi-expect li:last-child{border-bottom:none}
.gi-expect li svg{width:16px;height:16px;stroke:#3b82f6;stroke-width:2;fill:none;flex-shrink:0}

.gi-form-card{background:#fff;border:1px solid #eaecf0;border-radius:16px;padding:42px;box-shadow:0 4px 24px rgba(0,0,0,0.04);position:relative;overflow:hidden;scroll-margin-top:96px}
.gi-form-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#3b82f6,#6366f1)}
.gi-form-card h3{font-family:'Rajdhani',sans-serif;font-size:22px;font-weight:700;color:#0a0f1c;text-transform:uppercase;margin-bottom:4px}
.gi-form-card>p{font-family:'Exo 2',sans-serif;font-size:13px;color:#888;margin-bottom:28px}
.gi-form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.gi-fg{display:flex;flex-direction:column;margin-bottom:16px;min-width:0}
.gi-fl{font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:#444;margin-bottom:6px}
.gi-fl small{font-family:'Exo 2',sans-serif;font-size:10.5px;font-weight:500;text-transform:none;letter-spacing:0;color:#9aa3b2}
.gi-fi,.gi-fta,.gi-fs{border:1px solid #e0e3e8;border-radius:10px;padding:12px 16px;font-family:'Exo 2',sans-serif;font-size:13px;color:#333;background-color:#fafbfc;outline:none;transition:border-color .2s,box-shadow .2s;width:100%}
.gi-fi:focus,.gi-fta:focus,.gi-fs:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,0.1)}
.gi-fta{resize:vertical;min-height:120px}
.gi-fs{appearance:none;-webkit-appearance:none;cursor:pointer;padding-inline-end:38px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23999' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 16px center}
[dir="rtl"] .gi-fs{background-position:left 16px center}
.gi-fg.has-error .gi-fi,.gi-fg.has-error .gi-fta,.gi-fg.has-error .gi-fs{border-color:#ef4444;background-color:#fff8f8}
.gi-consent{font-family:'Exo 2',sans-serif;font-size:12px;color:#8a93a3;line-height:1.7;margin:4px 0 6px}
.gi-consent a{color:#2563eb}
.gi-submit{width:100%;padding:14px;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;font-family:'Rajdhani',sans-serif;font-weight:700;font-size:14px;text-transform:uppercase;letter-spacing:0.06em;border:none;border-radius:10px;cursor:pointer;margin-top:8px;transition:all .25s;box-shadow:0 4px 16px rgba(59,130,246,0.25)}
.gi-submit:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(59,130,246,0.35)}
.gi-submit[disabled]{opacity:.65;cursor:progress;transform:none}

@media(max-width:960px){
  .gi-grid{grid-template-columns:1fr}
}
@media(max-width:640px){
  .gi-hero{padding:70px 0 40px}
  .gi-hero h1{font-size:34px}
  .gi-form-row{grid-template-columns:1fr;gap:0}
  .gi-form-card{padding:28px 22px}
  .gi-main{padding:56px 0}
}
</style>
CSS;
include 'includes/header.php';
?>

<div class="breadcrumb-bar">
  <a href="index.php"><?= t('header.home') ?></a>
  <span class="sep">›</span>
  <a href="contact.php"><?= t('consultation.contact') ?></a>
  <span class="sep">›</span>
  <span class="current"><?= t('contact.general_inquiry') ?></span>
</div>

<section class="gi-hero">
  <div class="gi-container" style="text-align:center;">
    <div class="gi-pill"><?= t('inquiry.track_1') ?></div>
    <h1 data-split><?= t('inquiry.general_inquiry') ?></h1>
    <p class="gi-hero-copy"><?= t('inquiry.have_a_question_about_our_products') ?></p>
  </div>
</section>

<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="gi-main">
  <div class="gi-container">
    <div class="gi-grid">

      <div>
        <div class="gi-info-card">
          <div class="gi-ic-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></div>
          <div class="gi-ic-text"><h4><?= t('contact.email') ?></h4><p><a href="mailto:info@isocity.ai" dir="ltr">info@isocity.ai</a></p></div>
        </div>
        <div class="gi-info-card">
          <div class="gi-ic-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg></div>
          <div class="gi-ic-text"><h4><?= t('contact.phone') ?></h4><p><a href="tel:+962798008400" dir="ltr">+962 79 800 8400</a></p></div>
        </div>
        <div class="gi-info-card">
          <div class="gi-ic-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
          <div class="gi-ic-text"><h4><?= t('contact.business_days') ?></h4><p><?= t('contact.business_days_value') ?></p></div>
        </div>

        <div class="gi-expect">
          <h4><?= t('inquiry.what_to_expect') ?></h4>
          <ul>
            <li><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> <?= t('inquiry.confirmation_on_screen') ?></li>
            <li><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> <?= t('inquiry.response_within_1_business_day') ?></li>
            <li><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> <?= t('inquiry.product_info_pricing_specs') ?></li>
            <li><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> <?= t('inquiry.no_commitment_required') ?></li>
          </ul>
        </div>
      </div>

      <div class="gi-form-card" id="inquiry-form">
<?php if ($sent): ?>
        <div class="form-done" role="status">
          <div class="form-done-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
          <h3><?= t('inquiry.success_title') ?></h3>
          <?php if ($sent_ref !== ''): ?>
          <p class="form-done-ref"><?= t('common.reference') ?> <strong dir="ltr"><?= e($sent_ref) ?></strong></p>
          <?php endif; ?>
          <p><?= t('inquiry.success_text') ?></p>
          <div class="form-done-actions">
            <a class="form-done-btn" href="products.php"><?= t('contact.explore_products') ?></a>
            <a class="form-done-btn form-done-btn-ghost" href="general-inquiry.php#inquiry-form"><?= t('inquiry.success_again') ?></a>
          </div>
        </div>
<?php else: ?>
        <h3><?= t('contact.send_us_a_message') ?></h3>
        <p><?= t('inquiry.fill_in_the_details_below_and') ?></p>

        <?php if ($errors): ?>
        <div class="form-alert" role="alert">
          <strong><?= t('common.form_errors_title') ?></strong>
          <ul>
            <?php foreach ($errors as $message): ?>
            <li><?= e($message) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endif; ?>

        <form action="general-inquiry.php#inquiry-form" method="POST" class="js-once" data-sending="<?= e(t('common.sending')) ?>">
          <?= formTrapFields() ?>

          <div class="gi-form-row">
            <div class="gi-fg<?= $bad('name') ?>">
              <label class="gi-fl" for="gi-name"><?= t('contact.full_name') ?></label>
              <input type="text" class="gi-fi" id="gi-name" name="name" required maxlength="150" autocomplete="name" value="<?= e($v['name']) ?>" placeholder="<?= t('contact.your_full_name') ?>">
            </div>
            <div class="gi-fg">
              <label class="gi-fl" for="gi-org"><?= t('product.organization') ?> <small><?= t('common.optional') ?></small></label>
              <input type="text" class="gi-fi" id="gi-org" name="organization" maxlength="200" autocomplete="organization" value="<?= e($v['organization']) ?>" placeholder="<?= t('product.company_or_institution') ?>">
            </div>
          </div>
          <div class="gi-form-row">
            <div class="gi-fg<?= $bad('email') ?>">
              <label class="gi-fl" for="gi-email"><?= t('contact.email_2') ?></label>
              <input type="email" class="gi-fi" id="gi-email" name="email" required maxlength="190" autocomplete="email" dir="ltr" value="<?= e($v['email']) ?>" placeholder="you@example.com">
            </div>
            <div class="gi-fg<?= $bad('phone') ?>">
              <label class="gi-fl" for="gi-phone"><?= t('contact.phone') ?> <small><?= t('common.optional') ?></small></label>
              <input type="tel" class="gi-fi" id="gi-phone" name="phone" maxlength="40" autocomplete="tel" dir="ltr" value="<?= e($v['phone']) ?>" placeholder="<?= t('consultation.962_7x_xxx_xxxx') ?>">
            </div>
          </div>
          <div class="gi-fg<?= $bad('subject') ?>">
            <label class="gi-fl" for="gi-subject"><?= t('contact.subject') ?></label>
            <select class="gi-fs" id="gi-subject" name="subject" required>
              <option value=""><?= t('contact.select_a_topic') ?></option>
              <?= formOptionTags('inquiry_subject', $v['subject']) ?>
            </select>
          </div>
          <div class="gi-fg<?= $bad('message') ?>">
            <label class="gi-fl" for="gi-message"><?= t('contact.message') ?></label>
            <textarea class="gi-fta" id="gi-message" name="message" required maxlength="5000" placeholder="<?= t('inquiry.tell_us_what_you_d_like') ?>"><?= e($v['message']) ?></textarea>
          </div>
          <p class="gi-consent"><?= t('common.consent_note') ?></p>
          <button type="submit" class="gi-submit"><?= t('inquiry.send_inquiry') ?></button>
        </form>
<?php endif; ?>
      </div>

    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
