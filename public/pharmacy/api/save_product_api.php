<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (isset($data['med_name'])) {
        // Collect and sanitize input
        // Allow ID to be auto-generated if not provided or 'New'
        $id = isset($data['id']) && $data['id'] !== 'New' ? $conn->real_escape_string($data['id']) : null;
        
        $med_name = $conn->real_escape_string($data['med_name']);
        $category = $conn->real_escape_string($data['category'] ?? 'General');
        $batch = $conn->real_escape_string($data['batch'] ?? '');
        $expiry = $conn->real_escape_string($data['expiry'] ?? '');
        $stock = (int)($data['stock'] ?? 0);
        $sale_price = (float)($data['sale_price'] ?? 0);

        // New Fields
        $barcode = $conn->real_escape_string($data['barcode'] ?? '');
        $company = $conn->real_escape_string($data['company'] ?? '');
        $distributor = $conn->real_escape_string($data['distributor'] ?? '');
        $purchase_price = (float)($data['purchase_price'] ?? 0);
        $advance_tax = (float)($data['advance_tax'] ?? 0);
        $gst = (float)($data['gst'] ?? 0);
        $sale_percentage = (float)($data['sale_percentage'] ?? 0);
        $opening_balance = (int)($data['opening_balance'] ?? 0);

        if ($id) {
            // Check if ID exists (Update)
            $check = $conn->query("SELECT id FROM phar_products WHERE id = '$id'");
            if ($check->num_rows > 0) {
                // Update
                $sql = "UPDATE phar_products SET 
                        med_name='$med_name', category='$category', batch='$batch', expiry='$expiry', 
                        stock='$stock', sale_price='$sale_price',
                        barcode='$barcode', company='$company', distributor='$distributor',
                        purchase_price='$purchase_price', advance_tax='$advance_tax', gst='$gst',
                        sale_percentage='$sale_percentage', opening_balance='$opening_balance'
                        WHERE id='$id'";
            } else {
                // Insert with specific ID
                $sql = "INSERT INTO phar_products 
                        (id, med_name, category, batch, expiry, stock, sale_price, barcode, company, distributor, purchase_price, advance_tax, gst, sale_percentage, opening_balance) 
                        VALUES ('$id', '$med_name', '$category', '$batch', '$expiry', '$stock', '$sale_price', '$barcode', '$company', '$distributor', '$purchase_price', '$advance_tax', '$gst', '$sale_percentage', '$opening_balance')";
            }
        } else {
            // New Insert (Auto Increment ID)
            $sql = "INSERT INTO phar_products 
                    (med_name, category, batch, expiry, stock, sale_price, barcode, company, distributor, purchase_price, advance_tax, gst, sale_percentage, opening_balance) 
                    VALUES ('$med_name', '$category', '$batch', '$expiry', '$stock', '$sale_price', '$barcode', '$company', '$distributor', '$purchase_price', '$advance_tax', '$gst', '$sale_percentage', '$opening_balance')";
        }

        if ($conn->query($sql)) {
            $new_id = $id ? $id : $conn->insert_id;
            echo json_encode(['success' => true, 'message' => 'Product saved', 'id' => $new_id]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Database Error: ' . $conn->error]);
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
    }
}
?>
