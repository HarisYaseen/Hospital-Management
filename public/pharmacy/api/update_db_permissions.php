<?php
require_once 'config/db.php';

$sql = "ALTER TABLE users ADD COLUMN permissions TEXT DEFAULT NULL";
if ($conn->query($sql) === TRUE) {
    echo "Column 'permissions' added successfully";
} else {
    echo "Error adding column: " . $conn->error;
}
?>
