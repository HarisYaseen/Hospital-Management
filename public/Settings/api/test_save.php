<?php
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['hospital_name'] = 'Test Hospital';
$_POST['invoice_format'] = 'thermal'; // TEST VALUE
$_POST['invoice_printer'] = 'Test Printer';

// Capture output to avoid header errors
ob_start();
require_once 'save_settings.php';
$output = ob_get_clean();

echo "Output: " . $output . "\n";

// check DB
require_once '../../pharmacy/config/db.php';
$res = $conn->query("SELECT invoice_format FROM settings LIMIT 1");
if($res) {
    $row = $res->fetch_assoc();
    echo "DB Invoice Format: " . $row['invoice_format'];
}
?>
