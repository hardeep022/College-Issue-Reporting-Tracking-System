<?php
/**
 * Student Authentication & Authorization Guard
 * Project: College Issue Reporting & Tracking System
 * 
 * Protects student pages by verifying that a student session is active.
 * If not authenticated, immediately halts execution and redirects to the student login page.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if a student is currently authenticated
 */
function is_student_logged_in(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Require student authentication for protected pages
 */
function require_student_auth(): void {
    if (!is_student_logged_in()) {
        $_SESSION['flash_error'] = "Please log in with your student account to access this page.";
        header("Location: login.php");
        exit;
    }
}

// Automatically enforce student authorization check
require_student_auth();
