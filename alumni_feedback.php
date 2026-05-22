<?php
$page_title = 'Alumni Feedback';
require_once __DIR__ . '/includes/header.php';

$banner_title = ($lang === 'ta') ? 'பழைய மாணவர் கருத்து' : 'Alumni Feedback';
$banner_sub   = ($lang === 'ta') ? 'முகப்பு / பழைய மாணவர் கருத்து' : 'Home / Alumni Feedback';

$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $batch   = trim($_POST['batch']   ?? '');
    $email   = trim($_POST['email']   ?? '');
    $mobile  = trim($_POST['mobile']  ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name)    $errors[] = $lang==='ta' ? 'பெயர் தேவை.' : 'Name is required.';
    if (!$message) $errors[] = $lang==='ta' ? 'கருத்து தேவை.' : 'Feedback message is required.';

    if (empty($errors)) {
        $subject = 'Alumni Feedback' . ($batch ? ' — Batch ' . $batch : '');
        db_execute(
            "INSERT INTO sc_messages(type, name, email, phone, subject, message, is_read, created_at) VALUES('contact',?,?,?,?,?,0,NOW())",
            [$name, $email, $mobile, $subject, $message]
        );
        $success = true;
    }
}
?>

<!-- Page Banner -->
<div style="position:relative;width:100%;height:200px;overflow:hidden;display:block;background:#014406;">
    <img src="<?= IMG_URL ?>/img/page-banner.jpg" alt="<?= h($banner_title) ?>"
         style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:1;">
    <div style="position:absolute;top:0;left:0;right:0;bottom:0;width:100%;height:100%;
                background:rgba(1,68,6,0.65);z-index:10;
                display:-webkit-box;display:-webkit-flex;display:-ms-flexbox;display:flex;
                -webkit-flex-direction:column;flex-direction:column;
                -webkit-align-items:center;align-items:center;
                -webkit-justify-content:center;justify-content:center;text-align:center;padding:0 20px;">
        <h1 style="color:#fdbe33!important;font-size:28px;font-weight:700;margin:0 0 10px;
                   text-transform:uppercase;letter-spacing:1px;font-family:'Poppins',sans-serif;"><?= h($banner_title) ?></h1>
        <div style="background:rgba(253,190,51,0.9);color:#014406!important;font-weight:600;
                    padding:5px 22px;border-radius:3px;font-size:13px;display:inline-block;"><?= h($banner_sub) ?></div>
    </div>
</div>

<!-- Page Body -->
<div class="single" style="padding:20px 0 30px;;background:#fff">
    <div class="container-fluid" style="padding:0 30px;">
        <div class="row" style="margin:0;">

            <!-- LEFT: form -->
            <div class="col-lg-8" style="padding-right:25px;">
                <div class="wow fadeInUp">

                    <?php if ($success): ?>
                    <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;
                                padding:20px 24px;border-radius:8px;margin-bottom:24px;text-align:center;">
                        <i class="fas fa-check-circle fa-2x d-block mb-2"></i>
                        <strong><?= $lang==='ta' ? 'நன்றி!' : 'Thank You!' ?></strong><br>
                        <?= $lang==='ta'
                            ? 'உங்கள் கருத்து வெற்றிகரமாக சமர்ப்பிக்கப்பட்டது.'
                            : 'Your feedback has been submitted successfully. We appreciate you taking the time to share your thoughts.' ?>
                    </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                    <div style="background:#f8d7da;border:1px solid #f5c6cb;color:#721c24;
                                padding:14px 20px;border-radius:6px;margin-bottom:20px;">
                        <?php foreach($errors as $e): ?>
                        <div><i class="fas fa-exclamation-circle mr-1"></i><?= h($e) ?></div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <div style="background:#fff;border:1px solid #e0e0e0;border-radius:8px;padding:30px;">
                        <h5 style="color:#014406;font-weight:700;border-left:4px solid #fdbe33;
                                   padding-left:12px;margin-bottom:24px;">
                            <i class="fas fa-comment-alt mr-2"></i>
                            <?= $lang==='ta' ? 'உங்கள் கருத்தை பதிவு செய்யுங்கள்' : 'Share Your Feedback' ?>
                        </h5>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight:600;font-size:13px;color:#333;">
                                            <?= $lang==='ta'?'பெயர்':'Name' ?> <span style="color:red;">*</span>
                                        </label>
                                        <input type="text" name="name" class="form-control"
                                               value="<?= h($_POST['name'] ?? '') ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight:600;font-size:13px;color:#333;">
                                            <?= $lang==='ta'?'தேர்ச்சி ஆண்டு':'Pass Out Batch' ?>
                                        </label>
                                        <input type="text" name="batch" class="form-control"
                                               placeholder="<?= $lang==='ta'?'எ.கா. 2018-2021':'e.g. 2018-2021' ?>"
                                               value="<?= h($_POST['batch'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight:600;font-size:13px;color:#333;">
                                            <?= $lang==='ta'?'மின்னஞ்சல்':'Email' ?>
                                        </label>
                                        <input type="email" name="email" class="form-control"
                                               value="<?= h($_POST['email'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label style="font-weight:600;font-size:13px;color:#333;">
                                            <?= $lang==='ta'?'தொலைபேசி':'Mobile' ?>
                                        </label>
                                        <input type="tel" name="mobile" class="form-control"
                                               value="<?= h($_POST['mobile'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label style="font-weight:600;font-size:13px;color:#333;">
                                            <?= $lang==='ta'?'கருத்து':'Feedback' ?> <span style="color:red;">*</span>
                                        </label>
                                        <textarea name="message" class="form-control" rows="5" required
                                                  placeholder="<?= $lang==='ta'?'உங்கள் கருத்தை இங்கே எழுதுங்கள்...':'Share your experience, suggestions or memories...' ?>"><?= h($_POST['message'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <button type="submit"
                                    style="background:#014406;color:#fdbe33;border:none;
                                           padding:10px 32px;border-radius:4px;font-weight:700;
                                           font-size:14px;cursor:pointer;letter-spacing:0.5px;">
                                <i class="fas fa-paper-plane mr-2"></i>
                                <?= $lang==='ta' ? 'சமர்ப்பி' : 'Submit Feedback' ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <!-- /LEFT -->

            <!-- RIGHT: sidebar -->
            <div class="col-lg-4" style="padding-left:10px;">
                <?php require_once __DIR__ . '/includes/sidebar.php'; ?>
            </div>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
