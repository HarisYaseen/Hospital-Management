<?php
require_once 'public/pharmacy/config/db.php';

$columns = [
    "ADD COLUMN lab_receipt_printer VARCHAR(255)",
    "ADD COLUMN lab_receipt_format VARCHAR(20) DEFAULT 'a4'",
    "ADD COLUMN pharmacy_report_printer VARCHAR(255)",
    "ADD COLUMN pharmacy_report_format VARCHAR(20) DEFAULT 'a4'",
    "ADD COLUMN opd_printer VARCHAR(255)",
    "ADD COLUMN opd_format VARCHAR(20) DEFAULT 'a4'"
];

foreach ($columns as $col) {
    $sql = "ALTER TABLE settings $col";
    // Suppress error if column exists
    if ($conn->query($sql) === TRUE) {
        echo "Executed: $sql\n";
    } else {
        // 1060 = Duplicate column name
        if ($conn->errno == 1060) {
            echo "Skipped (exists): $col\n";
        } else {
             echo "Error: " . $conn->error . "\n";
        }
    }
}
echo "Extended settings update complete.";
?>
