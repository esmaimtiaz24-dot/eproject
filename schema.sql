-- ============================================================
-- Online COVID Test and Vaccination Booking System
-- Database Schema (MySQL / XAMPP - phpMyAdmin)
-- ============================================================

CREATE DATABASE IF NOT EXISTS covid_booking_system
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE covid_booking_system;

-- ------------------------------------------------------------
-- 1. ADMIN
-- Single admin (or a few), manages everything.
-- ------------------------------------------------------------
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,   -- store password_hash(), never plain text
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. HOSPITALS
-- Hospitals register themselves; admin must approve them
-- before they can log in and operate.
-- ------------------------------------------------------------
CREATE TABLE hospitals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255),
    city VARCHAR(100),
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. PATIENTS
-- ------------------------------------------------------------
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255),
    city VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. VACCINES
-- Admin maintains the vaccine list + availability.
-- ------------------------------------------------------------
CREATE TABLE vaccines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    availability ENUM('available', 'unavailable') NOT NULL DEFAULT 'available',
    stock_count INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. APPOINTMENTS
-- Core table: a patient requests either a COVID test or a
-- vaccination slot at a specific hospital. Hospital
-- approves/rejects. Admin can view everything.
-- ------------------------------------------------------------
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    hospital_id INT NOT NULL,
    vaccine_id INT NULL,                         -- only used when type = vaccination
    type ENUM('covid_test', 'vaccination') NOT NULL,
    appointment_date DATE NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_appt_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_appt_hospital FOREIGN KEY (hospital_id) REFERENCES hospitals(id) ON DELETE CASCADE,
    CONSTRAINT fk_appt_vaccine FOREIGN KEY (vaccine_id) REFERENCES vaccines(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 6. TEST RESULTS
-- Hospital updates result after a covid_test appointment
-- is completed.
-- ------------------------------------------------------------
CREATE TABLE test_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL UNIQUE,
    result ENUM('positive', 'negative', 'pending') NOT NULL DEFAULT 'pending',
    test_date DATE,
    remarks VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_result_appt FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 7. VACCINATION RECORDS
-- Hospital updates status after a vaccination appointment.
-- ------------------------------------------------------------
CREATE TABLE vaccination_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL UNIQUE,
    dose_number INT NOT NULL DEFAULT 1,
    vaccination_date DATE,
    status ENUM('scheduled', 'completed') NOT NULL DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_vacc_appt FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Seed data: default admin + a couple of vaccines
-- Default admin login -> email: admin@covid.com / password: admin123
-- (hash generated with PHP password_hash('admin123', PASSWORD_DEFAULT))
-- ------------------------------------------------------------
INSERT INTO admins (name, email, password) VALUES
('System Admin', 'admin@covid.com', '$2b$12$iTFiUpDM8Xb5e40jl1VOTe4WWEgIcbP3HZ2hKMLdjFbHZI4SWYj5O');

INSERT INTO vaccines (name, availability, stock_count) VALUES
('Pfizer-BioNTech', 'available', 200),
('Moderna', 'available', 150),
('AstraZeneca', 'unavailable', 0);
