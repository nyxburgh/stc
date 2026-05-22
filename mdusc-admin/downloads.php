<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

// ── Delete actions (before any output) ──────────────────────────────────────
if (isset($_GET['delete_cat'])) {
    $cid = (int)$_GET['delete_cat'];
    // Delete files belonging to this category first
    $files = db_fetch_all("SELECT file_path FROM sc_downloads WHERE category_id=?", [$cid]);
    foreach ($files as $f) {
        $fp = UPLOADS_PATH . '/downloads/' . $f['file_path'];
        if (file_exists($fp)) unlink($fp);
    }
    db_execute("DELETE FROM sc_downloads WHERE category_id=?", [$cid]);
    db_execute("DELETE FROM sc_download_categories WHERE id=?", [$cid]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Category and its files deleted.'];
    header('Location: downloads.php'); exit;
}
if (isset($_GET['delete_file'])) {
    $fid = (int)$_GET['delete_file'];
    $row = db_fetch_one("SELECT file_path FROM sc_downloads WHERE id=?", [$fid]);
    if ($row) {
        $fp = UPLOADS_PATH . '/downloads/' . $row['file_path'];
        if (file_exists($fp)) unlink($fp);
    }
    db_execute("DELETE FROM sc_downloads WHERE id=?", [$fid]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'File deleted.'];
    header('Location: downloads.php'); exit;
}
if (isset($_GET['toggle_file'])) {
    db_execute("UPDATE sc_downloads SET status=1-status WHERE id=?", [(int)$_GET['toggle_file']]);
    header('Location: downloads.php'); exit;
}

// ── Add category ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action_cat'])) {
    $name_en = trim($_POST['name_en'] ?? '');
    if ($name_en) {
        $slug = strtolower(preg_replace('/[^a-z0-9]+/', '_', $name_en));
        db_execute(
            "INSERT INTO sc_download_categories(slug,name_en,name_ta,sort_order,status) VALUES(?,?,?,?,1)",
            [$slug, $name_en, trim($_POST['name_ta'] ?? ''), (int)($_POST['sort_order'] ?? 0)]
        );
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Category added.'];
    }
    header('Location: downloads.php'); exit;
}

// ── Edit category ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action_edit_cat'])) {
    db_execute(
        "UPDATE sc_download_categories SET name_en=?, name_ta=?, sort_order=? WHERE id=?",
        [trim($_POST['name_en']), trim($_POST['name_ta'] ?? ''), (int)$_POST['sort_order'], (int)$_POST['cat_id']]
    );
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Category updated.'];
    header('Location: downloads.php'); exit;
}

// ── Upload file ───────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action_file'])) {
    $title_en = trim($_POST['title_en'] ?? '');
    $cat_id   = (int)($_POST['category_id'] ?? 0);

    if (!$title_en || !$cat_id) {
        $_SESSION['flash'] = ['type'=>'danger','msg'=>'Title and category are required.'];
        header('Location: downloads.php'); exit;
    }
    if (empty($_FILES['file']['name'])) {
        $_SESSION['flash'] = ['type'=>'danger','msg'=>'Please select a file to upload.'];
        header('Location: downloads.php'); exit;
    }

    $up = upload_file($_FILES['file'], 'downloads', array_merge(ALLOWED_IMG, ALLOWED_DOCS));
    if (!$up['success']) {
        $_SESSION['flash'] = ['type'=>'danger','msg'=>'Upload failed: ' . $up['error']];
        header('Location: downloads.php'); exit;
    }

    $filename  = basename($up['path']);
    $ext       = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $file_url  = UPLOADS_URL . '/downloads/' . $filename;

    db_execute(
        "INSERT INTO sc_downloads(category_id, title_en, title_ta, file_path, file_url, file_type, sort_order, status, created_at)
         VALUES(?,?,?,?,?,?,?,1,NOW())",
        [$cat_id, $title_en, trim($_POST['title_ta'] ?? ''), $filename, $file_url, $ext, (int)($_POST['sort_order'] ?? 0)]
    );
    $_SESSION['flash'] = ['type'=>'success','msg'=>'File uploaded successfully.'];
    header('Location: downloads.php'); exit;
}

