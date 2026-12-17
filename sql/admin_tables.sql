-- =============================================
-- Global Hospital - Content Tables (reference only)
-- These tables ALREADY exist in your sairaj_global_hospital_db.
-- Listed here for backup/documentation. Do NOT re-import unless restoring.
-- =============================================

-- About Us
CREATE TABLE IF NOT EXISTS tblabout (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(150) NOT NULL,
    subtitle VARCHAR(255) DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    description1 TEXT,
    description2 TEXT,
    insert_time DATETIME NOT NULL,
    update_time DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Services
CREATE TABLE IF NOT EXISTS tblservice (
    id INT(11) NOT NULL AUTO_INCREMENT,
    service_name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(100) DEFAULT NULL,
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    insert_time DATETIME NOT NULL,
    update_time DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- News
CREATE TABLE IF NOT EXISTS tblnews (
    id INT(11) NOT NULL AUTO_INCREMENT,
    news_title VARCHAR(200) NOT NULL,
    news_date DATE DEFAULT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT NULL,
    status ENUM('Published','Draft') NOT NULL DEFAULT 'Published',
    insert_time DATETIME NOT NULL,
    update_time DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Reviews / Testimonials
CREATE TABLE IF NOT EXISTS tbltestimonial (
    id INT(11) NOT NULL AUTO_INCREMENT,
    patient_name VARCHAR(100) NOT NULL,
    rating INT(1) NOT NULL DEFAULT 5,
    feedback TEXT,
    patient_image VARCHAR(255) DEFAULT NULL,
    status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
    insert_time DATETIME NOT NULL,
    update_time DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Contact / Enquiry
CREATE TABLE IF NOT EXISTS tblcontact (
    id INT(11) NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    subject VARCHAR(150) DEFAULT NULL,
    message TEXT NOT NULL,
    insert_time DATETIME NOT NULL,
    update_time DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
