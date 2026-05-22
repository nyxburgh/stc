<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['delete_album'])) {
    db_execute("DELETE FROM sc_gallery_albums WHERE id=?",[(int)$_GET['delete_album']]);
    $_SESSION['flash']=['type'=>'success','msg'=>'Album deleted.'];
    header('Location: gallery.php'); exit;
}
if (isset($_GET['toggle'])) { db_execute("UPDATE sc_gallery_albums SET status=1-status WHERE id=?",[(int)$_GET['toggle']]); header('Location: gallery.php'); exit; }

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action_album'])) {
    $cover = '';
    if (!empty($_FILES['cover']['name'])) { $up=upload_file($_FILES['cover'],'gallery'); if($up['success']) $cover=basename($up['path']); }
    db_execute("INSERT INTO sc_gallery_albums(title_en,title_ta,cover,status) VALUES(?,?,?,1)",[$_POST['title_en'],$_POST['title_ta'],$cover]);
    $_SESSION['flash']=['type'=>'success','msg'=>'Album created.'];
    header('Location: gallery.php'); exit;
}

$albums = db_fetch_all("SELECT a.*,(SELECT COUNT(*) FROM sc_gallery_images i WHERE i.album_id=a.id) AS img_count FROM sc_gallery_albums a ORDER BY a.created_at DESC");
$admin_page = 'Gallery';
require_once __DIR__ . '/includes/header.php';

?>
<div class="row">
  <div class="col-lg-4">
    <div class="admin-card">
      <h5><i class="fas fa-plus-circle mr-2"></i>Create Album</h5>
      <form method="POST" enctype="multipart/form-data">
        <div class="form-group"><label class="form-label">Album Name (English) *</label><input type="text" name="title_en" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Album Name (Tamil)</label><input type="text" name="title_ta" class="form-control"></div>
        <div class="form-group"><label class="form-label">Cover Image</label><input type="file" name="cover" class="form-control-file" accept="image/*"></div>
        <button type="submit" name="action_album" class="btn btn-sc btn-block"><i class="fas fa-plus mr-2"></i>Create Album</button>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="row">
      <?php foreach ($albums as $a): ?>
      <div class="col-md-6 mb-3">
        <div class="admin-card p-0 overflow-hidden">
          <div style="height:140px;background:#eee;overflow:hidden;position:relative;">
            <?php if ($a['cover']): ?>
            <img src="<?= UPLOADS_URL ?>/gallery/<?= h($a['cover']) ?>" style="width:100%;height:100%;object-fit:cover;">
            <?php else: ?>
            <div style="height:100%;display:flex;align-items:center;justify-content:center;color:#999;"><i class="fas fa-images fa-3x"></i></div>
            <?php endif; ?>
            <span style="position:absolute;top:8px;right:8px;" class="badge-status-<?= $a['status'] ?>"><?= $a['status']?'Active':'Hidden' ?></span>
          </div>
          <div class="p-3">
            <h6 class="mb-0"><?= h($a['title_en']) ?></h6>
            <small class="text-muted"><?= $a['img_count'] ?> images</small>
            <div class="mt-2">
              <a href="gallery_images.php?album_id=<?= $a['id'] ?>" class="btn btn-sm btn-sc"><i class="fas fa-images mr-1"></i>Manage Images</a>
              <a href="?toggle=<?= $a['id'] ?>" class="btn btn-sm btn-outline-secondary ml-1"><i class="fas fa-toggle-<?= $a['status']?'on':'off' ?>"></i></a>
              <a href="?delete_album=<?= $a['id'] ?>" class="btn btn-sm btn-outline-danger ml-1" onclick="return confirm('Delete album and all images?')"><i class="fas fa-trash"></i></a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
