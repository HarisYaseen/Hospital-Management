<?php
require_once 'config/db.php';
$conn = db();

echo "Running Migration...<br>";

// 1. Alter visits table
$sql = "ALTER TABLE visits MODIFY COLUMN doctor_id VARCHAR(50)";
if ($conn->query($sql)) {
    echo "SUCCESS: visits.doctor_id changed to VARCHAR(50).<br>";
} else {
    echo "ERROR: " . $conn->error . "<br>";
}

// 2. Clear old corrupt data (optional but recommended for testing)
$sql2 = "UPDATE visits SET doctor_id = NULL";
if ($conn->query($sql2)) {
    echo "SUCCESS: Cleared old visits data for clean testing.<br>";
} else {
    echo "ERROR: " . $conn->error . "<br>";
}

echo "Migration Finished.";
?>
