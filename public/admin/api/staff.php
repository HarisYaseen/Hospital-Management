<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'] ?? '';
    $role  = $_POST['role'] ?? '';
    $phone = $_POST['phone'] ?? '';

    $stmt = $conn->prepare("INSERT INTO staff (name, role, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $role, $phone);
    $stmt->execute();

    echo "success";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $res = $conn->query("SELECT * FROM staff ORDER BY id DESC");
    $data = [];

    while($row = $res->fetch_assoc()){
        $data[] = $row;
    }

    echo json_encode($data);
}
?>
