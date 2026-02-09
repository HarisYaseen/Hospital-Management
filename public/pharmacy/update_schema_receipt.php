<?php
require_once 'config/db.php';

$queries = [];

// 1. Phr Purchases (Header)
$queries[] = "ALTER TABLE phar_purchases 
              ADD COLUMN bilty_no VARCHAR(100) DEFAULT NULL,
              ADD COLUMN freight DECIMAL(15,2) DEFAULT 0.00,
              ADD COLUMN total_tax DECIMAL(15,2) DEFAULT 0.00,
              ADD COLUMN special_discount DECIMAL(15,2) DEFAULT 0.00";

// 2. Phr Purchase Items (Rows)
// Adding Batch, Expiry, Rate (Unit Cost), Sales Tax, Bonus, Discount %
$queries[] = "ALTER TABLE phar_purchase_items 
              ADD COLUMN batch VARCHAR(50) DEFAULT NULL,
              ADD COLUMN expiry DATE DEFAULT NULL,
              ADD COLUMN rate DECIMAL(15,2) DEFAULT 0.00,
              ADD COLUMN sales_tax DECIMAL(15,2) DEFAULT 0.00,
              ADD COLUMN discount_percent DECIMAL(5,2) DEFAULT 0.00,
              ADD COLUMN bonus_qty INT DEFAULT 0,
              ADD COLUMN net_amount DECIMAL(15,2) DEFAULT 0.00"; // Line Net

$errors = [];
foreach ($queries as $q) {
    if (!$conn->query($q)) {
        // Ignore "Duplicate column name" errors
        if (strpos($conn->error, 'Duplicate column name') === false) {
             $errors[] = $conn->error;
        }
    }
}

if (empty($errors)) {
    echo "<h3>Schema Request Successful!</h3>";
    echo "Added columns to phar_purchases and phar_purchase_items.";
} else {
    echo "<h3>Errors:</h3>";
    echo "<pre>" . print_r($errors, true) . "</pre>";
}
?>
