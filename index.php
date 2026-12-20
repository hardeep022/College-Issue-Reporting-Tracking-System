<?php
/**
 * Homepage - College Issue Reporting & Tracking System
 */

$page_title = "Home";
require_once __DIR__ . '/includes/header.php';
?>

<div class="container my-4">
    <!-- Hero Section -->
    <div class="hero-wrapper text-center mb-5">
        <div class="py-3 px-2">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3 fw-semibold shadow-sm">
                <i class="bi bi-shield-check me-1"></i> Official Campus Maintenance Portal
            </span>
            <h1 class="display-5 fw-bold mb-3">College Issue Reporting & Tracking System</h1>
            <p class="lead mb-4 mx-auto text-light opacity-90" style="max-width: 720px;">
                A simple, transparent system for reporting, tracking, and resolving problems in college facilities including computer labs, classrooms, electricity, internet, and cleanliness.
            </p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <?php if ($student_logged_in): ?>
                    <a href="dashboard.php" class="btn btn-warning btn-lg px-4 fw-semibold shadow">
                        <i class="bi bi-speedometer2 me-2"></i> Go to Student Dashboard
                    </a>
                    <a href="report_issue.php" class="btn btn-light btn-lg px-4 fw-semibold shadow">
                        <i class="bi bi-plus-circle me-2"></i> Report an Issue
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-warning btn-lg px-4 fw-semibold shadow">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Student Login
                    </a>
                    <a href="register.php" class="btn btn-light btn-lg px-4 fw-semibold shadow">
                        <i class="bi bi-person-plus me-2"></i> Student Registration
                    </a>
                    <a href="admin/login.php" class="btn btn-outline-light btn-lg px-4 fw-semibold">
                        <i class="bi bi-shield-lock me-2"></i> Admin Login
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Feature Pillars -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card app-card app-card-interactive h-100 p-4 text-center">
                <div class="fs-1 text-primary mb-3">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <h4 class="fw-bold mb-2">1. Report Issues</h4>
                <p class="text-muted">
                    Submit campus facility problems across IT labs, classrooms, electricity, water, furniture, and Wi-Fi in seconds.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card app-card app-card-interactive h-100 p-4 text-center">
                <div class="fs-1 text-warning mb-3">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <h4 class="fw-bold mb-2">2. Track Progress</h4>
                <p class="text-muted">
                    Monitor real-time status transitions from <strong>Pending</strong> to <strong>In Progress</strong> and <strong>Resolved</strong>.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card app-card app-card-interactive h-100 p-4 text-center">
                <div class="fs-1 text-success mb-3">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <h4 class="fw-bold mb-2">3. Admin Response</h4>
                <p class="text-muted">
                    Receive verified administrative remarks, inspection updates, and resolution notes directly on your portal.
                </p>
            </div>
        </div>
    </div>

    <!-- Supported Categories Overview -->
    <div class="card app-card p-4">
        <h4 class="fw-bold mb-4 text-center"><i class="bi bi-tags-fill me-2 text-primary"></i> Supported Issue Categories</h4>
        <div class="row row-cols-2 row-cols-md-4 g-3 text-center">
            <div class="col">
                <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-laptop fs-2 text-primary mb-2"></i>
                    <span class="fw-semibold small">Computer / IT</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-lightning-charge-fill fs-2 text-warning mb-2"></i>
                    <span class="fw-semibold small">Electricity</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-easel-fill fs-2 text-info mb-2"></i>
                    <span class="fw-semibold small">Classroom</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-layout-text-window-reverse fs-2 text-secondary mb-2"></i>
                    <span class="fw-semibold small">Furniture</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-droplet-fill fs-2 text-primary mb-2"></i>
                    <span class="fw-semibold small">Water</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-wifi fs-2 text-danger mb-2"></i>
                    <span class="fw-semibold small">Wi-Fi / Internet</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-trash3-fill fs-2 text-success mb-2"></i>
                    <span class="fw-semibold small">Cleanliness</span>
                </div>
            </div>
            <div class="col">
                <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-question-circle-fill fs-2 text-dark mb-2"></i>
                    <span class="fw-semibold small">Other</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
