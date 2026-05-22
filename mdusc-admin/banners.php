<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Add
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action_add'])) {
    $img = '';
    if (!empty($_FILES['image']['name'])) {
        $up = upload_file($_FILES['image'], 'banners');
        if ($up['success']) $img = basename($up['path']);
    }
    if ($img) {
        db_execute("INSERT INTO sc_banners (image,title_en,title_ta,subtitle_en,subtitle_ta,link,sort_order,status) VALUES(?,?,?,?,?,?,?,1)", [
            $img, $_POST['title_en'], $_POST['title_ta'],
            $_POST['subtitle_en'], $_POST['subtitle_ta'],
            $_POST['link'], (int)$_POST['sort_order']
        ]);
        $_SESSION['flash']=['type'=>'success','msg'=>'Banner added.'];
    } else {
        $_SESSION['flash']=['type'=>'error','msg'=>'Please upload an image.'];
    }
    header('Location: banners.php'); exit;
}
// Delete
if (isset($_GET['delete'])) {
    db_execute("DELETE FROM sc_banners WHERE id=?", [(int)$_GET['delete']]);
    $_SESSION['flash']=['type'=>'success','msg'=>'Banner deleted.'];
    header('Location: banners.php'); exit;
}
// Toggle status
if (isset($_GET['toggle'])) {
    db_execute("UPDATE sc_banners SET status = 1-status WHERE id=?", [(int)$_GET['toggle']]);
    header('Location: banners.php'); exit;
}

$banners = db_fetch_all("SELECT * FROM sc_banners ORDER BY sort_order,id");
$admin_page = 'Banners';
require_once __DIR__ . '/includes/header.php';

?>
<div class="row">
  <div class="col-lg-4">
    <div class="admin-card">
      <h5><i class="fas fa-plus-circle mr-2"></i>Add Banner</h5>
      <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label class="form-label">Banner Image *</label>
          <input type="file" name="image" class="form-control-file" accept="image/*" required>
          <small class="text-muted">Recommended: 1920×600px</small>
        </div>
        <div class="form-group">
          <label class="form-label">Sub Heading (English)</label>
          <input type="text" name="subtitle_en" class="form-control" placeholder="Fourth Tamil Sangam">
        </div>
        <div class="form-group">
          <label class="form-label">Main Heading (English)</label>
          <input type="text" name="title_en" class="form-control" placeholder="Senthamil College">
        </div>
        <div class="form-group">
          <label class="form-label">Sub Heading (Tamil)</label>
          <input type="text" name="subtitle_ta" class="form-control">
        </div>
        <div class="form-group">
          <label class="form-label">Main Heading (Tamil)</label>
          <input type="text" name="title_ta" class="form-control">
        </div>
        <div class="form-group">
          <label class="form-label">Button Link (optional)</label>
          <input type="text" name="link" class="form-control" placeholder="/application.php">
        </div>
        <div class="form-group">
          <label class="form-label">Sort Order</label>
          <input type="number" name="sort_order" class="form-control" value="0">
        </div>
        <button type="submit" name="action_add" class="btn btn-sc btn-block"><i class="fas fa-plus mr-2"></i>Add Banner</button>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-table">
      <div class="table-header"><h5><i class="fas fa-images mr-2"></i>Banners (<?= count($banners) ?>)</h5></div>
      <table class="table table-hover mb-0">
        <thead><tr><th>Preview</th><th>Title</th><th>Sort</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($banners as $b): ?>
          <tr>
            <td><img src="<?= UPLOADS_URL ?>/banners/<?= h($b['image']) ?>" style="height:50px;border-radius:4px;object-fit:cover;width:90px;"></td>
            <td>
              <?= h($b['title_en'] ?: '(no title)') ?>
              <?php if ($b['subtitle_en']): ?><br><small class="text-muted"><?= h($b['subtitle_en']) ?></small><?php endif; ?>
            </td>
            <td><?= $b['sort_order'] ?></td>
            <td><span class="badge-status-<?= $b['status'] ?>"><?= $b['status']?'Active':'Hidden' ?></span></td>
            <td>
              <a href="?toggle=<?= $b['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Toggle">
                <i class="fas fa-toggle-<?= $b['status']?'on':'off' ?>"></i>
              </a>
              <a href="?delete=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger ml-1"
                 onclick="return confirm('Delete this banner?')">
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
<?php require_once __DIR__ . '/includes/footer.php'; ?>
