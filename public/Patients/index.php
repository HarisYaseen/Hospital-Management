<?php
require_once '../../functions/auth.php';
require_login();
require_once '../../config/db.php';
$conn = db();

// Helper to safely execute query
function safe_query($conn, $sql) {
    $result = $conn->query($sql);
    if ($result === false) {
        return false;
    }
    return $result;
}

// 1. Handle Date Filter
$selected_date = $_GET['date'] ?? date('Y-m-d');

// 2. Get Overall Stats
$totalPatientsRes = safe_query($conn, "SELECT COUNT(*) FROM patients");
$totalPatients = $totalPatientsRes ? $totalPatientsRes->fetch_row()[0] : 0;

$totalVisitsRes = safe_query($conn, "SELECT COUNT(*) FROM patients WHERE DATE(reg_date) = CURDATE()");
$todayRegCount = $totalVisitsRes ? $totalVisitsRes->fetch_row()[0] : 0;

$today = date('d/m/Y');

// 3. Get Patients for Selected Date (No Limit)
$sql = "SELECT id, name, age, gender, contact, address, reg_date 
        FROM patients 
        WHERE DATE(reg_date) = '$selected_date' 
        ORDER BY id DESC";
$daily_patients = safe_query($conn, $sql);

// Check if table exists flag
$db_error = ($totalPatientsRes === false);
?>
<?php require_once 'header.php'; ?>
<style>
    .stat-box { background: white; padding: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); text-align: center; }
    .stat-box h4 { font-size: 14px; color: #666; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
    .stat-box p { font-size: 24px; font-weight: bold; margin: 0; color: #2c3e50; }
    #liveClock { font-size: 14px; font-weight: bold; color: #007bff; margin-left: 10px; }
</style>

<div class="main-content">
      
      <!-- Top Bar: Title, Clock, Filter -->
      <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
        <div>
            <h3 class="mb-0" style="display:inline-block;">Patient Dashboard</h3>
            <span id="liveClock">Loading time...</span>
        </div>
        
        <div class="d-flex align-items-center">
            <form method="GET" class="form-inline mr-3">
                <label class="mr-2 font-weight-bold">Select Date:</label>
                <input type="date" name="date" class="form-control form-control-sm" value="<?= $selected_date ?>" onchange="this.form.submit()">
            </form>
            <a href="../admin/dashboard.php" class="btn btn-secondary btn-sm"><i class="fas fa-sign-out-alt"></i> Exit</a>
        </div>
      </div>

  <?php if($db_error): ?>
  <div class="alert alert-danger">
      <strong>Database Error!</strong> The 'patients' or 'visits' table is missing. 
      Please run the setup command in your terminal or check the <a href="../../walkthrough.md" target="_blank">Walkthrough</a>.
      <br><code>Error: <?= $conn->error ?></code>
  </div>
  <?php endif; ?>

  <!-- Stats Row -->
  <div class="row mb-4">
    <div class="col-md-4"><div class="stat-box"><h4>Total Patients Registered</h4><p><?= $totalPatients ?></p></div></div>
    <div class="col-md-4">
        <div class="stat-box" onclick="window.location.href='index.php'" style="cursor: pointer; transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" title="Click to view Today's List">
            <h4>Today Registered Patients</h4>
            <p><?= $todayRegCount ?></p>
        </div>
    </div>
    <div class="col-md-4"><div class="stat-box"><h4>System Date</h4><p><?= $today ?></p></div></div>
  </div>

  <!-- Daily Patient List -->
  <div class="card shadow-sm">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Patients Registered on <?= date('d M Y', strtotime($selected_date)) ?></h5>
          <span class="badge badge-light text-primary"><?= $daily_patients ? $daily_patients->num_rows : 0 ?> Records</span>
      </div>
      <div class="card-body p-0">
          <div class="table-responsive">
          <table class="table table-striped table-hover mb-0">
            <thead class="thead-light">
              <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Age</th>
                  <th>Gender</th>
                  <th>Contact</th>
                  <th>Address</th>
                  <th>Time</th>
                  <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($daily_patients && $daily_patients->num_rows > 0): ?>
              <?php while($p = $daily_patients->fetch_assoc()): ?>
              <tr>
                <td><strong><?= $p['id'] ?></strong></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= $p['age'] ?></td>
                <td>
                    <?php 
                        $g = strtolower($p['gender']);
                        if(strpos($g, 'f') !== false) echo '<span class="text-danger">Female</span>';
                        else echo '<span class="text-primary">Male</span>';
                    ?>
                </td>
                <td><?= htmlspecialchars($p['contact']) ?></td>
                <td><?= htmlspecialchars($p['address']) ?></td>
                <td><?= date('h:i A', strtotime($p['reg_date'])) ?></td>
                <td>
                    <a href="view_patient.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-info py-0">View</a>
                </td>
              </tr>
              <?php endwhile; ?>
              <?php else: ?>
              <tr><td colspan="8" class="text-center p-4 text-muted">No patients found for this date.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
          </div>
      </div>
  </div>

</div> <!-- End Main Content -->
</div> <!-- End Wrapper -->

<?php require_once 'footer_global.php'; ?>

<!-- Live Clock Script -->
<script>
function updateClock() {
    const now = new Date();
    const options = { weekday: 'short', year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
    document.getElementById('liveClock').innerText = now.toLocaleString('en-US', options);
}
setInterval(updateClock, 1000);
updateClock(); // Initial call
</script>

</body>
</html>
