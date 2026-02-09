<?php
require_once '../../config/db.php';
$conn = db();

$sql = "SHOW COLUMNS FROM phar_doctors";
$result = $conn->query($sql);

if ($result) {
    echo "Columns in phar_doctors:<br>";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . "<br>";
    }
} else {
    echo "Error: " . $conn->error;
}
?>
