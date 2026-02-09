<?php
require_once '../../functions/auth.php';
require_login();
require_once '../../config/db.php';
$conn = db();

// Save patient + visit
if (isset($_POST['save'])) {
  $stmt = $conn->prepare("INSERT INTO patients (name, age, gender, contact, address, reg_date) VALUES (?,?,?,?,?,?)");
  $stmt->bind_param("sissss", $_POST['name'], $_POST['age'], $_POST['gender'], $_POST['contact'], $_POST['address'], $_POST['reg_date']);
  $stmt->execute();
  $patient_id = $conn->insert_id;

  $stmt2 = $conn->prepare("INSERT INTO visits (patient_id, doctor_id, symptoms, diagnosis, treatment, medicines, visit_date) VALUES (?,?,?,?,?,?,?)");
  $stmt2->bind_param("issssss", $patient_id, $_POST['doctor_id'], $_POST['symptoms'], $_POST['diagnosis'], $_POST['treatment'], $_POST['medicines'], $_POST['reg_date']);
  $stmt2->execute();

  // Redirect to prevent re-submission on refresh
  header("Location: add_patient.php?success=" . $patient_id);
  exit;
}
?>
<?php require_once 'header.php'; ?>
<?php require_once '../Doctors/includes/doctors_db.php'; ?>
<!-- Page Specific Styles (Overrides Header if needed) -->
<style>
    /* Card Styles matching standard Clinic Managers */
    .card-section { 
        background: #fff; 
        padding: 30px; 
        border-radius: 4px; 
        box-shadow: 0 1px 3px rgba(0,0,0,0.1); 
        margin-bottom: 25px; 
    }
    .section-title { 
        font-weight: 700; 
        font-size: 1.1rem; 
        color: #333; 
        margin-bottom: 20px; 
        border-bottom: none; 
        padding-bottom: 0; 
    }
    label { 
        font-weight: 600; 
        color: #444; 
        font-size: 0.85rem; 
        margin-bottom: 6px; 
    }
    .form-control { 
        border: 1px solid #e0e0e0; 
        border-radius: 4px; 
        height: 42px; 
        font-size: 0.9rem; 
        background-color: #fbfbfb; 
    }
    .form-control:focus { 
        background-color: #fff;
        border-color: #4b0082; 
    }
    textarea.form-control {
        height: auto;
    }
</style>

<div class="main-content">
      <div class="d-flex justify-content-between align-items-center mb-4">
          <h3>Add / Manage Patient</h3>
      </div>

  <form method="post" id="patientForm">
    
    <!-- Patient Info Card -->
    <div class="card-section">
      <h5 class="section-title">Patient Information</h5>
      <div class="form-row">
        <div class="form-group col-md-5">
          <label>Full Name</label>
          <input type="text" class="form-control" name="name" required>
        </div>
        <div class="form-group col-md-2">
          <label>Age</label>
          <input type="number" class="form-control" name="age" required>
        </div>
        <div class="form-group col-md-5">
          <label>Gender</label>
          <select class="form-control" name="gender" required>
            <option value="" disabled selected>Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Contact Number (Optional)</label>
          <input type="tel" class="form-control" name="contact" id="contact" placeholder="03XXXXXXXXX" maxlength="11">
          <div class="invalid-feedback">Contact number must be exactly 11 digits if provided.</div>
        </div>
        <div class="form-group col-md-6">
          <label>Address</label>
          <input type="text" class="form-control" name="address">
        </div>
      </div>

      <!-- Hidden Reg Date (Defaults to Today in PHP if unused) -->
      <input type="hidden" name="reg_date" value="<?= date('Y-m-d') ?>">
    </div>

    <!-- Visit Info Card -->
    <div class="card-section">
      <h5 class="section-title">Visit Information</h5>
      
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Symptoms / Cause</label>
          <input class="form-control" name="symptoms" list="symptoms_list" autocomplete="off">
          <datalist id="symptoms_list">
            <option value="Cardiology">
            <option value="Gynecology">
            <option value="Orthopedics">
            <option value="Pediatrics">
            <option value="Neurology">
            <option value="Dermatology">
            <option value="General Medicine">
            <option value="ENT">
            <option value="Gastroenterology">
            <option value="Urology">
          </datalist>
        </div>
        <div class="form-group col-md-6">
          <label>Assign Doctor</label>
          <input class="form-control" list="doctors_list" id="doctor_search" placeholder="Search Doctor..." autocomplete="off">
          <datalist id="doctors_list">
            <?php foreach ($doctors as $d): 
              $docName = trim($d['name']);
              // Check if name already starts with "Dr." or "Dr" (case insensitive)
              $hasDr = preg_match('/^dr\.?\s+/i', $docName);
              $displayValue = ($hasDr ? '' : 'Dr. ') . $docName . " (" . $d['designation'] . ")";
            ?>
              <option data-id="<?= $d['id'] ?>" value="<?= htmlspecialchars($displayValue) ?>">
            <?php endforeach; ?>
          </datalist>
          <input type="hidden" name="doctor_id" id="doctor_id" required>
          <!-- Hidden Diagnosis to prevent PHP error -->
          <input type="hidden" name="diagnosis" value="">
        </div>
      </div>

      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Treatment</label>
          <textarea class="form-control" name="treatment" rows="3"></textarea>
        </div>
        <div class="form-group col-md-6">
          <label>Medicines Prescribed</label>
          <textarea class="form-control" name="medicines" rows="3"></textarea>
        </div>
      </div>
      
      <div class="text-right">
        <button type="reset" class="btn btn-secondary px-4 mr-2">
           <i class="fas fa-undo mr-2"></i> Clear Form
        </button>
        <button type="submit" name="save" class="btn btn-primary px-5" style="background: #4b0082; border-color: #4b0082;">
           <i class="fas fa-save mr-2"></i> Save Patient
        </button>
      </div>
    </div>

  </form>

