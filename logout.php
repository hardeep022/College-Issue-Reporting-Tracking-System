<?php
/**
 * Student Logout
 * Project: College Issue Reporting & Tracking System
 */

session_start();

// Unset student session variables
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);
unset($_SESSION['user_course']);

// If no admin session is active, destroy session
if (!isset($_SESSION['admin_id'])) {
    $_SESSION = [];
    session_destroy();
}

header("Location: index.php");
exit;
