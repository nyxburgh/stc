<?php
// ============================================================
//  index.php — Homepage
// ============================================================
$page_title = '';
require_once __DIR__ . '/includes/header.php';

// DB data
$banners       = get_banners();
$news          = db_fetch_all("SELECT * FROM sc_notifications WHERE status=1 ORDER BY created_at DESC LIMIT 10");
$announcements = db_fetch_all("SELECT * FROM sc_notifications WHERE type='announcement' AND status=1 ORDER BY created_at DESC LIMIT 6");
$thought_en    = get_setting('thought_en');
$thought_ta    = get_setting('thought_ta');
$courses       = get_courses();
$initiatives   = db_fetch_all("SELECT * FROM sc_notifications WHERE type='event' AND status=1 ORDER BY created_at DESC LIMIT 4");
$about_page    = get_page('about');

// Group courses — merge ug+pg under one label to match original design
$course_groups = [];
foreach ($courses as $c) {
    $type = ($c['type'] === 'pg') ? 'ug' : $c['type']; // pg folds into ug group
    $course_groups[$type][] = $c;
}
$type_labels = [
    'ug'          => 'UG &amp; PG Program',
    'research'    => 'Research Program',
    'certificate' => 'Certificate Courses',
    'diploma'     => 'Diploma Courses',
    'value_added' => 'Value Added Courses',
];

