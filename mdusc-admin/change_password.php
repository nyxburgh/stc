<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $admin = db_fetch_one("SELECT * FROM sc_admin WHERE id=?", [$_SESSION['admin_id']]);

    if (!password_verify($current, $admin['password'])) {
        $_SESSION['flash'] = ['type'=>'error','msg'=>'Current password is incorrect.'];
    } elseif (strlen($new) < 6) {
        $_SESSION['flash'] = ['type'=>'error','msg'=>'New password must be at least 6 characters.'];
    } elseif ($new !== $confirm) {
        $_SESSION['flash'] = ['type'=>'error','msg'=>'New passwords do not match.'];
    } else {
        db_execute("UPDATE sc_admin SET password=? WHERE id=?", [password_hash($new, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
        $_SESSION['flash'] = ['type'=>'success','msg'=>'Password changed successfully.'];
    }
    header('Location: change_password.php'); exit;
}
$admin_page = 'Change Password';
require_once __DIR__ . '/includes/header.php';

?>
<div class="row justify-content-center">
  <div class="col-lg-5">
    <div class="admin-card">
      <h5><i class="fas fa-key mr-2"></i>Change Password</h5>
      <form method="POST">
        <div class="form-group">
          <label class="form-label">Current Password</label>
          <input type="password" name="current_password" class="form-control" required autofocus>
        </div>
        <div class="form-group">
          <label class="form-label">New Password</label>
          <input type="password" name="new_password" class="form-control" required minlength="6">
          <small class="text-muted">Minimum 6 characters</small>
        </div>
        <div class="form-group">
          <label class="form-label">Confirm New Password</label>
          <input type="password" name="confirm_password" class="form-control" required>
        </div>
        <hr>
        <button type="submit" class="btn btn-sc btn-block">
          <i class="fas fa-save mr-2"></i>Update Password
        </button>
      </form>
    </div>

    <div class="admin-card mt-4">
      <h5><i class="fas fa-user-circle mr-2"></i>Admin Info</h5>
      <table class="table table-sm table-borderless">
        <?php $me = db_fetch_one("SELECT * FROM sc_admin WHERE id=?",[$_SESSION['admin_id']]); ?>
        <tr><th>Username</th><td><?= h($me['username']) ?></td></tr>
        <tr><th>Name</th><td><?= h($me['name']) ?></td></tr>
        <tr><th>Email</th><td><?= h($me['email']) ?></td></tr>
        <tr><th>Role</th><td><?= ucfirst($me['role']) ?></td></tr>
        <tr><th>Last Login</th><td><?= $me['last_login'] ? date('d M Y H:i', strtotime($me['last_login'])) : 'N/A' ?></td></tr>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
