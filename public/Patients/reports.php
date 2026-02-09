<?php
require_once '../../functions/auth.php';
require_login();
require_once '../../config/db.php';
$conn = db();
?>
<?php require_once 'header.php'; ?>
<div class="main-content">
      <div class="d-flex justify-content-between align-items-center mb-4">
          <h3>Patient Reports</h3>
      </div>
      
      <div class="alert alert-info">
        <i class="fas fa-info-circle mr-2"></i> Reports module coming soon.
      </div>

</div> <!-- End Main Content -->
</div> <!-- End Wrapper -->
<?php require_once 'footer_global.php'; ?>
</body>
</html>
