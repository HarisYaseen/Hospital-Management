<?php
require_once '../auth.php';
// Only logged in admins can add users
if (!isset($_SESSION['user_id']) || !is_admin()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

require_once '../config/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!empty($data['username'])) {
        $user = $conn->real_escape_string($data['username']);
        $role = $conn->real_escape_string($data['role'] ?? 'staff');
        
        $permissions = isset($data['permissions']) ? json_encode($data['permissions']) : NULL;
        $permissions = $conn->real_escape_string($permissions);

        if (isset($data['id']) && !empty($data['id'])) {
            // UDPATE EXISTING USER
            $id = (int)$data['id'];
            
            // Password update is optional
            $passSql = "";
            if (!empty($data['password'])) {
                $hash = password_hash($data['password'], PASSWORD_DEFAULT);
                $passSql = ", password='$hash'";
            }

            $sql = "UPDATE users SET username='$user', role='$role', permissions='$permissions' $passSql WHERE id=$id";
            if ($conn->query($sql)) {
                 echo json_encode(['success' => true, 'message' => 'User updated']);
            } else {
                 http_response_code(500);
                 echo json_encode(['success' => false, 'message' => 'DB Error: ' . $conn->error]);
            }

        } else {
            // INSERT NEW USER
            if (empty($data['password'])) {
                echo json_encode(['success' => false, 'message' => 'Password required for new user']);
                exit();
            }

            // Check duplicate
            $check = $conn->query("SELECT id FROM users WHERE username = '$user'");
            if($check->num_rows > 0) {
                echo json_encode(['success' => false, 'message' => 'Username already exists']);
                exit();
            }

            $pass = $data['password'];
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO users (username, password, role, permissions) VALUES ('$user', '$hash', '$role', '$permissions')";
            
            if ($conn->query($sql)) {
                echo json_encode(['success' => true]);
            } else {
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'DB Error: ' . $conn->error]);
            }
        }

    } else {
        echo json_encode(['success' => false, 'message' => 'Missing fields']);
    }
}
?>
