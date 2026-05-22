<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

// ── Load page record first (needed by all POST handlers) ───
$page = db_fetch_one("SELECT * FROM sc_pages WHERE slug='alumni_committee'");
if (!$page) {
    db_execute("INSERT INTO sc_pages(slug,page_name,title_en,title_ta,template) VALUES('alumni_committee','Alumni Committee','Alumni Committee','பழைய மாணவர் குழு','page')");
    $page = db_fetch_one("SELECT * FROM sc_pages WHERE slug='alumni_committee'");
}

// ── Save page content ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_content'])) {
    db_execute("UPDATE sc_pages SET title_en=?,title_ta=?,content_en=?,content_ta=? WHERE id=?",
        [trim($_POST['title_en']), trim($_POST['title_ta']??''), $_POST['content_en']??'', $_POST['content_ta']??'', (int)$page['id']]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Page content updated.'];
    header('Location: alumni_committee.php'); exit;
}

// ── Delete ────────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    $row = db_fetch_one("SELECT photo FROM sc_alumni_committee WHERE id=?", [(int)$_GET['delete']]);
    if ($row && $row['photo']) {
        $fp = UPLOADS_PATH . '/alumni_committee/' . $row['photo'];
        if (file_exists($fp)) unlink($fp);
    }
    db_execute("DELETE FROM sc_alumni_committee WHERE id=?", [(int)$_GET['delete']]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Member deleted.'];
    header('Location: alumni_committee.php'); exit;
}

// ── Toggle status ─────────────────────────────────────────────
if (isset($_GET['toggle'])) {
    db_execute("UPDATE sc_alumni_committee SET status=1-status WHERE id=?", [(int)$_GET['toggle']]);
    header('Location: alumni_committee.php'); exit;
}

// ── Add / Edit member ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['save_content'])) {
    $id    = (int)($_POST['id'] ?? 0);
    $photo = $_POST['existing_photo'] ?? null;

    if (!empty($_FILES['photo']['name'])) {
        $up = upload_file($_FILES['photo'], 'alumni_committee', ALLOWED_IMG);
        if ($up['success']) {
            // Delete old photo on edit
            if ($id && $photo) {
                $old = UPLOADS_PATH . '/alumni_committee/' . $photo;
                if (file_exists($old)) unlink($old);
            }
            $photo = basename($up['path']);
        } else {
            $_SESSION['flash'] = ['type'=>'danger','msg'=>'Photo upload failed: '.$up['error']];
            header('Location: alumni_committee.php'); exit;
        }
    }

    $fields = [
        trim($_POST['name_en']),
        trim($_POST['name_ta']        ?? ''),
        trim($_POST['designation_en'] ?? ''),
        trim($_POST['designation_ta'] ?? ''),
        $photo,
        (int)($_POST['sort_order'] ?? 0),
    ];

    if ($id) {
        db_execute(
            "UPDATE sc_alumni_committee SET name_en=?,name_ta=?,designation_en=?,designation_ta=?,photo=?,sort_order=? WHERE id=?",
            array_merge($fields, [$id])
        );
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Member updated.'];
    } else {
        db_execute(
            "INSERT INTO sc_alumni_committee(name_en,name_ta,designation_en,designation_ta,photo,sort_order,status) VALUES(?,?,?,?,?,?,1)",
            $fields
        );
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Member added.'];
    }
    header('Location: alumni_committee.php'); exit;
}

// ── Page content (intro text) ─────────────────────────────────



$members = db_fetch_all("SELECT * FROM sc_alumni_committee ORDER BY sort_order, name_en");
$admin_page = 'Alumni Committee';
require_once __DIR__ . '/includes/header.php';

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
?>

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="mb-0"><i class="fas fa-users mr-2"></i>Alumni Committee</h5>
        <small class="text-muted"><?= count($members) ?> member<?= count($members)!=1?'s':'' ?></small>
    </div>
    <div>
        <button class="btn btn-outline-secondary btn-sm mr-2" data-toggle="modal" data-target="#modalContent">
            <i class="fas fa-file-alt mr-1"></i>Page Content
        </button>
        <a href="<?= SITE_URL ?>/alumni_committee.php" target="_blank" class="btn btn-outline-secondary btn-sm mr-2">
            <i class="fas fa-eye mr-1"></i>View Page
        </a>
        <button class="btn btn-sc btn-sm" data-toggle="modal" data-target="#modalMember">
            <i class="fas fa-plus mr-1"></i>Add Member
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
        <i class="fas fa-users fa-3x mb-3 d-block"></i>No members yet. Click "Add Member" to start.
    </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr><th width="60">Photo</th><th>Name</th><th>Designation</th><th width="80">Sort</th><th width="90">Status</th><th width="100">Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($members as $m): ?>
            <tr>
                <td>
                    <?php $img = $m['photo'] ? UPLOADS_URL.'/alumni_committee/'.$m['photo'] : IMG_URL.'/person-placeholder.jpg'; ?>
                    <img src="<?= $img ?>" style="width:45px;height:55px;object-fit:cover;border-radius:4px;border:2px solid #eee;">
                </td>
                <td>
                    <strong><?= h($m['name_en']) ?></strong>
                    <?php if ($m['name_ta']): ?><br><small class="text-muted"><?= h($m['name_ta']) ?></small><?php endif; ?>
                </td>
                <td>
                    <?= h($m['designation_en'] ?: '—') ?>
                    <?php if ($m['designation_ta']): ?><br><small class="text-muted"><?= h($m['designation_ta']) ?></small><?php endif; ?>
                </td>
                <td><?= $m['sort_order'] ?></td>
                <td>
                    <span class="badge <?= $m['status']?'badge-success':'badge-secondary' ?>">
                        <?= $m['status']?'Active':'Hidden' ?>
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary" onclick='editMember(<?= htmlspecialchars(json_encode($m)) ?>)' title="Edit"><i class="fas fa-edit"></i></button>
                    <a href="?toggle=<?= $m['id'] ?>" class="btn btn-sm btn-outline-<?= $m['status']?'warning':'success' ?> ml-1" title="Toggle"><i class="fas fa-eye<?= $m['status']?'-slash':'' ?>"></i></a>
                    <a href="?delete=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger ml-1" onclick="return confirm('Delete this member?')" title="Delete"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- Add/Edit Member Modal -->
