<?php
require_once __DIR__ . '/../config/db.php';

// Create Users Table
$sql = "CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'staff',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql) === TRUE) {
    echo "Table 'users' created successfully.\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}

// Add Default Admin (if not exists)
$admin_user = 'admin';
$admin_pass = '123'; // Simple password as requested

// Check if admin exists
$result = $conn->query("SELECT * FROM users WHERE username = '$admin_user'");
if ($result->num_rows == 0) {
    // Insert Admin
    // For real security use password_hash(), but for this request using simple check or hash?
    // Plan said "hash password". So I will use password_hash.
    $hashed_pass = password_hash($admin_pass, PASSWORD_DEFAULT);
    
    $insert = "INSERT INTO users (username, password, role) VALUES ('$admin_user', '$hashed_pass', 'admin')";
    if ($conn->query($insert) === TRUE) {
        echo "Default Admin user created (User: admin, Pass: 123).\n";
    } else {
        echo "Error creating admin: " . $conn->error . "\n";
    }
} else {
    echo "Admin user already exists.\n";
}

echo "Database update complete.";
?>
