<?php
$page_title = 'Faculty';
require_once __DIR__ . '/includes/header.php';

$faculty = db_fetch_all(
    "SELECT f.*, d.title_en as dept_en, d.title_ta as dept_ta
     FROM sc_faculty f
     LEFT JOIN sc_departments d ON d.id = f.dept_id
     WHERE f.status = 1
     ORDER BY f.sort_order, f.name_en"
);

// Group by department
$grouped = [];
foreach ($faculty as $f) {
    $dept = ($lang==='ta' && !empty($f['dept_ta'])) ? $f['dept_ta'] : ($f['dept_en'] ?: ($lang==='ta'?'பிற':'General'));
    $grouped[$dept][] = $f;
}

$banner_title = ($lang==='ta') ? 'பேராசிரியர்கள்' : 'Faculty';
$banner_sub   = ($lang==='ta') ? 'முகப்பு / பேராசிரியர்கள்' : 'Home / Faculty';
?>

<!-- Page Banner -->
<div style="position:relative;width:100%;height:200px;overflow:hidden;display:block;background:#014406;">
    <img src="<?= IMG_URL ?>/img/page-banner.jpg" alt="<?= h($banner_title) ?>"
         style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:1;">
    <div style="position:absolute;top:0;left:0;right:0;bottom:0;width:100%;height:100%;
                background:rgba(1,68,6,0.65);z-index:10;
                display:-webkit-box;display:-webkit-flex;display:-ms-flexbox;display:flex;
                -webkit-flex-direction:column;flex-direction:column;
                -webkit-align-items:center;align-items:center;
                -webkit-justify-content:center;justify-content:center;text-align:center;padding:0 20px;">
        <h1 style="color:#fdbe33!important;font-size:28px;font-weight:700;margin:0 0 10px;
                   text-transform:uppercase;letter-spacing:1px;font-family:'Poppins',sans-serif;"><?= h($banner_title) ?></h1>
        <div style="background:rgba(253,190,51,0.9);color:#014406!important;font-weight:600;
                    padding:5px 22px;border-radius:3px;font-size:13px;display:inline-block;"><?= h($banner_sub) ?></div>
    </div>
</div>

<!-- Page Body -->
<div class="single" style="padding:20px 0 40px;background:#fff;;background:#fff">
    <div class="container-fluid" style="padding:0 30px;">
        <div class="row" style="margin:0;">

            <!-- LEFT: Faculty list -->
            <div class="col-lg-8" style="padding-right:25px;">
                <!-- Section Title -->
                <h4 style="color:#014406;font-weight:700;margin-bottom:20px;padding-bottom:10px;
                            border-bottom:3px solid #fdbe33;display:inline-block;">
                    <i class="fas fa-chalkboard-teacher mr-2"></i>
                    <?= $lang==='ta' ? 'பேராசிரியர்கள்' : 'Faculty' ?>
                </h4>

                <?php if (empty($faculty)): ?>
                <p style="color:#aaa;font-style:italic;">Content coming soon.</p>
                <?php else: ?>

                <!-- Page Title -->
                <h4 style="color:#014406;font-weight:700;margin-bottom:20px;padding-bottom:10px;
                           border-bottom:3px solid #fdbe33;display:inline-block;">
                    <i class="fas fa-chalkboard-teacher mr-2"></i>
                    <?= $lang==='ta' ? 'பேராசிரியர்கள்' : 'Faculty' ?>
                </h4>

                <!-- Department Filter Tabs -->
                <div style="margin-bottom:24px;display:flex;flex-wrap:wrap;gap:8px;">
                    <button class="dept-btn active" data-dept="all"
                            style="padding:6px 16px;border-radius:20px;border:2px solid #014406;
                                   background:#014406;color:#fdbe33;font-size:13px;font-weight:600;cursor:pointer;">
                        <?= $lang==='ta' ? 'அனைத்தும்' : 'All' ?>
                    </button>
                    <?php foreach (array_keys($grouped) as $dept_name): ?>
                    <button class="dept-btn" data-dept="<?= h($dept_name) ?>"
                            style="padding:6px 16px;border-radius:20px;border:2px solid #014406;
                                   background:#fff;color:#014406;font-size:13px;font-weight:600;cursor:pointer;">
                        <?= h($dept_name) ?>
                    </button>
                    <?php endforeach; ?>
                </div>

                <?php foreach ($grouped as $dept_name => $members): ?>
                <div class="dept-group wow fadeInUp" data-dept="<?= h($dept_name) ?>" style="margin-bottom:36px;">
                    <h5 style="color:#014406;font-weight:700;border-left:4px solid #fdbe33;
                               padding-left:12px;margin-bottom:20px;">
                        <?= h($dept_name) ?>
                    </h5>
                    <div class="row">
                    <?php foreach ($members as $f):
                        $photo = $f['photo']
                            ? UPLOADS_URL . '/faculty/' . $f['photo']
                            : IMG_URL . '/img/person-placeholder.jpg';
                        $name  = ($lang==='ta' && $f['name_ta'])        ? $f['name_ta']        : $f['name_en'];
                        $desig = ($lang==='ta' && $f['designation_ta']) ? $f['designation_ta'] : ($f['designation_en'] ?? '');
                        $pdf_en = $f['specialization']   ?? '';
                        $pdf_ta = $f['profile_pdf_ta']   ?? '';
                        $pdf    = ($lang==='ta' && $pdf_ta) ? $pdf_ta : $pdf_en;
                    ?>
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div style="background:#fff;border:1px solid #e8e8e8;border-radius:8px;
                                    overflow:hidden;text-align:center;
                                    box-shadow:0 2px 8px rgba(0,0,0,.06);">
                            <?php if ($f['photo']): ?>
                            <img src="<?= h($photo) ?>" alt="<?= h($name) ?>"
                                 style="width:100%;height:160px;object-fit:cover;object-position:top;">
                            <?php else: ?>
                            <div style="width:100%;height:160px;background:#f0f7f0;
                                        display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-user-circle" style="font-size:80px;color:#c8dfc8;"></i>
                            </div>
                            <?php endif; ?>
                            <div style="padding:12px 10px;">
                                <div style="font-weight:700;font-size:14px;color:#222;
                                            margin-bottom:3px;line-height:1.3;">
                                    <?= h($name) ?>
                                </div>
                                <?php if ($desig): ?>
                                <div style="font-size:11px;color:#014406;font-weight:600;
                                            background:#f0f7f0;padding:2px 8px;border-radius:3px;
                                            display:inline-block;margin-bottom:8px;">
                                    <?= h($desig) ?>
                                </div>
                                <?php endif; ?>
                                <?php if ($pdf): ?>
                                <div>
                                    <button onclick="viewProfile('<?= UPLOADS_URL ?>/faculty/<?= h($pdf) ?>')"
                                            style="background:#014406;color:#fdbe33;border:none;
                                                   padding:5px 14px;border-radius:4px;font-size:12px;
                                                   font-weight:600;cursor:pointer;width:100%;">
                                        <i class="fas fa-user mr-1"></i>
                                        <?= $lang==='ta' ? 'சுயவிவரம்' : 'View Profile' ?>
                                    </button>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>

                <?php endif; ?>
            </div>
            <!-- /LEFT -->

            <!-- RIGHT: Sidebar -->
            <div class="col-lg-4" style="padding-left:10px;">
                <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
            </div>

        </div>
    </div>
