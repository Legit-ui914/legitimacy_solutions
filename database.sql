-- Database schema for Legitimate Solutions Recruitment Portal

CREATE DATABASE IF NOT EXISTS legitimate_solutions_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE legitimate_solutions_db;

CREATE TABLE IF NOT EXISTS job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    id_number VARCHAR(30) NOT NULL,
    email VARCHAR(150) NOT NULL,
    county VARCHAR(80) NOT NULL,
    specialization VARCHAR(50) NOT NULL,
    experience_years INT NOT NULL,
    currently_employed ENUM('yes', 'no') NOT NULL,
    company_name VARCHAR(120) DEFAULT NULL,
    resume_path VARCHAR(255) NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
