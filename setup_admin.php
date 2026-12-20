<?php
/**
 * Setup Script: Create First Admin Account
 * Project: College Issue Reporting & Tracking System
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config/database.php';

$message = '';
$messageType = '';

$defaultUsername = 'admin';
$defaultPassword = 'Admin@123';

// Check if an admin account already exists
$adminCount = (int) $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
$is_admin_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// If admin exists and user is not logged in as admin, block unauthorized resets
$locked = ($adminCount > 0 && !$is_admin_logged_in);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($locked) {
        $message = "Setup is locked: An admin account already exists. Please log in to the Admin Panel to modify credentials.";
        $messageType = "danger";
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $message = "Username and Password are required.";
            $messageType = "danger";
        } elseif (strlen($password) < 6) {
            $message = "Password must be at least 6 characters long.";
            $messageType = "danger";
        } else {
            try {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
                $stmt->execute([$username]);
                $existing = $stmt->fetch();

                if ($existing) {
                    $update = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
                    $update->execute([$hashedPassword, $username]);
                    $message = "Admin account '<strong>" . htmlspecialchars($username) . "</strong>' password updated successfully!";
                    $messageType = "success";
                } else {
                    $insert = $pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
                    $insert->execute([$username, $hashedPassword]);
                    $message = "Admin account '<strong>" . htmlspecialchars($username) . "</strong>' created successfully!";
                    $messageType = "success";
                }
            } catch (PDOException $e) {
                $message = "Database Error: Could not save admin credentials.";
                $messageType = "danger";
            }
        }
    }
}

$page_title = "Admin Setup Tool";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card app-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="bg-warning-subtle text-warning p-3 rounded-circle d-inline-flex mb-2 shadow-sm">
                        <i class="bi bi-shield-lock-fill fs-2"></i>
                    </div>
                    <h3 class="fw-bold">Admin Account Setup</h3>
                    <p class="text-muted small">Initialize administrator credentials with encrypted password hashing</p>
                </div>

                <?php if ($locked): ?>
                    <div class="alert alert-info shadow-sm mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-info-circle-fill fs-5"></i>
                            <strong>Setup Already Completed</strong>
                        </div>
                        <p class="small mb-3">An administrator account is already configured. To manage the portal, please log in with your admin credentials.</p>
                        <a href="admin/login.php" class="btn btn-primary btn-sm">Go to Admin Login &rarr;</a>
                    </div>
                <?php else: ?>

                    <?php if (!empty($message)): ?>
                        <div class="alert alert-<?= $messageType ?> shadow-sm mb-4">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi <?= ($messageType === 'success') ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' ?> fs-5"></i>
                                <div><?= $message ?></div>
                            </div>
                            <?php if ($messageType === 'success'): ?>
                                <div class="mt-3">
                                    <a href="admin/login.php" class="btn btn-primary btn-sm">Proceed to Admin Login &rarr;</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <form action="setup_admin.php" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">Admin Username <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($defaultUsername) ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Admin Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="text" name="password" id="password" class="form-control" value="<?= htmlspecialchars($defaultPassword) ?>" required>
                            </div>
                            <div class="form-text small">Default: <code>Admin@123</code> (You can change it if you wish)</div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-admin btn-lg fw-semibold">
                                <i class="bi bi-shield-check me-2"></i> Save Admin Account
                            </button>
                        </div>
                    </form>

                <?php endif; ?>

                <div class="text-center mt-4 pt-3 border-top">
                    <a href="index.php" class="text-muted text-decoration-none small">&larr; Return to Home Page</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
