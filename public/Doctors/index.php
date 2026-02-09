<?php
// Mock Session
// Mock Session
session_start();
// Mock Doctors Data
// Mock Doctors Data
require_once 'includes/doctors_db.php';
require_once '../pharmacy/includes/patients_db.php';

// Fetch Global Settings
$s_query = $conn->query("SELECT * FROM settings LIMIT 1");
$settings = ($s_query && $s_query->num_rows > 0) ? $s_query->fetch_assoc() : [];
$patients_json = json_encode($patients);
// Mock tests data for the right panel
$tests = [
    ["id"=>101, "doc"=>"Dr. Tariq", "lab"=>"SmartLab", "amount"=>2000, "date"=>"2026-01-05", "xray"=>true, "echo"=>false, "mri"=>false, "ct"=>false, "oper"=>false],
    ["id"=>102, "doc"=>"Dr. Tariq", "lab"=>"SmartLab", "amount"=>1500, "date"=>"2026-01-06", "xray"=>false, "echo"=>true, "mri"=>false, "ct"=>false, "oper"=>false],
    ["id"=>103, "doc"=>"Dr. Ayesha", "lab"=>"SmartLab", "amount"=>3000, "date"=>"2026-01-07", "xray"=>false, "echo"=>false, "mri"=>true, "ct"=>true, "oper"=>false],
    ["id"=>104, "doc"=>"Dr. Tariq", "lab"=>"SmartLab", "amount"=>1200, "date"=>"2026-01-09", "xray"=>false, "echo"=>false, "mri"=>false, "ct"=>true, "oper"=>false],
];
$tests_json = json_encode($tests);
?>
<?php
require_once '../../functions/auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { 
            background-color: #f4f6fb; 
            margin: 0; 
            font-family: 'Roboto', sans-serif;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Header */
        .doc-header {
            background: #fff;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 50px;
            box-sizing: border-box;
        }
        .doc-title {
            font-size: 1.2rem;
            color: #2c3e50;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Main Container */
        .doc-container {
            display: flex;
            flex: 1;
            padding: 15px;
            gap: 15px;
            overflow: hidden;
        }

        /* Sidebar - Doctor List */
        .doc-sidebar {
            width: 280px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            border: 1px solid #dbe3e8;
            overflow: hidden;
        }
        .sidebar-header {
            background: #34495e;
            color: white;
            padding: 12px;
            font-weight: bold;
            font-size: 0.95rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .doc-list {
            flex: 1;
            overflow-y: auto;
        }
        .doc-item {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background 0.1s;
        }
        .doc-item:hover { background: #f9f9f9; }
        .doc-item.active { background: #d6eaf8; border-left: 4px solid #3498db; }
        .doc-name { font-weight: 600; color: #333; display: block; }
        .doc-role { font-size: 0.8rem; color: #777; }

        /* Content Area */
        .doc-content {
            flex: 1;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            border: 1px solid #dbe3e8;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        
        /* Patient Daily Stats Strip */
        .stats-strip {
            background: #ecf0f1;
            padding: 15px;
            border-bottom: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .selected-doc-info h2 { margin: 0; font-size: 1.3rem; color: #2c3e50; }
        .selected-doc-info span { font-size: 0.9rem; color: #7f8c8d; }

        .date-filter {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 5px 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        .date-filter input { border: none; outline: none; font-size: 0.9rem; color: #555; cursor: pointer; }
        .stat-box {
            background: #27ae60;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
        }

        /* Patient Table */
        .patient-list {
            flex: 1;
            overflow-y: auto;
            padding: 0;
        }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; text-align: left; padding: 12px 15px; color: #555; font-size: 0.9rem; border-bottom: 2px solid #eee; position: sticky; top: 0; }
        td { padding: 10px 15px; border-bottom: 1px solid #f1f1f1; font-size: 0.9rem; color: #333; }
        tr:hover { background: #fbfbfb; }

        .btn-back {
            text-decoration: none; 
            color: #e74c3c; 
            font-weight: bold; 
            border:1px solid #e74c3c; 
            padding: 5px 15px; 
            border-radius:4px; 
            font-size:0.9rem; 
            white-space: nowrap;
        }

        /* Stock Card Button Styles */
        .btn { padding: 8px 15px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; color: white; display: inline-flex; align-items: center; gap: 5px; font-size: 0.9rem; text-decoration: none; }
        .btn-primary { background: #5c2d91; }
        
        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 300px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .modal-header { font-size: 1.1em; font-weight: bold; margin-bottom: 15px; color: #2c3e50; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 0.9em; color: #555; }
        .input-group input { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 10px; }
        .btn-save { background: #27ae60; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
        .btn-cancel { background: #e74c3c; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
        /* Center profile and right stats sizes */
        .doc-profile { flex: 0 0 640px; max-width: 640px; background: white; border-radius: 8px; border: 1px solid #dbe3e8; padding: 18px; box-shadow: 0 2px 5px rgba(0,0,0,0.03); overflow:auto; }
        /* Make right stats flexible so it fills remaining horizontal space */
        .doc-stats { flex: 1 1 auto; min-width: 360px; background: white; border-radius: 8px; border: 1px solid #dbe3e8; padding: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.03); overflow:auto; }
        .profile-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px 18px; align-items: start; }
        .profile-grid .full { grid-column: 1 / 4; }
        .profile-grid .span-2 { grid-column: 1 / 3; }
        .profile-grid label { font-weight:600; font-size:0.9rem; color:#333; display:block; }
        .profile-grid input { width:100%; padding:8px; margin-top:6px; box-sizing:border-box; }
        .save-row { display:flex; align-items:center; gap:12px; grid-column: 3; align-self: end; margin-top:6px; }
        .btn-save-primary { background:#2ecc71; color:#fff; border:0; padding:8px 12px; border-radius:4px; cursor:pointer; }
        .small-date { width:160px; padding:6px; margin-top:0; }
        .col-letter { display:inline-block; width:20px; font-weight:700; color:#7f8c8d; margin-right:6px; }
    </style>
</head>
<body>

    <div class="doc-header">
        <div class="doc-title"><i class="fas fa-user-md"></i> Doctor Dashboard</div>
        <div style="display:flex; gap:10px;">
            <!-- Always show New Doctor button on the top-right like in the design -->
            <button class="btn btn-primary" onclick="openAddDoctorModal()">
                <i class="fas fa-plus"></i> New Doctor
            </button>
            <?php if (function_exists('is_admin') && is_admin()): ?>
                <a href="../admin/dashboard.php" class="btn-back"><i class="fas fa-sign-out-alt"></i> Back</a>
            <?php else: ?>
                <a href="../logout.php" class="btn-back"><i class="fas fa-sign-out-alt"></i> Logout</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="doc-container">
        
        <!-- Sidebar -->
        <div class="doc-sidebar">
            <div class="sidebar-header">
                ALL DOCTORS
                <i class="fas fa-users"></i>
            </div>
            <div class="doc-list">
                <?php foreach($doctors as $d): ?>
                <div class="doc-item" onclick="selectDoctor(this, '<?= $d['name'] ?>', '<?= $d['designation'] ?>')">
                    <span class="doc-name"><?= $d['name'] ?></span>
                    <span class="doc-role"><?= $d['designation'] ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Main Content -->
        <div class="doc-content">
            <!-- Stats & Filter Strip -->
            <div class="stats-strip">
                <div class="selected-doc-info">
                    <h2 id="docName">Select a Doctor</h2>
                    <span id="docRole">-</span>
                </div>
                
                <div style="display: flex; gap: 20px; align-items: center;">
                    <div class="date-filter">
                        <i class="far fa-calendar-alt" style="color:#777;"></i>
                        <input type="date" id="checkDate" onchange="loadPatients()">
                    </div>
                    <div class="stat-box">
                        <i class="fas fa-check-circle"></i> Patients: <span id="pCount">0</span>
                    </div>
                </div>
            </div>

            <!-- Replace patient table with center profile + right stats -->
            <div style="display:flex; flex:1; gap:15px; overflow:hidden;">
                <!-- Center profile (wider, matching screenshot) -->
                <div class="doc-profile">
                    <h3>Doctor Profile</h3>
                    <form id="docForm" onsubmit="return false;">
                        <div class="profile-grid">
                                <div>
                                    <label>Name</label>
                                    <input type="text" id="docNameInput" />
                                </div>

                                <div>
                                    <label>Designation</label>
                                    <input type="text" id="docRoleInput" />
                                </div>

                                <div>
                                    <label>X-Ray (%)</label>
                                    <input type="number" id="xrayPct" />
                                </div>

                                <div>
                                    <label>MRI (%)</label>
                                    <input type="number" id="mriPct" />
                                </div>
                                <div>
                                    <label>CT Scan (%)</label>
                                    <input type="number" id="ctPct" />
                                </div>
                                <div>
                                    <label>Lab (%)</label>
                                    <input type="number" id="labPct" value="30" />
                                </div>
                                <div>
                                    <label>ECHO (%)</label>
                                    <input type="number" id="echoPct" value="30" />
                                </div>
                                <div>
                                    <label>Operation (%)</label>
                                    <input type="number" id="operPct" />
                                </div>

                                <div class="save-row">
                                    <div><button type="button" id="modifyBtn" class="btn-save-primary" onclick="modifyOrSaveProfile()">Modify</button></div>
                                </div>
                        </div>

                        <hr style="margin:18px 0;">
                        <h4>Referred Patients</h4>
                        <div class="patient-list" style="max-height:300px; overflow:auto;">
                            <table id="pTable">
                                <thead>
                                    <tr>
                                        <th>Token</th>
                                        <th>Patient Name</th>
                                        <th>Disease</th>
                                    </tr>
                                </thead>
                                <tbody id="pBody">
                                    <tr><td colspan="3" style="text-align:center; padding: 20px; color: #999;">Select a doctor to view patients</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>

                <!-- Right stats (narrower) -->
                <div class="doc-stats">
                    <h3>Referred Tests</h3>
                        <div style="display:flex; gap:12px; align-items:flex-end;">
                            <div style="display:flex; flex-direction:column; gap:4px;">
                                <label>From</label>
                                <input type="date" id="dateFrom" class="small-date" />
                            </div>
                            <div style="display:flex; flex-direction:column; gap:4px;">
                                <label>To</label>
                                <input type="date" id="dateTo" class="small-date" />
                            </div>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <button id="showBtn" class="btn" style="background:#3498db;" onclick="loadStats()">Show</button>
                                <button id="printBtn" class="btn" style="background:#2ecc71; color:#fff;" onclick="printStats()">Print</button>
                                <button id="exportBtn" class="btn" style="background:#f39c12; color:#fff;" onclick="exportStatsToExcel()">Export</button>
                            </div>
                        </div>

                    <div id="summary" style="margin-top:12px;">
                        <p>Total Tests: <span id="testCount">0</span></p>
                        <p>Total Amount: <span id="testAmount">0</span></p>
                        <p>Doctor Share: <span id="docShare">0</span></p>
                    </div>

                    <table id="testTable" style="width:100%; margin-top:10px; border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th style="padding:8px; border-bottom:1px solid #eee;">ID</th>
                                <th style="padding:8px; border-bottom:1px solid #eee;">Lab</th>
                                <th style="padding:8px; border-bottom:1px solid #eee;">X-Ray</th>
                                <th style="padding:8px; border-bottom:1px solid #eee;">Echo</th>
                                <th style="padding:8px; border-bottom:1px solid #eee;">MRI</th>
                                <th style="padding:8px; border-bottom:1px solid #eee;">CT Scan</th>
                                <th style="padding:8px; border-bottom:1px solid #eee;">Operation's</th>
                                <th style="padding:8px; border-bottom:1px solid #eee;">Amount</th>
                                <th style="padding:8px; border-bottom:1px solid #eee;">Date</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Add Doctor Modal -->
    <div class="modal-overlay" id="doctorModal">
        <div class="modal-box">
            <div class="modal-header">Add New Doctor</div>
            <!-- ID is auto-gen or hidden -->
            <div class="input-group">
                <label>Doctor Name</label>
                <input type="text" id="newDocName" placeholder="Dr. Name">
            </div>
            <div class="input-group">
                <label>Designation</label>
                <input type="text" id="newDocRole" placeholder="e.g. Cardiologist">
            </div>
            <div class="modal-actions">
                <button class="btn-cancel" onclick="closeAddDoctorModal()">Cancel</button>
                <button class="btn-save" onclick="saveNewDoctor()">Save</button>
            </div>
        </div>
    </div>

    <script>
        // Set Today's Date default
        document.getElementById('checkDate').valueAsDate = new Date();

        // Global Settings from Server
        const hmsSettings = <?= json_encode($settings) ?>;

        // track selected doctor
        let selectedDoc = null;
        // per-doctor profile storage (client-side)
        const doctorProfiles = {};

        // Tests data from server
        const tests = <?= $tests_json ?: '[]' ?>;

        function boolCell(v){ return v ? '✓' : ''; }

        function saveProfile(){
            const name = document.getElementById('docNameInput').value.trim();
            const role = document.getElementById('docRoleInput').value.trim();
            if(!name) { alert('Please enter name'); return; }
            const oldName = selectedDoc || document.getElementById('docName').innerText;
            // Update header and current list item
            document.getElementById('docName').innerText = name;
            document.getElementById('docRole').innerText = role || '-';
            selectedDoc = name;
            const active = document.querySelector('.doc-item.active');
            if(active){
                const nameEl = active.querySelector('.doc-name');
                const roleEl = active.querySelector('.doc-role');
                if(nameEl) nameEl.innerText = name;
                if(roleEl) roleEl.innerText = role;
                // update onclick to use new name/role (avoid string-escaping issues)
                active.onclick = function(){ selectDoctor(this, name, role); };
            }
            // If the doctor was renamed, move stored profile
            if(oldName && oldName !== name && doctorProfiles[oldName]){
                doctorProfiles[name] = doctorProfiles[oldName];
                delete doctorProfiles[oldName];
            }
            // Save profile values into doctorProfiles
            doctorProfiles[name] = {
                name: name,
                role: role,
                xray: document.getElementById('xrayPct').value,
                mri: document.getElementById('mriPct').value,
                ct: document.getElementById('ctPct').value,
                lab: document.getElementById('labPct').value,
                echo: document.getElementById('echoPct').value,
                oper: document.getElementById('operPct').value
            };
            alert('Profile saved for ' + name);
        }

        // Enable/disable profile inputs
        function setProfileEditable(enable){
            const ids = ['docNameInput','docRoleInput','xrayPct','mriPct','ctPct','labPct','echoPct','operPct'];
            ids.forEach(id => {
                const el = document.getElementById(id);
                if(el) el.disabled = !enable;
            });
        }

        // Toggle Modify / Save behavior
        function modifyOrSaveProfile(){
            const btn = document.getElementById('modifyBtn');
            if(!selectedDoc){ alert('Select a doctor first'); return; }
            if(btn.dataset.mode === 'edit'){
                // Save
                saveProfile();
                btn.innerText = 'Modify';
                btn.dataset.mode = 'modify';
                setProfileEditable(false);
            } else {
                // Enter edit mode
                btn.innerText = 'Save';
                btn.dataset.mode = 'edit';
                setProfileEditable(true);
                document.getElementById('docNameInput').focus();
            }
        }

        // Select first doctor by default on load
        document.addEventListener('DOMContentLoaded', () => {
             const firstDoc = document.querySelector('.doc-item');
             if(firstDoc) firstDoc.click();
        });

        function selectDoctor(el, name, role) {
            // Highlight
            document.querySelectorAll('.doc-item').forEach(d => d.classList.remove('active'));
            el.classList.add('active');

            // Update Header
            document.getElementById('docName').innerText = name;
            document.getElementById('docRole').innerText = role;

            // Update center profile inputs if present
            const nameInput = document.getElementById('docNameInput');
            // Load saved profile for this doctor if present
            const profile = doctorProfiles[name] || { name: name, role: role, xray:'', mri:'', ct:'', lab:'30', echo:'30', oper:'' };
            if(nameInput) { nameInput.value = profile.name; }
            const roleInput = document.getElementById('docRoleInput');
            if(roleInput) { roleInput.value = profile.role; }
            // set other fields
            ['xrayPct','mriPct','ctPct','labPct','echoPct','operPct'].forEach(id => {
                const el = document.getElementById(id);
                if(el) el.value = profile[id.replace('Pct','')] !== undefined ? profile[id.replace('Pct','')] : profile[id.replace('Pct','')];
            });

            // Disable editing until Modify clicked
            setProfileEditable(false);
            const btn = document.getElementById('modifyBtn');
            if(btn){ btn.innerText = 'Modify'; btn.dataset.mode = 'modify'; }

            selectedDoc = name;

            loadPatients();
        }


        const allPatients = <?= $patients_json ?: '[]' ?>;

        function loadPatients() {
            const date = document.getElementById('checkDate').value; // We can filter by date too if needed later
            const tbody = document.getElementById('pBody');
            const currentDocName = document.getElementById('docName').innerText;

            // Filter patients for this doctor
            // Note: 'ref_by' in patients.json stores the Doctor Name (e.g. "Dr. Tariq")
            const myPatients = allPatients.filter(p => p.ref_by === currentDocName);
            
            let html = '';
            if(myPatients.length === 0) {
                 html = '<tr><td colspan="5" style="text-align:center; padding: 20px; color: #999;">No patients found for this doctor.</td></tr>';
            } else {
                myPatients.forEach((p, index) => {
                    const time = '09:00 AM'; // Mock time as it's not in DB yet
                    const status = '<span style="color:green; font-weight:bold;">Checked</span>'; 
                    
                    html += `
                        <tr>
                            <td style="font-weight:bold; color:#555;">${p.id}</td>
                            <td>${p.name}</td>
                            <td>${p.disease || '-'}</td>
                            <td>${time}</td>
                            <td>${status}</td>
                        </tr>
                    `;
                });
            }
            
            tbody.innerHTML = html;
            document.getElementById('pCount').innerText = myPatients.length;
        }

        function loadStats(){
            const from = document.getElementById('dateFrom').value;
            const to = document.getElementById('dateTo').value;
            // Read per-test percentages from profile inputs
            const xrayPct = parseFloat(document.getElementById('xrayPct')?.value) || 0;
            const echoPct = parseFloat(document.getElementById('echoPct')?.value) || 0;
            const mriPct = parseFloat(document.getElementById('mriPct')?.value) || 0;
            const ctPct = parseFloat(document.getElementById('ctPct')?.value) || 0;
            const operPct = parseFloat(document.getElementById('operPct')?.value) || 0;
            const labPct = parseFloat(document.getElementById('labPct')?.value) || 0;
            const tbody = document.querySelector('#testTable tbody');
            tbody.innerHTML = '';
            let count=0, amount=0, docShareSum=0;
            if(!selectedDoc){ alert('Select a doctor first'); return; }
            if(!from || !to){ alert('Please pick the date range first'); document.getElementById('dateFrom').focus(); return; }
            tests.forEach(t => {
                if(t.doc === selectedDoc){
                    if(t.date >= from && t.date <= to){
                        count++; const amt = parseFloat(t.amount || 0); amount += amt;
                        // determine applicable pct for this test
                        let pct = 0;
                        if(t.xray) pct = xrayPct;
                        else if(t.echo) pct = echoPct;
                        else if(t.mri) pct = mriPct;
                        else if(t.ct) pct = ctPct;
                        else if(t.oper) pct = operPct;
                        else pct = labPct; // fallback to lab
                        const thisShare = amt * pct / 100;
                        docShareSum += thisShare;
                        tbody.innerHTML += `<tr>
                            <td style="padding:8px;border-bottom:1px solid #eee;">${t.id}</td>
                            <td style="padding:8px;border-bottom:1px solid #eee; text-align:center;">${boolCell(t.lab)}</td>
                            <td style="padding:8px;border-bottom:1px solid #eee; text-align:center;">${boolCell(t.xray)}</td>
                            <td style="padding:8px;border-bottom:1px solid #eee; text-align:center;">${boolCell(t.echo)}</td>
                            <td style="padding:8px;border-bottom:1px solid #eee; text-align:center;">${boolCell(t.mri)}</td>
                            <td style="padding:8px;border-bottom:1px solid #eee; text-align:center;">${boolCell(t.ct)}</td>
                            <td style="padding:8px;border-bottom:1px solid #eee; text-align:center;">${boolCell(t.oper)}</td>
                            <td style="padding:8px;border-bottom:1px solid #eee;">${t.amount}</td>
                            <td style="padding:8px;border-bottom:1px solid #eee; text-align:right;">${thisShare.toFixed(2)}</td>
                            <td style="padding:8px;border-bottom:1px solid #eee;">${t.date}</td>
                        </tr>`;
                    }
                }
            });
            document.getElementById('testCount').innerText = count;
            document.getElementById('testAmount').innerText = amount;
            document.getElementById('docShare').innerText = docShareSum.toFixed(2);
        }

        // Gather current profile values (from stored profiles or inputs)
        function getCurrentProfile(){
            const name = selectedDoc || document.getElementById('docNameInput').value.trim();
            const profile = doctorProfiles[name] || {
                name: name,
                role: document.getElementById('docRoleInput').value || '',
                xray: document.getElementById('xrayPct').value || '',
                mri: document.getElementById('mriPct').value || '',
                ct: document.getElementById('ctPct').value || '',
                lab: document.getElementById('labPct').value || '',
                echo: document.getElementById('echoPct').value || '',
                oper: document.getElementById('operPct').value || ''
            };
            return profile;
        }

        function getPatientsForSelectedDoc(){
            const currentDocName = document.getElementById('docName').innerText;
            return allPatients.filter(p => p.ref_by === currentDocName);
        }

        function getTestsForSelectedDocRange(from, to){
            if(!selectedDoc) return [];
            return tests.filter(t => t.doc === selectedDoc && t.date >= from && t.date <= to);
        }

        function printStats(){
            const from = document.getElementById('dateFrom').value;
            const to = document.getElementById('dateTo').value;
            if(!selectedDoc){ alert('Select a doctor first'); return; }
            if(!from || !to){ alert('Please pick the date range first'); document.getElementById('dateFrom').focus(); return; }

            const profile = getCurrentProfile();
            const patients = getPatientsForSelectedDoc();
            const testList = getTestsForSelectedDocRange(from,to);
            const commission = parseFloat(document.getElementById('labPct')?.value) || 0;
            let total = 0;
            testList.forEach(t => total += parseFloat(t.amount || 0));
            const docShare = (total * commission / 100).toFixed(2);

            const isThermal = (hmsSettings.doctor_format === 'thermal');
            // Fix path: DB has 'public/uploads/...', we are in 'public/Doctors/', so we need '../../' to go to root
            const logoSrc = hmsSettings.hospital_logo ? ('../../' + hmsSettings.hospital_logo) : '';
            const logoHtml = logoSrc ? `<img src="${logoSrc}" style="${isThermal ? 'height:40px; margin-bottom:5px;' : 'height:60px; margin-bottom:10px;'}">` : '';
            
            const headerHtml = `
                <div style="text-align:center; padding-bottom:${isThermal?'5px':'15px'}; border-bottom:1px solid #ccc; margin-bottom:${isThermal?'10px':'20px'};">
                    ${logoHtml}
                    <h2 style="margin:5px 0; color:#2c3e50; font-size:${isThermal?'16px':'24px'};">${hmsSettings.hospital_name || 'Hospital Name'}</h2>
                    <div style="font-size:${isThermal?'10px':'12px'}; color:#555;">
                        ${hmsSettings.hospital_address || ''} 
                        ${hmsSettings.hospital_phone ? ' | ' + hmsSettings.hospital_phone : ''}
                    </div>
                </div>`;

            let css = '';
            if(isThermal) {
                 css = `body{font-family:'Courier New', monospace; padding:5px; width:80mm; margin:0 auto; font-size:12px;} table{border-collapse:collapse;width:100%;margin-top:5px; font-size:11px;} th,td{border-bottom:1px dashed #000; padding:4px; text-align:left; border-top:none; border-left:none; border-right:none;} h3{font-size:14px; margin:10px 0 5px;} h4{font-size:12px; margin:5px 0;}`;
            } else {
                 css = `body{font-family:Arial,Helvetica,sans-serif;padding:30px}table{border-collapse:collapse;width:100%;margin-top:15px}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#f9f9f9}`;
            }

            let html = `<html><head><title>Report - ${profile.name}</title><style>${css}</style></head><body>`;
            
            html += headerHtml;

            html += `<h3>Doctor Profile: ${profile.name}</h3>`;
            html += `<p>Designation: ${profile.role || '-'}</p>`;
            html += `<p>X-Ray: ${profile.xray || '-'}%, MRI: ${profile.mri || '-'}%, CT: ${profile.ct || '-'}%, ECHO: ${profile.echo || '-'}%, Operation: ${profile.oper || '-'}%, Lab: ${profile.lab || '-' }%</p>`;

            html += `<h3>Referred Patients (${patients.length})</h3>`;
            html += `<table><thead><tr><th>Token</th><th>Patient Name</th><th>Disease</th></tr></thead><tbody>`;
            if(patients.length === 0){ html += `<tr><td colspan="3">No patients found for this doctor.</td></tr>`; }
            else { patients.forEach(p => { html += `<tr><td>${p.id}</td><td>${p.name}</td><td>${p.disease || '-'}</td></tr>`; }); }
            html += `</tbody></table>`;

            html += `<h3>Referred Tests (${testList.length})</h3>`;
            html += `<p>From: ${from} To: ${to}</p>`;
            html += `<table><thead><tr><th>ID</th><th>Lab</th><th>X-Ray</th><th>Echo</th><th>MRI</th><th>CT Scan</th><th>Operation</th><th>Amount</th><th>Doc Share</th><th>Date</th></tr></thead><tbody>`;
            if(testList.length === 0){ html += `<tr><td colspan="10">No tests in this range.</td></tr>`; }
            else { testList.forEach(t => { 
                // compute per-test share using profile percentages
                let pct = 0;
                if(t.xray) pct = parseFloat(profile.xray) || 0;
                else if(t.echo) pct = parseFloat(profile.echo) || 0;
                else if(t.mri) pct = parseFloat(profile.mri) || 0;
                else if(t.ct) pct = parseFloat(profile.ct) || 0;
                else if(t.oper) pct = parseFloat(profile.oper) || 0;
                else pct = parseFloat(profile.lab) || 0;
                const share = (parseFloat(t.amount||0) * pct / 100).toFixed(2);
                html += `<tr><td>${t.id}</td><td>${t.lab}</td><td>${t.xray? '✓':''}</td><td>${t.echo? '✓':''}</td><td>${t.mri? '✓':''}</td><td>${t.ct? '✓':''}</td><td>${t.oper? '✓':''}</td><td>${t.amount}</td><td>${share}</td><td>${t.date}</td></tr>`; 
            }); }
            html += `</tbody></table>`;

            html += `<h4>Total Tests: ${testList.length}</h4>`;
            html += `<h4>Total Amount: ${total}</h4>`;
            html += `<h4>Doctor Share (${commission}%): ${docShare}</h4>`;

            html += `</body></html>`;

            const w = window.open('', '_blank');
            w.document.write(html);
            w.document.close();
            w.focus();
            setTimeout(()=>{ w.print(); }, 300);
        }

        function escapeCsvVal(v){ if(v===null||v===undefined) return ''; return '"'+String(v).replace(/"/g,'""')+'"'; }

        function exportStatsToExcel(){
            const from = document.getElementById('dateFrom').value;
            const to = document.getElementById('dateTo').value;
            if(!selectedDoc){ alert('Select a doctor first'); return; }
            if(!from || !to){ alert('Please pick the date range first'); document.getElementById('dateFrom').focus(); return; }

            const profile = getCurrentProfile();
            const patients = getPatientsForSelectedDoc();
            const testList = getTestsForSelectedDocRange(from,to);
            const commission = parseFloat(document.getElementById('labPct')?.value) || 0;
            let total = 0;
            testList.forEach(t => total += parseFloat(t.amount || 0));
            const docShare = (total * commission / 100).toFixed(2);

            let rows = [];
            rows.push(['Doctor Profile','']);
            rows.push(['Name', profile.name]);
            rows.push(['Designation', profile.role || '-']);
            rows.push(['X-Ray (%)', profile.xray || '-']);
            rows.push(['MRI (%)', profile.mri || '-']);
            rows.push(['CT Scan (%)', profile.ct || '-']);
            rows.push(['ECHO (%)', profile.echo || '-']);
            rows.push(['Operation (%)', profile.oper || '-']);
            rows.push(['Lab (%)', profile.lab || '-']);
            rows.push([]);
            rows.push(['Referred Patients']);
            rows.push(['Token','Patient Name','Disease']);
            patients.forEach(p => { rows.push([p.id, p.name, p.disease || '-']); });
            rows.push([]);
            rows.push(['Referred Tests']);
            rows.push(['ID','Lab','X-Ray','Echo','MRI','CT Scan','Operation','Amount','Doc Share','Date']);
            testList.forEach(t => {
                let pct = 0;
                if(t.xray) pct = parseFloat(profile.xray) || 0;
                else if(t.echo) pct = parseFloat(profile.echo) || 0;
                else if(t.mri) pct = parseFloat(profile.mri) || 0;
                else if(t.ct) pct = parseFloat(profile.ct) || 0;
                else if(t.oper) pct = parseFloat(profile.oper) || 0;
                else pct = parseFloat(profile.lab) || 0;
                const share = (parseFloat(t.amount||0) * pct / 100).toFixed(2);
                rows.push([t.id, t.lab, t.xray? 'Yes':'' , t.echo? 'Yes':'', t.mri? 'Yes':'', t.ct? 'Yes':'', t.oper? 'Yes':'', t.amount, share, t.date]);
            });
            rows.push([]);
            rows.push(['Total Tests', testList.length]);
            rows.push(['Total Amount', total]);
            rows.push([`Doctor Share (${commission}%)`, docShare]);

            // convert to CSV
            const csv = rows.map(r => r.map(c=>escapeCsvVal(c)).join(',')).join('\r\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            const fname = (profile.name || 'doctor') + '_report_' + from + '_' + to + '.csv';
            a.download = fname.replace(/\s+/g,'_');
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }

        // Modal Logic
        function openAddDoctorModal() {
            document.getElementById('doctorModal').style.display = 'flex';
            document.getElementById('newDocName').value = '';
            document.getElementById('newDocRole').value = '';
            document.getElementById('newDocName').focus();
        }

        function closeAddDoctorModal() {
            document.getElementById('doctorModal').style.display = 'none';
        }

        function saveNewDoctor() {
            const name = document.getElementById('newDocName').value.trim();
            const role = document.getElementById('newDocRole').value.trim();
            
            if(!name || !role) {
                alert("Please enter both Name and Designation.");
                return;
            }

            // Send to backend
            fetch('api/save_doctor_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name: name, designation: role })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    // Create new DOM element
                    const newItem = document.createElement('div');
                    newItem.className = 'doc-item';
                    newItem.setAttribute('onclick', `selectDoctor(this, '${name}', '${role}')`);
                    newItem.innerHTML = `
                        <span class="doc-name">${name}</span>
                        <span class="doc-role">${role}</span>
                    `;

                    // Append to list
                    document.querySelector('.doc-list').appendChild(newItem);
                    
                    // Optionally select it immediately
                    selectDoctor(newItem, name, role);

                    closeAddDoctorModal();
                    alert("New Doctor Added and Saved!");
                } else {
                    alert("Error saving doctor: " + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("An error occurred while saving.");
            });
        }
    </script>
</body>
</html>
