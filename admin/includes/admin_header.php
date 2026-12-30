<?php
/**
 * Admin Panel — Shared Header
 * Variables expected from calling page:
 *   $pageTitle  (string) — shown in <title> and topbar
 *   $activeMenu (string) — highlights sidebar link
 *   $breadcrumb (string) — optional sub-text in topbar
 */
if (session_status() === PHP_SESSION_NONE) session_start();
$_admin = getCurrentAdmin();
$_flash = getFlash();
$_csrf  = getCsrfToken();
// Base URL of the admin area. It follows the folder the site is served from, so
// the sidebar works both at a domain root and inside a sub-folder (WAMP).
$_ab    = e(getAdminBaseUrl());
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle ?? 'Admin') ?> — ISO CITY Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ============================================================
   ISO CITY Admin Panel — Core Styles
   ============================================================ */
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;background:#f3f4f6;color:#111827;font-size:14px}
a{text-decoration:none}

/* ── Sidebar ── */
.admin-sidebar{position:fixed;left:0;top:0;bottom:0;width:260px;background:#0d1b2e;overflow-y:auto;z-index:200;display:flex;flex-direction:column;transition:transform .3s}
.sidebar-brand{padding:22px 24px 18px;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0}
.sidebar-brand .brand-name{font-size:21px;font-weight:700;color:#fff;letter-spacing:-.02em}
.sidebar-brand .brand-name span{color:#3b82f6}
.sidebar-brand .brand-sub{font-size:10px;color:rgba(255,255,255,.3);font-weight:600;letter-spacing:.1em;text-transform:uppercase;margin-top:3px}
.sidebar-nav{padding:8px 0;flex:1}
.nav-section-label{font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.28);padding:14px 24px 5px}
.sidebar-link{display:flex;align-items:center;gap:11px;padding:9px 24px;color:rgba(255,255,255,.6);font-size:13.5px;font-weight:500;border-left:3px solid transparent;transition:all .15s}
.sidebar-link:hover{color:rgba(255,255,255,.9);background:rgba(255,255,255,.04)}
.sidebar-link.active{color:#fff;background:rgba(59,130,246,.15);border-left-color:#3b82f6}
.sidebar-link svg{width:17px;height:17px;flex-shrink:0;opacity:.7}
.sidebar-link.active svg,.sidebar-link:hover svg{opacity:1}
.sidebar-divider{height:1px;background:rgba(255,255,255,.07);margin:8px 16px}
.sidebar-bottom{padding:10px 0 16px;border-top:1px solid rgba(255,255,255,.08)}

/* ── Main ── */
.admin-main{margin-left:260px;min-height:100vh;display:flex;flex-direction:column}
.admin-topbar{background:#fff;border-bottom:1px solid #e5e7eb;height:62px;padding:0 32px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;box-shadow:0 1px 3px rgba(0,0,0,.05)}
.topbar-left .page-title{font-size:17px;font-weight:700;color:#111}
.topbar-left .page-breadcrumb{font-size:12px;color:#9ca3af;margin-top:1px}
.topbar-right{display:flex;align-items:center;gap:14px}
.topbar-admin-info{display:flex;align-items:center;gap:9px;padding:6px 12px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px}
.admin-avatar{width:32px;height:32px;background:linear-gradient(135deg,#3b82f6,#1d4ed8);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;flex-shrink:0}
.admin-info-text .admin-name{font-size:13px;font-weight:600;color:#111}
.admin-info-text .admin-role{font-size:11px;color:#9ca3af;text-transform:capitalize}
.admin-content{padding:28px 32px;flex:1}

/* ── Page header ── */
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px}
.page-header h1{font-size:21px;font-weight:700;color:#111}
.page-header p{font-size:13px;color:#6b7280;margin-top:3px}

/* ── Stats ── */
.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:28px}
.stat-card{background:#fff;border-radius:12px;padding:22px 24px;box-shadow:0 1px 3px rgba(0,0,0,.08);display:flex;align-items:center;gap:18px;border:1px solid #f3f4f6;transition:box-shadow .2s}
.stat-card:hover{box-shadow:0 4px 12px rgba(0,0,0,.1)}
.stat-icon-wrap{width:52px;height:52px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat-icon-wrap.blue{background:rgba(59,130,246,.1)} .stat-icon-wrap.blue svg{color:#3b82f6}
.stat-icon-wrap.green{background:rgba(16,185,129,.1)} .stat-icon-wrap.green svg{color:#10b981}
.stat-icon-wrap.orange{background:rgba(249,115,22,.1)} .stat-icon-wrap.orange svg{color:#f97316}
.stat-icon-wrap.purple{background:rgba(139,92,246,.1)} .stat-icon-wrap.purple svg{color:#8b5cf6}
.stat-icon-wrap svg{width:24px;height:24px}
.stat-num{font-size:26px;font-weight:700;color:#111;line-height:1}
.stat-lbl{font-size:13px;color:#6b7280;margin-top:4px}

/* ── Card ── */
.card{background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #f3f4f6;overflow:hidden}
.card-header{padding:18px 24px;border-bottom:1px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between}
.card-header h3{font-size:15px;font-weight:700;color:#111}
.card-body{padding:24px}

/* ── Table ── */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
thead th{background:#f9fafb;padding:11px 16px;text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:#6b7280;border-bottom:1px solid #e5e7eb;white-space:nowrap}
tbody td{padding:13px 16px;font-size:14px;color:#374151;border-bottom:1px solid #f3f4f6;vertical-align:middle}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover td{background:#fafafa}
.td-actions{display:flex;align-items:center;gap:6px}

/* ── Buttons ── */
.btn{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:7px;font-size:13px;font-weight:600;border:1px solid transparent;cursor:pointer;transition:all .15s;line-height:1;white-space:nowrap;font-family:inherit}
.btn svg{width:15px;height:15px}
.btn-primary{background:#3b82f6;color:#fff;border-color:#3b82f6} .btn-primary:hover{background:#2563eb}
.btn-success{background:#10b981;color:#fff;border-color:#10b981} .btn-success:hover{background:#059669}
.btn-warning{background:#f59e0b;color:#fff;border-color:#f59e0b} .btn-warning:hover{background:#d97706}
.btn-danger{background:#ef4444;color:#fff;border-color:#ef4444}  .btn-danger:hover{background:#dc2626}
.btn-secondary{background:#fff;color:#374151;border-color:#d1d5db} .btn-secondary:hover{background:#f9fafb}
.btn-sm{padding:5px 12px;font-size:12px}
.btn-xs{padding:4px 8px;font-size:11px;border-radius:5px}

/* ── Forms ── */
.form-wrap{display:grid;gap:22px}
.form-section{background:#fff;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,.08);border:1px solid #f3f4f6;overflow:hidden}
.form-section-head{padding:14px 24px;border-bottom:1px solid #f3f4f6;background:#fafafa}
.form-section-head h3{font-size:14px;font-weight:700;color:#111}
.form-section-head p{font-size:12px;color:#9ca3af;margin-top:2px}
.form-section-body{padding:24px}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.form-grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:18px}
.form-full{grid-column:1/-1}
.form-group{display:flex;flex-direction:column;gap:6px}
.form-group label{font-size:13px;font-weight:600;color:#374151}
.form-group label .req{color:#ef4444;margin-left:2px}
.form-control{padding:9px 13px;border:1px solid #d1d5db;border-radius:7px;font-size:14px;color:#111;background:#fff;width:100%;font-family:inherit;transition:border-color .15s,box-shadow .15s}
.form-control:focus{outline:none;border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.12)}
textarea.form-control{resize:vertical;min-height:110px}
select.form-control{cursor:pointer}
.form-hint{font-size:12px;color:#9ca3af;margin-top:2px}
.form-check{display:flex;align-items:center;gap:8px;cursor:pointer}
.form-check input[type=checkbox]{width:16px;height:16px;accent-color:#3b82f6;cursor:pointer}
.form-check span{font-size:13px;color:#374151;font-weight:500}

/* ── Badges ── */
.badge{display:inline-flex;align-items:center;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:700}
.badge-success{background:rgba(16,185,129,.12);color:#059669}
.badge-danger{background:rgba(239,68,68,.12);color:#dc2626}
.badge-warning{background:rgba(245,158,11,.12);color:#d97706}
.badge-blue{background:rgba(59,130,246,.12);color:#2563eb}

/* ── Alerts ── */
.alert{padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:14px;display:flex;align-items:flex-start;gap:10px}
.alert-success{background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.25);color:#065f46}
.alert-error{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.25);color:#7f1d1d}
.alert-warning{background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.25);color:#78350f}

/* ── Image ── */
.img-thumb{width:70px;height:52px;object-fit:cover;border-radius:6px;border:1px solid #e5e7eb}

/* ── Specs ── */
.spec-row td{padding:5px 6px;border:none;vertical-align:middle}
.btn-remove-spec{background:rgba(239,68,68,.1);color:#dc2626;border:none;border-radius:5px;width:28px;height:28px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:16px;font-weight:700;transition:background .15s}
.btn-remove-spec:hover{background:rgba(239,68,68,.2)}

/* ── Empty state ── */
.empty-state{text-align:center;padding:48px 24px;color:#9ca3af}
.empty-state svg{width:48px;height:48px;margin:0 auto 16px;opacity:.4}
.empty-state p{font-size:15px;font-weight:500;color:#6b7280;margin-bottom:6px}
.empty-state span{font-size:13px}

/* ── Pagination ── */
.pagination{display:flex;align-items:center;gap:5px;flex-wrap:wrap}
.pagination a,.pagination span{display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:6px;font-size:13px;font-weight:500;border:1px solid #d1d5db;color:#374151;background:#fff;transition:all .15s}
.pagination a:hover{background:#f3f4f6;border-color:#9ca3af}
.pagination .active{background:#3b82f6;border-color:#3b82f6;color:#fff}
.pagination .disabled{opacity:.4;cursor:default}

/* ── Responsive ── */
@media(max-width:1024px){.stats-row{grid-template-columns:repeat(2,1fr)}}
@media(max-width:768px){.admin-sidebar{transform:translateX(-260px)}.admin-sidebar.open{transform:translateX(0)}.admin-main{margin-left:0}.stats-row{grid-template-columns:repeat(2,1fr)}.form-grid,.form-grid-3{grid-template-columns:1fr}.admin-content{padding:20px 16px}.admin-topbar{padding:0 16px}}
@media(max-width:480px){.stats-row{grid-column:1fr}}
</style>
</head>
<body>

<!-- ── SIDEBAR ── -->
<aside class="admin-sidebar" id="adminSidebar">
  <div class="sidebar-brand">
    <div class="brand-name">ISO<span>CITY</span></div>
    <div class="brand-sub">Admin Panel</div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Overview</div>
    <a href="<?= $_ab ?>/dashboard.php"
       class="sidebar-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      Dashboard
    </a>

    <div class="nav-section-label">Content</div>
    <a href="<?= $_ab ?>/products/index.php"
       class="sidebar-link <?= ($activeMenu ?? '') === 'products' ? 'active' : '' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
      Products
    </a>

    <a href="<?= $_ab ?>/categories/index.php"
       class="sidebar-link <?= ($activeMenu ?? '') === 'categories' ? 'active' : '' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
      Categories
    </a>

    <a href="<?= $_ab ?>/pages/index.php"
       class="sidebar-link <?= ($activeMenu ?? '') === 'pages' ? 'active' : '' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      Pages
    </a>

    <a href="<?= $_ab ?>/partners/index.php"
       class="sidebar-link <?= ($activeMenu ?? '') === 'partners' ? 'active' : '' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      Partners
    </a>

    <a href="<?= $_ab ?>/product-requests/index.php"
       class="sidebar-link <?= ($activeMenu ?? '') === 'product-requests' ? 'active' : '' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-9 5h16a2 2 0 002-2V7a2 2 0 00-2-2h-3.586a1 1 0 01-.707-.293l-1.414-1.414A1 1 0 0013.586 3h-3.172a1 1 0 00-.707.293L8.293 4.707A1 1 0 017.586 5H4a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
      Product Requests
    </a>

    <a href="<?= $_ab ?>/consultation-requests/index.php"
       class="sidebar-link <?= ($activeMenu ?? '') === 'consultation-requests' ? 'active' : '' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M9 20H4v-2a3 3 0 015.356-1.857M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
      Consultation Requests
    </a>

    <a href="<?= $_ab ?>/contact-messages/index.php"
       class="sidebar-link <?= ($activeMenu ?? '') === 'contact-messages' ? 'active' : '' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
      Contact Messages
    </a>

    <div class="nav-section-label">System</div>
    <a href="<?= $_ab ?>/settings/index.php"
       class="sidebar-link <?= ($activeMenu ?? '') === 'settings' ? 'active' : '' ?>">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/></svg>
      Settings
    </a>

    <div class="sidebar-divider"></div>
    <a href="<?= $_ab ?>/../" target="_blank"
       class="sidebar-link">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
      View Site
    </a>

    <a href="<?= $_ab ?>/logout.php"
       class="sidebar-link">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
      Logout
    </a>
  </nav>
</aside>

<!-- ── MAIN ── -->
<div class="admin-main">
  <header class="admin-topbar">
    <div class="topbar-left">
      <div class="page-title"><?= e($pageTitle ?? 'Admin') ?></div>
      <?php if (!empty($breadcrumb)): ?>
        <div class="page-breadcrumb"><?= e($breadcrumb) ?></div>
      <?php endif; ?>
    </div>
    <div class="topbar-right">
      <?php if ($_flash): ?>
        <div class="alert alert-<?= $_flash['type'] === 'success' ? 'success' : 'error' ?>" style="margin:0;padding:8px 14px">
          <?= e($_flash['message']) ?>
        </div>
      <?php endif; ?>
      <div class="topbar-admin-info">
        <div class="admin-avatar"><?= strtoupper(substr($_admin['name'] ?? 'A', 0, 1)) ?></div>
        <div class="admin-info-text">
          <div class="admin-name"><?= e($_admin['name'] ?? 'Admin') ?></div>
          <div class="admin-role"><?= e($_admin['role'] ?? 'admin') ?></div>
        </div>
      </div>
    </div>
  </header>

  <div class="admin-content">
    <?php if ($_flash && empty($_flash['_shown'])): ?>
      <div class="alert alert-<?= $_flash['type'] === 'success' ? 'success' : 'error' ?>">
        <?= e($_flash['message']) ?>
      </div>
    <?php endif; ?>
