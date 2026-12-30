<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
require_once __DIR__ . '/../../app/helpers/forms.php';
requireAdminLogin();

$db = getDB();
ensureConsultationRequestsTable($db);

$statuses = [
    'new'       => ['New',       'badge-warning'],
    'in_review' => ['In review', 'badge-blue'],
    'answered'  => ['Answered',  'badge-success'],
    'closed'    => ['Closed',    'badge-danger'],
];

// ── Status update / delete ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id     = (int)($_POST['id'] ?? 0);
    $action = (string)$_POST['action'];

    if ($id > 0 && verifyCsrfToken((string)($_POST['csrf_token'] ?? ''))) {
        if ($action === 'delete') {
            $db->prepare('DELETE FROM consultation_requests WHERE id = ?')->execute([$id]);
        } elseif (isset($statuses[$action])) {
            $db->prepare('UPDATE consultation_requests SET status = ? WHERE id = ?')->execute([$action, $id]);
        }
    }
    header('Location: index.php');
    exit;
}

// ── Filters ──
$search  = cleanInput($_GET['search'] ?? '');
$status  = cleanInput($_GET['status'] ?? '');
$sector  = cleanInput($_GET['sector'] ?? '');
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset  = ($page - 1) * $perPage;

$where  = '1=1';
$params = [];
if ($search !== '') {
    $where .= ' AND (full_name LIKE ? OR organization LIKE ? OR email LIKE ? OR details LIKE ?)';
    $like   = "%{$search}%";
    array_push($params, $like, $like, $like, $like);
}
if (isset($statuses[$status])) {
    $where   .= ' AND status = ?';
    $params[] = $status;
}
if (isset(formOptions('sector')[$sector])) {
    $where   .= ' AND sector = ?';
    $params[] = $sector;
}

$countStmt = $db->prepare("SELECT COUNT(*) FROM consultation_requests WHERE {$where}");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));

$stmt = $db->prepare(
    "SELECT * FROM consultation_requests WHERE {$where}
     ORDER BY created_at DESC, id DESC LIMIT {$perPage} OFFSET {$offset}"
);
$stmt->execute($params);
$requests = $stmt->fetchAll();

$summary = [];
foreach (array_keys($statuses) as $key) {
    $count = $db->prepare('SELECT COUNT(*) FROM consultation_requests WHERE status = ?');
    $count->execute([$key]);
    $summary[$key] = (int)$count->fetchColumn();
}

$pageTitle  = 'Consultation Requests';
$activeMenu = 'consultation-requests';
include __DIR__ . '/../includes/admin_header.php';
$csrf = getCsrfToken();
?>

<div class="page-header">
  <div>
    <h1>Consultation Requests</h1>
    <p><?= $total ?> request<?= $total !== 1 ? 's' : '' ?> from the consultation form</p>
  </div>
</div>

<!-- Stats -->
<div class="stats-row">
  <?php $icons = ['new' => 'orange', 'in_review' => 'blue', 'answered' => 'green', 'closed' => 'purple']; ?>
  <?php foreach ($statuses as $key => [$label, $badge]): ?>
  <div class="stat-card">
    <div class="stat-icon-wrap <?= $icons[$key] ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-9 5h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    </div>
    <div><div class="stat-num"><?= $summary[$key] ?></div><div class="stat-lbl"><?= e($label) ?></div></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px">
  <div class="card-body" style="padding:16px 24px">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
      <div style="flex:1;min-width:200px">
        <label style="font-size:12px;font-weight:600;color:#374151;display:block;margin-bottom:4px">Search</label>
        <input type="text" name="search" value="<?= e($search) ?>" placeholder="Name, organization, email, details…" class="form-control" style="padding:8px 12px">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;color:#374151;display:block;margin-bottom:4px">Sector</label>
        <select name="sector" class="form-control" style="padding:8px 12px;width:210px">
          <option value="">All sectors</option>
          <?php foreach (formOptions('sector') as $value => $option): ?>
          <option value="<?= e($value) ?>" <?= $sector === $value ? 'selected' : '' ?>><?= e($option[0]) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;color:#374151;display:block;margin-bottom:4px">Status</label>
        <select name="status" class="form-control" style="padding:8px 12px;width:150px">
          <option value="">All</option>
          <?php foreach ($statuses as $key => [$label, $badge]): ?>
          <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div style="display:flex;gap:8px">
        <button type="submit" class="btn btn-primary">Filter</button>
        <?php if ($search !== '' || $status !== '' || $sector !== ''): ?>
          <a href="index.php" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<!-- Table -->
