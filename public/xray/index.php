<?php
$conn = new mysqli("localhost","root","","hms");
if($conn->connect_error) die("DB Error");

// Auto-create table if missing (Fixes Fatal Error)
$conn->query("CREATE TABLE IF NOT EXISTS xray_reports (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(255) NOT NULL,
    report TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

if(isset($_POST['add'])){
    $patient = $_POST['patient'];
    $report  = $_POST['report'];
    $conn->query("INSERT INTO xray_reports (patient_name,report) VALUES ('$patient','$report')");
}

$data = $conn->query("SELECT * FROM xray_reports ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>X-Ray</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3>🩻 X-Ray</h3>

<form method="post" class="mb-3">
  <input type="text" name="patient" class="form-control mb-2" placeholder="Patient Name" required>
  <textarea name="report" class="form-control mb-2" placeholder="X-Ray Report"></textarea>
  <button name="add" class="btn btn-dark">Save</button>
</form>

<table class="table table-bordered">
<tr><th>ID</th><th>Patient</th><th>Report</th><th>Date</th></tr>
<?php while($r=$data->fetch_assoc()): ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['patient_name'] ?></td>
<td><?= $r['report'] ?></td>
<td><?= $r['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
