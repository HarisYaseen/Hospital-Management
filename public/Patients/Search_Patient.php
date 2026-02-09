<?php
require_once '../../functions/auth.php';
require_login();
require_once '../../config/db.php';
$conn = db();

$results = [];
$search = "";
if (isset($_GET['q'])) {
  $search = $_GET['q'];
  $stmt = $conn->prepare("SELECT id, name, age, gender, contact, address, reg_date FROM patients WHERE name LIKE ? OR contact LIKE ?");
  $searchTerm = "%" . $search . "%";
  $stmt->bind_param("ss", $searchTerm, $searchTerm);
  $stmt->execute();
  $results = $stmt->get_result();
}
?>
<?php require_once 'header.php'; ?>
<style>
    .search-card { background: #fff; padding: 25px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    .form-control { border-radius: 4px; border: 1px solid #ddd; height: 45px; }
    .btn-search { background: #4b0082; color: white; border: none; padding: 0 25px; border-radius: 4px; }
    .btn-search:hover { background: #3a006b; }
</style>

<div class="main-content">
      <div class="d-flex justify-content-between align-items-center mb-4">
          <h3>Search Patients</h3>
      </div>

      <div class="search-card">

      <form method="get" class="mb-4">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search by Name or Contact" value="<?= htmlspecialchars($search) ?>">
          <div class="input-group-append">
            <button class="btn btn-primary" type="submit">Search</button>
          </div>
        </div>
      </form>

      <?php if (isset($_GET['q'])): ?>
        <h5>Results for "<?= htmlspecialchars($search) ?>"</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr><th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Contact</th><th>Address</th><th>Registration Date</th></tr>
            </thead>
            <tbody>
              <?php if($results->num_rows > 0): ?>
                <?php while($p = $results->fetch_assoc()): ?>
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
              <?php else: ?>
                <tr><td colspan="7" class="text-center">No patients found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
      </div> <!-- End search-card -->

      <!-- Initial Search Modal Trigger -->
      <div class="mt-4 text-center">
          <button class="btn btn-lg btn-primary" data-toggle="modal" data-target="#searchModal">
              <i class="fas fa-search-plus mr-2"></i> Open Patient Search
          </button>
      </div>

  </div> <!-- End Main Content -->
</div> <!-- End Wrapper -->

<!-- Global Search Modal & Scripts -->
<?php require_once 'footer_global.php'; ?>
</body>
</html>
