<?php
/**
 * ISO CITY — First-Time Setup Script
 * Creates the database, runs migrations, seeds data, and creates the default admin.
 * DELETE THIS FILE after setup is complete for security.
 */

// Simple token to prevent unauthorized access — change this before running!
define('SETUP_TOKEN', 'isocity_setup_2026');

if (!isset($_GET['token']) || $_GET['token'] !== SETUP_TOKEN) {
    http_response_code(403);
    die('<h2>Access Denied</h2>');
}

$messages = [];
$errors   = [];

// DB credentials (without dbname for initial connection)
$host    = 'localhost';
$user    = 'isocityuser';
$pass    = 'isocity@2026#';
$dbName  = 'isocity';
$charset = 'utf8mb4';

function runSetup(string $host, string $user, string $pass, string $dbName, string $charset, array &$messages, array &$errors, array $post): void
{
    // 1. Connect without selecting DB
    try {
        $pdo = new PDO("mysql:host={$host};charset={$charset}", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $messages[] = '✓ Connected to MySQL successfully.';
    } catch (PDOException $e) {
        $errors[] = '✗ MySQL connection failed: ' . $e->getMessage();
        return;
    }

    // 2. Create database
    try {
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET {$charset} COLLATE {$charset}_unicode_ci");
        $pdo->exec("USE `{$dbName}`");
        $messages[] = "✓ Database `{$dbName}` ready.";
    } catch (PDOException $e) {
        $errors[] = '✗ Failed to create database: ' . $e->getMessage();
        return;
    }

    // 3. Run migrations
    $migrationsFile = __DIR__ . '/../database/migrations.sql';
    if (file_exists($migrationsFile)) {
        $sql = file_get_contents($migrationsFile);
        // Remove CREATE DATABASE and USE statements since we already handled them
        $sql = preg_replace('/CREATE DATABASE[^;]+;/i', '', $sql);
        $sql = preg_replace('/USE[^;]+;/i', '', $sql);
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        foreach ($statements as $stmt) {
            if (!empty($stmt)) {
                try {
                    $pdo->exec($stmt);
                } catch (PDOException $e) {
                    $errors[] = '✗ Migration error: ' . $e->getMessage();
                }
            }
        }
        $messages[] = '✓ Database tables created.';
    } else {
        $errors[] = '✗ migrations.sql not found at ' . $migrationsFile;
        return;
    }

    // 4. Run seeders
    $seedersFile = __DIR__ . '/../database/seeders.sql';
    if (file_exists($seedersFile)) {
        $sql = file_get_contents($seedersFile);
        $sql = preg_replace('/USE[^;]+;/i', '', $sql);
        $sql = preg_replace('/--[^\n]*/m', '', $sql); // remove comments
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        foreach ($statements as $stmt) {
            if (!empty($stmt)) {
                try {
                    $pdo->exec($stmt);
                } catch (PDOException $e) {
                    // Ignore duplicate-key errors from INSERT IGNORE
                }
            }
        }
        $messages[] = '✓ Sample data seeded.';
    }

    // 5. Create admin user
    $adminName  = trim($post['admin_name']  ?? 'Super Admin');
    $adminEmail = trim($post['admin_email'] ?? 'admin@isocity.ai');
    $adminPass  = $post['admin_password']   ?? '';

    if (empty($adminEmail) || empty($adminPass)) {
        $errors[] = '✗ Admin email and password are required.';
        return;
    }
    if (strlen($adminPass) < 8) {
        $errors[] = '✗ Password must be at least 8 characters.';
        return;
    }

    $hash = password_hash($adminPass, PASSWORD_BCRYPT);
    try {
        $check = $pdo->prepare('SELECT id FROM admins WHERE email = ?');
        $check->execute([$adminEmail]);
        if ($check->fetch()) {
            // Update existing
            $pdo->prepare('UPDATE admins SET name=?, password=?, role="super_admin", status=1 WHERE email=?')
                ->execute([$adminName, $hash, $adminEmail]);
            $messages[] = "✓ Admin user updated: {$adminEmail}";
        } else {
            $pdo->prepare('INSERT INTO admins (name, email, password, role, status) VALUES (?,?,?,"super_admin",1)')
                ->execute([$adminName, $adminEmail, $hash]);
            $messages[] = "✓ Admin user created: {$adminEmail}";
        }
    } catch (PDOException $e) {
        $errors[] = '✗ Failed to create admin: ' . $e->getMessage();
    }
}

$done = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    runSetup($host, $user, $pass, $dbName, $charset, $messages, $errors, $_POST);
    $done = empty($errors);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ISO CITY — Setup</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',sans-serif;background:#0a1020;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
.setup-card{background:#fff;border-radius:16px;padding:40px;max-width:520px;width:100%;box-shadow:0 25px 60px rgba(0,0,0,.4)}
h1{font-size:22px;font-weight:700;color:#111;margin-bottom:6px}
.sub{font-size:14px;color:#6b7280;margin-bottom:28px}
.form-group{margin-bottom:16px}
label{display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:5px}
input{width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:7px;font-size:14px;font-family:inherit}
input:focus{outline:none;border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.12)}
.btn{width:100%;padding:12px;background:#3b82f6;color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:700;cursor:pointer;margin-top:6px}
.btn:hover{background:#2563eb}
.msg-success{background:#d1fae5;border:1px solid #6ee7b7;color:#065f46;padding:10px 14px;border-radius:7px;margin-bottom:8px;font-size:13px}
.msg-error{background:#fee2e2;border:1px solid #fca5a5;color:#7f1d1d;padding:10px 14px;border-radius:7px;margin-bottom:8px;font-size:13px}
.notice{font-size:12px;color:#d97706;background:#fef3c7;border:1px solid #fde68a;border-radius:6px;padding:10px 12px;margin-top:20px}
.login-link{display:block;text-align:center;margin-top:20px;color:#3b82f6;font-weight:600;font-size:14px}
</style>
</head>
<body>
<div class="setup-card">
  <h1>🛠️ ISO CITY Setup</h1>
  <p class="sub">Create the database, tables, sample data, and your admin account.</p>

  <?php foreach ($messages as $m): ?>
  <div class="msg-success"><?= htmlspecialchars($m) ?></div>
  <?php endforeach; ?>
  <?php foreach ($errors as $e): ?>
  <div class="msg-error"><?= htmlspecialchars($e) ?></div>
  <?php endforeach; ?>

  <?php if (!$done): ?>
  <form method="POST">
    <div class="form-group">
      <label>Admin Full Name</label>
      <input type="text" name="admin_name" value="Super Admin" required>
    </div>
    <div class="form-group">
      <label>Admin Email</label>
      <input type="email" name="admin_email" value="admin@isocity.ai" required>
    </div>
    <div class="form-group">
      <label>Admin Password (min 8 chars)</label>
      <input type="password" name="admin_password" placeholder="Enter a secure password" required minlength="8">
    </div>
    <button type="submit" class="btn">▶ Run Setup</button>
  </form>
  <?php else: ?>
  <div class="notice">⚠️ <strong>Security:</strong> Delete or rename this file (<code>admin/setup.php</code>) immediately after setup is complete.</div>
  <a class="login-link" href="login.php">→ Go to Admin Login</a>
  <?php endif; ?>
</div>
</body>
</html>
