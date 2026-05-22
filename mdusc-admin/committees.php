<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['delete'])) { db_execute("DELETE FROM sc_committees WHERE id=?",[(int)$_GET['delete']]); $_SESSION['flash']=['type'=>'success','msg'=>'Deleted.']; header('Location: committees.php'); exit; }
if (isset($_GET['toggle'])) { db_execute("UPDATE sc_committees SET status=1-status WHERE id=?",[(int)$_GET['toggle']]); header('Location: committees.php'); exit; }
$edit = null;
if (isset($_GET['edit'])) $edit = db_fetch_one("SELECT * FROM sc_committees WHERE id=?",[(int)$_GET['edit']]);
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if ($edit) { db_execute("UPDATE sc_committees SET title_en=?,title_ta=?,sort_order=?,status=? WHERE id=?",[$_POST['title_en'],$_POST['title_ta'],(int)$_POST['sort_order'],(int)$_POST['status'],$edit['id']]); }
    else { db_execute("INSERT INTO sc_committees(title_en,title_ta,sort_order,status) VALUES(?,?,?,1)",[$_POST['title_en'],$_POST['title_ta'],(int)$_POST['sort_order']]); }
    $_SESSION['flash']=['type'=>'success','msg'=>'Saved.']; header('Location: committees.php'); exit;
}
$cmtes = db_fetch_all("SELECT c.*,(SELECT COUNT(*) FROM sc_committee_members m WHERE m.cmte_id=c.id) AS members FROM sc_committees c ORDER BY c.sort_order,c.title_en");
$admin_page = 'Committees';
require_once __DIR__ . '/includes/header.php';

?>
<div class="row">
  <div class="col-lg-4">
    <div class="admin-card">
      <h5><i class="fas fa-<?= $edit?'edit':'plus-circle' ?> mr-2"></i><?= $edit?'Edit':'Add' ?> Committee</h5>
      <form method="POST">
        <div class="form-group"><label class="form-label">Committee Name (English) *</label><input type="text" name="title_en" class="form-control" value="<?= h($edit['title_en']??'') ?>" required></div>
        <div class="form-group"><label class="form-label">Committee Name (Tamil)</label><input type="text" name="title_ta" class="form-control" value="<?= h($edit['title_ta']??'') ?>"></div>
        <div class="row">
          <div class="col-6"><div class="form-group"><label class="form-label">Sort Order</label><input type="number" name="sort_order" class="form-control" value="<?= $edit['sort_order']??0 ?>"></div></div>
          <div class="col-6"><div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="1" <?= ($edit['status']??1)?'selected':'' ?>>Active</option><option value="0" <?= isset($edit)&&!$edit['status']?'selected':'' ?>>Hidden</option></select></div></div>
        </div>
        <button type="submit" class="btn btn-sc btn-block"><i class="fas fa-save mr-2"></i><?= $edit?'Update':'Add' ?></button>
        <?php if ($edit): ?><a href="committees.php" class="btn btn-outline-secondary btn-block mt-2">Cancel</a><?php endif; ?>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-table">
      <div class="table-header"><h5><i class="fas fa-users mr-2"></i>Committees (<?= count($cmtes) ?>)</h5></div>
      <table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Committee</th><th>Members</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($cmtes as $i=>$c): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= h($c['title_en']) ?><br><small class="text-muted"><?= h($c['title_ta']) ?></small></td>
            <td><span class="badge badge-secondary"><?= $c['members'] ?></span></td>
            <td><span class="badge-status-<?= $c['status'] ?>"><?= $c['status']?'Active':'Hidden' ?></span></td>
            <td>
              <a href="cmte_members.php?cmte_id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-users"></i></a>
              <a href="?edit=<?= $c['id'] ?>" class="btn btn-sm btn-sc ml-1"><i class="fas fa-edit"></i></a>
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
