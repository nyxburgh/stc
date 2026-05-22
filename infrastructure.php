<?php
$page_title = 'Infrastructure';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';

$page     = get_page('infrastructure');
$page_id  = $page['id'] ?? 0;
$sections = $page_id
    ? db_fetch_all("SELECT * FROM sc_page_sections WHERE page_id=? AND status=1 ORDER BY sort_order", [$page_id])
    : [];
?>

<!-- Page Banner -->
<div style="position:relative;width:100%;height:200px;overflow:hidden;display:block;background:#014406;">
    <img src="<?= IMG_URL ?>/img/page-banner.jpg" alt="Infrastructure"
         style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:1;">
    <div style="position:absolute;top:0;left:0;right:0;bottom:0;width:100%;height:100%;
                background:rgba(1,68,6,0.65);z-index:10;
                display:-webkit-box;display:-webkit-flex;display:-ms-flexbox;display:flex;
                -webkit-flex-direction:column;flex-direction:column;
                -webkit-align-items:center;align-items:center;
                -webkit-justify-content:center;justify-content:center;
                text-align:center;padding:0 20px;">
        <h1 style="color:#fdbe33!important;font-size:28px;font-weight:700;margin:0 0 10px;
                   text-transform:uppercase;letter-spacing:1px;font-family:'Poppins',sans-serif;">Infrastructure</h1>
        <div style="background:rgba(253,190,51,0.9);color:#014406!important;font-weight:600;
                    padding:5px 22px;border-radius:3px;font-size:13px;display:inline-block;">Home / Infrastructure</div>
    </div>
</div>

<div class="single" style="padding:30px 0 40px;;background:#fff">
    <div class="container-fluid" style="padding:0 30px;">
        <div class="row" style="margin:0;">

            <!-- LEFT: facility sections -->
            <div class="col-lg-8" style="padding-right:25px;">

                <?php if (!empty($sections)): ?>
                <?php foreach ($sections as $i => $sec): ?>

                <div style="<?= $i > 0 ? 'margin-top:36px;padding-top:32px;border-top:2px dashed #e8e8e8;' : '' ?>overflow:hidden;">

                    <h3 style="color:#014406;font-size:18px;font-weight:700;margin-bottom:16px;
                                padding-bottom:8px;border-bottom:3px solid #fdbe33;display:inline-block;">
                        <?= h(($lang==='ta' && !empty($sec['title_ta'])) ? $sec['title_ta'] : $sec['title_en']) ?>
                    </h3>

                    <?php if (!empty($sec['image'])): ?>
                    <img src="<?= UPLOADS_URL ?>/infrastructure/<?= h($sec['image']) ?>"
                         alt="<?= h($sec['title_en']) ?>"
                         style="float:left;width:200px;height:150px;object-fit:cover;
                                margin:0 20px 12px 0;border-radius:6px;
                                border:3px solid #f0f0f0;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                    <?php endif; ?>

                    <?php if (!empty($sec['content_en']) || !empty($sec['content_ta'])): ?>
                        <?php
                        $sec_show = ($lang === 'ta' && !empty($sec['content_ta'])) ? $sec['content_ta'] : $sec['content_en'];
                        ?>
                        <div style="font-size:14px;line-height:1.8;color:#444;"><?= $sec_show ?></div>
                    <?php else: ?>
                    <p style="color:#aaa;font-style:italic;">Content coming soon.</p>
                    <?php endif; ?>

                    <div style="clear:both;"></div>
                </div>

                <?php endforeach; ?>
                <?php else: ?>
                <p style="color:#aaa;font-style:italic;">Infrastructure details coming soon.</p>
                <?php endif; ?>

            </div>

            <!-- RIGHT: sidebar -->
            <div class="col-lg-4" style="padding-left:10px;">
                <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
            </div>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
