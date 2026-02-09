<?php
require_once __DIR__ . '/../../pharmacy/config/db.php';
header('Content-Type: application/json');

// $conn is initialized in db.php
if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}
$res = $conn->query("SELECT * FROM settings LIMIT 1");
if ($res && $res->num_rows > 0) {
    echo json_encode($res->fetch_assoc());
} else {
    echo json_encode(['hospital_name' => '', 'hospital_address' => '', 'hospital_phone' => '', 'hospital_logo' => '']);
}
?>
