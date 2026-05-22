<?php
$page_title = 'Grievance Form';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';

$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $mobile  = trim($_POST['mobile']  ?? '');
    $dept    = trim($_POST['dept']    ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $type    = 'grievance';

    if (!$name)    $errors[] = 'Name is required.';
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (!$subject) $errors[] = 'Subject / Grievance type is required.';
    if (!$message) $errors[] = 'Details are required.';

    if (empty($errors)) {
        db_execute(
            "INSERT INTO sc_messages (type,name,email,phone,subject,message) VALUES (?,?,?,?,?,?)",
            [$type, $name, $email, $mobile, $dept ? "[$dept] $subject" : $subject, $message]
        );
        $success = true;
    }
}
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
                   text-transform:uppercase;letter-spacing:1px;font-family:'Poppins',sans-serif;">Grievance Form</h1>
        <div style="background:rgba(253,190,51,0.9);color:#014406!important;font-weight:600;
                    padding:5px 22px;border-radius:3px;font-size:13px;display:inline-block;">Home / NAAC / Grievance Form</div>
    </div>
</div>
</div>

<div style="padding:30px 0 40px;">
    <div class="container-fluid" style="padding:0 30px;">
        <div class="row" style="margin:0;">

            <div class="col-lg-8" style="padding-right:25px;">

                <!-- Notice box -->
                <div style="background:#fff8e1;border:1px solid #ffe082;border-left:4px solid #f9a825;
                            border-radius:6px;padding:14px 18px;margin-bottom:24px;font-size:13px;color:#555;">
                    <strong style="color:#f9a825;"><i class="fa fa-info-circle mr-1"></i>Note:</strong>
                    This grievance form is for students, staff and stakeholders to report concerns or issues.
                    All submissions are treated confidentially and reviewed by the NAAC/IQAC committee.
                    You will receive a response within 7 working days.
                </div>

                <div style="background:#fff;border-radius:8px;border:1px solid #eee;padding:28px;box-shadow:0 2px 8px rgba(0,0,0,.06);">
                    <h4 style="font-size:17px;font-weight:700;color:#333;margin-bottom:20px;padding-bottom:10px;border-bottom:2px solid #f0f0f0;">
                        <i class="fa fa-file-text mr-2" style="color:#c0392b;"></i>Submit Grievance
                    </h4>

                    <?php if ($success): ?>
                    <div style="background:#d4edda;border:1px solid #c3e6cb;border-radius:6px;padding:16px 18px;color:#155724;font-size:14px;">
                        <i class="fa fa-check-circle mr-2"></i>
                        Your grievance has been submitted successfully. Our committee will review and respond within 7 working days.
                        Please note your submission for reference.
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                    <div style="background:#f8d7da;border:1px solid #f5c6cb;border-radius:6px;padding:14px 18px;margin-bottom:20px;color:#721c24;font-size:13px;">
                        <?php foreach ($errors as $e): ?><div><i class="fa fa-exclamation-circle mr-1"></i><?= h($e) ?></div><?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if (!$success): ?>
                    <?php
                    $input_style = "width:100%;padding:9px 12px;border:1.5px solid #ddd;border-radius:6px;font-size:13px;box-sizing:border-box;";
                    $label_style = "font-size:13px;font-weight:600;color:#555;display:block;margin-bottom:5px;";
                    ?>
                    <form method="POST">
                        <div class="row" style="margin:0 -8px;">
                            <div class="col-md-6" style="padding:0 8px;">
                                <div style="margin-bottom:16px;">
                                    <label style="<?= $label_style ?>">Full Name <span style="color:#c0392b;">*</span></label>
                                    <input type="text" name="name" value="<?= h($_POST['name'] ?? '') ?>"
                                           placeholder="Your full name" style="<?= $input_style ?>"
                                           onfocus="this.style.borderColor='#c0392b'" onblur="this.style.borderColor='#ddd'">
                                </div>
                            </div>
                            <div class="col-md-6" style="padding:0 8px;">
                                <div style="margin-bottom:16px;">
                                    <label style="<?= $label_style ?>">Email <span style="color:#c0392b;">*</span></label>
                                    <input type="email" name="email" value="<?= h($_POST['email'] ?? '') ?>"
                                           placeholder="your@email.com" style="<?= $input_style ?>"
                                           onfocus="this.style.borderColor='#c0392b'" onblur="this.style.borderColor='#ddd'">
                                </div>
                            </div>
                            <div class="col-md-6" style="padding:0 8px;">
                                <div style="margin-bottom:16px;">
                                    <label style="<?= $label_style ?>">Mobile</label>
                                    <input type="text" name="mobile" value="<?= h($_POST['mobile'] ?? '') ?>"
                                           placeholder="+91 00000 00000" style="<?= $input_style ?>"
                                           onfocus="this.style.borderColor='#c0392b'" onblur="this.style.borderColor='#ddd'">
                                </div>
                            </div>
                            <div class="col-md-6" style="padding:0 8px;">
                                <div style="margin-bottom:16px;">
                                    <label style="<?= $label_style ?>">Department / Category</label>
                                    <select name="dept" style="<?= $input_style ?>background:#fff;"
                                            onfocus="this.style.borderColor='#c0392b'" onblur="this.style.borderColor='#ddd'">
                                        <option value="">-- Select --</option>
                                        <option value="Academic">Academic</option>
                                        <option value="Administration">Administration</option>
                                        <option value="Hostel">Hostel</option>
                                        <option value="Library">Library</option>
                                        <option value="Sports">Sports</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12" style="padding:0 8px;">
                                <div style="margin-bottom:16px;">
                                    <label style="<?= $label_style ?>">Grievance Subject <span style="color:#c0392b;">*</span></label>
                                    <input type="text" name="subject" value="<?= h($_POST['subject'] ?? '') ?>"
                                           placeholder="Brief subject of grievance" style="<?= $input_style ?>"
                                           onfocus="this.style.borderColor='#c0392b'" onblur="this.style.borderColor='#ddd'">
                                </div>
                            </div>
                            <div class="col-12" style="padding:0 8px;">
                                <div style="margin-bottom:20px;">
                                    <label style="<?= $label_style ?>">Grievance Details <span style="color:#c0392b;">*</span></label>
                                    <textarea name="message" rows="6"
                                              placeholder="Describe your grievance in detail..."
                                              style="<?= $input_style ?>resize:vertical;"
                                              onfocus="this.style.borderColor='#c0392b'" onblur="this.style.borderColor='#ddd'"><?= h($_POST['message'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit"
                                style="background:#c0392b;color:#fff;border:none;padding:11px 30px;border-radius:6px;font-size:14px;font-weight:600;cursor:pointer;">
                            <i class="fa fa-send mr-2"></i>Submit Grievance
                        </button>
                    </form>
                    <?php endif; ?>
                </div>

            </div>

            <div class="col-lg-4" style="padding-left:10px;">
                <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
            </div>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
