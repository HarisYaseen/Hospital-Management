<?php
$conn = new mysqli("localhost","root","","hms");
if($conn->connect_error) die("DB Error");

// Auto-create table if missing (Fixes Fatal Error)
$conn->query("CREATE TABLE IF NOT EXISTS ot_operations (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(255) NOT NULL,
    operation_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

if(isset($_POST['add'])){
    $patient = $_POST['patient'];
    $surgery = $_POST['surgery'];
    $conn->query("INSERT INTO ot_operations (patient_name,operation_name) VALUES ('$patient','$surgery')");
}

$data = $conn->query("SELECT * FROM ot_operations ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Operation Theater</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3>🏥 Operation Theater</h3>

<form method="post" class="mb-3">
  <input type="text" name="patient" class="form-control mb-2" placeholder="Patient Name" required>
  <input type="text" name="surgery" class="form-control mb-2" placeholder="Operation Name" required>
  <button name="add" class="btn btn-danger">Save</button>
</form>

<table class="table table-bordered">
<tr><th>ID</th><th>Patient</th><th>Operation</th><th>Date</th></tr>
<?php while($r=$data->fetch_assoc()): ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['patient_name'] ?></td>
<td><?= $r['operation_name'] ?></td>
<td><?= $r['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
