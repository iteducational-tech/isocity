<?php
/**
 * The language toggle: a segmented switch with both languages side by side
 * and one thumb under the current one (styles: "Language toggle" in main.css).
 *
 * The control is always laid out left-to-right (EN | عربي), in both page
 * directions, so the two targets never trade places when the page flips to
 * Arabic - only the thumb moves. Each label is written in its own language,
 * and the link's tooltip speaks the language it leads to. On click the thumb
 * slides across first, then the page changes; modified clicks (new tab) and
 * reduced-motion visitors get the plain link.
 */
$lt_is_ar = is_rtl();
?>
<div class="lang-toggle<?= $lt_is_ar ? ' is-ar' : '' ?>" role="group" aria-label="<?= t('nav.language') ?>" dir="ltr">
<?php if ($lt_is_ar): ?>
  <a class="lang-toggle__opt" href="<?= lang_switch_url('en') ?>" lang="en" hreflang="en" title="View the site in English">EN</a>
  <span class="lang-toggle__opt is-active" lang="ar" aria-current="true">عربي</span>
<?php else: ?>
  <span class="lang-toggle__opt is-active" lang="en" aria-current="true">EN</span>
  <a class="lang-toggle__opt" href="<?= lang_switch_url('ar') ?>" lang="ar" hreflang="ar" title="عرض الموقع بالعربية">عربي</a>
<?php endif; ?>
</div>
<script>
(function () {
  if (window.__isoLangToggle) return; window.__isoLangToggle = true;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a.lang-toggle__opt') : null;
    if (!a || reduce || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
    var lt = a.closest('.lang-toggle');
    if (!lt) return;
    e.preventDefault();
    if (lt.classList.contains('is-switching')) return;
    lt.classList.add('is-switching');
    lt.classList.toggle('is-ar');
    setTimeout(function () { window.location.href = a.href; }, 340);
  });
})();
</script>
