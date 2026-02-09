<?php
// pos.php — Pharmacy POS screen
require_once 'auth.php';
require_login();
require_once 'config/db.php';
require_once 'includes/products_db.php';
require_once '../Doctors/includes/doctors_db.php';
require_once 'includes/patients_db.php';
require_once 'includes/invoices_db.php';

// Calculate Next Invoice ID Server-Side for Initial Render
$user_id = $_SESSION['user_id'] ?? '1'; 
$prefix = "INV-{$user_id}-";
$sql_seq = "SELECT id FROM phar_invoices WHERE id LIKE '$prefix%' ORDER BY LENGTH(id) DESC, id DESC LIMIT 1";
$res_seq = $conn->query($sql_seq);
$next_seq = 1;
if ($res_seq && $res_seq->num_rows > 0) {
    $row = $res_seq->fetch_assoc();
    $parts = explode('-', $row['id']);
    $last = end($parts);
    if(is_numeric($last)) $next_seq = (int)$last + 1;
}
$init_invoice_id = $prefix . str_pad($next_seq, 3, '0', STR_PAD_LEFT);

// Fetch Default Printer & Format for Auto-Print
$def_inv_printer = '';
$def_inv_format = 'a4';
$q_set = "SELECT invoice_printer, invoice_format FROM settings LIMIT 1";
$r_set = $conn->query($q_set);
if($r_set && $r_set->num_rows > 0) {
    $row_s = $r_set->fetch_assoc();
    $def_inv_printer = $row_s['invoice_printer'];
    // Only override default if not empty
    if(!empty($row_s['invoice_format'])) {
        $def_inv_format = $row_s['invoice_format'];
    }
}

// Data for JS
date_default_timezone_set('Asia/Karachi');
$now = date('Y-m-d H:i:s');

