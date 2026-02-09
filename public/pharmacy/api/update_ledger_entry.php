<?php
/**
 * Update Ledger Entry
 * POST: id, amount, description
 */

header('Content-Type: application/json');
require_once '../../functions/auth.php';
require_login();
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['id']) || !isset($data['amount'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$id = (int)$data['id'];
$amount = (float)$data['amount'];
$description = $data['description'] ?? 'Payment';

if ($amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Amount must be greater than 0']);
    exit;
}

// Get the record
$record = $conn->query("SELECT supplier_id, transaction_type, amount as old_amount FROM phar_supplier_ledger WHERE id = $id");
if ($record->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Record not found']);
    exit;
}

$row = $record->fetch_assoc();
$supplier_id = $row['supplier_id'];
$trans_type = $row['transaction_type'];
$old_amount = (float)$row['old_amount'];
$difference = $amount - $old_amount;

// Update the record
$update_sql = "UPDATE phar_supplier_ledger 
               SET amount = $amount, 
                   description = '" . $conn->real_escape_string($description) . "' 
               WHERE id = $id";

if (!$conn->query($update_sql)) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    exit;
}

// Recalculate balance for this record and all subsequent ones
$recalc_sql = "
    UPDATE phar_supplier_ledger t1
    SET t1.balance = (
        SELECT COALESCE(SUM(
            CASE 
                WHEN transaction_type = 'debit' THEN -amount 
                ELSE amount 
            END
        ), 0)
        FROM phar_supplier_ledger t2
        WHERE t2.supplier_id = t1.supplier_id AND t2.id <= t1.id
    )
    WHERE t1.supplier_id = $supplier_id
";

if ($conn->query($recalc_sql)) {
    echo json_encode(['success' => true, 'message' => 'Payment updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error updating balance: ' . $conn->error]);
}
?>
