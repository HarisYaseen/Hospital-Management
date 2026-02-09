<?php
require_once '../../functions/auth.php';
require_login();

if (!is_admin()) {
    header("Location: ../logout.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Settings - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Roboto', sans-serif; background: #f4f6fb; height: 100vh; display: flex; overflow: hidden; }
        
        /* Sidebar */
        .sidebar { width: 260px; background: #fff; border-right: 1px solid #e0e0e0; display: flex; flex-direction: column; height: 100%; }
        .brand { padding: 20px; font-size: 1.2rem; font-weight: bold; color: #2c3e50; border-bottom: 1px solid #f0f0f0; display: flex; align-items: center; gap: 10px; }
        .menu { flex: 1; overflow-y: auto; padding: 10px 0; }
        .menu-item { padding: 12px 20px; cursor: pointer; display: flex; align-items: center; gap: 12px; color: #555; transition: 0.2s; font-size: 0.95rem; }
        .menu-item:hover { background: #f8f9fa; color: #007bff; }
        .menu-item.active { background: #e3f2fd; color: #0d47a1; border-right: 3px solid #0d47a1; }
        .menu-item i { width: 20px; text-align: center; }

        /* Main Content */
        .main { flex: 1; padding: 20px; display: flex; flex-direction: column; overflow: hidden; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .page-title { font-size: 1.5rem; color: #333; font-weight: bold; }
        .content-box { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .table-container { flex: 1; overflow-y: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 15px; text-align: left; font-weight: 600; color: #555; position: sticky; top: 0; border-bottom: 1px solid #eee; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #333; }
        tr:hover { background: #fafafa; }
        
        .btn { padding: 8px 15px; border-radius: 4px; border: none; cursor: pointer; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }
        .btn-sm { padding: 6px 10px; font-size: 0.9rem; border-radius: 6px; }
        .btn-primary { background: #007bff; color: white; }
        .btn-primary:hover { background: #0056b3; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-warning { background: #ffc107; color: #333; }
        .btn-info { background: #17a2b8; color: white; }
        .btn-back { background: white; border: 1px solid #ddd; color: #333; }

        /* Table refinements to match screenshot */
        table { width: 100%; border-collapse: separate; border-spacing: 0; }
        td { padding: 18px 15px; border-bottom: 1px solid #f1f1f1; color: #333; }
        th { padding: 18px 15px; }
        .dept-buttons .btn-info { background: #17a2b8; border-radius: 6px; color: #fff; }
        .dept-buttons .btn-info:hover { background: #138496; }
        .password-cell { display: flex; align-items: center; gap: 12px; }
        .password-dots { font-size: 1.1rem; color: #333; }
        .action-right { text-align: right; }
        
        /* Modal */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; }
        .modal-box { background: white; padding: 25px; border-radius: 8px; width: 500px; box-shadow: 0 5px 20px rgba(0,0,0,0.2); max-height: 90vh; overflow-y: auto; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; font-size: 0.9rem; }
        .form-group input:not([type="checkbox"]), .form-group select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .check-item { display: flex; align-items: center; margin-bottom: 5px; gap: 8px; }
        .check-item input { margin: 0; cursor: pointer; }
        
        .perm-section { margin-top: 10px; border-top: 1px solid #eee; padding-top: 10px; }
        .perm-title { font-size: 0.85rem; font-weight: bold; color: #666; margin-bottom: 5px; }
        .perm-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 5px; margin-bottom: 10px; }
        .perm-box { font-size: 0.9rem; display: flex; align-items: center; gap: 5px; }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand"><i class="fas fa-user-cog"></i> Settings</div>
        <div class="menu">
            <div class="menu-item active" onclick="showTab('general', this)"><i class="fas fa-cogs"></i> General Settings</div>
            <div class="menu-item" onclick="showTab('users', this)"><i class="fas fa-users-cog"></i> User Management</div>
            <div class="menu-item" onclick="showTab('online', this)"><i class="fas fa-signal"></i> Online Users</div>
        </div>
    </div>

    <!-- Main -->
    <div class="main">
        
        <!-- USER MANAGEMENT TAB -->
        <div id="tab-users" class="tab-content" style="display:none; height:100%; flex-direction:column;">
            <div class="page-header">
                <div>
                   <div class="page-title" id="pageTitle">User Management</div>
                   <div style="color: #666; font-size: 0.9rem; margin-top: 5px;">Manage system access</div>
                </div>
                 <div style="display:flex; gap:10px;">
                    <button class="btn btn-primary" onclick="openModal()">
                        <i class="fas fa-plus"></i> Add User
                    </button>
                    <a href="../admin/dashboard.php" class="btn btn-back">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>

            <!-- Dept Filter -->
            <div style="margin-bottom: 15px; display:flex; gap:10px; overflow-x:auto; padding-bottom:5px;">
                <button class="btn btn-sm btn-info" onclick="selectDept('admin')">Admin</button>
                <button class="btn btn-sm btn-info" onclick="selectDept('account')">Accounts</button>
                <button class="btn btn-sm btn-info" onclick="selectDept('pharmacy')">Pharmacy</button>
                <!-- Removed Doctor Dept Button -->
                <button class="btn btn-sm btn-info" onclick="selectDept('laboratory')">Lab</button>
                <button class="btn btn-sm btn-info" onclick="selectDept('echo')">Echo</button>
                <button class="btn btn-sm btn-info" onclick="selectDept('ctscan')">CT Scan</button>
                <button class="btn btn-sm btn-info" onclick="selectDept('xray')">X Ray</button>
                <button class="btn btn-sm btn-info" onclick="selectDept('ot')">OT</button>
                <!-- Add others as needed -->
            </div>

            <div class="content-box">
                <div class="table-container">
                    <table id="userTable">
                        <thead>
                            <tr>
                                <th style="width: 50px;">ID</th>
                                <th>Username</th>
                                <th>Password</th>
                                <th>Role</th>
                                <th style="width: 200px; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="userBody"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ONLINE USERS TAB -->
        <div id="tab-online" class="tab-content" style="display:none; height:100%; flex-direction:column;">
            <div class="page-header">
                <div>
                    <div class="page-title">Online Users</div>
                    <div style="color: #666; font-size: 0.9rem; margin-top: 5px;">See which users are currently active</div>
                </div>
            </div>
            <div class="content-box" style="padding:15px; margin-bottom:15px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <div style="font-weight:600; color:#333;">
                        <i class="fas fa-signal"></i> Online Users
                        <span id="onlineWindowLabel" style="font-size:0.8rem; color:#777; margin-left:6px;"></span>
                    </div>
                    <button class="btn btn-sm btn-info" onclick="loadOnlineUsers()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
                <div id="onlineUsersList" style="font-size:0.9rem; color:#555;">
                    Loading...
                </div>
            </div>
        </div>

        <!-- GENERAL SETTINGS TAB -->
        <div id="tab-general" class="tab-content" style="display:flex; height:100%; flex-direction:column;">
            <div class="page-header">
                <div>
                    <div class="page-title">General Settings</div>
                    <div style="color: #666; font-size: 0.9rem; margin-top: 5px;">Configure Hospital Details & Logo</div>
                </div>
                <div style="display:flex; gap:10px;">
                    <a href="../admin/dashboard.php" class="btn btn-back">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>

            <div class="content-box" style="padding: 40px; overflow-y:auto; align-items: center;">
                <form id="settingsForm" onsubmit="saveHospitalSettings(event)" enctype="multipart/form-data" style="width: 100%; max-width: 800px; background: #fff;">
                    
                    <div class="row" style="display: flex; gap: 40px; flex-wrap: wrap;">
                        <!-- Logo Section -->
                        <div style="flex: 1; min-width: 250px; text-align: center; border-right: 1px solid #eee; padding-right: 20px;">
                            <h4 style="margin-top: 0; color: #444; margin-bottom: 20px;">Hospital Logo</h4>
                            
                            <div style="width: 180px; height: 180px; border: 3px dashed #e1e1e1; border-radius: 50%; margin: 0 auto 20px; display: flex; justify-content: center; align-items: center; overflow: hidden; position: relative; background: #fafafa; transition: border-color 0.3s;">
                                <img id="logoPreview" src="" alt="Logo" style="max-width: 100%; max-height: 100%; display: none;">
                                <div id="logoPlaceholder" style="text-align: center; color: #bbb;">
                                    <i class="fas fa-image fa-2x mb-2"></i><br>
                                    <span style="font-size: 0.8rem;">No Logo Selected</span>
                                </div>
                            </div>
                            
                            <input type="file" name="logo" id="logoInput" accept="image/*" onchange="previewLogo(this)" style="display: none;">
                            <button type="button" class="btn btn-secondary mx-auto" onclick="document.getElementById('logoInput').click()" style="background: #6c757d; border: none; padding: 10px 20px; border-radius: 20px;">
                                <i class="fas fa-camera mr-2"></i> Upload New Logo
                            </button>
                            <p style="margin-top: 10px; font-size: 0.8rem; color: #888;">Recommended: Square PNG/JPG (200x200)</p>
                        </div>

                        <!-- Details Section -->
                        <div style="flex: 2; min-width: 300px;">
                            <h4 style="margin-top: 0; color: #444; margin-bottom: 20px;">Hospital Details</h4>

                            <div class="form-group">
                                <label style="color: #555;"><i class="fas fa-hospital-alt mr-2" style="color: #007bff; width: 20px;"></i> Hospital Name</label>
                                <input type="text" name="hospital_name" id="hName" required placeholder="e.g. Smart Health Care" style="padding: 12px; font-size: 1rem; background: #fdfdfd;">
                            </div>

                            <div class="form-group">
                                <label style="color: #555;"><i class="fas fa-phone-alt mr-2" style="color: #28a745; width: 20px;"></i> Phone Number</label>
                                <input type="text" name="hospital_phone" id="hPhone" placeholder="e.g. +92-300-1234567" style="padding: 12px; font-size: 1rem; background: #fdfdfd;">
                            </div>

                            <div class="form-group">
                                <label style="color: #555;"><i class="fas fa-map-marker-alt mr-2" style="color: #dc3545; width: 20px;"></i> Address</label>
                                <textarea name="hospital_address" id="hAddress" rows="3" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:4px; font-family: inherit; font-size: 1rem; background: #fdfdfd;" placeholder="e.g. 123 Main St, Medical City"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block" style="padding: 12px; font-size: 1.1rem; border-radius: 6px; box-shadow: 0 4px 6px rgba(0,123,255,0.2); margin-top: 20px;">
                                <i class="fas fa-save mr-2"></i> Save Hospital Details
                            </button>
                        </div>
                    </div>
                </form>

                <br><hr><br>
                
                <form id="printerForm" onsubmit="savePrinterSettings(event)" style="width: 100%; max-width: 800px; background: #fff;">
                    <div class="row" style="display: flex; gap: 40px; flex-wrap: wrap;">
                         <!-- Printer Configuration Section -->
                        <div style="flex: 2; min-width: 300px; padding-left: 10px;">
                             <h4 style="margin-top: 0; color: #444; margin-bottom: 20px;">Printer Configuration</h4>
                             
                             <div class="alert alert-info" style="background: #e3f2fd; color: #0d47a1; padding: 10px; font-size: 0.9rem; border-radius: 4px; margin-bottom:15px;">
                                <i class="fas fa-info-circle"></i> These settings are used for "Direct Print" functionality. The printer names must match exactly as they appear in Windows Printers & Scanners.
                             </div>

                            <!-- Unified Print Configuration Table -->
                            <h5 style="margin-top: 20px; color: #444; border-bottom: 2px solid #eee; padding-bottom: 10px;">
                                <i class="fas fa-print" style="color: #666;"></i> Print Routing Configuration
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" style="background: white;">
                                    <thead style="background: #f8f9fa;">
                                        <tr>
                                            <th style="width: 30%;">Document Type</th>
                                            <th style="width: 45%;">Target Printer</th>
                                            <th style="width: 25%;">Default Format</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Invoice -->
                                        <tr>
                                            <td style="vertical-align: middle; font-weight: 500;">
                                                <i class="fas fa-file-invoice-dollar mr-2 text-primary"></i> Pharmacy Invoice
                                            </td>
                                            <td>
                                                <select name="invoice_printer" id="invMsg" class="form-control printer-select">
                                                    <option value="">Loading...</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="invoice_format" id="invFmt" class="form-control">
                                                    <option value="a4">A4 (Standard)</option>
                                                    <option value="thermal">Thermal (Receipt)</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <!-- Lab Report -->
                                        <tr>
                                            <td style="vertical-align: middle; font-weight: 500;">
                                                <i class="fas fa-flask mr-2" style="color: #e83e8c;"></i> Lab Report
                                            </td>
                                            <td>
                                                <select name="lab_printer" id="labMsg" class="form-control printer-select">
                                                    <option value="">Loading...</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="lab_format" id="labFmt" class="form-control">
                                                    <option value="a4">A4 (Standard)</option>
                                                    <option value="thermal">Thermal (Receipt)</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <!-- Lab Receipt -->
                                        <tr>
                                            <td style="vertical-align: middle; font-weight: 500;">
                                                <i class="fas fa-receipt mr-2 text-success"></i> Lab Receipt
                                            </td>
                                            <td>
                                                <select name="lab_receipt_printer" id="labRcptMsg" class="form-control printer-select">
                                                    <option value="">Loading...</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="lab_receipt_format" id="labRcptFmt" class="form-control">
                                                    <option value="a4">A4 (Standard)</option>
                                                    <option value="thermal">Thermal (Receipt)</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <!-- Pharmacy Report -->
                                        <tr>
                                            <td style="vertical-align: middle; font-weight: 500;">
                                                <i class="fas fa-chart-line mr-2 text-warning"></i> Sales Report
                                            </td>
                                            <td>
                                                <select name="pharmacy_report_printer" id="pharRptMsg" class="form-control printer-select">
                                                    <option value="">Loading...</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="pharmacy_report_format" id="pharRptFmt" class="form-control">
                                                    <option value="a4">A4 (Standard)</option>
                                                    <option value="thermal">Thermal (Receipt)</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <!-- OPD Ticket -->
                                        <tr>
                                            <td style="vertical-align: middle; font-weight: 500;">
                                                <i class="fas fa-hospital-user mr-2 text-info"></i> OPD Ticket
                                            </td>
                                            <td>
                                                <select name="opd_printer" id="opdMsg" class="form-control printer-select">
                                                    <option value="">Loading...</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="opd_format" id="opdFmt" class="form-control">
                                                    <option value="a4">A4 (Standard)</option>
                                                    <option value="thermal">Thermal (Receipt)</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <!-- Doctor Report -->
                                    <!-- Removed Doctor Report Setting -->
                                    </tbody>
                                </table>
                            </div>

                             <div class="form-group">
                                <label style="color: #555;"><i class="fab fa-chrome mr-2" style="color: #fd7e14; width: 20px;"></i> Chrome Executable Path</label>
                                <input type="text" name="chrome_path" id="chrPath" placeholder="e.g. C:\Program Files\Google\Chrome\Application\chrome.exe" style="padding: 12px; font-size: 1rem; background: #fdfdfd;">
                                <small style="display:block; color:#888; margin-top:5px;">Required for headless printing background task.</small>
                            </div>
                             
                             <button type="submit" class="btn btn-primary btn-block" style="padding: 12px; font-size: 1.1rem; border-radius: 6px; box-shadow: 0 4px 6px rgba(0,123,255,0.2); margin-top: 20px;">
                                <i class="fas fa-save mr-2"></i> Save Routing Configuration
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- ... (Modals remain same) ... -->
    <!-- Add/Edit User Modal -->
    <div class="modal-overlay" id="addModal">
        <div class="modal-box">
            <h3 style="margin-top:0; margin-bottom:20px;" id="modalTitle">Add New User</h3>
            <input type="hidden" id="userId"> 
            
            <div class="form-group">
                <label>Select Departments</label>
                <div style="max-height: 150px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; border-radius: 4px; background: #f9f9f9;">
                    <div class="check-item"><input type="checkbox" name="roles" value="admin" onchange="renderPermissions()"> Administrator</div>
                    <div class="check-item"><input type="checkbox" name="roles" value="account" onchange="renderPermissions()"> Accounts</div>
                    <div class="check-item"><input type="checkbox" name="roles" value="pharmacy" onchange="renderPermissions()"> Pharmacy</div>
                    <!-- Removed Doctor Role Checkbox -->
                    <div class="check-item"><input type="checkbox" name="roles" value="laboratory" onchange="renderPermissions()"> Laboratory</div>
                    <div class="check-item"><input type="checkbox" name="roles" value="echo" onchange="renderPermissions()"> Echo</div>
                    <div class="check-item"><input type="checkbox" name="roles" value="ctscan" onchange="renderPermissions()"> CT-Scan</div>
                    <div class="check-item"><input type="checkbox" name="roles" value="xray" onchange="renderPermissions()"> X-Ray</div>
                    <div class="check-item"><input type="checkbox" name="roles" value="ot" onchange="renderPermissions()"> Operation Theater</div>
                    <div class="check-item"><input type="checkbox" name="roles" value="mri" onchange="renderPermissions()"> MRI</div>
                </div>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" id="newUsername" placeholder="Enter username">
            </div>
            
            <div class="form-group" id="pwdGroup">
                <label>Password</label>
                <input type="password" id="newPassword" placeholder="Enter password">
            </div>

            <div id="permissionContainer">
                <!-- Dynamic Permissions -->
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button class="btn btn-back" onclick="closeModal()">Cancel</button>
                <button class="btn btn-primary" onclick="saveUser()">Save User</button>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal-overlay" id="pwdModal">
        <div class="modal-box" style="width:300px;">
            <h3 style="margin-top:0; margin-bottom:15px;">Change Password</h3>
            <input type="hidden" id="pwdUserId">
            <div class="form-group">
                <label>Old Password</label>
                <input type="password" id="oldPwdInput" placeholder="Verify Old Password">
            </div>
            <div class="form-group">
                <label>New Password</label>
                <input type="password" id="changePwdInput">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button class="btn btn-back" onclick="closePwdModal()">Cancel</button>
                <button class="btn btn-primary" onclick="saveNewPassword()">Update</button>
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
        // --- TABS LOGIC ---
        function showTab(tabName, el) {
            document.querySelectorAll('.tab-content').forEach(div => div.style.display = 'none');
            document.getElementById('tab-' + tabName).style.display = 'flex';
            
            document.querySelectorAll('.menu-item').forEach(item => item.classList.remove('active'));
            el.classList.add('active');

            if (tabName === 'users') {
                 loadUsers(currentRole);
            } else if (tabName === 'general') {
                 loadSettings();
            } else if (tabName === 'online') {
                 loadOnlineUsers();
            }
        }

        // --- GENERAL SETTINGS ---
        function loadSettings() {
             // 1. Fetch Printers First
             fetch('../../public/pharmacy/api/get_printers.php') // Try absolute-ish path relative to web root if possible, or robust relative
             .then(res => res.json())
             .then(pData => {
                 const invSelect = document.getElementById('invMsg');
                 const labSelect = document.getElementById('labMsg');
                 
                 let printerOptions = '<option value="">-- Select Printer --</option>';
                 if(pData.success) {
                     pData.printers.forEach(p => {
                         printerOptions += `<option value="${p}">${p}</option>`;
                     });
                 } else {
                     printerOptions = '<option value="">Error loading printers</option>';
                 }
                 
                 // Populate ALL printer dropdowns in the grid
                 const selects = document.querySelectorAll('.printer-select');
                 selects.forEach(sel => {
                     sel.innerHTML = printerOptions;
                 });
                 
                 // 2. Then Fetch Settings
                 return fetch('api/get_settings.php');
             })
             .then(res => res.json())
             .then(data => {
                    // Provide example defaults when DB returns empty so user sees sample data
                    const _defaults = {
                        hospital_name: 'SAT Software Solutions',
                        hospital_phone: '03125547247',
                        hospital_address: 'Mardan Road , Jalal Shah Market ,Near Bank Al Habib (Swabi)'
                    };

                    document.getElementById('hName').value = (data.hospital_name && data.hospital_name.trim()) ? data.hospital_name : _defaults.hospital_name;
                    document.getElementById('hAddress').value = (data.hospital_address && data.hospital_address.trim()) ? data.hospital_address : _defaults.hospital_address;
                    document.getElementById('hPhone').value = (data.hospital_phone && data.hospital_phone.trim()) ? data.hospital_phone : _defaults.hospital_phone;
                    
                    // Set selected values for dropdowns
                    document.getElementById('invMsg').value = data.invoice_printer || '';
                    document.getElementById('labMsg').value = data.lab_printer || '';
                    document.getElementById('invFmt').value = data.invoice_format || 'a4';
                    document.getElementById('labFmt').value = data.lab_format || 'a4';
                    
                    // Extended
                    document.getElementById('labRcptMsg').value = data.lab_receipt_printer || '';
                    document.getElementById('labRcptFmt').value = data.lab_receipt_format || 'a4';
                    document.getElementById('pharRptMsg').value = data.pharmacy_report_printer || '';
                    document.getElementById('pharRptFmt').value = data.pharmacy_report_format || 'a4';
                    document.getElementById('opdMsg').value = data.opd_printer || '';
                    document.getElementById('opdFmt').value = data.opd_format || 'a4';
                    // Removed Doctor settings
                    
                    document.getElementById('chrPath').value = data.chrome_path || '';

                    if (data.hospital_logo) {
                        // DB stores 'public/uploads/logo/...'
                        // We are in 'public/Settings/', so '../../' goes to root.
                        // '../../public/uploads/logo/...' is correct.
                        document.getElementById('logoPreview').src = '../../' + data.hospital_logo;
                        document.getElementById('logoPreview').style.display = 'block';
                        document.getElementById('logoPlaceholder').style.display = 'none';
                    }
                })
                .catch(err => console.error("Error loading settings:", err));
        }

        function previewLogo(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('logoPreview').src = e.target.result;
                    document.getElementById('logoPreview').style.display = 'block';
                    document.getElementById('logoPlaceholder').style.display = 'none';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function saveHospitalSettings(e) {
            e.preventDefault();
            const formData = new FormData(document.getElementById('settingsForm'));
            formData.append('action', 'save_hospital');
            submitSettings(formData, "Hospital Details Saved!");
        }

        function savePrinterSettings(e) {
            e.preventDefault();
            const formData = new FormData(document.getElementById('printerForm'));
            formData.append('action', 'save_printers');
            submitSettings(formData, "Printer Configuration Saved!");
        }

        function submitSettings(formData, successMsg) {
             fetch('api/save_settings.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.text()) 
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    if(data.success) {
                        alert(successMsg);
                        loadSettings(); 
                    } else {
                        alert("Error: " + data.message);
                    }
                } catch(e) {
                    console.error("Server Error:", text);
                    alert("Server Error (Check Console):\n" + text.substring(0, 100));
                }
            })
            .catch(err => alert("Request failed: " + err));
        }

        // --- USER MGMT LOGIC (Preserved) ---
        let currentRole = 'admin';
        const screenDefs = {
             'pharmacy': [
                { id: 'pos.php', name: 'POS'},
                { id: 'suppliers.php', name: 'Suppliers & Ledger'},
                { id: 'stock_card.php', name: 'Stock Card'}, 
                { id: 'stock_in_hand.php', name: 'Stock In Hand'},
                { id: 'stock_receive.php', name: 'Stock Receive'},
                { id: 'sale_report.php', name: 'Sale Report'},
                { id: 'damage_expiry.php', name: 'Damage & Expiry'},
                { id: 'short_expiry.php', name: 'Short Expiry'}
            ],
            // Removed Doctor role definition
            'laboratory': [
                { id: 'index.php', name: 'Dashboard' },
                { id: 'smartlab', name: 'SmartLab' },
                { id: 'home.php', name: 'Lab Dashboard' },
                { id: 'frm_reg.php', name: 'Patient Registration' },
                { id: 'lab.php', name: 'Patient List' },
                { id: 'frm_test.php', name: 'New Test' },
                { id: 'rpt_test_list.php', name: 'All Test List' },
                { id: 'frm_accounts.php', name: 'HMIS Daily Sheet' },
                { id: 'frm_search_reg_datewise.php', name: 'Patient List (Reg)' },
                { id: 'frm_visit_history1.php', name: '1 Visit Only' },
                { id: 'frm_visit_history.php', name: '>1 Visit' },
                { id: 'frm_variable.php', name: 'Variable Summary' },
                { id: 'frm_lab_test_search.php', name: 'Patient Test Search' },
                { id: 'frm_lab_flow.php', name: 'Test Flow' },
                { id: 'frm_lab_rev_flow.php', name: 'Revenue Flow' },
                { id: 'frm_backup.php', name: 'Backup' },
                { id: 'frm_repair.php', name: 'Repair' },
                { id: 'frm_survey.php', name: 'New Survey' },
                { id: 'frm_chpass.php', name: 'Reset Password' }
            ],
            'echo': [ { id: 'index.php', name: 'Echo Dashboard' }, { id: 'echo_reports.php', name: 'Echo Reports' } ],
            'ctscan': [ { id: 'index.php', name: 'CT Dashboard' }, { id: 'ct_reports.php', name: 'CT Reports' } ],
            'xray': [ { id: 'index.php', name: 'XRay Dashboard' }, { id: 'xray_reports.php', name: 'XRay Reports' } ],
            'ot': [ { id: 'index.php', name: 'OT Dashboard' } ],
            'admin': [ { id: 'dashboard.php', name: 'Admin Dashboard' } ],
            'account': [ { id: 'index.php', name: 'Accounts Dashboard' } ],
            'mri': [ { id: 'index.php', name: 'MRI Dashboard' } ]
        };
        
        // Init
        document.addEventListener('DOMContentLoaded', () => { 
            // Default show general settings if desired? Or users?
            // Users was default. Let's keep general as default if directed
             showTab('general', document.querySelector('.menu-item')); // Show General by default now
        });

        function selectDept(role) {
            currentRole = role;
            loadUsers(role);
        }

        function loadUsers(role) {
            const tbody = document.getElementById('userBody');
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:20px;">Loading...</td></tr>';
            fetch(`api/get_users.php?role=${role}`)
                .then(res => res.json())
                .then(data => {
                    if (!data || data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:20px; color:#999;">No users found.</td></tr>';
                        return;
                    }
                    let html = '';
                    data.forEach(user => {
                        const uStr = JSON.stringify(user).replace(/"/g, '&quot;');
                        const encPwd = encodeURIComponent(user.password || '');
                        const masked = user.password ? '••••••' : '';
                        html += `<tr>
                                    <td style="width:50px;">${user.id}</td>
                                    <td>${user.username}</td>
                                    <td class="password-cell" id="pwd_${user.id}" data-pwd="${encPwd}">
                                        <div class="password-dots">${masked}</div>
                                        <div style="display:flex; gap:8px;">
                                            <button class="btn btn-sm btn-info" onclick="togglePwd(${user.id})">Show</button>
                                            <button class="btn btn-sm btn-primary" onclick="openPwdModal(${user.id})">Modify</button>
                                        </div>
                                    </td>
                                    <td>${user.role}</td>
                                    <td class="action-right" style="width:120px;">
                                        <button class="btn btn-warning" onclick="openEditModal(${uStr})">Edit</button>
                                    </td>
                                 </tr>`;
                    });
                    tbody.innerHTML = html;
                });
        }

        // --- ONLINE USERS ---
        function formatDuration(seconds) {
            seconds = Math.max(0, Math.floor(seconds || 0));
            const mins = Math.floor(seconds / 60);
            const hrs  = Math.floor(mins / 60);
            const remM = mins % 60;
            if (hrs > 0) {
                return `${hrs}h ${remM}m`;
            }
            if (mins > 0) {
                return `${mins}m`;
            }
            return `${seconds}s`;
        }

        function loadOnlineUsers() {
            const listEl = document.getElementById('onlineUsersList');
            const labelEl = document.getElementById('onlineWindowLabel');
            if (!listEl) return;
            listEl.innerHTML = 'Loading...';

            fetch('api/get_online_users.php')
                .then(res => res.json())
                .then(data => {
                    const windowMin = data.window_minutes || 5;
                    if (labelEl) {
                        labelEl.textContent = `(last ${windowMin} min)`;
                    }
                    const users = (data && data.success && Array.isArray(data.users)) ? data.users : [];
                    if (users.length === 0) {
                        listEl.innerHTML = '<span style="color:#999;">No users online right now.</span>';
                        return;
                    }
                    let html = '<table style="width:100%; border-collapse:collapse; font-size:0.85rem;">';
                    html += '<thead><tr><th style="text-align:left; padding:4px 0;">User</th><th style="text-align:left; padding:4px 0;">Role</th><th style="text-align:left; padding:4px 0;">Online For</th></tr></thead><tbody>';
                    users.forEach(u => {
                        const seconds = parseInt(u.online_seconds || 0, 10);
                        const dur = formatDuration(seconds);
                        const role = (u.role || '').toString();
                        html += `<tr>
                            <td style="padding:2px 0;">${u.username}</td>
                            <td style="padding:2px 0; color:#777;">${role}</td>
                            <td style="padding:2px 0;">${dur}</td>
                        </tr>`;
                    });
                    html += '</tbody></table>';
                    listEl.innerHTML = html;
                })
                .catch(err => {
                    console.error('Error loading online users', err);
                    listEl.innerHTML = '<span style="color:#c00;">Failed to load online users.</span>';
                });
        }
        
        // ... (Include other modal functions: openModal, openEditModal, renderPermissions, saveUser, etc.) ...
        // For brevity in this tool call, assumed I am replacing the whole file, so I need to be careful to include everything.
        // Since I'm using "ReplacementContent", I'll paste the FULL updated file content to ensure nothing breaks.
        // Wait, the previous tool call output shows the full file. I should just verify I copy the JS logic correctly.
        
        // I will return a "REPLACEMENT" of the <body> content mostly.
        // Actually, replacing the whole file is safer to restructure the layout.
    </script>
    
    <!-- Rest of JS functions (modal logic) needed here -->
    <script>
        function renderPermissions(existingPerms = []) {
             const container = document.getElementById('permissionContainer');
            container.innerHTML = '';
            const selectedRoles = [];
            document.querySelectorAll('input[name="roles"]:checked').forEach(cb => selectedRoles.push(cb.value));
            selectedRoles.forEach(role => {
                if (screenDefs[role]) {
                    const div = document.createElement('div');
                    div.className = 'perm-section';
                    div.innerHTML = `<div class="perm-title">${role.toUpperCase()} Screens</div>`;
                    const grid = document.createElement('div');
                    grid.className = 'perm-grid';
                    screenDefs[role].forEach(screen => {
                        const isChecked = existingPerms.includes(screen.id) ? 'checked' : '';
                        const box = document.createElement('div');
                        box.className = 'perm-box';
                        box.innerHTML = `<input type="checkbox" name="perms" value="${screen.id}" ${isChecked}> ${screen.name}`;
                        grid.appendChild(box);
                    });
                    div.appendChild(grid);
                    container.appendChild(div);
                }
            });
        }
        function openModal() {
            document.getElementById('addModal').style.display = 'flex';
            document.getElementById('userId').value = "";
            document.getElementById('newUsername').value = "";
            document.getElementById('newPassword').value = "";
            document.getElementById('pwdGroup').style.display = 'block';
            document.querySelectorAll('input[name="roles"]').forEach(cb => cb.checked = false);
            renderPermissions(); 
        }
        function openEditModal(user) {
            document.getElementById('addModal').style.display = 'flex';
            document.getElementById('userId').value = user.id;
            document.getElementById('newUsername').value = user.username;
            document.getElementById('pwdGroup').style.display = 'none';
            const roles = user.role.split(',');
            document.querySelectorAll('input[name="roles"]').forEach(cb => { cb.checked = roles.includes(cb.value); });
            const perms = user.permissions ? JSON.parse(user.permissions) : [];
            renderPermissions(perms);
        }
        function closeModal() { document.getElementById('addModal').style.display = 'none'; }
        function saveUser() {
             // ... existing save logic ...
              const id = document.getElementById('userId').value;
            const username = document.getElementById('newUsername').value.trim();
            const password = document.getElementById('newPassword').value.trim();
            const roles = [];
            document.querySelectorAll('input[name="roles"]:checked').forEach(cb => roles.push(cb.value));
            const perms = [];
            document.querySelectorAll('input[name="perms"]:checked').forEach(cb => perms.push(cb.value));
            
             const payload = { id, username, role: roles, permissions: perms };
            if (password) payload.password = password;

            fetch('api/save_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    closeModal(); loadUsers(currentRole); alert('Saved!');
                } else {
                    const msg = data.message || 'Save failed';
                    alert('Error: ' + msg);
                }
            })
            .catch(err => alert('Request failed: ' + err));
        }
        
        function togglePwd(id) {
            const cell = document.getElementById('pwd_' + id);
            if (!cell) return;
            const encoded = cell.getAttribute('data-pwd') || '';
            const pwdDiv = cell.querySelector('.password-dots');
            const showBtn = cell.querySelector('button.btn-info'); // show/hide button

            const isShown = cell.getAttribute('data-shown') === '1';
            if (isShown) {
                if (pwdDiv) pwdDiv.textContent = '••••••';
                cell.setAttribute('data-shown', '0');
                if (showBtn) showBtn.textContent = 'Show';
            } else {
                let decoded = encoded;
                try { decoded = decodeURIComponent(encoded); } catch (e) { /* keep encoded */ }
                if (pwdDiv) pwdDiv.textContent = decoded || '';
                cell.setAttribute('data-shown', '1');
                if (showBtn) showBtn.textContent = 'Hide';
            }
        }
        
         // --- Password Modal ---
        function openPwdModal(id) {
            document.getElementById('pwdModal').style.display = 'flex';
            document.getElementById('pwdUserId').value = id;
        }
        function closePwdModal() { document.getElementById('pwdModal').style.display = 'none'; }
        function saveNewPassword() {
              const id = document.getElementById('pwdUserId').value;
             const newPass = document.getElementById('changePwdInput').value.trim();
             const oldPass = document.getElementById('oldPwdInput').value.trim();
             fetch('api/change_password_api.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ id: id, old_password: oldPass, password: newPass })
            }).then(res => res.json()).then(data => {
                if (data.success) {
                    closePwdModal(); alert('Password updated');
                } else {
                    alert('Error: ' + (data.message || 'Unknown'));
                }
            }).catch(err => alert('Request failed: ' + err));
        }
    </script>

    <script>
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
            fetch('../Doctors/api/save_doctor_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name: name, designation: role })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    closeAddDoctorModal();
                    alert("New Doctor Added Successfully!");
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
