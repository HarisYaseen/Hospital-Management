<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../../functions/auth.php';
require_login();
require_once __DIR__ . '/../../../config/db.php';
$conn = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    $id = (int)($input['id'] ?? 0);
    $oldPassword = $input['old_password'] ?? '';
    $newPassword = $input['password'] ?? '';

    if (!$id || !$newPassword) {
        echo json_encode(['success' => false, 'message' => 'User ID and New Password are required']);
        exit;
    }

    // Fetch user
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit;
    }

    $stored = $user['password'];

    // If current session user is admin, allow change without old password
    $allow = false;
    if (function_exists('is_admin') && is_admin()) {
        $allow = true;
    } else {
        // require old password and verify
        if ($oldPassword) {
            if (password_verify($oldPassword, $stored) || $oldPassword === $stored) {
                $allow = true;
            }
        }
    }

    if (!$allow) {
        echo json_encode(['success' => false, 'message' => 'Incorrect Old Password or insufficient permissions']);
        exit;
    }

    // Update password (stored as plain text to match existing app behavior)
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $newPassword, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
}
?>
