<?php
require_once '../../functions/auth.php';
require_login();
require_once 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id === 0) { echo "Invalid Supplier ID"; exit; }

// Get Supplier Details
$supSql = "SELECT * FROM phar_suppliers WHERE id = $id";
$supRes = $conn->query($supSql);
$supplier = $supRes->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Supplier Ledger: <?= htmlspecialchars($supplier['name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/style.css">
    <style>
        body { font-family: 'Roboto', sans-serif; background: #f4f6f9; }
        .main-container { padding: 20px; }
        .card { background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .summary-row { display: flex; gap: 20px; margin-bottom: 20px; }
        .sum-box { flex: 1; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-left: 4px solid #ddd; }
        .sum-box h4 { margin: 0 0 5px 0; color: #777; font-size: 0.9rem; }
        .sum-box .val { font-size: 1.5rem; font-weight: bold; color: #333; }
        
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        .table th { background: #f8f9fa; color: #555; }
        
        .status-paid { background: #d4edda; color: #155724; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        .status-partial { background: #fff3cd; color: #856404; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        .status-unpaid { background: #f8d7da; color: #721c24; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        
        .btn { padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; color: #fff; font-size: 0.9rem; }
        .btn-primary { background: #007bff; }
        .btn-success { background: #28a745; }
        .btn-secondary { background: #6c757d; }
        .btn-info { background: #17a2b8; }
    </style>
</head>
<body>
    <div class="main-container">
        
        <div class="header">
            <div>
                <h2 style="margin:0;"><?= htmlspecialchars($supplier['name']) ?></h2>
                <span style="color:#777;"><?= htmlspecialchars($supplier['contact']) ?> | <?= htmlspecialchars($supplier['address']) ?></span>
            </div>
            <div>
                <button class="btn btn-success" style="margin-right:10px;" onclick="openPaymentModal()"><i class="fas fa-plus"></i> Add Payment</button>
                <a href="suppliers.php" class="btn btn-secondary">Back to List</a>
            </div>
        </div>

        <div class="summary-row">
            <div class="sum-box" style="border-left-color: #007bff;">
                <h4>Total Invoiced</h4>
                <div class="val" id="totCredit">Rs 0.00</div>
            </div>
            <div class="sum-box" style="border-left-color: #28a745;">
                <h4>Total Paid</h4>
                <div class="val" id="totDebit">Rs 0.00</div>
            </div>
            <div class="sum-box" style="border-left-color: #dc3545;">
                <h4>Balance Due</h4>
                <div class="val" id="curBal">Rs 0.00</div>
            </div>
        </div>

        <div class="card">
            <h3 style="margin-top:0; border-bottom:1px solid #eee; padding-bottom:10px;">Purchase Orders</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Purchase ID</th>
                        <th>Date</th>
                        <th>Invoice Amount</th>
                        <th>Amount Paid</th>
                        <th>Balance Due</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="purchaseList">
                    <tr><td colspan="7" style="text-align:center; padding:30px; color:#999;">Loading purchases...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Add Payment Modal -->
    <div id="paymentModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:3000; align-items:center; justify-content:center; flex-direction:column;">
        <div style="background:#fff; padding:30px; border-radius:8px; width:500px; box-shadow:0 5px 15px rgba(0,0,0,0.2);">
            <h3 style="margin-top:0;">Add Payment to Supplier</h3>
            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px; font-weight:500;">Purchase ID (Optional)</label>
                <input type="text" id="payPurchaseId" class="form-control" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="Link to purchase order">
            </div>
            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px; font-weight:500;">Amount Paid *</label>
                <input type="number" id="payAmount" class="form-control" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="Enter amount" step="0.01" min="0">
            </div>
            <div style="margin-bottom:15px;">
                <label style="display:block; margin-bottom:5px; font-weight:500;">Description (Optional)</label>
                <textarea id="payDesc" class="form-control" rows="3" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="e.g., Payment via bank transfer"></textarea>
            </div>
            <div style="text-align:right;">
                <button class="btn btn-secondary" style="margin-right:10px;" onclick="closePaymentModal()">Cancel</button>
                <button class="btn btn-success" onclick="savePayment()">Save Payment</button>
            </div>
        </div>
    </div>
    
    <script>
        const supplierId = <?= $id ?>;
        
        function openPaymentModal() {
            document.getElementById('paymentModal').style.display = 'flex';
            document.getElementById('payPurchaseId').value = '';
            document.getElementById('payAmount').value = '';
            document.getElementById('payDesc').value = '';
        }
        
        function closePaymentModal() {
            document.getElementById('paymentModal').style.display = 'none';
        }
        
        function savePayment() {
            const amount = parseFloat(document.getElementById('payAmount').value);
            const desc = document.getElementById('payDesc').value.trim() || 'Payment';
            const po_id = document.getElementById('payPurchaseId').value.trim();
            
            if (isNaN(amount) || amount <= 0) {
                alert('Please enter a valid amount');
                return;
            }
            
            const data = {
                supplier_id: supplierId,
                amount: amount,
                description: desc,
                purchase_id: po_id || null,
                type: 'debit'
            };
            
            fetch('api/add_ledger_entry.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    alert('Payment recorded successfully!');
                    loadPurchases();
                    updateSummary();
                    closePaymentModal();
                } else {
                    alert('Error: ' + res.message);
                }
            })
            .catch(err => alert('Error: ' + err.message));
        }
        
        function loadPurchases() {
            fetch('api/get_supplier_purchases.php?id=' + supplierId)
            .then(r => r.json())
            .then(data => {
                const tbody = document.getElementById('purchaseList');
                tbody.innerHTML = '';
                
                if (!data || data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:30px; color:#999;">No purchases found</td></tr>';
                    return;
                }
                
                data.forEach(po => {
                    const balance = po.total - po.paid;
                    let statusBadge = '';
                    
                    if (balance <= 0) {
                        statusBadge = '<span class="status-paid">PAID</span>';
                    } else if (po.paid > 0) {
                        statusBadge = '<span class="status-partial">PARTIAL</span>';
                    } else {
                        statusBadge = '<span class="status-unpaid">UNPAID</span>';
                    }
                    
                    tbody.innerHTML += `
                        <tr>
                            <td><strong>${po.id}</strong></td>
                            <td>${po.date}</td>
                            <td>Rs ${parseFloat(po.total).toFixed(2)}</td>
                            <td>Rs ${parseFloat(po.paid).toFixed(2)}</td>
                            <td>Rs ${Math.max(0, balance).toFixed(2)}</td>
                            <td>${statusBadge}</td>
                            <td>
                                ${balance > 0 ? `<button class="btn btn-info btn-sm" onclick="recordPaymentFor('${po.id}', ${balance})"><i class="fas fa-money-bill"></i> Pay</button>` : '<span style="color:#999;">-</span>'}
                            </td>
                        </tr>
                    `;
                });
            });
        }
        
        function recordPaymentFor(poId, dueAmount) {
            document.getElementById('payPurchaseId').value = poId;
            document.getElementById('payAmount').value = dueAmount;
            openPaymentModal();
        }
        
        function updateSummary() {
            fetch('api/get_supplier_details.php?id=' + supplierId)
            .then(r => r.json())
            .then(res => {
                if (res.success && res.data) {
                    document.getElementById('totCredit').innerText = 'Rs ' + parseFloat(res.data.total_purchased || 0).toFixed(2);
                    document.getElementById('totDebit').innerText = 'Rs ' + parseFloat(res.data.total_paid || 0).toFixed(2);
                    document.getElementById('curBal').innerText = 'Rs ' + parseFloat(res.data.balance || 0).toFixed(2);
                }
            });
        }
        
        // Load on page load
        loadPurchases();
        updateSummary();
    </script>
</body>
</html>
