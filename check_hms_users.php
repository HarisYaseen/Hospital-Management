<?php
$conn = new mysqli('localhost', 'root', '', 'hms');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT * FROM users WHERE username IN ('Lab', 'Reg', 'lab', 'reg')";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "User: " . $row['username'] . " | Role: " . $row['role'] . "\n";
    }
} else {
    echo "No results found.\n";
}
$conn->close();
?>
