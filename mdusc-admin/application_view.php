<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

$id  = (int)($_GET['id'] ?? 0);
$app = db_fetch_one("SELECT a.*,c.name_en as course FROM sc_applications a LEFT JOIN sc_courses c ON c.id=a.course_id WHERE a.id=?",[$id]);
if (!$app) { header('Location: applications.php'); exit; }

if ($_SERVER['REQUEST_METHOD']==='POST') {
    db_execute(
        "UPDATE sc_applications SET app_status=?,remarks=?,admission_no=? WHERE id=?",
        [$_POST['app_status'], $_POST['remarks'], $_POST['admission_no'], $id]
    );
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Status updated.'];
    header('Location: ?id='.$id); exit;
}

$statuses = [
    'pending'          => ['label'=>'Pending',           'badge'=>'warning'],
    'payment_verified' => ['label'=>'Payment Verified',  'badge'=>'info'],
    'accepted'         => ['label'=>'Accepted',          'badge'=>'success'],
    'rejected'         => ['label'=>'Rejected',          'badge'=>'danger'],
];
$cur    = $statuses[$app['app_status']] ?? ['label'=>ucfirst($app['app_status']),'badge'=>'secondary'];
$is_scst = ($app['caste'] == 1);
$admin_page = 'Applications';
require_once __DIR__ . '/includes/header.php';

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$caste_labels = [1=>'SC/SCA/ST',2=>'MBC/DNC',3=>'BC',4=>'OC'];
$religion_labels = [1=>'Hindu',2=>'Muslim',3=>'Christian',4=>'Others'];
?>

