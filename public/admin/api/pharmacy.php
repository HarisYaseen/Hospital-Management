<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $med   = $_POST['name'] ?? '';
    $stock = $_POST['stock'] ?? 0;

    $stmt = $conn->prepare("INSERT INTO pharmacy (med_name, stock) VALUES (?, ?)");
    $stmt->bind_param("si", $med, $stock);
    $stmt->execute();

    echo "success";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $res = $conn->query("SELECT * FROM pharmacy ORDER BY id DESC");
    $data = [];

    while($row = $res->fetch_assoc()){
        $data[] = $row;
    }

    echo json_encode($data);
}
?>
