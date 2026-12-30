<?php
/**
 * ISO CITY — shared template of the four group pages:
 * Education Sector, Cyber & AI Sector, Industrial Sector, How Value Is Created.
 *
 * A page builds a $sector array (texts already translated with t()) and
 * includes this file. Sections are rendered in the order given; each has a
 * 'type':
 *   table     title, intro, columns[3], rows[[name, role, meta]]   entity tables
 *   cards     title, intro, items[[title, text]]                   optional 'numbered' => true
 *   groups    title, intro, groups[[title, [bullet, ...]]]         capability groups
 *   facts     title, intro, facts[[value, label]]                  big figures
 *   steps     title, intro, steps[[entity, text]]                  numbered delivery chain
 *   scenarios title, intro, items[[title, text, [part, ...]]], note
 *   capacity  (no fields)                                          the shared capacity table
 */
if (!isset($sector) || !is_array($sector)) {
    http_response_code(500);
    exit('Sector page configuration is missing.');
}

$page_title       = $sector['page_title'];
$page_description = $sector['meta_description'];
$active_page      = 'partners';

$sector_nav = [
    'sector-education.php'  => t('group.education_sector'),
    'sector-cyber-ai.php'   => t('group.cyber_ai_sector'),
    'sector-industrial.php' => t('group.industrial_sector'),
    'value-creation.php'    => t('group.how_value_is_created'),
];
$sector_self = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
$sector_consult = 'consultation.php' . (!empty($sector['consult_sector']) ? '?sector=' . rawurlencode($sector['consult_sector']) : '');


include __DIR__ . '/header.php';
?>

<div class="breadcrumb-bar">
  <a href="index.php"><?= t('header.home') ?></a>
  <span class="sep">›</span>
  <a href="partners.php"><?= t('header.the_group') ?></a>
  <span class="sep">›</span>
  <span class="current"><?= e($sector_nav[$sector_self] ?? strip_tags($sector['title'])) ?></span>
</div>

<section class="sx-hero">
  <div class="page-inner">
    <div class="sx-hero-inner">
      <div class="sx-eyebrow"><?= t('sector.eyebrow') ?></div>
      <h1 data-split><?= $sector['title'] ?></h1>
      <p class="sx-tagline"><?= $sector['tagline'] ?></p>
      <p class="sx-intro"><?= $sector['intro'] ?></p>
    </div>
    <?php if (!empty($sector['stats'])): ?>
    <div class="sx-stats<?= count($sector['stats']) === 3 ? ' is-3' : '' ?>">
      <?php foreach ($sector['stats'] as [$stat_value, $stat_label]): ?>
      <div class="sx-stat">
        <div class="sx-stat-num" dir="ltr"><?= $stat_value ?></div>
        <div class="sx-stat-label"><?= $stat_label ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<div class="sx-tabs" role="navigation" aria-label="<?= t('sector.nav_label') ?>">
  <div class="page-inner">
    <div class="sx-tabs-inner">
      <?php foreach ($sector_nav as $sector_href => $sector_label): ?>
      <a class="sx-tab<?= $sector_href === $sector_self ? ' is-current' : '' ?>" href="<?= $sector_href ?>"<?= $sector_href === $sector_self ? ' aria-current="page"' : '' ?>><?= $sector_label ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php foreach ($sector['sections'] as $sx_index => $sx): ?>
