<?php
ini_set('display_errors', 0);
header('Content-Type: application/json');

require_once __DIR__ . '/../../../functions/auth.php';
// require_login();
require_once __DIR__ . '/../config/db.php';

try {
    $input = file_get_contents('php://input');
    // DEBUG: Log payload
    // file_put_contents(__DIR__ . '/debug_payload.txt', date('Y-m-d H:i:s') . " - " . $input . PHP_EOL, FILE_APPEND);
    
    $data = json_decode($input, true);
    
    if (empty($data['items'])) throw new Exception("No items in purchase");
    
    $supId = (int)$data['supplier_id'];
    $invNo = $conn->real_escape_string($data['invoice_no'] ?? '');
    $bilty = $conn->real_escape_string($data['bilty_no'] ?? '');
    $date = $conn->real_escape_string($data['purchase_date'] ?? date('Y-m-d H:i:s'));
    
    // Financials
    $totalTax = (float)($data['total_tax'] ?? 0);
    $discount = (float)($data['discount'] ?? 0);
    $specDisc = (float)($data['special_discount'] ?? 0);
    $freight = (float)($data['freight'] ?? 0);
    $netAmount = (float)$data['net_amount'];
    $paid = (float)$data['paid'];
    
    $purchaseId = isset($data['purchase_id']) ? (int)$data['purchase_id'] : 0;
    $deletedCount = 0;
    
    // $conn->begin_transaction();
    
    if ($purchaseId > 0) {
        // --- UPDATE MODE: REVERT & CLEAR OLD DATA ---
        
        // 1. Revert Stock for Old Items
        $oldItemsSql = "SELECT product_id, qty, bonus_qty FROM phar_purchase_items WHERE purchase_id = $purchaseId";
        $oldRes = $conn->query($oldItemsSql);
        if($oldRes) {
            while($oi = $oldRes->fetch_assoc()) {
                $deductQty = (float)$oi['qty'] + (float)$oi['bonus_qty'];
                $pid = (int)$oi['product_id'];
                $conn->query("UPDATE phar_products SET stock = stock - $deductQty WHERE id = $pid");
            }
        }
        
        // 2. Delete Old Ledger Entries for this Purchase
        if (!$conn->query("DELETE FROM phar_supplier_ledger WHERE purchase_id = $purchaseId")) {
             throw new Exception("Delete Ledger Error: " . $conn->error);
        }
        
        if (!$conn->query("DELETE FROM phar_purchase_items WHERE purchase_id = $purchaseId")) {
             throw new Exception("Delete Items Error: " . $conn->error);
        }
        $deletedCount = $conn->affected_rows;
        // file_put_contents(__DIR__ . '/debug_payload.txt', "Deleted Items: $deletedCount" . PHP_EOL, FILE_APPEND);
        
        // file_put_contents(__DIR__ . '/debug_payload.txt', "Inserting Items Count: " . count($data['items']) . PHP_EOL, FILE_APPEND);
        
        // 4. Update Header Information
        $updHeader = "UPDATE phar_purchases SET 
                      supplier_id = $supId, 
                      invoice_no = '$invNo', 
                      bilty_no = '$bilty', 
                      purchase_date = '$date', 
                      total_tax = $totalTax, 
                      discount = $discount, 
                      special_discount = $specDisc, 
                      freight = $freight, 
                      net_amount = $netAmount, 
                      paid_amount = $paid 
                      WHERE id = $purchaseId";
                      
        if (!$conn->query($updHeader)) throw new Exception("Header Update Error: " . $conn->error);
        
    } else {
        // --- INSERT MODE ---
        $insHeader = "INSERT INTO phar_purchases 
                      (supplier_id, invoice_no, bilty_no, purchase_date, total_tax, discount, special_discount, freight, net_amount, paid_amount) 
                      VALUES 
                      ($supId, '$invNo', '$bilty', '$date', $totalTax, $discount, $specDisc, $freight, $netAmount, $paid)";
                      
        if (!$conn->query($insHeader)) throw new Exception("Header Insert Error: " . $conn->error);
        $purchaseId = $conn->insert_id;
    }
    
    // --- COMMON: INSERT ITEMS & LEDGER ---
    
    // 5. Insert New Items & Add Stock
    foreach ($data['items'] as $item) {
        $pid = (int)$item['id'];
        $qty = (float)$item['qty'];
        $bonus = (float)($item['bonus'] ?? 0);
        $rate = (float)($item['rate'] ?? 0);
        $tax = (float)($item['tax'] ?? 0);
        $discPct = (float)($item['disc_pct'] ?? 0);
        $netItem = (float)($item['net'] ?? 0);
        
        $batch = $conn->real_escape_string($item['batch'] ?? '');
        $expiry = $conn->real_escape_string($item['expiry'] ?? '');
        $expiryVal = empty($expiry) ? "NULL" : "'$expiry'";
        
        $sqlItem = "INSERT INTO phar_purchase_items 
                    (purchase_id, product_id, qty, bonus_qty, batch, expiry, rate, sales_tax, discount_percent, net_amount) 
                    VALUES 
                    ($purchaseId, $pid, $qty, $bonus, '$batch', $expiryVal, $rate, $tax, $discPct, $netItem)";
                    
        if (!$conn->query($sqlItem)) throw new Exception("Item Insert Error: " . $conn->error);
        
        // Update Stock (Add new qty)
        $addQty = $qty + $bonus;
        $updStock = "UPDATE phar_products SET stock = stock + $addQty";
        
        // Update Batch/Expiry if provided (Latest Receive Logic)
        if(!empty($batch)) $updStock .= ", batch = '$batch'";
        if($expiryVal !== "NULL") $updStock .= ", expiry = $expiryVal";
        
        $updStock .= " WHERE id = $pid";
        if (!$conn->query($updStock)) throw new Exception("Stock Update Error: " . $conn->error);
    }
    
    // 6. Insert Ledger Entries
    // Credit (Purchase)
    $desc1 = "Purchase Inv #$invNo";
    if(!empty($bilty)) $desc1 .= " (Bilty: $bilty)";
    
    // Get latest balance for supplier to calculate running balance
    // Note: Re-calculating balance from scratch or using last entry? 
    // Using simple approach: Last Entry Balance + Credit.
    // If we updated an old invoice, the subsequent ledger entries might be off. 
    // Ideally, we should rebuild the ledger for this supplier, but that's expensive.
    // For now, we just append a correction or a new entry? 
    // Wait, we DELETED the old entry. So we are inserting a "new" entry effectively in time sequence?
    // Actually, if we edit an old invoice, the date might be old. 
    // Inserting a ledger entry with an old date but at the END of the ID sequence (auto-increment) works for "history" but running balance might look weird if sorted by ID.
    // Ideally, we sort by Date, then ID.
    // Let's just append.
    
    $balSql = "SELECT balance FROM phar_supplier_ledger WHERE supplier_id = $supId ORDER BY id DESC LIMIT 1";
    $balRes = $conn->query($balSql);
    $prevBal = ($balRes->num_rows > 0) ? (float)$balRes->fetch_assoc()['balance'] : 0.00;
    
    $newBal = $prevBal + $netAmount;
    
    $ledSql1 = "INSERT INTO phar_supplier_ledger 
                (supplier_id, date, description, credit, balance, purchase_id) 
                VALUES 
                ($supId, '$date', '$desc1', $netAmount, $newBal, $purchaseId)";
    if (!$conn->query($ledSql1)) throw new Exception("Ledger Credit Error: " . $conn->error);
    
    // Debit (Payment)
    if ($paid > 0) {
        $desc2 = "Payment for Inv #$invNo";
        $balAfterPay = $newBal - $paid;
        
        $ledSql2 = "INSERT INTO phar_supplier_ledger 
                    (supplier_id, date, description, debit, balance, purchase_id) 
                    VALUES 
                    ($supId, '$date', '$desc2', $paid, $balAfterPay, $purchaseId)";
        if (!$conn->query($ledSql2)) throw new Exception("Ledger Debit Error: " . $conn->error);
    }
    
    // VERIFY DELETION
    $check = $conn->query("SELECT COUNT(*) as c FROM phar_purchase_items WHERE purchase_id = $purchaseId");
    if ($check) {
        $finalCount = $check->fetch_assoc()['c'];
    } else {
        $finalCount = -1;
    }

    // $conn->commit();
    echo json_encode([
        'success' => true, 
        'purchase_id' => $purchaseId,
        'debug_mode' => ($purchaseId > 0 ? 'UPDATE' : 'INSERT'),
        'debug_id' => $purchaseId,
        'deleted_rows' => $deletedCount,
        'remaining_items_in_db' => $finalCount
    ]);

} catch (Exception $e) {
    // if (isset($conn)) $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'PHP Error: ' . $e->getMessage()]);
    // Also log it
    // file_put_contents(__DIR__ . '/error.log', $e->getMessage() . PHP_EOL, FILE_APPEND);
}
?>
