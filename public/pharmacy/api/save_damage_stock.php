<?php
require_once '../../../functions/auth.php';
require_login();
require_once '../config/db.php';
// $conn is already defined in config/db.php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $record_id = $_POST['record_id'] ?? '';
    $product_id = $_POST['product_id'] ?? '';
    $quantity = $_POST['quantity'] ?? 0;
    $reason = $_POST['reason'] ?? '';
    $description = $_POST['description'] ?? '';

    if (empty($product_id) || empty($quantity) || empty($reason)) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
        exit;
    }

    if (!empty($record_id)) {
        // Update existing record
        $stmt = $conn->prepare("UPDATE damage_stock SET product_id = ?, quantity = ?, reason = ?, description = ? WHERE id = ?");
        $stmt->bind_param("iissi", $product_id, $quantity, $reason, $description, $record_id);
    } else {
        // Insert new record
        $stmt = $conn->prepare("INSERT INTO damage_stock (product_id, quantity, reason, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $product_id, $quantity, $reason, $description);
    }

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Record saved successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error saving record: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
