<?php
require_once 'pharmacy/config/db.php';

$sql = "ALTER TABLE settings 
ADD COLUMN invoice_printer VARCHAR(255) DEFAULT '',
ADD COLUMN invoice_format VARCHAR(50) DEFAULT 'a4',
ADD COLUMN lab_printer VARCHAR(255) DEFAULT '',
ADD COLUMN lab_format VARCHAR(50) DEFAULT 'a4',
ADD COLUMN lab_receipt_printer VARCHAR(255) DEFAULT '',
ADD COLUMN lab_receipt_format VARCHAR(50) DEFAULT 'a4',
ADD COLUMN pharmacy_report_printer VARCHAR(255) DEFAULT '',
ADD COLUMN pharmacy_report_format VARCHAR(50) DEFAULT 'a4',
ADD COLUMN opd_printer VARCHAR(255) DEFAULT '',
ADD COLUMN opd_format VARCHAR(50) DEFAULT 'a4',
ADD COLUMN chrome_path VARCHAR(255) DEFAULT ''";

if ($conn->query($sql) === TRUE) {
    echo "Schema updated successfully";
} else {
    echo "Error updating schema: " . $conn->error;
}
?>
