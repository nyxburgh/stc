<?php
$page_title = 'Application Form';
require_once __DIR__ . '/includes/header.php';

$success = false;
$error   = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_app'])) {
    $caste = (int)($_POST['caste'] ?? 0);
    $is_sc_st = ($caste === 1); // SC/SCA/ST = value 1

    // Photo upload
    $photo = null;
    if (!empty($_FILES['photo']['name'])) {
        $up = upload_file($_FILES['photo'], 'applications', ALLOWED_IMG);
        if ($up['success']) $photo = basename($up['path']);
    }

    // Community certificate upload (SC/ST only)
    $comm_cert = null;
    if ($is_sc_st && !empty($_FILES['community_cert']['name'])) {
        $up = upload_file($_FILES['community_cert'], 'applications', ['pdf','jpg','jpeg','png']);
        if ($up['success']) $comm_cert = basename($up['path']);
    }

    // Admission number
    $admission_no = 'SC' . date('Y') . strtoupper(substr(md5(microtime()), 0, 6));

    // RRN (only for non-SC/ST)
    $rrn_number = $is_sc_st ? null : trim($_POST['rrn_number'] ?? '');
    $rrn_date   = $is_sc_st ? null : ($_POST['rrn_date'] ?: null);

    $fields = [
        $admission_no,
        (int)$_POST['course_id'],
        '2025-2026',
        trim($_POST['candidate_name']),
        trim($_POST['father_name']       ?? ''),
        trim($_POST['mother_name']       ?? ''),
        $_POST['dob']                    ?: null,
        $_POST['gender']                 ?: null,
        trim($_POST['email']             ?? ''),
        trim($_POST['mobile']            ?? ''),
        trim($_POST['fathers_occupation']?? ''),
        trim($_POST['annual_income']     ?? ''),
        (int)($_POST['religion']         ?? 0) ?: null,
        $caste ?: null,
        trim($_POST['caste_name']        ?? ''),
        trim($_POST['caste_cert_no']     ?? ''),
        trim($_POST['address']           ?? ''),
        trim($_POST['pincode']           ?? ''),
        isset($_POST['is_handicapped'])  ? 1 : 0,
        isset($_POST['is_ex_armyman'])   ? 1 : 0,
        isset($_POST['is_andaman'])      ? 1 : 0,
        isset($_POST['is_sports_quota']) ? 1 : 0,
        trim($_POST['last_institution']  ?? ''),
        (int)($_POST['medium_of_edu']    ?? 0) ?: null,
        // marks
        (int)($_POST['mo1']??0),(int)($_POST['mm1']??0),(int)($_POST['yp1']??0),trim($_POST['rn1']??''),(int)($_POST['na1']??1),
        (int)($_POST['mo2']??0),(int)($_POST['mm2']??0),(int)($_POST['yp2']??0),trim($_POST['rn2']??''),(int)($_POST['na2']??1),
        (int)($_POST['mo3']??0),(int)($_POST['mm3']??0),(int)($_POST['yp3']??0),trim($_POST['rn3']??''),(int)($_POST['na3']??1),
        (int)($_POST['mo4']??0),(int)($_POST['mm4']??0),(int)($_POST['yp4']??0),trim($_POST['rn4']??''),(int)($_POST['na4']??1),
        (int)($_POST['mo5']??0),(int)($_POST['mm5']??0),(int)($_POST['yp5']??0),trim($_POST['rn5']??''),(int)($_POST['na5']??1),
        (int)($_POST['mo6']??0),(int)($_POST['mm6']??0),(int)($_POST['yp6']??0),trim($_POST['rn6']??''),(int)($_POST['na6']??1),
        (int)($_POST['total_obtained']??0),
        (int)($_POST['total_mark']??0),
        $photo,
        $rrn_number,
        $rrn_date,
        $comm_cert,
        'pending',
    ];

    try {
        $inserted = db_insert(
            "INSERT INTO sc_applications
             (admission_no,course_id,academic_year,candidate_name,father_name,mother_name,dob,gender,
              email,mobile,fathers_occupation,annual_income,religion,caste,caste_name,caste_cert_no,
              address,pincode,is_handicapped,is_ex_armyman,is_andaman,is_sports_quota,
              last_institution,medium_of_edu,
              mark_obtained_1,max_mark_1,yop_1,reg_no_1,attempts_1,
              mark_obtained_2,max_mark_2,yop_2,reg_no_2,attempts_2,
              mark_obtained_3,max_mark_3,yop_3,reg_no_3,attempts_3,
              mark_obtained_4,max_mark_4,yop_4,reg_no_4,attempts_4,
              mark_obtained_5,max_mark_5,yop_5,reg_no_5,attempts_5,
              mark_obtained_6,max_mark_6,yop_6,reg_no_6,attempts_6,
              total_obtained,total_mark,photo_path,rrn_number,rrn_date,community_cert,app_status)
             VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,
                    ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
            $fields
        );
        $success       = ($inserted > 0);
        $success_appno = $admission_no;
        $success_scst  = $is_sc_st;
        if (!$success) { $error = 'Insert failed — no rows affected. Check DB column types.'; }
    } catch (Exception $e) {
        $error = 'Submission failed: ' . $e->getMessage();
        error_log('SC_APP_ERROR: ' . $e->getMessage());
    } catch (Error $e) {
        $error = 'System error: ' . $e->getMessage();
        error_log('SC_APP_SYSERR: ' . $e->getMessage());
    }
}

