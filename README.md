# UA-CIT CapstoneHub

A modern, responsive web application for archiving and browsing capstone projects. Built with native PHP, MySQL, and Bootstrap 5.

## Features
- **Local Authentication:** Simple email and password registration and login.
- **Email Restriction:** restricted to `@ua.edu.ph` email addresses.
- **Capstone Management:** Full CRUD (Create, Read, Update, Delete) functionality for authenticated users.
- **File Uploads:** Support for project images and PDF documentation.
- **Public Browsing:** Search and filter projects by category and school year.
- **Home Dashboard:** Quick statistics showing total projects, top category, and total researchers.
- **Dynamic Members:** Manage project researchers with first name, last name, and student number.
- **Responsive Design:** Mobile-friendly UI using Bootstrap 5.
- **Dashboard:** Statistics and personal project management for users.

## Prerequisites
- XAMPP or any PHP/MySQL environment.

## Installation & Setup

### 1. Database Setup
- Open PHPMyAdmin (`http://localhost/phpmyadmin`).
- Create a new database named `capstone_repo`.
- Import the `database.sql` file provided in the root directory.

### 2. Project Configuration
- Open `includes/db.php` and update your database credentials if they differ from the defaults (root/no password).

### 3. Folder Permissions
- Ensure the `uploads/images` and `uploads/documents` folders are writable by the web server.

## Usage
- Run XAMPP (Apache and MySQL).
- Access the project via `http://localhost/final-php/`.
- Create an account using your `@ua.edu.ph` email to start uploading projects.

## Tech Stack
- **Frontend:** Bootstrap 5, Font Awesome, HTML5, CSS3.
- **Backend:** Native PHP 8.x.
- **Database:** MySQL.

## Folder Structure
- `/includes`: Reusable PHP components (DB connection, header, footer, navbar).
- `/uploads`: Storage for uploaded project images and PDFs.
- `/assets`: CSS and JS files.
- `config.php`: Session management and helper functions.
- `index.php`: Public homepage.
- `dashboard.php`: User dashboard.
- `login.php`: User login page.
- `register.php`: User registration page.
- `add-project.php`, `edit-project.php`, `delete-project.php`: CRUD operations.
- `project-details.php`: Detailed view of a single project.
