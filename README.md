# Student Portal (PHP + MySQL)

A student management web portal built with PHP and MySQL, featuring secure authentication, profile management with image uploads, and session-based access control.

## Features

- **Student Signup** — register with full name, email, phone, course, and a securely hashed password
- **Login System** — session-based authentication with password verification (`password_hash` / `password_verify`)
- **Logout** — securely clears session data
- **Home Page** — landing page for the student portal
- **Dashboard** — view and update student profile (name, phone, course)
- **Profile Picture Upload** — students can upload and update their profile photo
- **Database Setup Script** — auto-creates the `students` table with all required fields

## Built With

- **PHP** (server-side logic, sessions, prepared statements)
- **MySQL** (via `mysqli`)
- **HTML5 & CSS3** (custom-styled pages, no frameworks)

## Project Structure
student-portal-php/
├── home.php # Landing page
├── signup.php # Student registration
├── login.php # Student login
├── logout.php # Session logout
├── dashboards.php # Profile dashboard (view/update)
├── exam1.php # Database connection config
├── create.php # Creates the 'students' table
├── insert.php # Sample record insert (for testing)
├── uploads/ # Stores uploaded profile pictures
└── README.md


