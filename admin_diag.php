<?php
/**
 * Admin Login Diagnostics Tool
 * Project: College Issue Reporting & Tracking System
 *
 * Run this in the browser to see exactly what is failing.
 * DELETE THIS FILE after debugging is complete.
 */

session_start();

$results = [];

// ── Test 1: Database Connection ────────────────────────────────────────────────
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=college_issue_system;charset=utf8mb4",
        "root",
        "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $results[] = ['pass', 'DB Connection', 'Connected to college_issue_system successfully.'];
} catch (PDOException $e) {
    $results[] = ['fail', 'DB Connection', 'FAILED: ' . $e->getMessage()];
    // Cannot continue without DB
    $pdo = null;
}

if ($pdo) {
    // ── Test 2: admins table exists ────────────────────────────────────────────
    try {
        $tables = $pdo->query("SHOW TABLES LIKE 'admins'")->fetchAll();
        if (count($tables) > 0) {
            $results[] = ['pass', 'admins table', 'Table exists.'];
        } else {
            $results[] = ['fail', 'admins table', 'Table does NOT exist. Run your SQL schema first.'];
        }
    } catch (PDOException $e) {
        $results[] = ['fail', 'admins table', 'Error checking table: ' . $e->getMessage()];
    }

    // ── Test 3: Row count in admins ────────────────────────────────────────────
    try {
        $count = (int) $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
        if ($count > 0) {
            $results[] = ['pass', 'admins rows', "Found $count admin row(s)."];
        } else {
            $results[] = ['fail', 'admins rows', 'admins table is EMPTY. No admin account exists.'];
        }
    } catch (PDOException $e) {
        $results[] = ['fail', 'admins rows', 'Error: ' . $e->getMessage()];
    }

    // ── Test 4: Fetch admin by username ───────────────────────────────────────
    try {
        $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = ?");
        $stmt->execute(['admin']);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin) {
            $storedHash = $admin['password'];
            $results[] = ['pass', 'Fetch admin row', "Found row. ID={$admin['id']}, username={$admin['username']}"];
            $results[] = ['info', 'Stored hash', htmlspecialchars(substr($storedHash, 0, 60)) . '…'];

            // ── Test 5: password_verify for admin123 ──────────────────────────
            if (password_verify('admin123', $storedHash)) {
                $results[] = ['pass', 'password_verify(admin123)', 'password_verify PASSED for password "admin123".'];
            } else {
                $results[] = ['fail', 'password_verify(admin123)', 'password_verify FAILED. Hash does not match "admin123".'];
            }

            // ── Test 6: password_verify for Admin@123 ─────────────────────────
            if (password_verify('Admin@123', $storedHash)) {
                $results[] = ['warn', 'password_verify(Admin@123)', 'Hash matches "Admin@123" (old password). Re-run fix_admin.php.'];
            } else {
                $results[] = ['info', 'password_verify(Admin@123)', 'Hash does NOT match "Admin@123" (expected if already updated).'];
            }

            // ── Test 7: Is hash a valid bcrypt hash? ──────────────────────────
            $info = password_get_info($storedHash);
            if ($info['algo'] !== 0) {
                $results[] = ['pass', 'Hash algorithm', 'Valid bcrypt hash. Algo: ' . $info['algoName']];
            } else {
                $results[] = ['fail', 'Hash algorithm', 'NOT a valid password_hash() hash. Stored as plain text?'];
            }
        } else {
            $results[] = ['fail', 'Fetch admin row', 'No row found for username="admin". Admin account does not exist.'];
        }
    } catch (PDOException $e) {
        $results[] = ['fail', 'Fetch admin row', 'Query error: ' . $e->getMessage()];
    }
}

