<?php
/**
 * Get All Invoices/Purchases
 * Returns list of all purchase invoices for navigation
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';

$supplier_id = isset($_GET['supplier_id']) ? (int)$_GET['supplier_id'] : 0;

if ($supplier_id > 0) {
    $sql = "SELECT id FROM phar_purchases WHERE supplier_id = $supplier_id ORDER BY id DESC LIMIT 100";
} else {
    $sql = "SELECT id FROM phar_purchases ORDER BY id DESC LIMIT 100";
}

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(['error' => $conn->error]);
    exit;
}

$invoices = [];
while ($row = $result->fetch_assoc()) {
    $invoices[] = $row;
}

echo json_encode($invoices);
?>
