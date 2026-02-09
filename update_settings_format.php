<?php
require_once 'public/pharmacy/config/db.php';

$columns = [
    "ADD COLUMN invoice_format VARCHAR(20) DEFAULT 'a4'",
    "ADD COLUMN lab_format VARCHAR(20) DEFAULT 'a4'"
];

foreach ($columns as $col) {
    $sql = "ALTER TABLE settings $col";
    if ($conn->query($sql) === TRUE) {
        echo "Successfully executed: $sql\n";
    } else {
        if ($conn->errno == 1060) {
             echo "Column already exists: $col\n";
        } else {
             echo "Error executing $sql: " . $conn->error . "\n";
        }
    }
}
echo "Database update complete.";
?>
