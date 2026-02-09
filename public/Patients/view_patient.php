<?php
require_once '../../functions/auth.php';
require_login();
require_once '../../config/db.php';
$conn = db();

$pId = $_GET['id'] ?? '';

// --- MODE 1: CLIENT LIST (No ID provided) ---
if($pId === '') {
    // Fetch all patients for the list
    // Limit to 50 initially for performance, search will filter client-side or we can do server-side
    // For simplicity and alignment with previous user experience, let's fetch all 
    $result = $conn->query("SELECT id, name, age, gender, contact, address, reg_date FROM patients ORDER BY reg_date DESC");
    ?>
    <?php require_once 'header.php'; ?>
    <style>
        .search-box {
            position: relative;
            margin-bottom: 20px;
        }
        .search-box input {
            padding-left: 35px;
            border-radius: 20px;
        }
        .search-box i {
            position: absolute;
            left: 12px;
            top: 10px;
            color: #aaa;
        }
        .table-hover tbody tr {
            cursor: pointer;
            transition: background 0.1s;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }
        @media print {
            .sidebar, .search-box, .btn, .main-content h3, .main-content a, .nav-tabs, .alert {
                display: none !important;
            }
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
                margin-bottom: 20px !important;
            }
            /* Unroll Tabs for Print */
            .tab-content > .tab-pane {
                display: block !important;
                opacity: 1 !important;
                visibility: visible !important;
                margin-bottom: 30px;
                page-break-inside: avoid;
            }
            /* Add section headers for unrolled tabs */
            #history::before {
                content: "Clinical History";
                display: block;
                font-weight: bold;
                font-size: 18px;
                margin-bottom: 10px;
                border-bottom: 2px solid #333;
            }
            #pharmacy::before {
                content: "Pharmacy Records";
                display: block;
                font-weight: bold;
                font-size: 18px;
                margin-bottom: 10px;
                border-bottom: 2px solid #333;
                margin-top: 20px;
            }
            .profile-header {
                border: 1px solid #ddd !important;
                background: none !important;
            }
            /* Show title for print */
            .print-title {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
            }
            .print-header {
                display: block !important; /* Show Hospital Header */
            }
        }
        .print-title { display: none; }
    </style>
    <div class="main-content">
        <?php include '../includes/print_header.php'; ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Patient Records</h3>
            <div>
                <button onclick="window.print()" class="btn btn-secondary mr-2"><i class="fas fa-print"></i> Print List</button>
                <a href="index.php" class="btn btn-outline-primary"><i class="fas fa-home"></i> Dashboard</a>
            </div>
        </div>

        <!-- Print Only Header -->
        <div class="print-title">
            <h1>Patient Records Report</h1>
            <p>Generated on: <?= date('d M Y - h:i A') ?></p>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <!-- Search -->
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="patientSearch" class="form-control" placeholder="Search patients by Name, ID, or Phone..." onkeyup="filterTable()">
                </div>

                <div class="table-responsive">
                    <table class="table table-hover" id="patientTable">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Age/Gender</th>
                                <th>Contact</th>
                                <th>Address</th>
                                <th>Reg Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($result && $result->num_rows > 0): ?>
                                <?php while($row = $result->fetch_assoc()): ?>
                                <tr onclick="window.location.href='view_patient.php?id=<?= $row['id'] ?>'">
                                    <td><strong><?= $row['id'] ?></strong></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= $row['age'] ?> / <?= ucfirst($row['gender']) ?></td>
                                    <td><?= htmlspecialchars($row['contact']) ?></td>
                                    <td><?= htmlspecialchars($row['address']) ?></td>
                                    <td><?= date('d M Y', strtotime($row['reg_date'])) ?></td>
                                    <td>
                                        <a href="view_patient.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">View Profile</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center">No patients found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    function filterTable() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("patientSearch");
        filter = input.value.toUpperCase();
        table = document.getElementById("patientTable");
        tr = table.getElementsByTagName("tr");

        for (i = 1; i < tr.length; i++) {
            // Search in Name (1) and Contact (3) columns
            var tdName = tr[i].getElementsByTagName("td")[1];
            var tdId = tr[i].getElementsByTagName("td")[0];
            var tdPhone = tr[i].getElementsByTagName("td")[3];
            
            if (tdName || tdId || tdPhone) {
                var txtName = tdName.textContent || tdName.innerText;
                var txtId = tdId.textContent || tdId.innerText;
                var txtPhone = tdPhone.textContent || tdPhone.innerText;
                
                if (txtName.toUpperCase().indexOf(filter) > -1 || txtId.toUpperCase().indexOf(filter) > -1 || txtPhone.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }       
        }
    }
    </script>
    <?php require_once 'footer_global.php'; ?>
    <?php
    exit; // Stop execution here for List View
}

