<?php
require_once 'public/pharmacy/config/db.php';

// Create phar_kit_details table
$sql = "CREATE TABLE IF NOT EXISTS phar_kit_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kit_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT DEFAULT 1,
    FOREIGN KEY (kit_id) REFERENCES phar_products(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES phar_products(id) ON DELETE CASCADE
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'phar_kit_details' created successfully.\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}
?>
