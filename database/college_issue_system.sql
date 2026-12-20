-- ========================================================
-- Database Schema: college_issue_system
-- Project: College Issue Reporting & Tracking System (BCA Project)
-- Database Engine: MySQL / MariaDB (XAMPP phpMyAdmin)
-- ========================================================

-- Step 1: Create Database if it does not already exist
CREATE DATABASE IF NOT EXISTS `college_issue_system` 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `college_issue_system`;

-- Step 2: Table `users` (For Students)
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `course` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 3: Table `admins` (For System Administrators)
CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 4: Table `issues` (For Facility Complaints/Tickets)
CREATE TABLE IF NOT EXISTS `issues` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `issue_number` VARCHAR(30) NOT NULL UNIQUE,
    `category` VARCHAR(50) NOT NULL,
    `location` VARCHAR(150) NOT NULL,
    `description` TEXT NOT NULL,
    `status` VARCHAR(30) NOT NULL DEFAULT 'Pending',
    `admin_response` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_issues_user_id` (`user_id`),
    INDEX `idx_issues_status` (`status`),
    INDEX `idx_issues_category` (`category`),
    CONSTRAINT `fk_issues_user` 
        FOREIGN KEY (`user_id`) 
        REFERENCES `users` (`id`) 
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
