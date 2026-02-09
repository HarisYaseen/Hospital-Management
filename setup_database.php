<?php
/**
 * HMS Database Setup Script
 * This script creates all necessary tables for the HMS application
 */

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hms";

// Connect without database first to create it if needed
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS `hms`";
if ($conn->query($sql)) {
    echo "✓ Database created/verified<br>";
} else {
    echo "✗ Error creating database: " . $conn->error . "<br>";
}

// Select database
$conn->select_db($dbname);
$conn->set_charset("utf8mb4");

// Array of SQL statements to create tables
$tables = [
    // Users Table
    "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(100) UNIQUE NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `role` ENUM('admin', 'pharmacy', 'lab', 'ot', 'xray', 'mri', 'ctscan', 'doctor', 'receptionist') NOT NULL,
        `permissions` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",

    // Patients Table
    "CREATE TABLE IF NOT EXISTS `patients` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `age` INT,
        `gender` VARCHAR(10),
        `contact` VARCHAR(20),
        `address` TEXT,
        `reg_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `email` VARCHAR(100),
        `blood_group` VARCHAR(5),
        `nid` VARCHAR(50)
    )",

    // Doctors Table
    "CREATE TABLE IF NOT EXISTS `doctors` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `specialization` VARCHAR(100),
        `contact` VARCHAR(20),
        `email` VARCHAR(100),
        `user_id` INT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    )",

    // Visits Table
    "CREATE TABLE IF NOT EXISTS `visits` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `patient_id` INT NOT NULL,
        `doctor_id` INT,
        `symptoms` TEXT,
        `diagnosis` TEXT,
        `treatment` TEXT,
        `medicines` TEXT,
        `visit_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`),
        FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`)
    )",

    // Appointments Table
    "CREATE TABLE IF NOT EXISTS `appointments` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `patient_id` INT NOT NULL,
        `doctor_id` INT,
        `appointment_date` DATETIME NOT NULL,
        `status` ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
        `notes` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`),
        FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`)
    )",

    // Settings Table
    "CREATE TABLE IF NOT EXISTS `settings` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `hospital_name` VARCHAR(200),
        `hospital_phone` VARCHAR(20),
        `hospital_address` TEXT,
        `hospital_logo` VARCHAR(255),
        `hospital_email` VARCHAR(100),
        `currency` VARCHAR(10) DEFAULT 'USD',
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",

    // Pharmacy Products Table
    "CREATE TABLE IF NOT EXISTS `phar_products` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `med_name` VARCHAR(200) NOT NULL,
        `med_code` VARCHAR(50),
        `generic_name` VARCHAR(200),
        `manufacturer` VARCHAR(100),
        `cost_price` DECIMAL(10, 2),
        `sale_price` DECIMAL(10, 2) NOT NULL,
        `stock` INT DEFAULT 0,
        `reorder_level` INT DEFAULT 10,
        `is_kit` INT DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",

    // Pharmacy Kit Details Table
    "CREATE TABLE IF NOT EXISTS `phar_kit_details` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `kit_id` INT NOT NULL,
        `product_id` INT NOT NULL,
        `qty` INT NOT NULL,
        FOREIGN KEY (`kit_id`) REFERENCES `phar_products`(`id`),
        FOREIGN KEY (`product_id`) REFERENCES `phar_products`(`id`)
    )",

    // Pharmacy Suppliers Table
    "CREATE TABLE IF NOT EXISTS `phar_suppliers` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(200) NOT NULL,
        `contact` VARCHAR(20),
        `address` TEXT,
        `email` VARCHAR(100),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",

    // Pharmacy Purchases Table
    "CREATE TABLE IF NOT EXISTS `phar_purchases` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `supplier_id` INT NOT NULL,
        `purchase_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `total_amount` DECIMAL(10, 2),
        `status` ENUM('pending', 'received', 'cancelled') DEFAULT 'pending',
        FOREIGN KEY (`supplier_id`) REFERENCES `phar_suppliers`(`id`)
    )",

    // Pharmacy Purchase Items Table
    "CREATE TABLE IF NOT EXISTS `phar_purchase_items` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `purchase_id` INT NOT NULL,
        `product_id` INT NOT NULL,
        `qty` INT NOT NULL,
        `unit_price` DECIMAL(10, 2),
        `total_price` DECIMAL(10, 2),
        FOREIGN KEY (`purchase_id`) REFERENCES `phar_purchases`(`id`),
        FOREIGN KEY (`product_id`) REFERENCES `phar_products`(`id`)
    )",

    // Pharmacy Invoices Table
    "CREATE TABLE IF NOT EXISTS `phar_invoices` (
        `id` VARCHAR(50) PRIMARY KEY,
        `patient_id` INT,
        `patient_name` VARCHAR(100),
        `doctor` VARCHAR(100),
        `hospital` VARCHAR(100),
        `total_amount` DECIMAL(10, 2),
        `discount` DECIMAL(10, 2) DEFAULT 0,
        `paid_amount` DECIMAL(10, 2) DEFAULT 0,
        `payment_status` ENUM('pending', 'partial', 'completed') DEFAULT 'pending',
        `invoice_date` DATETIME DEFAULT CURRENT_TIMESTAMP
    )",

    // Pharmacy Invoice Items Table
    "CREATE TABLE IF NOT EXISTS `phar_invoice_items` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `invoice_id` VARCHAR(50) NOT NULL,
        `product_id` INT,
        `product_name` VARCHAR(200),
        `qty` INT NOT NULL,
        `sale_price` DECIMAL(10, 2),
        `total_price` DECIMAL(10, 2),
        FOREIGN KEY (`invoice_id`) REFERENCES `phar_invoices`(`id`),
        FOREIGN KEY (`product_id`) REFERENCES `phar_products`(`id`)
    )",

    // Damage Stock Table
    "CREATE TABLE IF NOT EXISTS `damage_stock` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `product_id` INT NOT NULL,
        `quantity` INT NOT NULL,
        `reason` TEXT,
        `description` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`product_id`) REFERENCES `phar_products`(`id`)
    )",

    // Pharmacy Supplier Ledger Table
    "CREATE TABLE IF NOT EXISTS `phar_supplier_ledger` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `supplier_id` INT NOT NULL,
        `purchase_id` INT,
        `transaction_type` ENUM('debit', 'credit') NOT NULL,
        `amount` DECIMAL(10, 2) NOT NULL,
        `balance` DECIMAL(10, 2),
        `transaction_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`supplier_id`) REFERENCES `phar_suppliers`(`id`),
        FOREIGN KEY (`purchase_id`) REFERENCES `phar_purchases`(`id`)
    )",

    // X-Ray Reports Table
    "CREATE TABLE IF NOT EXISTS `xray_reports` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `patient_name` VARCHAR(100),
        `patient_id` INT,
        `report` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`)
    )",

    // CT Scan Reports Table
    "CREATE TABLE IF NOT EXISTS `ctscan_reports` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `patient_name` VARCHAR(100),
        `patient_id` INT,
        `report` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`)
    )",

    // MRI Reports Table
    "CREATE TABLE IF NOT EXISTS `mri_reports` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `patient_name` VARCHAR(100),
        `patient_id` INT,
        `report` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`)
    )",

    // Echo Reports Table
    "CREATE TABLE IF NOT EXISTS `echo_reports` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `patient_name` VARCHAR(100),
        `patient_id` INT,
        `report` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`)
    )",

    // OT Operations Table
    "CREATE TABLE IF NOT EXISTS `ot_operations` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `patient_name` VARCHAR(100),
        `patient_id` INT,
        `operation_name` VARCHAR(200),
        `surgeon` VARCHAR(100),
        `operation_date` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `notes` TEXT,
        FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`)
    )",

    // Events Table (for generic events)
    "CREATE TABLE IF NOT EXISTS `events` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `patient_name` VARCHAR(100),
        `patient_id` INT,
        `description` TEXT,
        `type` VARCHAR(50),
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`)
    )"
];

