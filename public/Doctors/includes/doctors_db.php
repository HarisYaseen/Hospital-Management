<?php
require_once __DIR__ . '/../../../config/db.php';
$conn = db();


$doctors = [];
$sql = "SELECT * FROM phar_doctors ORDER BY id ASC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $doctors[] = $row;
    }
}
?>
