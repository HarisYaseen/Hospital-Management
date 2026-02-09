<?php
require_once __DIR__ . '/../../../functions/auth.php';
require_login();
require_once __DIR__ . '/../../pharmacy/config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Debug POST for troubleshooting
    file_put_contents(__DIR__ . '/debug_post.txt', print_r($_POST, true));

    $action = $_POST['action'] ?? '';

    // Ensure settings table has a row. If not, create a default one.
    $check = $conn->query("SELECT id FROM settings LIMIT 1");
    if ($check && $check->num_rows > 0) {
        $row = $check->fetch_assoc();
        $id = (int)$row['id'];
    } else {
        // Insert a default row so subsequent updates work
        $conn->query("INSERT INTO settings (hospital_name, hospital_phone, hospital_address, hospital_logo) VALUES ('', '', '', '')");
        $id = $conn->insert_id;
    }

    // Helper to escape
    $esc = function($v) use ($conn) { return $conn->real_escape_string($v); };

    if ($action === 'save_hospital') {
        $name = $esc($_POST['hospital_name'] ?? '');
        $phone = $esc($_POST['hospital_phone'] ?? '');
        $addr = $esc($_POST['hospital_address'] ?? '');

        $updates = [];
        $updates[] = "hospital_name = '$name'";
        $updates[] = "hospital_phone = '$phone'";
        $updates[] = "hospital_address = '$addr'";

        // Handle Logo upload
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            // Path relative to this file (public/Settings/api) -> public/uploads/logo
            $targetDir = __DIR__ . '/../../uploads/logo/';
            
            if (!file_exists($targetDir)) {
                if (!mkdir($targetDir, 0777, true)) {
                    file_put_contents(__DIR__ . '/debug_upload_err.txt', "Failed to create dir: $targetDir");
                }
            }

            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            // Basic validation
            if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $filename = "logo_" . time() . "." . $ext;
                $targetFile = $targetDir . $filename;

                if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetFile)) {
                    $logoPath = 'public/uploads/logo/' . $filename; // path stored in DB
                    $logoPath = $esc($logoPath);
                    $updates[] = "hospital_logo = '$logoPath'";
                } else {
                    file_put_contents(__DIR__ . '/debug_upload_err.txt', "Failed to move file to: $targetFile");
                }
            }
        }

        $sql = "UPDATE settings SET " . implode(', ', $updates) . " WHERE id = $id";

    } elseif ($action === 'save_printers') {
        $inv_printer = $esc($_POST['invoice_printer'] ?? '');
        $lab_printer = $esc($_POST['lab_printer'] ?? '');
        $lab_receipt_printer = $esc($_POST['lab_receipt_printer'] ?? '');
        $pharmacy_report_printer = $esc($_POST['pharmacy_report_printer'] ?? '');
        $opd_printer = $esc($_POST['opd_printer'] ?? '');
        $doctor_printer = $esc($_POST['doctor_printer'] ?? '');
        $chrome_path = $esc($_POST['chrome_path'] ?? '');

        $inv_format = $esc($_POST['invoice_format'] ?? 'a4');
        $lab_format = $esc($_POST['lab_format'] ?? 'a4');
        $lab_receipt_format = $esc($_POST['lab_receipt_format'] ?? 'a4');
        $pharmacy_report_format = $esc($_POST['pharmacy_report_format'] ?? 'a4');
        $opd_format = $esc($_POST['opd_format'] ?? 'a4');
        $doctor_format = $esc($_POST['doctor_format'] ?? 'a4');

        $sql = "UPDATE settings SET 
                invoice_printer = '$inv_printer',
                lab_printer = '$lab_printer',
                lab_receipt_printer = '$lab_receipt_printer',
                pharmacy_report_printer = '$pharmacy_report_printer',
                opd_printer = '$opd_printer',
                doctor_printer = '$doctor_printer',
                chrome_path = '$chrome_path',
                invoice_format = '$inv_format',
                lab_format = '$lab_format',
                lab_receipt_format = '$lab_receipt_format',
                pharmacy_report_format = '$pharmacy_report_format',
                opd_format = '$opd_format',
                doctor_format = '$doctor_format'
                WHERE id = $id";

    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        exit;
    }

    // Write SQL and errors to debug files to help troubleshooting
    file_put_contents(__DIR__ . '/debug_sql.txt', $sql . "\n");
    $ok = $conn->query($sql);
    $debugInfo = [
        'success' => (bool)$ok,
        'error' => $conn->error,
        'affected_rows' => $conn->affected_rows,
        'sql' => $sql
    ];
    file_put_contents(__DIR__ . '/debug_result.txt', print_r($debugInfo, true));

    if ($ok) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error, 'sql' => $sql]);
    }
}
?>
