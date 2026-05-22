<?php
// ============================================================
//  includes/nav.php
// ============================================================
$B    = SITE_URL;
$lang = get_lang();
$L    = lang();
$cur  = basename($_SERVER['PHP_SELF'], '.php');

function na(string $page): string {
    global $cur;
    return $cur === $page ? ' active' : '';
}

// shorthand
function t(string $en, string $ta): string {
    global $lang;
    return $lang === 'ta' ? $ta : $en;
}
?>

<!-- Nav Bar Start -->
<div class="nav-bar">
    <div class="container-fluid">

        <!-- Top Nav Bar -->
        <div class="topnav wow fadeIn" data-wow-delay="0.3s">
            <div class="container topnav-menu">
                <div class="f-menu">
                    <a href="?lang=en" <?= $lang==='en'?'style="font-weight:700;"':'' ?>>English</a>
                    <a href="?lang=ta" <?= $lang==='ta'?'style="font-weight:700;"':'' ?>>தமிழ்</a>
                    <a href="<?= $B ?>/gallery.php"><?= t('Gallery','படக்காட்சி') ?></a>
                    <a href="<?= $B ?>/news.php"><?= t('News','செய்திகள்') ?></a>
                </div>
            </div>
        </div>

        <!-- Logo -->
        <div class="top-bar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-lg-12 col-md-12">
                        <div class="logo">
                            <a href="<?= $B ?>/index.php" style="text-align:center;">
                                <img src="<?= IMG_URL ?>/logonew.jpg" alt="<?= SITE_NAME ?>">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
            <a href="#" class="navbar-brand"><?= t('MENU','பட்டி') ?></a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav mr-auto">

                    <a href="<?= $B ?>/index.php" class="nav-item nav-link<?= na('index') ?>"><?= t('HOME','முகப்பு') ?></a>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown"><?= t('About','எங்களை பற்றி') ?></a>
                        <div class="dropdown-menu">
                            <a href="<?= $B ?>/about.php" class="dropdown-item<?= na('about') ?>"><?= t('About Us','கல்லூரி பற்றி') ?></a>
                            <a href="<?= $B ?>/founder.php" class="dropdown-item<?= na('founder') ?>"><?= t('Founder','நிறுவனர்') ?></a>
                            <!-- <a href="<?= $B ?>/college_history.php" class="dropdown-item<?= na('college_history') ?>"><?= t('College History','கல்லூரி வரலாறு') ?></a> -->
                            <a href="<?= $B ?>/vision.php" class="dropdown-item<?= na('vision') ?>"><?= t('Vision','நோக்கம்') ?></a>
                            <a href="<?= $B ?>/mission.php" class="dropdown-item<?= na('mission') ?>"><?= t('Mission','குறிக்கோள்') ?></a>
                            <a href="<?= $B ?>/code_of_conduct.php" class="dropdown-item<?= na('code_of_conduct') ?>"><?= t('Code of Conduct','நடத்தை விதிகள்') ?></a>
                            <!-- <a href="<?= $B ?>/college_profile.php" class="dropdown-item<?= na('college_profile') ?>"><?= t('College Profile','கல்லூரி சுயவிவரம்') ?></a> -->
                            <div class="dropdown-divider"></div>
                            <a href="<?= $B ?>/administration.php" class="dropdown-item<?= na('administration') ?>"><?= t('Administration','நிர்வாகம்') ?></a>
                            <a href="<?= $B ?>/infrastructure.php" class="dropdown-item<?= na('infrastructure') ?>"><?= t('Infrastructure','கட்டமைப்பு') ?></a>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown"><?= t('Academics','கல்வி') ?></a>
                        <div class="dropdown-menu">
                            <a href="<?= $B ?>/courses_offered.php" class="dropdown-item<?= na('courses_offered') ?>"><?= t('Courses Offered','வழங்கப்படும் படிப்புகள்') ?></a>
                            <a href="<?= $B ?>/faculty.php" class="dropdown-item<?= na('faculty') ?>"><?= t('Faculty','பேராசிரியர்கள்') ?></a>
                            <a href="<?= $B ?>/curriculam.php" class="dropdown-item<?= na('curriculam') ?>"><?= t('Curriculum','பாடத்திட்டம்') ?></a>
                            <a href="<?= $B ?>/research_guides.php" class="dropdown-item<?= na('research_guides') ?>"><?= t('Research Guides','ஆராய்ச்சி வழிகாட்டிகள்') ?></a>
                            <a href="<?= $B ?>/collaborations.php" class="dropdown-item<?= na('collaborations') ?>"><?= t('Collaborations','ஒத்துழைப்புகள்') ?></a>
                            <a href="<?= $B ?>/attendance.php" class="dropdown-item<?= na('attendance') ?>"><?= t('Attendance','வருகைப்பதிவு') ?></a>
                            <?php /* hidden temporarily: PO PSO CO */ ?>
                            <a href="<?= $B ?>/academic_calendar.php" class="dropdown-item<?= na('academic_calendar') ?>"><?= t('Academic Calendar','கல்வி நாட்காட்டி') ?></a>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown"><?= t('Admission','சேர்க்கை') ?></a>
                        <div class="dropdown-menu">
                            <a href="<?= $B ?>/admission.php" class="dropdown-item<?= na('admission') ?>"><?= t('Admission','சேர்க்கை') ?></a>
                            <a href="<?= $B ?>/scholarships.php" class="dropdown-item<?= na('scholarships') ?>"><?= t('Scholarships','உதவித்தொகை') ?></a>
                            <a href="<?= $B ?>/fees_structure.php" class="dropdown-item<?= na('fees_structure') ?>"><?= t('Fees Structure','கட்டண அமைப்பு') ?></a>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">IQAC</a>
                        <div class="dropdown-menu">
                            <a href="<?= $B ?>/iqac.php" class="dropdown-item<?= na('iqac') ?>">IQAC</a>
                            <!-- <a href="<?= $B ?>/feedback.php" class="dropdown-item<?= na('feedback') ?>"><?= t('Feedback','கருத்துகள்') ?></a> -->
                            <a href="<?= $B ?>/aqar.php" class="dropdown-item<?= na('aqar') ?>">AQAR</a>
                            <a href="<?= $B ?>/nirf.php" class="dropdown-item<?= na('nirf') ?>">NIRF</a>
                            <a href="<?= $B ?>/aishe.php" class="dropdown-item<?= na('aishe') ?>">AISHE</a>
                            <a href="<?= $B ?>/iqac_committee.php" class="dropdown-item<?= na('iqac_committee') ?>"><?= t('IQAC Committee','IQAC குழு') ?></a>
                            <?php /* hidden temporarily: SS Survey, Best Practices, Inst. Distinctiveness */ ?>
                        </div>
                    </div>

                    <a href="<?= $B ?>/rti.php" class="nav-item nav-link<?= na('rti') ?>">RTI</a>

                    <a href="<?= $B ?>/contact_us.php" class="nav-item nav-link<?= na('contact_us') ?>"><?= t('Contact','தொடர்பு') ?></a>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                            <?= t('Alumni','பழைய மாணவர்') ?>
                        </a>
                        <div class="dropdown-menu">
                            <a href="<?= $B ?>/alumni_committee.php" class="dropdown-item<?= na('alumni_committee') ?>">
                                <?= t('Alumni Committee','பழைய மாணவர் குழு') ?>
                            </a>
                            <a href="<?= $B ?>/notable_alumni.php" class="dropdown-item<?= na('notable_alumni') ?>">
                                <?= t('Notable Alumni','சிறந்த பழைய மாணவர்கள்') ?>
                            </a>
                            <a href="<?= $B ?>/alumni_feedback.php" class="dropdown-item<?= na('alumni_feedback') ?>">
                                <?= t('Alumni Feedback','பழைய மாணவர் கருத்து') ?>
                            </a>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">NAAC</a>
                        <div class="dropdown-menu">
                            <a href="<?= $B ?>/iiqa.php" class="dropdown-item<?= na('iiqa') ?>">IIQA</a>
                            <?php /* hidden temporarily: SSR */ ?>
                            <a href="<?= $B ?>/naac_certificate.php" class="dropdown-item<?= na('naac_certificate') ?>"><?= t('NAAC Certificate','NAAC சான்றிதழ்') ?></a>
                            <a href="<?= $B ?>/committees.php" class="dropdown-item<?= na('committees') ?>"><?= t('Committees','குழுக்கள்') ?></a>
                            <a href="<?= $B ?>/e_resources.php" class="dropdown-item<?= na('e_resources') ?>"><?= t('E-Resources','மின் வளங்கள்') ?></a>
                            <a href="<?= $B ?>/statutory_committees.php" class="dropdown-item<?= na('statutory_committees') ?>"><?= t('Statutory Committees','சட்டரீதியான குழுக்கள்') ?></a>
                            <a href="<?= $B ?>/students_placement.php" class="dropdown-item<?= na('students_placement') ?>"><?= t('Students Placement','மாணவர் வேலைவாய்ப்பு') ?></a>
                            <a href="<?= $B ?>/grievance.php" class="dropdown-item<?= na('grievance') ?>"><?= t('Grievance Form','புகார் படிவம்') ?></a>
                        </div>
                    </div>

                    <a href="<?= $B ?>/manicchikai.php" class="nav-item nav-link<?= na('manicchikai') ?>"><?= t('Manicchikai','மணிச்சிகை') ?></a>

                </div>
                <div class="ml-auto">
                    <a class="btn" href="<?= $B ?>/application.php"><?= t('APPLY ONLINE','ஆன்லைன் விண்ணப்பம்') ?></a>
                </div>
            </div>
        </nav>

    </div>
</div>
<!-- Nav Bar End -->
