<?php
/**
 * Admin Issue Details & Status Management Page
 * Project: College Issue Reporting & Tracking System
 */

require_once __DIR__ . '/../config/database.php';
// Enforce admin authentication
require_once __DIR__ . '/../includes/admin_auth.php';

$issue_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$issue = null;
$error_message = '';
$allowed_statuses = ['Pending', 'In Progress', 'Resolved'];
$errors = [];

$flash_success = $_SESSION['admin_flash_success'] ?? '';
unset($_SESSION['admin_flash_success']);

if (!$issue_id) {
    $error_message = "Invalid or missing Ticket ID.";
} else {
    // Handle Status & Response Update Form Submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_status     = trim($_POST['status'] ?? '');
        $admin_response = trim($_POST['admin_response'] ?? '');

        if (!in_array($new_status, $allowed_statuses)) {
            $errors[] = "Please select a valid issue status.";
        }

        if (empty($errors)) {
            try {
                $update_stmt = $pdo->prepare("
                    UPDATE issues 
                    SET status = ?, admin_response = ?, updated_at = NOW() 
                    WHERE id = ?
                ");
                $update_stmt->execute([$new_status, $admin_response, $issue_id]);

                $_SESSION['admin_flash_success'] = "Issue status and administrator remarks updated successfully!";
                header("Location: issue_details.php?id={$issue_id}");
                exit;
            } catch (PDOException $e) {
                $errors[] = "Database Error: Could not update issue.";
            }
        }
    }

    // Fetch issue details joined with student data
    try {
        $stmt = $pdo->prepare("
            SELECT 
                issues.id,
                issues.issue_number,
                issues.category,
                issues.location,
                issues.description,
                issues.status,
                issues.admin_response,
                issues.created_at,
                issues.updated_at,
                users.name AS student_name,
                users.email AS student_email,
                users.course AS student_course
            FROM issues
            JOIN users ON issues.user_id = users.id
            WHERE issues.id = ?
        ");
        $stmt->execute([$issue_id]);
        $issue = $stmt->fetch();

        if (!$issue) {
            $error_message = "Issue not found. It may have been deleted or the ID is incorrect.";
        }
    } catch (PDOException $e) {
        $error_message = "Database Error: Unable to fetch issue data.";
    }
}

$page_title = $issue ? "Manage Ticket " . $issue['issue_number'] : "Ticket Error";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <!-- Breadcrumb Navigation -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none">Admin Panel</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $issue ? 'Ticket ' . htmlspecialchars($issue['issue_number']) : 'Error' ?></li>
                </ol>
            </nav>

            <?php if (!empty($error_message) || !$issue): ?>
                <div class="card app-card border-danger p-4 p-md-5 text-center">
                    <div class="py-3">
                        <i class="bi bi-exclamation-octagon-fill fs-1 text-danger d-block mb-3"></i>
                        <h4 class="fw-bold text-danger">Unable to Load Ticket</h4>
                        <p class="text-muted"><?= htmlspecialchars($error_message) ?></p>
                        <a href="dashboard.php" class="btn btn-primary mt-2">&larr; Back to Admin Dashboard</a>
                    </div>
                </div>
            <?php else: ?>

                <div class="card app-card p-4 p-md-5">
                    <!-- Flash Alerts -->
                    <?php if (!empty($flash_success)): ?>
                        <div class="alert alert-success shadow-sm mb-4">
                            <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($flash_success) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger shadow-sm mb-4">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $err): ?>
                                    <li><?= htmlspecialchars($err) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- Ticket Header -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 border-bottom mb-4">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase">Complaint Ticket</span>
                            <h3 class="fw-bold text-primary mb-1"><?= htmlspecialchars($issue['issue_number']) ?></h3>
                            <div class="d-flex gap-2 align-items-center mt-2 flex-wrap">
                                <span class="badge-category"><i class="bi bi-tag-fill me-1"></i> <?= htmlspecialchars($issue['category']) ?></span>
                                <span class="text-muted small"><i class="bi bi-geo-alt-fill me-1"></i> <?= htmlspecialchars($issue['location']) ?></span>
                                <span class="text-muted small"><i class="bi bi-calendar-event-fill me-1"></i> <?= date('M d, Y h:i A', strtotime($issue['created_at'])) ?></span>
                            </div>
                        </div>
                        <div class="text-md-end">
                            <div class="small text-muted mb-1">Current Status:</div>
                            <?php if ($issue['status'] === 'Pending'): ?>
                                <span class="badge-status badge-pending fs-6"><i class="bi bi-hourglass-split"></i> Pending</span>
                            <?php elseif ($issue['status'] === 'In Progress'): ?>
                                <span class="badge-status badge-in-progress fs-6"><i class="bi bi-arrow-repeat"></i> In Progress</span>
                            <?php elseif ($issue['status'] === 'Resolved'): ?>
                                <span class="badge-status badge-resolved fs-6"><i class="bi bi-check-circle-fill"></i> Resolved</span>
                            <?php else: ?>
                                <span class="badge-status badge-pending fs-6"><?= htmlspecialchars($issue['status']) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Student Information Subcard -->
                    <div class="card bg-light border-0 p-3 mb-4">
                        <h6 class="fw-bold text-secondary mb-2"><i class="bi bi-person-badge-fill me-1"></i> Reported By Student:</h6>
                        <div class="row g-2 small">
                            <div class="col-md-4">
                                <strong>Name:</strong> <?= htmlspecialchars($issue['student_name']) ?>
                            </div>
                            <div class="col-md-4">
                                <strong>Program / Course:</strong> <?= htmlspecialchars($issue['student_course']) ?>
                            </div>
                            <div class="col-md-4">
                                <strong>Email:</strong> 
                                <a href="mailto:<?= htmlspecialchars($issue['student_email']) ?>" class="text-primary text-decoration-none">
                                    <?= htmlspecialchars($issue['student_email']) ?>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Issue Description -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-2 text-dark"><i class="bi bi-card-text me-2 text-primary"></i> Issue Description</h5>
                        <div class="p-3 bg-light rounded-3 border">
                            <p class="mb-0" style="white-space: pre-line;"><?= htmlspecialchars($issue['description']) ?></p>
                        </div>
                    </div>

                    <!-- Admin Action Card -->
                    <div class="card border-primary p-4 bg-white shadow-sm">
                        <h5 class="fw-bold mb-3 text-primary"><i class="bi bi-pencil-square me-2"></i> Update Resolution Status & Official Response</h5>
                        
                        <form action="issue_details.php?id=<?= urlencode($issue['id']) ?>" method="POST">
                            <div class="mb-3">
                                <label for="status" class="form-label">Change Issue Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-select" required style="max-width: 300px;">
                                    <?php foreach ($allowed_statuses as $st): ?>
                                        <option value="<?= htmlspecialchars($st) ?>" <?= ($issue['status'] === $st) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($st) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text small">
                                    • <strong>Pending:</strong> Issue recorded, awaiting inspection.<br>
                                    • <strong>In Progress:</strong> Maintenance staff assigned & actively repairing.<br>
                                    • <strong>Resolved:</strong> Problem verified fixed and closed.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="admin_response" class="form-label">Administrator Feedback / Action Taken Remarks</label>
                                <textarea name="admin_response" id="admin_response" rows="4" class="form-control" placeholder="Write feedback or resolution notes (e.g. Electrician visited lab 3, replaced projector power adapter)..."><?= htmlspecialchars($issue['admin_response'] ?? '') ?></textarea>
                                <div class="form-text small">This message will be displayed directly to the student on their tracking page.</div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="dashboard.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
                                </a>
                                <button type="submit" class="btn btn-success px-4 fw-semibold shadow-sm">
                                    <i class="bi bi-check-lg me-1"></i> Save & Update Issue
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
