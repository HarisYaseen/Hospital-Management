<?php
require_once 'public/pharmacy/config/db.php';

$columns = [
    "ADD COLUMN invoice_printer VARCHAR(255) DEFAULT NULL",
    "ADD COLUMN lab_printer VARCHAR(255) DEFAULT NULL",
    "ADD COLUMN chrome_path VARCHAR(255) DEFAULT 'C:\\\\Program Files\\\\Google\\\\Chrome\\\\Application\\\\chrome.exe'"
];

foreach ($columns as $col) {
    $sql = "ALTER TABLE settings $col";
    if ($conn->query($sql) === TRUE) {
        echo "Successfully executed: $sql\n";
    } else {
        // Ignore "Duplicate column name" error which is expected if re-run
        if ($conn->errno == 1060) {
             echo "Column already exists: $col\n";
        } else {
             echo "Error executing $sql: " . $conn->error . "\n";
        }
    }
}
echo "Database update complete.";
?>
