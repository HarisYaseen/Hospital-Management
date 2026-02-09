<?php
/**
 * Reset All Stock to Zero
 */

require_once __DIR__ . '/../../config/db.php';
$conn = db();

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

echo "<div style='padding: 20px; font-family: Arial;'>";

// Check current stock
$check = $conn->query("SELECT COUNT(*) as count FROM phar_products WHERE stock > 0");
$before = $check->fetch_assoc();
echo "<h2>Before Reset: " . $before['count'] . " products have stock</h2>";

// Show some products with stock
$list = $conn->query("SELECT id, med_name, stock FROM phar_products WHERE stock > 0 LIMIT 5");
if ($list->num_rows > 0) {
    echo "<p><strong>Sample products with stock:</strong></p>";
    echo "<ul>";
    while ($row = $list->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row['med_name']) . " - Qty: " . $row['stock'] . "</li>";
    }
    echo "</ul>";
}

// Reset all stock to 0
echo "<hr><h3>Resetting all stock to zero...</h3>";

$update = $conn->query("UPDATE phar_products SET stock = 0");
$affected = $conn->affected_rows;
echo "<p>✓ Updated " . $affected . " products - all stock set to 0</p>";

// Verify
$check_after = $conn->query("SELECT COUNT(*) as count FROM phar_products WHERE stock > 0");
$after = $check_after->fetch_assoc();
echo "<hr><h2 style='color: #2e7d32;'>After Reset: " . $after['count'] . " products with stock</h2>";

if ($after['count'] == 0) {
    echo "<p style='color: #2e7d32; font-weight: bold; font-size: 1.1em;'>✓ SUCCESS! All product stock has been reset to zero.</p>";
    echo "<p style='margin-top: 20px;'><a href='stock_in_hand.php' style='color: #1976d2; text-decoration: none; font-weight: bold; padding: 10px 15px; background: #e3f2fd; border-radius: 4px; display: inline-block;'>→ Go to Stock In Hand</a></p>";
} else {
    echo "<p style='color: #d32f2f; font-weight: bold;'>⚠ WARNING: " . $after['count'] . " products still have stock!</p>";
}

echo "</div>";

$conn->close();
?>
