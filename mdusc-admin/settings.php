<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    foreach ($_POST as $key => $val) {
        if ($key === 'csrf') continue;
        db_execute("UPDATE sc_settings SET value=? WHERE `key`=?", [trim($val), $key]);
    }
    $_SESSION['flash']=['type'=>'success','msg'=>'Settings saved successfully.'];
    header('Location: settings.php'); exit;
}

$settings = [];
$rows = db_fetch_all("SELECT * FROM sc_settings ORDER BY id");
foreach ($rows as $r) $settings[$r['key']] = $r;
function sv($settings, $key) { return htmlspecialchars($settings[$key]['value'] ?? ''); }
$admin_page = 'Settings';
require_once __DIR__ . '/includes/header.php';

?>
<form method="POST">
<div class="row">

  <div class="col-lg-6">
    <div class="admin-card mb-4">
      <h5><i class="fas fa-university mr-2"></i>College Information</h5>
      <div class="form-group"><label class="form-label">Site Name (English)</label>
        <input type="text" name="site_name_en" class="form-control" value="<?= sv($settings,'site_name_en') ?>"></div>
      <div class="form-group"><label class="form-label">Site Name (Tamil)</label>
        <input type="text" name="site_name_ta" class="form-control" value="<?= sv($settings,'site_name_ta') ?>"></div>
      <div class="form-group"><label class="form-label">Established Year</label>
        <input type="text" name="established" class="form-control" value="<?= sv($settings,'established') ?>"></div>
      <div class="form-group"><label class="form-label">Address</label>
        <textarea name="address" class="form-control" rows="3"><?= sv($settings,'address') ?></textarea></div>
      <div class="form-group"><label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= sv($settings,'phone') ?>"></div>
      <div class="form-group"><label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= sv($settings,'email') ?>"></div>
    </div>

    <div class="admin-card mb-4">
      <h5><i class="fas fa-quote-left mr-2"></i>Thought for the Day</h5>
      <div class="form-group"><label class="form-label">Thought (English)</label>
        <textarea name="thought_en" class="form-control" rows="3"><?= sv($settings,'thought_en') ?></textarea></div>
      <div class="form-group"><label class="form-label">Thought (Tamil)</label>
        <textarea name="thought_ta" class="form-control" rows="3"><?= sv($settings,'thought_ta') ?></textarea></div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="admin-card mb-4">
      <h5><i class="fas fa-share-alt mr-2"></i>Social Media Links</h5>
      <div class="form-group"><label class="form-label"><i class="fab fa-facebook mr-1 text-primary"></i>Facebook URL</label>
        <input type="url" name="facebook_url" class="form-control" value="<?= sv($settings,'facebook_url') ?>"></div>
      <div class="form-group"><label class="form-label"><i class="fab fa-twitter mr-1" style="color:#1DA1F2"></i>Twitter URL</label>
        <input type="url" name="twitter_url" class="form-control" value="<?= sv($settings,'twitter_url') ?>"></div>
      <div class="form-group"><label class="form-label"><i class="fab fa-youtube mr-1 text-danger"></i>YouTube URL</label>
        <input type="url" name="youtube_url" class="form-control" value="<?= sv($settings,'youtube_url') ?>"></div>
    </div>

    <div class="admin-card mb-4">
      <h5><i class="fas fa-map-marker-alt mr-2"></i>Google Map</h5>
      <div class="form-group"><label class="form-label">Google Map Embed URL</label>
        <input type="text" name="google_map_url" class="form-control" value="<?= sv($settings,'google_map_url') ?>">
        <small class="text-muted">Paste the src URL from Google Maps embed code</small></div>
    </div>

    <div class="admin-card mb-4">
      <h5><i class="fas fa-search mr-2"></i>SEO / Meta</h5>
      <div class="form-group"><label class="form-label">Meta Keywords</label>
        <input type="text" name="meta_keywords" class="form-control" value="<?= sv($settings,'meta_keywords') ?>"></div>
      <div class="form-group"><label class="form-label">Meta Description</label>
        <textarea name="meta_desc" class="form-control" rows="2"><?= sv($settings,'meta_desc') ?></textarea></div>
      <div class="form-group"><label class="form-label">Footer Text (English)</label>
        <input type="text" name="footer_text_en" class="form-control" value="<?= sv($settings,'footer_text_en') ?>"></div>
    </div>
  </div>

</div>
<button type="submit" class="btn btn-sc btn-lg"><i class="fas fa-save mr-2"></i>Save All Settings</button>
</form>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
