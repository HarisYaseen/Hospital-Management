<?php
require_once __DIR__ . '/../../../functions/auth.php';
require_login();
require_once __DIR__ . '/../../pharmacy/config/db.php';

header('Content-Type: application/json');

$sql = "SELECT * FROM phar_suppliers ORDER BY name ASC";
$result = $conn->query($sql);

$suppliers = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $suppliers[] = $row;
    }
}

echo json_encode($suppliers);
?>
