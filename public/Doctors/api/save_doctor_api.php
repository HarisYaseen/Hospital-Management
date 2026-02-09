<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../../config/db.php';
$conn = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (isset($data['name']) && isset($data['designation'])) {
        $name = $conn->real_escape_string($data['name']);
        $designation = $conn->real_escape_string($data['designation']);

        // Generate ID
        $result = $conn->query("SELECT COUNT(*) as count FROM phar_doctors");
        $row = $result->fetch_assoc();
        $count = $row['count'] + 1;
        $newId = 'D' . str_pad($count, 3, '0', STR_PAD_LEFT);

        // Check availability just in case
        while($conn->query("SELECT id FROM phar_doctors WHERE id='$newId'")->num_rows > 0) {
             $count++;
             $newId = 'D' . str_pad($count, 3, '0', STR_PAD_LEFT);
        }

        $sql = "INSERT INTO phar_doctors (id, name, designation) VALUES ('$newId', '$name', '$designation')";

        if ($conn->query($sql)) {
            echo json_encode(['success' => true, 'message' => 'Doctor saved', 'doctor' => ['id' => $newId, 'name' => $data['name'], 'designation' => $data['designation']]]);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Database Error: ' . $conn->error]);
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
}
?>
