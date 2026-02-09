<?php
require_once 'auth.php';
require_login(); // Ensure login

// session_start() is handled in auth.php

require_once 'includes/products_db.php';
$groups = array_unique(array_column($products, 'category'));
sort($groups);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Card</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        html, body { height: 100%; margin: 0; padding: 0; overflow: hidden; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #eef2f5; }

        .pos-container { 
            height: 100vh;
            display: flex; 
            flex-direction: column; 
            background: #fff; 
            padding: 15px; 
            box-sizing: border-box; 
            width: 100%;
        }

        /* Stock Header - Similar to POS Invoice Header */
        .stock-header { flex: 0 0 auto; display: flex; flex-wrap: wrap; gap: 10px; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; margin-bottom: 10px; align-items: flex-end; }
        .header-title { flex: 1; color: #5c2d91; margin: 0; font-size: 1.5rem; font-weight: bold; }
        
        /* Controls Box - Similar to POS Entry Section */
        .controls-section { flex: 0 0 auto; background: #f0f4f8; padding: 15px; border-radius: 8px; margin-bottom: 15px; border: 1px solid #dbe3e8; display: flex; gap: 15px; align-items: center; justify-content: space-between; }
        
        .radio-group { display: flex; gap: 10px; align-items: center; border: 1px solid #ccc; padding: 0 10px; border-radius: 4px; background: white; height: 38px; box-sizing: border-box; }
        .radio-group label { margin: 0; font-weight: 600; cursor: pointer; color: #555; font-size: 0.9em; }
        .radio-group input[type="radio"] { margin-right: 5px; cursor: pointer; }

        .search-box { flex: 1; max-width: 400px; display: flex; }
        .search-box input { width: 100%; padding: 10px; border: 2px solid #5c2d91; border-radius: 6px; font-size: 1em; outline: none; box-sizing: border-box; }

        .action-buttons { display: flex; gap: 10px; }
        .btn { padding: 8px 15px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; color: white; display: flex; align-items: center; gap: 5px; font-size: 0.9em; text-decoration: none; }
        .btn-import { background: #3498db; }
        .btn-export { background: #9b59b6; }
        .btn-exit { background: #e74c3c; }

        /* Main Content Split */
        .content-split { flex: 1; display: flex; gap: 20px; min-height: 0; overflow: hidden; }
        
        /* Left List */
        .left-list { width: 300px; background: white; border: 1px solid #dbe3e8; border-radius: 8px; display: flex; flex-direction: column; overflow: hidden; }
        .list-header { background: #eaeaea; padding: 10px; font-weight: bold; color: #555; text-align: center; border-bottom: 1px solid #ccc; }
        .list-items { flex: 1; overflow-y: auto; }
        .list-item { padding: 10px; border-bottom: 1px solid #eee; cursor: pointer; transition: background 0.2s; }
        .list-item:hover { background: #f0f8ff; }
        .list-item.active { background: #e1d4f0; border-left: 4px solid #5c2d91; }
        .list-item .code { font-weight: bold; color: #5c2d91; font-size: 0.9em; }
        .list-item .name { color: #333; font-size: 1em; }

        /* Right Form */
        .right-form { flex: 1; background: #f9f9f9; border: 1px solid #dbe3e8; border-radius: 8px; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; }
        
        /* Form Grid Reuse POs style inputs */
        .form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .form-column { display: flex; flex-direction: column; gap: 15px; }
        .input-group { display: flex; flex-direction: column; gap: 5px; }
        .input-group label { font-weight: 600; color: #555; font-size: 0.85em; }
        .input-group input { padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 1em; }
        .input-group input:focus { border-color: #5c2d91; outline: none; }

        .form-actions { margin-top: auto; padding-top: 20px; border-top: 1px solid #ddd; display: flex; justify-content: flex-end; gap: 15px; }
        .btn-primary { background: #5c2d91; }
        .btn-modify { background: #f39c12; }
        .btn-save { background: #27ae60; }
        
        /* Responsive */
        @media (max-width: 900px) {
            .content-split { flex-direction: column; }
            .left-list { width: 100%; height: 200px; }
            .form-grid { grid-template-columns: 1fr; }
        }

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
        .modal-header { font-size: 1.1em; font-weight: bold; margin-bottom: 15px; color: #5c2d91; }
        .modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
    </style>
</head>
<body>

    <!-- Sidebar Removed as per user request -->

    <div class="pos-container">
        
        <!-- Header -->
        <div class="stock-header">
            <h2 class="header-title">Stock Card</h2>
            <div style="font-weight: bold; color: #555;">User: <?= $_SESSION['username'] ?></div>
        </div>

        <!-- Top Controls -->
        <div class="controls-section">
            <div style="display:flex; gap: 15px; align-items: center; flex: 1;">
                 <!-- Search Mode Toggle -->
                <div class="radio-group">
                    <label>
                        <input type="radio" name="stockSearchMode" value="name" checked onchange="updateStartSearchPlaceholder()"> Name
                    </label>
                    <label>
                        <input type="radio" name="stockSearchMode" value="code" onchange="updateStartSearchPlaceholder()"> Code
                    </label>
                </div>

                <!-- Single Search Input -->
                <div class="search-box">
                    <input type="text" id="unifiedSearch" placeholder="Search by Name..." oninput="filterStockList()">
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn btn-primary" onclick="startNewStock()"><i class="fas fa-plus"></i> New</button>
                <button class="btn btn-import" onclick="doImport()"><i class="fas fa-file-import"></i> Import</button>
                <button class="btn btn-export" onclick="doExport()"><i class="fas fa-file-export"></i> Export</button>
                <a href="index.php" class="btn btn-exit"><i class="fas fa-sign-out-alt"></i> Exit</a>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-split">
            
            <!-- Left List Box -->
            <div class="left-list">
                <div class="list-header">Item List</div>
                <div class="list-items" id="stockList">
                     <?php 
                     require_once 'includes/products_db.php';
                     foreach($products as $p): 
                        // Encode for JS safe attribute
                        $pJson = htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8');
                     ?>
                        <div class="list-item" onclick="loadStockItem(this, <?= $pJson ?>)">
                            <div class="code"><?= $p['id'] ?></div>
                            <div class="name"><?= $p['med_name'] ?></div>
                        </div>
                     <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Form Area -->
            <div class="right-form">
                <div class="form-grid">
                    
                    <!-- Column 1 -->
                    <div class="form-column">
                        <div class="input-group">
                            <label>Item Code</label>
                            <input type="text" value="2">
                        </div>
                        <div class="input-group">
                            <label>Barcode</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Company</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Expiry Date</label>
                            <input type="text" placeholder="YYYY-MM-DD">
                        </div>
                        <div class="input-group">
                            <label>Received</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Return</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Transfer Out</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Password</label>
                            <input type="password">
                        </div>
                    </div>

                    <!-- Column 2 -->
                    <div class="form-column">
                        <div class="input-group">
                            <label>Item Name</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Group</label>
                            <div style="display: flex; gap: 5px;">
                                <select id="groupSelect" style="flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 1em; background: white;">
                                    <?php foreach($groups as $g): ?>
                                        <option value="<?= $g ?>"><?= $g ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button id="btnAddGroup" onclick="openAddGroupModal()" class="btn-primary" style="border:none; border-radius:4px; width:36px; cursor:pointer;" title="Add New Group"><i class="fas fa-plus"></i></button>
                            </div>
                        </div>
                        <div class="input-group">
                            <label>Distributor</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Opening Balance</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Issued</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Transfer In</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>In Hand</label>
                            <input type="text">
                        </div>
                    </div>

                    <!-- Column 3 (Pricing) -->
                    <div class="form-column">
                        <div class="input-group">
                            <label>Purchase Price</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Advance Tax</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>GST</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Sale Percentage</label>
                            <input type="text">
                        </div>
                        <div class="input-group">
                            <label>Sale Price</label>
                            <input type="text">
                        </div>
                    </div>

                </div>

                <div class="form-actions">
                     <button class="btn btn-modify" onclick="enableStockEditing()"><i class="fas fa-edit"></i> Modify</button>
                     <button class="btn btn-save" onclick="saveStock()"><i class="fas fa-save"></i> Save</button>
                </div>
            </div>

        </div>

    </div>

    <!-- Add Group Modal -->
    <div class="modal-overlay" id="groupModal">
        <div class="modal-box">
            <div class="modal-header">Add New Group</div>
            <div class="input-group">
                <label>Group Name</label>
                <input type="text" id="newGroupName" placeholder="Enter Group Name">
            </div>
            <div class="modal-actions">
                <button class="btn btn-exit" onclick="closeAddGroupModal()" style="padding: 6px 12px; font-size: 0.9em;">Cancel</button>
                <button class="btn btn-save" onclick="saveNewGroup()" style="padding: 6px 12px; font-size: 0.9em; display:inline-flex;">Save</button>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        // Disable all inputs on load
        document.addEventListener("DOMContentLoaded", function() {
            disableStockInputs();
        });

        function disableStockInputs() {
            document.querySelectorAll('.form-grid input, .form-grid select').forEach(input => {
                input.disabled = true;
                // Remove listener to prevent memory leaks/duplicate logic (though simplistic here)
                input.removeEventListener('input', onFormInput);
            });
            
            // Reset Buttons: Show Modify, Hide Save
            const saveBtn = document.querySelector('.btn-save');
            const modBtn = document.querySelector('.btn-modify');
            if(saveBtn) saveBtn.style.display = 'none';
            if(modBtn) modBtn.style.display = 'inline-flex';

            // Re-enable list interaction
            document.querySelector('.left-list').style.pointerEvents = 'auto';
            document.querySelector('.left-list').style.opacity = '1';
            
            // Disable Add Group Button
            const btnGroup = document.getElementById('btnAddGroup');
            if(btnGroup) { btnGroup.disabled = true; btnGroup.style.opacity = '0.5'; btnGroup.style.pointerEvents = 'none'; }
        }

        function enableStockEditing() {
            const inputs = document.querySelectorAll('.form-grid input, .form-grid select');
            inputs.forEach(input => {
                input.disabled = false;
                // Add listener to detect changes
                input.addEventListener('input', onFormInput);
            });
            
            // Enable Add Group Button
            const btnGroup = document.getElementById('btnAddGroup');
            if(btnGroup) { btnGroup.disabled = false; btnGroup.style.opacity = '1'; btnGroup.style.pointerEvents = 'auto'; }
            
            // Hide Modify immediately
            const modBtn = document.querySelector('.btn-modify');
            if(modBtn) modBtn.style.display = 'none';

            // Hide Save initially (until change)
            const saveBtn = document.querySelector('.btn-save');
            if(saveBtn) saveBtn.style.display = 'none';

            // Focus first input
            if(inputs.length > 0) inputs[0].focus();
            
            // Disable list interaction
            document.querySelector('.left-list').style.pointerEvents = 'none';
            document.querySelector('.left-list').style.opacity = '0.6';
        }

        function onFormInput() {
            // Show Save button when any input changes
            const saveBtn = document.querySelector('.btn-save');
            if(saveBtn && saveBtn.style.display === 'none') {
                saveBtn.style.display = 'inline-flex';
            }
        }

        function saveStock() {
            const inputs = document.querySelectorAll('.form-grid input, .form-grid select');
            const codeInput = inputs[0];
            
            // Collect Data
            const pData = {
                id: codeInput.value || null, 
                med_name: inputs[8].value, 
                category: inputs[9].value, 
                batch: "BATCH-001", 
                expiry: inputs[3].value,
                stock: inputs[14].value, 
                sale_price: inputs[19].value, // Sale Price
                
                // New Fields
                barcode: inputs[1].value,
                company: inputs[2].value,
                distributor: inputs[10].value,
                opening_balance: inputs[11].value,
                purchase_price: inputs[15].value,
                advance_tax: inputs[16].value,
                gst: inputs[17].value,
                sale_percentage: inputs[18].value
            };
            
            const password = inputs[7].value; 
            
            // Password Verification
            if(password !== '1234') {
                alert("Incorrect Password! Unable to Save.");
                return;
            }

            if(!pData.med_name) {
                alert("Please enter Item Name.");
                return;
            }

            // Send to API
            fetch('api/save_product_api.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(pData)
            })
            .then(res => res.json())
            .then(res => {
                if(res.success) {
                    alert("Stock Data Saved Successfully!");
                    
                    // If new, reload to show ID
                    if(!pData.id) {
                         location.reload(); 
                    } else {
                        // Update UI? simpler to reload or update list item logic
                        location.reload(); 
                    }
                } else {
                    alert("Error saving: " + res.message);
                }
            })
            .catch(err => alert("Connection Failed"));
        }
        
        function updateStartSearchPlaceholder() {
            const mode = document.querySelector('input[name="stockSearchMode"]:checked').value;
            const field = document.getElementById('unifiedSearch');
            if(mode === 'name') field.placeholder = "Search by Name...";
            else field.placeholder = "Search by Code...";
            filterStockList(); // Re-trigger filter
        }

        // Filter Logic
        function filterStockList() {
            const input = document.getElementById('unifiedSearch').value.trim();
            const mode = document.querySelector('input[name="stockSearchMode"]:checked').value;
            
            const list = document.getElementById('stockList');
            const items = list.getElementsByClassName('list-item');

            // Escape special regex chars first
            const safeInput = input.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            const regex = new RegExp(safeInput, "i");

            for (let i = 0; i < items.length; i++) {
                const itemCode = items[i].getElementsByClassName('code')[0].innerText.trim();
                const itemName = items[i].getElementsByClassName('name')[0].innerText;
                
                let isMatch = true;
                
                if(mode === 'name') {
                    if(!regex.test(itemName)) isMatch = false;
                } else {
                    // Code match
                    if(!itemCode.toLowerCase().includes(input.toLowerCase())) isMatch = false;
                }

                if (isMatch) {
                    items[i].style.display = "";
                } else {
                    items[i].style.display = "none";
                }
            }
        }

        // Load Data Logic
        function loadStockItem(element, pData) {
            // Highlight Active
            document.querySelectorAll('.list-item').forEach(el => el.classList.remove('active'));
            if(element) element.classList.add('active');

            // Populate Inputs
            const inputs = document.querySelectorAll('.form-grid input, .form-grid select');
            
            // Reset all first
            inputs.forEach(inp => inp.value = "");
            
            // Use real data
            const salePrice = parseFloat(pData.sale_price || 0);
            
            // Column 1
            inputs[0].value = pData.id; // Item Code
            inputs[1].value = pData.barcode || ""; // Barcode
            inputs[2].value = pData.company || ""; // Company
            inputs[3].value = pData.expiry || ""; // Expiry
            
            // Column 2
            inputs[8].value = pData.med_name; // Item Name
            inputs[9].value = pData.category || "General"; // Group
            inputs[10].value = pData.distributor || ""; // Distributor
            inputs[11].value = pData.opening_balance || "0"; // Opening Balance
            inputs[12].value = ""; // Issued (Ledger calculation required)
            inputs[13].value = ""; // Transfer In (Ledger calculation required)
            inputs[14].value = pData.stock; // In Hand (Real Stock)

            // Column 3
            inputs[15].value = (pData.purchase_price || 0); // Purchase Price
            inputs[16].value = (pData.advance_tax || 0); // Advance Tax
            inputs[17].value = (pData.gst || 0); // GST
            inputs[18].value = (pData.sale_percentage || 0); // Sale Percentage
            inputs[19].value = salePrice.toFixed(2); // Sale Price

            disableStockInputs();
        }

        // Import/Export dummies
        function doImport() { window.location.href = 'import.php'; }
        function doExport() { 
            if(confirm('Download Stock List as CSV?')) window.location.href = 'export_stock.php'; 
        }

        // New Stock Logic
        function startNewStock() {
            enableStockEditing();
            const inputs = document.querySelectorAll('.form-grid input, .form-grid select');
            inputs.forEach(inp => inp.value = "");
            if(inputs.length > 0) inputs[0].focus();
            document.querySelectorAll('.list-item').forEach(el => el.classList.remove('active'));
        }

        // Group Modal Logic
        function openAddGroupModal() {
            document.getElementById('groupModal').style.display = 'flex';
            document.getElementById('newGroupName').value = '';
            document.getElementById('newGroupName').focus();
        }

        function closeAddGroupModal() {
            document.getElementById('groupModal').style.display = 'none';
        }

        function saveNewGroup() {
            const name = document.getElementById('newGroupName').value.trim();
            if(!name) {
                alert("Please enter a group name.");
                return;
            }
            
            // Add to select
            const select = document.getElementById('groupSelect');
            const option = document.createElement('option');
            option.value = name;
            option.text = name;
            option.selected = true;
            select.add(option);
            
            closeAddGroupModal();
        }
    </script>
