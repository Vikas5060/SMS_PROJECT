# Student Management System (SMS)
**Course:** MIT122 – Interactive Web Design and Development

## What is included
- A complete web-based Student Management System project.
- Pages: index.php, about.php, register_student.php, register_lecturer.php, enter_marks.php, view_results.php, contact.php
- Backend: PHP (with prepared statements) and MySQL.
- Database creation script: create_database.sql
- CSS & JS: styles.css and scripts.js
- Database connection: inc/db.php
- README includes instructions to run locally on XAMPP/WAMP/LAMP.

## How to run locally
1. Install XAMPP / WAMP / MAMP.
2. Copy the `sms_project` folder into your web server's `htdocs` (or `www`) directory.
3. Start Apache and MySQL.
4. Import `create_database.sql` into MySQL using phpMyAdmin or the mysql CLI.
   - Database name: `sms_db`
5. Update `inc/db.php` if your MySQL username/password are different (default is `root` with no password).
6. Open browser: `http://localhost/sms_project/index.php`

## GitHub
Create a public GitHub repository and push the contents of this folder. Include link in your assignment submission.

## Notes
- This is a sample academic project. For production, add stronger authentication, CSRF protection, and input sanitization.
