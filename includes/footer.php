<?php
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/functions.php';
$fbp = isset($bp) ? $bp : '';
// Social links come from Admin > Settings; nothing is shown until a real
// address has been saved there, so the footer never links to nowhere.
$footer_social = siteSocialLinks();
?>
<!-- FOOTER -->
<footer>
  <div class="footer-top container">
    <div class="footer-brand">
      <h4><?= t('nav.iso_city') ?></h4>
      <p><?= t('footer.jordan_s_first_integrated_ai_and') ?></p>
      <p class="desc"><?= t('footer.made_in_jordan_built_for_the') ?></p>
      <?php if ($footer_social): ?>
      <div class="footer-social" aria-label="<?= t('footer.social_label') ?>">
        <?php foreach ($footer_social as $footer_network => $footer_url): ?>
        <a href="<?= e($footer_url) ?>" target="_blank" rel="noopener" title="<?= e(socialNetworkName($footer_network)) ?>" aria-label="<?= e(socialNetworkName($footer_network)) ?>"><?= socialNetworkIcon($footer_network) ?></a>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <div class="footer-col">
      <h5><?= t('footer.quick_links') ?></h5>
      <ul>
        <li><a href="<?= $fbp ?>index.php"><?= t('header.home') ?></a></li>
        <li><a href="<?= $fbp ?>about.php"><?= t('header.about_us') ?></a></li>
        <li><a href="<?= $fbp ?>products.php"><?= t('product.products') ?></a></li>
        <li><a href="<?= $fbp ?>solutions.php"><?= t('header.solutions') ?></a></li>
        <li><a href="<?= $fbp ?>partnerships.php"><?= t('header.partnerships') ?></a></li>
        <li><a href="<?= $fbp ?>faq.php"><?= t('header.faq') ?></a></li>
        <li><a href="<?= $fbp ?>contact.php"><?= t('header.contact_us') ?></a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h5><?= t('header.the_group') ?></h5>
      <ul>
        <li><a href="<?= $fbp ?>partners.php"><?= t('footer.group_overview') ?></a></li>
        <li><a href="<?= $fbp ?>sector-education.php"><?= t('group.education_sector') ?></a></li>
        <li><a href="<?= $fbp ?>sector-cyber-ai.php"><?= t('group.cyber_ai_sector') ?></a></li>
        <li><a href="<?= $fbp ?>sector-industrial.php"><?= t('group.industrial_sector') ?></a></li>
        <li><a href="<?= $fbp ?>value-creation.php"><?= t('group.how_value_is_created') ?></a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h5><?= t('header.contact_us') ?></h5>
      <ul>
        <li><?= t('footer.al_fuheis_balqa_jordan') ?></li>
        <li><a href="tel:+962798008400" dir="ltr">+962 79 800 8400</a></li>
        <li><a href="mailto:info@isocity.ai" dir="ltr">info@isocity.ai</a></li>
        <li><?= t('footer.business_days') ?></li>
        <li><a class="footer-cta" href="<?= $fbp ?>consultation.php"><?= t('solutions.request_a_consultation') ?></a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom container">
    <span>&copy; <?php echo date('Y'); ?> <?= t('footer.iso_city_all_rights_reserved_made') ?></span>
    <span class="footer-legal">
      <a href="<?= $fbp ?>privacy.php"><?= t('footer.privacy_policy') ?></a>
      <a href="<?= $fbp ?>terms.php"><?= t('footer.terms_of_use') ?></a>
    </span>
  </div>
</footer>

<script>
/* Forms marked .js-once lock their button after the first submit, so a double
   click cannot send the same request twice. */
document.querySelectorAll('form.js-once').forEach(function (form) {
  form.addEventListener('submit', function () {
    var btn = form.querySelector('button[type="submit"]');
    if (!btn || btn.disabled) return;
    btn.setAttribute('data-label', btn.innerHTML);
    setTimeout(function () {
      btn.disabled = true;
      if (form.dataset.sending) btn.textContent = form.dataset.sending;
    }, 0);
  });
});
window.addEventListener('pageshow', function (e) {
  if (!e.persisted) return;   // back from the browser cache: unlock again
  document.querySelectorAll('form.js-once button[type="submit"][data-label]').forEach(function (btn) {
    btn.disabled = false;
    btn.innerHTML = btn.getAttribute('data-label');
  });
});
</script>
<script src="<?= $fbp ?>assets/js/split-text.js?v=<?= filemtime(__DIR__ . '/../assets/js/split-text.js') ?>" defer></script>
<script src="<?= $fbp ?>assets/js/reveal.js?v=<?= filemtime(__DIR__ . '/../assets/js/reveal.js') ?>" defer></script>
<script src="<?= $fbp ?>assets/js/translations.js" defer></script>
</body>
</html>
