TrackMate Login Demo (XAMPP)
================================

STEP 0: Copy this folder to XAMPP
---------------------------------
1) Open your XAMPP install directory.
2) Copy the entire 'trackmate_login' folder into: htdocs/trackmate_login

STEP 1: Create Database and Tables
----------------------------------
1) Start XAMPP -> Apache + MySQL.
2) Open phpMyAdmin at http://localhost/phpmyadmin
3) Click SQL tab and paste the contents of: sql/schema.sql
   (This will create database 'trackmate_db' and the three tables.)

STEP 2: Configure DB Connection
-------------------------------
If your MySQL username/password are different, open db_connect.php and edit:
  $username = "root";
  $password = "";

STEP 3: Seed Test Users
-----------------------
Open in your browser:
  http://localhost/trackmate_login/seed_users.php
It will create:
  - Student:    student@example.com / Passw0rd!
  - Coordinator: coordinator@example.com / Passw0rd!
  - SuperAdmin: admin@example.com / Passw0rd!

STEP 4: Log In
--------------
Go to:
  http://localhost/trackmate_login/login.php
Select role (Student/Coordinator/SuperAdmin), enter email + password above.

NOTES
-----
- Passwords use PHP password_hash() and password_verify().
- Coordinators table includes a 'password' column so they can log in.
- This is a minimal demo. In production, add CSRF protection, validation, and
  rate limiting, and use HTTPS.
