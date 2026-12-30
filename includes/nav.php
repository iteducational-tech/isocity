<!-- MAIN NAV -->
<nav>
 <div class="nav-inner container">
  <a href="<?php echo $bp; ?>index.php" class="nav-logo">
    <img src="<?php echo $bp; ?>assets/brand/isocity-logo.svg" alt="<?= t('nav.iso_city') ?>" width="1067" height="363">
  </a>
  <div class="nav-menu" id="navMenu">
    <a href="<?php echo $bp; ?>index.php"<?php echo (isset($active_page) && $active_page === 'home') ? ' class="active"' : ''; ?> data-i18n="nav_home"><?= t('header.home') ?></a>
    <a href="<?php echo $bp; ?>about.php"<?php echo (isset($active_page) && $active_page === 'about') ? ' class="active"' : ''; ?> data-i18n="nav_about"><?= t('header.about_us') ?></a>
    <a href="<?php echo $bp; ?>partners.php"<?php echo (isset($active_page) && $active_page === 'partners') ? ' class="active"' : ''; ?> data-i18n="nav_group"><?= t('header.the_group') ?></a>
    <a href="<?php echo $bp; ?>solutions.php"<?php echo (isset($active_page) && $active_page === 'solutions') ? ' class="active"' : ''; ?> data-i18n="nav_solutions"><?= t('header.solutions') ?></a>
    <a href="<?php echo $bp; ?>partnerships.php"<?php echo (isset($active_page) && $active_page === 'partnerships') ? ' class="active"' : ''; ?> data-i18n="nav_partnerships"><?= t('header.partnerships') ?></a>
    <a href="<?php echo $bp; ?>faq.php"<?php echo (isset($active_page) && $active_page === 'faq') ? ' class="active"' : ''; ?> data-i18n="nav_faq"><?= t('header.faq') ?></a>
    <a href="<?php echo $bp; ?>contact.php" class="nav-contact-btn<?php echo (isset($active_page) && $active_page === 'contact') ? ' active' : ''; ?>" data-i18n="nav_contact"><?= t('header.contact_us') ?></a>
  </div>
  <div class="nav-icons">
    <!-- SEARCH BUTTON - Commented for later use
    <button class="nav-icon-btn" id="searchToggle" aria-label="Search"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></button>
    -->
    <?php include __DIR__ . '/lang-toggle.php'; ?>
    <button class="hamburger" id="hamburgerBtn" aria-label="<?= t('nav.menu') ?>">
      <span></span><span></span><span></span>
    </button>
  </div>
 </div>
</nav>
