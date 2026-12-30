<?php
require_once __DIR__ . '/app/helpers/i18n.php';
require_once __DIR__ . '/app/helpers/forms.php';

/* ── the consultation form: validate, store, then Post/Redirect/Get so a
      refresh can never send the same request twice ── */
$form = processConsultationForm();
if ($form['saved_id'] || $form['spam']) {
    header('Location: consultation.php?sent=' . ($form['saved_id'] ?: 'ok') . '#consultation-form', true, 303);
    exit;
}
$sent     = isset($_GET['sent']);
$sent_ref = ($sent && ctype_digit((string)$_GET['sent']) && (int)$_GET['sent'] > 0)
    ? formReference('CN', (int)$_GET['sent'])
    : '';
$v      = $form['values'];
$errors = $form['errors'];
/** class + aria for a field that failed validation */
$bad = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? ' has-error' : '';
};

$page_title = t('consultation.page_title');
$page_description = t('consultation.meta_description');
$active_page = 'contact';
$extra_css = <<<'CSS'
<style>
.cn-hero{position:relative;background:linear-gradient(135deg,#0a1020 0%,#1a2a4e 50%,#0e1d3a 100%);overflow:hidden;padding:100px 0 60px}
.cn-hero::before{content:'';position:absolute;top:-200px;left:-100px;width:600px;height:600px;background:radial-gradient(circle,rgba(99,102,241,0.08) 0%,transparent 70%);pointer-events:none}
.cn-container{position:relative;z-index:2}
.cn-pill{display:inline-flex;align-items:center;gap:8px;background:rgba(99,102,241,0.1);border:1px solid rgba(99,102,241,0.2);border-radius:100px;padding:6px 20px;font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.12em;color:#a5b4fc;margin-bottom:28px}
.cn-pill-dot{width:6px;height:6px;border-radius:50%;background:#6366f1;box-shadow:0 0 10px #6366f1;animation:cnblink 2s infinite}
@keyframes cnblink{0%,100%{opacity:1}50%{opacity:.3}}
.cn-hero h1{font-family:'Rajdhani',sans-serif;font-size:48px;font-weight:700;color:#fff;line-height:1.1;margin-bottom:16px}
.cn-hero h1 em{font-style:normal;background:linear-gradient(135deg,#6366f1,#3b82f6);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.cn-hero p{font-family:'Exo 2',sans-serif;font-size:15px;color:rgba(255,255,255,0.45);line-height:1.85;max-width:560px}
.cn-hero-copy{margin-inline:auto}

.cn-main{padding:80px 0;background:#f7f8fa}
.cn-grid{display:grid;grid-template-columns:1fr 1.5fr;gap:40px;align-items:start}

.cn-info-card{display:flex;gap:18px;padding:22px 24px;background:#fff;border-radius:14px;border:1px solid #eaecf0;margin-bottom:14px;align-items:center;transition:all .3s;position:relative;overflow:hidden}
.cn-info-card::after{content:'';position:absolute;inset-inline-start:0;top:0;bottom:0;width:3px;background:#6366f1;opacity:0;transition:opacity .3s}
.cn-info-card:hover{box-shadow:0 8px 28px rgba(0,0,0,0.06);transform:translateY(-2px)}
.cn-info-card:hover::after{opacity:1}
.cn-ic-icon{width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,rgba(99,102,241,0.1),rgba(59,130,246,0.06));display:flex;align-items:center;justify-content:center;flex-shrink:0}
.cn-ic-icon svg{width:22px;height:22px;stroke:#6366f1;stroke-width:1.8;fill:none}
.cn-ic-text h4{font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;color:#0a0f1c;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:3px}
.cn-ic-text p{font-family:'Exo 2',sans-serif;font-size:13px;color:#555;line-height:1.5}

.cn-process{background:#fff;border:1px solid #eaecf0;border-radius:14px;padding:28px;margin-top:20px}
.cn-process h4{font-family:'Rajdhani',sans-serif;font-size:16px;font-weight:700;color:#0a0f1c;margin-bottom:14px;text-transform:uppercase;letter-spacing:0.04em}
.cn-step{display:flex;gap:14px;align-items:flex-start;padding:12px 0;border-bottom:1px solid #f0f0f0}
.cn-step:last-child{border-bottom:none}
.cn-step-num{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#3b82f6);color:#fff;display:flex;align-items:center;justify-content:center;font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;flex-shrink:0}
.cn-step-text h5{font-family:'Rajdhani',sans-serif;font-size:13px;font-weight:700;color:#0a0f1c;margin-bottom:2px}
.cn-step-text p{font-family:'Exo 2',sans-serif;font-size:12px;color:#888;line-height:1.5}

.cn-form-card{background:#fff;border:1px solid #eaecf0;border-radius:16px;padding:42px;box-shadow:0 4px 24px rgba(0,0,0,0.04);position:relative;overflow:hidden;scroll-margin-top:96px}
.cn-form-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#6366f1,#3b82f6)}
.cn-form-card h3{font-family:'Rajdhani',sans-serif;font-size:22px;font-weight:700;color:#0a0f1c;text-transform:uppercase;margin-bottom:4px}
.cn-form-card>p{font-family:'Exo 2',sans-serif;font-size:13px;color:#888;margin-bottom:28px}
.cn-form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.cn-form-row-3{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.cn-fg{display:flex;flex-direction:column;margin-bottom:16px;min-width:0}
.cn-fl{font-family:'Rajdhani',sans-serif;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.07em;color:#444;margin-bottom:6px}
.cn-fl small{font-family:'Exo 2',sans-serif;font-size:10.5px;font-weight:500;text-transform:none;letter-spacing:0;color:#9aa3b2}
.cn-fi,.cn-fta,.cn-fs{border:1px solid #e0e3e8;border-radius:10px;padding:12px 16px;font-family:'Exo 2',sans-serif;font-size:13px;color:#333;background-color:#fafbfc;outline:none;transition:border-color .2s,box-shadow .2s;width:100%}
.cn-fi:focus,.cn-fta:focus,.cn-fs:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,0.1)}
.cn-fta{resize:vertical;min-height:120px}
.cn-fs{appearance:none;-webkit-appearance:none;cursor:pointer;padding-inline-end:38px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23999' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 16px center}
[dir="rtl"] .cn-fs{background-position:left 16px center}
.cn-fg.has-error .cn-fi,.cn-fg.has-error .cn-fta,.cn-fg.has-error .cn-fs{border-color:#ef4444;background-color:#fff8f8}
.cn-field-error{font-family:'Exo 2',sans-serif;font-size:12px;color:#c62828;margin-top:5px;line-height:1.5}
.cn-consent{font-family:'Exo 2',sans-serif;font-size:12px;color:#8a93a3;line-height:1.7;margin:4px 0 6px}
.cn-consent a{color:#4f46e5}
.cn-submit{width:100%;padding:14px;background:linear-gradient(135deg,#6366f1,#4f46e5);color:#fff;font-family:'Rajdhani',sans-serif;font-weight:700;font-size:14px;text-transform:uppercase;letter-spacing:0.06em;border:none;border-radius:10px;cursor:pointer;margin-top:8px;transition:all .25s;box-shadow:0 4px 16px rgba(99,102,241,0.25)}
.cn-submit:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(99,102,241,0.35)}
.cn-submit[disabled]{opacity:.65;cursor:progress;transform:none}

@media(max-width:960px){
  .cn-grid{grid-template-columns:1fr}
}
@media(max-width:640px){
  .cn-hero{padding:70px 0 40px}
  .cn-hero h1{font-size:34px}
  .cn-form-row,.cn-form-row-3{grid-template-columns:1fr;gap:0}
  .cn-form-card{padding:28px 22px}
  .cn-main{padding:56px 0}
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
  <span class="current"><?= t('contact.consultation') ?></span>
</div>

<section class="cn-hero">
  <div class="cn-container" style="text-align:center;">
    <div class="cn-pill"><?= t('consultation.track_2') ?></div>
    <h1 data-split><?= t('consultation.request_a_consultation') ?></h1>
    <p class="cn-hero-copy"><?= t('consultation.tell_us_about_your_sector_timeline') ?></p>
  </div>
</section>

<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="cn-main">
  <div class="cn-container">
    <div class="cn-grid">

      <div>
        <div class="cn-info-card">
          <div class="cn-ic-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
          <div class="cn-ic-text"><h4><?= t('consultation.dedicated_sector_lead') ?></h4><p><?= t('consultation.your_request_is_reviewed_by_a') ?></p></div>
        </div>
        <div class="cn-info-card">
          <div class="cn-ic-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
          <div class="cn-ic-text"><h4><?= t('contact.response_time') ?></h4><p><?= t('consultation.detailed_response_within_3_business_days') ?></p></div>
        </div>
        <div class="cn-info-card">
          <div class="cn-ic-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></div>
          <div class="cn-ic-text"><h4><?= t('consultation.custom_solutions') ?></h4><p><?= t('consultation.tailored_proposals_for_your_specific_nee') ?></p></div>
        </div>

        <div class="cn-process">
          <h4><?= t('consultation.consultation_process') ?></h4>
          <div class="cn-step">
            <div class="cn-step-num">1</div>
            <div class="cn-step-text"><h5><?= t('consultation.submit_your_request') ?></h5><p><?= t('consultation.fill_out_the_form_with_your') ?></p></div>
          </div>
          <div class="cn-step">
            <div class="cn-step-num">2</div>
            <div class="cn-step-text"><h5><?= t('consultation.internal_review') ?></h5><p><?= t('consultation.a_sector_lead_evaluates_your_requirement') ?></p></div>
          </div>
          <div class="cn-step">
            <div class="cn-step-num">3</div>
            <div class="cn-step-text"><h5><?= t('consultation.detailed_response') ?></h5><p><?= t('consultation.receive_a_tailored_proposal_within_3') ?></p></div>
          </div>
          <div class="cn-step">
            <div class="cn-step-num">4</div>
            <div class="cn-step-text"><h5><?= t('consultation.follow_up_meeting') ?></h5><p><?= t('consultation.schedule_a_call_or_meeting_to') ?></p></div>
          </div>
        </div>
      </div>

      <div class="cn-form-card" id="consultation-form">
<?php if ($sent): ?>
        <div class="form-done" role="status">
          <div class="form-done-icon"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
          <h3><?= t('consultation.success_title') ?></h3>
          <?php if ($sent_ref !== ''): ?>
          <p class="form-done-ref"><?= t('common.reference') ?> <strong dir="ltr"><?= e($sent_ref) ?></strong></p>
          <?php endif; ?>
          <p><?= t('consultation.success_text') ?></p>
          <div class="form-done-actions">
            <a class="form-done-btn" href="products.php"><?= t('contact.explore_products') ?></a>
            <a class="form-done-btn form-done-btn-ghost" href="consultation.php#consultation-form"><?= t('consultation.success_again') ?></a>
          </div>
        </div>
<?php else: ?>
        <h3><?= t('consultation.consultation_request') ?></h3>
        <p><?= t('consultation.provide_details_about_your_project_so') ?></p>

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

        <form action="consultation.php#consultation-form" method="POST" class="js-once" data-sending="<?= e(t('common.sending')) ?>" novalidate>
          <?= formTrapFields() ?>

          <div class="cn-form-row">
            <div class="cn-fg<?= $bad('name') ?>">
              <label class="cn-fl" for="cn-name"><?= t('contact.full_name') ?></label>
              <input type="text" class="cn-fi" id="cn-name" name="name" required maxlength="150" autocomplete="name" value="<?= e($v['name']) ?>" placeholder="<?= t('contact.your_full_name') ?>">
            </div>
            <div class="cn-fg">
              <label class="cn-fl" for="cn-title"><?= t('consultation.title_position') ?></label>
              <input type="text" class="cn-fi" id="cn-title" name="title" maxlength="150" autocomplete="organization-title" value="<?= e($v['title']) ?>" placeholder="<?= t('consultation.title_placeholder') ?>">
            </div>
          </div>

          <div class="cn-form-row">
            <div class="cn-fg<?= $bad('organization') ?>">
              <label class="cn-fl" for="cn-org"><?= t('consultation.organization') ?></label>
              <input type="text" class="cn-fi" id="cn-org" name="organization" required maxlength="200" autocomplete="organization" value="<?= e($v['organization']) ?>" placeholder="<?= t('consultation.company_institution_name') ?>">
            </div>
            <div class="cn-fg">
              <label class="cn-fl" for="cn-org-type"><?= t('consultation.org_type') ?></label>
              <select class="cn-fs" id="cn-org-type" name="org_type">
                <option value=""><?= t('consultation.select_org_type') ?></option>
                <?= formOptionTags('org_type', $v['org_type']) ?>
              </select>
            </div>
          </div>

          <div class="cn-form-row">
            <div class="cn-fg<?= $bad('email') ?>">
              <label class="cn-fl" for="cn-email"><?= t('contact.email_2') ?></label>
              <input type="email" class="cn-fi" id="cn-email" name="email" required maxlength="190" autocomplete="email" dir="ltr" value="<?= e($v['email']) ?>" placeholder="you@example.com">
            </div>
            <div class="cn-fg<?= $bad('phone') ?>">
              <label class="cn-fl" for="cn-phone"><?= t('contact.phone') ?> <small><?= t('common.optional') ?></small></label>
              <input type="tel" class="cn-fi" id="cn-phone" name="phone" maxlength="40" autocomplete="tel" dir="ltr" value="<?= e($v['phone']) ?>" placeholder="<?= t('consultation.962_7x_xxx_xxxx') ?>">
            </div>
          </div>

          <div class="cn-form-row">
            <div class="cn-fg<?= $bad('country') ?>">
              <label class="cn-fl" for="cn-country"><?= t('consultation.country') ?></label>
              <select class="cn-fs" id="cn-country" name="country" required autocomplete="country">
                <option value=""><?= t('consultation.select_country') ?></option>
                <?= formOptionTags('country', $v['country']) ?>
              </select>
            </div>
            <div class="cn-fg<?= $bad('sector') ?>">
              <label class="cn-fl" for="cn-sector"><?= t('consultation.sector_interest') ?></label>
              <select class="cn-fs" id="cn-sector" name="sector" required>
                <option value=""><?= t('consultation.select_your_sector') ?></option>
                <?= formOptionTags('sector', $v['sector']) ?>
              </select>
            </div>
          </div>

          <div class="cn-form-row-3">
            <div class="cn-fg">
              <label class="cn-fl" for="cn-model"><?= t('consultation.partnership_model') ?></label>
              <select class="cn-fs" id="cn-model" name="model">
                <option value=""><?= t('consultation.select_model') ?></option>
                <?= formOptionTags('model', $v['model']) ?>
              </select>
            </div>
            <div class="cn-fg">
              <label class="cn-fl" for="cn-scale"><?= t('consultation.project_scale') ?></label>
              <select class="cn-fs" id="cn-scale" name="scale">
                <option value=""><?= t('consultation.select_scale') ?></option>
                <?= formOptionTags('scale', $v['scale']) ?>
              </select>
            </div>
            <div class="cn-fg">
              <label class="cn-fl" for="cn-timeline"><?= t('consultation.project_timeline') ?></label>
              <select class="cn-fs" id="cn-timeline" name="timeline">
                <option value=""><?= t('consultation.select_timeline') ?></option>
                <?= formOptionTags('timeline', $v['timeline']) ?>
              </select>
            </div>
          </div>

          <div class="cn-fg<?= $bad('details') ?>">
            <label class="cn-fl" for="cn-details"><?= t('consultation.project_details') ?></label>
            <textarea class="cn-fta" id="cn-details" name="details" required maxlength="5000" placeholder="<?= t('consultation.describe_your_project_scope_requirements') ?>"><?= e($v['details']) ?></textarea>
          </div>

          <p class="cn-consent"><?= t('common.consent_note') ?></p>
          <button type="submit" class="cn-submit"><?= t('consultation.request_consultation') ?></button>
        </form>
<?php endif; ?>
      </div>

    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