// ── Test 8: Session works ──────────────────────────────────────────────────────
$_SESSION['__diag_test'] = 'ok';
if (isset($_SESSION['__diag_test']) && $_SESSION['__diag_test'] === 'ok') {
    $results[] = ['pass', 'Session write/read', 'Sessions working correctly.'];
    $results[] = ['info', 'Session save path', session_save_path() ?: '(default/ini)'];
    $results[] = ['info', 'Session ID', session_id()];
} else {
    $results[] = ['fail', 'Session write/read', 'Session write FAILED. Check PHP session save path permissions.'];
}
unset($_SESSION['__diag_test']);

// ── Test 9: Current session state ─────────────────────────────────────────────
$results[] = ['info', 'admin_logged_in session', isset($_SESSION['admin_logged_in']) ? var_export($_SESSION['admin_logged_in'], true) : '(not set)'];
$results[] = ['info', 'admin_id session', isset($_SESSION['admin_id']) ? $_SESSION['admin_id'] : '(not set)'];
$results[] = ['info', 'admin_username session', isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : '(not set)'];

// ── Test 10: PHP version ───────────────────────────────────────────────────────
$results[] = ['info', 'PHP Version', PHP_VERSION];
$results[] = ['info', 'PHP SAPI', PHP_SAPI];

// ── Test 11: Quick re-hash to confirm PHP crypto works ─────────────────────────
$testHash = password_hash('admin123', PASSWORD_DEFAULT);
$results[] = [
    password_verify('admin123', $testHash) ? 'pass' : 'fail',
    'PHP password_hash self-test',
    password_verify('admin123', $testHash) ? 'PHP can hash and verify correctly.' : 'PHP crypto broken!'
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login Diagnostics</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f1f3f5; margin: 0; padding: 30px; }
        h1 { color: #212529; margin-bottom: 6px; }
        p.subtitle { color: #6c757d; margin-top: 0; margin-bottom: 24px; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
        th { background: #343a40; color: #fff; padding: 12px 16px; text-align: left; font-size: .85em; text-transform: uppercase; letter-spacing: .06em; }
        td { padding: 11px 16px; border-bottom: 1px solid #f0f0f0; font-size: .95em; vertical-align: top; }
        tr:last-child td { border-bottom: none; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: .78em; font-weight: 700; text-transform: uppercase; }
        .pass  { background: #d1fae5; color: #065f46; }
        .fail  { background: #fee2e2; color: #7f1d1d; }
        .warn  { background: #fef3c7; color: #78350f; }
        .info  { background: #dbeafe; color: #1e3a5f; }
        .row-fail td { background: #fff5f5; }
        .row-warn td { background: #fffbeb; }
        .actions { margin-top: 24px; display: flex; gap: 12px; flex-wrap: wrap; }
        .btn { padding: 10px 20px; border-radius: 6px; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-primary { background: #0d6efd; color: #fff; }
        .btn-warning { background: #f59e0b; color: #000; }
        .btn-danger  { background: #dc3545; color: #fff; }
        .note { margin-top: 24px; background: #fff3cd; border: 1px solid #ffc107; padding: 12px 16px; border-radius: 8px; font-size: .9em; color: #664d03; }
    </style>
</head>
<body>
<h1>🔍 Admin Login Diagnostics</h1>
<p class="subtitle">College Issue Reporting & Tracking System — run at <?= date('Y-m-d H:i:s') ?></p>

<table>
    <thead>
        <tr>
            <th style="width:100px">Status</th>
            <th style="width:260px">Test</th>
            <th>Result</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($results as [$type, $label, $detail]): ?>
        <tr class="row-<?= $type ?>">
            <td><span class="badge <?= $type ?>"><?= $type ?></span></td>
            <td><strong><?= htmlspecialchars($label) ?></strong></td>
            <td><?= $detail ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<div class="actions">
    <a href="fix_admin.php" class="btn btn-warning">🔧 Run fix_admin.php (reset to admin/admin123)</a>
    <a href="admin/login.php" class="btn btn-primary">🔑 Go to Admin Login</a>
</div>

<div class="note">
    ⚠️ <strong>Security:</strong> Delete <code>admin_diag.php</code> immediately after debugging. Never leave diagnostic tools on a production server.
</div>
</body>
</html>
