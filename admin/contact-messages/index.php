<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db = getDB();
ensureContactMessagesTable($db);

// ── Status update action ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $id     = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'];

    if ($id > 0 && in_array($action, ['read', 'replied', 'new', 'delete'], true)) {
        if ($action === 'delete') {
            $db->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([$id]);
        } else {
            $db->prepare('UPDATE contact_messages SET status = ? WHERE id = ?')->execute([$action, $id]);
        }
    }
    header('Location: index.php');
    exit;
}

// ── Filters ──
$search = cleanInput($_GET['search'] ?? '');
$status = cleanInput($_GET['status'] ?? '');
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset  = ($page - 1) * $perPage;

$where  = '1=1';
$params = [];

if ($search !== '') {
    $where   .= ' AND (name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ? OR organization LIKE ?)';
    $like     = "%{$search}%";
    $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
}
if (in_array($status, ['new', 'read', 'replied'], true)) {
    $where   .= ' AND status = ?';
    $params[] = $status;
}

$countStmt = $db->prepare("SELECT COUNT(*) FROM contact_messages WHERE {$where}");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));

$stmt = $db->prepare(
    "SELECT * FROM contact_messages WHERE {$where}
     ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}"
);
$stmt->execute($params);
$messages = $stmt->fetchAll();

$summary = [
    'new'     => (int)$db->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'")->fetchColumn(),
    'read'    => (int)$db->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'read'")->fetchColumn(),
    'replied' => (int)$db->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'replied'")->fetchColumn(),
];

$pageTitle  = 'Contact Messages';
$activeMenu = 'contact-messages';
include __DIR__ . '/../includes/admin_header.php';
?>

<div class="page-header">
  <div>
    <h1>Contact Messages</h1>
    <p><?= $total ?> message<?= $total !== 1 ? 's' : '' ?> received from the contact and general inquiry forms</p>
  </div>
</div>

<!-- Stats -->
<div class="stats-row" style="grid-template-columns:repeat(3,1fr);margin-bottom:24px">
  <div class="stat-card">
    <div class="stat-icon-wrap orange">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    </div>
    <div><div class="stat-num"><?= $summary['new'] ?></div><div class="stat-lbl">New</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-wrap blue">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
    </div>
    <div><div class="stat-num"><?= $summary['read'] ?></div><div class="stat-lbl">Read</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon-wrap green">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    </div>
    <div><div class="stat-num"><?= $summary['replied'] ?></div><div class="stat-lbl">Replied</div></div>
  </div>
</div>

<!-- Filters -->
<div class="card" style="margin-bottom:20px">
  <div class="card-body" style="padding:16px 24px">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end">
      <div style="flex:1;min-width:200px">
        <label style="font-size:12px;font-weight:600;color:#374151;display:block;margin-bottom:4px">Search</label>
        <input type="text" name="search" value="<?= e($search) ?>" placeholder="Name, email, subject…" class="form-control" style="padding:8px 12px">
      </div>
      <div>
        <label style="font-size:12px;font-weight:600;color:#374151;display:block;margin-bottom:4px">Status</label>
        <select name="status" class="form-control" style="padding:8px 12px;width:140px">
          <option value="">All</option>
          <option value="new"     <?= $status === 'new'     ? 'selected' : '' ?>>New</option>
          <option value="read"    <?= $status === 'read'    ? 'selected' : '' ?>>Read</option>
          <option value="replied" <?= $status === 'replied' ? 'selected' : '' ?>>Replied</option>
        </select>
      </div>
      <div style="display:flex;gap:8px">
        <button type="submit" class="btn btn-primary">Filter</button>
        <?php if ($search || $status): ?>
          <a href="index.php" class="btn btn-secondary">Clear</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<!-- Table -->
