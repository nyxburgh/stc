<?php
$page_title = 'News & Announcements';
require_once __DIR__ . '/includes/header.php';

$banner_title = ($lang === 'ta') ? 'செய்திகள் & அறிவிப்புகள்' : 'News & Announcements';
$banner_sub   = ($lang === 'ta') ? 'முகப்பு / செய்திகள்' : 'Home / News & Announcements';

$type_filter = $_GET['type'] ?? 'all';
$open_id     = (int)($_GET['open'] ?? 0);

// Fetch all — latest first
$all_items = db_fetch_all("SELECT * FROM sc_notifications WHERE status=1 ORDER BY created_at DESC");

$news          = array_values(array_filter($all_items, fn($r) => $r['type']==='news'));
$announcements = array_values(array_filter($all_items, fn($r) => $r['type']==='announcement'));
$events        = array_values(array_filter($all_items, fn($r) => $r['type']==='event'));

// Display list
if ($type_filter === 'announcement')     $display = $announcements;
elseif ($type_filter === 'news')         $display = $news;
elseif ($type_filter === 'event')        $display = $events;
else                                     $display = $all_items;

// Gallery sidebar
$gallery_imgs = db_fetch_all("SELECT gi.image FROM sc_gallery_images gi
    INNER JOIN sc_gallery_albums ga ON ga.id=gi.album_id
    WHERE ga.status=1 AND gi.image IS NOT NULL
    ORDER BY RAND() LIMIT 8");

$type_cfg = [
    'news'         => ['color'=>'#014406','bclass'=>'success',  'label'=>[$lang==='ta'?'செய்தி':'News',          'success']],
    'announcement' => ['color'=>'#e67e22','bclass'=>'warning',  'label'=>[$lang==='ta'?'அறிவிப்பு':'Announcement','warning']],
    'event'        => ['color'=>'#2980b9','bclass'=>'info',     'label'=>[$lang==='ta'?'நிகழ்வு':'Event',         'info']],
];
?>

<!-- Banner -->
<div style="position:relative;width:100%;height:200px;overflow:hidden;background:#014406;">
    <img src="<?= IMG_URL ?>/img/page-banner.jpg" alt="<?= h($banner_title) ?>"
         style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:1;">
    <div style="position:absolute;inset:0;background:rgba(1,68,6,.65);z-index:10;
                display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:0 20px;">
        <h1 style="color:#fdbe33!important;font-size:28px;font-weight:700;margin:0 0 10px;
                   text-transform:uppercase;letter-spacing:1px;"><?= h($banner_title) ?></h1>
        <div style="background:rgba(253,190,51,.9);color:#014406!important;font-weight:600;
                    padding:5px 22px;border-radius:3px;font-size:13px;"><?= h($banner_sub) ?></div>
    </div>
</div>

<div class="single" style="padding:20px 0 40px;background:#fff;">
<div class="container-fluid" style="padding:0 30px;">
<div class="row" style="margin:0;">

    <!-- LEFT -->
    <div class="col-lg-8" style="padding-right:25px;">

        <!-- Tabs -->
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:24px;">
            <?php
            $tabs = [
                'all'          => [$lang==='ta'?'அனைத்தும்':'All',            count($all_items)],
                'announcement' => [$lang==='ta'?'அறிவிப்புகள்':'Announcements', count($announcements)],
                'news'         => [$lang==='ta'?'செய்திகள்':'News',             count($news)],
                'event'        => [$lang==='ta'?'நிகழ்வுகள்':'Events',          count($events)],
            ];
            foreach ($tabs as $key => [$label,$cnt]):
                $active = ($type_filter === $key);
            ?>
            <a href="?type=<?= $key ?>"
               style="padding:7px 18px;border-radius:20px;font-size:13px;font-weight:600;text-decoration:none;
                      background:<?= $active?'#014406':'#fff' ?>;color:<?= $active?'#fdbe33':'#014406' ?>;
                      border:2px solid #014406;">
                <?= $label ?> <span style="opacity:.7;">(<?= $cnt ?>)</span>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- List -->
        <?php if (empty($display)): ?>
        <p style="color:#aaa;font-style:italic;"><?= $lang==='ta'?'தகவல்கள் இல்லை.':'No items found.' ?></p>
        <?php else: ?>
        <?php foreach ($display as $item):
            $cfg   = $type_cfg[$item['type']] ?? $type_cfg['news'];
            $title = ($lang==='ta' && $item['title_ta']) ? $item['title_ta'] : $item['title_en'];
        ?>
        <div style="margin-bottom:8px;">
            <div style="background:#fff;border:1px solid #eee;border-radius:8px;
                        border-left:4px solid <?= $cfg['color'] ?>;
                        box-shadow:0 2px 8px rgba(0,0,0,.04);">
                <!-- Title row -->
                <div onclick="toggleItem('ni_<?= $item['id'] ?>')"
                     style="display:flex;align-items:center;justify-content:space-between;
                            padding:12px 18px;cursor:pointer;"
                     onmouseover="this.style.background='#f8f8f8'" onmouseout="this.style.background=''">
                    <div style="display:flex;align-items:center;gap:10px;flex:1;min-width:0;">
                        <span class="badge badge-<?= $cfg['label'][1] ?>" style="font-size:10px;flex-shrink:0;">
                            <?= $cfg['label'][0] ?>
                        </span>
                        <span style="font-weight:700;font-size:14px;color:#222;line-height:1.4;">
                            <?= h($title) ?>
                        </span>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;flex-shrink:0;margin-left:10px;">
                        <?php if (!empty($item['pdf'])): ?>
                        <span style="font-size:11px;color:#c0392b;font-weight:600;">
                            <i class="fas fa-file-pdf"></i> PDF
                        </span>
                        <?php endif; ?>
                        <span style="font-size:11px;color:#aaa;white-space:nowrap;">
                            <?= date('d M Y', strtotime($item['created_at'])) ?>
                        </span>
                        <i class="fas fa-chevron-down" id="arr_ni_<?= $item['id'] ?>"
                           style="color:#014406;font-size:11px;transition:.3s;"></i>
                    </div>
                </div>
                <!-- Expandable content -->
                <div id="ni_<?= $item['id'] ?>" style="display:none;border-top:1px solid #f0f0f0;padding:18px;">
                    <?php
                    $desc = ($lang==='ta' && $item['desc_ta']) ? $item['desc_ta'] : ($item['desc_en'] ?? '');
                    if (!empty($item['image'])): ?>
                    <img src="<?= UPLOADS_URL ?>/notifications/<?= h($item['image']) ?>"
                         style="float:right;width:140px;margin:0 0 12px 16px;border-radius:6px;border:2px solid #eee;">
                    <?php endif; ?>
                    <?php if ($desc): ?>
                    <div style="font-size:14px;color:#444;line-height:1.8;"><?= $desc ?></div>
                    <?php endif; ?>
                    <div style="clear:both;margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
                        <?php if (!empty($item['pdf'])): ?>
                        <a href="<?= UPLOADS_URL ?>/notifications/<?= h($item['pdf']) ?>" target="_blank"
                           style="display:inline-flex;align-items:center;gap:6px;background:#c0392b;color:#fff;
                                  padding:7px 14px;border-radius:5px;font-size:13px;font-weight:600;text-decoration:none;">
                            <i class="fas fa-file-pdf"></i>
                            <?= $lang==='ta'?'PDF பதிவிறக்கம்':'Download PDF' ?>
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($item['link'])): ?>
                        <a href="<?= h($item['link']) ?>" target="_blank"
                           style="display:inline-flex;align-items:center;gap:6px;background:#014406;color:#fdbe33;
                                  padding:7px 14px;border-radius:5px;font-size:13px;font-weight:600;text-decoration:none;">
                            <i class="fas fa-external-link-alt"></i>
                            <?= $lang==='ta'?'மேலும் அறிக':'Read More' ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- RIGHT: Sidebar -->
    <div class="col-lg-4" style="padding-left:10px;">

        <!-- Recent items auto-scroll ticker -->
        <div style="background:#fff;border:1px solid #eee;border-radius:8px;overflow:hidden;margin-bottom:20px;
                    box-shadow:0 2px 8px rgba(0,0,0,.04);">
            <div style="background:#014406;color:#fdbe33;padding:10px 16px;font-weight:700;font-size:14px;">
                <i class="fas fa-bell mr-2"></i>
                <?= $lang==='ta' ? 'சமீபத்திய அறிவிப்புகள்' : 'Recent Updates' ?>
            </div>
            <div style="height:260px;overflow:hidden;position:relative;">
                <div id="sideScroll" style="position:absolute;width:100%;top:0;">
                <?php foreach ($all_items as $si):
                    $sc = $type_cfg[$si['type']] ?? $type_cfg['news'];
                    $st = ($lang==='ta' && $si['title_ta']) ? $si['title_ta'] : $si['title_en'];
                ?>
                <div onclick="toggleItem('ni_<?= $si['id'] ?>')"
                     style="display:flex;align-items:flex-start;gap:8px;padding:10px 14px;
                            border-bottom:1px solid #f0f0f0;cursor:pointer;font-size:13px;"
                     onmouseover="this.style.background='#f0f7f0'" onmouseout="this.style.background=''">
                    <i class="fas fa-angle-right" style="color:<?= $sc['color'] ?>;margin-top:3px;flex-shrink:0;font-size:11px;"></i>
                    <div>
                        <div style="font-weight:600;color:#222;line-height:1.4;"><?= h($st) ?></div>
                        <div style="font-size:11px;color:#aaa;margin-top:2px;">
                            <span class="badge badge-<?= $sc['label'][1] ?>" style="font-size:9px;"><?= $sc['label'][0] ?></span>
                            <?= date('d M Y', strtotime($si['created_at'])) ?>
                            <?php if (!empty($si['pdf'])): ?><i class="fas fa-file-pdf" style="color:#c0392b;margin-left:4px;"></i><?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Gallery Slider -->
        <?php if (!empty($gallery_imgs)): ?>
        <div style="background:#f8f8f8;border-radius:8px;overflow:hidden;">
            <div style="background:#014406;color:#fdbe33;padding:10px 16px;font-weight:700;font-size:14px;">
                <i class="fas fa-images mr-2"></i>
                <?= $lang==='ta' ? 'புகைப்பட தொகுப்பு' : 'Photo Gallery' ?>
            </div>
            <div style="position:relative;height:180px;overflow:hidden;">
                <?php foreach ($gallery_imgs as $gi => $img): ?>
                <div class="g-slide" style="position:absolute;inset:0;opacity:<?= $gi===0?1:0 ?>;transition:opacity .8s;">
                    <img src="<?= UPLOADS_URL ?>/gallery/<?= h($img['image']) ?>"
                         style="width:100%;height:100%;object-fit:cover;">
                </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align:center;padding:8px;">
                <a href="<?= SITE_URL ?>/gallery.php" style="font-size:13px;color:#014406;font-weight:600;text-decoration:none;">
                    <i class="fas fa-arrow-right mr-1"></i><?= $lang==='ta'?'அனைத்து படங்களும்':'View All Photos' ?>
                </a>
            </div>
        </div>
        <?php endif; ?>

    </div>

