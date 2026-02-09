CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role VARCHAR(50)
);

INSERT INTO users (username, password, role) VALUES
('admin', '12345', 'admin'),
('ctscan', '12345', 'ctscan'),
('mri', '12345', 'mri'),
('xray', '12345', 'xray'),
('lab', '12345', 'lab'),
('ot', '12345', 'ot'),
('pharmacy', '12345', 'pharmacy');
