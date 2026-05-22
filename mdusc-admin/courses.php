<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['delete'])) { db_execute("DELETE FROM sc_courses WHERE id=?",[(int)$_GET['delete']]); $_SESSION['flash']=['type'=>'success','msg'=>'Deleted.']; header('Location: courses.php'); exit; }
if (isset($_GET['toggle'])) { db_execute("UPDATE sc_courses SET status=1-status WHERE id=?",[(int)$_GET['toggle']]); header('Location: courses.php'); exit; }
$edit = null;
if (isset($_GET['edit'])) $edit = db_fetch_one("SELECT * FROM sc_courses WHERE id=?",[(int)$_GET['edit']]);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data=[$_POST['type'],$_POST['name_en'],$_POST['name_ta'],$_POST['desc_en'],$_POST['desc_ta'],$_POST['duration'],$_POST['eligibility'],(int)$_POST['sort_order'],(int)$_POST['status']];
    if ($edit) { db_execute("UPDATE sc_courses SET type=?,name_en=?,name_ta=?,desc_en=?,desc_ta=?,duration=?,eligibility=?,sort_order=?,status=? WHERE id=?",array_merge($data,[$edit['id']])); }
    else { db_execute("INSERT INTO sc_courses(type,name_en,name_ta,desc_en,desc_ta,duration,eligibility,sort_order,status) VALUES(?,?,?,?,?,?,?,?,?)",$data); }
    $_SESSION['flash']=['type'=>'success','msg'=>'Saved.']; header('Location: courses.php'); exit;
}
$courses = db_fetch_all("SELECT * FROM sc_courses ORDER BY sort_order,type,name_en");
$types = ['ug'=>'UG','pg'=>'PG','research'=>'Research','certificate'=>'Certificate','diploma'=>'Diploma','value_added'=>'Value Added'];
$admin_page = 'Courses';
require_once __DIR__ . '/includes/header.php';

?>
<div class="row">
  <div class="col-lg-4">
    <div class="admin-card">
      <h5><i class="fas fa-<?= $edit?'edit':'plus-circle' ?> mr-2"></i><?= $edit?'Edit':'Add' ?> Course</h5>
      <form method="POST">
        <div class="form-group"><label class="form-label">Type *</label>
          <select name="type" class="form-control">
            <?php foreach($types as $v=>$l): ?><option value="<?= $v ?>" <?= ($edit['type']??'')===$v?'selected':'' ?>><?= $l ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Course Name (English) *</label><input type="text" name="name_en" class="form-control" value="<?= h($edit['name_en']??'') ?>" required></div>
        <div class="form-group"><label class="form-label">Course Name (Tamil)</label><input type="text" name="name_ta" class="form-control" value="<?= h($edit['name_ta']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Description (English)</label><textarea name="desc_en" class="form-control" rows="3"><?= h($edit['desc_en']??'') ?></textarea></div>
        <div class="form-group"><label class="form-label">Description (Tamil)</label><textarea name="desc_ta" class="form-control" rows="3"><?= h($edit['desc_ta']??'') ?></textarea></div>
        <div class="form-group"><label class="form-label">Duration</label><input type="text" name="duration" class="form-control" placeholder="e.g. 3 Years" value="<?= h($edit['duration']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Eligibility</label><textarea name="eligibility" class="form-control" rows="2"><?= h($edit['eligibility']??'') ?></textarea></div>
        <div class="row">
          <div class="col-6"><div class="form-group"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control" value="<?= $edit['sort_order']??0 ?>"></div></div>
          <div class="col-6"><div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="1" <?= ($edit['status']??1)?'selected':'' ?>>Active</option><option value="0" <?= isset($edit)&&!$edit['status']?'selected':'' ?>>Hidden</option></select></div></div>
        </div>
        <button type="submit" class="btn btn-sc btn-block"><i class="fas fa-save mr-2"></i><?= $edit?'Update':'Add' ?></button>
        <?php if ($edit): ?><a href="courses.php" class="btn btn-outline-secondary btn-block mt-2">Cancel</a><?php endif; ?>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-table">
      <div class="table-header"><h5><i class="fas fa-graduation-cap mr-2"></i>Courses (<?= count($courses) ?>)</h5></div>
      <table class="table table-hover mb-0">
        <thead><tr><th>Name</th><th>Type</th><th>Duration</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($courses as $c): ?>
          <tr>
            <td><?= h($c['name_en']) ?><br><small class="text-muted"><?= h($c['name_ta']) ?></small></td>
            <td><span class="badge badge-primary"><?= $types[$c['type']]??$c['type'] ?></span></td>
            <td><?= h($c['duration']) ?></td>
            <td><span class="badge-status-<?= $c['status'] ?>"><?= $c['status']?'Active':'Hidden' ?></span></td>
            <td>
              <a href="?edit=<?= $c['id'] ?>" class="btn btn-sm btn-sc"><i class="fas fa-edit"></i></a>
              <a href="?toggle=<?= $c['id'] ?>" class="btn btn-sm btn-outline-secondary ml-1"><i class="fas fa-toggle-<?= $c['status']?'on':'off' ?>"></i></a>
              <a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger ml-1" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
