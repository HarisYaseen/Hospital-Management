<?php
require_once __DIR__ . '/../config/db.php';

$patients = [];
$sql = "SELECT * FROM phar_patients ORDER BY name ASC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }
}

// Helper function
function get_all_patients() {
    global $patients;
    return $patients;
}
?>
