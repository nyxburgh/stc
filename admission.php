<?php
// ============================================================
//  admission.php — SAMPLE PAGE with download links
//  Pattern to follow for: rti.php, scholarships.php,
//  fees_structure.php, academic_calendar.php etc.
// ============================================================
$page_title = 'Admission';
require_once __DIR__ . '/includes/header.php';

// 1. Get main page content from DB
$page = get_page('admission');

// 2. Get download files for this page (category slug = 'admission')
//    Change the slug to match the category you created in admin Downloads
$downloads = get_downloads('admission');

// ── Banner config ────────────────────────────────────────────
$banner_title  = ($lang === 'ta' && !empty($page['title_ta'])) ? $page['title_ta'] : $page['title_en'];
$banner_sub    = ($lang === 'ta') ? 'முகப்பு / ' . (!empty($page['title_ta']) ? $page['title_ta'] : $page['title_en']) : 'Home / ' . $page['title_en'];

// ── Content from DB ──────────────────────────────────────────
$content_en = $page['content_en'] ?? '';
$content_ta = $page['content_ta'] ?? '';
$_show      = ($lang === 'ta' && !empty($content_ta)) ? $content_ta : $content_en;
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
                -webkit-justify-content:center;justify-content:center;
                text-align:center;padding:0 20px;">
        <h1 style="color:#fdbe33!important;font-size:28px;font-weight:700;margin:0 0 10px;
                   text-transform:uppercase;letter-spacing:1px;font-family:'Poppins',sans-serif;">
            <?= h($banner_title) ?>
        </h1>
        <div style="background:rgba(253,190,51,0.9);color:#014406!important;font-weight:600;
                    padding:5px 22px;border-radius:3px;font-size:13px;display:inline-block;">
            <?= h($banner_sub) ?>
        </div>
    </div>
</div>

<!-- Page Body -->
<div class="single" style="padding:20px 0 30px;;background:#fff">
    <div class="container-fluid" style="padding:0 30px;">
        <div class="row" style="margin:0;">

            <!-- ── LEFT: Main content ─────────────────────────── -->
            <div class="col-lg-8" style="padding-right:25px;">

                <!-- Page content from admin editor -->
                <?php if ($_show): ?>
                <div class="single-content wow fadeInUp" style="margin-bottom:30px;">
                    <?= $_show ?>
                </div>
                <?php else: ?>
                <div class="single-content wow fadeInUp" style="margin-bottom:30px;">
                    <h4 style="color:#014406;border-bottom:3px solid #fdbe33;padding-bottom:8px;display:inline-block;">
                        <?= $lang === 'ta' ? 'சேர்க்கை தகவல்' : 'Admission Information' ?>
                    </h4>
                    <p style="color:#aaa;font-style:italic;">Content coming soon.</p>
                </div>
                <?php endif; ?>

                <!-- ── Downloads Section ────────────────────── -->
                <?php if (!empty($downloads)): ?>
                <div class="wow fadeInUp">
                    <h5 style="color:#014406;font-weight:700;border-left:4px solid #fdbe33;
                               padding-left:12px;margin-bottom:16px;">
                        <i class="fas fa-download mr-2"></i>
                        <?= $lang === 'ta' ? 'பதிவிறக்கங்கள்' : 'Downloads' ?>
                    </h5>
                    <?php foreach ($downloads as $file): ?>
                        <?= download_link($file, $lang) ?>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

            </div>
            <!-- /LEFT -->

            <!-- ── RIGHT: Sidebar ────────────────────────────── -->
            <div class="col-lg-4" style="padding-left:10px;">
                <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
            </div>
            <!-- /RIGHT -->

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
