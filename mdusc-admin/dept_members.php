<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

$dept_id = (int)($_GET['dept_id'] ?? 0);
$dept    = db_fetch_one("SELECT * FROM sc_departments WHERE id=?",[$dept_id]);
if (!$dept) { header('Location: departments.php'); exit; }

if (isset($_GET['delete'])) { db_execute("DELETE FROM sc_department_members WHERE id=?",[(int)$_GET['delete']]); header('Location: ?dept_id='.$dept_id); exit; }
if (isset($_GET['toggle'])) { db_execute("UPDATE sc_department_members SET status=1-status WHERE id=?",[(int)$_GET['toggle']]); header('Location: ?dept_id='.$dept_id); exit; }

$edit = null;
if (isset($_GET['edit'])) $edit = db_fetch_one("SELECT * FROM sc_department_members WHERE id=?",[(int)$_GET['edit']]);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $photo = $edit['photo'] ?? null;
    if (!empty($_FILES['photo']['name'])) { $up=upload_file($_FILES['photo'],'dept_members'); if($up['success']) $photo=basename($up['path']); }
    $data=[$dept_id,$_POST['name_en'],$_POST['name_ta'],$_POST['designation_en'],$_POST['designation_ta'],$_POST['qualification'],$photo,$_POST['details_en'],$_POST['details_ta'],(int)$_POST['sort_order'],(int)$_POST['status']];
    if ($edit) { db_execute("UPDATE sc_department_members SET dept_id=?,name_en=?,name_ta=?,designation_en=?,designation_ta=?,qualification=?,photo=?,details_en=?,details_ta=?,sort_order=?,status=? WHERE id=?",array_merge($data,[$edit['id']])); }
    else { db_execute("INSERT INTO sc_department_members(dept_id,name_en,name_ta,designation_en,designation_ta,qualification,photo,details_en,details_ta,sort_order,status) VALUES(?,?,?,?,?,?,?,?,?,?,?)",$data); }
    $_SESSION['flash']=['type'=>'success','msg'=>'Saved.']; header('Location: ?dept_id='.$dept_id); exit;
}

$members = db_fetch_all("SELECT * FROM sc_department_members WHERE dept_id=? ORDER BY sort_order,name_en",[$dept_id]);
$admin_page = 'Departments';
require_once __DIR__ . '/includes/header.php';

?>
<div class="mb-3"><a href="departments.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i>Back to Departments</a>
<h5 class="d-inline ml-3"><?= h($dept['title_en']) ?> — Members</h5></div>
<div class="row">
  <div class="col-lg-4">
    <div class="admin-card">
      <h5><i class="fas fa-<?= $edit?'edit':'plus-circle' ?> mr-2"></i><?= $edit?'Edit':'Add' ?> Member</h5>
      <form method="POST" enctype="multipart/form-data">
        <div class="form-group"><label class="form-label">Name (English) *</label><input type="text" name="name_en" class="form-control" value="<?= h($edit['name_en']??'') ?>" required></div>
        <div class="form-group"><label class="form-label">Name (Tamil)</label><input type="text" name="name_ta" class="form-control" value="<?= h($edit['name_ta']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Designation (English)</label><input type="text" name="designation_en" class="form-control" value="<?= h($edit['designation_en']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Designation (Tamil)</label><input type="text" name="designation_ta" class="form-control" value="<?= h($edit['designation_ta']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Qualification</label><input type="text" name="qualification" class="form-control" value="<?= h($edit['qualification']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Details (English)</label><textarea name="details_en" class="form-control" rows="3"><?= h($edit['details_en']??'') ?></textarea></div>
        <div class="form-group"><label class="form-label">Details (Tamil)</label><textarea name="details_ta" class="form-control" rows="3"><?= h($edit['details_ta']??'') ?></textarea></div>
        <div class="form-group"><label class="form-label">Photo</label><input type="file" name="photo" class="form-control-file" accept="image/*">
          <?php if (!empty($edit['photo'])): ?><img src="<?= UPLOADS_URL ?>/dept_members/<?= h($edit['photo']) ?>" style="height:50px;margin-top:6px;border-radius:50%;"><?php endif; ?></div>
        <div class="row">
          <div class="col-6"><div class="form-group"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control" value="<?= $edit['sort_order']??0 ?>"></div></div>
          <div class="col-6"><div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="1" <?= ($edit['status']??1)?'selected':'' ?>>Active</option><option value="0" <?= isset($edit)&&!$edit['status']?'selected':'' ?>>Hidden</option></select></div></div>
        </div>
        <button type="submit" class="btn btn-sc btn-block"><i class="fas fa-save mr-2"></i><?= $edit?'Update':'Add' ?></button>
        <?php if ($edit): ?><a href="?dept_id=<?= $dept_id ?>" class="btn btn-outline-secondary btn-block mt-2">Cancel</a><?php endif; ?>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-table">
      <div class="table-header"><h5>Members (<?= count($members) ?>)</h5></div>
      <table class="table table-hover mb-0">
        <thead><tr><th>Photo</th><th>Name</th><th>Designation</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($members as $m): ?>
          <tr>
            <td><?php if($m['photo']): ?><img src="<?= UPLOADS_URL ?>/dept_members/<?= h($m['photo']) ?>" style="width:40px;height:40px;border-radius:50%;object-fit:cover;"><?php else: ?><div style="width:40px;height:40px;border-radius:50%;background:#c0392b;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:600;"><?= strtoupper(substr($m['name_en'],0,1)) ?></div><?php endif; ?></td>
            <td><?= h($m['name_en']) ?><br><small class="text-muted"><?= h($m['qualification']) ?></small></td>
            <td><?= h($m['designation_en']) ?></td>
            <td><span class="badge-status-<?= $m['status'] ?>"><?= $m['status']?'Active':'Hidden' ?></span></td>
            <td>
              <a href="?dept_id=<?= $dept_id ?>&edit=<?= $m['id'] ?>" class="btn btn-sm btn-sc"><i class="fas fa-edit"></i></a>
              <a href="?dept_id=<?= $dept_id ?>&toggle=<?= $m['id'] ?>" class="btn btn-sm btn-outline-secondary ml-1"><i class="fas fa-toggle-<?= $m['status']?'on':'off' ?>"></i></a>
              <a href="?dept_id=<?= $dept_id ?>&delete=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger ml-1" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
