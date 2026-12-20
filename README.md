# College Issue Reporting & Tracking System

> **BCA Final Year Capstone Web Application Project**  
> Built with **PHP 8+**, **MySQL**, **HTML5**, **CSS3**, **Vanilla JavaScript**, and **Bootstrap 5 (CDN)** on **XAMPP**.

---

## 1. Project Title
**College Issue Reporting & Tracking System**

---

## 2. Project Description
The **College Issue Reporting & Tracking System** is a centralized, web-based campus facility management portal. It bridges the communication gap between college students and campus administrators. Students can easily report facility maintenance issues (such as broken computers in IT labs, projector failures in classrooms, power issues, Wi-Fi connectivity problems, water leaks, or cleanliness concerns) and monitor the resolution progress in real time. Administrators have access to a dedicated dashboard to inspect complaints, update their live status, and provide official feedback.

---

## 3. Problem Statement
In many colleges and universities, facility complaints are reported through physical logbooks, informal verbal requests to lab assistants, or emails. This manual process causes several problems:
* **No Accountability**: Complaints often get lost or forgotten.
* **Lack of Transparency**: Students have no way of knowing whether their issue has been inspected or when it will be fixed.
* **No Central Tracking**: Administrators cannot easily see how many problems are pending or identify recurring equipment issues across departments.

This project solves these challenges by providing an organized, digital issue-tracking platform.

---

## 4. Objectives
* Provide students with an easy-to-use digital form to report campus facility problems.
* Automatically assign unique, sequential ticket tracking numbers (e.g. `ISSUE-2026-001`).
* Provide a real-time status tracker for students (`Pending` &rarr; `In Progress` &rarr; `Resolved`).
* Allow campus administrators to view, search, filter, and manage all student complaints from a central panel.
* Enable two-way communication by allowing administrators to post official resolution remarks.
* Maintain complete privacy and data security so students can only view their own reported tickets.

---

## 5. Features

### Student Features
* **User Registration & Login**: Secure account creation with course/program details and encrypted passwords.
* **Student Dashboard**: Real-time counter cards showing Total Reported, Pending, In Progress, and Resolved issues.
* **Report Facility Issue**: Form supporting 8 campus categories, exact room/block locations, and detailed descriptions.
* **Automatic Ticket ID Generation**: Generates structured issue numbers (e.g. `ISSUE-2026-001`, `ISSUE-2026-002`).
* **My Reported Issues**: Interactive table showing all issues submitted by the logged-in student.
* **Issue Status Tracking**: 3-step visual tracker showing the current stage of resolution.
* **View Admin Response**: Read official administrative remarks and action taken.

### Administrator Features
* **Secure Admin Login**: Dedicated authentication portal with separate session protection.
* **Admin Dashboard Overview**: Campus-wide statistics showing total, pending, in-progress, and resolved complaints.
* **Search Issues**: Instant search by **Issue Number** or **Student Name**.
* **Filter Issues**: Filter tickets by **Category** (e.g. *Computer / IT*) and **Status** (e.g. *Pending*).
* **Reset Filters**: One-click filter reset to return to the full list.
* **Manage & Update Status**: Change status (`Pending` &rarr; `In Progress` &rarr; `Resolved`) and write official feedback notes.
* **Setup / Reset Tool**: Built-in script (`setup_admin.php`) to safely initialize the administrator account.

---

## 6. User Roles

```mermaid
graph TD
    Visitor([Portal Visitor]) -->|Register / Sign In| Student[Student Portal]
    Visitor -->|Admin Sign In| Admin[Admin Portal]

    subgraph Student_Actions
        Student --> S1[Report Facility Issue]
        Student --> S2[View My Reported Issues]
        Student --> S3[Track Live Status & Admin Remarks]
    end

    subgraph Admin_Actions
        Admin --> A1[View All Campus Issues]
        Admin --> A2[Search by Ticket # / Student Name]
        Admin --> A3[Filter by Category & Status]
        Admin --> A4[Update Status: Pending / In Progress / Resolved]
        Admin --> A5[Provide Official Resolution Remarks]
    end
```

---

## 7. Technology Used

* **Frontend**:
  * **HTML5**: Semantic document structure.
  * **CSS3**: Custom modern styling with cards, badges, and responsive layouts.
  * **Bootstrap 5.3 (via CDN)**: Responsive grid, utility classes, and components.
  * **Bootstrap Icons (via CDN)**: Clean iconography.
  * **Vanilla JavaScript**: Form validations and client-side password matching.
* **Backend**:
  * **PHP 8+**: Core server-side scripting and session management.
  * **PDO (PHP Data Objects)**: Secure database communication with prepared statements.
* **Database**:
  * **MySQL / MariaDB**: Relational database storage with InnoDB engine and UTF-8 charset.
* **Local Development Environment**:
  * **XAMPP**: Apache Web Server and MySQL Database.
  * **phpMyAdmin**: Web-based database management interface.
  * **VS Code**: Code editor.

---

## 8. System Requirements

### Hardware Requirements
* **Processor**: Intel Core i3 or equivalent (or higher).
* **RAM**: Minimum 2 GB (4 GB recommended).
* **Storage**: Minimum 500 MB free hard drive space.