// --- MODE 2: PATIENT PROFILE (ID Provided) ---

// Error Helper for Profile Mode
function show_error($msg) {
    ?>
    <?php require_once 'header.php'; ?>
    <div class="main-content">
        <div class="alert alert-warning shadow-sm border p-4 text-center">
            <h1 style="font-size: 50px;">😕</h1>
            <h4 class="alert-heading mt-2">Oops! <?= htmlspecialchars($msg) ?></h4>
            <p class="mb-4">We couldn't find the patient details you were looking for.</p>
            <a href="view_patient.php" class="btn btn-primary btn-lg"><i class="fas fa-list"></i> View All Patients</a>
        </div>
    </div>
    <?php require_once 'footer_global.php'; ?>
    <?php
    exit;
}

// 1. Get Patient Details
$stmt = $conn->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->bind_param("s", $pId); 
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();

if(!$patient) {
    show_error("Patient ID '$pId' Not Found");
}

// 2. Get Visits (Clinical History)
$stmtV = $conn->prepare("SELECT * FROM visits WHERE patient_id = ? ORDER BY visit_date DESC");
$stmtV->bind_param("s", $pId);
$stmtV->execute();
$visits = $stmtV->get_result();

// 3. Get Invoices (Pharmacy History)
$stmtI = $conn->prepare("SELECT * FROM phar_invoices WHERE patient_id = ? ORDER BY inv_date DESC");
$stmtI->bind_param("s", $pId);
$stmtI->execute();
$invoices = $stmtI->get_result();
?>
<?php require_once 'header.php'; ?>
<style>
    .profile-header { background: #f8f9fa; border-radius: 12px; padding: 25px; margin-bottom: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .nav-tabs .nav-link.active { border-top: 3px solid #007bff; font-weight: bold; color: #007bff; }
    .nav-tabs .nav-link { color: #555; }
    .visit-card { border-left: 4px solid #17a2b8; margin-bottom: 15px; }
    .info-label { font-size: 13px; color: #777; text-transform: uppercase; letter-spacing: 0.5px; }
    .info-val { font-size: 16px; font-weight: 600; color: #333; }
    
    @media print {
        @page {
            margin: 0; /* Removes browser headers/footers */
            size: auto;
        }
        body {
            margin: 1.5cm !important; /* Adds content margin back */
            background-color: white !important;
            -webkit-print-color-adjust: exact;
        }
        .sidebar, .btn, .main-content h3, .main-content a, .nav-tabs, .alert {
            display: none !important;
        }
        .main-content {
            margin-left: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
            margin-bottom: 20px !important;
        }
        .profile-header {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            background: none !important;
        }
        
        /* Unroll Tabs */
        .tab-content > .tab-pane {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            margin-bottom: 30px;
            page-break-inside: avoid;
        }
        /* Headers for sections */
        #history::before {
            content: "Clinical History";
            display: block; font-weight: bold; font-size: 18px; margin-bottom: 10px; border-bottom: 2px solid #333;
        }
        #pharmacy::before {
            content: "Pharmacy Records";
            display: block; font-weight: bold; font-size: 18px; margin-bottom: 10px; border-bottom: 2px solid #333; margin-top: 20px;
        }
    }
</style>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="index.php" class="btn btn-light border mr-2"><i class="fas fa-arrow-left"></i> Dashboard</a>
            <a href="view_patient.php" class="btn btn-light border"><i class="fas fa-list"></i> All Patients</a>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Print Profile</button>
        </div>
    </div>
    
    <?php include '../includes/print_header.php'; ?>

    <!-- 1. Patient Profile Header -->

    <!-- 1. Patient Profile Header -->
    <div class="profile-header bg-white">
        <div class="row align-items-center">
            <div class="col-md-2 text-center text-md-left">
                <!-- Avatar -->
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($patient['name']) ?>&background=0D8ABC&color=fff&size=100&rounded=true" alt="User" style="width: 100px; height: 100px;">
            </div>
            <div class="col-md-10">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h2 class="font-weight-bold mb-1" style="color: #333;"><?= htmlspecialchars($patient['name']) ?></h2>
                        <span class="badge badge-dark p-2" style="font-size: 14px;">MR NO: <?= $patient['id'] ?></span>
                    </div>
                    <div class="text-right d-none d-print-block">
                        <small class="text-muted">Report Date:</small><br>
                        <strong><?= date('d M Y') ?></strong>
                    </div>
                </div>

                <hr class="my-3">

                <!-- Two Rows Layout for Info -->
                <div class="row">
                    <!-- Row 1 -->
                    <div class="col-md-4 col-sm-6 mb-2">
                        <span class="text-muted text-uppercase small" style="letter-spacing:1px;">Gender / Age</span><br>
                        <span class="font-weight-bold" style="font-size: 16px;"><?= ucfirst($patient['gender']) ?> / <?= $patient['age'] ?> Years</span>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-2">
                        <span class="text-muted text-uppercase small" style="letter-spacing:1px;">Contact Number</span><br>
                        <span class="font-weight-bold" style="font-size: 16px;"><?= htmlspecialchars($patient['contact']) ?></span>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-2">
                         <span class="text-muted text-uppercase small" style="letter-spacing:1px;">Registry Date</span><br>
                         <span class="font-weight-bold" style="font-size: 16px;"><?= date('d M Y', strtotime($patient['reg_date'])) ?></span>
                    </div>

                    <!-- Row 2 -->
                    <div class="col-md-12 mt-2">
                        <span class="text-muted text-uppercase small" style="letter-spacing:1px;">Residential Address</span><br>
                        <span class="font-weight-bold" style="font-size: 16px;"><?= htmlspecialchars($patient['address']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Tabs for History -->
    <ul class="nav nav-tabs mb-4" id="pTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="history-tab" data-toggle="tab" href="#history" role="tab">🩺 Clinical History (Visits)</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="pharmacy-tab" data-toggle="tab" href="#pharmacy" role="tab">💊 Pharmacy Records</a>
        </li>
    </ul>

    <div class="tab-content" id="pTabsContent">
        
        <!-- Clinical History -->
        <div class="tab-pane fade show active" id="history" role="tabpanel">
            <?php if($visits && $visits->num_rows > 0): ?>
                <?php while($v = $visits->fetch_assoc()): ?>
                <div class="card visit-card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between">
                        <strong>Visit Date: <?= date('D, d M Y - h:i A', strtotime($v['visit_date'])) ?></strong>
                        <span class="badge badge-info">ID: <?= $v['id'] ?></span>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <h6 class="text-muted">Symptoms</h6>
                                <p><?= nl2br(htmlspecialchars($v['symptoms'])) ?></p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="text-muted">Diagnosis</h6>
                                <p><?= nl2br(htmlspecialchars($v['diagnosis'])) ?></p>
                            </div>
                            <div class="col-md-4">
                                <h6 class="text-muted">Prescription</h6>
                                <p><?= nl2br(htmlspecialchars($v['medicines'])) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="alert alert-light border text-center p-5">
                    <h5>No Clinical Visits Found</h5>
                    <p class="text-muted">No Doctor visits recorded for this patient yet.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pharmacy Records -->
        <div class="tab-pane fade" id="pharmacy" role="tabpanel">
             <div class="card shadow-sm">
                 <div class="card-body p-0">
                     <table class="table table-hover mb-0">
                         <thead class="thead-light">
                             <tr>
                                 <th>Invoice #</th>
                                 <th>Date</th>
                                 <th>Doctor</th>
                                 <th>Amount</th>
                                 <th>Discount</th>
                                 <th>Total Paid</th>
                                 <th>Status</th>
                             </tr>
                         </thead>
                         <tbody>
                            <?php if($invoices && $invoices->num_rows > 0): ?>
                                <?php while($inv = $invoices->fetch_assoc()): ?>
                                <tr>
                                    <td><a href="../pharmacy/print_invoices.php?id=<?= $inv['id'] ?>" target="_blank" class="font-weight-bold text-primary"><?= $inv['id'] ?></a></td>
                                    <td><?= date('d M Y - h:i A', strtotime($inv['inv_date'])) ?></td>
                                    <td><?= htmlspecialchars($inv['doctor']) ?></td>
                                    <td>Rs <?= number_format($inv['total_amount'] + $inv['discount'], 2) ?></td>
                                    <td class="text-danger">- Rs <?= number_format($inv['discount'], 2) ?></td>
                                    <td class="font-weight-bold">Rs <?= number_format($inv['total_amount'], 2) ?></td>
                                    <td><span class="badge badge-success">Paid</span></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center p-4">No pharmacy records found.</td></tr>
                            <?php endif; ?>
                         </tbody>
                     </table>
                 </div>
             </div>
        </div>

    </div>

</div> <!-- End Main Content -->
</div> <!-- End Wrapper -->

<?php require_once 'footer_global.php'; ?>
</body>
</html>