<div class="card">
  <div class="card-header">
    <h3>Messages</h3>
    <span style="font-size:12px;color:#9ca3af"><?= $total ?> total</span>
  </div>
  <div class="table-wrap">
    <?php if (empty($messages)): ?>
      <div class="empty-state">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        <p>No messages found</p>
        <span>Messages submitted through the contact form will appear here.</span>
      </div>
    <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Subject</th>
          <th>Message</th>
          <th>Status</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($messages as $msg): ?>
        <tr>
          <td style="color:#9ca3af;font-size:12px"><?= $msg['id'] ?></td>
          <td>
            <span style="font-weight:600"><?= e($msg['name']) ?></span>
            <?php if (!empty($msg['organization'])): ?>
              <br><span style="font-size:12px;color:#9ca3af"><?= e($msg['organization']) ?></span>
            <?php endif; ?>
          </td>
          <td>
            <a href="mailto:<?= e($msg['email']) ?>" style="color:#3b82f6"><?= e($msg['email']) ?></a>
            <?php if ($msg['phone']): ?>
              <br><span style="font-size:12px;color:#9ca3af"><?= e($msg['phone']) ?></span>
            <?php endif; ?>
          </td>
          <td>
            <?= $msg['subject'] ? e($msg['subject']) : '<span style="color:#d1d5db">—</span>' ?>
            <?php if (($msg['source'] ?? 'contact') === 'general-inquiry'): ?>
              <br><span class="badge badge-blue" style="margin-top:4px">General inquiry</span>
            <?php endif; ?>
          </td>
          <td style="max-width:280px">
            <span title="<?= e($msg['message']) ?>" style="display:block;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;max-width:280px">
              <?= e($msg['message']) ?>
            </span>
          </td>
          <td>
            <?php
              $badgeClass = match($msg['status']) {
                'new'     => 'badge-warning',
                'read'    => 'badge-blue',
                'replied' => 'badge-success',
                default   => ''
              };
            ?>
            <span class="badge <?= $badgeClass ?>"><?= ucfirst($msg['status']) ?></span>
          </td>
          <td style="font-size:12px;color:#9ca3af;white-space:nowrap">
            <?= date('M d, Y', strtotime($msg['created_at'])) ?><br>
            <?= date('H:i', strtotime($msg['created_at'])) ?>
          </td>
          <td>
            <div class="td-actions">
              <!-- View modal trigger -->
              <button class="btn btn-secondary btn-xs"
                onclick="viewMsg(<?= $msg['id'] ?>, <?= htmlspecialchars(json_encode([
                  'name'    => $msg['name'],
                  'email'   => $msg['email'],
                  'phone'   => $msg['phone'] ?? '',
                  'org'     => $msg['organization'] ?? '',
                  'lang'    => ($msg['lang'] ?? '') === 'ar' ? 'Arabic' : (($msg['lang'] ?? '') === 'en' ? 'English' : ''),
                  'subject' => $msg['subject'] ?? '',
                  'message' => $msg['message'],
                  'status'  => $msg['status'],
                  'date'    => date('M d, Y H:i', strtotime($msg['created_at'])),
                ]), ENT_QUOTES) ?>)">View</button>

              <!-- Status actions -->
              <?php if ($msg['status'] === 'new'): ?>
                <form method="POST" style="display:inline">
                  <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                  <input type="hidden" name="action" value="read">
                  <button type="submit" class="btn btn-primary btn-xs">Mark Read</button>
                </form>
              <?php endif; ?>
              <?php if ($msg['status'] !== 'replied'): ?>
                <form method="POST" style="display:inline">
                  <input type="hidden" name="id" value="<?= $msg['id'] ?>">
                  <input type="hidden" name="action" value="replied">
                  <button type="submit" class="btn btn-success btn-xs">Replied</button>
                </form>
              <?php endif; ?>

              <!-- Delete -->
              <form method="POST" style="display:inline" onsubmit="return confirm('Delete this message?')">
                <input type="hidden" name="id" value="<?= $msg['id'] ?>">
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

  <!-- Pagination -->
  <?php if ($pages > 1): ?>
  <div style="padding:16px 24px;border-top:1px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between">
    <span style="font-size:13px;color:#6b7280">Page <?= $page ?> of <?= $pages ?></span>
    <div class="pagination">
      <?php for ($p = 1; $p <= $pages; $p++): ?>
        <a href="?page=<?= $p ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>"
           class="<?= $p === $page ? 'active' : '' ?>"><?= $p ?></a>
      <?php endfor; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<!-- View Modal -->
<div id="msgModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;align-items:center;justify-content:center">
  <div style="background:#fff;border-radius:14px;max-width:560px;width:90%;padding:32px;position:relative;box-shadow:0 24px 60px rgba(0,0,0,.15)">
    <button onclick="document.getElementById('msgModal').style.display='none'"
            style="position:absolute;top:16px;right:16px;background:none;border:none;font-size:20px;cursor:pointer;color:#9ca3af">&times;</button>
    <h3 id="m-name" style="font-size:18px;font-weight:700;color:#111;margin-bottom:4px"></h3>
    <p id="m-date" style="font-size:12px;color:#9ca3af;margin-bottom:20px"></p>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
      <div><span style="font-size:11px;font-weight:700;text-transform:uppercase;color:#9ca3af">Email</span><br><a id="m-email" href="#" style="font-size:13px;color:#3b82f6"></a></div>
      <div><span style="font-size:11px;font-weight:700;text-transform:uppercase;color:#9ca3af">Phone</span><br><span id="m-phone" style="font-size:13px;color:#374151"></span></div>
    </div>
    <div style="margin-bottom:16px"><span style="font-size:11px;font-weight:700;text-transform:uppercase;color:#9ca3af">Subject</span><br><span id="m-subject" style="font-size:13px;color:#374151"></span></div>
    <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:16px">
      <span style="font-size:11px;font-weight:700;text-transform:uppercase;color:#9ca3af;display:block;margin-bottom:8px">Message</span>
      <p id="m-message" dir="auto" style="font-size:14px;color:#374151;line-height:1.75;white-space:pre-wrap;margin:0"></p>
    </div>
    <div style="margin-top:20px;display:flex;gap:10px">
      <a id="m-mailto" href="#" class="btn btn-primary btn-sm">Reply via Email</a>
      <button onclick="document.getElementById('msgModal').style.display='none'" class="btn btn-secondary btn-sm">Close</button>
    </div>
  </div>
</div>

<script>
function viewMsg(id, data) {
  document.getElementById('m-name').textContent    = data.name + (data.org ? ' — ' + data.org : '');
  document.getElementById('m-date').textContent    = data.date + ' · ' + data.status.toUpperCase() + (data.lang ? ' · written in ' + data.lang : '');
  document.getElementById('m-email').textContent   = data.email;
  document.getElementById('m-email').href          = 'mailto:' + data.email;
  document.getElementById('m-mailto').href         = 'mailto:' + data.email + '?subject=Re: ' + encodeURIComponent(data.subject || 'Your inquiry');
  document.getElementById('m-phone').textContent   = data.phone || '—';
  document.getElementById('m-subject').textContent = data.subject || '—';
  document.getElementById('m-message').textContent = data.message;
  document.getElementById('msgModal').style.display = 'flex';
}
document.getElementById('msgModal').addEventListener('click', function(e){
  if(e.target === this) this.style.display = 'none';
});
</script>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