<style>
@media print {
    .admin-sidebar, .admin-topbar, .col-lg-4, .no-print { display: none !important; }
    .col-lg-8 { width: 100% !important; max-width: 100% !important; flex: 0 0 100% !important; }
    .admin-card { box-shadow: none !important; border: 1px solid #ddd !important; }
    body { background: #fff !important; }
}
</style>
<div class="mb-3 d-flex align-items-center justify-content-between no-print">
    <a href="applications.php" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left mr-1"></i>Back
    </a>
    <div style="display:flex;align-items:center;gap:10px;">
        <span class="badge badge-<?= $cur['badge'] ?> px-3 py-2" style="font-size:13px;">
            <?= $cur['label'] ?>
        </span>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-print mr-1"></i>Print Application
        </button>
    </div>
</div>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
    <?= h($flash['msg']) ?><button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
<?php endif; ?>

<div class="row">
  <!-- Left: Application Details -->
  <div class="col-lg-8">


    <!-- Print Header (visible only on print) -->
    <div style="display:none;" id="printHeader">
        <div class="admin-card mb-3 text-center">
            <div style="font-size:20px;font-weight:700;color:#014406;">Madurai Senthamil College</div>
            <div style="font-size:13px;color:#888;">Application Form — Academic Year <?= h($app['academic_year'] ?? '') ?></div>
            <hr>
        </div>
    </div>
    <style>@media print { #printHeader { display:block !important; } }</style>
    <!-- Personal -->
    <div class="admin-card mb-3">
      <div class="d-flex align-items-center mb-3">
        <?php if ($app['photo_path']): ?>
        <img src="<?= UPLOADS_URL ?>/applications/<?= h($app['photo_path'] ?? '') ?>"
             style="width:80px;height:100px;object-fit:cover;border-radius:6px;border:3px solid #eee;margin-right:16px;">
        <?php else: ?>
        <div style="width:80px;height:100px;background:#f0f0f0;border-radius:6px;margin-right:16px;
                    display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-user" style="font-size:36px;color:#ccc;"></i>
        </div>
        <?php endif; ?>
        <div>
            <h5 class="mb-1"><?= h($app['candidate_name'] ?? '') ?></h5>
            <div style="font-size:13px;color:#555;"><?= h($app['course'] ?? '') ?></div>
            <div style="font-size:12px;color:#888;margin-top:4px;">
                Applied: <?= date('d M Y', strtotime($app['created_at'])) ?> &nbsp;|&nbsp;
                <?= h($app['academic_year'] ?? '') ?>
            </div>
            <?php if ($app['admission_no']): ?>
            <div style="font-size:12px;font-weight:700;color:#014406;margin-top:4px;">
                App No: <?= h($app['admission_no'] ?? '') ?>
            </div>
            <?php endif; ?>
        </div>
      </div>
      <div class="row" style="font-size:13px;">
        <div class="col-md-6">
            <table class="table table-sm table-borderless mb-0">
                <tr><th style="width:42%;color:#888;font-weight:600;">Father</th><td><?= h($app['father_name'] ?? '') ?></td></tr>
                <tr><th style="color:#888;font-weight:600;">Mother</th><td><?= h($app['mother_name'] ?? '') ?></td></tr>
                <tr><th style="color:#888;font-weight:600;">DOB</th><td><?= $app['dob'] ? date('d M Y', strtotime($app['dob'])) : '—' ?></td></tr>
                <tr><th style="color:#888;font-weight:600;">Gender</th><td><?= ucfirst($app['gender']??'—') ?></td></tr>
                <tr><th style="color:#888;font-weight:600;">Email</th><td><?= h($app['email'] ?? '') ?></td></tr>
                <tr><th style="color:#888;font-weight:600;">Mobile</th><td><?= h($app['mobile'] ?? '') ?></td></tr>
            </table>
        </div>
        <div class="col-md-6">
            <table class="table table-sm table-borderless mb-0">
                <tr><th style="width:42%;color:#888;font-weight:600;">Religion</th><td><?= $religion_labels[$app['religion']] ?? '—' ?></td></tr>
                <tr><th style="color:#888;font-weight:600;">Caste</th><td><?= $caste_labels[$app['caste']] ?? '—' ?></td></tr>
                <tr><th style="color:#888;font-weight:600;">Caste Name</th><td><?= h($app['caste_name'] ?? '') ?></td></tr>
                <tr><th style="color:#888;font-weight:600;">Cert No</th><td><?= h($app['caste_cert_no'] ?? '') ?></td></tr>
                <tr><th style="color:#888;font-weight:600;">Occupation</th><td><?= h($app['fathers_occupation'] ?? '') ?></td></tr>
                <tr><th style="color:#888;font-weight:600;">Income</th><td><?= h($app['annual_income'] ?? '') ?></td></tr>
            </table>
        </div>
        <div class="col-12">
            <table class="table table-sm table-borderless mb-0">
                <tr><th style="width:20%;color:#888;font-weight:600;">Address</th><td><?= h($app['address'] ?? '') ?> — <?= h($app['pincode'] ?? '') ?></td></tr>
                <tr><th style="color:#888;font-weight:600;">Institution</th><td><?= h($app['last_institution'] ?? '') ?></td></tr>
            </table>
        </div>
      </div>
    </div>

    <!-- Payment / Certificate -->
    <div class="admin-card mb-3">
        <h6 style="font-weight:700;margin-bottom:14px;">
            <?= $is_scst ? '📄 Community Certificate' : '💳 Payment Details' ?>
        </h6>
        <?php if ($is_scst): ?>
            <?php if ($app['community_cert']): ?>
            <a href="<?= UPLOADS_URL ?>/applications/<?= h($app['community_cert'] ?? '') ?>" target="_blank"
               class="btn btn-sm btn-outline-success">
                <i class="fas fa-file-alt mr-1"></i>View Community Certificate
            </a>
            <?php else: ?>
            <span class="text-danger"><i class="fas fa-exclamation-triangle mr-1"></i>Certificate not uploaded yet.</span>
            <?php endif; ?>
        <?php else: ?>
        <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
            <tr>
                <th style="width:30%;color:#888;font-weight:600;">Fee Amount</th>
                <td style="font-weight:700;color:#014406;">₹200</td>
            </tr>
            <tr>
                <th style="color:#888;font-weight:600;">RRN / Reference</th>
                <td><?= $app['rrn_number'] ? '<strong>'.h($app['rrn_number'] ?? '').'</strong>' : '<span class="text-warning">Not entered</span>' ?></td>
            </tr>
            <tr>
                <th style="color:#888;font-weight:600;">Payment Date</th>
                <td><?= $app['rrn_date'] ? date('d M Y', strtotime($app['rrn_date'])) : '—' ?></td>
            </tr>
        </table>
        <?php endif; ?>
    </div>

    <!-- Academic Marks -->
    <div class="admin-card">
        <h6 style="font-weight:700;margin-bottom:14px;">📊 Academic Marks</h6>
        <div class="table-responsive">
        <table class="table table-sm table-bordered mb-0" style="font-size:13px;">
            <thead style="background:#014406;color:#fff;">
                <tr>
                    <th>#</th><th>Marks Obtained</th><th>Max Marks</th>
                    <th>Year</th><th>Reg No.</th><th>Attempts</th>
                </tr>
            </thead>
            <tbody>
            <?php for ($i=1;$i<=6;$i++): ?>
            <?php if (!$app["mark_obtained_$i"] && !$app["reg_no_$i"]) continue; ?>
            <tr>
                <td><?= $i ?></td>
                <td><?= $app["mark_obtained_$i"] ?></td>
                <td><?= $app["max_mark_$i"] ?></td>
                <td><?= $app["yop_$i"] ?></td>
                <td><?= h((string)($app["reg_no_$i"] ?? '')) ?></td>
                <td><?= $app["attempts_$i"] ?></td>
            </tr>
            <?php endfor; ?>
            <tr style="background:#e8f5e9;font-weight:700;">
                <td colspan="2">Total</td>
                <td colspan="2"><?= $app['total_obtained'] ?> / <?= $app['total_mark'] ?></td>
                <td colspan="2">
                    <?php if ($app['total_mark'] > 0): ?>
                    <?= round($app['total_obtained']/$app['total_mark']*100, 1) ?>%
                    <?php endif; ?>
                </td>
            </tr>
            </tbody>
        </table>
        </div>
    </div>

  </div><!-- /col-lg-8 -->

  <!-- Right: Actions -->
  <div class="col-lg-4">

    <!-- Status Update -->
    <div class="admin-card mb-3">
        <h5 style="font-weight:700;margin-bottom:16px;">Update Status</h5>

        <?php if ($is_scst && !$app['community_cert']): ?>
        <div class="alert alert-warning py-2" style="font-size:12px;">
            <i class="fas fa-exclamation-triangle mr-1"></i>
            SC/ST student — community certificate not yet uploaded.
        </div>
        <?php endif; ?>

        <?php if (!$is_scst && !$app['rrn_number']): ?>
        <div class="alert alert-warning py-2" style="font-size:12px;">
            <i class="fas fa-exclamation-triangle mr-1"></i>
            RRN not entered. Verify payment before approving.
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label" style="font-size:13px;font-weight:600;">Admission No.</label>
                <input type="text" name="admission_no" class="form-control form-control-sm"
                       value="<?= h($app['admission_no'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label" style="font-size:13px;font-weight:600;">Status</label>
                <select name="app_status" class="form-control form-control-sm">
                    <?php foreach($statuses as $v => $st): ?>
                    <option value="<?= $v ?>" <?= $app['app_status']===$v?'selected':'' ?>>
                        <?= $st['label'] ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted" style="font-size:11px;margin-top:4px;display:block;">
                    Pending → Payment Verified → Accepted
                </small>
            </div>
            <div class="form-group">
                <label class="form-label" style="font-size:13px;font-weight:600;">Remarks</label>
                <textarea name="remarks" class="form-control form-control-sm" rows="3"><?= h($app['remarks'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-sc btn-block">
                <i class="fas fa-save mr-1"></i>Update Status
            </button>
        </form>
    </div>

    <!-- Quick Info -->
    <div class="admin-card">
        <h6 style="font-weight:700;margin-bottom:12px;">Quick Info</h6>
        <table class="table table-sm table-borderless mb-0" style="font-size:12px;">
            <tr>
                <td style="color:#888;">Special</td>
                <td>
                    <?php
                    $flags = [];
                    if ($app['is_handicapped'])  $flags[] = 'Handicapped';
                    if ($app['is_ex_armyman'])   $flags[] = 'Ex-Army';
                    if ($app['is_andaman'])      $flags[] = 'Andaman';
                    if ($app['is_sports_quota']) $flags[] = 'Sports';
                    echo $flags ? implode(', ', $flags) : '—';
                    ?>
                </td>
            </tr>
            <tr><td style="color:#888;">Fee</td>
                <td><?= $is_scst ? '<span class="badge badge-success">NIL (SC/ST)</span>' : '₹200' ?></td>
            </tr>
            <tr><td style="color:#888;">Submitted</td>
                <td><?= date('d M Y H:i', strtotime($app['created_at'])) ?></td>
            </tr>
        </table>
    </div>

  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
