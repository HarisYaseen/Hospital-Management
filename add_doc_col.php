<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli('127.0.0.1', 'root', '', 'hms');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$sql = "ALTER TABLE tbl_smt_visit ADD COLUMN docId INT DEFAULT 0";
if($conn->query($sql)) {
    echo "Column docId added successfully";
} else {
    echo "Error adding column (might exist): " . $conn->error;
}
?>