$courses = db_fetch_all("SELECT * FROM sc_courses WHERE status=1 ORDER BY type, sort_order");
$grouped_courses = [];
foreach ($courses as $c) {
    $grouped_courses[$c['type']][] = $c;
}
$type_labels = ['ug'=>'Under Graduate','pg'=>'Post Graduate','research'=>'Research',
                'certificate'=>'Certificate','diploma'=>'Diploma','value_added'=>'Value Added'];

$banner_title = $lang==='ta' ? 'விண்ணப்பப் படிவம்' : 'Application Form';
$banner_sub   = $lang==='ta' ? 'முகப்பு / விண்ணப்பம்' : 'Home / Application';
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

<?php if ($success): ?>
<!-- Success -->
<style>
@media print {
    body * { visibility: hidden; }
    #printSlip, #printSlip * { visibility: visible; }
    #printSlip { position: fixed; top: 0; left: 0; width: 100%; padding: 30px; }
    .no-print { display: none !important; }
}
</style>
<div style="max-width:580px;margin:40px auto;text-align:center;" class="no-print">
    <div style="background:#f0f9f0;border:2px solid #27ae60;border-radius:12px;padding:30px;">
        <i class="fas fa-check-circle" style="font-size:56px;color:#27ae60;margin-bottom:16px;display:block;"></i>
        <h4 style="color:#014406;font-weight:700;">
            <?= $lang==='ta' ? 'விண்ணப்பம் பதிவு செய்யப்பட்டது!' : 'Application Submitted Successfully!' ?>
        </h4>
        <p style="color:#555;font-size:14px;margin:12px 0;">
            <?= $lang==='ta' ? 'உங்கள் விண்ணப்ப எண்:' : 'Your Application Number:' ?>
        </p>
        <div style="background:#014406;color:#fdbe33;font-size:24px;font-weight:700;
                    padding:12px 30px;border-radius:8px;display:inline-block;letter-spacing:3px;">
            <?= h($success_appno) ?>
        </div>
        <p style="color:#888;font-size:12px;margin-top:12px;">
            <?= $lang==='ta'
                ? 'இந்த எண்ணை சேமித்து வையுங்கள். நிலையை சரிபார்க்க பயன்படும்.'
                : 'Save this number to check your application status later.' ?>
        </p>
        <div style="margin-top:20px;display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <button onclick="window.print()"
                    style="background:#014406;color:#fdbe33;border:none;padding:10px 24px;
                           border-radius:6px;font-weight:700;font-size:14px;cursor:pointer;">
                <i class="fas fa-print mr-2"></i><?= $lang==='ta' ? 'அச்சிடு' : 'Print Acknowledgement' ?>
            </button>
            <a href="<?= SITE_URL ?>/online_admission.php"
               style="background:#fff;color:#014406;border:2px solid #014406;padding:10px 24px;
                      border-radius:6px;font-weight:700;font-size:14px;text-decoration:none;">
                <?= $lang==='ta' ? 'நிலை சரிபார்க்க' : 'Check Status' ?>
            </a>
        </div>
    </div>
</div>

