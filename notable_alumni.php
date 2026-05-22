<?php
$page_title = 'Notable Alumni';
require_once __DIR__ . '/includes/header.php';

$members = db_fetch_all("SELECT * FROM sc_notable_alumni WHERE status=1 ORDER BY sort_order, name_en");

$banner_title = ($lang === 'ta') ? 'சிறந்த பழைய மாணவர்கள்' : 'Notable Alumni';
$banner_sub   = ($lang === 'ta') ? 'முகப்பு / சிறந்த பழைய மாணவர்கள்' : 'Home / Notable Alumni';
?>

<!-- Page Banner -->
<div style="position:relative;width:100%;height:200px;overflow:hidden;display:block;background:#014406;">
    <img src="<?= IMG_URL ?>/img/carousel-1.jpg" alt="<?= h($banner_title) ?>"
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
<div class="single" style="padding:20px 0 30px;">
    <div class="container-fluid" style="padding:0 30px;">
        <div class="row" style="margin:0;">

            <!-- LEFT: content -->
            <div class="col-lg-8" style="padding-right:25px;">

                <?php if (empty($members)): ?>
                <p style="color:#aaa;font-style:italic;">Content coming soon.</p>
                <?php else: ?>

                <div class="row wow fadeInUp">
                    <?php foreach ($members as $m):
                        $photo = $m['photo']
                            ? UPLOADS_URL . '/notable_alumni/' . $m['photo']
                            : IMG_URL . '/person-placeholder.jpg';
                        $name  = ($lang==='ta' && $m['name_ta'])     ? $m['name_ta']     : $m['name_en'];
                        $pos   = ($lang==='ta' && $m['position_ta']) ? $m['position_ta'] : ($m['position_en'] ?? '');
                        $desc  = ($lang==='ta' && $m['description_ta']) ? $m['description_ta'] : ($m['description_en'] ?? '');
                    ?>
                    <div class="col-md-6 mb-4">
                        <div style="background:#fff;border:1px solid #e8e8e8;border-radius:8px;
                                    overflow:hidden;display:flex;gap:0;
                                    box-shadow:0 2px 8px rgba(0,0,0,.06);">
                            <!-- Photo -->
                            <div style="flex-shrink:0;width:110px;">
                                <img src="<?= h($photo) ?>" alt="<?= h($name) ?>"
                                     style="width:110px;height:140px;object-fit:cover;object-position:top;display:block;">
                            </div>
                            <!-- Details -->
                            <div style="padding:14px 14px;flex:1;min-width:0;">
                                <div style="font-weight:700;font-size:15px;color:#222;margin-bottom:4px;line-height:1.3;">
                                    <?= h($name) ?>
                                </div>
                                <?php if ($m['batch']): ?>
                                <div style="font-size:11px;color:#888;margin-bottom:6px;">
                                    <i class="fas fa-graduation-cap mr-1"></i>
                                    <?= $lang==='ta' ? 'தேர்ச்சி: ' : 'Batch: ' ?><?= h($m['batch']) ?>
                                </div>
                                <?php endif; ?>
                                <?php if ($pos): ?>
                                <div style="font-size:12px;font-weight:600;color:#014406;
                                            background:#f0f7f0;padding:3px 8px;border-radius:3px;
                                            display:inline-block;margin-bottom:8px;">
                                    <i class="fas fa-briefcase mr-1"></i><?= h($pos) ?>
                                </div>
                                <?php endif; ?>
                                <?php if ($desc): ?>
                                <div style="font-size:12px;color:#666;line-height:1.5;">
                                    <?= h($desc) ?>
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