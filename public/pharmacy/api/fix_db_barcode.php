<?php
require_once __DIR__ . '/../config/db.php';

echo "Adding barcode column to phar_products...\n";

try {
    $sql = "ALTER TABLE phar_products ADD COLUMN barcode VARCHAR(100) DEFAULT NULL AFTER med_name";
    if ($conn->query($sql) === TRUE) {
        echo "Success: Column 'barcode' added successfully.\n";
    } else {
        // Check if error is "Duplicate column name"
        if (strpos($conn->error, 'Duplicate column') !== false) {
            echo "Notice: Column 'barcode' already exists.\n";
        } else {
            echo "Error: " . $conn->error . "\n";
        }
    }
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}

echo "Done.";
?>
