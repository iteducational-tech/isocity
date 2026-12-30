<?php
/**
 * Admin Login Page
 */
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/helpers/functions.php';

// Already logged in → go to dashboard
if (isAdminLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = cleanInput($_POST['email']    ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter your email and password.';
    } else {
        try {
            $db   = getDB();
            $stmt = $db->prepare('SELECT * FROM admins WHERE email = ? AND status = 1 LIMIT 1');
            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                adminLogin($admin);
                // Update last login
                $db->prepare('UPDATE admins SET last_login = NOW() WHERE id = ?')
                   ->execute([$admin['id']]);
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid email or password. Please try again.';
            }
        } catch (PDOException $e) {
            $error = 'Database error. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — ISO CITY</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',sans-serif;background:linear-gradient(135deg,#0a1020 0%,#1a2a4e 60%,#0e1d3a 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
.login-wrap{width:100%;max-width:420px}
.login-card{background:#fff;border-radius:16px;padding:40px;box-shadow:0 25px 60px rgba(0,0,0,.35)}
.login-logo{text-align:center;margin-bottom:30px}
.logo-text{font-size:28px;font-weight:700;color:#111;letter-spacing:-.02em}
.logo-text span{color:#3b82f6}
.logo-sub{font-size:11px;color:#9ca3af;font-weight:600;letter-spacing:.1em;text-transform:uppercase;margin-top:4px}
h2{font-size:18px;font-weight:700;color:#111;text-align:center;margin-bottom:6px}
.sub{font-size:13px;color:#9ca3af;text-align:center;margin-bottom:28px}
.form-group{margin-bottom:16px}
.form-group label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px}
.form-control{width:100%;padding:11px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:14px;font-family:inherit;color:#111;transition:border-color .15s,box-shadow .15s}
.form-control:focus{outline:none;border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.12)}
.btn-login{width:100%;padding:12px;background:#3b82f6;color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:700;cursor:pointer;font-family:inherit;transition:background .15s;margin-top:6px}
.btn-login:hover{background:#2563eb}
.error{background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.25);color:#7f1d1d;padding:11px 14px;border-radius:8px;font-size:13px;margin-bottom:18px}
.back-link{text-align:center;margin-top:20px;font-size:13px;color:#9ca3af}
.back-link a{color:#3b82f6;font-weight:500}
.divider{border:none;border-top:1px solid #f3f4f6;margin:24px 0}
.setup-note{font-size:12px;color:#d97706;text-align:center;background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.2);border-radius:6px;padding:8px 12px;margin-top:16px}
</style>
</head>
<body>
<div class="login-wrap">
  <div class="login-card">
    <div class="login-logo">
      <div class="logo-text">ISO<span>CITY</span></div>
      <div class="logo-sub">Administration Panel</div>
    </div>
    <h2>Welcome back</h2>
    <p class="sub">Sign in to manage your website</p>

    <?php if ($error): ?>
    <div class="error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" class="form-control"
               placeholder="admin@isocity.ai"
               value="<?= e($_POST['email'] ?? '') ?>" required autofocus>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn-login">Sign In →</button>
    </form>

    <hr class="divider">
    <div class="back-link">
      <a href="../">← Back to Website</a>
      &nbsp;·&nbsp;
      <a href="setup.php">First time? Run Setup</a>
    </div>
  </div>
</div>
</body>
</html>
