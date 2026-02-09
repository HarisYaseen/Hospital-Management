<?php
require_once __DIR__ . '/../../../config/db.php';
$conn = db();

$patients = [];
// Join patients, visits, and doctors to get the data expected by Doctors/index.php
// Expected keys: id, name, disease, ref_by (doctor name)
$sql = "SELECT p.id, p.name, v.symptoms as disease, d.name as ref_by 
        FROM patients p 
        JOIN visits v ON p.id = v.patient_id 
        JOIN phar_doctors d ON v.doctor_id = d.id 
        ORDER BY v.visit_date DESC";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }
}
?>
