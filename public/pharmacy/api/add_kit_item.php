<?php
// api/add_kit_item.php
require_once '../config/db.php';
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

$kit_id = (int)($input['kit_id'] ?? 0);
$product_id = (int)($input['product_id'] ?? 0);
$qty = (int)($input['qty'] ?? 1);

if(!$kit_id || !$product_id) {
    echo json_encode(['success'=>false, 'message'=>'Invalid IDs']);
    exit;
}

// Check if already exists
$check = $conn->query("SELECT id FROM phar_kit_details WHERE kit_id=$kit_id AND product_id=$product_id");
if($check && $check->num_rows > 0) {
    // Update qty
    $conn->query("UPDATE phar_kit_details SET qty = qty + $qty WHERE kit_id=$kit_id AND product_id=$product_id");
    require_once 'recalculate_kit.php';
    recalculate_kit_total($conn, $kit_id);
    echo json_encode(['success'=>true, 'message'=>'Quantity updated']);
} else {
    // Insert
    $stmt = $conn->prepare("INSERT INTO phar_kit_details (kit_id, product_id, qty) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $kit_id, $product_id, $qty);
    if($stmt->execute()) {
        require_once 'recalculate_kit.php';
        recalculate_kit_total($conn, $kit_id);
        echo json_encode(['success'=>true]);
    } else {
        echo json_encode(['success'=>false, 'message'=>$stmt->error]);
    }
}
?>
