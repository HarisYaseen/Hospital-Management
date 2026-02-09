<?php
require_once __DIR__ . '/../config/db.php';

echo "Adding discount column to phar_invoices...\n";

try {
    $sql = "ALTER TABLE phar_invoices ADD COLUMN discount DECIMAL(10,2) NOT NULL DEFAULT 0.00 AFTER total_amount";
    if ($conn->query($sql) === TRUE) {
        echo "Success: Column 'discount' added successfully.\n";
    } else {
        // Check if error is "Duplicate column name"
        if (strpos($conn->error, 'Duplicate column') !== false) {
            echo "Notice: Column 'discount' already exists.\n";
        } else {
            echo "Error: " . $conn->error . "\n";
        }
    }
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}

echo "Done.";
?>
