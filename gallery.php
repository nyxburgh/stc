<?php
$page_title = 'Gallery';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';

$albums = db_fetch_all("SELECT a.*, (SELECT COUNT(*) FROM sc_gallery_images i WHERE i.album_id=a.id) AS img_count FROM sc_gallery_albums a WHERE a.status=1 ORDER BY a.created_at DESC");

// If viewing a single album
$album_id = (int)($_GET['album'] ?? 0);
$album    = $album_id ? db_fetch_one("SELECT * FROM sc_gallery_albums WHERE id=? AND status=1", [$album_id]) : null;
$images   = $album ? db_fetch_all("SELECT * FROM sc_gallery_images WHERE album_id=? ORDER BY sort_order,id", [$album_id]) : [];
?>

<!-- Page Banner -->
<div style="position:relative;width:100%;height:200px;overflow:hidden;display:block;background:#014406;">
    <img src="<?= IMG_URL ?>/img/page-banner.jpg" alt=""
         style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:1;">
    <div style="position:absolute;top:0;left:0;right:0;bottom:0;width:100%;height:100%;
                background:rgba(1,68,6,0.65);z-index:10;
                display:-webkit-box;display:-webkit-flex;display:-ms-flexbox;display:flex;
                -webkit-flex-direction:column;flex-direction:column;
                -webkit-align-items:center;align-items:center;
                -webkit-justify-content:center;justify-content:center;
                text-align:center;padding:0 20px;">
        <h1 style="color:#fdbe33!important;font-size:28px;font-weight:700;margin:0 0 10px;
                   text-transform:uppercase;letter-spacing:1px;font-family:'Poppins',sans-serif;"><?= $album ? h($album['title_en']) : 'Gallery' ?></h1>
        <div style="background:rgba(253,190,51,0.9);color:#014406!important;font-weight:600;
                    padding:5px 22px;border-radius:3px;font-size:13px;display:inline-block;">Home / Gallery<?= $album ? ' / '.h($album['title_en']) : '' ?></div>
    </div>
</div>
</div>

<div class="single" style="padding:20px 0 40px;background:#fff;;background:#fff">
    <div class="container-fluid" style="padding:0 30px;">
        <div class="row" style="margin:0;">

            <!-- MAIN -->
            <div class="col-lg-8" style="padding-right:25px;">

                <?php if ($album): ?>
                <!-- Single album images -->
                <div class="mb-3">
                    <a href="gallery.php" style="color:#c0392b;font-size:13px;">
                        <i class="fa fa-arrow-left mr-1"></i>Back to Albums
                    </a>
                    <h4 class="d-inline ml-3" style="font-size:18px;font-weight:700;">
                        <?= h($lang==='ta' && !empty($album['title_ta']) ? $album['title_ta'] : $album['title_en']) ?>
                    </h4>
                </div>
                <div class="row" style="margin:0 -6px;">
                    <?php if (!empty($images)): foreach ($images as $img): ?>
                    <div class="col-6 col-md-4 col-lg-3" style="padding:6px;">
                        <a href="<?= UPLOADS_URL ?>/gallery/<?= h($img['image']) ?>" 
                           class="lightbox-link" data-caption="<?= h($img['caption_en'] ?? '') ?>">
                            <div style="overflow:hidden;border-radius:6px;border:2px solid #eee;">
                                <img src="<?= UPLOADS_URL ?>/gallery/<?= h($img['image']) ?>"
                                     style="width:100%;height:120px;object-fit:cover;display:block;
                                            transition:transform .3s;"
                                     onmouseover="this.style.transform='scale(1.08)'"
                                     onmouseout="this.style.transform='scale(1)'">
                            </div>
                        </a>
                    </div>
                    <?php endforeach; else: ?>
                    <div class="col-12"><p style="color:#aaa;font-style:italic;">No images in this album yet.</p></div>
                    <?php endif; ?>
                </div>

                <?php else: ?>
                <!-- Album grid -->
                <div class="row" style="margin:0 -8px;">
                    <?php if (!empty($albums)): foreach ($albums as $a): ?>
                    <div class="col-md-4 col-sm-6" style="padding:8px;">
                        <a href="gallery.php?album=<?= $a['id'] ?>" style="text-decoration:none;">
                            <div style="border-radius:8px;overflow:hidden;border:2px solid #eee;
                                        box-shadow:0 2px 8px rgba(0,0,0,.08);transition:box-shadow .2s;"
                                 onmouseover="this.style.boxShadow='0 4px 16px rgba(192,57,43,.2)'"
                                 onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,.08)'">
                                <?php
                                $cover = !empty($a['cover'])
                                    ? UPLOADS_URL.'/gallery/'.h($a['cover'])
                                    : IMG_URL.'/senclg.jpg';
                                ?>
                                <div style="overflow:hidden;height:160px;">
                                    <img src="<?= $cover ?>" alt="<?= h($a['title_en']) ?>"
                                         style="width:100%;height:160px;object-fit:cover;
                                                transition:transform .3s;"
                                         onmouseover="this.style.transform='scale(1.06)'"
                                         onmouseout="this.style.transform='scale(1)'">
                                </div>
                                <div style="padding:10px 12px;background:#fff;">
                                    <div style="font-weight:600;font-size:13px;color:#333;">
                                        <?= h($lang==='ta' && !empty($a['title_ta']) ? $a['title_ta'] : $a['title_en']) ?>
                                    </div>
                                    <div style="font-size:11px;color:#999;margin-top:3px;">
                                        <i class="fa fa-image mr-1"></i><?= $a['img_count'] ?> photos
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; else: ?>
                    <div class="col-12"><p style="color:#aaa;font-style:italic;">Gallery coming soon.</p></div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>

            <!-- SIDEBAR -->
            <div class="col-lg-4" style="padding-left:10px;">
                <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
            </div>

        </div>
    </div>
