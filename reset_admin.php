<?php
/**
 * Admin Password Reset Utility - run once via browser, then delete this file.
 * Resets admin credentials to: username=admin, password=admin123
 */
require_once __DIR__ . '/config/database.php';

$adminUsername = 'admin';
$adminPassword = 'admin123';
$hash = password_hash($adminPassword, PASSWORD_DEFAULT);

// Remove existing admin row and insert fresh
$pdo->exec("DELETE FROM admins WHERE username = 'admin'");
$stmt = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->execute([$adminUsername, $hash]);

// Verify
$check = $pdo->prepare("SELECT password FROM admins WHERE username = ?");
$check->execute([$adminUsername]);
$row = $check->fetch(PDO::FETCH_ASSOC);

$ok = $row && password_verify($adminPassword, $row['password']);
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Admin Reset</title></head>
<body style="font-family:sans-serif;max-width:500px;margin:60px auto;padding:20px;">
<?php if ($ok): ?>
    <h2 style="color:green">✅ Admin account reset!</h2>
    <p><strong>Username:</strong> <?= htmlspecialchars($adminUsername) ?></p>
    <p><strong>Password:</strong> <?= htmlspecialchars($adminPassword) ?></p>
    <p style="color:green">Password verified correctly. You can now log in.</p>
    <a href="admin/login.php" style="display:inline-block;padding:10px 20px;background:#0d6efd;color:white;text-decoration:none;border-radius:5px;">Go to Admin Login →</a>
<?php else: ?>
    <h2 style="color:red">❌ Reset failed. Verification did not pass.</h2>
<?php endif; ?>
</body>
</html>
