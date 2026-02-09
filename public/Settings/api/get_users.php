<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../../config/db.php';
$conn = db();

$role = $_GET['role'] ?? '';

if (!$role) {
    echo json_encode([]);
    exit;
}

// Map role names for compatibility (laboratory -> lab, etc.)
$roleMap = [
    'laboratory' => ['laboratory', 'lab'],
    'lab' => ['laboratory', 'lab'],
    'account' => ['account', 'accounts'],
    'accounts' => ['account', 'accounts'],
    'doctor' => ['doctor', 'doctors'],
    'doctors' => ['doctor', 'doctors']
];

// Get search terms for this role
$searchTerms = $roleMap[$role] ?? [$role];

// Build query with multiple LIKE conditions
$conditions = [];
$params = [];
$types = '';

foreach ($searchTerms as $term) {
    $conditions[] = "role LIKE ?";
    $params[] = "%$term%";
    $types .= 's';
}

$sql = "SELECT id, username, password, role, permissions FROM users WHERE (" . implode(' OR ', $conditions) . ") ORDER BY id ASC";
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }

    echo json_encode($users);
} else {
    echo json_encode(['error' => 'Query failed: ' . $conn->error]);
}
?>
