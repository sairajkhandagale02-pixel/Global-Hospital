-- =============================================
-- Global Hospital - Appointment Database Setup
-- =============================================

-- Create the appointment table if it doesn't exist
CREATE TABLE IF NOT EXISTS tblappointment (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    doctor VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason TEXT NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
    insert_time DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_doctor_date (doctor, appointment_date),
    KEY idx_mobile (mobile),
    KEY idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;