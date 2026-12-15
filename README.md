# Job Portal & Recruitment System

A role-based job portal and recruitment management system built with PHP
and MySQL. The project supports four user roles: **Admin, Recruiter, Job
Seeker, and HR Manager**.

## Table of Contents

-   [Project Overview](#project-overview)
-   [Technology Used](#technology-used)
-   [Features](#features)
-   [Project Structure](#project-structure)
-   [Database](#database)
-   [Installation with XAMPP](#installation-with-xampp)
-   [Default Admin Setup](#default-admin-setup)
-   [Run the Project](#run-the-project)
-   [Tests](#tests)
-   [Security and Important Notes](#security-and-important-notes)

## Project Overview

The system connects job seekers with recruiters and provides tools to
manage the recruitment process. Users access features according to their
assigned role. Recruiters manage company information and job posts, job
seekers browse jobs and submit applications, HR Managers manage
interviews and candidate decisions, and Admins manage users and the
overall portal.

## Technology Used

-   **Frontend:** HTML5, CSS3, JavaScript
-   **Backend:** PHP
-   **Database:** MySQL
-   **Database connection:** MySQLi
-   **Session management:** PHP Sessions and Cookies
-   **Local development environment:** XAMPP
-   **Architecture:** Model-View-Controller (MVC), organized by activity
    and user role

No PHP framework or JavaScript framework is required.

## Features

### 1. Authentication and Account

-   User registration and login.
-   Password hashing for stored passwords.
-   Role-based access for Admin, Recruiter, Job Seeker, and HR Manager.
-   PHP session-based login state.
-   Remember Me option using a cookie and a hashed database token.
-   Logout.
-   Profile information update.
-   Profile photo upload.
-   Change password while logged in.
-   Account deletion from the profile page.
-   Public password reset is disabled; users must contact the system
    administrator if they cannot access their account.

### 2. Admin

-   Admin dashboard with portal summary information.
-   View and manage user accounts.
-   Create and edit user accounts.
-   Assign user roles: Admin, Recruiter, Job Seeker, or HR Manager.
-   Activate and deactivate user accounts.
-   Delete user accounts.
-   Set a user's password through User Management.
-   Protection against deactivating or changing the role of the
    currently logged-in Admin.
-   Protection to ensure that at least one active Admin account remains.
-   Create, edit, activate, deactivate, and delete job categories.
-   View job posts.
-   Change job post status, including Open, Closed, Draft, Pending, and
    Reviewed.
-   Delete job posts.
-   View report summaries and report details.

### 3. Recruiter

-   Recruiter dashboard with recruiter-related summary information.
-   Create and manage company profiles.
-   Update company information.
-   Upload or manage company logo images.
-   Delete company profiles.
-   Create and manage job posts.
-   Edit job post information.
-   Delete job posts.
-   View applications submitted for the recruiter's jobs.
-   View applicant information and application status.
-   Update application status.
-   Create, edit, and delete applicant reviews.
-   Download applicant resumes through the protected download
    controller.
-   Resume download access is checked against the recruiter's related
    job application.

### 4. Job Seeker

-   Job Seeker dashboard.
-   Browse available job posts.
-   Search and filter job listings using the available job-listing
    controls.
-   View job information.
-   Apply for jobs.
-   Manage submitted applications and view their status.
-   Save jobs for later.
-   View and manage saved jobs.
-   Upload and manage resumes.
-   View personal profile information.
-   Update profile and change password.

### 5. HR Manager

-   HR Manager dashboard.
-   Manage interview records.
-   Add, edit, and delete interviews.
-   Record interview date, time, mode, location, and status.
-   Manage candidate evaluations.
-   Add, edit, and delete evaluation records.
-   Record candidate rating, result, and feedback.
-   Manage hiring records and decisions.
-   Add, edit, and delete hiring records.
-   Record hiring decision, date, and notes.

### 6. Validation and Security

-   Server-side form validation.
-   CSRF token validation for protected form submissions.
-   Prepared SQL statements for database operations.
-   Password hashing.
-   Role-based page and action protection.
-   Remember Me tokens are stored as hashes in the database.
-   Protected resume download handling.
-   Apache `.htaccess` rules to prevent directory listing and direct
    access to internal folders.
-   Uploaded resume folders are protected against direct browser access.

## Project Structure

The project uses three main MVC folders. Files are grouped by activity
and user role.

``` text
JobPortal/
│
├── Controller/
│   ├── Authentication/
│   │   ├── auth.php
│   │   └── logoutController.php
│   ├── Forms/
│   │   └── formController.php
│   ├── Navigation/
│   │   └── PageController.php
│   └── Files/
│       └── downloadResume.php
│
├── Model/
│   ├── User/
│   │   └── UserModel.php
│   ├── Portal/
│   │   └── PortalModel.php
│   └── Validation/
│       └── ValidationModel.php
│
├── View/
│   ├── Admin/
│   ├── Recruiter/
│   ├── Job-Seeker/
│   ├── HR-Manager/
│   ├── Layouts/
│   ├── index.php
│   ├── login.php
│   ├── register.php
│   ├── profile.php
│   └── reset-password.php
│
├── css/                 # Stylesheets
├── js/                  # Browser-side JavaScript
├── images/              # Website images and placeholders
├── db/                  # Database connection and SQL files
├── uploads/              # Uploaded profile/company/resume files
├── tests/                # Basic project tests
│
├── index.php             # Main entry point
├── setup-admin.php       # Local Admin account setup helper
├── README.md
├── .gitignore
└── .htaccess
```

## Database

The SQL setup file creates the following tables:

-   `users`
-   `remember_tokens`
-   `job_categories`
-   `companies`
-   `jobs`
-   `applications`
-   `saved_jobs`
-   `interviews`
-   `evaluations`
-   `hiring_decisions`
-   `applicant_reviews`
-   `system_reports`
-   `resumes`

Database files:

-   `db/setup.sql` --- creates the database tables for a fresh setup.
-   `db/part3_update.sql` --- update script for an existing database
    where the project update requires it.
-   `db/DBConn.php` --- database connection settings.

## Installation with XAMPP

1.  Install and open **XAMPP**.

2.  Copy the project folder into:

    ``` text
    C:\xampp\htdocs\
    ```

3.  Open XAMPP Control Panel.

4.  Start **Apache** and **MySQL**.

5.  Open phpMyAdmin:

    ``` text
    http://localhost/phpmyadmin
    ```

6.  Create a database if your SQL file does not create one
    automatically, then import `db/setup.sql`.

7.  If you are updating an existing project database, back it up first.
    Import `db/part3_update.sql` only when it is needed for the updated
    database structure.

8.  Open `db/DBConn.php` and check the host, username, password, and
    database name. Update them to match your local MySQL configuration.

9.  Open the project in your browser. For example:

    ``` text
    http://localhost/JobPortal/
    ```

    Use the actual folder name you placed inside `htdocs`.

## Default Admin Setup

The project includes `setup-admin.php` as a local helper for creating or
repairing an Admin account.

1.  Run the project locally with Apache and MySQL.

2.  Open:

    ``` text
    http://localhost/JobPortal/setup-admin.php
    ```

3.  Enter the Admin account details and complete the setup.

4.  Sign in using the Admin account.

5.  **Delete `setup-admin.php` before deploying the project to a public
    server.**

Do not leave the setup helper publicly accessible.

## Run the Project

After completing the installation:

1.  Open the project URL in your browser.
2.  Register a user account or sign in with an existing account.
3.  Use the account's assigned role to access the relevant dashboard.
4.  Test each role separately to check its available pages and actions.

## Tests

Run the following commands from the project root in a terminal where PHP
is installed:

``` bash
php tests/validation-test.php
php tests/part2-static-test.php
```

-   `validation-test.php` runs the project's validation checks.
-   `part2-static-test.php` checks that required project files and
    database table definitions are present.

These are basic automated checks. They do not replace testing the
complete application with Apache, MySQL, and separate accounts for each
role.

## Security and Important Notes

-   This project requires a server that supports **PHP and MySQL**.
-   **GitHub Pages cannot run PHP or connect directly to the project's
    MySQL database.** GitHub can store and version-control the source
    code, but the application needs PHP/MySQL hosting to run.
-   Keep the `uploads/` folder writable by the local PHP server so
    uploaded files can be saved.
-   Keep the `.htaccess` files in place when using Apache. Apache must
    allow `.htaccess` overrides for these rules to work.
-   The public password reset flow is disabled in the current project.
-   Back up the database before importing update SQL or making schema
    changes.
-   Remove `setup-admin.php` before public deployment.

## Contributors

Add your project group members and their contributions here.

``` text
Name:
Role / Contribution:

Name:
Role / Contribution:

Name:
Role / Contribution:
```

------------------------------------------------------------------------

**Project:** Job Portal & Recruitment System\
**Architecture:** MVC\
**Backend:** PHP\
**Database:** MySQL
