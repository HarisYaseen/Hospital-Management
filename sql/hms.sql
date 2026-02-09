-- HMS Database Structure
CREATE DATABASE IF NOT EXISTS hms;
USE hms;

------------------------------------------------------
-- USERS TABLE
------------------------------------------------------

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM(
        'admin',
        'pharmacy',
        'lab',
        'ot',
        'xray',
        'mri',
        'ctscan'
    ) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

------------------------------------------------------
-- DEFAULT USERS (Password for all = 12345)
------------------------------------------------------

INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'admin'),
('pharmacy', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'pharmacy'),
('lab', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'lab'),
('ot', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'ot'),
('xray', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'xray'),
('mri', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'mri'),
('ctscan', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'ctscan');

