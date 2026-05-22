<?php
if (!session_id()) session_start();
require_once dirname(__DIR__, 2) . '/config.php';
require_once dirname(__DIR__, 2) . '/functions.php';
require_once __DIR__ . '/auth.php';
$_admin_page = $admin_page ?? 'Dashboard';
$unread_msg  = db_fetch_one("SELECT COUNT(*) AS c FROM sc_messages WHERE is_read=0")['c'] ?? 0;
$unread_app  = db_fetch_one("SELECT COUNT(*) AS c FROM sc_applications WHERE app_status='pending'")['c'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?= h($_admin_page) ?> — Admin | <?= SITE_NAME ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
<style>
:root{--sc-dark:#1a1a2e;--sc-primary:#c0392b;--sc-light:#f4f6f9;--sc-sidebar-w:250px;}
*{font-family:'Poppins',sans-serif;}
body{background:var(--sc-light);min-height:100vh;}

/* ── Topbar ── */
.admin-topbar{height:60px;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,.12);display:flex;align-items:center;padding:0 20px;position:fixed;top:0;left:var(--sc-sidebar-w);right:0;z-index:1000;transition:left .3s;}
.admin-topbar .page-title{font-size:16px;font-weight:600;color:#333;flex:1;}
.admin-topbar .topbar-right{display:flex;align-items:center;gap:16px;}
.topbar-icon{position:relative;color:#555;font-size:18px;cursor:pointer;text-decoration:none;}
.topbar-icon .badge-count{position:absolute;top:-6px;right:-8px;background:var(--sc-primary);color:#fff;font-size:10px;padding:1px 5px;border-radius:10px;font-weight:600;}
.topbar-profile{display:flex;align-items:center;gap:8px;cursor:pointer;}
.topbar-avatar{width:36px;height:36px;border-radius:50%;background:var(--sc-primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:15px;}
.topbar-profile .name{font-size:13px;font-weight:500;color:#333;}
.topbar-profile .role{font-size:11px;color:#999;}
.profile-dropdown{position:absolute;top:50px;right:10px;background:#fff;border-radius:8px;box-shadow:0 4px 20px rgba(0,0,0,.15);min-width:180px;display:none;z-index:1001;}
.profile-dropdown.show{display:block;}
.profile-dropdown a{display:flex;align-items:center;gap:10px;padding:10px 16px;color:#333;font-size:13px;text-decoration:none;}
.profile-dropdown a:hover{background:#f8f9fa;color:var(--sc-primary);}
.profile-dropdown .dropdown-divider{margin:4px 0;border-color:#f0f0f0;}

/* ── Sidebar ── */
.admin-sidebar{width:var(--sc-sidebar-w);background:var(--sc-dark);position:fixed;top:0;left:0;bottom:0;z-index:1001;overflow-y:auto;transition:transform .3s;display:flex;flex-direction:column;}
.sidebar-brand{padding:0 20px;height:60px;display:flex;align-items:center;border-bottom:1px solid rgba(255,255,255,.08);}
.sidebar-brand img{max-height:42px;max-width:140px;object-fit:contain;}
.sidebar-brand span{color:#fff;font-size:13px;font-weight:600;margin-left:10px;line-height:1.3;}
.sidebar-nav{flex:1;padding:12px 0;}
.sidebar-nav .nav-label{color:rgba(255,255,255,.35);font-size:10px;font-weight:600;letter-spacing:1px;text-transform:uppercase;padding:12px 20px 4px;}
.sidebar-nav a{display:flex;align-items:center;gap:10px;padding:10px 20px;color:rgba(255,255,255,.7);font-size:13px;text-decoration:none;transition:all .2s;border-left:3px solid transparent;}
.sidebar-nav a:hover,.sidebar-nav a.active{color:#fff;background:rgba(255,255,255,.08);border-left-color:var(--sc-primary);}
.sidebar-nav a i{width:18px;font-size:14px;text-align:center;}
.sidebar-nav .badge-nav{margin-left:auto;background:var(--sc-primary);color:#fff;font-size:10px;padding:2px 7px;border-radius:10px;}

/* ── Main content ── */
.admin-main{margin-left:var(--sc-sidebar-w);padding-top:60px;min-height:100vh;}
.admin-content{padding:24px;}

/* ── Cards ── */
.stat-card{border:none;border-radius:10px;padding:20px;color:#fff;position:relative;overflow:hidden;}
.stat-card .icon{font-size:40px;opacity:.25;position:absolute;right:16px;top:16px;}
.stat-card h3{font-size:28px;font-weight:700;margin:0;}
.stat-card p{margin:4px 0 0;font-size:13px;opacity:.85;}
.card-red{background:linear-gradient(135deg,#c0392b,#e74c3c);}
.card-blue{background:linear-gradient(135deg,#2980b9,#3498db);}
.card-green{background:linear-gradient(135deg,#27ae60,#2ecc71);}
.card-orange{background:linear-gradient(135deg,#e67e22,#f39c12);}
.card-purple{background:linear-gradient(135deg,#8e44ad,#9b59b6);}
.card-teal{background:linear-gradient(135deg,#16a085,#1abc9c);}

/* ── Tables ── */
.admin-table{background:#fff;border-radius:10px;box-shadow:0 1px 6px rgba(0,0,0,.08);overflow:hidden;}
.admin-table .table{margin:0;}
.admin-table .table thead th{background:#f8f9fa;border-bottom:2px solid #dee2e6;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:#555;padding:12px 16px;}
.admin-table .table td{padding:12px 16px;vertical-align:middle;font-size:13px;}
.table-header{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #f0f0f0;}
.table-header h5{margin:0;font-size:15px;font-weight:600;color:#333;}

/* ── Forms ── */
.admin-card{background:#fff;border-radius:10px;box-shadow:0 1px 6px rgba(0,0,0,.08);padding:24px;}
.admin-card h5{font-size:15px;font-weight:600;color:#333;border-bottom:2px solid var(--sc-primary);padding-bottom:10px;margin-bottom:20px;}
.form-label{font-size:12px;font-weight:600;color:#555;text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px;}
.form-control:focus{border-color:var(--sc-primary);box-shadow:0 0 0 .2rem rgba(192,57,43,.2);}
.btn-sc{background:var(--sc-primary);border-color:var(--sc-primary);color:#fff;font-size:13px;padding:8px 20px;border-radius:6px;}
.btn-sc:hover{background:#a93226;border-color:#a93226;color:#fff;}
.badge-status-1{background:#d4edda;color:#155724;padding:3px 10px;border-radius:20px;font-size:11px;}
.badge-status-0{background:#f8d7da;color:#721c24;padding:3px 10px;border-radius:20px;font-size:11px;}

/* ── Flash messages ── */
.flash{padding:10px 16px;border-radius:6px;margin-bottom:16px;font-size:13px;}
.flash-success{background:#d4edda;color:#155724;border:1px solid #c3e6cb;}
.flash-error{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;}

/* ── Responsive ── */
.sidebar-toggle{display:none;background:none;border:none;font-size:20px;color:#555;cursor:pointer;}
@media(max-width:768px){
  .admin-sidebar{transform:translateX(-100%);}
  .admin-sidebar.open{transform:translateX(0);}
  .admin-topbar{left:0;}
  .admin-main{margin-left:0;}
  .sidebar-toggle{display:block;}
}
</style>
<?php if (isset($extra_css)) echo $extra_css; ?>
</head>
<body>

<!-- ══ SIDEBAR ══════════════════════════════════════════════ -->
<div class="admin-sidebar" id="adminSidebar">
  
  


  <nav class="sidebar-nav">
    <div class="nav-label"> <h4 style="color:white"> ADMIN PANEL</h4></div>
    <div class="nav-label">Main</div>
    <a href="<?= SITE_URL ?>/mdusc-admin/index.php" <?= ($admin_page??'')==='Dashboard'?'class="active"':'' ?>>
      <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>

    <div class="nav-label">Content</div>
    <a href="<?= SITE_URL ?>/mdusc-admin/pages.php" <?= ($admin_page??'')==='Pages'?'class="active"':'' ?>>
      <i class="fas fa-file-alt"></i> Pages
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/administration.php" <?= ($admin_page??'')==='Administration Page'?'class="active"':'' ?>>
      <i class="fas fa-users"></i> Administration
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/infrastructure.php" <?= ($admin_page??'')==='Infrastructure Page'?'class="active"':'' ?>>
      <i class="fas fa-building"></i> Infrastructure
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/banners.php" <?= ($admin_page??'')==='Banners'?'class="active"':'' ?>>
      <i class="fas fa-images"></i> Banners
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/notifications.php" <?= ($admin_page??'')==='Notifications'?'class="active"':'' ?>>
      <i class="fas fa-bell"></i> News & Announcements
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/gallery.php" <?= ($admin_page??'')==='Gallery'?'class="active"':'' ?>>
      <i class="fas fa-photo-video"></i> Gallery
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/downloads.php" <?= ($admin_page??'')==='Downloads'?'class="active"':'' ?>>
      <i class="fas fa-file-download"></i> Downloads
    </a>

    <div class="nav-label">Alumni</div>
    <a href="<?= SITE_URL ?>/mdusc-admin/alumni_committee.php" <?= ($admin_page??'')==='Alumni Committee'?'class="active"':'' ?>>
      <i class="fas fa-users"></i> Alumni Committee
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/notable_alumni.php" <?= ($admin_page??'')==='Notable Alumni'?'class="active"':'' ?>>
      <i class="fas fa-star"></i> Notable Alumni
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/messages.php?type=alumni" <?= ($admin_page??'')=='Messages' && ($_GET['type']??'')=='alumni'?'class="active"':''  ?>>
      <i class="fas fa-envelope"></i> Alumni Feedback
    </a>

    <div class="nav-label">People</div>
    <a href="<?= SITE_URL ?>/mdusc-admin/faculty.php" <?= ($admin_page??'')==='Faculty'?'class="active"':'' ?>>
      <i class="fas fa-chalkboard-teacher"></i> Faculty
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/departments.php" <?= ($admin_page??'')==='Departments'?'class="active"':'' ?>>
      <i class="fas fa-sitemap"></i> Departments
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/committees.php" <?= ($admin_page??'')==='Committees'?'class="active"':'' ?>>
      <i class="fas fa-users"></i> Committees
    </a>

    <div class="nav-label">Academics</div>
    <a href="<?= SITE_URL ?>/mdusc-admin/courses.php" <?= ($admin_page??'')==='Courses'?'class="active"':'' ?>>
      <i class="fas fa-graduation-cap"></i> Courses
    </a>

    <div class="nav-label">Inbox</div>
    <a href="<?= SITE_URL ?>/mdusc-admin/applications.php" <?= ($admin_page??'')==='Applications'?'class="active"':'' ?>>
      <i class="fas fa-address-card"></i> Applications
      <?php if ($unread_app > 0): ?>
      <span class="badge-nav"><?= $unread_app ?></span>
      <?php endif; ?>
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/messages.php" <?= ($admin_page??'')==='Messages'?'class="active"':'' ?>>
      <i class="fas fa-envelope"></i> Messages
      <?php if ($unread_msg > 0): ?>
      <span class="badge-nav"><?= $unread_msg ?></span>
      <?php endif; ?>
    </a>

    <div class="nav-label">System</div>
    <a href="<?= SITE_URL ?>/mdusc-admin/settings.php" <?= ($admin_page??'')==='Settings'?'class="active"':'' ?>>
      <i class="fas fa-cog"></i> Settings
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/change_password.php" <?= ($admin_page??'')==='Change Password'?'class="active"':'' ?>>
      <i class="fas fa-key"></i> Change Password
    </a>
    <a href="<?= SITE_URL ?>/mdusc-admin/logout.php">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </nav>
</div>

<!-- ══ TOPBAR ════════════════════════════════════════════════ -->
<div class="admin-topbar">
  <button class="sidebar-toggle mr-3" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
  <span class="page-title"><?= h($_admin_page) ?></span>
  <div class="topbar-right" style="position:relative;">
    <?php if ($unread_app > 0): ?>
    <a class="topbar-icon" href="<?= SITE_URL ?>/mdusc-admin/applications.php" title="Pending Applications">
      <i class="fas fa-address-card"></i>
      <span class="badge-count"><?= $unread_app ?></span>
    </a>
    <?php endif; ?>
    <?php if ($unread_msg > 0): ?>
    <a class="topbar-icon" href="<?= SITE_URL ?>/mdusc-admin/messages.php" title="Unread Messages">
      <i class="fas fa-envelope"></i>
      <span class="badge-count"><?= $unread_msg ?></span>
    </a>
    <?php endif; ?>
    <a href="<?= SITE_URL ?>" target="_blank" class="topbar-icon" title="View Site">
      <i class="fas fa-external-link-alt"></i>
    </a>
    <!-- Profile -->
    <div class="topbar-profile" onclick="toggleProfileDropdown()">
      <div class="topbar-avatar"><?= strtoupper(substr(admin_name(),0,1)) ?></div>
      <div>
        <div class="name"><?= h(admin_name()) ?></div>
        <div class="role"><?= ucfirst(admin_role()) ?></div>
      </div>
      <i class="fas fa-chevron-down ml-2" style="font-size:11px;color:#999;"></i>
    </div>
    <div class="profile-dropdown" id="profileDropdown">
      <a href="<?= SITE_URL ?>/mdusc-admin/change_password.php"><i class="fas fa-key"></i> Change Password</a>
      <div class="dropdown-divider"></div>
      <a href="<?= SITE_URL ?>/mdusc-admin/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
  </div>
</div>

<!-- ══ MAIN CONTENT WRAPPER ══════════════════════════════════ -->
<div class="admin-main">
<div class="admin-content">
<?php
// Flash messages
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
if ($flash): ?>
<div class="flash flash-<?= h($flash['type']) ?>"><?= h($flash['msg']) ?></div>
<?php endif; ?>