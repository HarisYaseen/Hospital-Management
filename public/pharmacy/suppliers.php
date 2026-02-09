<?php
require_once '../../functions/auth.php';
require_login();
require_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Suppliers - Pharmacy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/style.css">
    <style>
        body { font-family: 'Roboto', sans-serif; background: #f4f6f9; }
        .main-container { padding: 20px; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 20px; }
        .btn { padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; color: #fff; font-size: 0.9rem; }
        .btn-primary { background: #007bff; }
        .btn-success { background: #28a745; }
        .btn-info { background: #17a2b8; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th, .table td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        .table th { background: #f8f9fa; color: #555; }
    </style>
</head>
<body>
    <div class="main-container">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h2 style="color:#333;"><i class="fas fa-users text-info"></i> Suppliers</h2>
            <div>
                 <a href="index.php" class="btn" style="background:#6c757d; margin-right:10px;">Back</a>
                 <button class="btn btn-success" onclick="openModal()"><i class="fas fa-plus"></i> Add Supplier</button>
            </div>
        </div>

        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Address</th>
                        <th>Current Balance</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="supList">
                    <tr><td colspan="6" style="text-align:center;">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Supplier Modal -->
    <div id="supplierModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:2000; align-items:center; justify-content:center;">
        <div style="background:#fff; padding:30px; border-radius:8px; width:400px; box-shadow:0 5px 15px rgba(0,0,0,0.2);">
            <h3 style="margin-top:0;">Add New Supplier</h3>
            <div style="margin-bottom:15px;"><label>Name *</label><input type="text" id="newSupName" class="form-control" style="width:100%; padding:8px;"></div>
            <div style="margin-bottom:15px;"><label>Contact</label><input type="text" id="newSupContact" class="form-control" style="width:100%; padding:8px;"></div>
            <div style="margin-bottom:20px;"><label>Address</label><textarea id="newSupAddr" class="form-control" rows="3" style="width:100%; padding:8px;"></textarea></div>
            <div style="text-align:right;">
                <button class="btn" style="background:#6c757d;" onclick="closeModal()">Cancel</button>
                <button class="btn btn-primary" onclick="saveNewSupplier()">Save</button>
            </div>
        </div>
    </div>

    <script>
        function loadSuppliers() {
            fetch('api/get_suppliers.php')
            .then(r => r.json())
            .then(data => {
                const tbody = document.getElementById('supList');
                tbody.innerHTML = '';
                if(data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;">No suppliers found.</td></tr>';
                    return;
                }
                
                // Fetch balances? Ideally the API should return balances. 
                // Creating a simplified loop here. For optimization, get_suppliers.php should join ledger.
                // But for now, we will fetch one by one OR assume get_suppliers will be updated?
                // Let's update get_suppliers.php to include balance later. For now, we link to ledger.
                // Note: The user asked to show "all supplier then when click on supplier... shows his ledger".
                // I will add a fetch wrapper to get balance for each row individually for now to avoid query complexity issues blindly.
                
                data.forEach(s => {
                    const rowId = `row-${s.id}`;
                    tbody.innerHTML += `
                        <tr id="${rowId}">
                            <td>${s.id}</td>
                            <td><b>${s.name}</b></td>
                            <td>${s.contact || '-'}</td>
                            <td>${s.address || '-'}</td>
                            <td class="bal-load" data-id="${s.id}"><i class="fas fa-spinner fa-spin"></i></td>
                            <td>
                                <a href="supplier_ledger.php?id=${s.id}" class="btn btn-info"><i class="fas fa-book"></i> Ledger</a>
                            </td>
                        </tr>
                    `;
                    fetchBalance(s.id);
                });
            });
        }

        function fetchBalance(id) {
            fetch(`api/get_supplier_details.php?id=${id}`)
            .then(r => r.json())
            .then(res => {
                if(res.success) {
                    const cell = document.querySelector(`.bal-load[data-id="${id}"]`);
                    if(cell) {
                        const bal = parseFloat(res.data.balance).toFixed(2);
                        cell.innerHTML = `Rs ${bal}`;
                        cell.style.color = bal > 0 ? '#dc3545' : '#28a745';
                        cell.style.fontWeight = 'bold';
                    }
                }
            });
        }

        function openModal() { document.getElementById('supplierModal').style.display = 'flex'; }
        function closeModal() { document.getElementById('supplierModal').style.display = 'none'; }
        
        function saveNewSupplier() {
            const name = document.getElementById('newSupName').value;
            const contact = document.getElementById('newSupContact').value;
            const address = document.getElementById('newSupAddr').value;
            
            fetch('api/save_supplier.php', {
                method: 'POST',
                body: JSON.stringify({name, contact, address})
            })
            .then(r => r.json())
            .then(d => {
                if(d.success) {
                    closeModal();
                    loadSuppliers();
                } else {
                    alert('Error: ' + d.message);
                }
            });
        }

        loadSuppliers();
    </script>
</body>
</html>
