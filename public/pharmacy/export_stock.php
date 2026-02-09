<?php
// Load shared data
require_once 'includes/products_db.php';

// Set headers to force download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=stock_export_' . date('Y-m-d_H-i-s') . '.csv');

// Create a file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Output the column headings matching User Request
// Item Code, Barcode, Company, Expiry Date, Received, Return, Transfer Out, 
// Item Name, Group, Distributor, Opening Balance, Issued, Transfer In, 
// In Hand, Purchase Price, Advance Tax, GST, Sale Percentage, Sale Price
$headers = array(
    'Item Code', 'Barcode', 'Company', 'Expiry Date', 'Received', 'Return', 'Transfer Out',
    'Item Name', 'Group', 'Distributor', 'Opening Balance', 'Issued', 'Transfer In',
    'In Hand', 'Purchase Price', 'Advance Tax', 'GST', 'Sale Percentage', 'Sale Price'
);
fputcsv($output, $headers);

// Loop over the products and output each row
foreach ($products as $row) {
    // Data Mapping
    $id = $row['id'];
    $barcode = isset($row['barcode']) ? $row['barcode'] : '';
    $company = isset($row['company']) ? $row['company'] : '';
    $expiry = isset($row['expiry']) ? $row['expiry'] : '';
    
    // Stock Movements - Can be updated if you implement a transaction ledger later
    $received = 0;
    $return = 0;
    $transfer_out = 0;
    
    $name = $row['med_name'];
    $group = isset($row['category']) ? $row['category'] : 'General';
    $distributor = isset($row['distributor']) ? $row['distributor'] : '';
    
    // Financials
    $in_hand = (int)$row['stock'];
    $opening_balance = isset($row['opening_balance']) ? $row['opening_balance'] : 0;
    $issued = 0; // Needs ledger implementation
    $transfer_in = 0; // Needs ledger implementation
    
    $sale_price = (float)$row['sale_price'];
    
    $purchase_price = isset($row['purchase_price']) ? (float)$row['purchase_price'] : 0.00;
    $advance_tax = isset($row['advance_tax']) ? (float)$row['advance_tax'] : 0.00;
    $gst = isset($row['gst']) ? (float)$row['gst'] : 0.00;
    $sale_percentage = isset($row['sale_percentage']) ? (float)$row['sale_percentage'] : 30.00;

    fputcsv($output, array(
        $id,
        $barcode,
        $company,
        $expiry,
        $received,
        $return,
        $transfer_out,
        $name,
        $group,
        $distributor,
        $opening_balance,
        $issued,
        $transfer_in,
        $in_hand,
        number_format($purchase_price, 2, '.', ''),
        number_format($advance_tax, 2, '.', ''),
        number_format($gst, 2, '.', ''),
        $sale_percentage,
        number_format($sale_price, 2, '.', '')
    ));
}

fclose($output);
exit();
?>