<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sx-section<?= $sx_index % 2 === 1 ? ' is-tint' : '' ?>"<?= !empty($sx['id']) ? ' id="' . e($sx['id']) . '"' : '' ?>>
  <div class="page-inner">
    <?php if (!empty($sx['title'])): ?>
    <div class="sx-head">
      <h2 data-split><?= $sx['title'] ?></h2>
      <?php if (!empty($sx['intro'])): ?><p><?= $sx['intro'] ?></p><?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($sx['type'] === 'table'): ?>
    <table class="sx-table">
      <thead>
        <tr>
          <?php foreach ($sx['columns'] as $sx_column): ?>
          <th scope="col"><?= $sx_column ?></th>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($sx['rows'] as [$sx_name, $sx_role, $sx_meta]): ?>
        <tr>
          <td class="sx-name"><?= $sx_name ?></td>
          <td class="sx-role"><?= $sx_role ?></td>
          <td class="sx-meta"><span class="sx-pill"><?= $sx_meta ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php elseif ($sx['type'] === 'cards'): ?>
    <div class="sx-cards">
      <?php foreach ($sx['items'] as $sx_i => [$sx_title, $sx_text]): ?>
      <div class="sx-card">
        <?php if (!empty($sx['numbered'])): ?><div class="sx-card-num"><?= $sx_i + 1 ?></div><?php endif; ?>
        <h3><?= $sx_title ?></h3>
        <p><?= $sx_text ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <?php elseif ($sx['type'] === 'groups'): ?>
    <div class="sx-groups">
      <?php foreach ($sx['groups'] as [$sx_title, $sx_bullets]): ?>
      <div class="sx-group">
        <h3><?= $sx_title ?></h3>
        <ul>
          <?php foreach ($sx_bullets as $sx_bullet): ?>
          <li><?= $sx_bullet ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </div>

    <?php elseif ($sx['type'] === 'facts'): ?>
    <div class="sx-facts">
      <?php foreach ($sx['facts'] as [$sx_value, $sx_label]): ?>
      <div class="sx-fact">
        <div class="sx-fact-num" dir="ltr"><?= $sx_value ?></div>
        <div class="sx-fact-label"><?= $sx_label ?></div>
      </div>
      <?php endforeach; ?>
    </div>

    <?php elseif ($sx['type'] === 'steps'): ?>
    <div class="sx-steps">
      <?php foreach ($sx['steps'] as $sx_i => [$sx_entity, $sx_text]): ?>
      <div class="sx-step">
        <div class="sx-step-num"><?= $sx_i + 1 ?></div>
        <div>
          <h3><?= $sx_entity ?></h3>
          <p><?= $sx_text ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <?php elseif ($sx['type'] === 'scenarios'): ?>
    <div class="sx-scenarios">
      <?php foreach ($sx['items'] as [$sx_title, $sx_text, $sx_parts]): ?>
      <div class="sx-scenario">
        <h3><?= $sx_title ?></h3>
        <p><?= $sx_text ?></p>
        <ul class="sx-parts">
          <?php foreach ($sx_parts as $sx_part): ?>
          <li><?= $sx_part ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endforeach; ?>
    </div>
    <?php if (!empty($sx['note'])): ?><p class="sx-note"><?= $sx['note'] ?></p><?php endif; ?>

    <?php elseif ($sx['type'] === 'capacity'): ?>
    <?php include __DIR__ . '/capacity-table.php'; ?>
    <?php endif; ?>
  </div>
</section>
<?php endforeach; ?>

<?php if (!empty($sector['related'])): ?>
<div class="sx-related">
  <div class="page-inner">
    <div class="sx-related-inner">
      <span class="sx-related-label"><?= t('sector.related') ?></span>
      <?php foreach ($sector['related'] as [$sx_label, $sx_href]): ?>
      <a href="<?= e($sx_href) ?>"><?= $sx_label ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- the railing's circuit between sections -->
<div class="circuit-divider" aria-hidden="true"></div>
<section class="sx-cta">
  <div class="page-inner">
    <h2 data-split><?= $sector['cta_title'] ?></h2>
    <p><?= $sector['cta_text'] ?></p>
    <div class="sx-cta-btns">
      <a class="sx-btn sx-btn-fill" href="<?= e($sector_consult) ?>"><?= t('solutions.request_a_consultation') ?></a>
      <a class="sx-btn sx-btn-ghost" href="partners.php"><?= t('sector.back_to_group') ?></a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