// ── Edit file title ───────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action_edit_file'])) {
    db_execute(
        "UPDATE sc_downloads SET title_en=?, title_ta=?, category_id=?, sort_order=? WHERE id=?",
        [trim($_POST['title_en']), trim($_POST['title_ta'] ?? ''), (int)$_POST['category_id'], (int)($_POST['sort_order'] ?? 0), (int)$_POST['file_id']]
    );
    $_SESSION['flash'] = ['type'=>'success','msg'=>'File updated.'];
    header('Location: downloads.php'); exit;
}

// ── Load data ─────────────────────────────────────────────────────────────────
$cats  = db_fetch_all("SELECT c.*, (SELECT COUNT(*) FROM sc_downloads d WHERE d.category_id=c.id) AS file_count FROM sc_download_categories c ORDER BY c.sort_order, c.name_en");
$files = db_fetch_all("SELECT d.*, c.name_en AS cat_name FROM sc_downloads d LEFT JOIN sc_download_categories c ON c.id=d.category_id ORDER BY c.sort_order, d.sort_order, d.created_at DESC");

$admin_page = 'Downloads';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h5 class="mb-0"><i class="fas fa-file-download mr-2"></i>Downloads Manager</h5>
    <small class="text-muted">Upload files (PDF, DOC, XLS etc.) and manage download links for the website</small>
  </div>
  <button class="btn btn-sc btn-sm" data-toggle="modal" data-target="#modalUpload">
    <i class="fas fa-upload mr-1"></i>Upload New File
  </button>
</div>

<?php
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
  <?= h($flash['msg']) ?>
  <button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
<?php endif; ?>

