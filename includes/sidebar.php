<?php
// ============================================================
//  includes/sidebar.php — RIGHT side widgets
//  Simple clean cards with spacing, using site's color scheme
// ============================================================

$_s_news   = db_fetch_all("SELECT * FROM sc_notifications WHERE type='news' AND status=1 ORDER BY created_at DESC LIMIT 6");
$_s_ann    = db_fetch_all("SELECT * FROM sc_notifications WHERE type='announcement' AND status=1 ORDER BY created_at DESC LIMIT 5");
$_s_th_en  = get_setting('thought_en');
$_s_th_ta  = get_setting('thought_ta');

$_s_news_static = [
    'Admission open for Academic Year 2025-2026 — Apply Now',
    'Annual Day Celebration — Students are invited to participate',
    'Tamil Sangam Research Journal — New issue released',
    'NAAC Accreditation — College achieves Grade A',
];
$_s_ann_static = [
    'Last date for application: 30th June 2025',
    'Scholarship forms available at college office',
    'Examination schedule for April 2025 published',
    'Sports Day — All students must register by Friday',
];
$_s_th_static = 'கல்வி என்பது பள்ளியில் கற்றதை மறந்த பின்னர் மிஞ்சி நிற்பதுதான். — Education is what remains after one has forgotten what one has learned in school.';
?>

<style>
.sb-widget {
    background: #fff;
    border-radius: 6px;
    border: 1px solid #e8e8e8;
    margin-bottom: 20px;
    overflow: hidden;
}
.sb-widget-title {
    background: #c0392b;
    color: #fff;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    padding: 10px 14px;
    margin: 0;
}
.sb-widget-body {
    padding: 12px 14px;
}
.sb-news-item {
    padding: 8px 0;
    border-bottom: 1px dashed #eee;
    font-size: 13px;
    line-height: 1.5;
}
.sb-news-item:last-child { border-bottom: none; }
.sb-news-item a { color: #333; text-decoration: none; }
.sb-news-item a:hover { color: #c0392b; }
.sb-news-item .sb-date { font-size: 11px; color: #aaa; margin-top: 3px; }
.sb-ann-item {
    padding: 7px 0;
    border-bottom: 1px dashed #eee;
    font-size: 13px;
    line-height: 1.5;
}
.sb-ann-item:last-child { border-bottom: none; }
.sb-ann-item a { color: #333; text-decoration: none; }
.sb-ann-item a:hover { color: #c0392b; }
.sb-ann-item .sb-arrow { color: #c0392b; margin-right: 5px; font-size: 12px; }
.sb-ann-item .sb-date { font-size: 11px; color: #aaa; margin-top: 2px; padding-left: 16px; }
.sb-thought {
    font-style: italic;
    font-size: 13px;
    line-height: 1.9;
    color: #555;
    padding: 4px 0;
}
.sb-thought .quote-icon { color: #c0392b; font-size: 14px; }
</style>

<!-- Latest News Widget -->
<div class="sb-widget wow fadeInRight">
    <h4 class="sb-widget-title"><i class="fa fa-newspaper-o mr-1"></i> <?= $lang==='ta' ? 'சமீபத்திய செய்திகள்' : 'Latest News' ?></h4>
    <div class="sb-widget-body">
        <div class="owl-carousel sb-news-slider">
            <?php if (!empty($_s_news)):
                foreach ($_s_news as $n): ?>
            <div class="sb-news-item">
                <a href="<?= SITE_URL ?>/news.php?type=news">
                    <?= h($lang==='ta' ? ($n['title_ta'] ?: $n['title_en']) : $n['title_en']) ?>
                </a>
                <div class="sb-date"><i class="fa fa-calendar mr-1"></i><?= date('d M Y', strtotime($n['created_at'])) ?></div>
            </div>
            <?php endforeach;
            else:
                foreach ($_s_news_static as $sn): ?>
            <div class="sb-news-item">
                <a href="<?= SITE_URL ?>/news.php?type=news"><?= h($sn) ?></a>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<!-- Announcements Widget -->
<div class="sb-widget wow fadeInRight">
    <h4 class="sb-widget-title"><i class="fa fa-bullhorn mr-1"></i> <?= $lang==='ta' ? 'அறிவிப்புகள்' : 'Announcements' ?></h4>
    <div class="sb-widget-body">
        <?php if (!empty($_s_ann)):
            foreach ($_s_ann as $a): ?>
        <div class="sb-ann-item">
            <a href="<?= SITE_URL ?>/news.php?type=announcement">
                <span class="sb-arrow">&#9658;</span>
                <?= h($lang==='ta' ? ($a['title_ta'] ?: $a['title_en']) : $a['title_en']) ?>
            </a>
            <?php if (!empty($a['pdf'])): ?>
            <a href="<?= UPLOADS_URL ?>/notifications/<?= h($a['pdf']) ?>" target="_blank"
               style="font-size:10px;color:#c0392b;font-weight:700;margin-left:20px;">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
            <?php endif; ?>
            <div class="sb-date"><i class="fa fa-calendar mr-1"></i><?= date('d M Y', strtotime($a['created_at'])) ?></div>
        </div>
        <?php endforeach;
        else:
            foreach ($_s_ann_static as $sa): ?>
        <div class="sb-ann-item">
            <a href="<?= SITE_URL ?>/news.php?type=announcement"><span class="sb-arrow">&#9658;</span><?= h($sa) ?></a>
        </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<!-- Thought for the Day Widget -->
<div class="sb-widget wow fadeInRight">
    <h4 class="sb-widget-title"><i class="fa fa-lightbulb-o mr-1"></i> <?= $lang==='ta' ? 'இன்றைய சிந்தனை' : 'Thought for the Day' ?></h4>
    <div class="sb-widget-body">
        <p class="sb-thought">
            <span class="quote-icon">&#8220;</span>
            <?php if ($_s_th_en || $_s_th_ta): ?>
            <?= h($lang==='ta' ? ($_s_th_ta ?: $_s_th_en) : $_s_th_en) ?>
            <?php else: ?>
            <?= h($_s_th_static) ?>
            <?php endif; ?>
            <span class="quote-icon">&#8221;</span>
        </p>
    </div>
</div>

<script>
$(document).ready(function(){
    $(".sb-news-slider").owlCarousel({
        items:1, loop:true, autoplay:true,
        autoplayTimeout:4000, autoplayHoverPause:true,
        dots:true, nav:false, animateOut:'fadeOut'
    });
});
</script>
