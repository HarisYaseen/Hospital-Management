<?php
/**
 * Force Clear All Sales Data
 */

require_once __DIR__ . '/config/db.php';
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

// Reset auto-increment counters
$conn->query("ALTER TABLE phar_invoices AUTO_INCREMENT = 1");
$conn->query("ALTER TABLE phar_invoice_items AUTO_INCREMENT = 1");
$conn->query("ALTER TABLE damage_stock AUTO_INCREMENT = 1");

// Re-enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS=1");

// Check results
$result = $conn->query("SELECT COUNT(*) as count FROM phar_invoices");
$row = $result->fetch_assoc();
$invoice_count = $row['count'];

echo "<div style='padding: 20px; background: #e8f5e9; border: 1px solid #4caf50; border-radius: 4px; font-family: Arial;'>";
echo "<h2 style='color: #2e7d32; margin: 0 0 10px 0;'>✓ SUCCESS: All Invoices Cleared!</h2>";
echo "<p><strong>Remaining Invoices:</strong> " . $invoice_count . "</p>";
echo "<p style='color: #666; margin-top: 15px;'><a href='pharmacy/pos.php' style='color: #1976d2; text-decoration: none; font-weight: bold;'>→ Go to POS (will start from Invoice #1)</a></p>";
echo "</div>";

$conn->close();
?>
