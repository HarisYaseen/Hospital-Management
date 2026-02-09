<?php
require_once 'pharmacy/config/db.php';
$res = $conn->query("SHOW COLUMNS FROM settings");
$cols = [];
while($row = $res->fetch_assoc()) {
    $cols[] = $row['Field'];
}
$data = null;
$res2 = $conn->query("SELECT * FROM settings LIMIT 1");
if($res2) $data = $res2->fetch_assoc();

echo json_encode(['columns' => $cols, 'data' => $data]);
?>
