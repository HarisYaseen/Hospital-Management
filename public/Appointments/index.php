<?php
$conn = new mysqli("localhost", "root", "", "hms");
if($conn->connect_error) die("DB Error");

// Auto-create table if missing (Fixes Fatal Error)
$conn->query("CREATE TABLE IF NOT EXISTS appointments (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(255) NOT NULL,
    appointment_date VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $date = $_POST['date'];
    $conn->query("INSERT INTO appointments (patient_name, appointment_date) VALUES ('$name','$date')");
}

$data = $conn->query("SELECT * FROM appointments ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Appointments</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-4">
<h3>📅 Appointments</h3>

<form method="post" class="form-inline mb-3">
  <input type="text" name="name" class="form-control mr-2" placeholder="Patient Name" required>
  <input type="date" name="date" class="form-control mr-2" required>
  <button name="add" class="btn btn-info">Add</button>
</form>

<table class="table table-bordered">
<tr><th>ID</th><th>Patient</th><th>Date</th></tr>
<?php while($r=$data->fetch_assoc()): ?>
<tr>
  <td><?= $r['id'] ?></td>
  <td><?= $r['patient_name'] ?></td>
  <td><?= $r['appointment_date'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
