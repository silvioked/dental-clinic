-- Dental Clinic Appointment Reservation System
-- Run this in phpMyAdmin or: mysql -u root < sql/schema.sql

CREATE DATABASE IF NOT EXISTS dental_clinic;
USE dental_clinic;

-- Users (patients and admins)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    phone VARCHAR(50) DEFAULT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Dentists
CREATE TABLE dentists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    specialization VARCHAR(255) DEFAULT NULL,
    bio TEXT DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Services with pricing and duration
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    price DECIMAL(10, 2) NOT NULL,
    duration_minutes INT NOT NULL DEFAULT 30,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Clinic working hours (0=Sunday, 1=Monday, ..., 6=Saturday)
CREATE TABLE clinic_hours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day_of_week TINYINT NOT NULL CHECK (day_of_week BETWEEN 0 AND 6),
    open_time TIME NOT NULL,
    close_time TIME NOT NULL,
    UNIQUE KEY unique_day (day_of_week)
);

-- Default clinic hours (Mon-Fri 9-17, Sat 9-13)
INSERT INTO clinic_hours (day_of_week, open_time, close_time) VALUES
(1, '09:00:00', '17:00:00'),
(2, '09:00:00', '17:00:00'),
(3, '09:00:00', '17:00:00'),
(4, '09:00:00', '17:00:00'),
(5, '09:00:00', '17:00:00'),
(6, '09:00:00', '13:00:00');

-- Appointments
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    dentist_id INT NOT NULL,
    service_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    status ENUM('pending', 'approved', 'cancelled', 'completed') DEFAULT 'pending',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (dentist_id) REFERENCES dentists(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    INDEX idx_date (appointment_date),
    INDEX idx_dentist_date (dentist_id, appointment_date),
    INDEX idx_user_date (user_id, appointment_date)
);

-- Admin user: admin@clinic.com / admin123 (change password in production)
INSERT INTO users (email, password_hash, full_name, role) VALUES
('admin@clinic.com', '$2y$10$nqaDwAf4P5LZ/WzaY9GUcOx8EPhwMej4i0vo3yoiYuOpE6yJwT2Ma', 'Clinic Admin', 'admin');

-- Sample dentists and services
INSERT INTO dentists (name, specialization, bio) VALUES
('Dr. Sarah Chen', 'General Dentistry', 'Over 10 years of experience in general and preventive care.'),
('Dr. James Wilson', 'Orthodontics', 'Specialist in braces and alignment.'),
('Dr. Maria Garcia', 'Cosmetic Dentistry', 'Expert in whitening, veneers, and smile design.');

INSERT INTO services (name, description, price, duration_minutes) VALUES
('Check-up & Cleaning', 'Routine examination and professional cleaning', 80.00, 45),
('Filling', 'Cavity filling (composite)', 120.00, 45),
('Root Canal', 'Root canal treatment', 350.00, 90),
('Teeth Whitening', 'In-office whitening session', 200.00, 60),
('Emergency Visit', 'Urgent dental care', 100.00, 30);
