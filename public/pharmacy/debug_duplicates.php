<?php
require_once 'config/db.php';
header('Content-Type: text/plain');

echo "--- Checking for Duplicate Invoices ---\n";
$sql = "SELECT invoice_no, COUNT(*) as c, GROUP_CONCAT(id) as ids FROM phar_purchases GROUP BY invoice_no HAVING c > 1";
$res = $conn->query($sql);
if($res->num_rows > 0) {
    while($r = $res->fetch_assoc()) {
        echo "Invoice: " . $r['invoice_no'] . " (Count: " . $r['c'] . ") IDs: " . $r['ids'] . "\n";
        
        // Detail for these IDs
        $ids = $r['ids'];
        $det = $conn->query("SELECT id, supplier_id, net_amount, purchase_date FROM phar_purchases WHERE id IN ($ids)");
        while($d = $det->fetch_assoc()){
            echo "   -> ID: " . $d['id'] . " | Sup: " . $d['supplier_id'] . " | Amt: " . $d['net_amount'] . " | Date: " . $d['purchase_date'] . "\n";
        }
    }
} else {
    echo "No duplicates found.\n";
}
?>