</div>
</div>
</div>




<script>
function toggleItem(id) {
    var el    = document.getElementById(id);
    var arrow = document.getElementById('arr_' + id);
    if (!el) return;
    var isOpen = el.style.display !== 'none';
    // close all others
    document.querySelectorAll('[id^="ni_"]').forEach(function(e) {
        if (e.id !== id) {
            e.style.display = 'none';
            var a = document.getElementById('arr_' + e.id);
            if (a) a.style.transform = '';
        }
    });
    el.style.display = isOpen ? 'none' : '';
    if (arrow) arrow.style.transform = isOpen ? '' : 'rotate(180deg)';
    if (!isOpen) el.scrollIntoView({behavior:'smooth', block:'nearest'});
}

// Auto-open from ?open=ID
<?php if ($open_id): ?>
window.addEventListener('load', function(){
    toggleItem('ni_<?= $open_id ?>');
});
<?php endif; ?>

// Sidebar smooth scroll
(function(){
    var el = document.getElementById('sideScroll');
    if (!el) return;
    var h = el.parentElement.offsetHeight;
    var pos = h;
    el.style.top = pos + 'px';
    var paused = false;
    el.parentElement.addEventListener('mouseenter', function(){ paused = true; });
    el.parentElement.addEventListener('mouseleave', function(){ paused = false; });
    setInterval(function(){
        if (paused) return;
        pos -= 0.5;
        if (pos < -(el.scrollHeight)) pos = h;
        el.style.top = pos + 'px';
    }, 16);
})();

// Gallery slide
(function(){
    var slides = document.querySelectorAll('.g-slide');
    if (slides.length < 2) return;
    var cur = 0;
    setInterval(function(){
        slides[cur].style.opacity = 0;
        cur = (cur+1) % slides.length;
        slides[cur].style.opacity = 1;
    }, 3000);
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
