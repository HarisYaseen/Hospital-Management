<?php
// Debug page: shows current session and users permissions
require_once __DIR__ . '/../functions/auth.php';
require_login();
// only admin may view
if (!is_admin()) {
    header('HTTP/1.1 403 Forbidden');
    echo "Access denied. Admin only.";
    exit;
}
require_once __DIR__ . '/../config/db.php';
$conn = db();

header('Content-Type: text/plain');
echo "=== SESSION ===\n";
print_r($_SESSION);

echo "\n=== USERS (id,username,role,permissions) ===\n";
$res = $conn->query("SELECT id, username, role, permissions FROM users ORDER BY id ASC");
while ($row = $res->fetch_assoc()) {
    echo "ID: {$row['id']}\n";
    echo "Username: {$row['username']}\n";
    echo "Role: {$row['role']}\n";
    echo "Permissions: {$row['permissions']}\n";
    echo "----------------------\n";
}

?>
