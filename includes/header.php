<?php
/**
 * Shared Header Component
 * Project: College Issue Reporting & Tracking System
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$is_in_admin = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false);
$base_url = $is_in_admin ? '../' : './';

$student_logged_in = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$student_name = $_SESSION['user_name'] ?? 'Student';

$admin_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
$admin_name = $_SESSION['admin_username'] ?? 'Admin';

// Check if local node_modules exist (for offline npm support), otherwise use CDN
$has_local_bootstrap = file_exists(__DIR__ . '/../node_modules/bootstrap/dist/css/bootstrap.min.css');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' - ' : '' ?>College Issue Reporting & Tracking System</title>
    
    <!-- Bootstrap 5 CSS (Local NPM with CDN Fallback) -->
    <?php if ($has_local_bootstrap): ?>
        <link rel="stylesheet" href="<?= $base_url ?>node_modules/bootstrap/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?= $base_url ?>node_modules/bootstrap-icons/font/bootstrap-icons.min.css">
    <?php else: ?>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <?php endif; ?>
    
    <!-- Custom Style System -->
    <link rel="stylesheet" href="<?= $base_url ?>css/style.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark <?= $is_in_admin ? 'navbar-admin' : 'navbar-custom' ?> sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $base_url ?><?= $is_in_admin ? 'admin/dashboard.php' : 'index.php' ?>">
            <i class="bi <?= $is_in_admin ? 'bi-shield-check text-warning' : 'bi-tools text-warning' ?> fs-4"></i>
            <span><?= $is_in_admin ? 'Campus Admin Portal' : 'Campus Issue Tracker' ?></span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center">
                <?php if ($is_in_admin): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'dashboard.php') ? 'active' : '' ?>" href="<?= $base_url ?>admin/dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base_url ?>admin/dashboard.php#issues-table">
                            <i class="bi bi-list-task me-1"></i> Issues List
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'index.php') ? 'active' : '' ?>" href="<?= $base_url ?>index.php">
                            <i class="bi bi-house me-1"></i> Home
                        </a>
                    </li>
                    <?php if ($student_logged_in): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'dashboard.php') ? 'active' : '' ?>" href="<?= $base_url ?>dashboard.php">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'report_issue.php') ? 'active' : '' ?>" href="<?= $base_url ?>report_issue.php">
                                <i class="bi bi-plus-circle me-1"></i> Report Issue
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) === 'my_issues.php') ? 'active' : '' ?>" href="<?= $base_url ?>my_issues.php">
                                <i class="bi bi-card-list me-1"></i> My Issues
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-2">
                <?php if ($is_in_admin && $admin_logged_in): ?>
                    <li class="nav-item text-light small d-none d-lg-block">
                        <i class="bi bi-person-badge me-1"></i> <?= htmlspecialchars($admin_name) ?>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-danger btn-sm px-3" href="<?= $base_url ?>admin/logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i> Admin Logout
                        </a>
                    </li>
                <?php elseif ($student_logged_in): ?>
                    <li class="nav-item text-light small me-2">
                        <i class="bi bi-person-circle me-1"></i> <strong><?= htmlspecialchars($student_name) ?></strong>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm px-3" href="<?= $base_url ?>logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-light btn-sm px-3 fw-semibold text-primary" href="<?= $base_url ?>login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Student Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-warning btn-sm px-3 fw-semibold text-dark" href="<?= $base_url ?>register.php">
                            Student Register
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm px-3" href="<?= $base_url ?>admin/login.php">
                            <i class="bi bi-shield-lock me-1"></i> Admin
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="main-content py-4">
