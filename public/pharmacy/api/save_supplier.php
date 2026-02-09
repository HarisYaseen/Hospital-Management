<?php
require_once __DIR__ . '/../../../functions/auth.php';
require_login();
require_once __DIR__ . '/../../pharmacy/config/db.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$name = $conn->real_escape_string($data['name'] ?? '');
$contact = $conn->real_escape_string($data['contact'] ?? '');
$address = $conn->real_escape_string($data['address'] ?? '');

if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Supplier Name is required']);
    exit;
}

$sql = "INSERT INTO phar_suppliers (name, contact, address) VALUES ('$name', '$contact', '$address')";

if ($conn->query($sql)) {
    $id = $conn->insert_id;
    echo json_encode(['success' => true, 'id' => $id, 'name' => $name]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
?>
