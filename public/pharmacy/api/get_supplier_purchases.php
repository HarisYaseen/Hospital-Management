<?php
/**
 * Get Supplier Purchases
 * Returns list of purchases and their payment status
 */

header('Content-Type: application/json');

try {
    require_once __DIR__ . '/../../../functions/auth.php';
    require_login();
} catch (Exception $e) {}

require_once __DIR__ . '/../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo json_encode(['error' => 'Invalid supplier ID']);
    exit;
}

// Get all purchases for this supplier
$sql = "SELECT 
            p.id,
            p.purchase_date as date,
            COALESCE(p.net_amount, 0) as total,
            COALESCE((
                SELECT SUM(debit) FROM phar_supplier_ledger 
                WHERE supplier_id = $id 
                AND purchase_id = p.id
            ), 0) as paid
        FROM phar_purchases p
        WHERE p.supplier_id = $id
        ORDER BY p.purchase_date DESC";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(['error' => $conn->error]);
    exit;
}

$purchases = [];
while ($row = $result->fetch_assoc()) {
    $purchases[] = $row;
}

echo json_encode($purchases);
?>
