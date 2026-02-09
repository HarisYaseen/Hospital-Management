<?php
require_once __DIR__ . '/../../../functions/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

$supId = isset($_GET['supplier_id']) ? (int)$_GET['supplier_id'] : 0;
// Allow searching by purchase_id directly OR (supplier + invoice)
$purId = isset($_GET['purchase_id']) ? (int)$_GET['purchase_id'] : 0;
$invNo = isset($_GET['invoice_no']) ? $_GET['invoice_no'] : '';

if ($purId > 0) {
    $where = "id = $purId";
} elseif ($supId > 0 && !empty($invNo)) {
    $safeInv = $conn->real_escape_string($invNo);
    $where = "supplier_id = $supId AND invoice_no = '$safeInv'";
} elseif (!empty($invNo)) {
    // Global search by Invoice No (Latest)
    $safeInv = $conn->real_escape_string($invNo);
    $where = "invoice_no = '$safeInv'";
    // Warning: Logic dictates Invoice # is unique per Supplier, but globally might duplicate.
    // We will fetch the latest one or handle it.
} else {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
    exit;
}

// 1. Get Header (Order by ID DESC to get latest if duplicates exist)
$sql = "SELECT * FROM phar_purchases WHERE $where ORDER BY id DESC LIMIT 1";
$res = $conn->query($sql);
if ($res->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Invoice not found']);
    exit;
}
$purchase = $res->fetch_assoc();
$pid = $purchase['id'];

// 2. Get Items
$itemSql = "SELECT i.*, p.med_name, p.barcode 
            FROM phar_purchase_items i 
            JOIN phar_products p ON i.product_id = p.id 
            WHERE i.purchase_id = $pid";
$itemRes = $conn->query($itemSql);

$items = [];
while($row = $itemRes->fetch_assoc()) {
    $items[] = [
        'id' => $row['product_id'],
        'name' => $row['med_name'],
        'batch' => $row['batch'],
        'expiry' => $row['expiry'],
        // Fallback for old invoices where rate might be 0 but cost_price exists
        'rate' => ($row['rate'] > 0) ? (float)$row['rate'] : (float)$row['cost_price'],
        'tax' => (float)$row['sales_tax'],
        'qty' => (float)$row['qty'],
        'bonus' => (float)$row['bonus_qty'],
        'disc_pct' => (float)$row['discount_percent'],
        'net' => (float)$row['net_amount']
    ];
}

$purchase['items'] = $items;

echo json_encode(['success' => true, 'data' => $purchase]);
?>
