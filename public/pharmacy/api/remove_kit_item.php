<?php
// api/remove_kit_item.php
require_once '../config/db.php';
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

$detail_id = (int)($input['detail_id'] ?? 0);

if(!$detail_id) {
    echo json_encode(['success'=>false]);
    exit;
}

// Need kit_id to recalculate
$get_kit = $conn->query("SELECT kit_id FROM phar_kit_details WHERE id=$detail_id");
$kit_id = 0;
if($get_kit && $r = $get_kit->fetch_assoc()) {
    $kit_id = $r['kit_id'];
}

if($conn->query("DELETE FROM phar_kit_details WHERE id=$detail_id")) {
    if($kit_id) {
        require_once 'recalculate_kit.php';
        recalculate_kit_total($conn, $kit_id);
    }
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false, 'message'=>$conn->error]);
}
?>
