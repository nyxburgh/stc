<?php
$page_title = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/nav.php';

$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $mobile  = trim($_POST['mobile']  ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $type    = 'contact';

    if (!$name)    $errors[] = 'Name is required.';
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (!$message) $errors[] = 'Message is required.';

    if (empty($errors)) {
        db_execute(
            "INSERT INTO sc_messages (type,name,email,phone,subject,message) VALUES (?,?,?,?,?,?)",
            [$type, $name, $email, $mobile, $subject, $message]
        );
        $success = true;
    }
}

$address_en = get_setting('address_en') ?: 'Senthamil College, Madurai, Tamil Nadu';
$phone      = get_setting('phone')      ?: '+91 0000 000 000';
$email_addr = get_setting('email')      ?: 'info@senthamilcollege.com';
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
                   text-transform:uppercase;letter-spacing:1px;font-family:'Poppins',sans-serif;">Contact Us</h1>
        <div style="background:rgba(253,190,51,0.9);color:#014406!important;font-weight:600;
                    padding:5px 22px;border-radius:3px;font-size:13px;display:inline-block;">Home / Contact Us</div>
    </div>
</div>
</div>

<div style="padding:30px 0 40px;">
    <div class="container-fluid" style="padding:0 30px;">
        <div class="row" style="margin:0;">

            <div class="col-lg-8" style="padding-right:25px;">

                <!-- Info cards -->
                <div class="row" style="margin:0 -8px 24px;">
                    <div class="col-md-4" style="padding:8px;">
                        <div style="background:#fff;border-radius:8px;border:1px solid #eee;padding:20px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.06);">
                            <div style="width:48px;height:48px;background:#c0392b;border-radius:50%;color:#fff;font-size:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                                <i class="fa fa-map-marker"></i>
                            </div>
                            <div style="font-weight:700;font-size:13px;color:#333;margin-bottom:6px;">Address</div>
                            <div style="font-size:12px;color:#666;line-height:1.6;"><?= h($address_en) ?></div>
                        </div>
                    </div>
                    <div class="col-md-4" style="padding:8px;">
                        <div style="background:#fff;border-radius:8px;border:1px solid #eee;padding:20px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.06);">
                            <div style="width:48px;height:48px;background:#c0392b;border-radius:50%;color:#fff;font-size:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div style="font-weight:700;font-size:13px;color:#333;margin-bottom:6px;">Phone</div>
                            <div style="font-size:12px;color:#666;"><?= h($phone) ?></div>
                        </div>
                    </div>
                    <div class="col-md-4" style="padding:8px;">
                        <div style="background:#fff;border-radius:8px;border:1px solid #eee;padding:20px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.06);">
                            <div style="width:48px;height:48px;background:#c0392b;border-radius:50%;color:#fff;font-size:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div style="font-weight:700;font-size:13px;color:#333;margin-bottom:6px;">Email</div>
                            <div style="font-size:12px;color:#666;"><?= h($email_addr) ?></div>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div style="background:#fff;border-radius:8px;border:1px solid #eee;padding:28px;box-shadow:0 2px 8px rgba(0,0,0,.06);">
                    <h4 style="font-size:17px;font-weight:700;color:#333;margin-bottom:20px;padding-bottom:10px;border-bottom:2px solid #f0f0f0;">
                        <i class="fa fa-paper-plane mr-2" style="color:#c0392b;"></i>Send us a Message
                    </h4>

                    <?php if ($success): ?>
                    <div style="background:#d4edda;border:1px solid #c3e6cb;border-radius:6px;padding:14px 18px;margin-bottom:20px;color:#155724;font-size:14px;">
                        <i class="fa fa-check-circle mr-2"></i>Thank you! Your message has been sent. We will get back to you shortly.
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                    <div style="background:#f8d7da;border:1px solid #f5c6cb;border-radius:6px;padding:14px 18px;margin-bottom:20px;color:#721c24;font-size:13px;">
                        <?php foreach ($errors as $e): ?><div><i class="fa fa-exclamation-circle mr-1"></i><?= h($e) ?></div><?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <?php if (!$success): ?>
                    <form method="POST">
                        <div class="row" style="margin:0 -8px;">
                            <div class="col-md-6" style="padding:0 8px;">
                                <div style="margin-bottom:16px;">
                                    <label style="font-size:13px;font-weight:600;color:#555;display:block;margin-bottom:5px;">Full Name <span style="color:#c0392b;">*</span></label>
                                    <input type="text" name="name" value="<?= h($_POST['name'] ?? '') ?>"
                                           placeholder="Your full name"
                                           style="width:100%;padding:9px 12px;border:1.5px solid #ddd;border-radius:6px;font-size:13px;box-sizing:border-box;"
                                           onfocus="this.style.borderColor='#c0392b'" onblur="this.style.borderColor='#ddd'">
                                </div>
                            </div>
                            <div class="col-md-6" style="padding:0 8px;">
                                <div style="margin-bottom:16px;">
                                    <label style="font-size:13px;font-weight:600;color:#555;display:block;margin-bottom:5px;">Email <span style="color:#c0392b;">*</span></label>
                                    <input type="email" name="email" value="<?= h($_POST['email'] ?? '') ?>"
                                           placeholder="your@email.com"
                                           style="width:100%;padding:9px 12px;border:1.5px solid #ddd;border-radius:6px;font-size:13px;box-sizing:border-box;"
                                           onfocus="this.style.borderColor='#c0392b'" onblur="this.style.borderColor='#ddd'">
                                </div>
                            </div>
                            <div class="col-md-6" style="padding:0 8px;">
                                <div style="margin-bottom:16px;">
                                    <label style="font-size:13px;font-weight:600;color:#555;display:block;margin-bottom:5px;">Mobile</label>
                                    <input type="text" name="mobile" value="<?= h($_POST['mobile'] ?? '') ?>"
                                           placeholder="+91 00000 00000"
                                           style="width:100%;padding:9px 12px;border:1.5px solid #ddd;border-radius:6px;font-size:13px;box-sizing:border-box;"
                                           onfocus="this.style.borderColor='#c0392b'" onblur="this.style.borderColor='#ddd'">
                                </div>
                            </div>
                            <div class="col-md-6" style="padding:0 8px;">
                                <div style="margin-bottom:16px;">
                                    <label style="font-size:13px;font-weight:600;color:#555;display:block;margin-bottom:5px;">Subject</label>
                                    <input type="text" name="subject" value="<?= h($_POST['subject'] ?? '') ?>"
                                           placeholder="Subject"
                                           style="width:100%;padding:9px 12px;border:1.5px solid #ddd;border-radius:6px;font-size:13px;box-sizing:border-box;"
                                           onfocus="this.style.borderColor='#c0392b'" onblur="this.style.borderColor='#ddd'">
                                </div>
                            </div>
                            <div class="col-12" style="padding:0 8px;">
                                <div style="margin-bottom:20px;">
                                    <label style="font-size:13px;font-weight:600;color:#555;display:block;margin-bottom:5px;">Message <span style="color:#c0392b;">*</span></label>
                                    <textarea name="message" rows="5" placeholder="Write your message here..."
                                              style="width:100%;padding:9px 12px;border:1.5px solid #ddd;border-radius:6px;font-size:13px;resize:vertical;box-sizing:border-box;"
                                              onfocus="this.style.borderColor='#c0392b'" onblur="this.style.borderColor='#ddd'"><?= h($_POST['message'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit"
                                style="background:#c0392b;color:#fff;border:none;padding:11px 30px;border-radius:6px;font-size:14px;font-weight:600;cursor:pointer;letter-spacing:0.3px;">
                            <i class="fa fa-paper-plane mr-2"></i>Send Message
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