<!-- Print Slip -->
<div id="printSlip" style="display:none;">
    <div style="max-width:680px;margin:0 auto;font-family:Arial,sans-serif;font-size:13px;border:2px solid #014406;border-radius:8px;overflow:hidden;">
        <!-- Header -->
        <div style="background:#014406;color:#fff;padding:16px 24px;display:flex;align-items:center;gap:16px;">
            <img src="<?= IMG_URL ?>/img/logo.png" style="height:60px;" onerror="this.style.display='none'">
            <div>
                <div style="font-size:18px;font-weight:700;color:#fdbe33;">Madurai Senthamil College</div>
                <div style="font-size:12px;color:#ccc;">Application Acknowledgement Slip</div>
                <div style="font-size:12px;color:#ccc;">Academic Year: 2025–2026</div>
            </div>
        </div>
        <div style="padding:20px 24px;">
            <div style="text-align:center;margin-bottom:20px;">
                <div style="font-size:13px;color:#555;margin-bottom:6px;">Application Number</div>
                <div style="font-size:26px;font-weight:700;color:#014406;letter-spacing:3px;
                            border:2px dashed #014406;display:inline-block;padding:8px 24px;border-radius:6px;">
                    <?= h($success_appno) ?>
                </div>
            </div>
            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                <tr style="background:#f0f7f0;">
                    <td style="padding:8px 12px;font-weight:600;width:35%;border:1px solid #ddd;">Name</td>
                    <td style="padding:8px 12px;border:1px solid #ddd;"><?= h($_POST['candidate_name'] ?? '') ?></td>
                </tr>
                <tr>
                    <td style="padding:8px 12px;font-weight:600;border:1px solid #ddd;">Course Applied</td>
                    <td style="padding:8px 12px;border:1px solid #ddd;">
                        <?php
                        $cid = (int)($_POST['course_id'] ?? 0);
                        $cname = db_fetch_one("SELECT name_en FROM sc_courses WHERE id=?", [$cid]);
                        echo h($cname['name_en'] ?? '');
                        ?>
                    </td>
                </tr>
                <tr style="background:#f0f7f0;">
                    <td style="padding:8px 12px;font-weight:600;border:1px solid #ddd;">Father's Name</td>
                    <td style="padding:8px 12px;border:1px solid #ddd;"><?= h($_POST['father_name'] ?? '') ?></td>
                </tr>
                <tr>
                    <td style="padding:8px 12px;font-weight:600;border:1px solid #ddd;">Mobile</td>
                    <td style="padding:8px 12px;border:1px solid #ddd;"><?= h($_POST['mobile'] ?? '') ?></td>
                </tr>
                <tr style="background:#f0f7f0;">
                    <td style="padding:8px 12px;font-weight:600;border:1px solid #ddd;">Email</td>
                    <td style="padding:8px 12px;border:1px solid #ddd;"><?= h($_POST['email'] ?? '') ?></td>
                </tr>
                <tr>
                    <td style="padding:8px 12px;font-weight:600;border:1px solid #ddd;">Date of Submission</td>
                    <td style="padding:8px 12px;border:1px solid #ddd;"><?= date('d M Y, h:i A') ?></td>
                </tr>
                <?php if (!($success_scst ?? false) && !empty($_POST['rrn_number'])): ?>
                <tr style="background:#f0f7f0;">
                    <td style="padding:8px 12px;font-weight:600;border:1px solid #ddd;">RRN / Payment Ref</td>
                    <td style="padding:8px 12px;border:1px solid #ddd;"><?= h($_POST['rrn_number']) ?></td>
                </tr>
                <tr>
                    <td style="padding:8px 12px;font-weight:600;border:1px solid #ddd;">Fee Paid</td>
                    <td style="padding:8px 12px;border:1px solid #ddd;">₹200</td>
                </tr>
                <?php elseif ($success_scst ?? false): ?>
                <tr style="background:#f0f7f0;">
                    <td style="padding:8px 12px;font-weight:600;border:1px solid #ddd;">Fee</td>
                    <td style="padding:8px 12px;border:1px solid #ddd;color:#27ae60;font-weight:700;">NIL (SC/ST)</td>
                </tr>
                <?php endif; ?>
            </table>
            <div style="margin-top:20px;padding:12px;background:#fffbe6;border:1px solid #fdbe33;
                        border-radius:6px;font-size:12px;color:#7a6000;">
                <strong>Note:</strong> This is an acknowledgement only. Admission is subject to verification and management approval.
            </div>
            <div style="margin-top:24px;display:flex;justify-content:space-between;padding-top:20px;
                        border-top:1px dashed #ccc;font-size:12px;color:#888;">
                <div>Student Signature: ___________________</div>
                <div>Office Seal & Signature</div>
            </div>
        </div>
    </div>
</div>
<script>
window.addEventListener('load', function(){
    document.getElementById('printSlip').style.display = '';
});
</script>
<?php else: ?>

<?php if ($error): ?>
<div class="alert alert-danger text-center"><?= h($error) ?></div>
<?php endif; ?>

<!-- Step Indicators -->
<div style="max-width:700px;margin:0 auto 30px;" id="stepIndicator">
    <div style="display:flex;align-items:center;justify-content:center;">
        <?php
        $steps = $lang==='ta'
            ? ['படி 1','படி 2','படி 3','படி 4']
            : ['Step 1','Step 2','Step 3','Step 4'];
        foreach ($steps as $i => $label):
            $n = $i + 1;
        ?>
        <div style="display:flex;align-items:center;">
            <div class="step-dot" id="dot<?= $n ?>"
                 style="width:36px;height:36px;border-radius:50%;border:2px solid <?= $n===1?'#014406':'#ccc' ?>;
                        background:<?= $n===1?'#014406':'#fff' ?>;color:<?= $n===1?'#fdbe33':'#ccc' ?>;
                        display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;
                        flex-shrink:0;transition:.3s;">
                <?= $n ?>
            </div>
            <span class="step-label" id="lbl<?= $n ?>"
                  style="font-size:12px;font-weight:600;margin-left:6px;color:<?= $n===1?'#014406':'#aaa' ?>;
                         white-space:nowrap;transition:.3s;">
                <?= $label ?>
            </span>
            <?php if ($n < 4): ?>
            <div style="flex:1;height:2px;background:#e0e0e0;margin:0 12px;min-width:20px;"></div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Notice -->
<div class="alert" style="background:#fffbe6;border:1px solid #fdbe33;color:#7a6000;
                           font-size:13px;max-width:700px;margin:0 auto 24px;border-radius:6px;">
    <i class="fas fa-info-circle mr-2"></i>
    <?= $lang==='ta'
        ? '<strong>குறிப்பு:</strong> தமிழில் தட்டச்சு செய்யலாம் அல்லது நகலெடுக்கலாம்.'
        : '<strong>Note:</strong> You may type in Tamil using any Tamil keyboard or copy-paste.' ?>
</div>

