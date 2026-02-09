<?php
require_once 'config/db.php';

// 1. Suppliers Table
$sql1 = "CREATE TABLE IF NOT EXISTS phar_suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    contact VARCHAR(100),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// 2. Purchases Table (Stock Receive Header)
$sql2 = "CREATE TABLE IF NOT EXISTS phar_purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT NOT NULL,
    invoice_no VARCHAR(100),
    purchase_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(15,2) DEFAULT 0.00,
    discount DECIMAL(15,2) DEFAULT 0.00,
    net_amount DECIMAL(15,2) DEFAULT 0.00,
    paid_amount DECIMAL(15,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// 3. Purchase Items Table
$sql3 = "CREATE TABLE IF NOT EXISTS phar_purchase_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    purchase_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT NOT NULL,
    cost_price DECIMAL(15,2) DEFAULT 0.00,
    total_price DECIMAL(15,2) DEFAULT 0.00,
    INDEX (purchase_id),
    INDEX (product_id)
)";

// 4. Supplier Ledger Table
$sql4 = "CREATE TABLE IF NOT EXISTS phar_supplier_ledger (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT NOT NULL,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    description VARCHAR(255),
    debit DECIMAL(15,2) DEFAULT 0.00,  -- We Paid Supplier
    credit DECIMAL(15,2) DEFAULT 0.00, -- We Purchased (Bill Amount)
    balance DECIMAL(15,2) DEFAULT 0.00,
    purchase_id INT DEFAULT NULL,      -- Link to purchase if applicable
    INDEX (supplier_id)
)";

$queries = [$sql1, $sql2, $sql3, $sql4];
$errors = [];

foreach ($queries as $q) {
    if (!$conn->query($q)) {
        $errors[] = $conn->error;
    }
}

if (empty($errors)) {
    echo "<h3>Schema Updated Successfully!</h3>";
    echo "Created: phar_suppliers, phar_purchases, phar_purchase_items, phar_supplier_ledger";
} else {
    echo "<h3>Errors Occurred:</h3>";
    echo "<pre>" . print_r($errors, true) . "</pre>";
}
?>
