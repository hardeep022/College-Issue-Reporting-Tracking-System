<?php
/**
 * Admin Logout Page
 * Project: College Issue Reporting & Tracking System
 * 
 * Securely terminates the admin session and redirects to the admin login page.
 */

ob_start();
session_start();

// Build absolute URL to admin login
$protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host      = $_SERVER['HTTP_HOST'];
$admin_dir = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
$base_url  = $protocol . '://' . $host . $admin_dir . '/';

// Unset only admin session variables so student sessions are not impacted
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);

// If no student session is active, destroy the entire session
if (!isset($_SESSION['user_id'])) {
    $_SESSION = [];
    session_destroy();
    session_start();
}

// Set a clean flash message for the login page
$_SESSION['admin_flash_error'] = "You have been logged out of the Admin Portal successfully.";

// Redirect to admin login
ob_end_clean();
header("Location: " . $base_url . "login.php");
exit;

