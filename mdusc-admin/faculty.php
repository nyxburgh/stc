<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Delete
if (isset($_GET['delete'])) {
    $row = db_fetch_one("SELECT photo, specialization FROM sc_faculty WHERE id=?", [(int)$_GET['delete']]);
    if ($row) {
        if ($row['photo'])         { $f = UPLOADS_PATH.'/faculty/'.$row['photo'];         if(file_exists($f)) unlink($f); }
        if ($row['specialization'])  { $f = UPLOADS_PATH.'/faculty/'.$row['specialization'];   if(file_exists($f)) unlink($f); }
        if (!empty($row['profile_pdf_ta'])) { $f = UPLOADS_PATH.'/faculty/'.$row['profile_pdf_ta']; if(file_exists($f)) unlink($f); }
    }
    db_execute("DELETE FROM sc_faculty WHERE id=?", [(int)$_GET['delete']]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Faculty deleted.'];
    header('Location: faculty.php'); exit;
}

// Toggle
if (isset($_GET['toggle'])) {
    db_execute("UPDATE sc_faculty SET status=1-status WHERE id=?", [(int)$_GET['toggle']]);
    header('Location: faculty.php'); exit;
}

// Load for edit
$edit = null;
if (isset($_GET['edit'])) $edit = db_fetch_one("SELECT * FROM sc_faculty WHERE id=?", [(int)$_GET['edit']]);

// Save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = (int)($_POST['id'] ?? 0);
    $photo = $_POST['existing_photo'] ?? null;
    $pdf   = $_POST['existing_pdf']   ?? null;

    // Photo upload
    if (!empty($_FILES['photo']['name'])) {
        $up = upload_file($_FILES['photo'], 'faculty', ALLOWED_IMG);
        if ($up['success']) {
            if ($photo) { $f = UPLOADS_PATH.'/faculty/'.$photo; if(file_exists($f)) unlink($f); }
            $photo = basename($up['path']);
        }
    }

    // PDF EN upload
    if (!empty($_FILES['profile_pdf']['name'])) {
        $up = upload_file($_FILES['profile_pdf'], 'faculty', ['pdf']);
        if ($up['success']) {
            if ($pdf) { $f = UPLOADS_PATH.'/faculty/'.$pdf; if(file_exists($f)) unlink($f); }
            $pdf = basename($up['path']);
        } else {
            $_SESSION['flash'] = ['type'=>'danger','msg'=>'PDF upload failed: '.$up['error']];
            header('Location: faculty.php'.($id?"?edit=$id":'')); exit;
        }
    }
    // PDF TA upload
    $pdf_ta = $_POST['existing_pdf_ta'] ?? null;
    if (!empty($_FILES['profile_pdf_ta']['name'])) {
        $up = upload_file($_FILES['profile_pdf_ta'], 'faculty', ['pdf']);
        if ($up['success']) {
            if ($pdf_ta) { $f = UPLOADS_PATH.'/faculty/'.$pdf_ta; if(file_exists($f)) unlink($f); }
            $pdf_ta = basename($up['path']);
        }
    }

    $fields = [
        $_POST['dept_id'] ?: null,
        trim($_POST['name_en']),
        trim($_POST['name_ta']         ?? ''),
        trim($_POST['designation_en']  ?? ''),
        trim($_POST['designation_ta']  ?? ''),
        $photo,
        $pdf,
        $pdf_ta,
        (int)($_POST['sort_order'] ?? 0),
        (int)($_POST['status']     ?? 1),
    ];

    if ($id) {
        db_execute(
            "UPDATE sc_faculty SET dept_id=?,name_en=?,name_ta=?,designation_en=?,designation_ta=?,photo=?,specialization=?,profile_pdf_ta=?,sort_order=?,status=? WHERE id=?",
            array_merge($fields, [$id])
        );
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Faculty updated.'];
    } else {
        db_execute(
            "INSERT INTO sc_faculty(dept_id,name_en,name_ta,designation_en,designation_ta,photo,specialization,profile_pdf_ta,sort_order,status) VALUES(?,?,?,?,?,?,?,?,?,?)",
            $fields
        );
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Faculty added.'];
    }
    header('Location: faculty.php'); exit;
}

