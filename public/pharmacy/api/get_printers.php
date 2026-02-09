<?php
require_once __DIR__ . '/../../../functions/auth.php';
require_login();

header('Content-Type: application/json');

// Use PowerShell to get list of printers
// We select 'Name' property
$cmd = 'powershell -Command "Get-Printer | Select-Object -ExpandProperty Name"';
exec($cmd, $output, $returnVar);

if ($returnVar !== 0) {
    echo json_encode(['success' => false, 'message' => 'Failed to retrieve printers', 'debug' => $output]);
    exit;
}

// Filter empty lines
$printers = array_filter($output, function($value) { return !empty(trim($value)); });
$printers = array_values($printers); // Re-index

echo json_encode(['success' => true, 'printers' => $printers]);
?>
