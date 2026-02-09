<?php
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['hospital_name'] = 'Test Hospital Root';
$_POST['invoice_format'] = 'thermal';
$_POST['invoice_printer'] = 'Test Printer Root';

// Capture output
ob_start();
// Adjust path to save_settings.php
require_once 'settings/api/save_settings.php';
$output = ob_get_clean();

echo "Output: " . $output . "\n";

require_once 'pharmacy/config/db.php';
$res = $conn->query("SELECT invoice_format, invoice_printer FROM settings LIMIT 1");
if($res) {
    $row = $res->fetch_assoc();
    echo "DB Invoice Format: " . $row['invoice_format'] . "\n";
    echo "DB Invoice Printer: " . $row['invoice_printer'];
}
?>
