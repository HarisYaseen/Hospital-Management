<?php
require_once 'public/pharmacy/config/db.php';
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "CREATE TABLE IF NOT EXISTS `settings` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `hospital_name` varchar(255) DEFAULT 'Smart Health Care',
    `hospital_address` text,
    `hospital_phone` varchar(50) DEFAULT NULL,
    `hospital_logo` varchar(255) DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql) === TRUE) {
    echo "Table 'settings' created successfully or already exists.<br>";
    
    // Insert default row if empty
    $check = $conn->query("SELECT * FROM settings LIMIT 1");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO settings (hospital_name, hospital_address, hospital_phone) VALUES ('Smart Health Care', '123 Hospital Road, Medical City', '+92-300-1234567')");
        echo "Default settings inserted.";
    } else {
        echo "Settings already exist.";
    }
} else {
    echo "Error creating table: " . $conn->error;
}
?>