<form method="POST" enctype="multipart/form-data" id="appForm" novalidate style="max-width:750px;margin:0 auto;">
    <input type="hidden" name="submit_app" value="1">
    <input type="hidden" name="total_obtained" id="totalObtained">
    <input type="hidden" name="total_mark"     id="totalMark">

    <!-- ===================== STEP 1: Personal ===================== -->
    <div class="app-step" id="step1">
        <div style="background:#fff;border:1px solid #e8e8e8;border-radius:10px;padding:28px;
                    box-shadow:0 2px 10px rgba(0,0,0,.05);">
            <h5 style="color:#014406;font-weight:700;margin-bottom:20px;padding-bottom:10px;
                       border-bottom:2px solid #f0f0f0;">
                <i class="fas fa-user mr-2"></i>
                <?= $lang==='ta' ? 'படி 1 — தனிப்பட்ட விவரங்கள்' : 'Step 1 — Personal Details' ?>
            </h5>

            <div class="row">
                <!-- Photo -->
                <div class="col-md-3 text-center mb-3">
                    <div style="width:110px;height:140px;border:2px dashed #ccc;border-radius:6px;
                                overflow:hidden;margin:0 auto 8px;background:#f8f8f8;cursor:pointer;"
                         onclick="document.getElementById('photoInput').click()">
                        <img id="photoPreview" src="" alt=""
                             style="width:100%;height:100%;object-fit:cover;display:none;">
                        <div id="photoPlaceholder" style="height:100%;display:flex;flex-direction:column;
                                                           align-items:center;justify-content:center;color:#aaa;">
                            <i class="fas fa-camera" style="font-size:28px;margin-bottom:6px;"></i>
                            <span style="font-size:11px;">
                                <?= $lang==='ta' ? 'புகைப்படம்' : 'Click to upload' ?>
                            </span>
                        </div>
                    </div>
                    <input type="file" id="photoInput" name="photo" accept="image/*" style="display:none;"
                           onchange="previewPhoto(this)">
                    <small style="color:#888;font-size:11px;">JPG/PNG, max 2MB</small>
                </div>

                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-12 form-group">
                            <label class="form-label" style="font-size:13px;font-weight:600;">
                                <?= $lang==='ta' ? 'விண்ணப்பிக்கும் பாடம் *' : 'Course Applied For *' ?>
                            </label>
                            <select name="course_id" class="form-control" required>
                                <option value=""><?= $lang==='ta' ? '— தேர்வு செய்க —' : '— Select Course —' ?></option>
                                <?php foreach ($grouped_courses as $type => $list): ?>
                                <optgroup label="<?= $type_labels[$type] ?? ucfirst($type) ?>">
                                    <?php foreach ($list as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= h($c['name_en']) ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="form-label" style="font-size:13px;font-weight:600;">
                                <?= $lang==='ta' ? 'விண்ணப்பதாரர் பெயர் *' : 'Candidate Name *' ?>
                            </label>
                            <input type="text" name="candidate_name" class="form-control" required
                                   placeholder="<?= $lang==='ta' ? 'முழு பெயர்' : 'Full Name' ?>">
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="form-label" style="font-size:13px;font-weight:600;">
                                <?= $lang==='ta' ? 'பிறந்த தேதி *' : 'Date of Birth *' ?>
                            </label>
                            <input type="date" name="dob" class="form-control" required
                                   max="<?= date('Y-m-d', strtotime('-15 years')) ?>">
                        </div>
                    </div>
                </div>

                <div class="col-md-4 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'தந்தை பெயர் *' : "Father's Name *" ?>
                    </label>
                    <input type="text" name="father_name" class="form-control" required>
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'தாய் பெயர் *' : "Mother's Name *" ?>
                    </label>
                    <input type="text" name="mother_name" class="form-control" required>
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'பாலினம் *' : 'Gender *' ?>
                    </label>
                    <select name="gender" class="form-control" required>
                        <option value=""><?= $lang==='ta' ? '— தேர்வு —' : '— Select —' ?></option>
                        <option value="male"><?= $lang==='ta' ? 'ஆண்' : 'Male' ?></option>
                        <option value="female"><?= $lang==='ta' ? 'பெண்' : 'Female' ?></option>
                        <option value="transgender"><?= $lang==='ta' ? 'திருநங்கை' : 'Transgender' ?></option>
                    </select>
                </div>
            </div>
        </div>
        <div class="step-nav text-right mt-3">
            <button type="button" onclick="goStep(2)" formnovalidate class="btn"
                    style="background:#014406;color:#fdbe33;font-weight:700;padding:10px 28px;">
                <?= $lang==='ta' ? 'அடுத்தது' : 'Next' ?> <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </div>
    </div>

    <!-- ===================== STEP 2: Contact & Caste ===================== -->
    <div class="app-step" id="step2" style="display:none;">
        <div style="background:#fff;border:1px solid #e8e8e8;border-radius:10px;padding:28px;
                    box-shadow:0 2px 10px rgba(0,0,0,.05);">
            <h5 style="color:#014406;font-weight:700;margin-bottom:20px;padding-bottom:10px;
                       border-bottom:2px solid #f0f0f0;">
                <i class="fas fa-address-card mr-2"></i>
                <?= $lang==='ta' ? 'படி 2 — தொடர்பு & சாதி' : 'Step 2 — Contact & Caste' ?>
            </h5>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'மின்னஞ்சல் *' : 'Email *' ?>
                    </label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'மொபைல் எண் *' : 'Mobile Number *' ?>
                    </label>
                    <input type="tel" name="mobile" class="form-control" required pattern="[0-9]{10}"
                           placeholder="10 digit number">
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'தந்தை தொழில்' : "Father's Occupation" ?>
                    </label>
                    <input type="text" name="fathers_occupation" class="form-control">
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'ஆண்டு வருமானம்' : 'Annual Income' ?>
                    </label>
                    <input type="text" name="annual_income" class="form-control" placeholder="e.g. 120000">
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'மதம்' : 'Religion' ?>
                    </label>
                    <select name="religion" class="form-control">
                        <option value=""><?= $lang==='ta' ? '— தேர்வு —' : '— Select —' ?></option>
                        <option value="1"><?= $lang==='ta' ? 'இந்து' : 'Hindu' ?></option>
                        <option value="2"><?= $lang==='ta' ? 'இஸ்லாம்' : 'Muslim' ?></option>
                        <option value="3"><?= $lang==='ta' ? 'கிறிஸ்தவம்' : 'Christian' ?></option>
                        <option value="4"><?= $lang==='ta' ? 'மற்றவை' : 'Others' ?></option>
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'சாதி வகை' : 'Caste Category' ?>
                    </label>
                    <select name="caste" class="form-control">
                        <option value=""><?= $lang==='ta' ? '— தேர்வு —' : '— Select —' ?></option>
                        <option value="1">SC / SCA / ST</option>
                        <option value="2">MBC / DNC</option>
                        <option value="3">BC</option>
                        <option value="4">OC</option>
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'சாதி பெயர்' : 'Caste Name' ?>
                    </label>
                    <input type="text" name="caste_name" class="form-control">
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'சாதிச் சான்றிதழ் எண் *' : 'Caste Certificate No *' ?>
                    </label>
                    <input type="text" name="caste_cert_no" class="form-control" required>
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'கடைசியாக படித்த நிறுவனம்' : 'Last Studied Institution' ?>
                    </label>
                    <input type="text" name="last_institution" class="form-control">
                </div>
                <div class="col-md-8 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'தொடர்பு முகவரி' : 'Communication Address' ?>
                    </label>
                    <textarea name="address" class="form-control" rows="3"
                              style="resize:none;"></textarea>
                </div>
                <div class="col-md-4 form-group">
                    <label class="form-label" style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'அஞ்சல் குறியீடு' : 'Pincode' ?>
                    </label>
                    <input type="text" name="pincode" class="form-control" maxlength="6" pattern="[0-9]{6}">
                </div>
                <!-- Special categories -->
                <div class="col-12">
                    <label class="form-label" style="font-size:13px;font-weight:600;display:block;">
                        <?= $lang==='ta' ? 'சிறப்பு வகை (பொருந்தினால் தேர்வு செய்க)' : 'Special Category (if applicable)' ?>
                    </label>
                    <div style="display:flex;flex-wrap:wrap;gap:16px;margin-top:6px;">
                        <?php $cats = [
                            ['is_handicapped', $lang==='ta'?'மாற்றுத்திறனாளி':'Handicapped'],
                            ['is_ex_armyman',  $lang==='ta'?'முன்னாள் இராணுவம்':'Ex-Army Man'],
                            ['is_andaman',     $lang==='ta'?'அந்தமான் குடியிருப்பாளர்':'Resident of Andaman'],
                            ['is_sports_quota',$lang==='ta'?'விளையாட்டு ஒதுக்கீடு':'Sports Quota'],
                        ]; ?>
                        <?php foreach ($cats as $cat): ?>
                        <label style="font-size:13px;font-weight:500;cursor:pointer;display:flex;align-items:center;gap:6px;">
                            <input type="checkbox" name="<?= $cat[0] ?>" value="1"
                                   style="width:15px;height:15px;">
                            <?= $cat[1] ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="step-nav d-flex justify-content-between mt-3">
            <button type="button" onclick="goStep(1)" formnovalidate class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-2"></i><?= $lang==='ta' ? 'முந்தையது' : 'Back' ?>
            </button>
            <button type="button" onclick="goStep(3)" formnovalidate class="btn"
                    style="background:#014406;color:#fdbe33;font-weight:700;padding:10px 28px;">
                <?= $lang==='ta' ? 'அடுத்தது' : 'Next' ?> <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </div>
    </div>

    <!-- ===================== STEP 3: Academic Marks ===================== -->
    <div class="app-step" id="step3" style="display:none;">
        <div style="background:#fff;border:1px solid #e8e8e8;border-radius:10px;padding:28px;
                    box-shadow:0 2px 10px rgba(0,0,0,.05);">
            <h5 style="color:#014406;font-weight:700;margin-bottom:8px;padding-bottom:10px;
                       border-bottom:2px solid #f0f0f0;">
                <i class="fas fa-graduation-cap mr-2"></i>
                <?= $lang==='ta' ? 'படி 3 — கல்வி மதிப்பெண்கள்' : 'Step 3 — Academic Marks' ?>
            </h5>
            <p style="font-size:12px;color:#888;margin-bottom:16px;">
                <?= $lang==='ta'
                    ? 'PG விண்ணப்பதாரர்கள் பாடங்களை தவணைகளாக கருதவும். PhD விண்ணப்பதாரர்கள் 4 தவணைக்கு பிறகு 0 உள்ளிடவும்.'
                    : 'PG applicants: consider subjects as Semesters. PhD applicants: enter 0 for fields after 4th semester.' ?>
            </p>

            <div class="form-group mb-3">
                <label style="font-size:13px;font-weight:600;">
                    <?= $lang==='ta' ? 'தேர்வு வகை *' : 'Examination Type *' ?>
                </label>
                <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:6px;">
                    <?php $exams = ['HSC','CBSE','BA','B.Lit','MA','M.Phil Tamil']; ?>
                    <?php foreach ($exams as $ei => $en): ?>
                    <label style="font-size:13px;cursor:pointer;display:flex;align-items:center;gap:5px;">
                        <input type="radio" name="medium_of_edu" value="<?= $ei+1 ?>" required>
                        <?= $en ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="table-responsive">
                <table style="width:100%;border-collapse:collapse;font-size:13px;">
                    <thead>
                        <tr style="background:#014406;color:#fff;">
                            <th style="padding:9px 10px;width:30px;">#</th>
                            <th style="padding:9px 10px;"><?= $lang==='ta' ? 'பாடம்' : 'Subject' ?></th>
                            <th style="padding:9px 8px;"><?= $lang==='ta' ? 'பெற்ற மதிப்பெண்' : 'Marks Obtained' ?></th>
                            <th style="padding:9px 8px;"><?= $lang==='ta' ? 'அதிகபட்சம்' : 'Maximum' ?></th>
                            <th style="padding:9px 8px;"><?= $lang==='ta' ? 'தேர்ச்சி ஆண்டு' : 'Year of Pass' ?></th>
                            <th style="padding:9px 8px;"><?= $lang==='ta' ? 'பதிவு எண்' : 'Register No' ?></th>
                            <th style="padding:9px 8px;"><?= $lang==='ta' ? 'முயற்சி' : 'Attempts' ?></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $subjects = ['Tamil','English','Major 1','Major 2','Major 3','Major 4'];
                    foreach ($subjects as $si => $subj):
                        $n = $si + 1;
                        $even = $si % 2 === 0;
                    ?>
                    <tr style="background:<?= $even?'#f9f9f9':'#fff' ?>;">
                        <td style="padding:7px 10px;font-weight:600;color:#014406;"><?= $n ?></td>
                        <td style="padding:7px 10px;font-weight:500;"><?= $subj ?></td>
                        <td style="padding:4px 6px;">
                            <input type="number" name="mo<?= $n ?>" class="form-control form-control-sm mark-obt"
                                   min="0" max="200" value="0" data-row="<?= $n ?>" required>
                        </td>
                        <td style="padding:4px 6px;">
                            <input type="number" name="mm<?= $n ?>" class="form-control form-control-sm mark-max"
                                   min="0" max="200" value="100" data-row="<?= $n ?>" required>
                        </td>
                        <td style="padding:4px 6px;">
                            <input type="number" name="yp<?= $n ?>" class="form-control form-control-sm"
                                   min="1990" max="<?= date('Y') ?>" value="<?= date('Y') ?>" required>
                        </td>
                        <td style="padding:4px 6px;">
                            <input type="text" name="rn<?= $n ?>" class="form-control form-control-sm" required>
                        </td>
                        <td style="padding:4px 6px;">
                            <input type="number" name="na<?= $n ?>" class="form-control form-control-sm"
                                   min="1" max="10" value="1" required>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <tr style="background:#e8f5e9;font-weight:700;">
                        <td colspan="2" style="padding:9px 10px;text-align:right;">
                            <?= $lang==='ta' ? 'மொத்தம்' : 'Total' ?>
                        </td>
                        <td style="padding:9px 6px;">
                            <input type="number" id="showTotalObt" class="form-control form-control-sm"
                                   style="font-weight:700;background:#fff;" readonly>
                        </td>
                        <td style="padding:9px 6px;">
                            <input type="number" id="showTotalMax" class="form-control form-control-sm"
                                   style="font-weight:700;background:#fff;" readonly>
                        </td>
                        <td colspan="3"></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="step-nav d-flex justify-content-between mt-3">
            <button type="button" onclick="goStep(2)" formnovalidate class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-2"></i><?= $lang==='ta' ? 'முந்தையது' : 'Back' ?>
            </button>
            <button type="button" onclick="goStep(4)" formnovalidate class="btn"
                    style="background:#014406;color:#fdbe33;font-weight:700;padding:10px 28px;">
                <?= $lang==='ta' ? 'அடுத்தது' : 'Next' ?> <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </div>
    </div>

    <!-- ===================== STEP 4: Payment & Submit ===================== -->
    <div class="app-step" id="step4" style="display:none;">

        <!-- SC/ST section (hidden by default, shown via JS) -->
        <div id="scstSection" style="display:none;">
            <div style="background:#fff;border:2px solid #27ae60;border-radius:10px;padding:28px;
                        box-shadow:0 2px 10px rgba(0,0,0,.05);margin-bottom:20px;">
                <h5 style="color:#014406;font-weight:700;margin-bottom:16px;padding-bottom:10px;
                           border-bottom:2px solid #f0f0f0;">
                    <i class="fas fa-certificate mr-2"></i>
                    <?= $lang==='ta' ? 'சமூக சான்றிதழ் பதிவேற்றம்' : 'Community Certificate Upload' ?>
                </h5>
                <div style="background:#e8f5e9;border-radius:8px;padding:14px 18px;margin-bottom:18px;
                            font-size:13px;color:#1a5c1a;">
                    <i class="fas fa-info-circle mr-2"></i>
                    <?= $lang==='ta'
                        ? '<strong>SC/SCA/ST மாணவர்களுக்கு விண்ணப்பக் கட்டணம் இல்லை.</strong> ஆனால் அத்தாட்சிப்படுத்தப்பட்ட சமூக சான்றிதழ் நகலை பதிவேற்றவும்.'
                        : '<strong>Application fee is NIL for SC/SCA/ST students.</strong> However, upload an attested copy of your community certificate.' ?>
                </div>
                <div class="form-group">
                    <label style="font-size:13px;font-weight:600;">
                        <?= $lang==='ta' ? 'சமூக சான்றிதழ் (PDF அல்லது படம்) *' : 'Community Certificate (PDF or Image) *' ?>
                    </label>
                    <input type="file" name="community_cert" id="commCertInput"
                           accept=".pdf,.jpg,.jpeg,.png" class="form-control-file"
                           style="padding:6px;">
                    <small style="color:#888;font-size:11px;">PDF / JPG / PNG — max 5MB. Must be attested.</small>
                </div>
            </div>
        </div>

        <!-- Payment section (shown for non-SC/ST) -->
        <div id="paymentSection">
            <div style="background:#fff;border:1px solid #e8e8e8;border-radius:10px;padding:28px;
                        box-shadow:0 2px 10px rgba(0,0,0,.05);margin-bottom:20px;">
                <h5 style="color:#014406;font-weight:700;margin-bottom:16px;padding-bottom:10px;
                           border-bottom:2px solid #f0f0f0;">
                    <i class="fas fa-qrcode mr-2"></i>
                    <?= $lang==='ta' ? 'விண்ணப்பக் கட்டணம்' : 'Application Fee Payment' ?>
                </h5>
                <div class="row align-items-center">
                    <div class="col-md-4 text-center mb-3">
                        <img src="<?= IMG_URL ?>/img/payment-qr.jpg" alt="Payment QR"
                             style="max-width:180px;width:100%;border:3px solid #e8e8e8;border-radius:8px;padding:6px;">
                        <div style="margin-top:10px;font-size:13px;color:#555;">
                            <?= $lang==='ta' ? 'QR ஐ ஸ்கேன் செய்யவும்' : 'Scan QR to Pay' ?>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div style="background:#f8f9fa;border-radius:8px;padding:18px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;
                                        margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid #eee;">
                                <span style="font-size:14px;color:#555;">
                                    <?= $lang==='ta' ? 'விண்ணப்பக் கட்டணம்' : 'Application Fee' ?>
                                </span>
                                <span style="font-size:22px;font-weight:700;color:#014406;">₹200</span>
                            </div>
                            <p style="font-size:12px;color:#888;margin-bottom:14px;">
                                <?= $lang==='ta'
                                    ? 'கட்டணம் செலுத்திய பிறகு, உங்கள் RRN எண் மற்றும் தேதியை கீழே உள்ளிடவும்.'
                                    : 'After payment, enter your RRN (Reference Number) and payment date below.' ?>
                            </p>
                            <div class="row">
                                <div class="col-7 form-group mb-2">
                                    <label style="font-size:12px;font-weight:600;color:#444;">
                                        <?= $lang==='ta' ? 'RRN / குறிப்பு எண் *' : 'RRN / Reference Number *' ?>
                                    </label>
                                    <input type="text" name="rrn_number" id="rrnInput"
                                           class="form-control form-control-sm"
                                           placeholder="e.g. 123456789012"
                                           maxlength="20">
                                </div>
                                <div class="col-5 form-group mb-2">
                                    <label style="font-size:12px;font-weight:600;color:#444;">
                                        <?= $lang==='ta' ? 'கட்டண தேதி *' : 'Payment Date *' ?>
                                    </label>
                                    <input type="date" name="rrn_date" id="rrnDate"
                                           class="form-control form-control-sm"
                                           max="<?= date('Y-m-d') ?>"
                                           value="<?= date('Y-m-d') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Declaration -->
        <div style="background:#fff;border:1px solid #e8e8e8;border-radius:10px;padding:22px;
                    box-shadow:0 2px 10px rgba(0,0,0,.05);">
            <div style="background:#f8f8f8;border-radius:8px;padding:16px;margin-bottom:16px;
                        font-size:13px;color:#555;line-height:1.7;">
                <?= $lang==='ta'
                    ? 'நான் மேலே கொடுக்கப்பட்ட தகவல்கள் உண்மையானவை என்று உறுதிப்படுத்துகிறேன். சேர்க்கையின் பின், கல்லூரியின் விதிமுறைகளை பின்பற்றுவேன்.'
                    : 'I hereby declare that all the information provided above is true to the best of my knowledge. If admitted, I shall abide by the rules and regulations of the college.' ?>
            </div>
            <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:14px;font-weight:600;">
                <input type="checkbox" id="agreeCheck" style="width:16px;height:16px;margin-top:2px;flex-shrink:0;">
                <span style="color:#333;">
                    <?= $lang==='ta'
                        ? 'மேற்கண்ட அறிவிப்பை படித்து புரிந்துகொண்டேன், ஒப்புக்கொள்கிறேன்.'
                        : 'I have read and agree to the above declaration.' ?>
                </span>
            </label>
        </div>

        <div class="step-nav d-flex justify-content-between mt-3">
            <button type="button" onclick="goStep(3)" formnovalidate class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-2"></i><?= $lang==='ta' ? 'முந்தையது' : 'Back' ?>
            </button>
            <button type="submit" id="submitBtn" disabled
                    style="background:#27ae60;color:#fff;font-weight:700;padding:12px 36px;
                           border:none;border-radius:6px;font-size:15px;cursor:pointer;opacity:.6;">
                <i class="fas fa-paper-plane mr-2"></i>
                <?= $lang==='ta' ? 'விண்ணப்பம் சமர்ப்பிக்க' : 'Submit Application' ?>
            </button>
        </div>
    </div>

</form>
<?php endif; ?>

</div><!-- /container -->
</div>

<script>
// Step navigation
function validateStep(current) {
    var step = document.getElementById('step'+current);
    var inputs = step.querySelectorAll('input[required], select[required], textarea[required]');
    for (var i=0; i<inputs.length; i++) {
        if (!inputs[i].value.trim()) {
            inputs[i].focus();
            inputs[i].style.borderColor = '#e74c3c';
            setTimeout(function(el){ el.style.borderColor=''; }, 2000, inputs[i]);
            return false;
        }
    }
    return true;
}

function goStep(n) {
    // Only validate when going forward
    var current = parseInt(document.querySelector('.app-step:not([style*="display: none"]):not([style*="display:none"])') 
        ? document.querySelector('.app-step:not([style*="display: none"]):not([style*="display:none"])').id.replace('step','')
        : 1);
    if (n > current && !validateStep(current)) return;
    document.querySelectorAll('.app-step').forEach(function(s){ s.style.display='none'; });
    document.getElementById('step'+n).style.display = '';

    // Update indicators
    for (var i=1; i<=4; i++) {
        var dot = document.getElementById('dot'+i);
        var lbl = document.getElementById('lbl'+i);
        if (i < n) {
            dot.style.background='#27ae60'; dot.style.borderColor='#27ae60'; dot.style.color='#fff';
            lbl.style.color='#27ae60';
        } else if (i === n) {
            dot.style.background='#014406'; dot.style.borderColor='#014406'; dot.style.color='#fdbe33';
            lbl.style.color='#014406';
        } else {
            dot.style.background='#fff'; dot.style.borderColor='#ccc'; dot.style.color='#ccc';
            lbl.style.color='#aaa';
        }
    }
    window.scrollTo({top: document.getElementById('appForm').offsetTop - 100, behavior:'smooth'});
    if (n === 4) checkCasteSection();
}

// Photo preview
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        var r = new FileReader();
        r.onload = function(e) {
            document.getElementById('photoPreview').src = e.target.result;
            document.getElementById('photoPreview').style.display = '';
            document.getElementById('photoPlaceholder').style.display = 'none';
        };
        r.readAsDataURL(input.files[0]);
    }
}

