<?php
ob_start();
if (!session_id()) session_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';

// Already logged in
if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $row = db_fetch_one("SELECT * FROM sc_admin WHERE username=? AND status=1", [$username]);
        if ($row && password_verify($password, $row['password'])) {
            $_SESSION['admin_id']   = $row['id'];
            $_SESSION['admin_name'] = $row['name'] ?: $row['username'];
            $_SESSION['admin_role'] = $row['role'];
            db_execute("UPDATE sc_admin SET last_login=NOW() WHERE id=?", [$row['id']]);
            header('Location: index.php'); exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please enter username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Admin Login — <?= SITE_NAME ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*{font-family:'Poppins',sans-serif;}
body{background:linear-gradient(135deg,#1a1a2e 0%,#c0392b 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;}
.login-box{background:#fff;border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,.3);width:100%;max-width:420px;padding:40px;}
.login-logo{text-align:center;margin-bottom:24px;}
.login-logo img{max-height:70px;margin-bottom:12px;}
.login-logo h4{font-size:16px;font-weight:600;color:#333;margin:0;}
.login-logo p{font-size:12px;color:#999;margin:4px 0 0;}
.login-box h5{font-size:18px;font-weight:600;color:#1a1a2e;text-align:center;margin-bottom:24px;}
.form-control{border-radius:8px;border:1.5px solid #e0e0e0;padding:10px 14px;font-size:13px;}
.form-control:focus{border-color:#c0392b;box-shadow:0 0 0 .2rem rgba(192,57,43,.2);}
.input-group-text{background:#f8f9fa;border:1.5px solid #e0e0e0;border-right:none;border-radius:8px 0 0 8px;color:#999;}
.input-group .form-control{border-left:none;border-radius:0 8px 8px 0;}
.btn-login{background:#c0392b;border:none;color:#fff;font-weight:600;font-size:14px;padding:12px;border-radius:8px;width:100%;letter-spacing:.3px;}
.btn-login:hover{background:#a93226;}
.error-msg{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;border-radius:8px;padding:10px 14px;font-size:13px;margin-bottom:16px;}
.copyright{text-align:center;color:#999;font-size:11px;margin-top:20px;}
</style>
</head>
<body>
<div class="login-box">
  <div class="login-logo">
    <img src="<?= SITE_URL ?>/img/logonew.jpg" alt="<?= SITE_NAME ?>">
    <h4><?= SITE_NAME ?></h4>
    <p>Admin Control Panel</p>
  </div>
  <h5><i class="fas fa-lock mr-2" style="color:#c0392b;"></i>Sign In</h5>
  <?php if ($error): ?>
  <div class="error-msg"><i class="fas fa-exclamation-circle mr-2"></i><?= h($error) ?></div>
  <?php endif; ?>
  <form method="POST">
    <div class="form-group">
      <label class="small font-weight-600 text-muted">Username</label>
      <div class="input-group">
        <div class="input-group-text"><i class="fas fa-user"></i></div>
        <input type="text" name="username" class="form-control" placeholder="Enter username"
               value="<?= h($_POST['username'] ?? '') ?>" autofocus required>
      </div>
    </div>
    <div class="form-group">
      <label class="small font-weight-600 text-muted">Password</label>
      <div class="input-group">
        <div class="input-group-text"><i class="fas fa-lock"></i></div>
        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
      </div>
    </div>
    <button type="submit" class="btn btn-login">Sign In <i class="fas fa-arrow-right ml-2"></i></button>
  </form>
  <div class="copyright">© <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved.</div>
</div>
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
</body>
</html>
