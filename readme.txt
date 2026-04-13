Centralised Student Portal with Messaging and Gamification Features

Step 1: Install XAMPP

Download and install XAMPP from the official website: https://www.apachefriends.org/download.html
Install it in the default location (C:\xampp on Windows).

Step 2: Download the Project

Download the project as a ZIP file
Extract the folder and rename it to student-portal (recommended).
Copy the entire student-portal folder into XAMPP’s htdocs directory:textC:\xampp\htdocs\student-portal

Step 3: Start XAMPP Services

Open XAMPP Control Panel
Start Apache
Start MySQL

Step 4: Create the Database

Open your browser and go to:
http://localhost/phpmyadmin
Click on New (on the left sidebar)
Type the database name: student_portal
Click Create

Step 5: Import the Database

In phpMyAdmin, select the student_portal database you just created.
Click on the Import tab at the top.
Click Choose File and select the student_portal.sql file from the project’s database/ folder.
Scroll down and click Import at the bottom.
Wait until you see the success message.

Step 6: Configure Database Connection (if needed)

Open the file: config/database.php
Make sure the settings look like this (usually no change needed for XAMPP):

PHP<?php
$host = "localhost";
$dbname = "student_portal";
$username = "root";
$password = "";
?>
Step 7: Open the Student Portal

Open your browser and go to this address:http://localhost/student-portal

You should now see the login page.

Default Login Details
After successful setup, use these credentials to test:
For Admin:

Username: admin
Password: admin123

For Student:

Username: student
Password: student123