<div class="card">
  <div class="card-header">
    <h3>Requests</h3>
    <span style="font-size:12px;color:#9ca3af"><?= $total ?> total</span>
  </div>
  <div class="table-wrap">
    <?php if (empty($requests)): ?>
      <div class="empty-state">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-9 5h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <p>No consultation requests found</p>
        <span>Requests sent through the consultation form will appear here.</span>
      </div>
    <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Ref</th>
          <th>Requester</th>
          <th>Contact</th>
          <th>Sector</th>
          <th>Scale / Timeline</th>
          <th>Status</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($requests as $row):
            $ref = formReference('CN', (int)$row['id']); ?>
        <tr>
          <td style="white-space:nowrap"><code style="font-size:12px;color:#6b7280"><?= e($ref) ?></code></td>
          <td>
            <strong><?= e($row['full_name']) ?></strong>
            <?php if ($row['job_title']): ?><br><small style="color:#6b7280"><?= e($row['job_title']) ?></small><?php endif; ?>
            <br><small style="color:#9ca3af"><?= e($row['organization']) ?> · <?= e(formOptionLabel('country', $row['country'])) ?></small>
          </td>
          <td>
            <a href="mailto:<?= e($row['email']) ?>" style="color:#3b82f6"><?= e($row['email']) ?></a>
            <?php if ($row['phone']): ?><br><span style="font-size:12px;color:#9ca3af"><?= e($row['phone']) ?></span><?php endif; ?>
          </td>
          <td>
            <?= e(formOptionLabel('sector', $row['sector'])) ?>
            <?php if ($row['partnership_model']): ?><br><small style="color:#9ca3af"><?= e(formOptionLabel('model', $row['partnership_model'])) ?></small><?php endif; ?>
          </td>
          <td style="font-size:13px">
            <?= $row['project_scale'] ? e(formOptionLabel('scale', $row['project_scale'])) : '<span style="color:#d1d5db">—</span>' ?>
            <br><small style="color:#9ca3af"><?= $row['timeline'] ? e(formOptionLabel('timeline', $row['timeline'])) : '—' ?></small>
          </td>
          <td><span class="badge <?= $statuses[$row['status']][1] ?? '' ?>"><?= e($statuses[$row['status']][0] ?? $row['status']) ?></span></td>
          <td style="font-size:12px;color:#9ca3af;white-space:nowrap">
            <?= date('M d, Y', strtotime($row['created_at'])) ?><br>
            <?= date('H:i', strtotime($row['created_at'])) ?>
          </td>
          <td>
            <div class="td-actions" style="flex-wrap:wrap">
              <button class="btn btn-secondary btn-xs"
                onclick="viewRequest(<?= htmlspecialchars(json_encode([
                  'ref'      => $ref,
                  'name'     => $row['full_name'],
                  'title'    => $row['job_title'] ?? '',
                  'org'      => $row['organization'],
                  'orgType'  => formOptionLabel('org_type', $row['org_type']),
                  'country'  => formOptionLabel('country', $row['country']),
                  'email'    => $row['email'],
                  'phone'    => $row['phone'] ?? '',
                  'sector'   => formOptionLabel('sector', $row['sector']),
                  'model'    => formOptionLabel('model', $row['partnership_model']),
                  'scale'    => formOptionLabel('scale', $row['project_scale']),
                  'timeline' => formOptionLabel('timeline', $row['timeline']),
                  'details'  => $row['details'],
                  'lang'     => $row['lang'] === 'ar' ? 'Arabic' : 'English',
                  'status'   => $statuses[$row['status']][0] ?? $row['status'],
                  'date'     => date('M d, Y H:i', strtotime($row['created_at'])),
                ], JSON_UNESCAPED_UNICODE), ENT_QUOTES) ?>)">View</button>

              <?php foreach (['in_review' => ['In review', 'btn-primary'], 'answered' => ['Answered', 'btn-success'], 'closed' => ['Close', 'btn-warning']] as $next => [$text, $class]): ?>
                <?php if ($row['status'] !== $next): ?>
                <form method="POST" style="display:inline">
                  <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                  <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                  <input type="hidden" name="action" value="<?= $next ?>">
                  <button type="submit" class="btn <?= $class ?> btn-xs"><?= $text ?></button>
                </form>
                <?php endif; ?>
              <?php endforeach; ?>

              <form method="POST" style="display:inline" onsubmit="return confirm('Delete this request?')">
                <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
                <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                <input type="hidden" name="action" value="delete">
                <button type="submit" class="btn btn-danger btn-xs">Del</button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

  <?php if ($pages > 1): ?>
  <div style="padding:16px 24px;border-top:1px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between">
    <span style="font-size:13px;color:#6b7280">Page <?= $page ?> of <?= $pages ?></span>
    <div class="pagination">
      <?php for ($p = 1; $p <= $pages; $p++): ?>
        <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>&sector=<?= urlencode($sector) ?>"
           class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
      <?php endfor; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- View Modal -->
