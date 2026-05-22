<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Status update
if (isset($_POST['update_status'])) {
    db_execute("UPDATE sc_applications SET app_status=?,remarks=? WHERE id=?",[$_POST['app_status'],$_POST['remarks'],(int)$_POST['app_id']]);
    $_SESSION['flash']=['type'=>'success','msg'=>'Status updated.']; header('Location: applications.php'); exit;
}

$filter  = $_GET['status'] ?? 'all';
$search  = trim($_GET['q'] ?? '');
$where   = '1'; $params = [];
if ($filter !== 'all') { $where .= ' AND a.app_status=?'; $params[] = $filter; }
if ($search) { $where .= ' AND (a.candidate_name LIKE ? OR a.admission_no LIKE ? OR a.mobile LIKE ?)'; $s="%$search%"; $params=array_merge($params,[$s,$s,$s]); }

$apps = db_fetch_all("SELECT a.*,c.name_en as course FROM sc_applications a LEFT JOIN sc_courses c ON c.id=a.course_id WHERE $where ORDER BY a.created_at DESC LIMIT 100", $params);
$counts = [
    'all'              => db_fetch_one("SELECT COUNT(*) AS c FROM sc_applications")['c']??0,
    'pending'          => db_fetch_one("SELECT COUNT(*) AS c FROM sc_applications WHERE app_status='pending'")['c']??0,
    'payment_verified' => db_fetch_one("SELECT COUNT(*) AS c FROM sc_applications WHERE app_status='payment_verified'")['c']??0,
    'accepted'         => db_fetch_one("SELECT COUNT(*) AS c FROM sc_applications WHERE app_status='accepted'")['c']??0,
    'rejected'         => db_fetch_one("SELECT COUNT(*) AS c FROM sc_applications WHERE app_status='rejected'")['c']??0,
];
$admin_page = 'Applications';
require_once __DIR__ . '/includes/header.php';

?>
<!-- Filter Tabs -->
<div class="d-flex gap-2 mb-3 flex-wrap">
  <?php foreach(['all'=>'All','pending'=>'Pending','payment_verified'=>'Payment Verified','accepted'=>'Accepted','rejected'=>'Rejected'] as $k=>$l): ?>
  <a href="?status=<?= $k ?>" class="btn btn-sm <?= $filter===$k?'btn-sc':'btn-outline-secondary' ?>">
    <?= $l ?> <span class="badge badge-light ml-1"><?= $counts[$k] ?></span>
  </a>
  <?php endforeach; ?>
  <form class="ml-auto d-flex" method="GET">
    <input type="hidden" name="status" value="<?= h($filter) ?>">
    <input type="text" name="q" class="form-control form-control-sm" placeholder="Search name/no..." value="<?= h($search) ?>">
    <button type="submit" class="btn btn-sm btn-sc ml-2"><i class="fas fa-search"></i></button>
  </form>
</div>

<div class="admin-table">
  <div class="table-header"><h5><i class="fas fa-address-card mr-2"></i>Applications (<?= count($apps) ?>)</h5></div>
  <table class="table table-hover mb-0">
    <thead><tr><th>Adm No.</th><th>Name</th><th>Course</th><th>Mobile</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (empty($apps)): ?>
      <tr><td colspan="7" class="text-center text-muted py-4">No applications found</td></tr>
      <?php endif; ?>
      <?php foreach ($apps as $a): ?>
      <?php $badge=['pending'=>'warning','payment_verified'=>'info','accepted'=>'success','rejected'=>'danger'][$a['app_status']]??'secondary'; ?>
      <tr>
        <td><?= h($a['admission_no']?:'#'.$a['id']) ?></td>
        <td><a href="application_view.php?id=<?= $a['id'] ?>"><?= h($a['candidate_name']) ?></a></td>
        <td><?= h($a['course']) ?></td>
        <td><?= h($a['mobile']) ?></td>
        <td><span class="badge badge-<?= $badge ?>"><?= ucfirst($a['app_status']) ?></span></td>
        <td><?= date('d M Y', strtotime($a['created_at'])) ?></td>
        <td>
          <a href="application_view.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-sc"><i class="fas fa-eye"></i></a>
          <button class="btn btn-sm btn-outline-secondary ml-1" onclick="quickStatus(<?= $a['id'] ?>,'<?= $a['app_status'] ?>','<?= h(addslashes($a['remarks']??'')) ?>')">
            <i class="fas fa-edit"></i>
          </button>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Update Status</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
      <form method="POST">
        <div class="modal-body">
          <input type="hidden" name="app_id" id="modal_app_id">
          <div class="form-group"><label class="form-label">Status</label>
            <select name="app_status" id="modal_status" class="form-control">
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
          </div>
          <div class="form-group"><label class="form-label">Remarks</label>
            <textarea name="remarks" id="modal_remarks" class="form-control" rows="3"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" name="update_status" class="btn btn-sc">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php $extra_js='<script>
function quickStatus(id,status,remarks){
  document.getElementById("modal_app_id").value=id;
  document.getElementById("modal_status").value=status;
  document.getElementById("modal_remarks").value=remarks;
  $("#statusModal").modal("show");
}
</script>'; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
