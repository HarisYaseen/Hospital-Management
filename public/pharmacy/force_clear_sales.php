<?php
/**
 * Force Clear All Sales Data
 */

require_once __DIR__ . '/../../config/db.php';
$conn = db();

if (!$conn) {
    die("Database connection failed");
}

// Disable foreign key checks temporarily
$conn->query("SET FOREIGN_KEY_CHECKS=0");

// Delete in order
$conn->query("TRUNCATE TABLE phar_invoice_items");
$conn->query("TRUNCATE TABLE phar_invoices");
$conn->query("TRUNCATE TABLE damage_stock");

// Re-enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS=1");

// Check results
$result = $conn->query("SELECT COUNT(*) as count FROM phar_invoices");
$row = $result->fetch_assoc();
$invoice_count = $row['count'];

?>
<!DOCTYPE html>
<html>
<head>
    <title>Clear Sales - Complete</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .success { 
            background: #e8f5e9; 
            border: 1px solid #4caf50; 
            color: #2e7d32; 
            padding: 20px; 
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="success">
        <h2>✓ All Sales Data Cleared!</h2>
        <p><strong>Remaining Invoices:</strong> <?= $invoice_count ?></p>
        <p><a href="index.php">← Back to Pharmacy Panel</a></p>
    </div>
</body>
</html>
<?php
$conn->close();
?>
