<?php
$conn = new mysqli('localhost', 'root', '', 'hms');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SHOW TABLES LIKE 'tbl_smt_users'");
if ($result->num_rows > 0) {
    echo "TABLE_EXISTS";
} else {
    echo "TABLE_NOT_FOUND";
}
$conn->close();
?>
