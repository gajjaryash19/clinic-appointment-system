-- Clinic Appointment System Database Schema
CREATE DATABASE IF NOT EXISTS clinic_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinic_db;

CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    specialization VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(120) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    age INT DEFAULT NULL,
    gender ENUM('Male', 'Female', 'Other') DEFAULT 'Other',
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(120) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT NOT NULL,
    patient_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason VARCHAR(255) DEFAULT NULL,
    status ENUM('Scheduled', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_appointments_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    CONSTRAINT fk_appointments_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    INDEX idx_appointment_date (appointment_date),
    INDEX idx_appointment_doctor (doctor_id),
    INDEX idx_appointment_patient (patient_id)
) ENGINE=InnoDB;

-- Sample Seed Data
INSERT INTO doctors (name, specialization, phone, email) VALUES
('Dr. Aarav Sharma', 'General Medicine', '555-0101', 'aarav.sharma@clinic.local'),
('Dr. Priya Nair', 'Pediatrics', '555-0102', 'priya.nair@clinic.local'),
('Dr. Rohan Mehta', 'Cardiology', '555-0103', 'rohan.mehta@clinic.local'),
('Dr. Elena Vance', 'Dermatology', '555-0104', 'elena.vance@clinic.local');

INSERT INTO patients (name, age, gender, phone, email, address) VALUES
('Ananya Verma', 29, 'Female', '555-0201', 'ananya.v@example.com', '14 Oakwood Ave'),
('Vikram Singh', 45, 'Male', '555-0202', 'vikram.s@example.com', '82 Maple Street'),
('Meera Kapoor', 8, 'Female', '555-0203', 'kapoor.family@example.com', '27 Pinecrest Rd'),
('David Chen', 54, 'Male', '555-0204', 'd.chen@example.com', '109 Cedar Blvd');

INSERT INTO appointments (doctor_id, patient_id, appointment_date, appointment_time, reason, status) VALUES
(1, 1, CURDATE(), '09:30:00', 'Annual health checkup', 'Scheduled'),
(3, 2, CURDATE(), '11:00:00', 'Blood pressure follow-up', 'Scheduled'),
(2, 3, CURDATE(), '14:15:00', 'Routine pediatric vaccination', 'Completed'),
(4, 4, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', 'Skin rash consultation', 'Scheduled');
