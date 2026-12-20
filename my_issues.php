<?php
/**
 * My Issues Page
 * Project: College Issue Reporting & Tracking System
 */

require_once __DIR__ . '/config/database.php';
// Enforce student authentication
require_once __DIR__ . '/includes/student_auth.php';

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Student';

// Fetch only this student's issues, newest first
try {
    $stmt = $pdo->prepare("
        SELECT id, issue_number, category, location, description, status, admin_response, created_at, updated_at 
        FROM issues 
        WHERE user_id = ? 
        ORDER BY created_at DESC
    ");
    $stmt->execute([$user_id]);
    $issues = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

$page_title = "My Reported Issues";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container my-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">My Reported Issues</h2>
            <p class="text-muted mb-0">Track real-time status and administrative responses for all your submitted complaints.</p>
        </div>
        <div>
            <a href="report_issue.php" class="btn btn-primary fw-semibold shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Report New Issue
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card app-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-muted small fw-semibold">Total Reported: <strong><?= count($issues) ?></strong> tickets</span>
        </div>

        <?php if (empty($issues)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                <h5 class="text-muted fw-semibold">No issues reported yet</h5>
                <p class="text-secondary small mb-3">You haven't reported any facility problems yet.</p>
                <a href="report_issue.php" class="btn btn-primary btn-sm">Report Your First Issue</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Ticket #</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Date Reported</th>
                            <th>Status</th>
                            <th>Admin Reply</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($issues as $issue): ?>
                            <tr>
                                <td>
                                    <strong class="text-primary"><?= htmlspecialchars($issue['issue_number']) ?></strong>
                                </td>
                                <td>
                                    <span class="badge-category"><?= htmlspecialchars($issue['category']) ?></span>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($issue['location']) ?></td>
                                <td class="text-muted small" style="white-space: nowrap;">
                                    <?= date('M d, Y h:i A', strtotime($issue['created_at'])) ?>
                                </td>
                                <td>
                                    <?php if ($issue['status'] === 'Pending'): ?>
                                        <span class="badge-status badge-pending"><i class="bi bi-hourglass-split"></i> Pending</span>
                                    <?php elseif ($issue['status'] === 'In Progress'): ?>
                                        <span class="badge-status badge-in-progress"><i class="bi bi-arrow-repeat"></i> In Progress</span>
                                    <?php elseif ($issue['status'] === 'Resolved'): ?>
                                        <span class="badge-status badge-resolved"><i class="bi bi-check-circle-fill"></i> Resolved</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-pending"><?= htmlspecialchars($issue['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($issue['admin_response'])): ?>
                                        <span class="badge bg-success-subtle text-success border border-success"><i class="bi bi-check-circle-fill me-1"></i> Responded</span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">Awaiting</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="issue_details.php?id=<?= urlencode($issue['id']) ?>" class="btn btn-sm btn-outline-primary fw-semibold">
                                        <i class="bi bi-eye me-1"></i> View Details
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
