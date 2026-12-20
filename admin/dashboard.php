<?php
/**
 * Admin Dashboard Page with Search & Filtering
 * Project: College Issue Reporting & Tracking System
 */

require_once __DIR__ . '/../config/database.php';
// Protect page: only authenticated admins can access
require_once __DIR__ . '/../includes/admin_auth.php';

$admin_username = $_SESSION['admin_username'] ?? 'Admin';

$allowed_categories = [
    'Computer / IT',
    'Electricity',
    'Classroom',
    'Furniture',
    'Water',
    'Wi-Fi / Internet',
    'Cleanliness',
    'Other'
];

$allowed_statuses = ['Pending', 'In Progress', 'Resolved'];

// Read GET parameters
$search_query    = trim($_GET['search'] ?? '');
$filter_category = trim($_GET['category'] ?? '');
$filter_status   = trim($_GET['status'] ?? '');

$has_active_filters = (!empty($search_query) || !empty($filter_category) || !empty($filter_status));

// Overall Counts
$stats = [
    'total'       => 0,
    'pending'     => 0,
    'in_progress' => 0,
    'resolved'    => 0,
];

try {
    $stats['total']       = (int) $pdo->query("SELECT COUNT(*) FROM issues")->fetchColumn();
    $stats['pending']     = (int) $pdo->query("SELECT COUNT(*) FROM issues WHERE status = 'Pending'")->fetchColumn();
    $stats['in_progress'] = (int) $pdo->query("SELECT COUNT(*) FROM issues WHERE status = 'In Progress'")->fetchColumn();
    $stats['resolved']    = (int) $pdo->query("SELECT COUNT(*) FROM issues WHERE status = 'Resolved'")->fetchColumn();

    // SQL JOIN with dynamic search & filtering
    $sql = "
        SELECT 
            issues.id,
            issues.issue_number,
            issues.category,
            issues.location,
            issues.description,
            issues.status,
            issues.created_at,
            users.name AS student_name,
            users.course AS student_course,
            users.email AS student_email
        FROM issues
        JOIN users ON issues.user_id = users.id
        WHERE 1=1
    ";

    $params = [];

    if (!empty($search_query)) {
        $sql .= " AND (issues.issue_number LIKE ? OR users.name LIKE ?)";
        $searchTerm = "%{$search_query}%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    if (!empty($filter_category) && in_array($filter_category, $allowed_categories)) {
        $sql .= " AND issues.category = ?";
        $params[] = $filter_category;
    }

    if (!empty($filter_status) && in_array($filter_status, $allowed_statuses)) {
        $sql .= " AND issues.status = ?";
        $params[] = $filter_status;
    }

    $sql .= " ORDER BY issues.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $issues = $stmt->fetchAll();

} catch (PDOException $e) {
    die("Database Error fetching dashboard data: " . $e->getMessage());
}

$page_title = "Admin Dashboard";
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container my-4">
    <!-- Header Banner -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Campus Facility Management</h2>
            <p class="text-muted mb-0">
                Logged in as: <strong><?= htmlspecialchars($admin_username) ?></strong> | Overview of all student-reported issues.
            </p>
        </div>
        <div>
            <span class="badge bg-secondary-subtle text-dark border px-3 py-2 fw-semibold">
                <i class="bi bi-calendar3 me-1"></i> <?= date('l, M d, Y') ?>
            </span>
        </div>
    </div>

    <!-- 4 Stats Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="stat-box stat-total h-100">
                <div>
                    <div class="stat-label">Total Issues</div>
                    <div class="stat-number text-primary"><?= $stats['total'] ?></div>
                </div>
                <div class="stat-icon text-primary"><i class="bi bi-folder2-open"></i></div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-box stat-pending h-100">
                <div>
                    <div class="stat-label">Pending Action</div>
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
                <div class="stat-icon text-info"><i class="bi bi-tools"></i></div>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="stat-box stat-resolved h-100">
                <div>
                    <div class="stat-label">Resolved</div>
                    <div class="stat-number text-success"><?= $stats['resolved'] ?></div>
                </div>
                <div class="stat-icon text-success"><i class="bi bi-patch-check-fill"></i></div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar Card -->
    <div class="card app-card p-3 mb-4">
        <form action="dashboard.php" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Search Issue # or Student Name..." value="<?= htmlspecialchars($search_query) ?>">
                </div>
            </div>

            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">-- All Categories --</option>
                    <?php foreach ($allowed_categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat) ?>" <?= ($filter_category === $cat) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- All Statuses --</option>
                    <?php foreach ($allowed_statuses as $st): ?>
                        <option value="<?= htmlspecialchars($st) ?>" <?= ($filter_status === $st) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($st) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 fw-semibold">Filter</button>
                <?php if ($has_active_filters): ?>
                    <a href="dashboard.php" class="btn btn-outline-secondary" title="Reset Filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Issues Table Card -->
    <div class="card app-card p-4" id="issues-table">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-list-task me-2 text-primary"></i> Reported Campus Facility Issues</h5>
            <span class="text-muted small">
                <?php if ($has_active_filters): ?>
                    Showing <strong><?= count($issues) ?></strong> of <?= $stats['total'] ?> tickets
                <?php else: ?>
                    Total: <strong><?= count($issues) ?></strong> records
                <?php endif; ?>
            </span>
        </div>

        <?php if (empty($issues)): ?>
            <div class="text-center py-5">
                <i class="bi bi-search fs-1 text-muted d-block mb-2"></i>
                <h5 class="text-muted fw-semibold">No matching issues found</h5>
                <p class="text-secondary small mb-3">No campus complaints match your current search/filter settings.</p>
                <?php if ($has_active_filters): ?>
                    <a href="dashboard.php" class="btn btn-outline-primary btn-sm">Clear All Filters</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Issue #</th>
                            <th>Student Details</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Date Reported</th>
                            <th>Status</th>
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
                                    <div class="fw-semibold text-dark"><?= htmlspecialchars($issue['student_name']) ?></div>
                                    <div class="text-muted small"><?= htmlspecialchars($issue['student_course']) ?> • <?= htmlspecialchars($issue['student_email']) ?></div>
                                </td>
                                <td>
                                    <span class="badge-category"><?= htmlspecialchars($issue['category']) ?></span>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($issue['location']) ?></td>
                                <td class="text-muted small" style="white-space: nowrap;">
                                    <?= date('M d, Y', strtotime($issue['created_at'])) ?>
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
                                    <a href="issue_details.php?id=<?= urlencode($issue['id']) ?>" class="btn btn-sm btn-primary fw-semibold">
                                        <i class="bi bi-pencil-square me-1"></i> Manage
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

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
