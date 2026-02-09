<?php
require_once __DIR__ . '/../config/db.php';

$invoices = [];

// Fetch Invoices
$sql = "SELECT *, id as inv_id, inv_date as date FROM phar_invoices ORDER BY inv_date DESC";
$result = $conn->query($sql);

if ($result) {
    while ($inv = $result->fetch_assoc()) {
        // Normalize fields to match previous JSON structure
        $inv['id'] = $inv['inv_id']; // Ensure ID key exists
        
        // Fetch Items for this invoice
        $inv_id = $conn->real_escape_string($inv['id']);
        $items_sql = "SELECT product_id as id, product_name as med_name, qty, sale_price FROM phar_invoice_items WHERE invoice_id = '$inv_id'";
        $items_result = $conn->query($items_sql);
        
        $inv['items'] = [];
        if ($items_result) {
            while ($item = $items_result->fetch_assoc()) {
                $item['qty'] = (int)$item['qty'];
                $item['sale_price'] = (float)$item['sale_price'];
                $inv['items'][] = $item;
            }
        }
        
        $invoices[] = $inv;
    }
}
?>
