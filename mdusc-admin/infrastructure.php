<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

$page = db_fetch_one("SELECT * FROM sc_pages WHERE slug='infrastructure'");
if (!$page) {
    db_execute("INSERT INTO sc_pages (slug,page_name,title_en,title_ta,template) VALUES ('infrastructure','Infrastructure','Infrastructure','கட்டமைப்பு','list')");
    $page = db_fetch_one("SELECT * FROM sc_pages WHERE slug='infrastructure'");
}
$page_id = $page['id'];

// Ensure default sections exist
$default_sections = [
    ['Computer Lab',      'கணினி ஆய்வகம்',       0],
    ['Language Lab',      'மொழி ஆய்வகம்',         1],
    ['Smart Class Room',  'ஸ்மார்ட் வகுப்பறை',    2],
    ['Seminar Hall',      'கருத்தரங்கு அரங்கம்',  3],
    ['Auditorium',        'அரங்கம்',               4],
    ['Library',           'நூலகம்',                5],
];
$existing = db_fetch_all("SELECT * FROM sc_page_sections WHERE page_id=? ORDER BY sort_order", [$page_id]);
if (count($existing) < count($default_sections)) {
    $existing_titles = array_column($existing, 'title_en');
    foreach ($default_sections as $s) {
        if (!in_array($s[0], $existing_titles)) {
            db_execute("INSERT INTO sc_page_sections (page_id,title_en,title_ta,sort_order,status) VALUES (?,?,?,?,1)",
                [$page_id, $s[0], $s[1], $s[2]]);
        }
    }
    $existing = db_fetch_all("SELECT * FROM sc_page_sections WHERE page_id=? ORDER BY sort_order", [$page_id]);
}

// Handle save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($existing as $sec) {
        $sid = $sec['id'];
        $img = $sec['image'] ?? null;
        if (!empty($_FILES["image_$sid"]['name'])) {
            $up = upload_file($_FILES["image_$sid"], 'infrastructure');
            if ($up['success']) $img = basename($up['path']);
        }
        db_execute(
            "UPDATE sc_page_sections SET title_en=?,title_ta=?,content_en=?,content_ta=?,image=? WHERE id=?",
            [
                $_POST["title_en_$sid"]   ?? $sec['title_en'],
                $_POST["title_ta_$sid"]   ?? $sec['title_ta'],
                $_POST["content_en_$sid"] ?? '',
                $_POST["content_ta_$sid"] ?? '',
                $img, $sid
            ]
        );
    }
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Infrastructure page updated.'];
    header('Location: infrastructure.php'); exit;
}

$sections = db_fetch_all("SELECT * FROM sc_page_sections WHERE page_id=? ORDER BY sort_order", [$page_id]);

$admin_page = 'Infrastructure Page';
require_once __DIR__ . '/includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="mb-0"><i class="fas fa-building mr-2"></i>Infrastructure Page</h5>
        <small class="text-muted">Manage all infrastructure facility sections</small>
    </div>
    <a href="<?= SITE_URL ?>/infrastructure.php" target="_blank" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-eye mr-1"></i>View Page
    </a>
</div>

<form method="POST" enctype="multipart/form-data">
<?php foreach ($sections as $i => $sec):
    $sid = $sec['id'];