// Execute table creation
$successful = 0;
$failed = 0;

foreach ($tables as $table_sql) {
    if ($conn->query($table_sql)) {
        $successful++;
    } else {
        echo "✗ Error creating table: " . $conn->error . "<br>";
        $failed++;
    }
}

echo "✓ Tables created: $successful<br>";
if ($failed > 0) {
    echo "✗ Failed tables: $failed<br>";
}

// Insert default users (bcrypt hashed password for "12345")
$default_users = [
    ['admin', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'admin'],
    ['pharmacy', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'pharmacy'],
    ['lab', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'lab'],
    ['ot', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'ot'],
    ['xray', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'xray'],
    ['mri', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'mri'],
    ['ctscan', '$2y$10$wHg0ZkPQCxvOCncHCKwSOed0KmuCssdxTaq9P3GzZrV1S0qoJih6W', 'ctscan']
];

// Check if users already exist
$check = $conn->query("SELECT COUNT(*) as count FROM users");
$row = $check->fetch_assoc();

if ($row['count'] == 0) {
    foreach ($default_users as $user) {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $user[0], $user[1], $user[2]);
        if ($stmt->execute()) {
            echo "✓ User '{$user[0]}' created<br>";
        } else {
            echo "✗ Error creating user '{$user[0]}': " . $stmt->error . "<br>";
        }
        $stmt->close();
    }
} else {
    echo "✓ Users already exist, skipping user creation<br>";
}

// Insert default settings if not exists
$settings_check = $conn->query("SELECT COUNT(*) as count FROM settings");
$settings_row = $settings_check->fetch_assoc();

if ($settings_row['count'] == 0) {
    $insert_settings = "INSERT INTO settings (hospital_name, hospital_phone, hospital_address, hospital_logo, hospital_email, currency) 
                       VALUES ('HMS Hospital', '', '', '', '', 'USD')";
    if ($conn->query($insert_settings)) {
        echo "✓ Default settings created<br>";
    } else {
        echo "✗ Error creating settings: " . $conn->error . "<br>";
    }
}

$conn->close();

echo "<br><strong>Database setup completed successfully!</strong><br>";
echo "Default credentials:<br>";
echo "Username: admin<br>";
echo "Password: 12345<br>";
?>
