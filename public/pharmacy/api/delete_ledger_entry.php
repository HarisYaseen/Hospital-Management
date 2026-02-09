<?php
/**
 * Delete Ledger Entry
 * POST: id
 */

header('Content-Type: application/json');
require_once '../../functions/auth.php';
require_login();
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing record ID']);
    exit;
}

$id = (int)$data['id'];

// Get record details
$record = $conn->query("SELECT supplier_id, transaction_type, amount FROM phar_supplier_ledger WHERE id = $id");
if ($record->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Record not found']);
    exit;
}

$row = $record->fetch_assoc();
$supplier_id = $row['supplier_id'];
$amount = $row['amount'];

// Delete the record
$delete_sql = "DELETE FROM phar_supplier_ledger WHERE id = $id";

if ($conn->query($delete_sql)) {
    // Recalculate balances for all subsequent records
    $recalc = "
        UPDATE phar_supplier_ledger t1
        SET t1.balance = (
            SELECT COALESCE(SUM(
                CASE WHEN transaction_type = 'debit' THEN -amount ELSE amount END
            ), 0)
            FROM phar_supplier_ledger t2
            WHERE t2.supplier_id = t1.supplier_id AND t2.id <= t1.id
        )
        WHERE t1.supplier_id = $supplier_id AND t1.id > $id
    ";
    $conn->query($recalc);
    
    echo json_encode(['success' => true, 'message' => 'Payment deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
}
?>
