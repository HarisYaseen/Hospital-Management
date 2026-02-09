<?php require_once('Connections/smtlab_conn.php'); ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

// Basic security check
if (!isset($_SESSION['MM_Username'])) {
    die(json_encode(['status' => 'error', 'message' => 'Unauthorized']));
}

// Connect to main HMS database
$hms_conn = new mysqli('localhost', 'root', '', 'hms');
if ($hms_conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Auth Database Connection Failed']));
}

$password = isset($_POST['password']) ? $_POST['password'] : '';

// Verify against main HMS users table
// We look for any user with 'admin' role, or specifically ID 1 which is usually the root admin
$stmt = $hms_conn->prepare("SELECT password FROM users WHERE id = 1 AND LOWER(role) = 'admin' LIMIT 1");
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // In this system, passwords appear to be stored as plain text or simple values
    if ($password === $row['password']) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid password']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Admin account not found']);
}

$stmt->close();
$hms_conn->close();
?>
