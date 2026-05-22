<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Delete
if (isset($_GET['delete'])) {
    db_execute("DELETE FROM sc_notifications WHERE id=?",[(int)$_GET['delete']]);
    $_SESSION['flash']=['type'=>'success','msg'=>'Deleted.'];
    header('Location: notifications.php'); exit;
}
// Toggle
if (isset($_GET['toggle'])) {
    db_execute("UPDATE sc_notifications SET status=1-status WHERE id=?",[(int)$_GET['toggle']]);
    header('Location: notifications.php'); exit;
}

$rows = db_fetch_all("SELECT * FROM sc_notifications ORDER BY created_at DESC");
$edit = null;
if (isset($_GET['edit'])) $edit = db_fetch_one("SELECT * FROM sc_notifications WHERE id=?",[(int)$_GET['edit']]);

// Save (add/update)
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $img = $edit['image'] ?? null;
    if (!empty($_FILES['image']['name'])) {
        $up = upload_file($_FILES['image'],'notifications', ALLOWED_IMG);
        if ($up['success']) $img = basename($up['path']);
    }
    $pdf = $edit['pdf'] ?? null;
    if (!empty($_FILES['pdf_file']['name'])) {
        $up = upload_file($_FILES['pdf_file'],'notifications', ['pdf']);
        if ($up['success']) $pdf = basename($up['path']);
    }
    $data = [
        $_POST['title_en'], $_POST['title_ta'],
        $_POST['desc_en'],  $_POST['desc_ta'],
        $img, $pdf, $_POST['link'], $_POST['type'],
        (int)($_POST['is_ticker']??0), (int)($_POST['status']??1)
    ];
    if ($edit) {
        db_execute("UPDATE sc_notifications SET title_en=?,title_ta=?,desc_en=?,desc_ta=?,image=?,pdf=?,link=?,type=?,is_ticker=?,status=? WHERE id=?",
            array_merge($data,[$edit['id']]));
        $_SESSION['flash']=['type'=>'success','msg'=>'Updated.'];
    } else {
        db_execute("INSERT INTO sc_notifications(title_en,title_ta,desc_en,desc_ta,image,pdf,link,type,is_ticker,status) VALUES(?,?,?,?,?,?,?,?,?,?)",$data);
        $_SESSION['flash']=['type'=>'success','msg'=>'Added.'];
    }
    header('Location: notifications.php'); exit;
}
$admin_page = 'Notifications';
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
  <div class="col-lg-4">
    <div class="admin-card">
      <h5><i class="fas fa-<?= $edit?'edit':'plus-circle' ?> mr-2"></i><?= $edit?'Edit':'Add' ?> Notification</h5>
      <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label class="form-label">Type</label>
          <select name="type" class="form-control">
            <?php foreach(['news'=>'News','announcement'=>'Announcement','event'=>'Event'] as $v=>$l): ?>
            <option value="<?= $v ?>" <?= ($edit['type']??'news')===$v?'selected':'' ?>><?= $l ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Title (English) *</label>
          <input type="text" name="title_en" class="form-control" value="<?= h($edit['title_en']??'') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Title (Tamil)</label>
          <input type="text" name="title_ta" class="form-control" value="<?= h($edit['title_ta']??'') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Description (English)</label>
          <textarea name="desc_en" class="form-control tinymce-sm" rows="4"><?= htmlspecialchars($edit['desc_en']??'') ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Description (Tamil)</label>
          <textarea name="desc_ta" class="form-control" rows="3"><?= h($edit['desc_ta']??'') ?></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Image (optional)</label>
          <input type="file" name="image" class="form-control-file" accept="image/*">
          <?php if (!empty($edit['image'])): ?>
          <img src="<?= UPLOADS_URL ?>/notifications/<?= h($edit['image']) ?>" style="height:50px;margin-top:6px;border-radius:4px;">
          <?php endif; ?>
        </div>
        <div class="form-group">
          <label class="form-label">PDF Attachment (optional)</label>
          <input type="file" name="pdf_file" class="form-control-file" accept=".pdf">
          <?php if (!empty($edit['pdf'])): ?>
          <a href="<?= UPLOADS_URL ?>/notifications/<?= h($edit['pdf']) ?>" target="_blank"
             class="btn btn-sm btn-outline-danger mt-1">
            <i class="fas fa-file-pdf mr-1"></i>View Current PDF
          </a>
          <?php endif; ?>
        </div>
        <div class="form-group">
          <label class="form-label">Link (optional)</label>
          <input type="text" name="link" class="form-control" value="<?= h($edit['link']??'') ?>">
        </div>
        <div class="row">
          <div class="col-6">
            <div class="form-group">
              <label class="form-label">Status</label>
              <select name="status" class="form-control">
                <option value="1" <?= ($edit['status']??1)?'selected':'' ?>>Active</option>
                <option value="0" <?= isset($edit) && !$edit['status']?'selected':'' ?>>Hidden</option>
              </select>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label class="form-label">Show in Ticker</label>
              <select name="is_ticker" class="form-control">
                <option value="1" <?= ($edit['is_ticker']??1)?'selected':'' ?>>Yes</option>
                <option value="0" <?= isset($edit) && !$edit['is_ticker']?'selected':'' ?>>No</option>
              </select>
            </div>
          </div>
        </div>
        <button type="submit" class="btn btn-sc btn-block">
          <i class="fas fa-save mr-2"></i><?= $edit?'Update':'Add' ?>
        </button>
        <?php if ($edit): ?><a href="notifications.php" class="btn btn-outline-secondary btn-block mt-2">Cancel</a><?php endif; ?>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-table">
      <div class="table-header"><h5><i class="fas fa-bell mr-2"></i>All Notifications (<?= count($rows) ?>)</h5></div>
      <table class="table table-hover mb-0">
        <thead><tr><th>Title</th><th>Type</th><th>PDF</th><th>Ticker</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= h(mb_substr($r['title_en'],0,50)) ?></td>
            <td><span class="badge badge-info"><?= ucfirst($r['type']) ?></span></td>
            <td><?= $r['pdf'] ? '<a href="'.UPLOADS_URL.'/notifications/'.h($r['pdf']).'" target="_blank" class="btn btn-sm btn-outline-danger"><i class="fas fa-file-pdf"></i></a>' : '—' ?></td>
            <td><?= $r['is_ticker']?'<i class="fas fa-check text-success"></i>':'<i class="fas fa-times text-muted"></i>' ?></td>
            <td><span class="badge-status-<?= $r['status'] ?>"><?= $r['status']?'Active':'Hidden' ?></span></td>
            <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
            <td>
              <a href="?edit=<?= $r['id'] ?>" class="btn btn-sm btn-sc"><i class="fas fa-edit"></i></a>
              <a href="?toggle=<?= $r['id'] ?>" class="btn btn-sm btn-outline-secondary ml-1"><i class="fas fa-toggle-<?= $r['status']?'on':'off' ?>"></i></a>
              <a href="?delete=<?= $r['id'] ?>" class="btn btn-sm btn-outline-danger ml-1" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
