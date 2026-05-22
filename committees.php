<?php
$page_title = 'Committees';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';

$cmte_id = (int)($_GET['id'] ?? 0);
$cmtes   = db_fetch_all("SELECT * FROM sc_committees WHERE status=1 ORDER BY sort_order,title_en");
$cmte    = $cmte_id ? db_fetch_one("SELECT * FROM sc_committees WHERE id=? AND status=1", [$cmte_id]) : null;
$members = $cmte ? db_fetch_all("SELECT * FROM sc_committee_members WHERE cmte_id=? AND status=1 ORDER BY sort_order,name_en", [$cmte_id]) : [];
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
                   text-transform:uppercase;letter-spacing:1px;font-family:'Poppins',sans-serif;"><?= $cmte ? h($cmte['title_en']) : 'Committees' ?></h1>
        <div style="background:rgba(253,190,51,0.9);color:#014406!important;font-weight:600;
                    padding:5px 22px;border-radius:3px;font-size:13px;display:inline-block;">Home / Committees<?= $cmte ? ' / '.h($cmte['title_en']) : '' ?></div>
    </div>
</div>
</div>

<div class="single" style="padding:20px 0 40px;background:#fff;;background:#fff">
    <div class="container-fluid" style="padding:0 30px;">
        <div class="row" style="margin:0;">

            <div class="col-lg-8" style="padding-right:25px;">

                <?php if ($cmte): ?>
                <!-- Committee members -->
                <div class="mb-3 d-flex align-items-center">
                    <a href="committees.php" style="color:#c0392b;font-size:13px;">
                        <i class="fa fa-arrow-left mr-1"></i>All Committees
                    </a>
                    <h4 class="mb-0 ml-3" style="font-size:18px;font-weight:700;color:#333;">
                        <?= h($lang==='ta' && !empty($cmte['title_ta']) ? $cmte['title_ta'] : $cmte['title_en']) ?>
                    </h4>
                </div>

                <?php if (!empty($members)): ?>
                <div class="table-responsive">
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <thead>
                            <tr style="background:#c0392b;color:#fff;">
                                <th style="padding:10px 14px;">#</th>
                                <th style="padding:10px 14px;text-align:left;">Name</th>
                                <th style="padding:10px 14px;text-align:left;">Designation</th>
                                <th style="padding:10px 14px;text-align:left;">Role</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($members as $i => $m): ?>
                        <tr style="background:<?= $i%2===0?'#fff':'#fafafa' ?>;border-bottom:1px solid #eee;">
                            <td style="padding:9px 14px;color:#999;text-align:center;"><?= $i+1 ?></td>
                            <td style="padding:9px 14px;font-weight:600;color:#222;">
                                <?= h($lang==='ta' && !empty($m['name_ta']) ? $m['name_ta'] : $m['name_en']) ?>
                            </td>
                            <td style="padding:9px 14px;color:#555;">
                                <?= h($lang==='ta' && !empty($m['designation_ta']) ? $m['designation_ta'] : ($m['designation_en'] ?? '')) ?>
                            </td>
                            <td style="padding:9px 14px;">
                                <?php if (!empty($m['role'])): ?>
                                <span style="background:#f8f0f0;color:#c0392b;font-size:11px;font-weight:600;
                                             padding:2px 9px;border-radius:20px;border:1px solid #f5d5d3;">
                                    <?= h($m['role']) ?>
                                </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p style="color:#aaa;font-style:italic;">Members details coming soon.</p>
                <?php endif; ?>

                <?php else: ?>
                <!-- Committees list -->
                <div class="row" style="margin:0 -8px;">
                    <?php if (!empty($cmtes)): foreach ($cmtes as $c): ?>
                    <div class="col-md-6" style="padding:8px;">
                        <a href="committees.php?id=<?= $c['id'] ?>" style="text-decoration:none;">
                            <div style="background:#fff;border-radius:8px;border:2px solid #eee;
                                        padding:18px 20px;display:flex;align-items:center;gap:14px;
                                        box-shadow:0 2px 8px rgba(0,0,0,.06);transition:all .2s;"
                                 onmouseover="this.style.borderColor='#c0392b';this.style.boxShadow='0 4px 16px rgba(192,57,43,.15)'"
                                 onmouseout="this.style.borderColor='#eee';this.style.boxShadow='0 2px 8px rgba(0,0,0,.06)'">
                                <div style="flex-shrink:0;width:44px;height:44px;border-radius:50%;
                                            background:#c0392b;color:#fff;font-size:18px;
                                            display:flex;align-items:center;justify-content:center;">
                                    <i class="fa fa-users"></i>
                                </div>
                                <div>
                                    <div style="font-weight:700;font-size:14px;color:#222;line-height:1.4;">
                                        <?= h($lang==='ta' && !empty($c['title_ta']) ? $c['title_ta'] : $c['title_en']) ?>
                                    </div>
                                    <div style="font-size:11px;color:#c0392b;margin-top:4px;font-weight:600;">
                                        View Members <i class="fa fa-arrow-right ml-1"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; else: ?>
                    <div class="col-12"><p style="color:#aaa;font-style:italic;">Committees coming soon.</p></div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

            </div>

            <div class="col-lg-4" style="padding-left:10px;">
                <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
            </div>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
