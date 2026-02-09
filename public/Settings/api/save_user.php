<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../../config/db.php';
$conn = db();

// Read raw input (JSON expected)
$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
file_put_contents(__DIR__ . '/debug_save_user_post.txt', "RAW:\n" . $raw . "\n\nPARSED:\n" . print_r($input, true));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($input['username'] ?? '');
    $password = $input['password'] ?? '';
    $roles = $input['role'] ?? [];
    $permissions = $input['permissions'] ?? [];
    $permJson = json_encode($permissions);
    $id = (int)($input['id'] ?? 0);

    if (is_array($roles)) {
        $roleStr = implode(',', $roles);
    } else {
        $roleStr = $roles;
    }

    if (!$username || (!$id && !$password)) {
        echo json_encode(['success' => false, 'message' => 'Username and Password (for new users) are required']);
        exit;
    }

    if ($id) {
        // Update
        if ($password) {
            // Hash password for updates
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username=?, password=?, role=?, permissions=? WHERE id=?");
            $stmt->bind_param("ssssi", $username, $hashedPassword, $roleStr, $permJson, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username=?, role=?, permissions=? WHERE id=?");
            $stmt->bind_param("sssi", $username, $roleStr, $permJson, $id);
        }
    } else {
        // Insert - Check for existing username (case-insensitive)
        $check = $conn->prepare("SELECT id FROM users WHERE LOWER(TRIM(username)) = LOWER(TRIM(?))");
        $check->bind_param("s", $username);
        $check->execute();
        $checkRes = $check->get_result();
        if ($checkRes && $checkRes->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Username already exists']);
            exit;
        }

        // Hash the password before inserting
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role, permissions) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $hashedPassword, $roleStr, $permJson);
    }

    $ok = false;
    if ($stmt) {
        $ok = $stmt->execute();
    }

    // Debugging info
    $dbg = [
        'ok' => (bool)$ok,
        'error' => $conn->error,
        'affected_rows' => $stmt->affected_rows ?? null,
        'insert_id' => $conn->insert_id ?? null
    ];
    file_put_contents(__DIR__ . '/debug_save_user_result.txt', print_r($dbg, true));

    if ($ok) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => ($conn->error ?: 'Database error')]);
    }
}
?>
