<?php
/**
 * Admin Authentication & Authorization Guard
 * Project: College Issue Reporting & Tracking System
 * 
 * Protects all administrative pages by verifying that an admin session is active.
 * If not authenticated, it immediately stops execution and redirects to the admin login page.
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if an admin is currently authenticated
 */
function is_admin_logged_in(): bool {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true && !empty($_SESSION['admin_id']);
}

/**
 * Require admin authentication for protected pages
 */
function require_admin_auth(): void {
    if (!is_admin_logged_in()) {
        $_SESSION['admin_flash_error'] = "Please log in with admin credentials to access this area.";
        header("Location: login.php");
        exit;
    }
}

// Automatically enforce protection when this file is included on an admin page
require_admin_auth();