<div class="modal fade" id="modalMember" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMemberTitle"><i class="fas fa-user-plus mr-2"></i>Add Member</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="f_id" value="0">
                <input type="hidden" name="existing_photo" id="f_existing_photo">
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img id="photoPreview" src="<?= IMG_URL ?>/person-placeholder.jpg"
                             style="width:100px;height:125px;object-fit:cover;border-radius:6px;border:3px solid #eee;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Photo <small class="text-muted">(Recommended: 300×375px)</small></label>
                        <input type="file" name="photo" accept="image/*" class="form-control-file"
                               onchange="previewPhoto(this)">
                    </div>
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
                                <label class="form-label">Designation (English)</label>
                                <input type="text" name="designation_en" id="f_desig_en" class="form-control" placeholder="e.g. President">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Designation (Tamil)</label>
                                <input type="text" name="designation_ta" id="f_desig_ta" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Sort Order</label>
                                <input type="number" name="sort_order" id="f_sort" class="form-control" value="0">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sc" id="modalMemberBtn">Add Member</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Page Content Modal -->
<div class="modal fade" id="modalContent" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-file-alt mr-2"></i>Page Intro Content</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Title (English)</label>
                                <input type="text" name="title_en" class="form-control" value="<?= h($page['title_en']??'Alumni Committee') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Title (Tamil)</label>
                                <input type="text" name="title_ta" class="form-control" value="<?= h($page['title_ta']??'') ?>">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Content (English)</label>
                        <textarea name="content_en" class="editor-textarea" style="min-height:180px;"><?= htmlspecialchars($page['content_en']??'') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Content (Tamil)</label>
                        <textarea name="content_ta" class="editor-textarea" style="min-height:120px;"><?= htmlspecialchars($page['content_ta']??'') ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="save_content" class="btn btn-sc">Save Content</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.editor-textarea{width:100%;font-family:'Courier New',monospace;font-size:13px;padding:10px 12px;border:1.5px solid #ddd;border-radius:6px;resize:vertical;background:#fafafa;}
.editor-textarea:focus{outline:none;border-color:#014406;background:#fff;}
</style>
<script>
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var r = new FileReader();
        r.onload = function(e) { document.getElementById('photoPreview').src = e.target.result; };
        r.readAsDataURL(input.files[0]);
    }
}
function editMember(m) {
    document.getElementById('f_id').value            = m.id;
    document.getElementById('f_name_en').value       = m.name_en;
    document.getElementById('f_name_ta').value       = m.name_ta || '';
    document.getElementById('f_desig_en').value      = m.designation_en || '';
    document.getElementById('f_desig_ta').value      = m.designation_ta || '';
    document.getElementById('f_sort').value          = m.sort_order || 0;
    document.getElementById('f_existing_photo').value = m.photo || '';
    var img = m.photo ? '<?= UPLOADS_URL ?>/alumni_committee/' + m.photo : '<?= IMG_URL ?>/person-placeholder.jpg';
    document.getElementById('photoPreview').src = img;
    document.getElementById('modalMemberTitle').innerHTML = '<i class="fas fa-user-edit mr-2"></i>Edit Member';
    document.getElementById('modalMemberBtn').textContent = 'Save Changes';
    $('#modalMember').modal('show');
}
$('#modalMember').on('hidden.bs.modal', function() {
    document.getElementById('f_id').value = 0;
    document.getElementById('f_existing_photo').value = '';
    document.getElementById('photoPreview').src = '<?= IMG_URL ?>/person-placeholder.jpg';
    document.getElementById('modalMemberTitle').innerHTML = '<i class="fas fa-user-plus mr-2"></i>Add Member';
    document.getElementById('modalMemberBtn').textContent = 'Add Member';
    this.querySelector('form').reset();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