$depts   = db_fetch_all("SELECT * FROM sc_departments WHERE status=1 ORDER BY sort_order,title_en");
$faculty = db_fetch_all("SELECT f.*,d.title_en as dept FROM sc_faculty f LEFT JOIN sc_departments d ON d.id=f.dept_id ORDER BY f.sort_order,f.name_en");
$admin_page = 'Faculty';
require_once __DIR__ . '/includes/header.php';

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
?>

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="mb-0"><i class="fas fa-chalkboard-teacher mr-2"></i>Faculty</h5>
        <small class="text-muted"><?= count($faculty) ?> member<?= count($faculty)!=1?'s':'' ?></small>
    </div>
    <div>
        <a href="<?= SITE_URL ?>/faculty.php" target="_blank" class="btn btn-outline-secondary btn-sm mr-2">
            <i class="fas fa-eye mr-1"></i>View Page
        </a>
        <a href="faculty.php" class="btn btn-sc btn-sm"><i class="fas fa-plus mr-1"></i>Add Faculty</a>
    </div>
</div>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
    <?= h($flash['msg']) ?><button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
<?php endif; ?>

<div class="row">
    <!-- Form -->
    <div class="col-lg-4">
        <div class="admin-card">
            <h5><i class="fas fa-<?= $edit?'edit':'user-plus' ?> mr-2"></i><?= $edit?'Edit Faculty':'Add Faculty' ?></h5>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
                <input type="hidden" name="existing_photo" value="<?= h($edit['photo']??'') ?>">
                <input type="hidden" name="existing_pdf"    value="<?= h($edit['specialization']??'') ?>">
                <input type="hidden" name="existing_pdf_ta" value="<?= h($edit['profile_pdf_ta']??'') ?>">

                <!-- Photo preview -->
                <div class="text-center mb-3">
                    <?php $thumb = !empty($edit['photo']) ? UPLOADS_URL.'/faculty/'.$edit['photo'] : IMG_URL.'/person-placeholder.jpg'; ?>
                    <img id="photoPreview" src="<?= $thumb ?>"
                         style="width:100px;height:125px;object-fit:cover;border-radius:6px;border:3px solid #eee;">
                </div>

                <div class="form-group">
                    <label class="form-label">Photo</label>
                    <input type="file" name="photo" accept="image/*" class="form-control-file"
                           onchange="previewPhoto(this)">
                    <small class="text-muted">Recommended: 300×375px</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Department</label>
                    <select name="dept_id" class="form-control">
                        <option value="">— None —</option>
                        <?php foreach($depts as $d): ?>
                        <option value="<?= $d['id'] ?>" <?= ($edit['dept_id']??'')==$d['id']?'selected':'' ?>>
                            <?= h($d['title_en']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Name (English) *</label>
                    <input type="text" name="name_en" class="form-control" required
                           value="<?= h($edit['name_en']??'') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Name (Tamil)</label>
                    <input type="text" name="name_ta" class="form-control"
                           value="<?= h($edit['name_ta']??'') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Designation (English)</label>
                    <input type="text" name="designation_en" class="form-control"
                           value="<?= h($edit['designation_en']??'') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Designation (Tamil)</label>
                    <input type="text" name="designation_ta" class="form-control"
                           value="<?= h($edit['designation_ta']??'') ?>">
                </div>

                <!-- PDF Profile EN -->
                <div class="form-group">
                    <label class="form-label">Profile PDF (English)</label>
                    <input type="file" name="profile_pdf" accept=".pdf" class="form-control-file">
                    <?php if (!empty($edit['specialization'])): ?>
                    <div class="mt-1">
                        <a href="<?= UPLOADS_URL ?>/faculty/<?= h($edit['specialization']) ?>" target="_blank"
                           class="btn btn-sm btn-outline-success">
                            <i class="fas fa-file-pdf mr-1"></i>EN PDF
                        </a>
                        <small class="text-muted ml-1">Upload new to replace</small>
                    </div>
                    <?php endif; ?>
                </div>
                <!-- PDF Profile TA -->
                <div class="form-group">
                    <label class="form-label">Profile PDF (Tamil)</label>
                    <input type="file" name="profile_pdf_ta" accept=".pdf" class="form-control-file">
                    <?php if (!empty($edit['profile_pdf_ta'])): ?>
                    <div class="mt-1">
                        <a href="<?= UPLOADS_URL ?>/faculty/<?= h($edit['profile_pdf_ta']) ?>" target="_blank"
                           class="btn btn-sm btn-outline-warning">
                            <i class="fas fa-file-pdf mr-1"></i>TA PDF
                        </a>
                        <small class="text-muted ml-1">Upload new to replace</small>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="<?= (int)($edit['sort_order']??0) ?>">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="1" <?= ($edit['status']??1)?'selected':'' ?>>Active</option>
                                <option value="0" <?= isset($edit) && !$edit['status']?'selected':'' ?>>Hidden</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-sc btn-block">
                    <i class="fas fa-save mr-1"></i><?= $edit?'Save Changes':'Add Faculty' ?>
                </button>
                <?php if ($edit): ?>
                <a href="faculty.php" class="btn btn-outline-secondary btn-block mt-2">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- List -->
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr><th width="55">Photo</th><th>Name</th><th>Designation</th><th>Dept</th><th width="70">Profile</th><th width="90">Actions</th></tr>
                    </thead>
                    <tbody>
                    <?php if (empty($faculty)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No faculty added yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($faculty as $f): ?>
                    <tr <?= !$f['status']?'style="opacity:.5;"':'' ?>>
                        <td>
                            <?php if ($f['photo']): ?>
                            <img src="<?= UPLOADS_URL ?>/faculty/<?= h($f['photo']) ?>"
                                 style="width:42px;height:52px;object-fit:cover;border-radius:4px;border:2px solid #eee;">
                            <?php else: ?>
                            <div style="width:42px;height:52px;border-radius:4px;background:#014406;color:#fdbe33;
                                        display:flex;align-items:center;justify-content:center;font-weight:700;font-size:16px;">
                                <?= strtoupper(substr($f['name_en'],0,1)) ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= h($f['name_en']) ?></strong>
                            <?php if ($f['name_ta']): ?><br><small class="text-muted"><?= h($f['name_ta']) ?></small><?php endif; ?>
                        </td>
                        <td><?= h($f['designation_en'] ?: '—') ?></td>
                        <td><small><?= h($f['dept'] ?: '—') ?></small></td>
                        <td>
                            <?php if ($f['specialization']): ?>
                            <a href="<?= UPLOADS_URL ?>/faculty/<?= h($f['specialization']) ?>" target="_blank"
                               class="btn btn-sm btn-outline-danger btn-xs" title="EN PDF">EN</a>
                            <?php endif; ?>
                            <?php if (!empty($f['profile_pdf_ta'])): ?>
                            <a href="<?= UPLOADS_URL ?>/faculty/<?= h($f['profile_pdf_ta']) ?>" target="_blank"
                               class="btn btn-sm btn-outline-warning btn-xs" title="TA PDF">TA</a>
                            <?php endif; ?>
                            <?php if (!$f['specialization'] && empty($f['profile_pdf_ta'])): ?>
                            <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?edit=<?= $f['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-edit"></i></a>
                            <a href="?toggle=<?= $f['id'] ?>" class="btn btn-sm btn-outline-<?= $f['status']?'warning':'success' ?> ml-1">
                                <i class="fas fa-eye<?= $f['status']?'-slash':'' ?>"></i>
                            </a>
                            <a href="?delete=<?= $f['id'] ?>" class="btn btn-sm btn-outline-danger ml-1"
                               onclick="return confirm('Delete <?= h($f['name_en']) ?>?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var r = new FileReader();
        r.onload = function(e) { document.getElementById('photoPreview').src = e.target.result; };
        r.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
