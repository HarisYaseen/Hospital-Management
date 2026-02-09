<?php
/**
 * Clear Sales Data from POS
 * This script removes all sales data and resets the system to zero
 */

require_once __DIR__ . '/../../config/db.php';
$conn = db();

if (!$conn) {
    die("Database connection failed");
}

// Confirm deletion
$confirm = $_GET['confirm'] ?? false;

if ($confirm === 'yes') {
    // Delete invoice items first (foreign key constraint)
    $result1 = $conn->query("DELETE FROM phar_invoice_items");
    $deleted_items = $conn->affected_rows;
    
    // Delete invoices
    $result2 = $conn->query("DELETE FROM phar_invoices");
    $deleted_invoices = $conn->affected_rows;
    
    // Delete damage stock records
    $result3 = $conn->query("DELETE FROM damage_stock");
    $deleted_damage = $conn->affected_rows;
    
    if ($result1 && $result2 && $result3) {
        echo "<div style='padding: 20px; background: #e8f5e9; border: 1px solid #4caf50; border-radius: 4px; margin: 20px;'>";
        echo "<h2 style='color: #2e7d32; margin-top: 0;'>✓ Sales Data Cleared Successfully!</h2>";
        echo "<p><strong>Deleted Records:</strong></p>";
        echo "<ul>";
        echo "<li>Invoice Items: <strong>$deleted_items</strong></li>";
        echo "<li>Invoices: <strong>$deleted_invoices</strong></li>";
        echo "<li>Damage Stock: <strong>$deleted_damage</strong></li>";
        echo "</ul>";
        echo "<p><a href='index.php' style='color: #1976d2; text-decoration: none; font-weight: bold;'>← Back to Pharmacy Panel</a></p>";
        echo "</div>";
    } else {
        echo "<div style='padding: 20px; background: #ffebee; border: 1px solid #f44336; border-radius: 4px; margin: 20px;'>";
        echo "<h2 style='color: #d32f2f; margin-top: 0;'>✗ Error clearing data</h2>";
        echo "<p>" . htmlspecialchars($conn->error) . "</p>";
        echo "</div>";
    }
} else {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Clear Sales Data</title>
        <style>
            body {
                font-family: 'Roboto', Arial, sans-serif;
                background: #f4f6fb;
                padding: 20px;
                margin: 0;
            }
            .container {
                max-width: 600px;
                margin: 50px auto;
                background: white;
                padding: 30px;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            h1 {
                color: #d32f2f;
                margin-top: 0;
            }
            p {
                color: #555;
                line-height: 1.6;
            }
            .warning {
                background: #fff3cd;
                border: 1px solid #ffc107;
                border-radius: 4px;
                padding: 15px;
                margin: 20px 0;
                color: #856404;
            }
            .buttons {
                display: flex;
                gap: 10px;
                margin-top: 30px;
            }
            .btn {
                padding: 10px 20px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 1rem;
                font-weight: 600;
                text-decoration: none;
                display: inline-block;
            }
            .btn-delete {
                background: #d32f2f;
                color: white;
            }
            .btn-delete:hover {
                background: #b71c1c;
            }
            .btn-cancel {
                background: #757575;
                color: white;
            }
            .btn-cancel:hover {
                background: #616161;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>⚠️ Clear All Sales Data</h1>
            
            <p><strong>This will permanently delete:</strong></p>
            <ul>
                <li>All invoices</li>
                <li>All invoice items</li>
                <li>All damage stock records</li>
            </ul>
            
            <div class="warning">
                <strong>⚠️ Warning:</strong> This action cannot be undone. Make sure you have a database backup before proceeding.
            </div>
            
            <p>Are you sure you want to continue?</p>
            
            <div class="buttons">
                <a href="?confirm=yes" class="btn btn-delete">Yes, Clear All Data</a>
                <a href="index.php" class="btn btn-cancel">Cancel</a>
            </div>
        </div>
    </body>
    </html>
    <?php
}

$conn->close();
?>
