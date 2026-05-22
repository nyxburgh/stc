<?php
$admin_page = 'Dashboard';
require_once __DIR__ . '/includes/header.php';

$pages_count   = db_fetch_one("SELECT COUNT(*) AS c FROM sc_pages")['c'] ?? 0;
$banners_count = db_fetch_one("SELECT COUNT(*) AS c FROM sc_banners WHERE status=1")['c'] ?? 0;
$news_count    = db_fetch_one("SELECT COUNT(*) AS c FROM sc_notifications WHERE status=1")['c'] ?? 0;
$faculty_count = db_fetch_one("SELECT COUNT(*) AS c FROM sc_faculty WHERE status=1")['c'] ?? 0;
$courses_count = db_fetch_one("SELECT COUNT(*) AS c FROM sc_courses WHERE status=1")['c'] ?? 0;
$gallery_count = db_fetch_one("SELECT COUNT(*) AS c FROM sc_gallery_albums WHERE status=1")['c'] ?? 0;
$app_count     = db_fetch_one("SELECT COUNT(*) AS c FROM sc_applications")['c'] ?? 0;
$app_pending   = db_fetch_one("SELECT COUNT(*) AS c FROM sc_applications WHERE app_status='pending'")['c'] ?? 0;
$msg_count     = db_fetch_one("SELECT COUNT(*) AS c FROM sc_messages")['c'] ?? 0;
$msg_unread    = db_fetch_one("SELECT COUNT(*) AS c FROM sc_messages WHERE is_read=0")['c'] ?? 0;

$recent_apps   = db_fetch_all("SELECT a.*,c.name_en as course FROM sc_applications a LEFT JOIN sc_courses c ON c.id=a.course_id ORDER BY a.created_at DESC LIMIT 5");
$recent_msgs   = db_fetch_all("SELECT * FROM sc_messages ORDER BY created_at DESC LIMIT 5");
?>

<!-- Stat Cards -->
<div class="row mb-4">
  <?php
  $stats = [
    ['Pages',        $pages_count,   'fa-file-alt',          'card-blue',   'pages.php'],
    ['Banners',      $banners_count, 'fa-images',            'card-purple', 'banners.php'],
    ['News & Ann.',  $news_count,    'fa-bell',              'card-teal',   'notifications.php'],
    ['Faculty',      $faculty_count, 'fa-chalkboard-teacher','card-green',  'faculty.php'],
    ['Applications', $app_count,     'fa-address-card',      'card-red',    'applications.php'],
    ['Messages',     $msg_count,     'fa-envelope',          'card-orange', 'messages.php'],
  ];
  foreach ($stats as [$label,$val,$icon,$cls,$link]):
  ?>
  <div class="col-lg-2 col-md-4 col-6 mb-3">
    <a href="<?= SITE_URL ?>/mdusc-admin/<?= $link ?>" style="text-decoration:none;">
      <div class="stat-card <?= $cls ?>">
        <i class="fas <?= $icon ?> icon"></i>
        <h3><?= $val ?></h3>
        <p><?= $label ?></p>
      </div>
    </a>
  </div>
  <?php endforeach; ?>
</div>

<div class="row">
  <!-- Recent Applications -->
  <div class="col-lg-7 mb-4">
    <div class="admin-table">
      <div class="table-header">
        <h5><i class="fas fa-address-card mr-2 text-danger"></i>Recent Applications</h5>
        <span class="badge badge-warning"><?= $app_pending ?> Pending</span>
      </div>
      <table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Name</th><th>Course</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
          <?php if (!empty($recent_apps)): foreach ($recent_apps as $a): ?>
          <tr>
            <td><?= h($a['admission_no'] ?: $a['id']) ?></td>
            <td><a href="application_view.php?id=<?= $a['id'] ?>"><?= h($a['candidate_name']) ?></a></td>
            <td><?= h($a['course']) ?></td>
            <td>
              <?php
              $badge = ['pending'=>'warning','approved'=>'success','rejected'=>'danger'][$a['app_status']] ?? 'secondary';
              ?>
              <span class="badge badge-<?= $badge ?>"><?= ucfirst($a['app_status']) ?></span>
            </td>
            <td><?= date('d M Y', strtotime($a['created_at'])) ?></td>
          </tr>
          <?php endforeach; else: ?>
          <tr><td colspan="5" class="text-center text-muted py-3">No applications yet</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
      <div class="p-2 text-right border-top">
        <a href="applications.php" class="btn btn-sm btn-outline-danger">View All</a>
      </div>
    </div>
  </div>

  <!-- Recent Messages -->
  <div class="col-lg-5 mb-4">
    <div class="admin-table">
      <div class="table-header">
        <h5><i class="fas fa-envelope mr-2 text-warning"></i>Recent Messages</h5>
        <span class="badge badge-danger"><?= $msg_unread ?> Unread</span>
      </div>
      <table class="table table-hover mb-0">
        <thead><tr><th>Name</th><th>Subject</th><th>Date</th></tr></thead>
        <tbody>
          <?php if (!empty($recent_msgs)): foreach ($recent_msgs as $m): ?>
          <tr <?= !$m['is_read']?'style="font-weight:600;"':'' ?>>
            <td><?= h($m['name']) ?></td>
            <td><?= h(mb_substr($m['subject'],0,30)) ?></td>
            <td><?= date('d M', strtotime($m['created_at'])) ?></td>
          </tr>
          <?php endforeach; else: ?>
          <tr><td colspan="3" class="text-center text-muted py-3">No messages yet</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
      <div class="p-2 text-right border-top">
        <a href="messages.php" class="btn btn-sm btn-outline-warning">View All</a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
