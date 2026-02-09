<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'] ?? '';
    $age   = $_POST['age'] ?? '';
    $notes = $_POST['notes'] ?? '';

    $stmt = $conn->prepare("INSERT INTO patients (name, age, notes) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $name, $age, $notes);
    $stmt->execute();

    echo "success";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $res = $conn->query("SELECT * FROM patients ORDER BY id DESC");
    $data = [];

    while($row = $res->fetch_assoc()){
        $data[] = $row;
    }

    echo json_encode($data);
}
?>
