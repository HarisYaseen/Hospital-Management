<?php
$conn = new mysqli("localhost","root","","hms");
if($conn->connect_error) die("DB Error");

if(isset($_POST['add'])){
    $patient = $_POST['patient'];
    $result = $_POST['result'];
    $conn->query("INSERT INTO events (patient_name,description,type) VALUES ('$patient','$result','echo')");
}

$data = $conn->query("SELECT * FROM events WHERE type='echo' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Echo</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3>❤️ Echo Tests</h3>

<form method="post" class="mb-3">
  <input type="text" name="patient" class="form-control mb-2" placeholder="Patient Name" required>
  <textarea name="result" class="form-control mb-2" placeholder="Echo Result"></textarea>
  <button name="add" class="btn btn-success">Save</button>
</form>

<table class="table table-bordered">
<tr><th>ID</th><th>Patient</th><th>Result</th><th>Date</th></tr>
<?php while($r=$data->fetch_assoc()): ?>
<tr>
<td><?= $r['id'] ?></td>
<td><?= $r['patient_name'] ?></td>
<td><?= $r['description'] ?></td>
<td><?= $r['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
