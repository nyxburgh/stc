<?php
$page_title = 'Online Admission';
require_once __DIR__ . '/includes/header.php';

$status_result = null;
$status_error  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['check_status'])) {
    $email = trim($_POST['email'] ?? '');
    $appno = trim($_POST['appno'] ?? '');
    if ($email || $appno) {
        $where = $email ? 'email=?' : 'admission_no=?';
        $val   = $email ?: $appno;
        $app   = db_fetch_one(
            "SELECT a.*, c.name_en as course FROM sc_applications a
             LEFT JOIN sc_courses c ON c.id=a.course_id
             WHERE a.$where ORDER BY a.created_at DESC LIMIT 1",
            [$val]
        );
        if ($app) {
            $status_result = $app;
        } else {
            $status_error = $lang === 'ta'
                ? 'விண்ணப்பம் கிடைக்கவில்லை.'
                : 'No application found with the given details.';
        }
    }
}

$banner_title = $lang === 'ta' ? 'ஆன்லைன் சேர்க்கை' : 'Online Admission';
$banner_sub   = $lang === 'ta' ? 'முகப்பு / சேர்க்கை' : 'Home / Online Admission';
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

<div class="single" style="padding:30px 0 50px;background:#fff;">
<div class="container">

    <div class="row justify-content-center mb-5">
        <div class="col-12 text-center">
            <h4 style="color:#014406;font-weight:700;margin-bottom:6px;">
                <?= $lang==='ta' ? 'மதுரை செந்தமிழ் கல்லூரி' : 'Madurai Senthamil College' ?>
            </h4>
            <p style="color:#555;font-size:14px;">
                <?= $lang==='ta'
                    ? '2025–2026 கல்வியாண்டிற்கான ஆன்லைன் விண்ணப்பம்'
                    : 'Online Application for the Academic Year 2025–2026' ?>
            </p>
        </div>
    </div>

    <div class="row justify-content-center">

        <!-- Card 1: Check Status -->
        <div class="col-md-5 mb-4">
            <div style="border:2px solid #e8e8e8;border-radius:10px;padding:30px;height:100%;
                        box-shadow:0 3px 15px rgba(0,0,0,.06);">
                <div style="text-align:center;margin-bottom:20px;">
                    <div style="width:60px;height:60px;background:#f0f7f0;border-radius:50%;
                                display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;">
                        <i class="fas fa-search" style="font-size:24px;color:#014406;"></i>
                    </div>
                    <h5 style="color:#014406;font-weight:700;margin:0;">
                        <?= $lang==='ta' ? 'விண்ணப்ப நிலை சரிபார்க்க' : 'Check Application Status' ?>
                    </h5>
                    <p style="color:#888;font-size:13px;margin-top:6px;">
                        <?= $lang==='ta'
                            ? 'உங்கள் மின்னஞ்சல் அல்லது விண்ணப்ப எண் உள்ளிடுக'
                            : 'Enter your email or application number' ?>
                    </p>
                </div>

                <?php if ($status_error): ?>
                <div class="alert alert-danger py-2 text-center" style="font-size:13px;"><?= h($status_error) ?></div>
                <?php endif; ?>

                <?php if ($status_result): ?>
                <?php
                    $s = $status_result;
                    $badge = ['pending'=>'#e67e22','payment_verified'=>'#2980b9','accepted'=>'#27ae60','rejected'=>'#c0392b'][$s['app_status']] ?? '#888';
                    $label = ['pending'=>'Pending Review','payment_verified'=>'Payment Verified','accepted'=>'Accepted','rejected'=>'Rejected'][$s['app_status']] ?? $s['app_status'];
                ?>
                <div style="background:#f8f9fa;border-radius:8px;padding:16px;font-size:13px;">
                    <div style="text-align:center;margin-bottom:14px;">
                        <span style="background:<?= $badge ?>;color:#fff;padding:5px 18px;
                                     border-radius:20px;font-weight:700;font-size:13px;">
                            <?= $lang==='ta'
                                ? (['pending'=>'பரிசீலனையில்','payment_verified'=>'கட்டணம் சரிபார்க்கப்பட்டது','accepted'=>'அனுமதிக்கப்பட்டது','rejected'=>'நிராகரிக்கப்பட்டது'][$s['app_status']]??$s['app_status'])
                                : $label ?>
                        </span>
                    </div>
                    <table style="width:100%;font-size:12px;border-collapse:collapse;">
                        <?php $rows = [
                            ['Application No',   $s['admission_no'] ?: '—'],
                            ['Name',             $s['candidate_name']],
                            ['Course',           $s['course']],
                            ['Applied On',       date('d M Y', strtotime($s['created_at']))],
                        ]; ?>
                        <?php foreach($rows as $r): ?>
                        <tr>
                            <td style="padding:5px 8px;color:#666;font-weight:600;width:45%;"><?= $r[0] ?></td>
                            <td style="padding:5px 8px;color:#222;"><?= h($r[1]) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php else: ?>
                <form method="POST">
                    <input type="hidden" name="check_status" value="1">
                    <div class="form-group">
                        <label style="font-size:13px;font-weight:600;color:#444;">
                            <?= $lang==='ta' ? 'மின்னஞ்சல் முகவரி' : 'Email Address' ?>
                        </label>
                        <input type="email" name="email" class="form-control form-control-sm"
                               placeholder="<?= $lang==='ta' ? 'உங்கள் மின்னஞ்சல்' : 'your@email.com' ?>">
                    </div>
                    <div style="text-align:center;color:#aaa;font-size:12px;margin:8px 0;">
                        — <?= $lang==='ta' ? 'அல்லது' : 'OR' ?> —
                    </div>
                    <div class="form-group">
                        <label style="font-size:13px;font-weight:600;color:#444;">
                            <?= $lang==='ta' ? 'விண்ணப்ப எண்' : 'Application Number' ?>
                        </label>
                        <input type="text" name="appno" class="form-control form-control-sm"
                               placeholder="e.g. SC2500001">
                    </div>
                    <button type="submit" class="btn btn-block btn-sm"
                            style="background:#014406;color:#fdbe33;font-weight:600;border:none;padding:9px;">
                        <i class="fas fa-search mr-2"></i><?= $lang==='ta' ? 'சரிபார்' : 'Check Status' ?>
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Divider -->
        <div class="col-md-1 d-flex align-items-center justify-content-center">
            <div style="width:1px;height:100%;background:#e8e8e8;position:relative;">
                <span style="position:absolute;top:50%;transform:translateY(-50%);
                             background:#fff;padding:6px 0;color:#aaa;font-size:12px;
                             left:50%;transform:translate(-50%,-50%);">OR</span>
            </div>
        </div>

        <!-- Card 2: New Application -->
        <div class="col-md-5 mb-4">
            <div style="border:2px solid #014406;border-radius:10px;padding:30px;height:100%;
                        box-shadow:0 3px 15px rgba(1,68,6,.1);text-align:center;">
                <div style="width:60px;height:60px;background:#014406;border-radius:50%;
                            display:inline-flex;align-items:center;justify-content:center;margin-bottom:12px;">
                    <i class="fas fa-file-alt" style="font-size:24px;color:#fdbe33;"></i>
                </div>
                <h5 style="color:#014406;font-weight:700;">
                    <?= $lang==='ta' ? 'புதிய விண்ணப்பம்' : 'New Application' ?>
                </h5>
                <p style="color:#555;font-size:13px;margin:12px 0 20px;">
                    <?= $lang==='ta'
                        ? 'பதிவு செய்ய மின்னஞ்சல் மற்றும் மொபைல் எண் அவசியம்.'
                        : 'Email address and mobile number are required for registration.' ?>
                </p>

                <ul style="text-align:left;font-size:13px;color:#555;margin-bottom:24px;padding-left:20px;">
                    <li><?= $lang==='ta' ? 'தனிப்பட்ட விவரங்கள்' : 'Personal details' ?></li>
                    <li><?= $lang==='ta' ? 'சாதிச் சான்றிதழ் விவரங்கள்' : 'Caste certificate details' ?></li>
                    <li><?= $lang==='ta' ? 'கல்வி தகுதி மதிப்பெண்கள்' : 'Academic qualification marks' ?></li>
                    <li><?= $lang==='ta' ? 'புகைப்படம் பதிவேற்றம்' : 'Photo upload' ?></li>
                </ul>

                <a href="<?= SITE_URL ?>/application.php"
                   style="display:block;background:#fdbe33;color:#014406;font-weight:700;
                          padding:12px;border-radius:6px;text-decoration:none;font-size:15px;">
                    <i class="fas fa-arrow-right mr-2"></i>
                    <?= $lang==='ta' ? 'விண்ணப்பிக்க தொடர்க' : 'Proceed to Apply' ?>
                </a>
            </div>
        </div>

    </div><!-- /row -->
</div><!-- /container -->
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>