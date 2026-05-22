<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['delete'])) { db_execute("DELETE FROM sc_departments WHERE id=?",[(int)$_GET['delete']]); $_SESSION['flash']=['type'=>'success','msg'=>'Deleted.']; header('Location: departments.php'); exit; }
if (isset($_GET['toggle'])) { db_execute("UPDATE sc_departments SET status=1-status WHERE id=?",[(int)$_GET['toggle']]); header('Location: departments.php'); exit; }

$edit = null;
if (isset($_GET['edit'])) $edit = db_fetch_one("SELECT * FROM sc_departments WHERE id=?",[(int)$_GET['edit']]);

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if ($edit) { db_execute("UPDATE sc_departments SET title_en=?,title_ta=?,sort_order=?,status=? WHERE id=?",[$_POST['title_en'],$_POST['title_ta'],(int)$_POST['sort_order'],(int)$_POST['status'],$edit['id']]); }
    else { db_execute("INSERT INTO sc_departments(title_en,title_ta,sort_order,status) VALUES(?,?,?,1)",[$_POST['title_en'],$_POST['title_ta'],(int)$_POST['sort_order']]); }
    $_SESSION['flash']=['type'=>'success','msg'=>'Saved.']; header('Location: departments.php'); exit;
}

$depts = db_fetch_all("SELECT d.*,(SELECT COUNT(*) FROM sc_department_members m WHERE m.dept_id=d.id) AS members FROM sc_departments d ORDER BY d.sort_order,d.title_en");
$admin_page = 'Departments';
require_once __DIR__ . '/includes/header.php';

?>
<div class="row">
  <div class="col-lg-4">
    <div class="admin-card">
      <h5><i class="fas fa-<?= $edit?'edit':'plus-circle' ?> mr-2"></i><?= $edit?'Edit':'Add' ?> Department</h5>
      <form method="POST">
        <div class="form-group"><label class="form-label">Department Name (English) *</label>
          <input type="text" name="title_en" class="form-control" value="<?= h($edit['title_en']??'') ?>" required></div>
        <div class="form-group"><label class="form-label">Department Name (Tamil)</label>
          <input type="text" name="title_ta" class="form-control" value="<?= h($edit['title_ta']??'') ?>"></div>
        <div class="row">
          <div class="col-6"><div class="form-group"><label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="<?= $edit['sort_order']??0 ?>"></div></div>
          <div class="col-6"><div class="form-group"><label class="form-label">Status</label>
            <select name="status" class="form-control">
              <option value="1" <?= ($edit['status']??1)?'selected':'' ?>>Active</option>
              <option value="0" <?= isset($edit)&&!$edit['status']?'selected':'' ?>>Hidden</option>
            </select></div></div>
        </div>
        <button type="submit" class="btn btn-sc btn-block"><i class="fas fa-save mr-2"></i><?= $edit?'Update':'Add' ?></button>
        <?php if ($edit): ?><a href="departments.php" class="btn btn-outline-secondary btn-block mt-2">Cancel</a><?php endif; ?>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-table">
      <div class="table-header"><h5><i class="fas fa-sitemap mr-2"></i>Departments (<?= count($depts) ?>)</h5></div>
      <table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Department</th><th>Members</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($depts as $i=>$d): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= h($d['title_en']) ?><br><small class="text-muted"><?= h($d['title_ta']) ?></small></td>
            <td><span class="badge badge-secondary"><?= $d['members'] ?></span></td>
            <td><span class="badge-status-<?= $d['status'] ?>"><?= $d['status']?'Active':'Hidden' ?></span></td>
            <td>
              <a href="dept_members.php?dept_id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-primary" title="Members"><i class="fas fa-users"></i></a>
              <a href="?edit=<?= $d['id'] ?>" class="btn btn-sm btn-sc ml-1"><i class="fas fa-edit"></i></a>
              <a href="?toggle=<?= $d['id'] ?>" class="btn btn-sm btn-outline-secondary ml-1"><i class="fas fa-toggle-<?= $d['status']?'on':'off' ?>"></i></a>
              <a href="?delete=<?= $d['id'] ?>" class="btn btn-sm btn-outline-danger ml-1" onclick="return confirm('Delete department and all its members?')"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
