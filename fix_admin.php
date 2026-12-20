<?php
/**
 * Admin Account Reset Utility
 * Project: College Issue Reporting & Tracking System
 *
 * Run this ONCE via browser to create/reset the admin account.
 * Credentials: username=admin, password=admin123
 */

$host = "localhost";
$db   = "college_issue_system";
$user = "root";
$pass = "";

$error   = null;
$success = false;
$hash    = null;

$adminUsername = 'admin';
$adminPassword = 'admin123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Ensure the admins table exists
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `admins` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `password` VARCHAR(255) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    // Generate a secure bcrypt hash
    $hash = password_hash($adminPassword, PASSWORD_DEFAULT);

    // Delete existing admin row and re-insert fresh
    $pdo->exec("DELETE FROM admins WHERE username = 'admin'");
    $stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $stmt->execute([$adminUsername, $hash]);

    // Verify the hash was stored correctly
    $check = $pdo->prepare("SELECT password FROM admins WHERE username = ?");
    $check->execute([$adminUsername]);
    $row = $check->fetch(PDO::FETCH_ASSOC);

    if ($row && password_verify($adminPassword, $row['password'])) {
        $success = true;
    } else {
        $error = "Hash verification failed after insert. Row: " . ($row ? htmlspecialchars($row['password']) : 'not found');
    }
} catch (PDOException $e) {
    $error = "Database Error: " . htmlspecialchars($e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Account Fix</title>
    <style>
        body { font-family: sans-serif; max-width: 560px; margin: 60px auto; padding: 20px; background: #f8f9fa; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 2px 12px rgba(0,0,0,.1); }
        h2 { margin-top: 0; }
        .success { color: #198754; }
        .error   { color: #dc3545; }
        code { background: #f1f1f1; padding: 2px 6px; border-radius: 4px; font-size: 0.95em; }
        .btn { display:inline-block; padding:10px 22px; background:#0d6efd; color:#fff; text-decoration:none; border-radius:6px; margin-top:16px; font-weight:600; }
        .note { font-size:.85em; color:#6c757d; margin-top:20px; border-top:1px solid #ddd; padding-top:14px; }
    </style>
</head>
<body>
<div class="card">
    <?php if ($success): ?>
        <h2 class="success">✅ Admin account reset successfully!</h2>
        <p><strong>Username:</strong> <code><?= htmlspecialchars($adminUsername) ?></code></p>
        <p><strong>Password:</strong> <code><?= htmlspecialchars($adminPassword) ?></code></p>
        <p>The password is stored as a bcrypt hash — <strong>not plain text</strong>. Hash verified ✔</p>
        <a href="admin/login.php" class="btn">Go to Admin Login →</a>
        <div class="note">
            ⚠️ For security, delete or rename <code>fix_admin.php</code> after confirming the login works.
        </div>
    <?php else: ?>
        <h2 class="error">❌ Admin fix failed</h2>
        <p><?= $error ?></p>
        <p>Make sure XAMPP (Apache + MySQL) is running and the database <code>college_issue_system</code> exists.</p>
    <?php endif; ?>
</div>
</body>
</html>
