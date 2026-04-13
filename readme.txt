Centralised Student Portal with Messaging and Gamification

A modern Centralised Student Portal built with PHP and MySQL for XAMPP. 
This system includes academic management, a messaging system, and gamification features like points, badges, levels, and leaderboards to make learning more engaging.

Features

- Student and Admin login
- Student Dashboard: View profile, courses, grades, and attendance
- Admin Panel: Manage students, courses, and announcements
- Messaging System: Send and receive private messages between students and admins
- Gamification Features:
  - Earn XP points for activities
  - Collect badges for achievements
  - Level progression
  - Leaderboard for competition
- Responsive and clean user interface

Technologies Used
- PHP 8.x
- MySQL / MariaDB
- Bootstrap 5
- JavaScript
- XAMPP (Apache + MySQL)

Installation & Setup (XAMPP)

Step 1: Install XAMPP
Download and install XAMPP from https://www.apachefriends.org/download.html
Install it in the default location (C:\xampp on Windows).

Step 2: Download the Project
Download the project as a ZIP file.
Extract the folder and rename it to student-portal.
Copy the entire student-portal folder into XAMPP’s htdocs directory:
C:\xampp\htdocs\student-portal

Step 3: Start XAMPP Services
Open XAMPP Control Panel.
Start Apache.
Start MySQL.

Step 4: Create the Database
Open your browser and go to http://localhost/phpmyadmin
Click on New.
Type the database name: student_portal
Click Create.

Step 5: Import the Database
Select the student_portal database.
Click on the Import tab.
Choose the student_portal.sql file from the project’s database/ folder.
Click Import and wait for success.

Step 6: Configure Database Connection
Open config/database.php and ensure the settings are:
$host = "localhost";
$dbname = "student_portal";
$username = "root";
$password = "";

Step 7: Run the Portal
Open your browser and visit:
http://localhost/student-portal

## Default Login Details

Admin:
Email: tester@admin.com
Password: Admin123

Lecturer:
Email: tester@lecturer.com
Password: Lecturer123

Student:
Email: tester@student.com
Password: Student123

## Notes
- Make sure Apache and MySQL are running in XAMPP.
- Place the student_portal.sql file inside a "database" folder in your project.
- For best experience, use a modern browser.