<div class="row">

  <!-- ── Left: Categories ───────────────────────────────────────── -->
  <div class="col-lg-4">
    <div class="admin-card mb-4">
      <h5><i class="fas fa-folder-plus mr-2"></i>Add Category</h5>
      <form method="POST">
        <div class="form-group">
          <label class="form-label">Name (English) *</label>
          <input type="text" name="name_en" class="form-control" placeholder="e.g. Exam Time Table" required>
        </div>
        <div class="form-group">
          <label class="form-label">Name (Tamil)</label>
          <input type="text" name="name_ta" class="form-control" placeholder="தமிழ் பெயர்">
        </div>
        <div class="form-group">
          <label class="form-label">Sort Order</label>
          <input type="number" name="sort_order" class="form-control" value="0">
        </div>
        <button type="submit" name="action_cat" class="btn btn-sc btn-block">
          <i class="fas fa-plus mr-1"></i>Add Category
        </button>
      </form>
    </div>

    <!-- Category list -->
    <div class="admin-card">
      <h5><i class="fas fa-folder mr-2"></i>Categories (<?= count($cats) ?>)</h5>
      <?php if (empty($cats)): ?>
        <p class="text-muted text-center py-3">No categories yet.</p>
      <?php else: ?>
      <div class="list-group list-group-flush">
        <?php foreach ($cats as $cat): ?>
        <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
          <div>
            <div class="font-weight-600"><?= h($cat['name_en']) ?></div>
            <?php if ($cat['name_ta']): ?>
            <small class="text-muted"><?= h($cat['name_ta']) ?></small>
            <?php endif; ?>
            <span class="badge badge-secondary ml-1"><?= $cat['file_count'] ?> file<?= $cat['file_count']!=1?'s':'' ?></span>
          </div>
          <div class="btn-group btn-group-sm">
            <button class="btn btn-outline-secondary" onclick="editCat(<?= htmlspecialchars(json_encode($cat)) ?>)" title="Edit">
              <i class="fas fa-edit"></i>
            </button>
            <a href="?delete_cat=<?= $cat['id'] ?>" class="btn btn-outline-danger"
               onclick="return confirm('Delete category AND all its files?')" title="Delete">
              <i class="fas fa-trash"></i>
            </a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- ── Right: Files ───────────────────────────────────────────── -->
  <div class="col-lg-8">
    <div class="admin-card">
      <h5><i class="fas fa-file-archive mr-2"></i>Uploaded Files (<?= count($files) ?>)</h5>

      <?php if (empty($files)): ?>
        <div class="text-center py-5 text-muted">
          <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
          No files uploaded yet. Use the button above to upload.
        </div>
      <?php else: ?>

      <!-- Filter by category -->
      <div class="mb-3 d-flex gap-2 flex-wrap">
        <button class="btn btn-sm btn-sc filter-btn active" data-cat="all">All</button>
        <?php foreach ($cats as $cat): ?>
        <button class="btn btn-sm btn-outline-secondary filter-btn" data-cat="<?= $cat['id'] ?>">
          <?= h($cat['name_en']) ?>
        </button>
        <?php endforeach; ?>
      </div>

      <div id="filesList">
      <?php
      $current_cat = '';
      foreach ($files as $f):
        if ($f['cat_name'] !== $current_cat) {
            if ($current_cat !== '') echo '</div>'; // close previous group
            $current_cat = $f['cat_name'];
            echo '<div class="file-group mb-3" data-cat="' . (int)$f['category_id'] . '">';
            echo '<div class="file-group-header"><i class="fas fa-folder-open mr-2"></i>' . h($current_cat) . '</div>';
        }
        $icon = match($f['file_type']) {
            'pdf'  => 'fas fa-file-pdf text-danger',
            'doc','docx' => 'fas fa-file-word text-primary',
            'xls','xlsx' => 'fas fa-file-excel text-success',
            'ppt','pptx' => 'fas fa-file-powerpoint text-warning',
            default => 'fas fa-file text-secondary',
        };
        $file_url = UPLOADS_URL . '/downloads/' . $f['file_path'];
      ?>
      <div class="file-row d-flex align-items-start py-2 border-bottom">
        <div class="mr-3 mt-1">
          <i class="<?= $icon ?> fa-lg"></i>
        </div>
        <div class="flex-grow-1 min-width-0">
          <div class="font-weight-600 text-truncate"><?= h($f['title_en']) ?></div>
          <?php if ($f['title_ta']): ?>
          <div class="text-muted small"><?= h($f['title_ta']) ?></div>
          <?php endif; ?>
          <!-- Copyable link -->
          <div class="input-group input-group-sm mt-1" style="max-width:420px;">
            <input type="text" class="form-control form-control-sm font-monospace link-box"
                   value="<?= h($file_url) ?>" readonly
                   style="font-size:11px;background:#f8f9fa;">
            <div class="input-group-append">
              <button class="btn btn-outline-secondary btn-sm copy-btn" type="button"
                      onclick="copyLink(this)" title="Copy link">
                <i class="fas fa-copy"></i>
              </button>
              <a href="<?= h($file_url) ?>" target="_blank" class="btn btn-outline-primary btn-sm" title="Open file">
                <i class="fas fa-external-link-alt"></i>
              </a>
            </div>
          </div>
        </div>
        <div class="ml-2 d-flex flex-column align-items-end" style="min-width:80px;">
          <span class="badge badge-secondary mb-1"><?= strtoupper($f['file_type']) ?></span>
          <span class="badge <?= $f['status'] ? 'badge-success' : 'badge-secondary' ?> mb-2">
            <?= $f['status'] ? 'Active' : 'Hidden' ?>
          </span>
          <div class="btn-group btn-group-sm">
            <button class="btn btn-outline-secondary btn-sm" title="Edit"
                    onclick='editFile(<?= htmlspecialchars(json_encode($f)) ?>)'>
              <i class="fas fa-edit"></i>
            </button>
            <a href="?toggle_file=<?= $f['id'] ?>" class="btn btn-sm btn-outline-<?= $f['status']?'warning':'success' ?>" title="Toggle">
              <i class="fas fa-eye<?= $f['status']?'-slash':'' ?>"></i>
            </a>
            <a href="?delete_file=<?= $f['id'] ?>" class="btn btn-sm btn-outline-danger"
               onclick="return confirm('Delete this file permanently?')" title="Delete">
              <i class="fas fa-trash"></i>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if ($current_cat !== '') echo '</div>'; ?>
      </div><!-- #filesList -->
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ── Upload Modal ─────────────────────────────────────────────────────────── -->
<div class="modal fade" id="modalUpload" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-upload mr-2"></i>Upload New File</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form method="POST" enctype="multipart/form-data">
        <div class="modal-body">
          <div class="form-group">
            <label class="form-label">Category *</label>
            <select name="category_id" class="form-control" required>
              <option value="">— Select Category —</option>
              <?php foreach($cats as $cat): ?>
              <option value="<?= $cat['id'] ?>"><?= h($cat['name_en']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Title (English) *</label>
            <input type="text" name="title_en" class="form-control" placeholder="e.g. November 2025 Exam Timetable" required>
          </div>
          <div class="form-group">
            <label class="form-label">Title (Tamil)</label>
            <input type="text" name="title_ta" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">File * <small class="text-muted">(PDF, DOC, XLS, PPT, JPG, PNG — max 10MB)</small></label>
            <input type="file" name="file" class="form-control-file" required
                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png">
            <div id="filePreviewName" class="mt-1 text-muted small"></div>
          </div>
          <div class="form-group">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="0">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" name="action_file" class="btn btn-sc">
            <i class="fas fa-upload mr-1"></i>Upload File
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ── Edit File Modal ──────────────────────────────────────────────────────── -->
<div class="modal fade" id="modalEditFile" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit File</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form method="POST">
        <input type="hidden" name="file_id" id="edit_file_id">
        <div class="modal-body">
          <div class="form-group">
            <label class="form-label">Category *</label>
            <select name="category_id" id="edit_file_cat" class="form-control" required>
              <?php foreach($cats as $cat): ?>
              <option value="<?= $cat['id'] ?>"><?= h($cat['name_en']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Title (English) *</label>
            <input type="text" name="title_en" id="edit_file_title_en" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Title (Tamil)</label>
            <input type="text" name="title_ta" id="edit_file_title_ta" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" id="edit_file_sort" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">File Link</label>
            <input type="text" id="edit_file_url" class="form-control" readonly style="background:#f8f9fa;font-size:12px;">
            <small class="text-muted">To replace the file, delete and re-upload.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" name="action_edit_file" class="btn btn-sc">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- ── Edit Category Modal ──────────────────────────────────────────────────── -->
<div class="modal fade" id="modalEditCat" tabindex="-1">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Category</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form method="POST">
        <input type="hidden" name="cat_id" id="edit_cat_id">
        <div class="modal-body">
          <div class="form-group">
            <label class="form-label">Name (English) *</label>
            <input type="text" name="name_en" id="edit_cat_en" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Name (Tamil)</label>
            <input type="text" name="name_ta" id="edit_cat_ta" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" id="edit_cat_sort" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" name="action_edit_cat" class="btn btn-sc">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
.file-group-header{background:#f1f3f5;padding:6px 12px;font-size:12px;font-weight:700;
  color:#495057;text-transform:uppercase;letter-spacing:.5px;border-radius:4px;margin-bottom:4px;}
.file-row:last-child{border-bottom:none!important;}
.font-monospace{font-family:'Courier New',monospace;}
.copy-btn.copied{background:#28a745;color:#fff;border-color:#28a745;}
.filter-btn.active{background:#c0392b;color:#fff;border-color:#c0392b;}
.min-width-0{min-width:0;}
.gap-2{gap:0.5rem;}
</style>

<script>
// Copy link to clipboard
function copyLink(btn) {
    var input = btn.closest('.input-group').querySelector('.link-box');
    navigator.clipboard.writeText(input.value).then(function() {
        btn.classList.add('copied');
        btn.innerHTML = '<i class="fas fa-check"></i>';
        setTimeout(function(){ btn.classList.remove('copied'); btn.innerHTML='<i class="fas fa-copy"></i>'; }, 2000);
    });
}

// Edit file modal
function editFile(f) {
    document.getElementById('edit_file_id').value       = f.id;
    document.getElementById('edit_file_title_en').value = f.title_en;
    document.getElementById('edit_file_title_ta').value = f.title_ta || '';
    document.getElementById('edit_file_sort').value     = f.sort_order || 0;
    document.getElementById('edit_file_cat').value      = f.category_id;
    document.getElementById('edit_file_url').value      = f.file_url || '';
    $('#modalEditFile').modal('show');
}

// Edit category modal
function editCat(c) {
    document.getElementById('edit_cat_id').value   = c.id;
    document.getElementById('edit_cat_en').value   = c.name_en;
    document.getElementById('edit_cat_ta').value   = c.name_ta || '';
    document.getElementById('edit_cat_sort').value = c.sort_order || 0;
    $('#modalEditCat').modal('show');
}

// Filter by category
document.querySelectorAll('.filter-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        var cat = this.dataset.cat;
        document.querySelectorAll('.file-group').forEach(function(g) {
            g.style.display = (cat === 'all' || g.dataset.cat === cat) ? '' : 'none';
        });
    });
});

// Show selected filename
document.querySelector('input[name="file"]').addEventListener('change', function() {
    var name = this.files[0] ? this.files[0].name : '';
    document.getElementById('filePreviewName').textContent = name ? 'Selected: ' + name : '';
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