### Software Requirements
* **Operating System**: Windows 10 / 11, macOS, or Linux.
* **Web Server**: Apache (via XAMPP).
* **PHP Version**: PHP 8.0 or newer.
* **Database**: MySQL 5.7+ or MariaDB 10.4+.
* **Web Browser**: Google Chrome, Microsoft Edge, Mozilla Firefox, or Safari.

---

## 9. Installation Requirements
* **XAMPP** installed on your computer (includes Apache, MySQL, and PHP).
* Any modern web browser.

---

## 10. XAMPP Setup

1. Download and install XAMPP from [apachefriends.org](https://www.apachefriends.org).
2. Open the **XAMPP Control Panel**.
3. Click **Start** next to **Apache**.
4. Click **Start** next to **MySQL**.
5. Ensure both modules turn green (Apache on Port 80/443 and MySQL on Port 3306).

---

## 11. Project Folder Structure

```text
college_issue_system/
│
├── index.php                      # Public homepage with category overview
├── login.php                      # Student login page
├── register.php                   # Student registration page
├── logout.php                     # Student logout handler
├── dashboard.php                  # Student dashboard with metric cards & recent tickets
├── report_issue.php               # Issue submission form
├── my_issues.php                  # List of student's reported issues
├── issue_details.php              # Detailed issue view with 3-step progress tracker
├── setup_admin.php                # Tool to create/reset the admin account securely
│
├── admin/
│   ├── login.php                  # Admin login page
│   ├── dashboard.php              # Admin dashboard with stats & search/filter
│   ├── issue_details.php          # Admin status update & feedback response form
│   └── logout.php                 # Admin logout handler
│
├── config/
│   └── database.php               # PDO database connection & error handling
│
├── includes/
│   ├── header.php                 # Unified Bootstrap 5 CDN header and navigation bar
│   ├── footer.php                 # Unified footer & Bootstrap JS bundle scripts
│   ├── student_auth.php           # Student session authorization guard
│   └── admin_auth.php             # Admin session authorization guard
│
├── css/
│   └── style.css                  # Custom styling, status badges & responsive layout
│
├── js/
│   └── script.js                  # Client-side form helpers & validations
│
└── database/
    └── college_issue_system.sql   # SQL database and table creation script
```

---

## 12. Database Setup

1. Open your web browser and go to: `http://localhost/phpmyadmin`
2. Click on the **SQL** tab in phpMyAdmin.
3. Open the file [`database/college_issue_system.sql`](file:///c:/Users/harde/Desktop/Projects/College%20Issue%20Reporting%20&%20Tracking%20System/database/college_issue_system.sql), copy all its contents, paste them into the SQL text box, and click **Go**.
4. phpMyAdmin will create:
   * Database: **`college_issue_system`**
   * Tables: **`users`**, **`admins`**, and **`issues`** with all foreign keys and constraints.

---

## 13. How to Configure `database.php`

The database configuration file is located at **`config/database.php`**:

```php
$host     = "localhost";
$db_name  = "college_issue_system";
$username = "root";
$password = ""; // Default password in XAMPP is empty
```

* If your MySQL server uses a password or a different port, update `$password` or `$host` accordingly.

---

## 14. How to Run the Project

1. Copy the project folder into your XAMPP `htdocs` directory:
   ```text
   C:\xampp\htdocs\college_issue_system
   ```
2. Start **Apache** and **MySQL** in XAMPP.
3. Open your browser and navigate to:
   ```text
   http://localhost/college_issue_system/
   ```
4. Initialize the admin account:
   * Visit: `http://localhost/college_issue_system/setup_admin.php` and click **Save Admin Account** (Default: `admin` / `Admin@123`).

---

## 15. Student Workflow

1. **Register**: Go to `register.php`, enter Full Name, College Email, Course, and Password.
2. **Login**: Go to `login.php` with your registered email and password.
3. **Dashboard**: View summary counts of your submitted issues.
4. **Report Issue**: Click **Report New Issue**, select Category, enter Location (e.g. *Lab 2*), type Description, and submit.
5. **Track Status**: Go to **My Issues** and click **View Details** to monitor the 3-step progress bar and read administrator remarks.
6. **Logout**: Click **Logout** when finished.

---

## 16. Admin Workflow

1. **Login**: Go to `admin/login.php` with username `admin` and password `Admin@123`.
2. **Dashboard**: View campus-wide metrics (Total, Pending, In Progress, Resolved).
3. **Search / Filter**: Use the filter bar to search by Issue Number / Student Name, or filter by Category and Status.
4. **Manage Issue**: Click **Manage &rarr;** on any issue.
5. **Update Status & Response**: Select the new status (`In Progress` or `Resolved`), write official action remarks, and click **Save & Update Issue**.
6. **Logout**: Click **Admin Logout** to securely exit.

---

## 17. Database Tables

```mermaid
erDiagram
    users ||--o{ issues : "submits (user_id)"
    users {
        int id PK
        string name
        string email UK
        string password
        string course
        timestamp created_at
    }
    admins {
        int id PK
        string username UK
        string password
    }
    issues {
        int id PK
        int user_id FK
        string issue_number UK
        string category
        string location
        text description
        string status
        text admin_response
        timestamp created_at
        timestamp updated_at
    }
```

### Table 1: `users` (Students)
| Field | Type | Attributes | Description |
| :--- | :--- | :--- | :--- |
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique student ID |
| `name` | VARCHAR(100) | NOT NULL | Student's full name |
| `email` | VARCHAR(100) | NOT NULL, UNIQUE | College email address |
| `password` | VARCHAR(255) | NOT NULL | Encrypted password hash |
| `course` | VARCHAR(50) | NOT NULL | Department / Program (e.g. BCA) |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Registration timestamp |

### Table 2: `admins` (Administrators)
| Field | Type | Attributes | Description |
| :--- | :--- | :--- | :--- |
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Unique admin ID |
| `username` | VARCHAR(50) | NOT NULL, UNIQUE | Admin username |
| `password` | VARCHAR(255) | NOT NULL | Encrypted password hash |

### Table 3: `issues` (Facility Tickets)
| Field | Type | Attributes | Description |
| :--- | :--- | :--- | :--- |
| `id` | INT | PRIMARY KEY, AUTO_INCREMENT | Internal issue ID |
| `user_id` | INT | FOREIGN KEY (users.id) | Linked student ID |
| `issue_number` | VARCHAR(30) | NOT NULL, UNIQUE | Formatted ticket (e.g. `ISSUE-2026-001`) |
| `category` | VARCHAR(50) | NOT NULL | Facility category |
| `location` | VARCHAR(150) | NOT NULL | Specific room / lab location |
| `description` | TEXT | NOT NULL | Detailed problem description |
| `status` | VARCHAR(30) | DEFAULT 'Pending' | Live status (`Pending`, `In Progress`, `Resolved`) |
| `admin_response` | TEXT | NULL | Official administrator remarks |
| `created_at` | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Submission timestamp |
| `updated_at` | TIMESTAMP | ON UPDATE CURRENT_TIMESTAMP | Last modified timestamp |

---

## 18. Security Features

* **SQL Injection Prevention**: 100% of database queries use PDO Prepared Statements with parameterized queries (`$stmt->execute([$param])`).
* **Password Hashing**: Stored using PHP's native `password_hash($password, PASSWORD_DEFAULT)` with bcrypt algorithm and automatic salting.
* **Password Verification**: Validated using `password_verify($password, $hash)`.
* **Session Fixation Defense**: `session_regenerate_id(true)` is called upon login to issue a fresh session identifier.
* **Cross-Site Scripting (XSS) Prevention**: Dynamic outputs rendered in HTML are escaped using `htmlspecialchars($data, ENT_QUOTES, 'UTF-8')`.
* **URL ID Authorization Guard**: In `issue_details.php`, tickets are queried with `WHERE id = ? AND user_id = ?` so students cannot view another student's complaints by altering the URL.
* **Role Separation**: Admin routes are protected by `includes/admin_auth.php`, and student routes are protected by `includes/student_auth.php`.
* **Admin Setup Lock**: `setup_admin.php` is locked once an admin account is created, preventing unauthorized password resets.

---

## 19. Testing

The application has been verified across the following test cases:
* **Student Registration**: Valid registrations, duplicate email detection, and password mismatch checks.
* **Authentication**: Login with valid and invalid credentials, and session persistence across pages.
* **Authorization**: Blocked unauthorized direct URL visits to `dashboard.php`, `report_issue.php`, and `admin/dashboard.php`.
* **Cross-User Privacy**: Accessing another student's ticket ID displays an *"Access Restricted"* card.
* **Search & Filter**: Keyword search by Issue Number / Student Name and dropdown filtering by Category and Status.
* **Status Updates**: Admin updates from `Pending` to `In Progress` or `Resolved` reflect in real-time on student pages.
* **Edge Cases**: Non-numeric IDs (`?id=abc`), non-existent IDs (`?id=99999`), and empty form submissions are handled gracefully.

---

## 20. Future Enhancements

* **Email / SMS Alerts**: Automated email notifications to students when an issue status is updated.
* **Image Attachment Uploads**: Allowing students to upload photos of broken equipment or facilities.
* **Department Routing**: Automatically assigning tickets to specific maintenance staff (e.g. Electrician, IT Technician).
* **Export Reports**: Exporting monthly issue reports to PDF or Excel.

---

## 21. Limitations

* **Notification Scope**: Status updates are tracked inside the web dashboard rather than via external SMTP email servers.
* **Attachments**: Issues use structured text descriptions rather than file uploads to keep local storage lightweight.
* **Single Admin Role**: Supports administrative users with full portal management privileges.

---

## 22. Conclusion

The **College Issue Reporting & Tracking System** provides a practical, reliable, and secure web solution for college campus facility management. Developed using clean **PHP 8**, **MySQL**, and **Bootstrap 5**, it successfully demonstrates core BCA concepts including relational database design, secure session authentication, prepared SQL statements, role-based authorization, and responsive web design.
