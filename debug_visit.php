<?php
require_once 'config/db.php';
$conn = db();

$patient_id = 5;
echo "<h1>Debug Data for Patient ID: $patient_id</h1>";

// 1. Check Patient
$res = $conn->query("SELECT * FROM patients WHERE id = $patient_id");
echo "<h2>Patient Details:</h2><pre>";
print_r($res->fetch_assoc());
echo "</pre>";

// 2. Check Visits
$res2 = $conn->query("SELECT v.*, d.name as doctor_name FROM visits v LEFT JOIN phar_doctors d ON v.doctor_id = d.id WHERE v.patient_id = $patient_id ORDER BY v.id DESC");
echo "<h2>Visits (Order by ID DESC):</h2><pre>";
while($row = $res2->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";

// 3. Check All Doctors
$res3 = $conn->query("SELECT id, name, designation FROM phar_doctors");
echo "<h2>All Doctors:</h2><pre>";
while($row = $res3->fetch_assoc()) {
    print_r($row);
}
echo "</pre>";
?>
