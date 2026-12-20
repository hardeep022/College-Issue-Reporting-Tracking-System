<?php
/**
 * Admin Login Page
 * Project: College Issue Reporting & Tracking System
 */

// Buffer all output so header() always works regardless of whitespace/BOM
ob_start();

session_start();
require_once __DIR__ . '/../config/database.php';

// Build absolute base URL so redirects work in any server config
$protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host      = $_SERVER['HTTP_HOST'];
$admin_dir = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
$base_url  = $protocol . '://' . $host . $admin_dir . '/';

// If already logged in, redirect to admin dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    ob_end_clean();
    header("Location: " . $base_url . "dashboard.php");
    exit;
}

$flash_error = $_SESSION['admin_flash_error'] ?? '';
unset($_SESSION['admin_flash_error']);

$error = $flash_error;
$username_val = '';

// Handle Login Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_input = trim($_POST['username'] ?? '');
    $password_input = $_POST['password'] ?? '';

    $username_val = $username_input;

    if (empty($username_input) || empty($password_input)) {
        $error = "Please enter both admin username and password.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, username, password FROM admins WHERE username = ?");
            $stmt->execute([$username_input]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password_input, $admin['password'])) {
                // Prevent Session Fixation
                session_regenerate_id(false);

                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id']        = $admin['id'];
                $_SESSION['admin_username']  = $admin['username'];

                ob_end_clean();
                header("Location: " . $base_url . "dashboard.php");
                exit;
            } else {
                $error = "Invalid admin username or password.";
            }
        } catch (PDOException $e) {
            // Show the real error so we can debug
            $error = "Database Error: " . $e->getMessage();
        }
    }
}

$page_title = "Admin Login";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card app-card p-4 p-md-5 border-top border-dark border-4">
                <div class="text-center mb-4">
                    <div class="bg-dark text-warning p-3 rounded-circle d-inline-flex mb-2 shadow-sm">
                        <i class="bi bi-shield-lock-fill fs-2"></i>
                    </div>
                    <h3 class="fw-bold">Admin Portal Login</h3>
                    <p class="text-muted small">Campus maintenance staff and administrators only</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger shadow-sm">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Admin Username <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                            <input type="text" name="username" id="username" class="form-control" placeholder="e.g. admin" value="<?= htmlspecialchars($username_val) ?>" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Admin Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Enter admin password" required>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-admin btn-lg fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Sign In to Admin Panel
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="text-muted mb-0 small">
                        Initial setup? <a href="../setup_admin.php" class="fw-semibold text-primary text-decoration-none">Create/Reset Admin &rarr;</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
