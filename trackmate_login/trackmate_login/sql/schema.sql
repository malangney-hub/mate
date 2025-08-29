-- TrackMate DB + Tables (run in phpMyAdmin)
CREATE DATABASE IF NOT EXISTS trackmate_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE trackmate_db;

-- STUDENTS
DROP TABLE IF EXISTS students;
CREATE TABLE students (
  student_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  contact_number VARCHAR(20),
  year_level VARCHAR(20),
  course VARCHAR(100),
  OJT_company VARCHAR(100),
  OJT_hour_required INT,
  OJT_hour_rendered INT DEFAULT 0,
  date_registered TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- COORDINATORS
DROP TABLE IF EXISTS coordinators;
CREATE TABLE coordinators (
  coordinator_id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(50) NOT NULL,
  last_name VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL, -- added so coordinators can log in
  contact_number VARCHAR(20),
  department VARCHAR(100),
  status ENUM('active','inactive') DEFAULT 'active',
  date_assigned TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- SUPERADMINS
DROP TABLE IF EXISTS superadmins;
CREATE TABLE superadmins (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
