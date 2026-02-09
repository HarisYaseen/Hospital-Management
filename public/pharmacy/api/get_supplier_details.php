<?php
header('Content-Type: application/json');

try {
    require_once __DIR__ . '/../../../functions/auth.php';
    require_login();
} catch (Exception $e) {
    // Continue anyway for API calls
}

require_once __DIR__ . '/../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit;
}

// 1. Get Supplier Info
$supSql = "SELECT * FROM phar_suppliers WHERE id = $id";
$supRes = $conn->query($supSql);
if(!$supRes || $supRes->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Supplier not found', 'debug' => $conn->error]);
    exit;
}
$supplier = $supRes->fetch_assoc();

// 2. Calculate Balance from Ledger
$balSql = "SELECT 
            COALESCE(SUM(credit), 0) as total_credit, 
            COALESCE(SUM(debit), 0) as total_debit,
            COALESCE((SELECT balance FROM phar_supplier_ledger WHERE supplier_id = $id ORDER BY id DESC LIMIT 1), 0) as current_balance
           FROM phar_supplier_ledger 
           WHERE supplier_id = $id";

$balRes = $conn->query($balSql);

if (!$balRes) {
    $total_credit = 0;
    $total_debit = 0;
    $current_balance = 0;
} else {
    $balRow = $balRes->fetch_assoc();
    $total_credit = (float)($balRow['total_credit'] ?? 0);
    $total_debit = (float)($balRow['total_debit'] ?? 0);
    $current_balance = (float)($balRow['current_balance'] ?? 0);
}

$supplier['balance'] = $current_balance;
$supplier['total_purchased'] = $total_credit;
$supplier['total_paid'] = $total_debit;

echo json_encode(['success' => true, 'data' => $supplier]);
?>