</div>

<!-- PDF Popup Modal -->
<div id="pdfModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;
                           background:rgba(0,0,0,.75);z-index:9999;
                           -webkit-align-items:center;align-items:center;
                           -webkit-justify-content:center;justify-content:center;
                           display:none;">
    <div style="background:#fff;width:90%;max-width:860px;height:88vh;border-radius:8px;
                overflow:hidden;position:relative;display:flex;flex-direction:column;">
        <div style="background:#014406;color:#fdbe33;padding:12px 20px;display:flex;
                    align-items:center;justify-content:space-between;flex-shrink:0;">
            <span style="font-weight:700;font-size:15px;">
                <i class="fas fa-file-pdf mr-2"></i>
                <?= $lang==='ta' ? 'பேராசிரியர் சுயவிவரம்' : 'Faculty Profile' ?>
            </span>
            <button onclick="closePdf()"
                    style="background:none;border:none;color:#fdbe33;font-size:22px;
                           cursor:pointer;line-height:1;">&times;</button>
        </div>
        <iframe id="pdfFrame" src="" style="flex:1;border:none;width:100%;"></iframe>
    </div>
</div>

<script>
function viewProfile(url) {
    document.getElementById('pdfFrame').src = url;
    var modal = document.getElementById('pdfModal');
    modal.style.display = '-webkit-flex';
    modal.style.display = 'flex';
}
function closePdf() {
    document.getElementById('pdfModal').style.display = 'none';
    document.getElementById('pdfFrame').src = '';
}
// Close on backdrop click
document.getElementById('pdfModal').addEventListener('click', function(e) {
    if (e.target === this) closePdf();
});
// Close on Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closePdf();
});

// Department filter
document.querySelectorAll('.dept-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        // Style reset
        document.querySelectorAll('.dept-btn').forEach(function(b) {
            b.style.background = '#fff';
            b.style.color = '#014406';
        });
        this.style.background = '#014406';
        this.style.color = '#fdbe33';

        var selected = this.dataset.dept;
        document.querySelectorAll('.dept-group').forEach(function(g) {
            g.style.display = (selected === 'all' || g.dataset.dept === selected) ? '' : 'none';
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
