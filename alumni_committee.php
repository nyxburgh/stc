<?php
$page_title = 'Alumni Committee';
require_once __DIR__ . '/includes/header.php';

$page       = get_page('alumni_committee');
$content_en = $page['content_en'] ?? '';
$content_ta = $page['content_ta'] ?? '';
$_show      = ($lang === 'ta' && !empty($content_ta)) ? $content_ta : $content_en;
$_show      = preg_replace('/<a\s/i', '<a target="_blank" rel="noopener" ', $_show);

$members = db_fetch_all("SELECT * FROM sc_alumni_committee WHERE status=1 ORDER BY sort_order, name_en");

$banner_title  = ($lang === 'ta' && !empty($page['title_ta'])) ? $page['title_ta'] : $page['title_en'];
$banner_sub    = ($lang === 'ta') ? 'முகப்பு / ' . (!empty($page['title_ta']) ? $page['title_ta'] : $page['title_en']) : 'Home / ' . $page['title_en'];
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
<div class="single" style="padding:20px 0 30px;;background:#fff">
    <div class="container-fluid" style="padding:0 30px;">
        <div class="row" style="margin:0;">

            <!-- LEFT: content -->
            <div class="col-lg-8" style="padding-right:25px;">

                <!-- Intro content from admin -->
                <?php if ($_show): ?>
                <div class="single-content wow fadeInUp" style="margin-bottom:28px;">
                    <?= $_show ?>
                </div>
                <?php endif; ?>

                <!-- Members grid -->
                <?php if (!empty($members)): ?>
                <h5 style="color:#014406;font-weight:700;border-left:4px solid #fdbe33;
                           padding-left:12px;margin-bottom:20px;" class="wow fadeInUp">
                    <i class="fas fa-users mr-2"></i>
                    <?= $lang==='ta' ? 'குழு உறுப்பினர்கள்' : 'Committee Members' ?>
                </h5>
                <div class="row wow fadeInUp">
                    <?php foreach ($members as $m):
                        $photo = $m['photo']
                            ? UPLOADS_URL . '/alumni_committee/' . $m['photo']
                            : IMG_URL . '/img/person-placeholder.jpg';
                        $name  = ($lang==='ta' && $m['name_ta']) ? $m['name_ta'] : $m['name_en'];
                        $desig = ($lang==='ta' && $m['designation_ta']) ? $m['designation_ta'] : ($m['designation_en'] ?? '');
                    ?>
                    <div class="col-6 col-md-4 col-lg-3 mb-4">
                        <div style="background:#fff;border:1px solid #e8e8e8;border-radius:8px;
                                    overflow:hidden;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.06);
                                    transition:transform .2s;" class="person-card">
                            <img src="<?= h($photo) ?>" alt="<?= h($name) ?>"
                                 style="width:100%;height:160px;object-fit:cover;object-position:top;">
                            <div style="padding:12px 10px;">
                                <div style="font-weight:700;font-size:14px;color:#222;margin-bottom:4px;line-height:1.3;">
                                    <?= h($name) ?>
                                </div>
                                <?php if ($desig): ?>
                                <div style="font-size:12px;color:#014406;font-weight:600;background:#f0f7f0;
                                            padding:3px 8px;border-radius:3px;display:inline-block;margin-top:2px;">
                                    <?= h($desig) ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

            </div>
            <!-- /LEFT -->

            <!-- RIGHT: sidebar -->
            <div class="col-lg-4" style="padding-left:10px;">
                <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
            </div>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