?>
<div class="admin-card mb-4">
    <h5>
        <i class="fas fa-building mr-2 text-danger"></i>
        <?= h($sec['title_en']) ?>
        <span class="text-muted" style="font-size:13px;font-weight:400;margin-left:8px;"><?= h($sec['title_ta'] ?? '') ?></span>
    </h5>
    <div class="row">
        <!-- Image -->
        <div class="col-md-3">
            <?php
            $img_url = !empty($sec['image'])
                ? UPLOADS_URL . '/infrastructure/' . $sec['image']
                : IMG_URL . '/senclg.jpg';
            ?>
            <div class="text-center mb-3">
                <img src="<?= $img_url ?>" id="preview_<?= $sid ?>"
                     style="width:100%;height:160px;object-fit:cover;border-radius:6px;border:3px solid #eee;box-shadow:0 2px 8px rgba(0,0,0,.1);">
            </div>
            <div class="form-group">
                <label class="form-label">Photo / Image</label>
                <input type="file" name="image_<?= $sid ?>" class="form-control-file"
                       accept="image/*" onchange="previewImg(this,'preview_<?= $sid ?>')">
            </div>
        </div>
        <!-- Content -->
        <div class="col-md-9">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Section Title (English)</label>
                        <input type="text" name="title_en_<?= $sid ?>" class="form-control"
                               value="<?= h($sec['title_en']) ?>" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Section Title (Tamil)</label>
                        <input type="text" name="title_ta_<?= $sid ?>" class="form-control"
                               value="<?= h($sec['title_ta'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Content (English)</label>
                <div class="editor-toolbar">
                    <button type="button" onclick="fmt('en_<?= $sid ?>','bold')"><b>B</b></button>
                    <button type="button" onclick="fmt('en_<?= $sid ?>','italic')"><i>I</i></button>
                    <button type="button" onclick="wrap('en_<?= $sid ?>','<p>','</p>')">P</button>
                    <button type="button" onclick="wrap('en_<?= $sid ?>','<ul>\n<li>','</li>\n</ul>')">UL</button>
                    <button type="button" onclick="wrap('en_<?= $sid ?>','<li>','</li>')">LI</button>
                    <button type="button" onclick="wrap('en_<?= $sid ?>','<br>','')">BR</button>
                </div>
                <textarea name="content_en_<?= $sid ?>" id="editor_en_<?= $sid ?>"
                          class="editor-textarea"
                          style="border-radius:0 0 6px 6px;min-height:140px;"><?= htmlspecialchars($sec['content_en'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Content (Tamil)</label>
                <textarea name="content_ta_<?= $sid ?>"
                          class="editor-textarea"
                          style="min-height:80px;"><?= htmlspecialchars($sec['content_ta'] ?? '') ?></textarea>
                <small class="text-muted">Leave empty to show only English</small>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<div class="text-right">
    <a href="<?= SITE_URL ?>/infrastructure.php" target="_blank" class="btn btn-outline-secondary mr-2">
        <i class="fas fa-eye mr-1"></i>Preview
    </a>
    <button type="submit" class="btn btn-sc btn-lg">
        <i class="fas fa-save mr-2"></i>Save All Changes
    </button>
</div>
</form>

<style>
.editor-toolbar{display:flex;flex-wrap:wrap;gap:4px;padding:6px 8px;background:#f1f1f1;border:1.5px solid #ddd;border-bottom:none;border-radius:6px 6px 0 0;}
.editor-toolbar button{background:#fff;border:1px solid #ccc;border-radius:4px;padding:2px 8px;font-size:12px;cursor:pointer;color:#333;}
.editor-toolbar button:hover{background:#c0392b;color:#fff;border-color:#c0392b;}
.editor-textarea{width:100%;font-family:'Courier New',monospace;font-size:13px;line-height:1.7;padding:10px 12px;border:1.5px solid #ddd;border-radius:6px;resize:vertical;background:#fafafa;}
.editor-textarea:focus{outline:none;border-color:#c0392b;background:#fff;box-shadow:0 0 0 3px rgba(192,57,43,.1);}
</style>

<script>
function previewImg(input, previewId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) { document.getElementById(previewId).src = e.target.result; };
        reader.readAsDataURL(input.files[0]);
    }
}
function getEl(id) { return document.getElementById('editor_' + id); }
function wrap(id, before, after) {
    var el = getEl(id); if (!el) return;
    var s = el.selectionStart, e = el.selectionEnd, sel = el.value.substring(s, e);
    el.value = el.value.substring(0, s) + before + sel + after + el.value.substring(e);
    el.focus();
}
function fmt(id, tag) {
    var tags = {bold:['<strong>','</strong>'],italic:['<em>','</em>']};
    wrap(id, tags[tag][0], tags[tag][1]);
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
