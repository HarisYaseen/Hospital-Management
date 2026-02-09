<?php
require_once '../../functions/auth.php';
require_login();
require_once 'config/db.php';

// Fetch Products
$prod_sql = "SELECT id, med_name, barcode, stock, sale_price FROM phar_products ORDER BY med_name ASC";
$prod_res = $conn->query($prod_sql);
$products = [];
if($prod_res && $prod_res->num_rows > 0){
    while($r = $prod_res->fetch_assoc()){
        $products[] = $r;
    }
}
$products_json = json_encode($products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stock Receive - Pharmacy</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        html, body { height: 100%; overflow: hidden; font-family: 'Roboto', sans-serif; background: #f4f6f9; }
        body { display: flex; flex-direction: column; }
        
        .main-content { flex: 1; display: flex; flex-direction: column; padding: 10px; overflow: hidden; }
        
        /* POS-like Card Styles */
        .card { border: none; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-radius: 8px; margin-bottom: 10px; }
        .card-header { background: #fff; border-bottom: 1px solid #f1f1f1; padding: 10px 15px; font-weight: 600; color: #333; }
        
        /* Table Area */
        .table-wrap { flex: 1; overflow: hidden; display: flex; flex-direction: column; background: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .table-responsive { flex: 1; overflow-y: auto; }
        
        table th { position: sticky; top: 0; background: #f8f9fa; z-index: 10; border-top: none; }
        
        /* Compact Inputs */
        .form-control-sm { border-radius: 4px; border: 1px solid #ced4da; }
        .form-control:focus { box-shadow: none; border-color: #007bff; }
        
        /* Custom Colors */
        .btn-purple { background:#6f42c1; color:#fff; }
        .btn-purple:hover { background:#5a35a0; color:#fff; }
        .text-purple { color: #6f42c1; }
        
        /* Shortcut Buttons */
        .shortcut-bar { background: #ffffcc; padding: 8px; border-bottom: 2px solid #ffcc00; display: flex; gap: 5px; flex-wrap: wrap; }
        .shortcut-btn { background: #fff; border: 2px solid #666; padding: 5px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 0.75rem; min-width: 70px; text-align: center; transition: all 0.2s; }
        .shortcut-btn:hover { background: #ffcc00; border-color: #333; transform: scale(1.05); }
        .shortcut-btn:active { background: #ffaa00; }
        
        /* Search Dropdown */
        #searchResults { position: absolute; top: 100%; left: 0; width: 100%; max-height: 300px; overflow-y: auto; z-index: 1050; border-radius: 0 0 4px 4px; }
        .search-item { cursor: pointer; border-bottom: 1px solid #eee; }
        .search-item:hover { background: #f8f9fa; }
        
        /* Footer Compact */
        .footer-panel { background: #fff; padding: 10px; border-top: 1px solid #ddd; flex-shrink: 0; }
        .total-box { background: #e9ecef; padding: 5px 10px; border-radius: 4px; text-align: right; }
        .total-label { font-size: 0.8rem; color: #666; font-weight: 600; text-transform: uppercase; }
        .total-val { font-size: 1.1rem; font-weight: 700; color: #333; }
        
        .input-mini { width: 80px; text-align: right; font-weight: bold; }
    </style>
</head>
<body>

    <!-- Header -->
    <nav class="navbar navbar-expand-sm navbar-light bg-white border-bottom shadow-sm box-sizing-border-box p-2">
        <span class="navbar-brand mb-0 h1"><i class="fas fa-boxes text-primary"></i> Stock Receive</span>
        <div class="ml-auto">
            <a href="index.php" class="btn btn-secondary btn-sm"> <i class="fas fa-arrow-left"></i> Back</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        
        <!-- Top Inputs -->
        <div class="card p-3">
            <div class="row align-items-end">
                 <!-- Supplier -->
                 <div class="col-md-3">
                     <label class="small font-weight-bold mb-1">Supplier <span id="supBadge" class="badge badge-info d-none"></span></label>
                     <div class="input-group input-group-sm">
                         <select id="supplierSelect" class="form-control" onchange="fetchSupplierInfo(this.value)" onkeydown="if(event.key==='Enter') { event.preventDefault(); $('#biltyNo').focus(); }">
                             <option value="">-- Select --</option>
                         </select>
                         <div class="input-group-append">
                             <button class="btn btn-success" onclick="$('#supplierModal').modal('show')"><i class="fas fa-plus"></i></button>
                         </div>
                     </div>
                 </div>
                 
                 <!-- Invoice -->
                 <div class="col-md-3">
                     <label class="small font-weight-bold mb-1">Invoice No</label>
                     <input type="text" id="invoiceNo" class="form-control form-control-sm" placeholder="Inv #" readonly>
                     <input type="hidden" id="editPurchaseId" value="0">
                 </div>
                 
                 <!-- Bilty & Date -->
                 <div class="col-md-2">
                     <label class="small font-weight-bold mb-1">Receipt Number</label>
                     <input type="text" id="biltyNo" class="form-control form-control-sm" placeholder="Optional" onkeydown="if(event.key==='Enter') { event.preventDefault(); $('#purchaseDate').focus(); }">
                 </div>
                 <div class="col-md-2">
                     <label class="small font-weight-bold mb-1">Date</label>
                     <input type="date" id="purchaseDate" class="form-control form-control-sm" value="<?php echo date('Y-m-d'); ?>" onkeydown="if(event.key==='Enter') { event.preventDefault(); $('#productSearch').focus(); }">
                 </div>

                 <!-- Product Search with Toggle -->
                 <div class="col-md-3 position-relative">
                     <label class="small font-weight-bold mb-1">
                         <i class="fas fa-search text-muted"></i> Add Product
                         <span id="searchToggle" class="badge badge-info ml-2" style="cursor: pointer;" onclick="toggleSearchMode()" title="Click to toggle">CODE</span>
                     </label>
                     <input type="text" id="productSearch" class="form-control form-control-sm" placeholder="Scan Code or Type Name..." autocomplete="off" onkeydown="handleProductSearchKey(event)">
                     <div id="searchResults" class="list-group shadow d-none"></div>
                 </div>
            </div>
        </div>

        <!-- Table Grid -->
        <div class="table-wrap">
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped mb-0 small">
                    <thead class="thead-light">
                        <tr>
                            <th style="width: 25%;">Product</th>
                            <th style="width: 10%;">Batch</th>
                            <th style="width: 12%;">Expiry</th>
                            <th>Cost</th>
                            <th>Tax</th>
                            <th>Qty</th>
                            <th>Bns</th>
                            <th>Disc%</th>
                            <th>Net Amt</th>
                            <th style="width: 5px;"></th>
                        </tr>
                    </thead>
                    <tbody id="cartBody"></tbody>
                </table>
            </div>
            <!-- Empty State -->
            <div id="emptyMsg" class="text-center p-5 text-muted d-none">
                <i class="fas fa-box-open fa-3x mb-3 opacity-50"></i>
                <p>List is empty. Search products to start.</p>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="footer-panel">
        <div class="d-flex align-items-center justify-content-between">
            
            <!-- Left Side: Buttons Only -->
            <div>
                <!-- Keyboard Shortcuts Bar (Left) -->
                <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                    <button class="shortcut-btn" onclick="previousInvoice()" title="Navigate to Previous Invoice"><strong>4</strong>=PREV</button>
                    <button class="shortcut-btn" onclick="nextInvoice()" title="Navigate to Next Invoice"><strong>5</strong>=NEXT</button>
                    <button class="shortcut-btn" onclick="window.print()" title="Print Current Invoice"><strong>2</strong>=PRINT</button>
                    <button class="shortcut-btn" onclick="enterNewInvoice()" title="Enter New Invoice"><strong>1</strong>=ENTER</button>
                    <button class="shortcut-btn" onclick="showSearchInvoiceModal()" title="Search for Invoice"><strong>6</strong>=FIND</button>
                    <button class="shortcut-btn" onclick="modifyInvoice()" title="Modify Invoice"><strong>7</strong>=MODIFY</button>
                    <button class="shortcut-btn" onclick="if(confirm('Exit without saving?')) location.href='index.php';" title="Exit to Dashboard"><strong>0</strong>=EXIT</button>
                </div>
            </div>

            <!-- Right Side: Discount Fields & Grand Totals & Amounts -->
            <div class="d-flex align-items-center">
                <!-- Additional Expenses -->
                <div class="d-flex mr-3">
                     <div class="mr-2">
                         <label class="small font-weight-bold d-block mb-0">Discount</label>
                         <input type="number" id="discountInput" class="form-control form-control-sm input-mini" value="0" oninput="calc()">
                     </div>
                     <div class="mr-2">
                         <label class="small font-weight-bold d-block mb-0">Spec Disc</label>
                         <input type="number" id="specialDiscInput" class="form-control form-control-sm input-mini" value="0" oninput="calc()">
                     </div>
                     <div class="mr-2">
                         <label class="small font-weight-bold d-block mb-0">Freight</label>
                         <input type="number" id="freightInput" class="form-control form-control-sm input-mini" value="0" oninput="calc()">
                     </div>
                </div>

                <!-- Grand Totals & Amounts -->
                <div class="d-flex align-items-center bg-light p-2 rounded border">
                    <div class="text-right mr-1 pr-1">
                        <div class="small text-uppercase text-muted font-weight-bold">Total Tax</div>
                        <div id="dispTotalTax" class="h5 font-weight-bold text-secondary mb-0">0.00</div>
                    </div>

                    <div class="text-right mr-4 border-left pl-4 border-right pr-4">
                        <div class="small text-uppercase text-muted font-weight-bold">Invoice Total</div>
                        <div id="dispGrandTotal" class="h3 font-weight-bold text-primary mb-0">0.00</div>
                    </div>

                    <div class="text-right mr-4 border-right pr-4">
                        <div class="small text-uppercase text-muted font-weight-bold">Amount Paid</div>
                        <div id="dispPaidAmount" class="h3 font-weight-bold text-success mb-0">0.00</div>
                    </div>

                    <div class="text-right">
                        <div class="small text-uppercase text-muted font-weight-bold">Balance Due</div>
                        <div id="dispBalanceDue" class="h3 font-weight-bold text-danger mb-0">0.00</div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <!-- Supplier Modal -->
    <div class="modal fade" id="supplierModal" tabindex="-1">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white py-2">
                    <h6 class="modal-title mb-0">New Supplier</h6>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="small">Supplier Name</label>
                        <input type="text" id="newSupName" class="form-control form-control-sm">
                    </div>
                    <div class="form-group">
                        <label class="small">Contact No</label>
                        <input type="text" id="newSupContact" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button class="btn btn-light btn-sm" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary btn-sm" onclick="saveNewSupplier()">Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Close Invoice Modal -->
    <div class="modal fade" id="closeInvoiceModal" tabindex="-1">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark py-2">
                    <h6 class="modal-title mb-0">Close Invoice</h6>
                </div>
                <div class="modal-body">
                    <p class="mb-3"><strong>Invoice #<span id="closeInvNumber"></span></strong></p>
                    
                    <div class="form-group">
                        <label class="small font-weight-bold">Net Payable Amount</label>
                        <div id="closeTotalAmount" class="h5 text-primary font-weight-bold mb-3">0.00</div>
                    </div>

                    <div class="form-group">
                        <label class="small font-weight-bold">Paid Amount</label>
                        <input type="number" id="closePaidAmount" class="form-control form-control-lg text-success font-weight-bold" value="0" step="0.01">
                        <small class="text-muted d-block mt-2">Enter the amount paid for this invoice</small>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button class="btn btn-light btn-sm" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-success btn-sm" onclick="confirmCloseInvoice()">Close & Save</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Invoice Modal -->
    <div class="modal fade" id="searchInvoiceModal" tabindex="-1">
        <div class="modal-dialog modal-sm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white py-2">
                    <h6 class="modal-title mb-0"><i class="fas fa-search"></i> Search Invoice</h6>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="small font-weight-bold">Invoice Number</label>
                        <input type="text" id="searchInvoiceInput" class="form-control form-control-lg" placeholder="Enter Invoice Number" autofocus onkeydown="if(event.key==='Enter') searchInvoice()">
                        <small class="text-muted d-block mt-2">Type the invoice number and press Enter or click Search</small>
                    </div>
                    <div id="searchInvoiceStatus" class="mt-2"></div>
                </div>
                <div class="modal-footer py-2">
                    <button class="btn btn-light btn-sm" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary btn-sm" onclick="searchInvoice()"><i class="fas fa-search"></i> Search</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

    <script>
        const allProducts = <?php echo $products_json; ?>;
        let cart = [];
        let searchMode = 'CODE'; // CODE or NAME

        // Init
        $(document).ready(() => {
            loadSuppliers();
            renderCart();
            disableInvoiceSection(); // Start with invoice section disabled
            enableShortcutButtons(); // Buttons enabled on page load
            
            // Warn before closing/refresh if invoice is open
            window.addEventListener('beforeunload', (e) => {
                const isInvoiceOpen = !$('#invoiceNo').prop('disabled') && $('#invoiceNo').val();
                if(isInvoiceOpen && cart.length > 0) {
                    e.preventDefault();
                    e.returnValue = '';
                    return '';
                }
            });
            
            // Handle page unload - show close invoice modal
            $(window).on('unload', () => {
                const isInvoiceOpen = !$('#invoiceNo').prop('disabled') && $('#invoiceNo').val();
                if(isInvoiceOpen && cart.length > 0) {
                    // Show close modal if invoice has items
                    showCloseInvoiceOnUnload();
                }
            });
        });

        // Enable invoice section for data entry
        function enableInvoiceSection() {
            $('#supplierSelect').prop('disabled', false);
            $('#biltyNo').prop('disabled', false);
            $('#purchaseDate').prop('disabled', false);
            $('#productSearch').prop('disabled', false);
            $('#discountInput').prop('disabled', false);
            $('#specialDiscInput').prop('disabled', false);
            $('#freightInput').prop('disabled', false);
            $('#paidAmount').prop('disabled', false);
            $('.form-control-sm').prop('disabled', false); // Enable cart items
        }

        // Disable invoice section (locked state)
        function disableInvoiceSection() {
            $('#supplierSelect').prop('disabled', true);
            $('#biltyNo').prop('disabled', true);
            $('#purchaseDate').prop('disabled', true);
            $('#productSearch').prop('disabled', true);
            $('#discountInput').prop('disabled', true);
            $('#specialDiscInput').prop('disabled', true);
            $('#freightInput').prop('disabled', true);
            $('#paidAmount').prop('disabled', true);
            $('.form-control-sm').prop('disabled', true); // Disable cart items
        }

        // Enable shortcut buttons (navigation mode)
        function enableShortcutButtons() {
            $('.shortcut-btn').prop('disabled', false).css('opacity', '1').css('cursor', 'pointer');
        }

        // Disable shortcut buttons (data entry mode)
        function disableShortcutButtons() {
            $('.shortcut-btn').prop('disabled', true).css('opacity', '0.5').css('cursor', 'not-allowed');
        }

        // Toggle search mode between CODE and NAME
        function toggleSearchMode() {
            searchMode = searchMode === 'CODE' ? 'NAME' : 'CODE';
            $('#searchToggle').text(searchMode);
            $('#productSearch').val('').focus();
            $('#searchResults').html('').addClass('d-none');
        }

        // Handle Enter key in product search
        function handleProductSearchKey(e) {
            const val = $('#productSearch').val().trim();
            
            // Check for print command (ONLY ON ENTER)
            if(e.key === 'Enter' && val === '000') {
                e.preventDefault();
                window.print();
                $('#productSearch').val('');
                return;
            }

            // Check for exit commands (ONLY ON ENTER)
            if(e.key === 'Enter' && (val.toLowerCase() === 'exit' || val === '0')) {
                e.preventDefault();
                // Show close invoice modal with paid amount
                $('#closeInvNumber').text($('#invoiceNo').val());
                $('#closeTotalAmount').text($('#dispGrandTotal').text());
                $('#closePaidAmount').val(0);
                $('#closeInvoiceModal').modal('show');
                return;
            }
            
            if(e.key === 'Enter' && val.length > 0) {
                e.preventDefault();
                searchAndSelectProduct(val);
            }
        }

        // Confirm close invoice with paid amount
        function confirmCloseInvoice() {
            const paidAmount = parseFloat($('#closePaidAmount').val()) || 0;
            const invoiceNo = $('#invoiceNo').val();
            const supplierId = $('#supplierSelect').val();
            const totalAmount = parseFloat($('#dispGrandTotal').text()) || 0;
            
            if(!supplierId) {
                alert('Supplier not selected');
                return;
            }

            // Record the paid amount in supplier ledger
            const purchaseId = $('#editPurchaseId').val(); // Get the ID (updated after save)
            
            fetch('api/add_ledger_entry.php', {
                method: 'POST',
                body: JSON.stringify({
                    supplier_id: supplierId,
                    amount: paidAmount,
                    description: `Payment for Invoice #${invoiceNo}`,
                    purchase_id: purchaseId,
                    type: 'debit'
                }),
                headers: {'Content-Type': 'application/json'}
            }).then(r => r.json()).then(d => {
                if(d.success) {
                    // Update display with paid and balance amounts
                    $('#dispPaidAmount').text(paidAmount.toFixed(2));
                    const balanceDue = totalAmount - paidAmount;
                    $('#dispBalanceDue').text(balanceDue.toFixed(2)).removeClass('text-danger text-success').addClass(balanceDue > 0 ? 'text-danger' : 'text-success');
                    
                    $('#closeInvoiceModal').modal('hide');
                    disableInvoiceSection();
                    enableShortcutButtons();
                    alert('Invoice closed & payment recorded in supplier ledger');
                } else {
                    alert('Error recording payment: ' + d.message);
                }
            }).catch(e => {
                console.error('Error:', e);
                alert('Error closing invoice');
            });
        }

        // Show close invoice modal when page is about to unload
        function showCloseInvoiceOnUnload() {
            // This will show the close invoice modal
            $('#closeInvNumber').text($('#invoiceNo').val());
            $('#closeTotalAmount').text($('#dispGrandTotal').text());
            $('#closePaidAmount').val(0);
            
            // Show modal and handle response
            $('#closeInvoiceModal').modal({
                backdrop: 'static',
                keyboard: false
            }).show();
        }

        // Search and select product
        function searchAndSelectProduct(query) {
            const q = query.toLowerCase();
            let found = null;
            
            // Search by mode
            if(searchMode === 'CODE') {
                found = allProducts.find(p => p.barcode?.toLowerCase() === q);
            } else {
                found = allProducts.find(p => p.med_name?.toLowerCase().includes(q));
            }
            
            if(found) {
                addToCart(found);
                $('#productSearch').val('').focus();
                // Focus on the batch field of the last added item
                setTimeout(() => {
                    $('input[data-row-batch]').last().focus();
                }, 100);
            } else {
                alert('Product not found');
                $('#productSearch').val('').focus();
            }
        }

        function loadSuppliers(selId = null) {
            fetch('api/get_suppliers.php').then(r=>r.json()).then(d=>{
                let h = '<option value="">-- Select --</option>';
                d.forEach(s => h += `<option value="${s.id}">${s.id} - ${s.name}</option>`);
                $('#supplierSelect').html(h);
                if(selId) $('#supplierSelect').val(selId);
            });
        }

        function fetchSupplierInfo(id) {
            if(!id) { $('#supBadge').addClass('d-none'); return; }
            fetch(`api/get_supplier_details.php?id=${id}`).then(r=>r.json()).then(res=>{
                if(res.success) {
                    const bal = parseFloat(res.data.balance);
                    $('#supBadge').text(`Bal: ${bal.toFixed(0)}`).removeClass('d-none badge-danger badge-success').addClass(bal > 0 ? 'badge-danger' : 'badge-success');
                }
            });
        }

        // Search
        $('#productSearch').on('input', function() {
            const q = this.value.toLowerCase().trim();
            const box = $('#searchResults');
            box.html('').addClass('d-none');
            if(q.length < 1) return;
            
            const ms = allProducts.filter(p => p.med_name.toLowerCase().includes(q) || (p.barcode?.includes(q))).slice(0, 10);
            if(ms.length > 0) {
                ms.forEach(p => {
                     box.append(`<a class="list-group-item list-group-item-action search-item py-2" onclick='addToCart(${JSON.stringify(p)}); $("#productSearch").val(""); $("#searchResults").addClass("d-none");'>
                        <div class="d-flex justify-content-between">
                            <strong>${p.med_name}</strong>
                            <small class="text-muted">Stk: ${p.stock}</small>
                        </div>
                     </a>`);
                });
                box.removeClass('d-none');
            }
        });

        function addToCart(p) {
            cart.push({
                id: p.id, name: p.med_name,
                batch: '', expiry: '',
                rate: 0, tax: 0,
                qty: 1, bonus: 0,
                disc_pct: 0, net: 0
            });
            renderCart();
            // Focus on batch field of the newly added item
            setTimeout(() => {
                $('input[data-row-batch]').last().focus();
            }, 50);
        }

        function renderCart() {
            const tb = $('#cartBody');
            tb.html('');
            
            // Check if invoice section is enabled (by checking if productSearch is disabled)
            const isInvoiceEnabled = !$('#productSearch').prop('disabled');
            
            if(cart.length === 0) {
                $('#emptyMsg').removeClass('d-none');
            } else {
                $('#emptyMsg').addClass('d-none');
                cart.forEach((i, idx) => {
                    let gross = i.rate * i.qty;
                    let dVal = gross * (i.disc_pct/100);
                    let net = (gross + parseFloat(i.tax||0)) - dVal;
                    i.net = net;
                    
                    const disabledAttr = isInvoiceEnabled ? '' : 'disabled';
                    const readonlyAttr = isInvoiceEnabled ? '' : 'readonly';

                    tb.append(`<tr>
                        <td><strong>${i.name}</strong></td>
                        <td><input type="text" class="form-control form-control-sm p-1" data-row-batch value="${i.batch}" onchange="upd(${idx}, 'batch', this.value)" onkeydown="handleCartKey(event, ${idx}, 'batch', this.value)" ${disabledAttr} ${readonlyAttr}></td>
                        <td><input type="date" class="form-control form-control-sm p-1" data-row-expiry value="${i.expiry || ''}" onchange="upd(${idx}, 'expiry', this.value)" onkeydown="handleCartKey(event, ${idx}, 'expiry', this.value)" ${disabledAttr} ${readonlyAttr}></td>
                        <td><input type="number" class="form-control form-control-sm p-1" data-row-rate step="0.01" value="${i.rate}" onchange="upd(${idx}, 'rate', this.value)" onkeydown="handleCartKey(event, ${idx}, 'rate', this.value)" ${disabledAttr} ${readonlyAttr}></td>
                        <td><input type="number" class="form-control form-control-sm p-1" data-row-tax step="0.01" value="${i.tax}" onchange="upd(${idx}, 'tax', this.value)" onkeydown="handleCartKey(event, ${idx}, 'tax', this.value)" ${disabledAttr} ${readonlyAttr}></td>
                        <td><input type="number" class="form-control form-control-sm p-1 bg-light font-weight-bold" data-row-qty value="${i.qty}" onchange="upd(${idx}, 'qty', this.value)" onkeydown="handleCartKey(event, ${idx}, 'qty', this.value)" ${disabledAttr} ${readonlyAttr}></td>
                        <td><input type="number" class="form-control form-control-sm p-1" data-row-bonus value="${i.bonus}" onchange="upd(${idx}, 'bonus', this.value)" onkeydown="handleCartKey(event, ${idx}, 'bonus', this.value)" ${disabledAttr} ${readonlyAttr}></td>
                        <td><input type="number" class="form-control form-control-sm p-1" data-row-disc_pct value="${i.disc_pct}" onchange="upd(${idx}, 'disc_pct', this.value)" onkeydown="handleCartKey(event, ${idx}, 'disc_pct', this.value)" ${disabledAttr} ${readonlyAttr}></td>
                        <td class="font-weight-bold text-dark text-right">${net.toFixed(2)}</td>
                        <td><button class="btn btn-outline-danger btn-sm p-0 px-1" onclick="rem(${idx})" ${disabledAttr ? disabledAttr : ''}>&times;</button></td>
                    </tr>`);
                });
            }
            calc();
        }

        // Handle Enter key navigation in cart items (Batch → Expiry → Rate → Tax → Qty → Bonus → Disc% → Product Search)
        function handleCartKey(e, idx, field, value) {
            if(e.key !== 'Enter') return;
            e.preventDefault();
            upd(idx, field, value);
            
            const sequence = ['batch', 'expiry', 'rate', 'tax', 'qty', 'bonus', 'disc_pct'];
            const currentIdx = sequence.indexOf(field);
            
            if(currentIdx < sequence.length - 1) {
                // Move to next field in same row
                const nextField = sequence[currentIdx + 1];
                $(`input[data-row-${nextField}]`).eq(idx).focus();
            } else {
                // After disc_pct, move back to product search
                calc(); // Calculate totals
                $('#productSearch').val('').focus();
            }
        }

        function upd(idx, k, v) {
            if(k === 'batch' || k === 'expiry') cart[idx][k] = v;
            else {
                let n = parseFloat(v) || 0;
                cart[idx][k] = n < 0 ? 0 : n;
            }
            renderCart();
        }
        function rem(idx) { cart.splice(idx, 1); renderCart(); }

        function calc() {
            let tax=0, netSum=0;
            cart.forEach(c => { tax += parseFloat(c.tax||0); netSum += c.net; });
            $('#dispTotalTax').text(tax.toFixed(2));
            
            let gDisc = parseFloat($('#discountInput').val()) || 0;
            let sDisc = parseFloat($('#specialDiscInput').val()) || 0;
            let frt = parseFloat($('#freightInput').val()) || 0;
            
            let grand = netSum - gDisc - sDisc + frt;
            $('#dispGrandTotal').text(grand.toFixed(2));
            calcBalance(grand);
        }

        function calcBalance(grand) {
             if(grand === undefined) grand = parseFloat($('#dispGrandTotal').text());
             let pd = parseFloat($('#paidAmount').val()) || 0;
             let bal = grand - pd;
             $('#balanceDisplay').text(bal > 0 ? `Payable: ${bal.toFixed(2)}` : `Change: ${Math.abs(bal).toFixed(2)}`)
                                 .removeClass('text-danger text-success')
                                 .addClass(bal > 0 ? 'text-danger' : 'text-success');
        }

        function checkInvoice(manual=false) {
             const inv = $('#invoiceNo').val();
             const sup = $('#supplierSelect').val();
             if(!inv) return;
             
             let q = `invoice_no=${inv}&_t=${new Date().getTime()}`;
             if(sup) q += `&supplier_id=${sup}`;
             
             if(manual) $('#invoiceNo').next().find('button').html('<i class="fas fa-spinner fa-spin"></i>');
             
             fetch(`api/get_purchase.php?${q}`).then(r=>r.json()).then(res=>{
                 if(manual) $('#invoiceNo').next().find('button').html('<i class="fas fa-search"></i>');
                 if(res.success) {
                     loadInvoice(res.data);
                 } else {
                     if(manual) alert('Not Found');
                     resetForm();
                 }
             }).catch(e=>resetForm());
        }

        // Show search invoice modal
        function showSearchInvoiceModal() {
            $('#searchInvoiceInput').val('');
            $('#searchInvoiceStatus').html('');
            $('#searchInvoiceModal').modal('show');
            setTimeout(() => {
                $('#searchInvoiceInput').focus();
            }, 500);
        }

        // Search for invoice
        function searchInvoice() {
            const invNo = $('#searchInvoiceInput').val().trim();
            if(!invNo) {
                $('#searchInvoiceStatus').html('<div class="alert alert-warning mb-0">Please enter an invoice number</div>');
                return;
            }

            $('#searchInvoiceStatus').html('<div class="text-muted"><i class="fas fa-spinner fa-spin"></i> Searching...</div>');
            
            const sup = $('#supplierSelect').val();
            let q = `invoice_no=${encodeURIComponent(invNo)}&_t=${new Date().getTime()}`;
            if(sup) q += `&supplier_id=${sup}`;
            
            fetch(`api/get_purchase.php?${q}`)
                .then(r => r.json())
                .then(res => {
                    if(res.success) {
                        $('#searchInvoiceModal').modal('hide');
                        loadInvoice(res.data);
                    } else {
                        $('#searchInvoiceStatus').html('<div class="alert alert-danger mb-0">Invoice not found</div>');
                    }
                })
                .catch(e => {
                    console.error('Error:', e);
                    $('#searchInvoiceStatus').html('<div class="alert alert-danger mb-0">Error searching invoice</div>');
                });
        }

        function loadInvoice(d) {
             // Seamless load - no confirm dialog
             // if(!confirm("Load Invoice details?")) return;
             
             $('#editPurchaseId').val(d.id);
             $('#supplierSelect').val(d.supplier_id);
             $('#biltyNo').val(d.bilty_no);
             if(d.purchase_date) $('#purchaseDate').val(d.purchase_date.split(' ')[0]);
             cart = d.items;
             $('#discountInput').val(d.discount);
             $('#specialDiscInput').val(d.special_discount);
             $('#freightInput').val(d.freight);
             $('#paidAmount').val(d.paid_amount);
             renderCart();
             
             enableInvoiceSection(); // Enable invoice section for editing
             disableShortcutButtons(); // Disable buttons while editing
             $('#saveBtn').prop('disabled', false).removeClass('btn-primary').addClass('btn-warning').html('<i class="fas fa-edit"></i> Update');
        }

        function resetForm() {
            $('#editPurchaseId').val(0);
            $('#invoiceNo').val('');
            $('#biltyNo').val('');
            $('#purchaseDate').val('<?php echo date('Y-m-d'); ?>');
            $('#productSearch').val('');
            $('#discountInput').val(0);
            $('#specialDiscInput').val(0);
            $('#freightInput').val(0);
            cart = [];
            renderCart();
            disableInvoiceSection(); // Disable invoice section
            enableShortcutButtons(); // Enable buttons
            // Reset displays
            $('#dispGrandTotal').text('0.00');
            $('#dispPaidAmount').text('0.00');
            $('#dispBalanceDue').text('0.00').removeClass('text-danger text-success').addClass('text-danger');
        }

        function modifyInvoice() {
            // Enable invoice section for editing if there's an invoice loaded
            const invoiceNo = $('#invoiceNo').val();
            if(!invoiceNo) {
                alert('No invoice loaded. Please find or enter an invoice first.');
                return;
            }
            
            // Enable editing
            enableInvoiceSection();
            disableShortcutButtons();
        }

        // Enter new invoice - Generate next sequential invoice number
        function enterNewInvoice() {
            resetForm(); // Clear everything first
            
            // Get the next invoice number
            fetch('api/get_last_invoice_number.php')
                .then(r => r.json())
                .then(d => {
                    if(d && d.success && d.last_number) {
                        const nextInvNo = d.last_number.toString();
                        $('#invoiceNo').val(nextInvNo); // Auto-assign invoice number
                        enableInvoiceSection(); // Enable inputs for data entry
                        disableShortcutButtons(); // Disable buttons during entry
                        $('#supplierSelect').focus(); // Focus on supplier dropdown
                    } else {
                        throw new Error('Invalid response');
                    }
                })
                .catch(e => {
                    console.error('Error:', e);
                    // Use timestamp as fallback
                    const fallbackNumber = Math.floor(Date.now() / 1000);
                    $('#invoiceNo').val(fallbackNumber);
                    enableInvoiceSection();
                    disableShortcutButtons();
                    $('#supplierSelect').focus();
                });
        }

        function savePurchase() {
            if(cart.length===0) return alert('No items');
            if(!$('#supplierSelect').val()) return alert('Select Supplier');
            
            let itemNames = cart.map(i => i.name).join(', ');
            if(!confirm(`Save Invoice?\n\nItems: ${cart.length}\n${itemNames}\n\nProceed?`)) return;
            
            const data = {
                purchase_id: $('#editPurchaseId').val(),
                supplier_id: $('#supplierSelect').val(),
                invoice_no: $('#invoiceNo').val(),
                bilty_no: $('#biltyNo').val(),
                purchase_date: $('#purchaseDate').val(),
                items: cart,
                total_tax: $('#dispTotalTax').text(),
                discount: $('#discountInput').val(),
                special_discount: $('#specialDiscInput').val(),
                freight: $('#freightInput').val(),
                net_amount: $('#dispGrandTotal').text(),
                paid: $('#paidAmount').val()
            };
            
            fetch('api/save_stock_receive.php', {
                method:'POST', body:JSON.stringify(data), headers:{'Content-Type':'application/json'}
            }).then(r=>r.json()).then(d=>{
                if(d.success) {
                    // Update purchase ID for subsequent edits/payments
                    if(d.purchase_id) $('#editPurchaseId').val(d.purchase_id);
                    
                    // After successful save, disable invoice section and keep buttons disabled
                    disableInvoiceSection(); // Lock invoice section
                    disableShortcutButtons(); // Keep buttons disabled
                    alert('Invoice Saved Successfully!');
                } else {
                    alert('Error: ' + d.message);
                }
            }).catch(e => {
                console.error('Error:', e);
                alert('Error saving invoice');
            });
        }

        function saveNewSupplier() {
            const name = $('#newSupName').val();
            const contact = $('#newSupContact').val();
            fetch('api/save_supplier.php', {method:'POST', body:JSON.stringify({name, contact})})
            .then(r=>r.json()).then(d=>{ 
                if(d.success) { 
                    $('#supplierModal').modal('hide'); 
                    $('#newSupName').val('');
                    $('#newSupContact').val('');
                    loadSuppliers(d.id); 
                } 
            });
        }
        
        // Get all purchase invoices to enable navigation
        let allInvoices = [];
        let currentInvoiceIndex = -1;
        
        function loadAllInvoices() {
            const sup = $('#supplierSelect').val();
            let q = `api/get_all_invoices.php`;
            if(sup) q += `?supplier_id=${sup}`;
            
            fetch(q).then(r=>r.json()).then(data=>{
                allInvoices = data || [];
                currentInvoiceIndex = -1;
            });
        }
        
        function nextInvoice() {
            if(allInvoices.length === 0) {
                loadAllInvoices();
                return;
            }
            
            const currentInv = $('#invoiceNo').val();
            const currentIdx = allInvoices.findIndex(inv => inv.id == currentInv);
            
            if(currentIdx >= 0 && currentIdx < allInvoices.length - 1) {
                $('#invoiceNo').val(allInvoices[currentIdx + 1].id);
                checkInvoice(true);
            } else if(allInvoices.length > 0) {
                $('#invoiceNo').val(allInvoices[0].id);
                checkInvoice(true);
            }
        }
        
        function previousInvoice() {
            if(allInvoices.length === 0) {
                loadAllInvoices();
                return;
            }
            
            const currentInv = $('#invoiceNo').val();
            const currentIdx = allInvoices.findIndex(inv => inv.id == currentInv);
            
            if(currentIdx > 0) {
                $('#invoiceNo').val(allInvoices[currentIdx - 1].id);
                checkInvoice(true);
            } else if(allInvoices.length > 0) {
                $('#invoiceNo').val(allInvoices[allInvoices.length - 1].id);
                checkInvoice(true);
            }
        }
        
        // Load invoices when supplier changes
        document.getElementById('supplierSelect').addEventListener('change', loadAllInvoices);
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Only trigger if not typing in an input (except search)
            if(e.target.tagName === 'INPUT' && e.target.id !== 'invoiceNo') return;
            
            switch(e.key) {
                case '4':
                    e.preventDefault();
                    previousInvoice();
                    break;
                case '5':
                    e.preventDefault();
                    nextInvoice();
                    break;
                case '2':
                    e.preventDefault();
                    window.print();
                    break;
                case '1':
                    e.preventDefault();
                    enterNewInvoice();
                    break;
                case '6':
                    e.preventDefault();
                    showSearchInvoiceModal();
                    break;
                case '7':
                    e.preventDefault();
                    resetForm();
                    cart = [];
                    renderCart();
                    break;
                case '0':
                    e.preventDefault();
                    if(confirm('Exit without saving?')) {
                        location.href = 'index.php';
                    }
                    break;
            }
        });
    </script>
</body>
</html>
