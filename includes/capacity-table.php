<?php
/**
 * Production capacity by line - one table, shared by the product catalog and
 * the Industrial sector page so the figures can never drift apart.
 *
 * The numbers are the monthly capacity TARGETS of the Al-Fuheis assembly line,
 * per product category. They describe what the line is planned to build, not
 * stock on hand.
 *
 * Set $capacity_show_head = false before the include when the surrounding
 * section already has its own heading.
 */
$capacity_rows = [
    ['label' => t('capacity.cat_tablets'),  'page' => 'tablets-details.php',   'target' => t('capacity.tablets_target')],
    ['label' => t('capacity.cat_screens'),  'page' => 'screens-details.php',   'target' => t('capacity.screens_target')],
    ['label' => t('capacity.cat_minipcs'),  'page' => 'mini-pcs-details.php',  'target' => t('capacity.minipcs_target')],
    ['label' => t('capacity.cat_laptops'),  'page' => 'laptops-details.php',   'target' => t('capacity.laptops_target')],
    ['label' => t('capacity.cat_aio'),      'page' => 'aio-details.php',       'target' => t('capacity.aio_target')],
    ['label' => t('capacity.cat_monitors'), 'page' => 'screens-details.php',   'target' => t('capacity.monitors_target')],
    ['label' => t('capacity.cat_kits'),     'page' => 'education-details.php', 'target' => t('capacity.kits_target')],
];
?>
<style>
.cap-block{max-width:1100px;margin:0 auto}
.cap-head{text-align:center;max-width:680px;margin:0 auto 28px}
.cap-head h2{font-family:'Rajdhani',sans-serif;font-size:30px;font-weight:700;color:#0a0f1c;margin-bottom:8px;line-height:1.2}
.cap-head p{font-family:'Exo 2',sans-serif;font-size:14px;color:#667085;line-height:1.7}
.cap-table{width:100%;border-collapse:separate;border-spacing:0;background:#fff;border:1px solid #e6e9ef;border-radius:14px;overflow:hidden;box-shadow:0 6px 24px rgba(15,23,42,0.05)}
.cap-table th,.cap-table td{padding:14px 20px;text-align:start;font-family:'Exo 2',sans-serif;font-size:13.5px;line-height:1.55;border-bottom:1px solid #eef1f5;vertical-align:middle}
.cap-table thead th{background:#0e1d3a;color:#fff;font-family:'Rajdhani',sans-serif;font-size:12px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;border-bottom:none}
.cap-table tbody tr:last-child td{border-bottom:none}
.cap-table tbody tr:hover td{background:#f8fafd}
.cap-table td.cap-cat{font-family:'Rajdhani',sans-serif;font-size:16px;font-weight:700;color:#0a0f1c;white-space:nowrap}
.cap-table td.cap-target{color:#1f2937;font-weight:600}
.cap-table td.cap-link{text-align:end;white-space:nowrap}
.cap-table td.cap-link a{font-family:'Rajdhani',sans-serif;font-size:12.5px;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;color:#2563eb;text-decoration:none}
.cap-table td.cap-link a:hover{text-decoration:underline}
.cap-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
.cap-notes{margin-top:16px;display:grid;gap:6px}
.cap-notes p{font-family:'Exo 2',sans-serif;font-size:12.5px;color:#7a8394;line-height:1.7;text-align:center}
@media(max-width:640px){
  .cap-head h2{font-size:24px}
  .cap-table thead{display:none}
  .cap-table,.cap-table tbody,.cap-table tr,.cap-table td{display:block;width:100%}
  .cap-table tr{padding:14px 16px;border-bottom:1px solid #eef1f5}
  .cap-table tbody tr:last-child{border-bottom:none}
  .cap-table td{padding:2px 0;border-bottom:none}
  .cap-table td.cap-cat{white-space:normal}
  .cap-table td.cap-link{text-align:start;padding-top:6px}
}
</style>
<div class="cap-block">
  <?php if (!isset($capacity_show_head) || $capacity_show_head): ?>
  <div class="cap-head">
    <h2><?= t('capacity.title') ?></h2>
    <p><?= t('capacity.sub') ?></p>
  </div>
  <?php endif; ?>
  <table class="cap-table">
    <thead>
      <tr>
        <th scope="col"><?= t('capacity.col_category') ?></th>
        <th scope="col"><?= t('capacity.col_target') ?></th>
        <th scope="col"><span class="cap-sr"><?= t('capacity.col_models') ?></span></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($capacity_rows as $capacity_row): ?>
      <tr>
        <td class="cap-cat"><?= $capacity_row['label'] ?></td>
        <td class="cap-target"><?= $capacity_row['target'] ?></td>
        <td class="cap-link"><a href="<?= $capacity_row['page'] ?>"><?= t('capacity.view_models') ?></a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <div class="cap-notes">
    <p><?= t('capacity.note') ?></p>
    <p><?= t('capacity.more_configs') ?></p>
  </div>
</div>
