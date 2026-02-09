<?php
require_once '../Connections/smtlab_conn.php';

$term = isset($_GET['term']) ? $_GET['term'] : '';

if (strlen($term) < 2) {
    echo json_encode([]);
    exit;
}

// Search in the main HMS 'patients' table
$query1 = "SELECT id, name, age, gender, contact, address FROM patients WHERE name LIKE ? OR contact LIKE ? LIMIT 5";
$stmt1 = $smtlab_conn->prepare($query1);
$searchTerm = "%$term%";
$stmt1->bind_param("ss", $searchTerm, $searchTerm);
$stmt1->execute();
$result1 = $stmt1->get_result();

$patients = [];
while ($row = $result1->fetch_assoc()) {
    $patients[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'age' => $row['age'],
        'gender' => ($row['gender'] == 'Male' || $row['gender'] == 'M') ? 'M' : (($row['gender'] == 'Female' || $row['gender'] == 'F') ? 'F' : ''),
        'contact' => $row['contact'],
        'address' => $row['address'],
        'source' => 'HMS'
    ];
}

// Search in the lab's 'tbl_smt_patient' table
$query2 = "SELECT pntId, pntName, pntAge, pntGender, pntContactNo, pntAddress FROM tbl_smt_patient WHERE pntName LIKE ? OR pntContactNo LIKE ? LIMIT 5";
$stmt2 = $smtlab_conn->prepare($query2);
$stmt2->bind_param("ss", $searchTerm, $searchTerm);
$stmt2->execute();
$result2 = $stmt2->get_result();

while ($row = $result2->fetch_assoc()) {
    $patients[] = [
        'id' => $row['pntId'],
        'name' => $row['pntName'],
        'age' => $row['pntAge'],
        'gender' => $row['pntGender'],
        'contact' => $row['pntContactNo'],
        'address' => $row['pntAddress'],
        'source' => 'LAB'
    ];
}

echo json_encode($patients);
?>
