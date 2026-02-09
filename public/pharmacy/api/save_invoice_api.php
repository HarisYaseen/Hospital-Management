<?php
ob_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (isset($data['items']) && !empty($data['items'])) {
        $inv_id = $conn->real_escape_string($data['id'] ?? 'INV-' . time());
        $patient_id = $conn->real_escape_string($data['patient_id'] ?? '');
        $patient_name = $conn->real_escape_string($data['patient_name'] ?? '');
        $doctor = $conn->real_escape_string($data['doctor'] ?? '');
        $hospital = $conn->real_escape_string($data['hospital'] ?? '');
        $total = (float)$data['total'];
        
        // Start Transaction
        $conn->begin_transaction();

        try {
            // Check if exist
            $check = $conn->query("SELECT id FROM phar_invoices WHERE id = '$inv_id'");
            $is_update = ($check && $check->num_rows > 0);
            
            if ($is_update) {
                // Update Invoice
                $sql = "UPDATE phar_invoices SET patient_id='$patient_id', patient_name='$patient_name', doctor='$doctor', hospital='$hospital', total_amount='$total', discount='" . ($data['discount'] ?? 0) . "' WHERE id='$inv_id'";
                if(!$conn->query($sql)) throw new Exception("Update Header Fail: " . $conn->error);
                
                // 1. Fetch old items
                $old_verify = $conn->query("SELECT product_id, qty FROM phar_invoice_items WHERE invoice_id='$inv_id'");
                while($old_row = $old_verify->fetch_assoc()){
                    $o_pid = (int)$old_row['product_id'];
                    $o_qty = (int)$old_row['qty'];
                    $conn->query("UPDATE phar_products SET stock = stock + $o_qty WHERE id = $o_pid");
                }
                // 2. Delete old items
                $conn->query("DELETE FROM phar_invoice_items WHERE invoice_id='$inv_id'");
            } else {
                // New Invoice
                // SAFETY: Remove any orphaned items that might exist from a previous deleted invoice
                $conn->query("DELETE FROM phar_invoice_items WHERE invoice_id='$inv_id'");

                $sql = "INSERT INTO phar_invoices (id, patient_id, patient_name, doctor, hospital, total_amount, discount) VALUES ('$inv_id', '$patient_id', '$patient_name', '$doctor', '$hospital', '$total', '" . ($data['discount'] ?? 0) . "')";
                if(!$conn->query($sql)) throw new Exception("Insert Header Fail: " . $conn->error);
            }

            // Insert Items
            foreach ($data['items'] as $item) {
                $p_id = (int)$item['id'];
                $p_name = $conn->real_escape_string($item['med_name']);
                $qty = (int)$item['qty'];
                $price = (float)$item['sale_price'];
                $line_total = $qty * $price;

                $sql_item = "INSERT INTO phar_invoice_items (invoice_id, product_id, product_name, qty, sale_price, total_price) VALUES ('$inv_id', $p_id, '$p_name', $qty, $price, $line_total)";
                if(!$conn->query($sql_item)) throw new Exception("Insert Item Fail: " . $conn->error);

                // Deduct Stock
                $conn->query("UPDATE phar_products SET stock = stock - $qty WHERE id = $p_id");
            }

            $conn->commit();
            file_put_contents('debug_invoice.txt', date('Y-m-d H:i:s') . " - Success: $inv_id\n", FILE_APPEND);
            
            ob_clean();
            echo json_encode(['success' => true, 'message' => 'Invoice saved', 'invoice_id' => $inv_id]);

        } catch (Exception $e) {
            $conn->rollback();
            file_put_contents('debug_invoice.txt', date('Y-m-d H:i:s') . " - Error: " . $e->getMessage() . "\n", FILE_APPEND);
            ob_clean(); 
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Transaction Failed: ' . $e->getMessage()]);
        }
        
    } else {
        ob_clean();
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
    }
}
?>
