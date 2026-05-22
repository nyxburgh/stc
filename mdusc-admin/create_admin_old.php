<?php
/**
 * Run this ONCE to create the first admin account.
 * Then DELETE this file immediately.
 * Access: http://yoursite.com/mdusc-admin/create_admin.php
 */
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';

$done = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $n = trim($_POST['name'] ?? '');
    $e = trim($_POST['email'] ?? '');
    if ($u && $p && $n) {
        $exists = db_fetch_one("SELECT id FROM sc_admin WHERE username=?", [$u]);
        if ($exists) { $error = 'Username already exists.'; }
        else {
            db_execute("INSERT INTO sc_admin(username,password,name,email,role,status) VALUES(?,?,?,?,'superadmin',1)",
                [$u, password_hash($p, PASSWORD_DEFAULT), $n, $e]);
            $done = true;
        }
    } else { $error = 'All fields required.'; }
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Create Admin</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#1a1a2e;display:flex;align-items:center;justify-content:center;min-height:100vh;}.box{background:#fff;border-radius:12px;padding:32px;width:380px;}</style>
</head><body>
<div class="box">
<?php if ($done): ?>
  <h4 class="text-success mb-3">✅ Admin Created!</h4>
  <p>Admin account created successfully.</p>
  <p class="text-danger"><strong>⚠️ DELETE this file now!</strong></p>
  <a href="login.php" class="btn btn-danger btn-block">Go to Login</a>
<?php else: ?>
  <h4 class="mb-4">Create First Admin</h4>
  <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
  <form method="POST">
    <div class="form-group"><label>Full Name *</label><input type="text" name="name" class="form-control" required></div>
    <div class="form-group"><label>Username *</label><input type="text" name="username" class="form-control" required></div>
    <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control"></div>
    <div class="form-group"><label>Password *</label><input type="password" name="password" class="form-control" required minlength="6"></div>
    <button type="submit" class="btn btn-danger btn-block">Create Admin</button>
  </form>
<?php endif; ?>
</div>
</body></html>
