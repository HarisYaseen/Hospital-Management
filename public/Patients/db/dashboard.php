<?php
$conn = new mysqli("localhost", "root", "", "hms");
if ($conn->connect_error) die("DB Error");

// Get stats
$totalPatients = $conn->query("SELECT COUNT(*) FROM patients")->fetch_row()[0];
$totalVisits = $conn->query("SELECT COUNT(*) FROM visits")->fetch_row()[0]; // optional visits table
$today = date('d/m/Y');

// Get recent patients
$recent = $conn->query("SELECT id, name, age, gender, contact, address, reg_date FROM patients ORDER BY reg_date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Clinic Dashboard</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body { background:#f5f7fb; }
    .sidebar { width:220px; background:#343a40; color:#fff; height:100vh; position:fixed; padding:20px; }
    .sidebar a { color:#fff; display:block; margin:10px 0; text-decoration:none; }
    .sidebar a:hover { text-decoration:underline; }
    .main { margin-left:240px; padding:20px; }
    .stat-box { background:#fff; padding:15px; border-radius:8px; box-shadow:0 0 5px rgba(0,0,0,0.1); text-align:center; }
    .stat-box h4 { margin-bottom:5px; }
    .table th, .table td { font-size:14px; }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4>Clinic Manager</h4>
  <a href="#">Dashboard</a>
  <a href="#">Add Patient</a>
  <a href="#">View Patients</a>
  <a href="#">Search Patient</a>
  <a href="#">Reports</a>
  <a href="#">Exit</a>
  <hr>
  <a href="#">🌓 Dark Mode</a>
</div>

<!-- Main Content -->
<div class="main">
  <h3>Clinic Dashboard</h3>

  <!-- Stats -->
  <div class="row mb-4">
    <div class="col-md-4"><div class="stat-box"><h4>Total Patients</h4><p><?= $totalPatients ?></p></div></div>
    <div class="col-md-4"><div class="stat-box"><h4>Total Visits</h4><p><?= $totalVisits ?></p></div></div>
    <div class="col-md-4"><div class="stat-box"><h4>Today's Date</h4><p><?= $today ?></p></div></div>
  </div>

  <!-- Recent Patients -->
  <h5>Recent Patients</h5>
  <table class="table table-bordered table-striped">
    <thead>
      <tr><th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Contact</th><th>Address</th><th>Registration Date</th></tr>
    </thead>
    <tbody>
      <?php while($p = $recent->fetch_assoc()): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= $p['age'] ?></td>
        <td><?= $p['gender'] ?></td>
        <td><?= htmlspecialchars($p['contact']) ?></td>
        <td><?= htmlspecialchars($p['address']) ?></td>
        <td><?= date('Y-m-d', strtotime($p['reg_date'])) ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
