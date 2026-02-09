<?php
// Ensure DB connection
if (!isset($conn)) {
    // Try including the db config. 
    // Note: Some legacy files set $conn directly, others define db() function.
    $dbPath = __DIR__ . '/../pharmacy/config/db.php';
    if(file_exists($dbPath)) {
        require_once $dbPath;
    }
    
    // If $conn is still null but db() function exists (modern config), use it
    if (!isset($conn) && function_exists('db')) {
        $conn = db();
    }
}

$hospitalName = "Smart Health Care";
$hospitalAddress = "123 Hospital Road, Medical City";
$hospitalPhone = "+92-300-1234567";
$hospitalLogo = "";

$res = $conn->query("SELECT * FROM settings LIMIT 1");
if ($res && $res->num_rows > 0) {
    $set = $res->fetch_assoc();
    $hospitalName = $set['hospital_name'];
    $hospitalAddress = $set['hospital_address'];
    $hospitalPhone = $set['hospital_phone'];
    $hospitalLogo = $set['hospital_logo'];
}

// Prepare Logo URL (adjust relative path for where this file is INCLUDED)
// If this file is included in `public/Patients/view_patient.php`, 
// and logic is `public/uploads/...`, then relative path from `view_patient.php` (in public/Patients) to `public/uploads` is `../uploads`.
// BUT $hospitalLogo in DB is stored as "public/uploads/logo/x.pg".
// So from `public/Patients/view_patient.php` -> we need `../` to get to `public` parent? No. `public/Patients` parent is `public`.
// So `../` takes us to `public`. Then we strictly need `uploads/...`. 
// So if DB string starts with "public/", we replace it with "../".

// ... (php code above remains) ...

$logoUrl = "";
if (!empty($hospitalLogo)) {
    $logoUrl = str_replace("public/", "../", $hospitalLogo);
}
?>
<!-- Self-contained Print Styles -->
<style>
    .print-header-global {
        display: none !important; /* Hidden on screen */
    }
    @media print {
        .print-header-global {
            display: block !important; /* Visible on print */
            text-align: center;
            margin-bottom: 20px;
        }
        /* Ensure it overrides other styles */
        .no-print, .controls-bar, .app-header, .sidebar, .btn {
            display: none !important;
        }
    }
</style>

<!-- Print Only Hospital Header -->
<div class="print-header-global">
    <div style="display: flex; align-items: center; justify-content: center; margin-bottom: 10px;">
        <?php if (!empty($logoUrl)): ?>
            <img src="<?= htmlspecialchars($logoUrl) ?>" alt="Logo" style="height: 80px; margin-right: 15px;">
        <?php else: ?>
            <!-- Fallback Icon if FontAwesome is available, else just text -->
            <span style="font-size: 3em; margin-right: 15px;">🏥</span>
        <?php endif; ?>
        
        <div style="text-align: left;">
            <h2 style="font-weight: bold; margin: 0; color: #000; font-family: sans-serif;"><?= htmlspecialchars($hospitalName) ?></h2>
            <p style="margin: 0; color: #555; font-size: 0.9em;">Excellence in Patient Care</p>
            <small style="display:block; margin-top:2px; font-size: 0.8em;"><?= htmlspecialchars($hospitalAddress) ?> | Ph: <?= htmlspecialchars($hospitalPhone) ?></small>
        </div>
    </div>
    <hr style="border-top: 2px solid #000; margin: 0;">
</div>
