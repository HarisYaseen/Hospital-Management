<?php
// api/save_new_kit.php
require_once '../config/db.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if(!$input || !isset($input['name'])) {
    echo json_encode(['success'=>false, 'message'=>'Invalid input']);
    exit;
}

$name = $conn->real_escape_string($input['name']);
$price = 0; // Dynamic pricing: starts at 0
$stock = (int)($input['stock'] ?? 10);

// is_kit = 1
$sql = "INSERT INTO phar_products (med_name, sale_price, stock, is_kit) VALUES ('$name', '$price', '$stock', 1)";

if($conn->query($sql)) {
    echo json_encode(['success'=>true, 'id'=>$conn->insert_id]);
} else {
    echo json_encode(['success'=>false, 'message'=>$conn->error]);
}
?>