<div id="reqModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;align-items:center;justify-content:center">
  <div style="background:#fff;border-radius:14px;max-width:640px;width:92%;max-height:90vh;overflow:auto;padding:32px;position:relative;box-shadow:0 24px 60px rgba(0,0,0,.15)">
    <button onclick="document.getElementById('reqModal').style.display='none'"
            style="position:absolute;top:16px;right:16px;background:none;border:none;font-size:20px;cursor:pointer;color:#9ca3af">&times;</button>
    <h3 id="r-name" style="font-size:18px;font-weight:700;color:#111;margin-bottom:4px"></h3>
    <p id="r-meta" style="font-size:12px;color:#9ca3af;margin-bottom:20px"></p>
    <div id="r-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px"></div>
    <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:16px">
      <span style="font-size:11px;font-weight:700;text-transform:uppercase;color:#9ca3af;display:block;margin-bottom:8px">Project description</span>
      <p id="r-details" dir="auto" style="font-size:14px;color:#374151;line-height:1.75;white-space:pre-wrap;margin:0"></p>
    </div>
    <div style="margin-top:20px;display:flex;gap:10px">
      <a id="r-mailto" href="#" class="btn btn-primary btn-sm">Reply via Email</a>
      <button onclick="document.getElementById('reqModal').style.display='none'" class="btn btn-secondary btn-sm">Close</button>
    </div>
  </div>
</div>

<script>
function viewRequest(data) {
  document.getElementById('r-name').textContent = data.name + (data.title ? ' — ' + data.title : '');
  document.getElementById('r-meta').textContent = data.ref + ' · ' + data.date + ' · ' + data.status.toUpperCase() + ' · written in ' + data.lang;
  var fields = [
    ['Organization', data.org], ['Organization type', data.orgType], ['Country', data.country], ['Email', data.email],
    ['Phone', data.phone], ['Sector of interest', data.sector], ['Partnership model', data.model],
    ['Project scale', data.scale], ['Timeline', data.timeline]
  ];
  var grid = document.getElementById('r-grid');
  grid.innerHTML = '';
  fields.forEach(function (f) {
    var cell = document.createElement('div');
    var label = document.createElement('span');
    label.style.cssText = 'font-size:11px;font-weight:700;text-transform:uppercase;color:#9ca3af';
    label.textContent = f[0];
    var value = document.createElement('div');
    value.style.cssText = 'font-size:13px;color:#374151;margin-top:2px';
    value.setAttribute('dir', 'auto');
    value.textContent = f[1] || '—';
    cell.appendChild(label);
    cell.appendChild(value);
    grid.appendChild(cell);
  });
  document.getElementById('r-details').textContent = data.details;
  document.getElementById('r-mailto').href = 'mailto:' + data.email + '?subject=' + encodeURIComponent('Re: your consultation request ' + data.ref);
  document.getElementById('reqModal').style.display = 'flex';
}
document.getElementById('reqModal').addEventListener('click', function (e) {
  if (e.target === this) this.style.display = 'none';
});
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
