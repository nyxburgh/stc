<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

$album_id = (int)($_GET['album_id'] ?? 0);
$album    = db_fetch_one("SELECT * FROM sc_gallery_albums WHERE id=?",[$album_id]);
if (!$album) { header('Location: gallery.php'); exit; }

if (isset($_GET['delete'])) { db_execute("DELETE FROM sc_gallery_images WHERE id=?",[(int)$_GET['delete']]); header('Location: ?album_id='.$album_id); exit; }

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $files = $_FILES['images'];
    $count = 0;
    foreach ($files['name'] as $i => $name) {
        if (!$name) continue;
        $file = ['name'=>$files['name'][$i],'type'=>$files['type'][$i],'tmp_name'=>$files['tmp_name'][$i],'error'=>$files['error'][$i],'size'=>$files['size'][$i]];
        $up = upload_file($file,'gallery');
        if ($up['success']) {
            db_execute("INSERT INTO sc_gallery_images(album_id,image,caption_en,sort_order) VALUES(?,?,?,0)",[$album_id,basename($up['path']),'']);
            $count++;
        }
    }
    // Update album cover if none
    if (!$album['cover'] && $count > 0) {
        $first = db_fetch_one("SELECT image FROM sc_gallery_images WHERE album_id=? LIMIT 1",[$album_id]);
        if ($first) db_execute("UPDATE sc_gallery_albums SET cover=? WHERE id=?",[$first['image'],$album_id]);
    }
    $_SESSION['flash']=['type'=>'success','msg'=>"$count image(s) uploaded."];
    header('Location: ?album_id='.$album_id); exit;
}

$images = db_fetch_all("SELECT * FROM sc_gallery_images WHERE album_id=? ORDER BY sort_order,id",[$album_id]);
$admin_page = 'Gallery';
require_once __DIR__ . '/includes/header.php';

?>
<div class="mb-3"><a href="gallery.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i>Back</a>
<h5 class="d-inline ml-3"><?= h($album['title_en']) ?></h5></div>

<div class="admin-card mb-4">
  <h5><i class="fas fa-upload mr-2"></i>Upload Images (multiple allowed)</h5>
  <form method="POST" enctype="multipart/form-data">
    <div class="form-group"><input type="file" name="images[]" class="form-control-file" accept="image/*" multiple required></div>
    <button type="submit" class="btn btn-sc"><i class="fas fa-upload mr-2"></i>Upload</button>
  </form>
</div>

<div class="row">
  <?php foreach ($images as $img): ?>
  <div class="col-lg-2 col-md-3 col-4 mb-3">
    <div style="position:relative;">
      <img src="<?= UPLOADS_URL ?>/gallery/<?= h($img['image']) ?>" style="width:100%;height:100px;object-fit:cover;border-radius:6px;">
      <a href="?album_id=<?= $album_id ?>&delete=<?= $img['id'] ?>" onclick="return confirm('Delete?')"
         style="position:absolute;top:4px;right:4px;background:rgba(192,57,43,.85);color:#fff;border-radius:50%;width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-size:11px;text-decoration:none;">
        <i class="fas fa-times"></i>
      </a>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
