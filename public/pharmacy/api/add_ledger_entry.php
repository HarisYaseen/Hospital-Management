<?php
/**
 * Add Ledger Entry
 * POST: supplier_id, amount, description, type (debit/credit)
 */

header('Content-Type: application/json');
require_once '../../../functions/auth.php';
require_login();
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['supplier_id']) || !isset($data['amount'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$supplier_id = (int)$data['supplier_id'];
$amount = (float)$data['amount'];
$description = $data['description'] ?? 'Payment';
$type = $data['type'] ?? 'debit';

// Allow 0 amount (skip ledger entry if amount is 0)
if ($amount <= 0) {
    echo json_encode(['success' => true, 'message' => 'No payment to record']);
    exit;
}

// Get latest balance
$check = $conn->query("SELECT balance FROM phar_supplier_ledger WHERE supplier_id = $supplier_id ORDER BY id DESC LIMIT 1");
$last = $check->fetch_assoc();
$latest_balance = $last ? (float)$last['balance'] : 0;

// Calculate new balance
if ($type === 'debit') {
    // Payment reduces what we owe
    $new_balance = $latest_balance - $amount;
    $debit = $amount;
    $credit = 0;
} else {
    // Credit increases what we owe
    $new_balance = $latest_balance + $amount;
    $debit = 0;
    $credit = $amount;
}

// Insert record using the correct schema (debit, credit, date, description, balance, purchase_id)
$purchase_id = isset($data['purchase_id']) ? (int)$data['purchase_id'] : 'NULL';
$escaped_desc = $conn->real_escape_string($description);
$sql = "INSERT INTO phar_supplier_ledger (supplier_id, debit, credit, balance, date, description, purchase_id) 
        VALUES ($supplier_id, $debit, $credit, $new_balance, NOW(), '$escaped_desc', $purchase_id)";

if ($conn->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Payment added successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
}
?>
