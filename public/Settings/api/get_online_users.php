<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../../../config/db.php';

$conn = db();

// How many minutes of inactivity still counts as "online"
$windowMinutes = isset($_GET['minutes']) ? (int)$_GET['minutes'] : 5;
if ($windowMinutes <= 0) {
    $windowMinutes = 5;
}

// Return users whose last activity is within the window
$sql = "SELECT 
            user_id,
            username,
            role,
            ip_address,
            login_time,
            last_activity,
            TIMESTAMPDIFF(SECOND, login_time, last_activity) AS online_seconds
        FROM user_sessions
        WHERE last_activity >= (NOW() - INTERVAL ? MINUTE)
        ORDER BY last_activity DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $windowMinutes);
$stmt->execute();
$res = $stmt->get_result();

$rows = [];
while ($row = $res->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode([
    'success' => true,
    'window_minutes' => $windowMinutes,
    'users' => $rows
]);