// Marks auto-total
function calcTotals() {
    var obt = 0, max = 0;
    document.querySelectorAll('.mark-obt').forEach(function(i){ obt += parseInt(i.value)||0; });
    document.querySelectorAll('.mark-max').forEach(function(i){ max += parseInt(i.value)||0; });
    document.getElementById('showTotalObt').value = obt;
    document.getElementById('showTotalMax').value = max;
    document.getElementById('totalObtained').value = obt;
    document.getElementById('totalMark').value     = max;
}
document.querySelectorAll('.mark-obt, .mark-max').forEach(function(i){
    i.addEventListener('input', calcTotals);
});
calcTotals();

// SC/ST detection — watch caste select in step 2
function checkCasteSection() {
    var casteVal = document.querySelector('select[name="caste"]');
    if (!casteVal) return;
    var isScSt = (casteVal.value === '1');
    var payDiv  = document.getElementById('paymentSection');
    var certDiv = document.getElementById('scstSection');
    var rrnInput = document.getElementById('rrnInput');
    var rrnDate  = document.getElementById('rrnDate');
    var commCert = document.getElementById('commCertInput');
    if (payDiv)  payDiv.style.display  = isScSt ? 'none' : '';
    if (certDiv) certDiv.style.display = isScSt ? '' : 'none';
    if (rrnInput) rrnInput.required = !isScSt;
    if (rrnDate)  rrnDate.required  = !isScSt;
    if (commCert) commCert.required = isScSt;
}
document.querySelector('select[name="caste"]') &&
    document.querySelector('select[name="caste"]').addEventListener('change', checkCasteSection);

// Run when arriving at step 4


// Enable/disable submit based on checkbox
document.getElementById('agreeCheck').addEventListener('change', function(){
    var btn = document.getElementById('submitBtn');
    btn.disabled = !this.checked;
    btn.style.opacity = this.checked ? '1' : '.6';
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