// Static fallbacks
$static_news = [
    'Admission open for Academic Year 2025-2026 — Apply Now',
    'Annual Day Celebration — Students are invited to participate',
    'Tamil Sangam Research Journal — New issue released',
    'NAAC Accreditation — College achieves Grade A',
];
$static_announcements = [
    'Last date for application: 30th June 2025',
    'Scholarship forms available at college office',
    'Examination schedule for April 2025 published',
    'Sports Day — All students must register by Friday',
];
$static_thought = 'கல்வி என்பது பள்ளியில் கற்றதை மறந்த பின்னர் மிஞ்சி நிற்பதுதான். — Education is what remains after one has forgotten what one has learned in school.';
$static_about   = 'Senthamil College, Madurai was established by Madurai Tamil Sangam during the year 1957. 
The Madurai Tamil Sangam is a non-profit, educational, social, cultural and a research establishment founded by a Philanthropist-scholar Thiru.Pon.Pandithurai Thevar, a noble man of Royal Lineage. 
Thiru.Pon.Pandithurai Thevar, the Zamindar of Paalavanatham, donated rupees one lakh to the patriot V.O.Chidambaranar, one of the great freedom-fighters from Tamil Nadu, when he launched an Indian Merchantship against the British rule. 
This is in continuation of the philanthropic traits of the Sethupathi Dynasty. 
Thiru.Pon.Pandithurai Thevar was the son of Ponnusamy Thevar, the uncle of Thiru Baskara Sethupathi. Who sponsored for the visit of Swami Vivekanantha to America to take part in the International Religious Conference at Chicago. 
He was one of the nephews of the Sethupathis of Ramnad who were the rulers of Ramanathapuram.';
?>

            <!-- Carousel Start -->
            <div id="carousel" class="carousel slide sc-carousel" data-ride="carousel">
                <ol class="carousel-indicators">
                    <?php if (!empty($banners)): ?>
                        <?php foreach ($banners as $i => $b): ?>
                        <li data-target="#carousel" data-slide-to="<?= $i ?>" <?= $i===0?'class="active"':'' ?>></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li data-target="#carousel" data-slide-to="0" class="active"></li>
                        <li data-target="#carousel" data-slide-to="1"></li>
                    <?php endif; ?>
                </ol>
                <div class="carousel-inner">
                    <?php if (!empty($banners)): ?>
                        <?php foreach ($banners as $i => $b): ?>
                        <div class="carousel-item <?= $i===0?'active':'' ?>">
                            <img src="<?= UPLOADS_URL ?>/banners/<?= h($b['image']) ?>" alt="<?= h($b['title_en']) ?>">
                            <div class="carousel-caption">
                                <?php if ($b['subtitle_en']): ?>
                                <p class="animated fadeInRight">
                                    <?= h($lang==='ta' ? ($b['subtitle_ta'] ?: $b['subtitle_en']) : ($b['subtitle_en'])) ?>
                                </p>
                                <?php endif; ?>
                                <h1 class="animated fadeInLeft">
                                    <?= h($lang==='ta' ? ($b['title_ta'] ?: $b['title_en']) : ($b['title_en'])) ?>
                                </h1>
                                <?php if ($b['link']): ?>
                                <a class="btn animated fadeInUp" href="<?= h($b['link']) ?>">Apply</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="carousel-item active">
                            <img src="<?= IMG_URL ?>/img/page-banner.jpg" alt="Carousel Image">
                            <div class="carousel-caption">
                                <p class="animated fadeInRight">நான்காம் தமிழ் சங்கம் - மதுரை</p>
                                <h1 class="animated fadeInLeft">செந்தமிழ்க்கல்லூரி</h1>
                                <a class="btn animated fadeInUp" href="<?= SITE_URL ?>/application.php">Apply</a>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="<?= IMG_URL ?>/img/senclg.jpg" alt="Carousel Image">
                            <div class="carousel-caption">
                                <p class="animated fadeInRight">Fourth Tamil Sangam - Madurai</p>
                                <h1 class="animated fadeInLeft">Senthamil College</h1>
                                <a class="btn animated fadeInUp" href="<?= SITE_URL ?>/about.php">More</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <a class="carousel-control-prev" href="#carousel" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carousel" role="button" data-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
            <!-- Carousel End -->


            <!-- News Ticker -->
            <div style="background:#c0392b;padding:0;">
                <div class="container-fluid" style="padding:0 20px;">
                    <div style="display:flex;align-items:stretch;">
                        <div style="background:#900;color:#fff;font-size:12px;font-weight:700;
                                    padding:9px 18px;white-space:nowrap;letter-spacing:0.5px;flex-shrink:0;
                                    display:flex;align-items:center;gap:8px;">
                            <i class="fa fa-bullhorn"></i>
                            <?= $lang==='ta' ? 'சமீபத்திய செய்திகள்' : 'LATEST NEWS' ?>
                        </div>
                        <div style="overflow:hidden;flex:1;display:flex;align-items:center;">
                            <div class="news-ticker-track" style="display:flex;white-space:nowrap;
                                 animation:tickerScroll 30s linear infinite;">
                                <?php if (!empty($news)):
                                    foreach ($news as $n): ?>
                                <span style="display:inline-block;padding:8px 32px;color:#fff;font-size:13px;">
                                    <span style="color:#ffd700;margin-right:6px;">&#9658;</span>
                                    <a href="<?= SITE_URL ?>/news.php"
                                       style="color:#fff;text-decoration:none;">
                                        <?= h($lang==='ta' ? ($n['title_ta'] ?: $n['title_en']) : ($n['title_en'])) ?>
                                    </a>
                                </span>
                                <?php endforeach;
                                else:
                                    $ticker_items = ['Admission open for 2025-26 — Apply Now','Annual Day Celebration — Participate Now','NAAC Accreditation — Grade A Achieved','New Research Journal Issue Released'];
                                    foreach($ticker_items as $ti): ?>
                                <span style="display:inline-block;padding:8px 32px;color:#fff;font-size:13px;">
                                    <span style="color:#ffd700;margin-right:6px;">&#9658;</span><?= $ti ?>
                                </span>
                                <?php endforeach; endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <style>
            @keyframes tickerScroll{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
            .news-ticker-track:hover{animation-play-state:paused}
            </style>
            <!-- News Ticker End -->

            <!-- Fact Start -->
            <div class="fact">
                <div class="container-fluid">
                    <div class="row">

                        <!-- Latest News — Auto-scroll from bottom -->
                        <div class="col-md-4 fact-right wow slideInRight" style="padding:0;">
                            <div style="background:#fdbe33;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;">
                                <h2 style="margin:0;font-size:18px;font-weight:700;color:#014406;">
                                    <?= $lang==='ta' ? 'சமீபத்திய செய்திகள்' : 'Latest News' ?>
                                </h2>
                                <a href="<?= SITE_URL ?>/news.php?type=news"
                                   style="font-size:11px;font-weight:700;color:#014406;text-decoration:none;
                                          border:1.5px solid #014406;padding:3px 10px;border-radius:12px;">
                                    <?= $lang==='ta' ? 'அனைத்தும்' : 'View All' ?> →
                                </a>
                            </div>
                            <div style="height:230px;overflow:hidden;background:#fff5cc;position:relative;">
                                <div id="newsScroll" style="position:absolute;width:100%;">
                                <?php
                                $news_items = !empty($news) ? $news : $static_news;
                                $is_db = !empty($news);
                                foreach ($news_items as $n):
                                    $title = $is_db ? h($lang==='ta' ? ($n['title_ta']?:$n['title_en']) : $n['title_en']) : h($n);
                                    $has_pdf = $is_db && !empty($n['pdf']);
                                ?>
                                <a href="<?= $is_db ? SITE_URL.'/news.php?open='.$n['id'].'&type='.$n['type'] : SITE_URL.'/news.php?type=news' ?>"
                                   style="display:flex;align-items:flex-start;gap:8px;padding:9px 16px;
                                          border-bottom:1px solid rgba(1,68,6,.1);text-decoration:none;
                                          color:#222;font-size:13px;line-height:1.5;">
                                    <i class="fas fa-angle-right" style="color:#014406;margin-top:3px;flex-shrink:0;font-size:11px;"></i>
                                    <span><?= $title ?><?= $has_pdf ? ' <i class="fas fa-file-pdf" style="color:#c0392b;font-size:10px;"></i>' : '' ?></span>
                                </a>
                                <?php endforeach; ?>
                                </div>
                            </div>
                            <style>
                            #newsScroll { animation: newsScrollUp 20s linear infinite; }
                            #newsScroll:hover { animation-play-state: paused; }
                            @keyframes newsScrollUp {
                                0%   { transform: translateY(100%); }
                                100% { transform: translateY(-100%); }
                            }
                            </style>
                        </div>

                        <!-- Announcements — Scrollable List -->
                        <div class="col-md-4 fact-left wow slideInLeft" style="padding:0;">
                            <div style="background:#014406;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;">
                                <h2 style="margin:0;font-size:18px;font-weight:700;color:#fdbe33;">
                                    <?= $lang==='ta' ? 'அறிவிப்புகள்' : 'Announcements' ?>
                                </h2>
                                <a href="<?= SITE_URL ?>/news.php?type=announcement"
                                   style="font-size:11px;font-weight:700;color:#fdbe33;text-decoration:none;
                                          border:1.5px solid #fdbe33;padding:3px 10px;border-radius:12px;">
                                    <?= $lang==='ta' ? 'அனைத்தும்' : 'View All' ?> →
                                </a>
                            </div>
                            <div style="height:230px;overflow-y:auto;background:#e8f5e9;padding:4px 0;">
                                <?php
                                $ann_items = !empty($announcements) ? $announcements : $static_announcements;
                                $is_db_a = !empty($announcements);
                                foreach ($ann_items as $a):
                                    $atitle = $is_db_a ? h($lang==='ta' ? ($a['title_ta']?:$a['title_en']) : $a['title_en']) : h($a);
                                    $a_pdf = $is_db_a && !empty($a['pdf']);
                                ?>
                                <a href="<?= $is_db_a ? SITE_URL.'/news.php?open='.$a['id'].'&type=announcement' : SITE_URL.'/news.php?type=announcement' ?>"
                                   style="display:flex;align-items:flex-start;gap:8px;padding:9px 16px;
                                          border-bottom:1px solid rgba(1,68,6,.1);text-decoration:none;
                                          color:#222;font-size:13px;line-height:1.5;transition:.2s;"
                                   onmouseover="this.style.background='#c8e6c9';this.style.paddingLeft='20px'"
                                   onmouseout="this.style.background='';this.style.paddingLeft='16px'">
                                    <i class="fas fa-angle-right" style="color:#014406;margin-top:3px;flex-shrink:0;font-size:11px;"></i>
                                    <span><?= $atitle ?><?= $a_pdf ? ' <i class="fas fa-file-pdf" style="color:#c0392b;font-size:10px;"></i>' : '' ?></span>
                                </a>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Thought for the Day -->
                        <div class="col-md-4 fact-right wow slideInRight">
                            <h2><?= $lang==='ta' ? 'இன்றைய சிந்தனை' : 'Thought for the Day' ?></h2>
                            <div class="post-item" style="padding-top:10px;">
                                <?php if ($thought_en || $thought_ta): ?>
                                <p style="font-style:italic; line-height:1.7;">
                                    <?= h($lang==='ta' ? ($thought_ta ?: $thought_en) : ($thought_en)) ?>
                                </p>
                                <?php else: ?>
                                <p style="font-style:italic; line-height:1.7;"><?= h($static_thought) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- Fact End -->

            <!-- About Start -->
            <div class="about wow fadeInUp" data-wow-delay="0.1s">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-5 col-md-6">
                            <div class="about-img">
                                <img src="<?= IMG_URL ?>/img/senclg.jpg" alt="Image" id="rcorners2">
                            </div>
                        </div>
                        <div class="col-lg-7 col-md-6 about-text">
                            <div class="section-header">
                                <h3>Welcome to Senthamil College</h3>
                            </div>
                            <?php
                            $about_text = '';
                            if ($about_page) {
                                $about_text = $lang === 'ta' && $about_page['content_ta']
                                    ? $about_page['content_ta']
                                    : $about_page['content_en'];
                            }
                            if ($about_text):
                                echo nl2br(h(mb_substr(strip_tags($about_text), 0, 700)));
                            else:
                                echo nl2br(h($static_about));
                            endif;
                            ?>
                            <br><br>
                            <a class="btn" href="<?= SITE_URL ?>/about.php">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- About End -->

            <!-- Feature Start -->
            <div class="feature wow fadeInUp" data-wow-delay="0.1s">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <div class="col-lg-4 col-md-12">
                            <div class="feature-item">
                                <div class="feature-icon"><i class="flaticon-worker"></i></div>
                                <div class="feature-text">
                                    <h3>Experienced Faculty</h3>
                                    <p>Dedicated staff with decades of expertise in Tamil language and literature</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-12">
                            <div class="feature-item">
                                <div class="feature-icon"><i class="flaticon-building"></i></div>
                                <div class="feature-text">
                                    <h3>Modern Infrastructure</h3>
                                    <p>State-of-the-art labs, library, seminar halls and smart classrooms</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-12">
                            <div class="feature-item">
                                <div class="feature-icon"><i class="flaticon-call"></i></div>
                                <div class="feature-text">
                                    <h3>Student Support</h3>
                                    <p>Scholarships, placement assistance and holistic development programs</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Feature End -->

            <!-- Courses Start -->
            <div class="blog">
                <div class="container">
                    <div class="section-header text-center">
                        <h2>Our Courses</h2>
                    </div>

                    <?php if (!empty($course_groups)): ?>
                        <?php foreach ($course_groups as $type => $type_courses): ?>
                        <h3><?= $type_labels[$type] ?? ucfirst($type) ?></h3>
                        <div class="row">
                            <?php foreach ($type_courses as $course): ?>
                            <div class="col-lg-4 col-md-6 wow fadeInUp">
                                <div class="blog-item">
                                    <div class="blog-title">
                                        <h3>
                                            <?= h($lang==='ta' ? ($course['name_ta'] ?: $course['name_en']) : ($course['name_en'])) ?>
                                        </h3>
                                    </div>
                                    <div class="blog-text">
                                        <p>
                                            <?php if ($course['desc_en']): ?>
                                            <?= h(mb_substr($lang==='ta' ? ($course['desc_ta'] ?: $course['desc_en']) : $course['desc_en'], 0, 120)) ?>...
                                            <?php else: ?>
                                            Duration: <?= h($course['duration']) ?>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <!-- Static fallback — exact original design -->
                        <h3>UG &amp; PG Program</h3>
                        <div class="row">
                            <?php foreach (['B A Tamil','B Lit Tamil','M A Tamil'] as $c): ?>
                            <div class="col-lg-4 col-md-6 wow fadeInUp">
                                <div class="blog-item">
                                    <div class="blog-title"><h3><?= $c ?></h3></div>
                                    <div class="blog-text"><p>Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non vulputate. Aliquam metus tortor</p></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <h3>Research Program</h3>
                        <div class="row">
                            <div class="col-lg-4 col-md-6 wow fadeInUp">
                                <div class="blog-item">
                                    <div class="blog-title"><h3>Ph D Tamil</h3></div>
                                    <div class="blog-text"><p>Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non vulputate. Aliquam metus tortor</p></div>
                                </div>
                            </div>
                        </div>
                        <h3>Certificate Courses</h3>
                        <div class="row">
                            <?php foreach (['TPT','CEAM','DGT','CGT'] as $cc): ?>
                            <div class="col-lg-4 col-md-6 wow fadeInUp">
                                <div class="blog-item">
                                    <div class="blog-title"><h3><?= $cc ?></h3></div>
                                    <div class="blog-text"><p>Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non vulputate. Aliquam metus tortor</p></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
            <!-- Courses End -->

            <!-- Initiatives / Blog Start -->
            <div class="blog">
                <div class="container">
                    <div class="section-header text-center">
                        <h2>Our Popular initiatives</h2>
                    </div>
                    <div class="row">
                        <?php if (!empty($initiatives)): ?>
                            <?php foreach ($initiatives as $item): ?>
                            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="blog-item">
                                    <div class="blog-img">
                                        <img src="<?= $item['image'] ? UPLOADS_URL.'/notifications/'.h($item['image']) : IMG_URL.'/img/senclg.jpg' ?>" alt="Team Image">
                                    </div>
                                    <div class="blog-title">
                                        <h3>
                                            <?= h($lang==='ta' ? ($item['title_ta'] ?: $item['title_en']) : ($item['title_en'])) ?>
                                        </h3>
                                        <a class="btn" href="<?= $item['link'] ? h($item['link']) : '#' ?>">+</a>
                                    </div>
                                    <div class="blog-meta">
                                        <p>By<a href="#">Admin</a></p>
                                        <p>In<a href="#">Events</a></p>
                                    </div>
                                    <div class="blog-text">
                                        <p>
                                            <?= h(mb_substr(strip_tags($lang==='ta' ? ($item['desc_ta'] ?? $item['desc_en'] ?? '') : ($item['desc_en'] ?? '')), 0, 100)) ?>...
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Static fallback — exact original design -->
                            <?php for ($i = 0; $i < 4; $i++): ?>
                            <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                                <div class="blog-item">
                                    <div class="blog-img">
                                        <img src="<?= IMG_URL ?>/img/senclg.jpg" alt="Team Image">
                                    </div>
                                    <div class="blog-title">
                                        <h3>Lorem ipsum dolor sit</h3>
                                        <a class="btn" href="">+</a>
                                    </div>
                                    <div class="blog-meta">
                                        <p>By<a href="">Admin</a></p>
                                        <p>In<a href="">Construction</a></p>
                                    </div>
                                    <div class="blog-text">
                                        <p>Lorem ipsum dolor sit amet elit. Phasellus nec pretium mi. Curabitur facilisis ornare velit non vulputate. Aliquam metus tortor</p>
                                    </div>
                                </div>
                            </div>
                            <?php endfor; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Initiatives / Blog End -->

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<!-- Owl Carousel Init for News Slider -->
<script>
$(document).ready(function() {
    $(".related-slider").owlCarousel({
        items: 1,
        loop: true,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        dots: true,
        nav: false,
        animateOut: 'fadeOut'
    });
});
</script>
