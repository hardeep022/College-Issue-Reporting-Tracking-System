# Project Overview: College Issue Reporting & Tracking System

> **BCA Capstone / Synopsis Project Documentation**

---

## 1. Project Objective

The primary objective of the **College Issue Reporting & Tracking System** is to provide an efficient, transparent, and centralized digital platform for college students to report infrastructure and facility issues (such as broken lab equipment, power cuts, classroom projector issues, Wi-Fi connectivity problems, water leaks, and cleanliness concerns), while enabling campus administrators to track, manage, and resolve these issues systematically.

---

## 2. Project Modules

```mermaid
graph TD
    System[College Issue Reporting & Tracking System]
    
    System --> M1[1. Student Authentication Module]
    System --> M2[2. Student Issue Reporting & Tracking Module]
    System --> M3[3. Admin Authentication & Authorization Module]
    System --> M4[4. Admin Issue Management & Filtering Module]
```

### Module 1: Student Authentication Module
* **Registration**: Allows new students to create an account by providing Full Name, College Email, Course/Department, and Password.
* **Login & Logout**: Authenticates students using email and password, initializes secure PHP sessions, and prevents session fixation.

### Module 2: Student Issue Reporting & Tracking Module
* **Report Issue Form**: Enables students to submit complaints by choosing from 8 predefined categories, specifying the exact location, and describing the issue.
* **Auto Ticket Generation**: Generates sequential formatted issue tracking IDs (e.g. `ISSUE-2026-001`).
* **My Reported Issues**: Displays all issues submitted by the logged-in student, sorted newest first, with live status badges (`Pending`, `In Progress`, `Resolved`).
* **Issue Details & Progress Tracker**: Provides a 3-step visual tracker and displays official administrator remarks.
* **Privacy Guard**: Restricts access so students can only view their own reported tickets.

### Module 3: Admin Authentication & Authorization Module
* **Admin Login & Logout**: Secure administrator login portal operating on separate session variables.
* **Admin Access Guard**: Reusable guard (`includes/admin_auth.php`) that stops unauthorized student or guest access to admin pages.
* **Setup / Password Tool**: Initial configuration script (`setup_admin.php`) with safety locks once initialized.

### Module 4: Admin Issue Management & Filtering Module
* **Campus Metrics Dashboard**: Displays real-time counts for Total, Pending, In Progress, and Resolved complaints.
* **Multi-Field Search & Filter**: Search by Issue Number or Student Name; filter by Category and Status; single-click filter reset.
* **Status & Response Updater**: Allows administrators to transition tickets from `Pending` &rarr; `In Progress` &rarr; `Resolved` and post official resolution remarks.

---

## 3. Functional Requirements

* **FR-01 (Student Account Creation)**: The system shall allow students to register with a valid college email, course, and minimum 6-character password.
* **FR-02 (Authentication)**: The system shall verify credentials against database password hashes using `password_verify()`.
* **FR-03 (Issue Submission)**: The system shall validate all form fields and save new complaints with an initial status of `'Pending'`.
* **FR-04 (Ticket Numbering)**: The system shall generate unique, sequential ticket identifiers formatted as `ISSUE-YYYY-NNN`.
* **FR-05 (Student Issue Listing)**: The system shall display only the issues belonging to the active logged-in student.
* **FR-06 (Admin Dashboard Overview)**: The system shall calculate and render summary counts across all campus complaints.
* **FR-07 (Admin Search and Filter)**: The system shall dynamically filter complaints based on keyword search, category, and status.
* **FR-08 (Status & Remark Updates)**: The system shall allow administrators to update the resolution status and write feedback notes for students.
* **FR-09 (Student Real-Time Sync)**: The system shall immediately reflect status changes and administrator remarks on student tracking pages.

---

## 4. Non-Functional Requirements

* **Security**:
  * All database operations must use PDO Prepared Statements to prevent SQL Injection.
  * Passwords must be hashed using bcrypt via `password_hash()`.
  * Dynamic HTML output must be escaped using `htmlspecialchars()` to prevent XSS.
  * Role separation must ensure students cannot access admin pages or other students' tickets.
* **Usability**:
  * Clean, intuitive user interface styled with Bootstrap 5 and custom CSS.
  * Informative success and error alert banners across all workflows.
* **Reliability & Availability**:
  * Graceful handling of invalid URL parameters and database exceptions without crashing or exposing raw stack traces.
* **Responsiveness**:
  * The layout must be responsive across mobile phones, tablets, and desktop computers.
* **Maintainability**:
  * Modular code structure with reusable headers, footers, database config, and session guards.

---

## 5. Hardware & Software Requirements

### Hardware Requirements
| Component | Minimum Specification | Recommended Specification |
| :--- | :--- | :--- |
| **Processor** | Intel Core i3 / AMD Ryzen 3 | Intel Core i5 / AMD Ryzen 5 or higher |
| **RAM** | 2 GB | 4 GB or higher |
| **Hard Disk Space** | 500 MB free space | 1 GB free space |
| **Display** | 1024 x 768 resolution | 1920 x 1080 resolution |

### Software Requirements
| Component | Specification |
| :--- | :--- |
| **Operating System** | Windows 10 / 11, macOS, or Linux |
| **Web Server** | Apache (via XAMPP) |
| **Server-side Language**| PHP 8.0 or newer |
| **Database Server** | MySQL 5.7+ / MariaDB 10.4+ |
| **Database Tool** | phpMyAdmin |
| **Web Browser** | Google Chrome, Microsoft Edge, Mozilla Firefox, or Safari |
| **Code Editor** | Visual Studio Code |
