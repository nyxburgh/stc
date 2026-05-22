<?php
ob_start();
// ── All redirects MUST happen before any output ──
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

$id   = (int)($_GET['id'] ?? 0);
$page = db_fetch_one("SELECT * FROM sc_pages WHERE id=?", [$id]);
if (!$page) {
    $_SESSION['flash'] = ['type'=>'error','msg'=>'Page not found.'];
    header('Location: pages.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $img = $page['image'];
    if (!empty($_FILES['image']['name'])) {
        $up = upload_file($_FILES['image'], 'pages', ALLOWED_IMG);
        if ($up['success']) {
            $img = basename($up['path']);
        } else {
            $_SESSION['flash'] = ['type'=>'danger','msg'=>'Image upload failed: ' . $up['error']];
            header('Location: ?id=' . $id); exit;
        }
    }
    db_execute(
        "UPDATE sc_pages SET title_en=?,title_ta=?,content_en=?,content_ta=?,image=?,status=?,meta_title=?,meta_desc=?,updated_at=NOW() WHERE id=?",
        [
            $_POST['title_en'],       $_POST['title_ta'],
            $_POST['content_en'],     $_POST['content_ta'],
            $img,                     (int)($_POST['status'] ?? 1),
            $_POST['meta_title'],     $_POST['meta_desc'],
            $id
        ]
    );
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Page updated successfully.'];
    header('Location: page_edit.php?id='.$id); exit;
}

// ── Now safe to output HTML ──
$admin_page = 'Pages';
require_once __DIR__ . '/includes/header.php';
?>

<style>
.editor-textarea {
    width: 100%;
    font-family: 'Courier New', monospace;
    font-size: 13px;
    line-height: 1.7;
    padding: 12px;
    border: 1.5px solid #ddd;
    border-radius: 6px;
    resize: vertical;
    min-height: 300px;
    background: #fafafa;
}
.editor-textarea:focus {
    outline: none;
    border-color: #c0392b;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(192,57,43,.1);
}
.editor-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    padding: 8px;
    background: #f1f1f1;
    border: 1.5px solid #ddd;
    border-bottom: none;
    border-radius: 6px 6px 0 0;
}
.editor-toolbar button {
    background: #fff;
    border: 1px solid #ccc;
    border-radius: 4px;
    padding: 3px 9px;
    font-size: 12px;
    cursor: pointer;
    color: #333;
    line-height: 1.5;
}
.editor-toolbar button:hover { background: #c0392b; color: #fff; border-color: #c0392b; }
.editor-toolbar .sep { border-left: 1px solid #ccc; margin: 0 4px; }
.editor-hint { font-size: 11px; color: #999; margin-top: 4px; }
</style>

<div class="row">

  <div class="col-lg-8">
    <div class="admin-card">
      <h5><i class="fas fa-edit mr-2"></i>Edit: <?= h($page['page_name']) ?></h5>

      <form method="POST" enctype="multipart/form-data" id="pageForm">

        <!-- Titles -->
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label class="form-label">Title (English)</label>
              <input type="text" name="title_en" class="form-control" value="<?= h($page['title_en']) ?>" required>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label class="form-label">Title (Tamil)</label>
              <input type="text" name="title_ta" class="form-control" value="<?= h($page['title_ta'] ?? '') ?>">
            </div>
          </div>
        </div>

        <!-- English Content -->
        <div class="form-group">
          <label class="form-label">Content (English)</label>
          <div class="editor-toolbar">
            <button type="button" onclick="fmt('en','bold')"><b>B</b></button>
            <button type="button" onclick="fmt('en','italic')"><i>I</i></button>
            <button type="button" onclick="fmt('en','underline')"><u>U</u></button>
            <span class="sep"></span>
            <button type="button" onclick="wrap('en','<h2>','</h2>')">H2</button>
            <button type="button" onclick="wrap('en','<h3>','</h3>')">H3</button>
            <button type="button" onclick="wrap('en','<p>','</p>')">P</button>
            <span class="sep"></span>
            <button type="button" onclick="wrap('en','<ul>\n<li>','</li>\n</ul>')">UL</button>
            <button type="button" onclick="wrap('en','<ol>\n<li>','</li>\n</ol>')">OL</button>
            <button type="button" onclick="wrap('en','<li>','</li>')">LI</button>
            <span class="sep"></span>
            <button type="button" onclick="insertLink('en')">Link</button>
            <button type="button" onclick="insertImg('en')">Img</button>
            <button type="button" onclick="wrap('en','<strong>','</strong>')">Strong</button>
            <button type="button" onclick="wrap('en','<br>','')">BR</button>
          </div>
          <textarea name="content_en" id="editor_en" class="editor-textarea" style="border-radius:0 0 6px 6px;"><?= htmlspecialchars($page['content_en'] ?? '') ?></textarea>
          <div class="editor-hint">HTML is supported. Use toolbar buttons or type tags directly.</div>
        </div>

        <!-- Tamil Content -->
        <div class="form-group">
          <label class="form-label">Content (Tamil)</label>
          <div class="editor-toolbar">
            <button type="button" onclick="fmt('ta','bold')"><b>B</b></button>
            <button type="button" onclick="fmt('ta','italic')"><i>I</i></button>
            <button type="button" onclick="fmt('ta','underline')"><u>U</u></button>
            <span class="sep"></span>
            <button type="button" onclick="wrap('ta','<h2>','</h2>')">H2</button>
            <button type="button" onclick="wrap('ta','<h3>','</h3>')">H3</button>
            <button type="button" onclick="wrap('ta','<p>','</p>')">P</button>
            <span class="sep"></span>
            <button type="button" onclick="wrap('ta','<ul>\n<li>','</li>\n</ul>')">UL</button>
            <button type="button" onclick="wrap('ta','<ol>\n<li>','</li>\n</ol>')">OL</button>
            <button type="button" onclick="wrap('ta','<li>','</li>')">LI</button>
            <span class="sep"></span>
            <button type="button" onclick="insertLink('ta')">Link</button>
            <button type="button" onclick="wrap('ta','<strong>','</strong>')">Strong</button>
            <button type="button" onclick="wrap('ta','<br>','')">BR</button>
          </div>
          <textarea name="content_ta" id="editor_ta" class="editor-textarea" style="border-radius:0 0 6px 6px;"><?= htmlspecialchars($page['content_ta'] ?? '') ?></textarea>
          <div class="editor-hint">Leave empty to show only English content.</div>
        </div>

        <!-- Image + Status -->
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label class="form-label">Page Image (optional)</label>
              <input type="file" name="image" class="form-control-file" accept="image/*">
              <?php if ($page['image']): ?>
              <div class="mt-2">
                <img src="<?= UPLOADS_URL ?>/pages/<?= h($page['image']) ?>" style="height:60px;border-radius:4px;border:1px solid #ddd;">
                <small class="text-muted d-block mt-1"><?= h($page['image']) ?></small>
              </div>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label class="form-label">Status</label>
              <select name="status" class="form-control">
                <option value="1" <?= $page['status'] ? 'selected' : '' ?>>Active</option>
                <option value="0" <?= !$page['status'] ? 'selected' : '' ?>>Hidden</option>
              </select>
            </div>
          </div>
          <div class="col-md-3">
            <div class="form-group">
              <label class="form-label">&nbsp;</label>
              <a href="<?= SITE_URL ?>/<?= h($page['slug']) ?>.php" target="_blank" class="btn btn-outline-secondary btn-block">
                <i class="fas fa-eye mr-1"></i>View Page
              </a>
            </div>
          </div>
        </div>

        <!-- SEO -->
        <hr>
        <h6 class="text-muted mb-3"><i class="fas fa-search mr-1"></i>SEO (optional)</h6>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label class="form-label">Meta Title</label>
              <input type="text" name="meta_title" class="form-control" value="<?= h($page['meta_title'] ?? '') ?>">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label class="form-label">Meta Description</label>
              <input type="text" name="meta_desc" class="form-control" value="<?= h($page['meta_desc'] ?? '') ?>">
            </div>
          </div>
        </div>

        <hr>
        <button type="submit" class="btn btn-sc btn-lg">
          <i class="fas fa-save mr-2"></i>Save Changes
        </button>
        <a href="pages.php" class="btn btn-outline-secondary btn-lg ml-2">Cancel</a>

      </form>
    </div>
  </div>

  <!-- RIGHT: info + tips -->
  <div class="col-lg-4">
    <div class="admin-card">
      <h5><i class="fas fa-info-circle mr-2"></i>Page Info</h5>
      <table class="table table-sm">
        <tr><td class="text-muted">Slug</td><td><code><?= h($page['slug']) ?></code></td></tr>
        <tr><td class="text-muted">Template</td><td><span class="badge badge-info"><?= ucfirst($page['template']) ?></span></td></tr>
        <tr><td class="text-muted">Updated</td><td><?= date('d M Y H:i', strtotime($page['updated_at'])) ?></td></tr>
        <tr><td class="text-muted">Status</td><td><span class="badge-status-<?= $page['status'] ?>"><?= $page['status'] ? 'Active' : 'Hidden' ?></span></td></tr>
      </table>
      <a href="<?= SITE_URL ?>/<?= h($page['slug']) ?>.php" target="_blank" class="btn btn-sc btn-block mt-2">
        <i class="fas fa-external-link-alt mr-2"></i>View Live Page
      </a>
    </div>

    <div class="admin-card mt-3">
      <h5><i class="fas fa-code mr-2"></i>HTML Quick Reference</h5>
      <table class="table table-sm" style="font-size:12px;">
        <tr><td><code>&lt;p&gt;text&lt;/p&gt;</code></td><td>Paragraph</td></tr>
        <tr><td><code>&lt;h2&gt;text&lt;/h2&gt;</code></td><td>Heading</td></tr>
        <tr><td><code>&lt;strong&gt;text&lt;/strong&gt;</code></td><td>Bold</td></tr>
        <tr><td><code>&lt;em&gt;text&lt;/em&gt;</code></td><td>Italic</td></tr>
        <tr><td><code>&lt;br&gt;</code></td><td>Line break</td></tr>
        <tr><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td><td>List</td></tr>
        <tr><td><code>&lt;a href="url"&gt;text&lt;/a&gt;</code></td><td>Link</td></tr>
        <tr><td><code>&lt;img src="url"&gt;</code></td><td>Image</td></tr>
      </table>
    </div>
  </div>

</div>

<script>
function getEl(id) { return document.getElementById('editor_' + id); }

function wrap(id, before, after) {
    var el = getEl(id);
    var start = el.selectionStart, end = el.selectionEnd;
    var sel = el.value.substring(start, end);
    var replacement = before + sel + after;
    el.value = el.value.substring(0, start) + replacement + el.value.substring(end);
    el.focus();
    el.selectionStart = start + before.length;
    el.selectionEnd   = start + before.length + sel.length;
}

function fmt(id, tag) {
    var tags = { bold: ['<strong>','</strong>'], italic: ['<em>','</em>'], underline: ['<u>','</u>'] };
    wrap(id, tags[tag][0], tags[tag][1]);
}

function insertLink(id) {
    var url  = prompt('Enter URL:', 'https://');
    if (!url) return;
    var text = prompt('Link text:', 'Click here');
    if (!text) return;
    var el = getEl(id);
    var pos = el.selectionStart;
    var ins = '<a href="' + url + '">' + text + '</a>';
    el.value = el.value.substring(0, pos) + ins + el.value.substring(pos);
    el.focus();
}

function insertImg(id) {
    var url = prompt('Enter image URL or path:', '/New/uploads/pages/');
    if (!url) return;
    var alt = prompt('Alt text (optional):', '');
    var el  = getEl(id);
    var pos = el.selectionStart;
    var ins = '<img src="' + url + '" alt="' + alt + '" style="max-width:100%;">';
    el.value = el.value.substring(0, pos) + ins + el.value.substring(pos);
    el.focus();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
