CREATE DATABASE IF NOT EXISTS sjc_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sjc_erp;

DROP TABLE IF EXISTS receipts;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    security_key VARCHAR(120) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(40) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    department VARCHAR(120) NOT NULL,
    year_level VARCHAR(40) NOT NULL,
    semester VARCHAR(20) NOT NULL,
    attendance DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    fee_status ENUM('Paid', 'Pending', 'Overdue') NOT NULL DEFAULT 'Pending',
    total_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    paid_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    effort_level ENUM('Low', 'Medium', 'High') NOT NULL DEFAULT 'Medium',
    participation_level ENUM('Low', 'Medium', 'High') NOT NULL DEFAULT 'Medium',
    gpa DECIMAL(4,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE subjects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    subject_code VARCHAR(40) NOT NULL,
    subject_name VARCHAR(120) NOT NULL,
    credits DECIMAL(3,1) NOT NULL DEFAULT 3.0,
    marks DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    grade VARCHAR(10) NOT NULL DEFAULT 'RA',
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

CREATE TABLE transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    method VARCHAR(80) NOT NULL,
    reference_no VARCHAR(80) NOT NULL,
    transaction_date DATE NOT NULL,
    status VARCHAR(40) NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

CREATE TABLE receipts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(40) NOT NULL DEFAULT 'Pending Verification',
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Seed data intentionally omitted (no demo credentials).
-- After importing, visit /setup-admin.php to create the first administrator.

