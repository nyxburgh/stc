<?php
// ============================================================
//  includes/nav.php
//  Structure: nav-bar > container-fluid > topnav + top-bar + navbar
// ============================================================
$B    = SITE_URL;
$lang = get_lang();
$cur  = basename($_SERVER['PHP_SELF'], '.php');

function na(string $page): string {
    global $cur;
    return $cur === $page ? ' active' : '';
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
                    <a href="<?= $B ?>/gallery.php">Gallery</a>
                     <a href="<?= $B ?>/contact_us.php" >Contact</a>
                    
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
                                <img src="<?= IMG_URL ?>/img/logonew.jpg" alt="<?= SITE_NAME ?>">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg bg-dark navbar-dark">
            <a href="#" class="navbar-brand">MENU</a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav mr-auto">

                    <a href="<?= $B ?>/index.php" class="nav-item nav-link<?= na('index') ?>">HOME</a>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">About</a>
                        <div class="dropdown-menu">
                            <!-- <a href="<?= $B ?>/about.php" class="dropdown-item<?= na('about') ?>">About Us</a> -->
                            <a href="<?= $B ?>/founder.php" class="dropdown-item<?= na('founder') ?>">Founder</a>
                            <a href="<?= $B ?>/college_history.php" class="dropdown-item<?= na('college_history') ?>">College History</a>
                            <a href="<?= $B ?>/vision.php" class="dropdown-item<?= na('vision') ?>">Vision</a>
                            <a href="<?= $B ?>/mission.php" class="dropdown-item<?= na('mission') ?>">Mission</a>
                            <a href="<?= $B ?>/code_of_conduct.php" class="dropdown-item<?= na('code_of_conduct') ?>">Code of Conduct</a>
                            <!-- <a href="<?= $B ?>/college_profile.php" class="dropdown-item<?= na('college_profile') ?>">College Profile</a> -->
                            <div class="dropdown-divider"></div>
                            <a href="<?= $B ?>/administration.php" class="dropdown-item<?= na('administration') ?>">Administration</a>
                            <a href="<?= $B ?>/infrastructure.php" class="dropdown-item<?= na('infrastructure') ?>">Infrastructure</a>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Academics</a>
                        <div class="dropdown-menu">
                            <a href="<?= $B ?>/courses_offered.php" class="dropdown-item<?= na('courses_offered') ?>">Courses Offered</a>
                            <a href="<?= $B ?>/faculty.php" class="dropdown-item<?= na('faculty') ?>">Faculty</a>
                            <a href="<?= $B ?>/curriculam.php" class="dropdown-item<?= na('curriculam') ?>">Curriculum</a>
                            <a href="<?= $B ?>/research_guides.php" class="dropdown-item<?= na('research_guides') ?>">Research Guides</a>
                            <a href="<?= $B ?>/collaborations.php" class="dropdown-item<?= na('collaborations') ?>">Collaborations</a>
                            <a href="<?= $B ?>/attendance.php" class="dropdown-item<?= na('attendance') ?>">Attendance</a>
                            <!-- <a href="<?= $B ?>/po_pso_co.php" class="dropdown-item<?= na('po_pso_co') ?>">PO PSO CO</a> -->
                            <a href="<?= $B ?>/academic_calendar.php" class="dropdown-item<?= na('academic_calendar') ?>">Academic Calendar</a>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Admission</a>
                        <div class="dropdown-menu">
                            <a href="<?= $B ?>/admission.php" class="dropdown-item<?= na('admission') ?>">Admission</a>
                            <a href="<?= $B ?>/scholarships.php" class="dropdown-item<?= na('scholarships') ?>">Scholarships</a>
                            <a href="<?= $B ?>/online_admission.php" class="dropdown-item<?= na('online_admission') ?>">Online Admission</a>
                            <a href="<?= $B ?>/fees_structure.php" class="dropdown-item<?= na('fees_structure') ?>">Fees Structure</a>
                        </div>
                    </div>

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">IQAC</a>
                        <div class="dropdown-menu">
                           
                            <!-- <a href="<?= $B ?>/feedback.php" class="dropdown-item<?= na('feedback') ?>">Feedback</a> -->
                            <a href="<?= $B ?>/aqar.php" class="dropdown-item<?= na('aqar') ?>">AQAR</a>
                            <a href="<?= $B ?>/nirf.php" class="dropdown-item<?= na('nirf') ?>">NIRF</a>
                            <a href="<?= $B ?>/aishe.php" class="dropdown-item<?= na('aishe') ?>">AISHE</a>
                            
                            <a href="<?= $B ?>/iqac_committee.php" class="dropdown-item<?= na('iqac_committee') ?>">IQAC Committee</a>
                            <!-- <a href="<?= $B ?>/ss_survey.php" class="dropdown-item<?= na('ss_survey') ?>">SS Survey</a> -->
                            <!-- <a href="<?= $B ?>/best_practices.php" class="dropdown-item<?= na('best_practices') ?>">Best Practice</a> -->
                            <!-- <a href="<?= $B ?>/inst_distinctiveness.php" class="dropdown-item<?= na('inst_distinctiveness') ?>">Inst Distinctiveness</a> -->
                        </div>
                    </div>

                    <a href="<?= $B ?>/rti.php" class="nav-item nav-link<?= na('rti') ?>">RTI</a>
                          <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                            Alumni
                        </a>
                        <div class="dropdown-menu">
                            <a href="<?= $B ?>/alumni_committee.php" class="dropdown-item<?= na('alumni_committee') ?>">
                               Alumni Committee
                            </a>
                            <a href="<?= $B ?>/notable_alumni.php" class="dropdown-item<?= na('notable_alumni') ?>">
                               Notable Alumni
                            </a>
                            <a href="<?= $B ?>/alumni_feedback.php" class="dropdown-item<?= na('alumni_feedback') ?>">
                               Alumni Feedback
                            </a>
                        </div>
                    </div>
                   
                    <!-- <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                            <?= $lang==='ta' ? 'பழைய மாணவர்' : 'Alumni' ?>
                        </a>
                        <div class="dropdown-menu">
                            <a href="<?= $B ?>/alumni_committee.php" class="dropdown-item<?= na('alumni_committee') ?>">
                                <?= $lang==='ta' ? 'பழைய மாணவர் குழு' : 'Alumni Committee' ?>
                            </a>
                            <a href="<?= $B ?>/notable_alumni.php" class="dropdown-item<?= na('notable_alumni') ?>">
                                <?= $lang==='ta' ? 'சிறந்த பழைய மாணவர்கள்' : 'Notable Alumni' ?>
                            </a>
                            <a href="<?= $B ?>/alumni_feedback.php" class="dropdown-item<?= na('alumni_feedback') ?>">
                                <?= $lang==='ta' ? 'பழைய மாணவர் கருத்து' : 'Alumni Feedback' ?>
                            </a>
                        </div>
                    </div> -->

                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">NAAC</a>
                        <div class="dropdown-menu">
                            <a href="<?= $B ?>/iiqa.php" class="dropdown-item<?= na('iiqa') ?>">IIQA</a>
                            <!-- <a href="<?= $B ?>/ssr.php" class="dropdown-item<?= na('ssr') ?>">SSR</a> -->
                                <a href="<?= $B ?>/naac_certificate.php" class="dropdown-item<?= na('naac_certificate') ?>">NAAC Certificate</a>
                            <a href="<?= $B ?>/committees.php" class="dropdown-item<?= na('committees') ?>">Committees</a>
                            <a href="<?= $B ?>/e_resources.php" class="dropdown-item<?= na('e_resources') ?>">E-Resources</a>
                            <a href="<?= $B ?>/statutory_committees.php" class="dropdown-item<?= na('statutory_committees') ?>">Statutory Committees</a>
                            <a href="<?= $B ?>/students_placement.php" class="dropdown-item<?= na('students_placement') ?>">Students Placement</a>
                            <a href="<?= $B ?>/grievance.php" class="dropdown-item<?= na('grievance') ?>">Grievance Form</a>
                        </div>
                    </div>

                    <a href="<?= $B ?>/manicchikai.php" class="nav-item nav-link<?= na('manicchikai') ?>">Manicchikai</a>
                     <a href="<?= $B ?>/senthamil.php" class="nav-item nav-link<?= na('senthamil') ?>">Senthamil</a>

                </div>
                <div class="ml-auto">
                    <a class="btn" href="<?= $B ?>/online_admission.php">APPLY ONLINE</a>
                </div>
            </div>
        </nav>

    </div>
</div>
<!-- Nav Bar End -->