<?php
/**
 * Direct Invoice Clearing Script
 */

require_once __DIR__ . '/../config/db.php';
$conn = db();

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

echo "<div style='padding: 20px; font-family: Arial;'>";

// First, check how many invoices exist
$check = $conn->query("SELECT COUNT(*) as count FROM phar_invoices");
$before = $check->fetch_assoc();
echo "<h2>Before Clearing: " . $before['count'] . " invoices found</h2>";

// Show list of invoices
$list = $conn->query("SELECT id, patient_name, total_amount FROM phar_invoices LIMIT 10");
if ($list->num_rows > 0) {
    echo "<p><strong>Sample invoices:</strong></p>";
    echo "<ul>";
    while ($row = $list->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row['id']) . " - " . htmlspecialchars($row['patient_name']) . "</li>";
    }
    echo "</ul>";
}

// Now clear everything
echo "<hr><h3>Clearing all invoices...</h3>";

// Disable FK checks
$conn->query("SET FOREIGN_KEY_CHECKS=0");

// Delete invoice items first
$del1 = $conn->query("DELETE FROM phar_invoice_items");
echo "<p>✓ Deleted invoice items: " . $conn->affected_rows . " rows</p>";

// Delete invoices
$del2 = $conn->query("DELETE FROM phar_invoices");
echo "<p>✓ Deleted invoices: " . $conn->affected_rows . " rows</p>";

// Delete damage stock
$del3 = $conn->query("DELETE FROM damage_stock");
echo "<p>✓ Deleted damage stock: " . $conn->affected_rows . " rows</p>";

// Reset auto-increment
$conn->query("ALTER TABLE phar_invoices AUTO_INCREMENT = 1");
$conn->query("ALTER TABLE phar_invoice_items AUTO_INCREMENT = 1");
echo "<p>✓ Reset auto-increment counters</p>";

// Re-enable FK checks
$conn->query("SET FOREIGN_KEY_CHECKS=1");

// Verify
$check_after = $conn->query("SELECT COUNT(*) as count FROM phar_invoices");
$after = $check_after->fetch_assoc();
echo "<hr><h2 style='color: #2e7d32;'>After Clearing: " . $after['count'] . " invoices</h2>";

if ($after['count'] == 0) {
    echo "<p style='color: #2e7d32; font-weight: bold;'>✓ SUCCESS! All invoices have been deleted.</p>";
    echo "<p><a href='pharmacy/pos.php' style='color: #1976d2; text-decoration: none; font-weight: bold; padding: 10px 15px; background: #e3f2fd; border-radius: 4px; display: inline-block;'>→ Go to POS (Fresh Start)</a></p>";
} else {
    echo "<p style='color: #d32f2f; font-weight: bold;'>⚠ WARNING: " . $after['count'] . " invoices still remain!</p>";
}

echo "</div>";

$conn->close();
?>
