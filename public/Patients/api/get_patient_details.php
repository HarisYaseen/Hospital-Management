<?php
require_once '../../../functions/auth.php';
require_login();
require_once '../../../config/db.php';
$conn = db();

$type = isset($_GET['type']) ? $_GET['type'] : 'id';
$query = isset($_GET['query']) ? $_GET['query'] : '';

if (!empty($query)) {
    if ($type === 'name') {
        $stmt = $conn->prepare("SELECT * FROM patients WHERE name LIKE ? LIMIT 1");
        $param = "%$query%";
        $stmt->bind_param("s", $param);
    } else {
        $stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
        $stmt->bind_param("i", $query);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $patient = $result->fetch_assoc();
        $patient_id = $patient['id'];
        
        // Fetch visits (Order by ID DESC)
        $stmt2 = $conn->prepare("SELECT v.*, d.name as doctor_name, d.designation as doctor_designation FROM visits v LEFT JOIN phar_doctors d ON v.doctor_id = d.id WHERE v.patient_id = ? ORDER BY v.id DESC");
        $stmt2->bind_param("i", $patient_id);
        $stmt2->execute();
        $visits_res = $stmt2->get_result();
        $visits = [];
        while($v = $visits_res->fetch_assoc()) {
            $visits[] = $v;
        }
        $patient['visits'] = $visits;

        echo json_encode(['success' => true, 'data' => $patient]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Patient not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'No search query provided']);
}
?>
