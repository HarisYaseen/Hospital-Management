<?php
// api/get_kit_items.php
require_once '../config/db.php';
header('Content-Type: application/json');

$kit_id = (int)($_GET['kit_id'] ?? 0);

if(!$kit_id) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT kd.id as detail_id, kd.qty, p.id as product_id, p.med_name, p.sale_price 
        FROM phar_kit_details kd
        JOIN phar_products p ON kd.product_id = p.id
        WHERE kd.kit_id = $kit_id"; // Fixed FK logic

// Assuming kit_id refers to the PARENT product (the Kit itself)
// And product_id refers to the CHILD product (the Item inside)

$res = $conn->query($sql);
$items = [];
while($row = $res->fetch_assoc()) {
    $items[] = $row;
}

echo json_encode($items);
?>