</div>

<!-- Lightbox -->
<div id="lightbox" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.9);z-index:9999;
     align-items:center;justify-content:center;flex-direction:column;">
    <span onclick="closeLightbox()" style="position:absolute;top:20px;right:30px;color:#fff;font-size:32px;cursor:pointer;line-height:1;">&times;</span>
    <img id="lightbox-img" src="" style="max-width:90vw;max-height:80vh;border-radius:6px;box-shadow:0 0 40px rgba(0,0,0,.5);">
    <p id="lightbox-caption" style="color:#ccc;margin-top:12px;font-size:14px;"></p>
    <button onclick="lbNav(-1)" style="position:absolute;left:20px;top:50%;transform:translateY(-50%);background:rgba(255,255,255,.15);border:none;color:#fff;font-size:28px;padding:8px 16px;border-radius:4px;cursor:pointer;">&#8249;</button>
    <button onclick="lbNav(1)"  style="position:absolute;right:20px;top:50%;transform:translateY(-50%);background:rgba(255,255,255,.15);border:none;color:#fff;font-size:28px;padding:8px 16px;border-radius:4px;cursor:pointer;">&#8250;</button>
</div>

<script>
var lbLinks = [], lbIndex = 0;
document.querySelectorAll('.lightbox-link').forEach(function(el, i){
    el.addEventListener('click', function(e){
        e.preventDefault();
        lbLinks = Array.from(document.querySelectorAll('.lightbox-link'));
        lbIndex = i; openLightbox(i);
    });
});
function openLightbox(i){
    var lb = document.getElementById('lightbox');
    document.getElementById('lightbox-img').src = lbLinks[i].href;
    document.getElementById('lightbox-caption').textContent = lbLinks[i].dataset.caption || '';
    lb.style.display = 'flex';
}
function closeLightbox(){ document.getElementById('lightbox').style.display='none'; }
function lbNav(dir){ lbIndex=(lbIndex+dir+lbLinks.length)%lbLinks.length; openLightbox(lbIndex); }
document.getElementById('lightbox').addEventListener('click', function(e){ if(e.target===this) closeLightbox(); });
document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeLightbox(); if(e.key==='ArrowLeft') lbNav(-1); if(e.key==='ArrowRight') lbNav(1); });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
