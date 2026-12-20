<?php
/**
 * Database Connection File
 * Project: College Issue Reporting & Tracking System
 * 
 * This file establishes a secure connection to the MySQL database using PDO (PHP Data Objects).
 */

// Database configuration settings (Default XAMPP settings)
$host     = "localhost";
$db_name  = "college_issue_system";
$username = "root";
$password = ""; // In XAMPP, the default password for root is empty

try {
    // Data Source Name (DSN)
    $dsn = "mysql:host={$host};dbname={$db_name};charset=utf8mb4";

    // Create a new PDO database instance
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch records as associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false                  // Use real prepared statements
    ]);

    // Optional: echo "Database connection successful!"; // (keep commented out during normal use)
} catch (PDOException $e) {
    // If the connection fails, show a clean beginner-friendly message without leaking raw server paths
    die("Database Connection Error: Unable to connect to MySQL database. Please ensure Apache and MySQL are running in your XAMPP Control Panel.");
}
?>
