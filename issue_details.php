<?php
/**
 * Issue Details Page (Student View)
 * Project: College Issue Reporting & Tracking System
 */

require_once __DIR__ . '/config/database.php';
// Enforce student authentication
require_once __DIR__ . '/includes/student_auth.php';

$user_id = $_SESSION['user_id'];
$issue_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$issue = null;
$error_message = '';

if (!$issue_id) {
    $error_message = "Invalid Issue ID specified.";
} else {
    try {
        // Strict Authorization: Only retrieve if it belongs to this student
        $stmt = $pdo->prepare("
            SELECT id, user_id, issue_number, category, location, description, status, admin_response, created_at, updated_at 
            FROM issues 
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$issue_id, $user_id]);
        $issue = $stmt->fetch();

        if (!$issue) {
            $error_message = "Access Denied: You are not authorized to view this ticket, or it does not exist.";
        }
    } catch (PDOException $e) {
        $error_message = "Database Error: " . $e->getMessage();
    }
}

$page_title = $issue ? "Ticket " . $issue['issue_number'] : "Issue Details";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <!-- Breadcrumb Navigation -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="my_issues.php" class="text-decoration-none">My Issues</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= $issue ? htmlspecialchars($issue['issue_number']) : 'Error' ?></li>
                </ol>
            </nav>

            <?php if (!empty($error_message) || !$issue): ?>
                <!-- Access Denied Card -->
                <div class="card app-card border-danger p-4 p-md-5">
                    <div class="text-center py-4">
                        <i class="bi bi-shield-lock-fill fs-1 text-danger d-block mb-3"></i>
                        <h4 class="fw-bold text-danger">Access Restricted</h4>
                        <p class="text-muted"><?= htmlspecialchars($error_message) ?></p>
                        <a href="my_issues.php" class="btn btn-primary mt-2">&larr; Back to My Issues</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Issue Details Card -->
                <div class="card app-card p-4 p-md-5">
                    <!-- Ticket Header -->
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 border-bottom mb-4">
                        <div>
                            <span class="text-muted small fw-semibold text-uppercase">Facility Complaint Ticket</span>
                            <h3 class="fw-bold text-primary mb-1"><?= htmlspecialchars($issue['issue_number']) ?></h3>
                            <div class="d-flex gap-2 align-items-center mt-2 flex-wrap">
                                <span class="badge-category"><i class="bi bi-tag-fill me-1"></i> <?= htmlspecialchars($issue['category']) ?></span>
                                <span class="text-muted small"><i class="bi bi-geo-alt-fill me-1"></i> <?= htmlspecialchars($issue['location']) ?></span>
                                <span class="text-muted small"><i class="bi bi-clock-fill me-1"></i> <?= date('M d, Y h:i A', strtotime($issue['created_at'])) ?></span>
                            </div>
                        </div>
                        <div class="text-md-end">
                            <div class="small text-muted mb-1">Live Status:</div>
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

                    <!-- 3-Step Progress Tracker -->
                    <div class="card bg-light border-0 p-3 mb-4">
                        <h6 class="fw-bold text-secondary mb-3"><i class="bi bi-diagram-3-fill me-1"></i> Resolution Progress</h6>
                        <div class="row text-center g-2">
                            <div class="col-4">
                                <div class="p-2 rounded <?= in_array($issue['status'], ['Pending', 'In Progress', 'Resolved']) ? 'bg-primary text-white' : 'bg-white text-muted' ?> fw-semibold small shadow-sm">
                                    1. Reported (Pending)
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded <?= in_array($issue['status'], ['In Progress', 'Resolved']) ? 'bg-primary text-white' : 'bg-white text-muted' ?> fw-semibold small shadow-sm">
                                    2. In Progress
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded <?= ($issue['status'] === 'Resolved') ? 'bg-success text-white' : 'bg-white text-muted' ?> fw-semibold small shadow-sm">
                                    3. Resolved
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description Box -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-2 text-dark"><i class="bi bi-card-text me-2 text-primary"></i> Issue Description</h5>
                        <div class="p-3 bg-light rounded-3 border">
                            <p class="mb-0" style="white-space: pre-line;"><?= htmlspecialchars($issue['description']) ?></p>
                        </div>
                    </div>

                    <!-- Admin Response Box -->
                    <div class="mb-4">
                        <h5 class="fw-bold mb-2 text-dark"><i class="bi bi-reply-all-fill me-2 text-primary"></i> Administrator Response & Action Taken</h5>
                        <?php if (!empty($issue['admin_response'])): ?>
                            <div class="response-box-admin shadow-sm">
                                <div class="d-flex align-items-center gap-2 mb-2 text-success fw-bold">
                                    <i class="bi bi-shield-check fs-5"></i> Official Campus Facilities Team Response:
                                </div>
                                <p class="mb-2 text-dark" style="white-space: pre-line;"><?= htmlspecialchars($issue['admin_response']) ?></p>
                                <div class="text-muted small">
                                    <i class="bi bi-clock-history me-1"></i> Last updated: <?= date('M d, Y h:i A', strtotime($issue['updated_at'])) ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="pending-box-admin">
                                <div class="d-flex align-items-center gap-2 text-warning fw-bold mb-1">
                                    <i class="bi bi-hourglass-top"></i> Awaiting Inspection & Response
                                </div>
                                <p class="mb-0 text-muted small">
                                    Campus maintenance staff has received your complaint. You will see official feedback and resolution notes posted here once inspected.
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <a href="my_issues.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Back to My Issues
                        </a>
                        <a href="report_issue.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i> Report Another Issue
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
