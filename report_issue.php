<?php
/**
 * Report Issue Page
 * Project: College Issue Reporting & Tracking System
 */

require_once __DIR__ . '/config/database.php';
// Enforce student authentication
require_once __DIR__ . '/includes/student_auth.php';

$user_id = $_SESSION['user_id'];

$categories = [
    'Computer / IT',
    'Electricity',
    'Classroom',
    'Furniture',
    'Water',
    'Wi-Fi / Internet',
    'Cleanliness',
    'Other'
];

$errors = [];
$success = false;
$generated_issue_number = '';

$category = '';
$location = '';
$description = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category    = trim($_POST['category'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($category) || !in_array($category, $categories)) {
        $errors[] = "Please select a valid issue category.";
    }

    if (empty($location)) {
        $errors[] = "Location is required (e.g. Computer Lab 2, Room 204).";
    } elseif (strlen($location) > 150) {
        $errors[] = "Location cannot exceed 150 characters.";
    }

    if (empty($description)) {
        $errors[] = "Please provide a detailed description of the issue.";
    }

    if (empty($errors)) {
        try {
            // Generate sequential issue number: ISSUE-YYYY-NNN
            $currentYear = date('Y');
            $prefix = "ISSUE-{$currentYear}-";

            $stmtSeq = $pdo->prepare("SELECT issue_number FROM issues WHERE issue_number LIKE ? ORDER BY id DESC LIMIT 1");
            $stmtSeq->execute(["{$prefix}%"]);
            $lastRecord = $stmtSeq->fetch();

            if ($lastRecord) {
                $lastNumber = (int) substr($lastRecord['issue_number'], strlen($prefix));
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            $generated_issue_number = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // Prepared statement insertion
            $insertStmt = $pdo->prepare("
                INSERT INTO issues (user_id, issue_number, category, location, description, status) 
                VALUES (?, ?, ?, ?, ?, 'Pending')
            ");

            $insertStmt->execute([
                $user_id,
                $generated_issue_number,
                $category,
                $location,
                $description
            ]);

            $success = true;
            $category = '';
            $location = '';
            $description = '';

        } catch (PDOException $e) {
            $errors[] = "Database Error: " . $e->getMessage();
        }
    }
}

$page_title = "Report a Facility Issue";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Breadcrumb Navigation -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Report Issue</li>
                </ol>
            </nav>

            <div class="card app-card p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="bg-primary-subtle text-primary p-3 rounded-circle d-inline-flex">
                        <i class="bi bi-exclamation-triangle-fill fs-3"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold mb-0">Report a Facility Issue</h3>
                        <p class="text-muted small mb-0">Submit campus maintenance requests directly to administrators</p>
                    </div>
                </div>

                <!-- Success Alert Box -->
                <?php if ($success): ?>
                    <div class="alert alert-success shadow-sm mb-4">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-check-circle-fill fs-5"></i>
                            <h5 class="fw-bold mb-0">Issue Reported Successfully!</h5>
                        </div>
                        <p class="mb-2">Your complaint has been assigned the tracking ticket:</p>
                        <div class="success-badge"><?= htmlspecialchars($generated_issue_number) ?></div>
                        <p class="mt-2 mb-0 small">
                            Initial Status: <span class="badge badge-status badge-pending"><i class="bi bi-hourglass-split"></i> Pending</span> | 
                            <a href="my_issues.php" class="text-success fw-bold text-decoration-underline ms-1">View in My Issues &rarr;</a>
                        </p>
                    </div>
                <?php endif; ?>

                <!-- Error Alert Box -->
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger shadow-sm mb-4">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="report_issue.php" method="POST">
                    <div class="row g-3 mb-3">
                        <!-- Category Dropdown -->
                        <div class="col-md-6">
                            <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select" required>
                                <option value="">-- Select Category --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat) ?>" <?= ($category === $cat) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Location Text -->
                        <div class="col-md-6">
                            <label for="location" class="form-label">Exact Location <span class="text-danger">*</span></label>
                            <input type="text" name="location" id="location" class="form-control" placeholder="e.g. Lab 2, 2nd Floor Main Block" value="<?= htmlspecialchars($location) ?>" maxlength="150" required>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="form-label">Detailed Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" class="form-control" rows="5" placeholder="Explain the problem in detail (what is broken, when it was noticed, specific desk/bench number)..." required><?= htmlspecialchars($description) ?></textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="dashboard.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">
                            <i class="bi bi-send-fill me-2"></i> Submit Issue
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
