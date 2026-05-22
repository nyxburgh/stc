<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['delete'])) {
    $row = db_fetch_one("SELECT photo FROM sc_notable_alumni WHERE id=?", [(int)$_GET['delete']]);
    if ($row && $row['photo']) {
        $fp = UPLOADS_PATH . '/notable_alumni/' . $row['photo'];
        if (file_exists($fp)) unlink($fp);
    }
    db_execute("DELETE FROM sc_notable_alumni WHERE id=?", [(int)$_GET['delete']]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Member deleted.'];
    header('Location: notable_alumni.php'); exit;
}
if (isset($_GET['toggle'])) {
    db_execute("UPDATE sc_notable_alumni SET status=1-status WHERE id=?", [(int)$_GET['toggle']]);
    header('Location: notable_alumni.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = (int)($_POST['id'] ?? 0);
    $photo = $_POST['existing_photo'] ?? null;

    if (!empty($_FILES['photo']['name'])) {
        $up = upload_file($_FILES['photo'], 'notable_alumni', ALLOWED_IMG);
        if ($up['success']) {
            if ($id && $photo) { $old = UPLOADS_PATH.'/notable_alumni/'.$photo; if (file_exists($old)) unlink($old); }
            $photo = basename($up['path']);
        } else {
            $_SESSION['flash'] = ['type'=>'danger','msg'=>'Photo upload failed: '.$up['error']];
            header('Location: notable_alumni.php'); exit;
        }
    }

    $fields = [
        trim($_POST['name_en']),
        trim($_POST['name_ta']        ?? ''),
        trim($_POST['position_en']    ?? ''),
        trim($_POST['position_ta']    ?? ''),
        trim($_POST['description_en'] ?? ''),
        trim($_POST['description_ta'] ?? ''),
        trim($_POST['batch']          ?? ''),
        $photo,
        (int)($_POST['sort_order'] ?? 0),
    ];

    if ($id) {
        db_execute(
            "UPDATE sc_notable_alumni SET name_en=?,name_ta=?,position_en=?,position_ta=?,description_en=?,description_ta=?,batch=?,photo=?,sort_order=? WHERE id=?",
            array_merge($fields, [$id])
        );
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Notable alumni updated.'];
    } else {
        db_execute(
            "INSERT INTO sc_notable_alumni(name_en,name_ta,position_en,position_ta,description_en,description_ta,batch,photo,sort_order,status) VALUES(?,?,?,?,?,?,?,?,?,1)",
            $fields
        );
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Notable alumni added.'];
    }
    header('Location: notable_alumni.php'); exit;
}

$members = db_fetch_all("SELECT * FROM sc_notable_alumni ORDER BY sort_order, name_en");
$admin_page = 'Notable Alumni';
require_once __DIR__ . '/includes/header.php';

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
?>

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="mb-0"><i class="fas fa-star mr-2"></i>Notable Alumni</h5>
        <small class="text-muted"><?= count($members) ?> member<?= count($members)!=1?'s':'' ?></small>
    </div>
    <div>
        <a href="<?= SITE_URL ?>/notable_alumni.php" target="_blank" class="btn btn-outline-secondary btn-sm mr-2">
            <i class="fas fa-eye mr-1"></i>View Page
        </a>
        <button class="btn btn-sc btn-sm" data-toggle="modal" data-target="#modalMember">
            <i class="fas fa-plus mr-1"></i>Add Notable Alumni
        </button>
    </div>
</div>

<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
    <?= h($flash['msg']) ?><button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
<?php endif; ?>

<div class="admin-card">
    <?php if (empty($members)): ?>
    <div class="text-center py-5 text-muted">
        <i class="fas fa-star fa-3x mb-3 d-block"></i>No notable alumni yet. Click "Add Notable Alumni" to start.
    </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr><th width="60">Photo</th><th>Name</th><th>Current Position</th><th>Batch</th><th width="80">Sort</th><th width="90">Status</th><th width="100">Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($members as $m): ?>
            <tr>
                <td>
                    <?php $img = $m['photo'] ? UPLOADS_URL.'/notable_alumni/'.$m['photo'] : IMG_URL.'/person-placeholder.jpg'; ?>
                    <img src="<?= $img ?>" style="width:45px;height:55px;object-fit:cover;border-radius:4px;border:2px solid #eee;">
                </td>
                <td>
                    <strong><?= h($m['name_en']) ?></strong>
                    <?php if ($m['name_ta']): ?><br><small class="text-muted"><?= h($m['name_ta']) ?></small><?php endif; ?>
                </td>
                <td>
                    <?= h($m['position_en'] ?: '—') ?>
                    <?php if ($m['description_en']): ?>
                    <br><small class="text-muted"><?= h(mb_substr($m['description_en'],0,60)) ?>…</small>
                    <?php endif; ?>
                </td>
                <td><?= h($m['batch'] ?: '—') ?></td>
                <td><?= $m['sort_order'] ?></td>
                <td><span class="badge <?= $m['status']?'badge-success':'badge-secondary' ?>"><?= $m['status']?'Active':'Hidden' ?></span></td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary" onclick='editMember(<?= htmlspecialchars(json_encode($m)) ?>)'><i class="fas fa-edit"></i></button>
                    <a href="?toggle=<?= $m['id'] ?>" class="btn btn-sm btn-outline-<?= $m['status']?'warning':'success' ?> ml-1"><i class="fas fa-eye<?= $m['status']?'-slash':'' ?>"></i></a>
                    <a href="?delete=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger ml-1" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- Add/Edit Modal -->
<div class="modal fade" id="modalMember" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle"><i class="fas fa-star mr-2"></i>Add Notable Alumni</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="f_id" value="0">
                <input type="hidden" name="existing_photo" id="f_existing_photo">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <img id="photoPreview" src="<?= IMG_URL ?>/person-placeholder.jpg"
                                 style="width:100px;height:125px;object-fit:cover;border-radius:6px;border:3px solid #eee;margin-bottom:10px;">
                            <input type="file" name="photo" accept="image/*" class="form-control-file"
                                   onchange="previewPhoto(this)" style="font-size:12px;">
                            <small class="text-muted d-block mt-1">Recommended: 300×375px</small>
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Name (English) *</label>
                                        <input type="text" name="name_en" id="f_name_en" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Name (Tamil)</label>
                                        <input type="text" name="name_ta" id="f_name_ta" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Current Position (English)</label>
                                        <input type="text" name="position_en" id="f_pos_en" class="form-control" placeholder="e.g. Senior Engineer, TCS">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Current Position (Tamil)</label>
                                        <input type="text" name="position_ta" id="f_pos_ta" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Pass Out Batch</label>
                                        <input type="text" name="batch" id="f_batch" class="form-control" placeholder="e.g. 2018-2021">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">Sort Order</label>
                                        <input type="number" name="sort_order" id="f_sort" class="form-control" value="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Short Description (English)</label>
                        <textarea name="description_en" id="f_desc_en" class="form-control" rows="2" placeholder="Brief achievement or background..."></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Short Description (Tamil)</label>
                        <textarea name="description_ta" id="f_desc_ta" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sc" id="modalBtn">Add Notable Alumni</button>
                </div>
            </form>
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
function editMember(m) {
    document.getElementById('f_id').value             = m.id;
    document.getElementById('f_name_en').value        = m.name_en;
    document.getElementById('f_name_ta').value        = m.name_ta || '';
    document.getElementById('f_pos_en').value         = m.position_en || '';
    document.getElementById('f_pos_ta').value         = m.position_ta || '';
    document.getElementById('f_desc_en').value        = m.description_en || '';
    document.getElementById('f_desc_ta').value        = m.description_ta || '';
    document.getElementById('f_batch').value          = m.batch || '';
    document.getElementById('f_sort').value           = m.sort_order || 0;
    document.getElementById('f_existing_photo').value = m.photo || '';
    var img = m.photo ? '<?= UPLOADS_URL ?>/notable_alumni/' + m.photo : '<?= IMG_URL ?>/person-placeholder.jpg';
    document.getElementById('photoPreview').src = img;
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-edit mr-2"></i>Edit Notable Alumni';
    document.getElementById('modalBtn').textContent = 'Save Changes';
    $('#modalMember').modal('show');
}
$('#modalMember').on('hidden.bs.modal', function() {
    document.getElementById('f_id').value = 0;
    document.getElementById('f_existing_photo').value = '';
    document.getElementById('photoPreview').src = '<?= IMG_URL ?>/person-placeholder.jpg';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-star mr-2"></i>Add Notable Alumni';
    document.getElementById('modalBtn').textContent = 'Add Notable Alumni';
    this.querySelector('form').reset();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
