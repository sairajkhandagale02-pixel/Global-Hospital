-- =============================================
-- Global Hospital - User Authentication Database
-- =============================================

CREATE DATABASE IF NOT EXISTS sairaj_global_hospital_db;
USE sairaj_global_hospital_db;

-- Users table (for login + OTP verification)
CREATE TABLE IF NOT EXISTS tbluser (
    id INT(11) NOT NULL AUTO_INCREMENT,
    role VARCHAR(50) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    otp VARCHAR(10) DEFAULT NULL,
    otp_expiry DATETIME DEFAULT NULL,
    insert_time DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Pending registrations table (before OTP verification)
CREATE TABLE IF NOT EXISTS tblregister (
    id INT(11) NOT NULL AUTO_INCREMENT,
    fname VARCHAR(100) NOT NULL,
    lname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    role VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    otp VARCHAR(10) DEFAULT NULL,
    otp_expiry DATETIME DEFAULT NULL,
    insert_time DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- New Tables for Dashboard Features
-- =============================================

-- Doctors table
CREATE TABLE IF NOT EXISTS tbldoctor (
    id INT(11) NOT NULL AUTO_INCREMENT,
    doctor_name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    experience INT(2) NOT NULL,
    availability VARCHAR(50) NOT NULL,
    doctor_image VARCHAR(255) NOT NULL,
    insert_time DATETIME NOT NULL,
    update_time DATETIME DEFAULT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Departments table
CREATE TABLE IF NOT EXISTS tbldepartment (
    department_id INT(11) NOT NULL AUTO_INCREMENT,
    department_name VARCHAR(100) NOT NULL,
    department_icon VARCHAR(100) NOT NULL,
    department_description TEXT NOT NULL,
    services TEXT NOT NULL,
    doctor_name VARCHAR(100) NOT NULL,
    opening_hours VARCHAR(100) NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    insert_time DATETIME NOT NULL,
    update_time DATETIME DEFAULT NULL,
    PRIMARY KEY (department_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Gallery table
CREATE TABLE IF NOT EXISTS tblgallery (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    media_type ENUM('Photo','Video') DEFAULT 'Photo',
    image VARCHAR(255) NOT NULL,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    insert_time DATETIME NOT NULL,
    update_time DATETIME DEFAULT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- Sample admin user (password: admin123)
-- =============================================
INSERT INTO tbluser (role, username, email, password, otp, otp_expiry, insert_time)
SELECT 'admin', 'admin', 'admin@globalhospital.com', '$2y$10$W0cvedcpwP0//5vxbJEkde94DVHhhr/E5irNYRfr2qEtn/KEAUobO', NULL, NULL, NOW()
WHERE NOT EXISTS (SELECT 1 FROM tbluser WHERE username = 'admin');
