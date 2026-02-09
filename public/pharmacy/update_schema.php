<?php
require_once 'includes/products_db.php';

// Array of columns to add with their definitions
$columns = [
    'company' => "VARCHAR(255) DEFAULT NULL",
    'distributor' => "VARCHAR(255) DEFAULT NULL",
    'purchase_price' => "DECIMAL(10,2) NOT NULL DEFAULT 0.00",
    'advance_tax' => "DECIMAL(10,2) NOT NULL DEFAULT 0.00",
    'gst' => "DECIMAL(10,2) NOT NULL DEFAULT 0.00",
    'sale_percentage' => "DECIMAL(10,2) NOT NULL DEFAULT 0.00",
    'opening_balance' => "INT(11) DEFAULT 0"
];

foreach ($columns as $col => $def) {
    // Check if column exists
    $check = $conn->query("SHOW COLUMNS FROM phar_products LIKE '$col'");
    if ($check->num_rows == 0) {
        $sql = "ALTER TABLE phar_products ADD COLUMN $col $def";
        if ($conn->query($sql) === TRUE) {
            echo "Added column '$col' successfully.<br>\n";
        } else {
            echo "Error adding column '$col': " . $conn->error . "<br>\n";
        }
    } else {
        echo "Column '$col' already exists.<br>\n";
    }
}

echo "Schema update check complete.";
?>
