<?php
require_once 'public/pharmacy/config/db.php';

// Add is_kit column
$sql = "ALTER TABLE phar_products ADD COLUMN is_kit TINYINT(1) DEFAULT 0";
if ($conn->query($sql) === TRUE) {
    echo "Column 'is_kit' added successfully.\n";
} else {
    if ($conn->errno == 1060) {
        echo "Column 'is_kit' already exists.\n";
    } else {
        echo "Error adding column: " . $conn->error . "\n";
    }
}

// Ensure at least one test kit exists
$check = $conn->query("SELECT id FROM phar_products WHERE is_kit = 1 LIMIT 1");
if ($check->num_rows == 0) {
    $stmt = $conn->prepare("INSERT INTO phar_products (med_name, sale_price, stock, is_kit) VALUES (?, ?, ?, 1)");
    $name = "Example Surgical Kit";
    $price = 1500.00;
    $stock = 100;
    $stmt->bind_param("sdi", $name, $price, $stock);
    if ($stmt->execute()) {
        echo "Created test kit: $name\n";
    } else {
        echo "Error creating test kit: " . $stmt->error . "\n";
    }
} else {
    echo "Test kit already exists.\n";
}
?>
