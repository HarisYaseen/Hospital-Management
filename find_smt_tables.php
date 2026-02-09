<?php
$conn = new mysqli('localhost', 'root', '');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SELECT TABLE_SCHEMA, TABLE_NAME FROM information_schema.TABLES WHERE TABLE_NAME LIKE 'tbl_smt_%'");
while($row = $result->fetch_assoc()) {
    echo $row['TABLE_SCHEMA'] . "." . $row['TABLE_NAME'] . "\n";
}
$conn->close();
?>
