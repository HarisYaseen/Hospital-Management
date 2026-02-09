<?php
$conn = new mysqli('localhost', 'root', '', 'hms');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT username, password FROM users WHERE id = 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "USER=" . $row['username'] . "\n";
    echo "PASS=" . $row['password'] . "\n";
} else {
    echo "Admin not found.";
}
$conn->close();
?>
