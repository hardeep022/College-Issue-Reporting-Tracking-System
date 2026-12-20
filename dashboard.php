<?php
/**
 * Student Dashboard
 * Project: College Issue Reporting & Tracking System
 */

require_once __DIR__ . '/config/database.php';
// Enforce student authentication
require_once __DIR__ . '/includes/student_auth.php';

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Student';
$user_course = $_SESSION['user_course'] ?? '';

$stats = [
    'total'       => 0,
    'pending'     => 0,
    'in_progress' => 0,
    'resolved'    => 0,
];

try {
    // 1. Total Issues
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM issues WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $stats['total'] = (int) $stmt->fetchColumn();

    // 2. Pending
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM issues WHERE user_id = ? AND status = 'Pending'");
    $stmt->execute([$user_id]);
    $stats['pending'] = (int) $stmt->fetchColumn();

    // 3. In Progress
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM issues WHERE user_id = ? AND status = 'In Progress'");
    $stmt->execute([$user_id]);
    $stats['in_progress'] = (int) $stmt->fetchColumn();

    // 4. Resolved
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM issues WHERE user_id = ? AND status = 'Resolved'");
    $stmt->execute([$user_id]);
    $stats['resolved'] = (int) $stmt->fetchColumn();

    // Recent 5 issues
    $recentStmt = $pdo->prepare("
        SELECT id, issue_number, category, location, status, admin_response, created_at 
        FROM issues 
        WHERE user_id = ? 
        ORDER BY created_at DESC 
        LIMIT 5
    ");
    $recentStmt->execute([$user_id]);
    $recent_issues = $recentStmt->fetchAll();

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

$page_title = "Student Dashboard";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container my-4">
    <!-- Welcome Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Student Dashboard</h2>
            <p class="text-muted mb-0">
                Welcome back, <strong><?= htmlspecialchars($user_name) ?></strong> (<?= htmlspecialchars($user_course) ?>).
            </p>
        </div>
        <div>
            <a href="report_issue.php" class="btn btn-primary fw-semibold shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Report New Issue
            </a>
        </div>
    </div>

    <!-- 4 Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="stat-box stat-total h-100">
                <div>
                    <div class="stat-label">Total Reported</div>
                    <div class="stat-number"><?= $stats['total'] ?></div>
                </div>
                <div class="stat-icon text-primary"><i class="bi bi-folder2-open"></i></div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-box stat-pending h-100">
                <div>
                    <div class="stat-label">Pending</div>
                    <div class="stat-number text-warning"><?= $stats['pending'] ?></div>
                </div>
                <div class="stat-icon text-warning"><i class="bi bi-hourglass-split"></i></div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-box stat-inprogress h-100">
                <div>
                    <div class="stat-label">In Progress</div>
                    <div class="stat-number text-info"><?= $stats['in_progress'] ?></div>
                </div>
                <div class="stat-icon text-info"><i class="bi bi-gear-wide-connected"></i></div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-box stat-resolved h-100">
                <div>
                    <div class="stat-label">Resolved</div>
                    <div class="stat-number text-success"><?= $stats['resolved'] ?></div>
                </div>
                <div class="stat-icon text-success"><i class="bi bi-check2-circle"></i></div>
            </div>
        </div>
    </div>

    <!-- Recent Issues Table Card -->
    <div class="card app-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i> Recent Reported Issues</h5>
            <a href="my_issues.php" class="btn btn-sm btn-outline-primary">View All Issues &rarr;</a>
        </div>

        <?php if (empty($recent_issues)): ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                <h5 class="text-muted fw-semibold">No issues reported yet</h5>
                <p class="text-secondary small mb-3">Have you spotted a facility problem? Submit a report now.</p>
                <a href="report_issue.php" class="btn btn-primary btn-sm">Report Your First Issue</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Issue #</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Admin Response</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_issues as $issue): ?>
                            <tr>
                                <td>
                                    <strong class="text-primary"><?= htmlspecialchars($issue['issue_number']) ?></strong>
                                </td>
                                <td>
                                    <span class="badge-category"><?= htmlspecialchars($issue['category']) ?></span>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($issue['location']) ?></td>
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
                                        <span class="badge bg-success-subtle text-success border border-success"><i class="bi bi-chat-dots-fill me-1"></i> Responded</span>
                                    <?php else: ?>
                                        <span class="text-muted small">Awaiting</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= date('M d, Y', strtotime($issue['created_at'])) ?></td>
                                <td>
                                    <a href="issue_details.php?id=<?= urlencode($issue['id']) ?>" class="btn btn-sm btn-outline-primary">
                                        Details &rarr;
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