</div> <!-- End Main Content -->
</div> <!-- End Wrapper -->

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header text-white" style="background: #4b0082;">
        <h5 class="modal-title">Success</h5>
      </div>
      <div class="modal-body">
        <p>Patient added successfully!</p>
        <p><strong>Patient ID: <?= isset($_GET['success']) ? htmlspecialchars($_GET['success']) : '' ?></strong></p>
        <button class="btn btn-primary" style="background: #4b0082; border-color: #4b0082;" data-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>


<?php require_once 'footer_global.php'; ?>
<script>
  $(document).ready(function(){

    // Collect all fields (inputs, textareas, selects)
    const fields = $('#patientForm').find('input, textarea, select').filter(':visible');

    fields.on('keydown', function(e){
      if (e.key === 'Enter') {
        e.preventDefault();
        const idx = fields.index(this);
        if (idx + 1 < fields.length) {
          // Go to next field
          fields[idx + 1].focus();
        } else {
          // Last field -> submit form directly
          $('#patientForm').submit();
        }
      }
    });

    // Allow Enter on Save button to submit form
    $('#patientForm button[type=submit]').on('keydown', function(e){
      if (e.key === 'Enter') {
        e.preventDefault();
        $('#patientForm').submit();
      }
    });

    // Link Doctor Search to Hidden ID
    $('#doctor_search').on('change input', function() {
        var val = $(this).val();
        var id = '';
        $('#doctors_list option').each(function() {
            if ($(this).val() == val) {
                id = $(this).data('id');
                return false;
            }
        });
        
        $('#doctor_id').val(id);
        
        // Custom validation: if user typed something but it didn't match, warn them
        if (val != "" && id == "") {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });

    // Clear hidden ID on reset
    $('#patientForm').on('reset', function() {
        $('#doctor_id').val('');
        $('#doctor_search').removeClass('is-invalid');
    });

    // Form submission validation
    $('#patientForm').on('submit', function(e) {
        var error = false;

        // Validating Doctor ID
        if ($('#doctor_id').val() == "") {
            alert("Please select a valid doctor from the list.");
            $('#doctor_search').focus().addClass('is-invalid');
            error = true;
        }

        // Validating Contact Number (Only if not empty)
        var contact = $('#contact').val();
        if (contact !== "" && (contact.length !== 11 || !/^\d+$/.test(contact))) {
            alert("Contact number must be exactly 11 digits.");
            $('#contact').focus().addClass('is-invalid');
            error = true;
        }

        if (error) {
            e.preventDefault();
            return false;
        }
    });

    // Restrict contact input to digits only
    $('#contact').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length === 11) {
            $(this).removeClass('is-invalid');
        }
    });

    // Show success modal if patient was added
    <?php if (isset($_GET['success'])): ?>
      $('#successModal').modal('show');
      // Remove query parameter to prevent modal from showing again on refresh
      if (window.history.replaceState) {
          window.history.replaceState(null, null, window.location.pathname);
      }
    <?php endif; ?>
  });
</script>

</body>
</html>