// Data for JS
$products_json = json_encode($products, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
$patients_json = json_encode($patients, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
$invoices_json = json_encode($invoices, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
$doctors_json = json_encode($doctors ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
$doctors_json = json_encode($doctors ?? []);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>POS</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<style>
  body { background:#f5f7fb; }
  .btn-purple { background:#6f42c1; color:#fff; }
  .btn-purple:hover { background:#5a35a0; color:#fff; }
  .btn-orange { background:#fd7e14; color:#fff; }
  .btn-green { background:#28a745; color:#fff; }
  .btn-gray { background:#6c757d; color:#fff; }
  .btn-red { background:#dc3545; color:#fff; }
  .quick-cash .btn { width:72px; margin-right:6px; margin-bottom:6px; }
  .cart-table th, .cart-table td { font-size:14px; vertical-align:middle; }
  .total-display { font-size:28px; font-weight:700; color:#f1c40f; }
  .muted { color:#777; font-size:13px; }

  /* Full Height Layout */
  html, body { height: 100%; overflow: hidden; } /* Prevent body scroll */
  body { display: flex; flex-direction: column; }
  
  .pos-container { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
  
  /* Grid fills remaining space */
  .pos-wrap { 
      display: grid; 
      grid-template-columns: 1.2fr 1fr; 
      gap: 16px; 
      flex: 1; 
      min-height: 0; /* Important for grid child scrolling */
  }
  
  /* Cards become flex containers to fill grid cell */
  .card { 
      height: 100%; 
      display: flex; 
      flex-direction: column; 
      overflow: hidden; /* Contain inner scrolls */
      border-radius: 10px;
  }

  /* Left Side Flexing */
  #searchResults {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 0;
  }
  .product-list-body { 
      flex: 1; 
      overflow-y: auto; 
      margin-top: 10px; 
      border: 1px solid #eee; 
      border-radius: 4px; 
      height: auto; /* Override previous fixed height */
      max-height: none;
  }

  /* Right Side Flexing */
  .cart-body { 
      flex: 1; 
      overflow-y: auto; 
      border-bottom: 1px solid #eee; 
      height: auto; /* Override previous fixed height */
      max-height: none;
      min-height: 0;
  }
  
  .cart-table thead th { position: sticky; top: 0; background: #fff; z-index: 1; box-shadow: 0 1px 1px rgba(0,0,0,0.1); }
  .cart-footer { flex: 0 0 auto; border-top: 1px solid #ddd; padding-top: 10px; margin-top: 10px; }
  
  /* Shortcut Buttons */
  .shortcut-bar { background: #fff; padding: 8px; display: flex; gap: 5px; flex-wrap: wrap; margin-top: 10px; justify-content: center; }
  .shortcut-btn { background: #fff; border: 2px solid #666; padding: 5px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 0.75rem; min-width: 70px; text-align: center; transition: all 0.2s; }
  .shortcut-btn:hover { background: #ffcc00; border-color: #333; transform: scale(1.05); }
  .shortcut-btn:active { background: #ffaa00; }
      /* Highlight Class for Keyboard Nav */
      .table-active { background-color: #fff3cd !important; border-color: #ffeeba; }
  </style>
</head>
<body class="p-3">

<div class="d-flex justify-content-between align-items-center mb-3">
  <div class="d-flex align-items-end bg-white border rounded p-2 shadow-sm">
    <div class="mr-3">
      <label class="mb-1 text-muted small">Customer</label>
      <div class="d-flex align-items-center" style="position:relative;">
        <input type="text" id="posCustomerSearch" 
               class="form-control" 
               style="width:240px; height: 32px; font-size:14px;" 
               placeholder="Search Customer..." 
               autocomplete="off">
        <div id="customerResults" class="bg-white border shadow-sm rounded" style="position:absolute; top:34px; left:0; width:350px; z-index:2000; display:none; max-height:300px; overflow-y:auto;"></div>
        <input type="hidden" id="posCustomerSelect" value="0">
        <button class="btn btn-green btn-sm ml-2" style="height: 32px; font-weight:bold;">+ Add</button> 
        <div class="ml-2 border-left pl-2 text-success font-weight-bold" style="white-space:nowrap; display: flex; align-items: center; height: 32px;">
           <span class="badge badge-success px-3" style="height: 32px; display: flex; align-items: center; font-size: 13px;">Staff: <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></span>
        </div>      </div>
    </div>

    <div class="d-flex align-items-center border-left pl-3 mb-0" style="height: 32px;">
        <button class="btn btn-sm btn-light" onclick="prevInvoice()" style="height: 32px;"><b>&lt;</b></button>
        <input type="text" id="invoiceId" 
               class="form-control form-control-sm border text-center font-weight-bold" 
               style="width:110px; background:#fff; height: 32px; border-color: #ced4da !important; margin: 0 4px;" 
               value="<?= $init_invoice_id ?>"
               onchange="searchInvoiceById(this.value)"
               onkeydown="if(event.key==='Enter') searchInvoiceById(this.value)"
        >
        <button class="btn btn-sm btn-light" onclick="nextInvoice()" style="height: 32px;"><b>&gt;</b></button>
        <!-- New Entry button removed (Available in footer shortcut 1=ENTER) -->
        <button class="btn btn-sm btn-info ml-2" onclick="$('#operationModal').modal('show')" style="height: 32px;">Operation</button>
    </div>
  </div>
  <div>
    <span class="muted">Date & Time</span><br>
    <strong><?= $now ?></strong>
  </div>
</div>

<div class="pos-wrap">
  <!-- Left: Product search -->
  <div class="card p-2 mb-3">
    <div class="d-flex align-items-center">
      <label class="mb-0 mr-2 font-weight-bold">Search</label>
      <input type="text" id="productSearch" name="q_pos_search" class="form-control form-control-sm mr-2" style="max-width:180px;" placeholder="Search Items..." autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');" value="">
      
      <div class="d-flex align-items-center bg-light px-2 py-1 rounded border mr-2" style="gap: 10px;">
        <div class="custom-control custom-radio">
          <input type="radio" id="searchByName" name="searchType" class="custom-control-input" value="name" checked>
          <label class="custom-control-label small" for="searchByName">Name</label>
        </div>
        <div class="custom-control custom-radio">
          <input type="radio" id="searchByCode" name="searchType" class="custom-control-input" value="code">
          <label class="custom-control-label small" for="searchByCode">Code</label>
        </div>
        <div class="custom-control custom-radio">
          <input type="radio" id="searchByBarcode" name="searchType" class="custom-control-input" value="barcode">
          <label class="custom-control-label small" for="searchByBarcode">Barcode</label>
        </div>
      </div>
      
      <button class="btn btn-primary btn-sm" id="btnSearch">Search</button>
    </div>
    
    <!-- Medicine / Kits Toggle -->
    <div class="d-flex mt-2 mb-1">
        <div class="btn-group btn-group-toggle w-100" data-toggle="buttons">
            <label class="btn btn-outline-primary active btn-sm" onclick="setProductMode('med')">
                <input type="radio" name="productMode" id="modeMed" autocomplete="off" value="med" checked> 💊 Medicines
            </label>
            <label class="btn btn-outline-info btn-sm" onclick="setProductMode('kit')">
                <input type="radio" name="productMode" id="modeKit" autocomplete="off" value="kit"> 📦 Operation Kits
            </label>
        </div>
    </div>

    <div id="searchResults" class="mt-2" style="flex:1; display:flex; flex-direction:column; overflow:hidden;">
      <div class="muted small mb-1">Items List (Click to add)</div>
      <div class="product-list-body table-responsive" style="flex:1; overflow-y:auto; border:1px solid #ddd; background:#fff;">
        <table class="table table-sm table-hover table-striped mb-0" style="font-size:13px;">
          <thead class="thead-light">
            <tr>
              <th style="width:15%">Code</th>
              <th>Name</th>
              <th style="width:25%">Price</th>
            </tr>
          </thead>
          <tbody id="productTableBody">
            <?php 
               $limit = 0; 
               foreach($products as $p): 
                 // Filter: skip kits in the initial medicine list
                 $isKit = ($p['is_kit']??0) == 1;
                 if ($isKit) continue;

                 if($limit++ > 50) break;
                 // Sanitized Click Action
                 $safeName = addslashes($p['med_name']);
                 $onclick = "addToCart({$p['id']}, '$safeName', {$p['sale_price']})";
            ?>
              <tr style="cursor:pointer">
                <td onclick="<?= $onclick ?>"><b class="text-primary"><?= $p['id'] ?></b></td>
                <td onclick="<?= $onclick ?>"><?= htmlspecialchars($p['med_name']) ?></td>
                <td>
                    <span class="badge badge-primary" onclick="<?= $onclick ?>">Rs <?= number_format($p['sale_price'], 2) ?></span>
                    <?php if($isKit): ?>
                        <button class="btn btn-sm btn-outline-info ml-2 py-0 px-1" title="Edit Content" onclick="openKitManager(<?= $p['id'] ?>, '<?= $safeName ?>'); event.stopPropagation();">📝</button>
                    <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Right: Cart -->
  <div class="card p-3 d-flex flex-column">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">CART</h5>
        <span class="badge badge-warning text-dark" id="headerStockDisplay" style="font-size:1.1rem; border:1px solid #333;">Stock: 0</span>
    </div>
    <div class="table-responsive cart-body flex-grow-1">
      <table class="table table-sm cart-table">
        <thead>
          <tr>
            <th>Product</th><th>Qty</th><th>Price</th><th>Total</th><th>×</th>
          </tr>
        </thead>
        <tbody id="cartBody"></tbody>
      </table>
    </div>

    <!-- Footer fixed inside card -->
    <div class="cart-footer">
        <!-- Quick tender buttons removed -->
        <div class="row mb-3">
          <div class="col-6">
            <div class="muted small">Subtotal: Rs <span id="subtotal">0.00</span></div>
            <div class="muted small">Discount: Rs <span id="discount">0.00</span></div>
            <h5 class="mb-0 mt-2">Grand Total: Rs <span id="grandTotal">0.00</span></h5>
          </div>
          <div class="col-6 text-right">
             <button class="btn btn-sm btn-link" id="btnApplyDiscount">Apply Discount</button>
          </div>
        </div>
      <hr>
      <hr>
      <div class="shortcut-bar">
          <button class="shortcut-btn" onclick="prevInvoice()">4:PREV</button>
          <button class="shortcut-btn" onclick="nextInvoice()">5:NEXT</button>
          <button class="shortcut-btn" onclick="handlePrintShortcut()">2:PRINT</button>
          <button class="shortcut-btn" onclick="newEntry()">1:ENTER</button>
          <button class="shortcut-btn" onclick="$('#invoiceListModal').modal('show')">6:FIND</button>
          <button class="shortcut-btn" onclick="$('#unlockModal').modal('show')">7:MODIFY</button>
          <button class="shortcut-btn" onclick="location.href='../pharmacy/index.php'">0:EXIT</button>
      </div>
    </div>
  </div>
</div>



<!-- Remove overlay HTML entirely, we will use button in footer -->

<!-- Invoice Search Modal -->
<div class="modal fade" id="invoiceListModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Select Invoice to Update / Return</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <input type="text" id="invoiceSearchInput" class="form-control mb-3" placeholder="Search by Invoice ID or Patient Name..." onkeyup="filterInvoices()">
        
        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
            <table class="table table-hover table-striped">
                <thead class="thead-light">
                    <tr>
                        <th>Invoice ID</th>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="invoiceListBody">
                    <!-- Invoices will be populated here -->
                </tbody>
            </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Return Summary Modal -->
<div class="modal fade" id="returnModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning text-white">
        <h5 class="modal-title">Update Invoice <span id="retInvoiceTitle"></span></h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="d-flex justify-content-between mb-2">
            <span>Original Invoice Total:</span>
            <span class="font-weight-bold" id="retOriginalTotal">Rs 0.00</span>
        </div>
        <div class="d-flex justify-content-between mb-2">
            <span>New Total:</span>
            <span class="font-weight-bold" id="retNewTotal">Rs 0.00</span>
        </div>
        <div id="retUpdateSummary" class="bg-light p-2 rounded border mb-3" style="max-height:150px; overflow-y:auto; display:none;">
            <div class="font-weight-bold small mb-1 border-bottom">Changes Summary:</div>
            <div id="retDiffList" class="small"></div>
        </div>
        <hr>
        <div class="d-flex justify-content-between align-items-center">
            <span id="retLabel" class="h6 mb-0">Refund Amount:</span>
            <span class="h4 font-weight-bold text-danger mb-0" id="retDiff">Rs 0.00</span>
        </div>
        <div class="alert alert-info mt-3 mb-0 small">
            <i class="fa fa-info-circle"></i> Stock for returned items will be automatically restored.
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button class="btn btn-primary font-weight-bold" id="btnConfirmReturn">Confirm Update</button>
      </div>
    </div>
  </div>
</div>

<!-- Unlock Modal -->
<div class="modal fade" id="unlockModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h6 class="modal-title">Enter Password to Modify</h6></div>
      <div class="modal-body">
        <div class="form-group">
          <input type="password" id="unlockPassword" class="form-control text-center" placeholder="Password">
        </div>
        <div id="unlockMsg" class="text-danger small text-center"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-gray btn-sm" data-dismiss="modal">Cancel</button>
        <button class="btn btn-warning btn-sm" onclick="verifyUnlock()">Unlock</button>
      </div>
    </div>
  </div>
    </div>
  </div>
</div>

<!-- Kit Manager Modal -->
<div class="modal fade" id="kitManagerModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Manage Kit: <span id="kmTitle"></span></h5>
        <!-- Security buttons -->
        <div>
             <button class="btn btn-sm btn-warning font-weight-bold" id="btnUnlockKit" onclick="$('#unlockKitModal').modal('show')">🔒 Modify</button>
             <button type="button" class="close text-white ml-2" data-dismiss="modal">&times;</button>
        </div>
      </div>
      <div class="modal-body">
        <div class="row">
           <!-- Potential Items Search -->
           <div class="col-md-6 border-right" id="kmEditSection" style="display:none; opacity:0.5; pointer-events:none;">
               <h6>Add Item to Kit</h6>
               <input type="text" id="kmSearch" class="form-control form-control-sm mb-2" placeholder="Search products...">
               <div id="kmSearchResults" class="list-group" style="height:300px; overflow-y:auto; border:1px solid #eee;"></div>
           </div>
           <!-- Current Items -->
           <div class="col-md-6">
               <h6 class="d-flex justify-content-between">
                   Current Contents
                   <span class="badge badge-warning" id="kmLockedBadge">Locked</span>
               </h6>
               <div id="kmContents" class="list-group" style="height:300px; overflow-y:auto; border:1px solid #eee;"></div>
           </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button class="btn btn-info font-weight-bold" data-dismiss="modal">Save Changes</button>
      </div>
    </div>
  </div>
</div>

<!-- Discount modal -->
<div class="modal fade" id="discountModal" tabindex="-1">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h6 class="modal-title">Apply Discount</h6></div>
      <div class="modal-body">
        <div class="form-group">
          <label>Discount (Rs)</label>
          <input type="number" min="0" step="0.01" id="discountValue" class="form-control">
        </div>
      </div>


      <div class="modal-footer">
        <button class="btn btn-gray" data-dismiss="modal">Cancel</button>
        <button class="btn btn-purple" id="discountApplyBtn">Apply</button>
      </div>
    </div>
  </div>
</div>

<!-- Operation / Add Kits Modal -->
<div class="modal fade" id="operationModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Add Kits</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
         <form id="addKitForm">
            <div class="form-group">
                <label>Kit Name / Description</label>
                <input type="text" class="form-control" id="kitName" placeholder="e.g. Surgical Kit A">
            </div>
            <div class="form-group">
                <label>Quantity of Kits to Stock</label>
                <input type="number" class="form-control" id="kitQty" value="1" min="1">
            </div>
            <!-- Checkbox removed as we always save now -->
            <div class="alert alert-light small text-muted">
                This will add a new Kit to the "Operation Kits" list. You can then add specific items to it using the 📝 button.
            </div>
         </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-info" onclick="createNewKit()">Add to Kit List</button>
      </div>
    </div>
  </div>
</div>
</div>

<!-- Unlock Kit Modal (Moved to root) -->
<div class="modal fade" id="unlockKitModal" tabindex="-1" style="z-index: 1060;"> <!-- Higher z-index than standard 1050 -->
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h6 class="modal-title">Enter Password to Edit Kit</h6></div>
      <div class="modal-body">
        <div class="form-group">
          <input type="password" id="unlockKitPassword" class="form-control text-center" placeholder="Password">
        </div>
        <div id="unlockKitMsg" class="text-danger small text-center"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-gray btn-sm" data-dismiss="modal">Cancel</button>
        <button class="btn btn-warning btn-sm" onclick="verifyKitUnlock()">Unlock</button>
      </div>
    </div>
  </div>
</div>

<!-- Print Options Modal -->
<div class="modal fade" id="printOptionsModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header bg-success text-white justify-content-center">
        <h5 class="modal-title">Payment Successful!</h5>
      </div>
      <div class="modal-body p-4">
        <input type="hidden" id="printInvoiceId">
        <p class="mb-4">Invoice has been saved. Choose a print format:</p>
        
        <div class="d-flex justify-content-center gap-3">
            <button class="btn btn-warning btn-lg mx-2" onclick="printBill('thermal')">
                <i class="fas fa-receipt"></i> Thermal
            </button>
            <button class="btn btn-primary btn-lg mx-2" onclick="printBill('a4')">
                <i class="fas fa-file-pdf"></i> A4 / PDF
            </button>
        </div>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-secondary" onclick="closePrintModal()">Close & New Bill</button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<style>
    /* Custom Customer Search Styles */
    #customerResults tr { cursor: pointer; }
    #customerResults tr:hover { background-color: #f8f9fa; }
    .customer-item { padding: 8px; border-bottom: 1px solid #eee; cursor: pointer; }
    .customer-item:hover { background: #f0f7ff; }
</style>
<script>
  // Data from PHP
  const allProducts = <?php echo $products_json ?: '[]'; ?>;
  const allPatients = <?php echo $patients_json ?: '[]'; ?>;
  const allInvoices = <?php echo $invoices_json ?: '[]'; ?>;
  const DEF_INV_PRINTER = "<?= $def_inv_printer ?? '' ?>";
  const DEF_INV_FORMAT = "<?= $def_inv_format ?? 'a4' ?>";
  
  // Global State
  // Renamed to avoid syntax conflicts
  var activePosMode = 'med';

  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  // Initial render 
  $(document).ready(function(){
      // Debug Invoices
      console.log("DEBUG: allInvoices =", allInvoices);
      if(allInvoices.length && allInvoices[0].items) {
          console.log("DEBUG: First Invoice Items =", allInvoices[0].items);
      }

      // Direct Customer Search
      const cInput = $('#posCustomerSearch');
      const cResults = $('#customerResults');
      const staffBy = "<?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>";

      cInput.attr('placeholder', "Search Customer (By: " + staffBy + ")...");

      cInput.on('input', function() {
          const q = $(this).val().toLowerCase().trim();
          cResults.empty();
          
          if (!q) {
              cResults.hide();
              return;
          }

          const filtered = allPatients.filter(p => 
              (p.name && p.name.toLowerCase().includes(q)) || 
              (p.id && String(p.id).toLowerCase().includes(q))
          );

          if (filtered.length === 0) {
              cResults.html('<div class="p-2 text-muted small">No customers found</div>').show();
          } else {
              filtered.slice(0, 10).forEach(p => {
                  cResults.append(`
                      <div class="customer-item" onclick="selectCustomer('${p.id}', '${escapeHtml(p.name)}')">
                          <span class="font-weight-bold text-primary">#${p.id}</span> - ${escapeHtml(p.name)}
                      </div>
                  `);
              });
              cResults.show();
          }
      });

      // Enter key for Customer Search
      cInput.on('keydown', function(e) {
          if (e.key === 'Enter') {
              e.preventDefault();
              const visibleItems = cResults.find('.customer-item');
              if (visibleItems.length > 0) {
                  // Select the first visible one
                  visibleItems.first().click();
              } else {
                  // No results visible (e.g. empty search), fallback to POS or first
                  // Check if already selected? If value is empty or default, re-select default
                  const currentVal = $('#posCustomerSelect').val();
                  if (!currentVal || currentVal === '0') {
                      let def = allPatients.find(p => p.name.toUpperCase() === 'POS');
                      if(!def && allPatients.length > 0) def = allPatients[0]; // Fallback to first
                      
                      if(def) {
                           selectCustomer(def.id, def.name);
                      }
                  }
              }
              // Focus Product Search
              $('#productSearch').focus();
          }
      });

      // Close results on click outside
      $(document).on('click', function(e) {
          if (!$(e.target).closest('#posCustomerSearch, #customerResults').length) {
              cResults.hide();
          }
      });
      
      // Product Search Event Listeners
      $('#btnSearch').on('click', runProductSearch);
      $('#productSearch').on('keyup', function(e) {
          if(e.key === 'Enter') runProductSearch();
      });

      // Initialize in Standby Mode (Locked)
      setStandbyMode();
      renderCart();
      
      // Restore Mode from Session Storage if available
      const storedMode = sessionStorage.getItem('pos_mode');
      if(storedMode && ['med', 'kit'].includes(storedMode)) {
          $(`input[name="productMode"][value="${storedMode}"]`).prop('checked', true);
          activePosMode = storedMode;
      }
      
      // Ensure specific mode filtering on load
      runProductSearch();

      // Invoice Search Modal Helpers
      $('#invoiceListModal').on('shown.bs.modal', function () {
          renderInvoiceList();
          $('#invoiceSearchInput').focus();
      });

      $('#invoiceSearchInput').on('keydown', function(e) {
          if (e.key === 'Enter') {
              e.preventDefault();
              // Select the first visible row
              const firstRow = $('#invoiceListBody tr:visible').first();
              if (firstRow.length > 0) {
                  firstRow.find('button').click();
              }
          }
      });
  });

  function selectCustomer(id, name) {
      $('#posCustomerSelect').val(id);
      $('#posCustomerSearch').val(name);
      $('#customerResults').hide();
      // Visual feedback
      $('#posCustomerSearch').css('border-color', '#28a745').css('background-color', '#f8fff8');
  }

  // Cart state
  let cart = []; 
  let tenderAmount = 0;
  let discountAmt = 0;
  let taxPct = 0; 
  
  // Navigation State
  let currentInvIndex = -1; // -1 = New Entry
  let isLocked = false;
  let originalTotal = 0; // Track original total for returns

  function addToCart(id, name, price, qtyOverride = 0){
    if(isLocked) return;
    const invInput = document.getElementById('invoiceId');
    if(invInput && invInput.value === '---') {
        alert("Please press 1 (or Enter) to Start a New Invoice first.");
        return;
    }
    
    // Check Stock
    const product = allProducts.find(p => p.id == id);
    let stockVal = 0;
    if(product) {
       stockVal = Number(product.stock) || 0;
       
       // Update Header Display
       $('#headerStockDisplay').text('Stock: ' + stockVal);
       
       if(stockVal <= 0) {
           alert("Cannot add item: Out of Stock (Qty: 0)");
           return;
       }
    }

    const idx = cart.findIndex(i => i.id == id); // Loose equality
    if (idx >= 0) {
      // Check limit before incrementing
      const currentQty = cart[idx].qty;
      const available = cart[idx].stock;
      
      // If adding 1 would exceed stock
      if(currentQty + 1 > available) {
          alert(`Cannot add more. Stock limit is ${available}.`);
          return;
      }
      
      cart[idx].qty += 1;
    } else {
      cart.push({
          id, 
          name, 
          price: parseFloat(price), 
          qty: qtyOverride, // Default 0 for manual click, 1 for Kit
          stock: stockVal
      });
    }
    renderCart(id);
  }

  function updateQty(id, val){
    if(isLocked) return;
    const invInput = document.getElementById('invoiceId');
    if(invInput && invInput.value === '---') {
        alert("Please press 1 (or Enter) to Start a New Invoice first.");
        return;
    }
    const idx = cart.findIndex(i => i.id == id); // Loose equality
    if (idx >= 0) {
      const available = cart[idx].stock;
      let newQty = parseInt(val || 0);
      
      if(newQty > available) {
          alert(`Cannot exceed stock limit of ${available}.`);
          newQty = available;
          // Force UI update since input value might be high
          // renderCart will fix it
      }
      
      cart[idx].qty = Math.max(0, newQty); 
      renderCart(id);
    }
  }

  function removeItem(id){
    if(isLocked) return;
    const invInput = document.getElementById('invoiceId');
    if(invInput && invInput.value === '---') {
        alert("Please press 1 (or Enter) to Start a New Invoice first.");
        return;
    }
    const i = cart.findIndex(x => x.id == id); // Loose equality
    if (i >= 0) { cart.splice(i,1); renderCart(); }
  }

  function calcTotals(){
    const subtotal = cart.reduce((s,i)=> s + ((i.price||0) * (i.qty||0)), 0);
    const discount = discountAmt || 0;
    const taxable = Math.max(0, subtotal - discount);
    const tax = taxable * (taxPct/100);
    const grand = taxable + tax; 
    return {subtotal, discount, tax, grand};
  }

  function renderCart(focusId = null){
    const tbody = document.getElementById('cartBody');
    tbody.innerHTML = '';
    cart.forEach(i => {
      const row = document.createElement('tr');
      // Create Input ID for focus
      const qtyInputId = 'qty_' + i.id;
      
      row.innerHTML = `
        <td>${escapeHtml(i.name)}</td>
        <td><input type="number" id="${qtyInputId}" min="0" class="form-control form-control-sm" value="${i.qty}" onchange="updateQty(${i.id}, this.value)" onkeydown="if(event.key==='Enter') $('#productSearch').focus()" ${isLocked ? 'disabled' : ''}></td>
        <td>Rs ${Number(i.price||0).toFixed(2)}</td>
        <td>Rs ${(Number(i.price||0) * Number(i.qty||0)).toFixed(2)}</td>
        <td><button class="btn btn-sm btn-red" onclick="removeItem(${i.id})" ${isLocked ? 'disabled' : ''}>&times;</button></td>
      `;
      tbody.appendChild(row);
    });
    const t = calcTotals();
    const subElem = document.getElementById('subtotal');
    if(subElem) subElem.textContent = t.subtotal.toFixed(2);
    
    const discElem = document.getElementById('discount');
    if(discElem) discElem.textContent = t.discount.toFixed(2);
    
    const grandElem = document.getElementById('grandTotal');
    if(grandElem) grandElem.textContent = t.grand.toFixed(2);
    
    // Focus logic
    if(focusId) {
        setTimeout(() => {
            const el = document.getElementById('qty_' + focusId);
            if(el) {
                el.focus();
                el.select();
            }
        }, 50);
    }
  }

  function setTender(amount){ if(!isLocked) tenderAmount = amount; }

  // Discount modal
  document.getElementById('btnApplyDiscount').addEventListener('click', () => {
    if(isLocked) return;
    $('#discountModal').modal('show');
  });
  document.getElementById('discountApplyBtn').addEventListener('click', () => {
    discountAmt = parseFloat(document.getElementById('discountValue').value || 0);
    $('#discountModal').modal('hide');
    renderCart();
  });


  // Fetch Invoice ID (New Entry Mode)
  function newEntry() {
    currentInvIndex = -1;
    cart = [];
    discountAmt = 0;
    originalTotal = 0;
    
    // Enable inputs for entry
    enableEntry();
    setLock(false);
    renderCart(); 
    
    // Reset UI
    const defaultPatient = allPatients.find(p => p.name.toUpperCase() === 'POS');
    if (defaultPatient) {
        selectCustomer(defaultPatient.id, defaultPatient.name);
    } else {
        // Fallback or leave empty? User specifically asked for POS.
        // If not found, maybe just clear it or default to something else if needed.
        // For now, let's just clear it to avoid confusion if POS doesn't exist.
        $('#posCustomerSelect').val('0');
        $('#posCustomerSearch').val('');
    }
    
    // Aggressive clear
    $('#productSearch').val(''); 
    setTimeout(() => { $('#productSearch').val(''); }, 500);
    
    const invInput = document.getElementById('invoiceId');
    if(invInput) {
        invInput.style.backgroundColor = "#ffffff"; 
        invInput.style.borderColor = "#ced4da"; 
        invInput.value = "Generating..."; // Visual feedback
        
        // Fetch real ID with cache-busting
        fetch('api/get_next_invoice.php?_=' + Date.now())
        .then(r => {
            if(!r.ok) throw new Error("HTTP " + r.status);
            return r.text(); // Get text first to debug JSON parsing issues
        })
        .then(text => {
            try {
                const d = JSON.parse(text);
                if(d.next_id && d.next_id.length > 5) {
                     invInput.value = d.next_id;
                } else {
                     invInput.value = "INV-Error";
                     console.error("API invalid data:", d);
                }
            } catch(e) {
                console.error("JSON Parse Error:", e, "Response:", text);
                invInput.value = "Init-Err"; // Show user something went wrong
                // Optional: alert("Server Error: " + text.substring(0, 50));
            }
        })
        .catch(e => {
            console.warn("API Init Error:", e);
            invInput.value = "Net-Err";
        });
    }
  }
  
  // Search Invoice logic
  function searchInvoiceById(id) {
     if(!id) return;
     id = id.trim().toUpperCase();
     
     const index = allInvoices.findIndex(inv => String(inv.id).toUpperCase() === id);
     if(index >= 0) {
         currentInvIndex = index;
         loadInvoice(index);
         
         if ($('#invoiceListModal').hasClass('show')) {
             $('#invoiceListModal').modal('hide');
             $('#invoiceListModal').one('hidden.bs.modal', function(){
                 if(currentInvIndex !== -1) $('#unlockModal').modal('show');
             });
         } else {
             $('#unlockModal').modal('show');
         }
     } else {
         alert("Invoice not found!");
     }
  }

  // Navigation Logic
  function prevInvoice() {
      if (allInvoices.length === 0) {
          alert("No invoice history found.");
          return;
      }
      
      if (currentInvIndex === -1) {
          currentInvIndex = 0; // Go to most recent
      } else if (currentInvIndex < allInvoices.length - 1) {
          currentInvIndex++; // Go to older
      } else {
          alert("This is the oldest invoice.");
          return;
      }
      loadInvoice(currentInvIndex);
  }

  function nextInvoice() {
      if (allInvoices.length === 0) return;
      
      if (currentInvIndex === -1) {
          return; // No "next" from a blank bill
      }
      
      if (currentInvIndex > 0) {
          currentInvIndex--; // Go to newer
          loadInvoice(currentInvIndex);
      } else {
          setStandbyMode(); // Go back to Standby (Locked)
      }
  }

  function loadInvoice(index) {
      const inv = allInvoices[index];
      if (!inv) return;
      
      // Values
      document.getElementById('invoiceId').value = inv.id;
      document.getElementById('invoiceId').style.backgroundColor = "#ffeb3b"; 
      
      // Patient
      let ptId = inv.patient_id; 
      let ptName = inv.patient_name || 'Walk-in Customer';
      if(ptId === 'Walk-in') ptId = "0";
      
      selectCustomer(ptId, ptName);

      // Cart
      discountAmt = parseFloat(inv.discount || 0);
      originalTotal = parseFloat(inv.total_amount || 0); 

      // Using original item.id (likely string) to allow loose equality matching
      if(Array.isArray(inv.items)) {
          cart = inv.items.map(item => ({
              id: item.id || item.product_id, // Fallback
              name: item.med_name || item.product_name || 'Unknown Item',
              price: parseFloat(item.sale_price || 0),
              qty: parseInt(item.qty || 1)
          }));
      } else {
          cart = [];
          console.warn("Invoice loaded with no items array:", inv);
      }
      
      // Lock by default when viewing old invoice
      setLock(true);
      
      // Show "New" button since we are browsing history
      const btnNew = document.getElementById('btnNew');
      if (btnNew) btnNew.style.display = 'inline-block';
  }

  // Lock System
  function setLock(locked) {
      isLocked = locked;

      const payBtns = document.getElementById('paymentBtns');
      const retBtns = document.getElementById('returnBtns');
      const modifyBtn = document.getElementById('modifyBtn');
      const customerSelect = document.getElementById('posCustomerSearch');
      
      // Disable customer select if locked
      if (customerSelect) customerSelect.disabled = locked;
      $('#posCustomerSearch').prop('disabled', locked);

      if(currentInvIndex === -1) {
          // New Entry Mode
          if (payBtns) payBtns.style.display = 'block';
          if (retBtns) retBtns.style.display = 'none'; 
          if (modifyBtn) modifyBtn.style.display = 'none';
          isLocked = false; 
          enableEntry();
      } else {
          // Viewing History
          if (payBtns) payBtns.style.display = 'none';
          if (retBtns) retBtns.style.display = 'block';
          
          if(locked) {
              // Locked View
              if (modifyBtn) modifyBtn.style.display = 'block'; 
              disableEntry();
          } else {
              // Unlocked View
              if (modifyBtn) modifyBtn.style.display = 'none';
              enableEntry();
          }
      }
      
      renderCart(); 
  }

  function verifyUnlock() {
      const pwd = document.getElementById('unlockPassword').value;
      if(!pwd) return;
      
      fetch('api/validate_password.php', {
          method:'POST',
          headers:{'Content-Type':'application/json'},
          body:JSON.stringify({password: pwd})
      })
      .then(r=>r.json())
      .then(d=>{
          if(d.success) {
              setLock(false);
              // Force hide
              $('#unlockModal').modal('hide');
              const m = document.getElementById('unlockModal');
              if(m) {
                  m.classList.remove('show');
                  m.style.display = 'none';
                  document.querySelector('.modal-backdrop')?.remove(); // Kill backdrop if stuck
                  document.body.classList.remove('modal-open');
              }
              document.getElementById('unlockPassword').value = '';
              document.getElementById('unlockMsg').textContent = '';
          } else {
              document.getElementById('unlockMsg').textContent = d.message;
          }
      })
      .catch(e => {
         console.error("Unlock Error:", e);
         alert("Error unlocking system.");
      });
  }

  // Operation / Kit Logic
  let currentMode = 'med';
  function setProductMode(m) {
      currentMode = m;
      runProductSearch();
  }

  function createNewKit() {
      const name = document.getElementById('kitName').value;
      const qty = parseFloat(document.getElementById('kitQty').value || 1);
      
      if(!name) {
          alert("Please enter a Kit Name.");
          return;
      }
      
      // Save New Kit Logic - Always Save
      fetch('api/save_new_kit.php', {
          method: 'POST',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify({ name, price: 0, stock: qty })
      })
      .then(r=>r.json())
      .then(d => {
          if(d.success) {
              alert('New Kit created successfully!');
              location.reload(); 
          } else {
              alert('Error saving kit: ' + d.message);
          }
      });

      // Reset and Close
      document.getElementById('addKitForm').reset();
      $('#operationModal').modal('hide');
  }

  // Pending Action state
  let pendingMethod = '';

  // Submit Payment / Return
  function submitPayment(method){
    if (currentInvIndex !== -1 && isLocked) {
        alert("Please unlock this invoice to modify it.");
        return;
    }
    
    // UPDATE button logic
    if(method === 'UPDATE') {
        // If in NEW ENTRY mode, open Search Modal
        if(currentInvIndex === -1 && cart.length === 0) {
            renderInvoiceList();
            $('#invoiceListModal').modal('show');
            return;
        }
        
        // If in NEW ENTRY mode but cart has items... user probably confused.
        if(currentInvIndex === -1) {
             renderInvoiceList();
             $('#invoiceListModal').modal('show');
             return;
        }

        const docIdVal = document.getElementById('invoiceId').value;
        const totals = calcTotals();
        document.getElementById('retInvoiceTitle').textContent = docIdVal;
        document.getElementById('retOriginalTotal').textContent = 'Rs ' + originalTotal.toFixed(2);
        document.getElementById('retNewTotal').textContent = 'Rs ' + totals.grand.toFixed(2);
        
        const diff = originalTotal - totals.grand;
        
        // --- Calculate Item Diffs ---
        const originalItems = allInvoices[currentInvIndex].items || [];
        const diffList = document.getElementById('retDiffList');
        const summaryDiv = document.getElementById('retUpdateSummary');
        diffList.innerHTML = '';
        let hasChanges = false;

        // 1. Check for Returns / Reductions
        originalItems.forEach(orig => {
            const current = cart.find(c => c.id == orig.id);
            if(!current) {
                diffList.innerHTML += `<div class="text-danger">❌ <b>Returned:</b> ${orig.med_name} (Full)</div>`;
                hasChanges = true;
            } else if(current.qty < orig.qty) {
                diffList.innerHTML += `<div class="text-warning">📉 <b>Qty Reduced:</b> ${orig.med_name} (${orig.qty} → ${current.qty})</div>`;
                hasChanges = true;
            } else if(current.qty > orig.qty) {
                diffList.innerHTML += `<div class="text-success">📈 <b>Qty Increased:</b> ${orig.med_name} (${orig.qty} → ${current.qty})</div>`;
                hasChanges = true;
            }
        });

        // 2. Check for newly added items
        cart.forEach(curr => {
            const orig = originalItems.find(o => o.id == curr.id);
            if(!orig) {
                diffList.innerHTML += `<div class="text-primary">➕ <b>Added:</b> ${curr.name} (Qty: ${curr.qty})</div>`;
                hasChanges = true;
            }
        });

        summaryDiv.style.display = hasChanges ? 'block' : 'none';
        // ----------------------------

        // Exact match
        if (Math.abs(diff) < 0.01) {
             document.getElementById('retLabel').textContent = "No Payment Required:";
             document.getElementById('retLabel').className = "h6 mb-0 text-muted";
             document.getElementById('retDiff').textContent = 'Rs 0.00';
             document.getElementById('retDiff').className = "h4 font-weight-bold text-muted mb-0";
        } 
        // Refund case (Original > New)
        else if(diff > 0) {
            document.getElementById('retLabel').textContent = "Refund Customer:";
            document.getElementById('retLabel').className = "h6 mb-0 text-danger";
            document.getElementById('retDiff').textContent = 'Rs ' + diff.toFixed(2);
            document.getElementById('retDiff').className = "h4 font-weight-bold text-danger mb-0";
        } 
        // Pay More case (Original < New)
        else {
            document.getElementById('retLabel').textContent = "Customer Pays:";
            document.getElementById('retLabel').className = "h6 mb-0 text-success";
            document.getElementById('retDiff').textContent = 'Rs ' + Math.abs(diff).toFixed(2);
            document.getElementById('retDiff').className = "h4 font-weight-bold text-success mb-0";
        }
        
        pendingMethod = method;
        $('#returnModal').modal('show');
        return;
    }
    
    processPayment(method);
  }
  
  // Confirmed Return
  document.getElementById('btnConfirmReturn').addEventListener('click', () => {
      $('#returnModal').modal('hide');
      processPayment(pendingMethod);
  });

  function processPayment(method) {
    const totals = calcTotals();
    if (cart.length === 0) { alert('Cart is empty'); return; }
    
    // Validate Patient
    const patientId = $('#posCustomerSelect').val() || '0';
    const patientName = $('#posCustomerSearch').val() || 'Walk-in Customer';

    const payload = {
        id: document.getElementById('invoiceId').value,
        patient_id: patientId === '0' ? 'Walk-in' : patientId,
        patient_name: patientName.trim() === '' ? 'Walk-in Customer' : patientName,
        doctor: 'Walk-in', 
        items: cart.map(c => ({
            id: c.id,
            med_name: c.name, 
            qty: c.qty,
            sale_price: c.price
        })),
        total: totals.grand,
        discount: totals.discount
    };

    fetch('api/save_invoice_api.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(payload)
    })
    .then(res => res.text()) // Get text first
    .then(text => {
        try {
            const res = JSON.parse(text);
            if(res.success) {
                // Return to Standby immediately
                setStandbyMode();
                
                // Auto-Print: Always Skip Modal per User Request
                // We use the configured format (default A4)
                $('#printInvoiceId').val(payload.id);
                console.log("Auto-printing invoice...");
                
                // Use default format (thermal/a4)
                printBill(DEF_INV_FORMAT); 
                
                // Reload for next bill
                setTimeout(() => { location.reload(); }, 2000);
            } else {
                alert('Error saving invoice: ' + res.message);
                console.error("Save Error:", res);
            }
        } catch(e) {
            console.error("Save JSON Error:", e, text);
            alert("Critical Server Error:\n" + text.substring(0, 300));
        }
    })
    .catch(err => alert('Network error: ' + err));
  }

  function printBill(type) {
      const invId = $('#printInvoiceId').val();
      if(!invId) return;
      
      const url = `print_invoice.php?id=${invId}&type=${type}`;
      // Open in new window
      window.open(url, '_blank', 'width=900,height=600');
  }

  function closePrintModal() {
      location.reload();
  }

  
  // Invoice List Modal Helpers
  function renderInvoiceList() {
      const tbody = document.getElementById('invoiceListBody');
      tbody.innerHTML = '';
      allInvoices.forEach(inv => {
          // Summarize items
          const itemsSummary = (inv.items || []).map(i => i.med_name).join(', ');
          const shortSummary = itemsSummary.length > 50 ? itemsSummary.substring(0, 50) + '...' : itemsSummary;
          
          const row = `<tr>
            <td class="font-weight-bold">${inv.id}</td>
            <td>${inv.patient_name}<br><small class="text-muted">${shortSummary}</small></td>
            <td>${inv.created_at || '-'}</td>
            <td>Rs ${parseFloat(inv.total_amount).toFixed(2)}</td>
            <td><button class="btn btn-sm btn-primary" onclick="searchInvoiceById('${inv.id}')">Select</button></td>
          </tr>`;
          tbody.innerHTML += row;
      });
  }
  
  function filterInvoices() {
      const q = document.getElementById('invoiceSearchInput').value.toLowerCase();
      const rows = document.querySelectorAll('#invoiceListBody tr');
      rows.forEach(row => {
          const txt = row.innerText.toLowerCase();
          row.style.display = txt.includes(q) ? '' : 'none';
      });
  }

  // Toggle Logic (Event Listener)
  // Toggle Logic (Event Listener)
  $('input[name="productMode"]').on('change', function() {
      activePosMode = $(this).val();
      sessionStorage.setItem('pos_mode', activePosMode); // Save state
      $('#productSearch').val(''); 
      runProductSearch();
  });
  
  // Search Type Auto-Focus
  $('input[name="searchType"]').on('change', function() {
      $('#productSearch').focus();
      runProductSearch();
  });
  
  // Backup manual trigger
  function setProductMode(mode, keepInput = false) {
      activePosMode = mode;
      if(!keepInput) $('#productSearch').val('');
      
      // Update radio manual check in case label click didn't propagate change
      $('input[name="productMode"][value="'+mode+'"]').prop('checked', true);
      $('input[name="productMode"]').not('[value="'+mode+'"]').prop('checked', false);
      
      // Visuals
      if(mode === 'kit') {
          $('#modeKit').parent().addClass('active');
          $('#modeMed').parent().removeClass('active');
      } else {
          $('#modeMed').parent().addClass('active');
          $('#modeKit').parent().removeClass('active');
      }
      
      runProductSearch();
  }


  // Search Execution
  function runProductSearch() {
    const q = ($('#productSearch').val() || '').toLowerCase().trim();
    const type = $('input[name="searchType"]:checked').val();
    
    // Ensure we get the latest mode from DOM if variable is not synced
    const checkedVal = $('input[name="productMode"]:checked').val();
    if(checkedVal) activePosMode = checkedVal;
    
    const mode = activePosMode;
    
    // Filter by Mode first
    let candidates = allProducts.filter(p => {
        // Loose comparison for is_kit (1 vs '1') and handle nulls
        // Also assuming empty/null is not a kit
        const isKit = (p.is_kit == 1 || p.is_kit === '1'); 
        return mode === 'kit' ? isKit : !isKit;
    });

    // If empty query, show defaults from the filtered list (first 50)
    if(!q) {
        renderProductTable(candidates.slice(0, 50));
        return;
    }

    const filtered = candidates.filter(p => {
        if (type === 'name') {
            return p.med_name && p.med_name.toLowerCase().includes(q);
        } else if (type === 'code') {
            return (p.id && String(p.id).toLowerCase().includes(q)) || 
                   (p.med_code && String(p.med_code).toLowerCase().includes(q));
        } else if (type === 'barcode') {
            return p.barcode && String(p.barcode).toLowerCase().includes(q);
        }
        return false;
    });
    
    // Auto-Switch Logic: If no results in current mode, check global
    if (filtered.length === 0 && q !== '') {
        const globalMatch = allProducts.find(p => {
             if (type === 'name') return p.med_name && p.med_name.toLowerCase().includes(q);
             if (type === 'code') return (p.id && String(p.id).toLowerCase().includes(q)) || (p.med_code && String(p.med_code).toLowerCase().includes(q));
             if (type === 'barcode') return p.barcode && String(p.barcode).toLowerCase().includes(q);
             return false;
        });
        
        if (globalMatch) {
            const matchIsKit = (globalMatch.is_kit == 1 || globalMatch.is_kit === '1');
            const newMode = matchIsKit ? 'kit' : 'med';
            
            if (newMode !== activePosMode) {
                // Switch mode and keep input to show result immediately
                setProductMode(newMode, true);
                return; 
            }
        }
    }
    
    renderProductTable(filtered);
  }

  function renderProductTable(productsList) {
    const container = $('#productTableBody');
    container.empty();
    selectedProductIndex = -1; // Reset selection on re-render
    
    // Debug render count
    // alert("Rendering " + productsList.length + " items");
    
    if(productsList.length === 0) {
        container.append('<tr><td colspan="3" class="text-center text-muted p-3">No products found</td></tr>');
        return;
    }
    
    // Limit to 50 results for performance
    productsList.slice(0,50).forEach(p => {
        try {
            const tr = document.createElement('tr');
            tr.style.cursor = 'pointer';
            
            // Attach click handler directly - no escaping needed!
            tr.onclick = function() {
                 if(p.is_kit == 1) addKitToCartExploded(p.id);
                 else addToCart(p.id, p.med_name, p.sale_price);
            };

            const tdCode = document.createElement('td');
            tdCode.innerHTML = `<b class="text-primary">${p.id}</b>`;
            
            const tdName = document.createElement('td');
            tdName.textContent = p.med_name; // Safe
            
            const tdPrice = document.createElement('td');
            // Price badge
            const badge = document.createElement('span');
            badge.className = "badge badge-primary";
            badge.textContent = `Rs ${Number(p.sale_price).toFixed(2)}`;
            tdPrice.appendChild(badge);

            // Edit Kit Button
            if(p.is_kit == 1) {
                const btn = document.createElement('button');
                btn.className = "btn btn-sm btn-outline-info ml-2 py-0 px-1";
                btn.textContent = "📝";
                btn.title = "Edit Content";
                btn.onclick = function(e) {
                    e.stopPropagation();
                    openKitManager(p.id, p.med_name);
                };
                tdPrice.appendChild(btn);
            }

            tr.appendChild(tdCode);
            tr.appendChild(tdName);
            tr.appendChild(tdPrice);
            
            // Append DOM element to jQuery container
            container.append(tr);
        } catch(err) {
            console.error("Row render error", err, p);
        }
    });
  }

  // Live Search (Debounced)
  let searchTimeout = null;
  $('#productSearch').on('input', () => {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(runProductSearch, 200);
  });

  $('#btnSearch').on('click', runProductSearch);

  // Enter key on search
  // Enter key on search
  // Enter key on search
  $('#productSearch').on('keydown', function(e){
      if(e.key === 'Enter') {
          // If a row is selected (handled by above listener), don't re-run search
          if(selectedProductIndex !== -1) return;
          
          // Check for Close Shortcut (000)
          const val = $(this).val().trim();
          if(val === '000') {
              e.preventDefault();
              $(this).val(''); // Clear input
              if(cart.length > 0) {
                  submitPayment('CASH');
              } else {
                  alert("Cart is empty!");
              }
              return;
          }
          
          clearTimeout(searchTimeout);
          runProductSearch();
      }
  });
  
  // Clean password field on modal hidden
  $('#unlockModal').on('hidden.bs.modal', function () {
      document.getElementById('unlockPassword').value = '';
      document.getElementById('unlockMsg').textContent = '';
      document.getElementById('unlockMsg').textContent = '';
  });

  // Kit Manager Logic
  let activeKitId = 0;
  let kitChangesMade = false;
  let kitUnlocked = false;
  
  $('#kitManagerModal').on('hidden.bs.modal', function () {
      if(kitChangesMade) location.reload();
  });
  
  function openKitManager(id, name) {
      activeKitId = id;
      kitChangesMade = false;
      document.getElementById('kmTitle').textContent = name;
      
      // Lock by default
      setKitLock(true);
      
      $('#kitManagerModal').modal('show');
      loadKitItems();
      
      // Show default list immediately (first 50 medicines)
      const res = document.getElementById('kmSearchResults');
      res.innerHTML = '';
      const defaults = allProducts.filter(p => p.is_kit != 1).slice(0, 50);
      defaults.forEach(p => {
          res.innerHTML += `
             <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-2" onclick="addToKit(${p.id})">
                <span class="small">${escapeHtml(p.med_name)}</span>
                <span class="badge badge-light">+</span>
             </div>
          `;
      });
  }

  function loadKitItems() {
      fetch('api/get_kit_items.php?kit_id=' + activeKitId)
      .then(r => r.json())
      .then(items => {
          const c = document.getElementById('kmContents');
          c.innerHTML = '';
          if(items.length === 0) {
              c.innerHTML = '<div class="p-2 text-muted text-center small">No items in this kit yet.</div>';
              return;
          }
          items.forEach(i => {
              c.innerHTML += `
                <div class="list-group-item d-flex justify-content-between align-items-center p-2">
                    <div>
                        <span class="font-weight-bold">${escapeHtml(i.med_name)}</span>
                        <div class="small text-muted">x${i.qty}</div>
                    </div>
                    ${ kitUnlocked ? `<button class="btn btn-sm btn-outline-danger" onclick="removeFromKit(${i.detail_id})">&times;</button>` : '' }
                </div>
              `;
          });
      });
  }

  // Search logic for Kit Manager
  $('#kmSearch').on('input', function() {
      const q = $(this).val().toLowerCase();
      const res = document.getElementById('kmSearchResults');
      res.innerHTML = '';
      if(!q) return;

      const matches = allProducts.filter(p => !p.is_kit && p.med_name.toLowerCase().includes(q)).slice(0, 20);
      matches.forEach(p => {
          res.innerHTML += `
             <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-2" onclick="addToKit(${p.id})">
                <span class="small">${escapeHtml(p.med_name)}</span>
                <span class="badge badge-light">+</span>
             </div>
          `;
      });
  });

  function addToKit(prodId) {
      fetch('api/add_kit_item.php', {
          method:'POST',
          headers:{'Content-Type':'application/json'},
          body:JSON.stringify({kit_id: activeKitId, product_id: prodId, qty: 1})
      })
      .then(r=>r.json())
      .then(d=>{
          if(d.success) {
               loadKitItems();
               kitChangesMade = true;
          }
          else alert(d.message);
      });
  }

  function removeFromKit(detailId) {
      if(!confirm('Remove item?')) return;
      fetch('api/remove_kit_item.php', {
          method:'POST',
          headers:{'Content-Type':'application/json'},
          body:JSON.stringify({detail_id: detailId})
      })
      .then(r=>r.json())
      .then(d=>{
          if(d.success) {
              loadKitItems();
              kitChangesMade = true;
          }
      });
  }

  function addKitToCartExploded(kitId) {
      fetch('api/get_kit_items.php?kit_id=' + kitId)
      .then(r => r.json())
      .then(items => {
          if(items.length === 0) {
              alert('This kit is empty! Add items using the 📝 button first.');
              return;
          }
          let addedCount = 0;
          items.forEach(i => {
             // Add each item individually
             // We use the item's own price and name
             // i.product_id is the real ID of the medicine
             // i.product_id is the real ID of the medicine
             addToCart(i.product_id, i.med_name, i.sale_price, 1);
             // If quantity in kit is > 1, we might need to add multiple times or update qty
             // CURRENT addToCart just increments by 1. 
             // Improved: updateQty logic or loop? 
             // Simpler: Just loop based on qty
             for(let x=1; x < i.qty; x++) {
                 addToCart(i.product_id, i.med_name, i.sale_price, 1);
             }
             addedCount++;
          });
          // Visual feedback
          // alert(`Added ${addedCount} items from kit to cart.`);
      });
  }

  function setKitLock(locked) {
      kitUnlocked = !locked;
      const editSec = document.getElementById('kmEditSection');
      const badge = document.getElementById('kmLockedBadge');
      const btn = document.getElementById('btnUnlockKit');
      
      if(locked) {
          if(editSec) editSec.style.display = 'none';
          if(badge) badge.style.display = 'inline-block';
          if(btn) btn.style.display = 'inline-block';
      } else {
          if(editSec) {
              editSec.style.display = 'block';
              editSec.style.opacity = '1';
              editSec.style.pointerEvents = 'auto';
          }
          if(badge) badge.style.display = 'none';
          if(btn) btn.style.display = 'none';
      }
      // Re-render items to show/hide delete buttons
      loadKitItems(); 
  }

  function verifyKitUnlock() {
      const pwd = document.getElementById('unlockKitPassword').value;
      if(!pwd) return;
      
      fetch('api/validate_password.php', {
          method:'POST',
          headers:{'Content-Type':'application/json'},
          body:JSON.stringify({password: pwd})
      })
      .then(r=>r.json())
      .then(d=>{
          if(d.success) {
              setKitLock(false);
              $('#unlockKitModal').modal('hide');
              document.getElementById('unlockKitPassword').value = '';
              document.getElementById('unlockKitMsg').textContent = '';
          } else {
              document.getElementById('unlockKitMsg').textContent = d.message;
          }
      });
  }

  // --- STANDBY / ENTRY MODE LOGIC ---
  function setStandbyMode() {
      currentInvIndex = -1; // Reset navigation
      setLock(false);       // Reset lock state (though disableEntry overrides inputs)
      disableEntry();
      
      // Clear Invoice ID to show it's Waiting
      const invInput = document.getElementById('invoiceId');
      if(invInput) {
          invInput.value = "---";
          invInput.style.backgroundColor = "#e9ecef";
      }
      cart = [];
      renderCart();
      $('#subtotal').text('0.00');
      $('#discount').text('0.00');
      $('#grandTotal').text('0.00');
      $('#headerStockDisplay').text('Stock: 0');
  }

  function disableEntry() {
      $('#posCustomerSearch').prop('disabled', true);
      $('#productSearch').prop('disabled', true);
      $('#btnSearch').prop('disabled', true);
      $('.form-control-sm').prop('disabled', true); // Disable cart inputs
      // Helper text
      $('#productSearch').attr('placeholder', 'Press 1:ENTER to Start...');
  }

  function enableEntry() {
      $('#posCustomerSearch').prop('disabled', false);
      $('#productSearch').prop('disabled', false);
      $('#btnSearch').prop('disabled', false);
      $('.form-control-sm').prop('disabled', false);
      $('#productSearch').attr('placeholder', 'Search Items...');
      // Focus Customer first? Or Item? User said "enable invoice typing".
      // Usually customer is checked first, but often default is Walk-in.
      // Let's focus Customer just in case, then they can tab to Product.
      setTimeout(() => $('#posCustomerSearch').focus(), 100);
  }

  // --- GLOBAL SHORTCUTS ---
  // --- GLOBAL SHORTCUTS ---
  // --- GLOBAL SHORTCUTS ---
  document.addEventListener('keydown', function(e) {
      console.log("Key:", e.key, "Target:", e.target.tagName, "Alt:", e.altKey);
      
      const isInput = (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA');
      
      // Allow F12 always
      if(e.key === 'F12') { 
          e.preventDefault(); 
          console.log("F12: Paying Cash");
          submitPayment('CASH'); 
          return;
      }

      // If in input, block single keys 1-9 to allow typing, UNLESS Alt is pressed
      if (isInput && !e.altKey && !e.ctrlKey) {
          return;
      }
      
      // If Alt is pressed, or not in input, process commands
      // Map keys: 1,2,4,5,6,7,0
      // Note: If user types '1' with Alt, it triggers command.
      
      switch(e.key) {
          case '4': e.preventDefault(); prevInvoice(); break;
          case '5': e.preventDefault(); nextInvoice(); break;
          case '2': e.preventDefault(); handlePrintShortcut(); break;
          case '1': e.preventDefault(); newEntry(); break;
          case '6': e.preventDefault(); $('#invoiceListModal').modal('show'); break;
          case '7': e.preventDefault(); $('#unlockModal').modal('show'); break;
          case '0': e.preventDefault(); location.href='../pharmacy/index.php'; break;
      }
  });

  function handlePrintShortcut() {
      // If viewing history (locked/saved), just print.
      if(currentInvIndex !== -1 && isLocked) {
          const id = $('#invoiceId').val();
          $('#printInvoiceId').val(id);
          printBill(DEF_INV_FORMAT);
      } else {
          // If new bill, save and print (Cash default)
          submitPayment('CASH');
      }
  }

  // --- KEYBOARD NAVIGATION FOR SEARCH ---
  let selectedProductIndex = -1;

  $('#productSearch').on('keydown', function(e) {
      const rows = $('#productTableBody tr');

      if (e.key === 'ArrowDown') {
          if (rows.length === 0) return;
          e.preventDefault();
          selectedProductIndex++;
          if (selectedProductIndex >= rows.length) selectedProductIndex = 0;
          highlightRow(rows);
      } else if (e.key === 'ArrowUp') {
          if (rows.length === 0) return;
          e.preventDefault();
          selectedProductIndex--;
          if (selectedProductIndex < 0) selectedProductIndex = rows.length - 1;
          highlightRow(rows);
      } else if (e.key === 'Enter') {
          if (selectedProductIndex >= 0 && selectedProductIndex < rows.length) {
             e.preventDefault();
             clearTimeout(searchTimeout);
             $(rows[selectedProductIndex]).trigger('click');
             // Reset
             selectedProductIndex = -1;
             $('#productSearch').val(''); 
          }
      }
  });

  function highlightRow(rows) {
      rows.removeClass('table-active');
      if (selectedProductIndex >= 0 && selectedProductIndex < rows.length) {
          const row = $(rows[selectedProductIndex]);
          row.addClass('table-active');
          // Scroll into view if needed
          row[0].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
  }
</script>
</body>
</html>
