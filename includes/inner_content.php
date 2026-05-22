<?php
// ============================================================
//  includes/inner_content.php
//  LEFT col-8: image floated left, content wraps around it
//  RIGHT col-4: sidebar widgets with spacing
// ============================================================

$_banner_img    = $banner_img    ?? IMG_URL . '/img/page-banner.jpg';
$_banner_title  = $banner_title  ?? ($page_title ?? 'Page');
$_banner_sub    = $banner_sub    ?? 'Home / ' . ($page_title ?? '');
$_sidebar_title = $sidebar_title ?? '';
$_sidebar_img   = $sidebar_img   ?? '';
$_sidebar_extra = $sidebar_extra ?? '';
$_content_en    = $content_en    ?? '';
$_content_ta    = $content_ta    ?? '';
?>

<!-- Page Banner -->
<div style="position:relative; width:100%; height:200px; overflow:hidden; display:block; background:#014406;">
    <img src="<?= h($_banner_img) ?>" alt="<?= h($_banner_title) ?>"
         style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; object-position:center; display:block; z-index:1;">
    <div style="position:absolute; top:0; left:0; right:0; bottom:0; width:100%; height:100%;
                background:rgba(1,68,6,0.65); z-index:10;
                display:-webkit-box; display:-webkit-flex; display:-ms-flexbox; display:flex;
                -webkit-box-orient:vertical; -webkit-flex-direction:column; flex-direction:column;
                -webkit-box-align:center; -webkit-align-items:center; align-items:center;
                -webkit-box-pack:center; -webkit-justify-content:center; justify-content:center;
                text-align:center; padding:0 20px;">
        <h1 style="color:#fdbe33 !important; font-size:28px; font-weight:700; margin:0 0 10px 0;
                   text-transform:uppercase; letter-spacing:1px; text-shadow:1px 2px 6px rgba(0,0,0,0.4);
                   line-height:1.3; font-family:'Poppins',sans-serif;">
            <?= h($_banner_title) ?>
        </h1>
        <div style="background:rgba(253,190,51,0.9); color:#014406 !important; font-weight:600;
                    padding:5px 22px; border-radius:3px; font-size:13px; display:inline-block;">
            <?= h($_banner_sub) ?>
        </div>
    </div>
</div>

<!-- Page Content -->
<div class="single" style="padding:20px 0 30px;">
    <div class="container-fluid" style="padding:0 30px;">
        <div class="row" style="margin:0;">

            <!-- LEFT: content area -->
            <div class="col-lg-8" style="padding-right:25px;">
                <div class="single-content wow fadeInUp" style="overflow:hidden;text-align:justify;">

                    <?php if ($_sidebar_img): ?>
                    <!-- Image floated left — content flows naturally around and below it -->
                    <img src="<?= h($_sidebar_img) ?>"
                         alt="<?= h($_sidebar_title) ?>"
                         style="float:left; width:220px; margin:4px 20px 12px 0; border-radius:6px; border:3px solid #f0f0f0;">
                    <?php if ($_sidebar_title): ?>
                    <h4 style="margin-top:0; color:#333;"><?= h($_sidebar_title) ?></h4>
                    <?php endif; ?>
                    <?php if ($_sidebar_extra): ?>
                    <div style="margin-bottom:10px;"><?= $_sidebar_extra ?></div>
                    <?php endif; ?>
                    <?php endif; ?>

                    <?php if ($_content_en || $_content_ta):
                        // PHP decides language — no CSS/JS dependency
                        $_show = ($lang === 'ta' && !empty($_content_ta)) ? $_content_ta : $_content_en;
                        // Force all links in DB content to open in new tab
                        $_show = preg_replace('/<a\s/i', '<a target="_blank" rel="noopener" ', $_show);
                        echo $_show;
                    else: ?>
                    <p style="color:#aaa; font-style:italic;">Content coming soon.</p>
                    <?php endif; ?>

                    <div style="clear:both;"></div>
                </div>
            </div>
            <!-- /LEFT -->

            <!-- RIGHT: sidebar widgets -->
            <div class="col-lg-4" style="padding-left:10px;">
                <?php require_once __DIR__ . '/sidebar.php'; ?>
            </div>
            <!-- /RIGHT -->

        </div>
    </div>
</div>