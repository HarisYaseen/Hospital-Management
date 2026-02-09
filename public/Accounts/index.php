<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<title>Accounts - HMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<style>
body { background:#f5f7fa; font-family: Arial, sans-serif; }

.box {
  background:#fff;
  padding:20px;
  border-radius:10px;
  box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.stat {
  background:#6f42c1;
  color:#fff;
  padding:15px;
  border-radius:8px;
  text-align:center;
  font-weight:bold;
}

.back-btn {
  position:fixed;
  left:20px;
  bottom:20px;
}
</style>

</head>
<body>

<div class="container mt-4">
  <div class="box">

    <div class="d-flex justify-content-between align-items-center">
      <h3>💰 Accounts Section</h3>
      <div>Welcome, <?php echo $_SESSION['username'] ?? 'Admin'; ?></div>
    </div>

    <hr>

    <div class="row text-center">

      <div class="col-md-3 mb-3">
        <div class="stat">Today Income<br><span style="font-size:20px;">PKR 0</span></div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="stat">Total Patients<br>0</div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="stat">Pending Bills<br>0</div>
      </div>

      <div class="col-md-3 mb-3">
        <div class="stat">Monthly Income<br>PKR 0</div>
      </div>

    </div>

    <hr>

    <h5>Recent Transactions</h5>

    <table class="table table-bordered mt-2">
      <thead class="thead-dark">
        <tr>
          <th>#</th>
          <th>Patient</th>
          <th>Service</th>
          <th>Amount</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>Demo Patient</td>
          <td>OPD</td>
          <td>PKR 0</td>
          <td><?php echo date('Y-m-d'); ?></td>
        </tr>
      </tbody>
    </table>

  </div>
</div>

<!-- ✅ Back Button -->
<?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'){ ?>
  <a href="../admin/dashboard.php" class="btn btn-secondary back-btn">
    ← Back to Dashboard
  </a>
<?php } ?>


</body>
</html>
