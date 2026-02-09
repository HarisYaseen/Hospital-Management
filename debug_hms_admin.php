<?php
$conn = new mysqli('localhost', 'root', '', 'hms');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

echo "--- HMS USER TABLE AUDIT ---\n";
// Describe table structure
$res = $conn->query("DESCRIBE users");
if($res) {
    while($row = $res->fetch_assoc()) {
        echo "Field: " . $row['Field'] . " | Type: " . $row['Type'] . "\n";
    }
}

echo "--- ADMIN USER RECORD ---\n";
// Find admin user (case insensitive)
$sql = "SELECT id, username, role, password FROM users WHERE LOWER(role) LIKE '%admin%' LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . " | Username: " . $row['username'] . " | Role: " . $row['role'] . " | Pass (First 10): " . substr($row['password'], 0, 10) . "...\n";
    }
} else {
    echo "No admin user found in 'users' table.\n";
}
$conn->close();
?>
