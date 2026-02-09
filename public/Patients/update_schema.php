<?php
require_once '../../config/db.php';
$conn = db();

$sql = "SHOW COLUMNS FROM visits LIKE 'doctor_id'";
$result = $conn->query($sql);

if ($result && $result->num_rows == 0) {
    $alter = "ALTER TABLE visits ADD COLUMN doctor_id INT AFTER patient_id";
    if ($conn->query($alter)) {
        echo "Successfully added doctor_id to visits table.";
    } else {
        echo "Error adding column: " . $conn->error;
    }
} else {
    echo "doctor_id column already exists.";
}
?>
