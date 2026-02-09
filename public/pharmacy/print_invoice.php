<?php
require_once 'config/db.php';

// Check ID
if (!isset($_GET['id'])) die("Invoice ID missing");
$inv_id = $conn->real_escape_string($_GET['id']);

// Fetch Global Settings for Default Format
// Fetch Global Settings for Default Format
$s_query = $conn->query("SELECT invoice_format FROM settings LIMIT 1");
$global_fmt = 'a4';
if($s_query && $s_query->num_rows > 0) {
    $row = $s_query->fetch_assoc();
    $global_fmt = $row['invoice_format'] ?? 'a4';
}

$type = $_GET['type'] ?? $global_fmt; // Use global default if not specified explicitly

// Fetch Invoice Data
// Fetch Invoice Data
$sql = "SELECT * FROM phar_invoices WHERE id = '$inv_id' LIMIT 1";
$res = $conn->query($sql);
if (!$res) die("Query Failed: " . $conn->error . " | SQL: " . $sql);
if ($res->num_rows == 0) die("Invoice not found: $inv_id");
$inv = $res->fetch_assoc();

// Fetch Items from normalized table
$items = [];
$item_sql = "SELECT * FROM phar_invoice_items WHERE invoice_id = '$inv_id'";
$i_res = $conn->query($item_sql);
if($i_res) {
    while($row = $i_res->fetch_assoc()) {
        // Map columns to match view expectation
        $items[] = [
            'med_name' => $row['product_name'],
            'qty' => $row['qty'],
            'sale_price' => $row['sale_price']
        ];
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice <?= $inv_id ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background: white; }
        
        /* Thermal Specifics */
        .thermal-body { width: 80mm; margin: 0 auto; font-family: 'Courier New', monospace; font-size: 12px; }
        .thermal-header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 5px; margin-bottom: 5px; }
        .thermal-table { width: 100%; font-size: 11px; }
        .thermal-table th { text-align: left; border-bottom: 1px solid #000; }
        .thermal-footer { text-align: center; border-top: 1px dashed #000; margin-top: 10px; padding-top: 5px; font-size: 10px; }
        
        /* A4 Specifics */
        .a4-body { width: 210mm; margin: 0 auto; padding: 20mm; font-family: Arial, sans-serif; }
        
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 0; }
        }
    </style>
</head>
<body onload="window.print()">

<!-- Print Controls -->
<div class="no-print p-3 bg-light border-bottom">
    <div class="container-fluid">
        <div class="row align-items-center justify-content-center">
            
            <!-- Format Selection -->
            <div class="col-auto">
                <label class="mr-2 font-weight-bold">Format:</label>
                <select class="form-control d-inline-block w-auto" onchange="changeFormat(this.value)">
                    <option value="thermal" <?= $type == 'thermal' ? 'selected' : '' ?>>Thermal (Receipt)</option>
                    <option value="a4" <?= $type == 'a4' ? 'selected' : '' ?>>A4 (Standard)</option>
                </select>
            </div>

            <!-- Printer Selection -->
             <div class="col-auto">
                <label class="mr-2 font-weight-bold">Printer:</label>
                <select id="printerSelect" class="form-control d-inline-block w-auto" style="min-width: 200px;">
                    <option value="">Loading printers...</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="col-auto">
                 <button id="directBtn" class="btn btn-success" onclick="itemDirectPrint()">
                    <i class="fas fa-bolt"></i> Direct Print
                </button>
                <button class="btn btn-primary ml-2" onclick="window.print()">
                    <i class="fas fa-print"></i> Browser Print
                </button>
                <button class="btn btn-secondary ml-2" onclick="window.close()">Close</button>
            </div>
        </div>
        <div class="text-center mt-2">
             <div id="printStatus" style="font-weight:bold;"></div>
        </div>
    </div>
</div>

<?php
// Retrieve default printer for this context from DB to pre-select in JS
$printerQuery = $conn->query("SELECT invoice_printer FROM settings LIMIT 1");
$defaultPrinter = '';
if($printerQuery && $printerQuery->num_rows > 0) {
    $row = $printerQuery->fetch_assoc();
    $defaultPrinter = $row['invoice_printer'] ?? '';
}
?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    loadPrinters();
});

function changeFormat(val) {
    const url = new URL(window.location.href);
    url.searchParams.set('type', val);
    window.location.href = url.toString();
}

function loadPrinters() {
    const select = document.getElementById('printerSelect');
    const defaultP = "<?= $defaultPrinter ?>";
    
    fetch('api/get_printers.php')
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            select.innerHTML = '';
            let foundDefault = false;
            
            data.printers.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p;
                opt.innerText = p;
                if (p === defaultP) {
                    opt.selected = true;
                    foundDefault = true;
                }
                select.appendChild(opt);
            });
            
            if(!foundDefault && defaultP) {
                // If default configured but not found in list (e.g. slight mismatch), add it or warn?
                // Provide option anyway
                const opt = document.createElement('option');
                opt.value = defaultP;
                opt.innerText = defaultP + " (Default)";
                opt.selected = true;
                select.prepend(opt);
            }
        } else {
            select.innerHTML = '<option value="">Error loading printers</option>';
        }
    })
    .catch(err => {
        select.innerHTML = '<option value="">Connection Failed</option>';
    });
}

function itemDirectPrint() {
    const btn = document.getElementById('directBtn');
    const status = document.getElementById('printStatus');
    const printer = document.getElementById('printerSelect').value;
    
    if(!printer) {
        alert("Please select a printer");
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Printing...';
    status.innerHTML = 'Generating and sending to ' + printer + '...';
    status.style.color = '#007bff';

    const invId = '<?= $inv_id ?>';
    const type = 'pharmacy_invoice'; // Logic type
    const layout = '<?= $type ?>'; // 'thermal' or 'a4'

    fetch('api/direct_print.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ 
            invoice_id: invId, 
            type: type, 
            layout: layout,
            printer_name: printer 
        })
    })
    .then(res => res.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-bolt"></i> Direct Print';
        if(data.success) {
            status.innerHTML = 'Success! Sent to ' + data.printer;
            status.style.color = 'green';
        } else {
            status.innerHTML = 'Error: ' + data.message;
            status.style.color = 'red';
        }
    })
    .catch(err => {
        btn.disabled = false;
        alert("Request Failed");
    });
}
</script>

<?php if ($type === 'thermal'): ?>
    
    <!-- THERMAL LAYOUT -->
    <div class="thermal-body">
        <div class="thermal-header">
            <!-- Simple Hospital Name from Settings if available, logic same as print_header but simplified -->
            <?php 
            $s_q = $conn->query("SELECT hospital_name, hospital_phone, hospital_logo FROM settings LIMIT 1");
            $s = ($s_q && $s_q->num_rows > 0) ? $s_q->fetch_assoc() : [];
            
            $hName = $s['hospital_name'] ?? 'Hospital';
            $hPhone = $s['hospital_phone'] ?? '';
            $hLogo = $s['hospital_logo'] ?? '';
            if($hLogo) $hLogo = '../../' . $hLogo; // Relative to public/pharmacy/
            ?>
            <?php if($hLogo): ?>
                <img src="<?= $hLogo ?>" style="height:40px; margin-bottom:5px;">
            <?php endif; ?>
            <h5 style="margin:0; font-weight:bold;"><?= $hName ?></h5>
            <div><?= $hPhone ?></div>
            <div style="margin-top:5px;">RECEIPT</div>
        </div>
        
        <div style="margin-bottom: 5px;">
            <div><b>Inv:</b> <?= $inv['id'] ?></div>
            <div><b>Date:</b> <?= date('d-M-Y h:i A', strtotime($inv['inv_date'])) ?></div>
            <div><b>Pt:</b> <?= $inv['patient_name'] ?></div>
        </div>

        <table class="thermal-table">
            <thead>
                <tr>
                    <th style="width:50%">Item</th>
                    <th style="width:15%">Qty</th>
                    <th style="width:35%; text-align:right;">Amt</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $i): ?>
                <tr>
                    <td><?= $i['med_name'] ?></td>
                    <td><?= $i['qty'] ?></td>
                    <td style="text-align:right;"><?= number_format($i['sale_price'] * $i['qty'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div style="border-top: 1px solid #000; margin-top: 5px; padding-top: 5px; text-align: right;">
            <?php if($inv['discount'] > 0): ?>
                <div>Sub: <?= number_format($inv['total_amount'] + $inv['discount'], 2) ?></div>
                <div>Disc: -<?= number_format($inv['discount'], 2) ?></div>
            <?php endif; ?>
            <div style="font-weight:bold; font-size:14px;">Total: <?= number_format($inv['total_amount'], 2) ?></div>
        </div>

        <div class="thermal-footer">
            Thank you for visiting!<br>
            generated by system
        </div>
    </div>

<?php else: ?>

        <!-- A4 LAYOUT -->
    <div class="a4-body">
        <!-- Re-use the Global Print Header -->
        <?php include '../includes/print_header.php'; ?>
        
        <div class="d-flex justify-content-between align-items-end mb-4 border-bottom pb-2">
            <div>
                <h4>INVOICE</h4>
                <div><b>Invoice #:</b> <?= $inv['id'] ?></div>
                <div><b>Date:</b> <?= date('d-M-Y h:i A', strtotime($inv['inv_date'])) ?></div>
            </div>
            <div class="text-right">
                <div><b>Bill To:</b></div>
                <h5 class="mb-0"><?= $inv['patient_name'] ?></h5>
            </div>
        </div>

        <table class="table table-bordered table-sm">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Description</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $count=1; foreach($items as $i): ?>
                <tr>
                    <td><?= $count++ ?></td>
                    <td><?= $i['med_name'] ?></td>
                    <td class="text-center"><?= $i['qty'] ?></td>
                    <td class="text-right"><?= number_format($i['sale_price'], 2) ?></td>
                    <td class="text-right"><?= number_format($i['sale_price'] * $i['qty'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <?php if($inv['discount'] > 0): ?>
                <tr>
                    <td colspan="4" class="text-right font-weight-bold">Subtotal</td>
                    <td class="text-right"><?= number_format($inv['total_amount'] + $inv['discount'], 2) ?></td>
                </tr>
                <tr>
                    <td colspan="4" class="text-right font-weight-bold text-danger">Discount</td>
                    <td class="text-right text-danger">-<?= number_format($inv['discount'], 2) ?></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td colspan="4" class="text-right font-weight-bold" style="font-size: 1.2rem;">Grand Total</td>
                    <td class="text-right font-weight-bold" style="font-size: 1.2rem;"><?= number_format($inv['total_amount'], 2) ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="mt-5 row">
            <div class="col-6 text-center">
                <div style="border-top: 1px solid #ccc; width: 60%; margin: 0 auto; padding-top: 5px;">Prepared By</div>
            </div>
            <div class="col-6 text-center">
                <div style="border-top: 1px solid #ccc; width: 60%; margin: 0 auto; padding-top: 5px;">Authorized Signature</div>
            </div>
        </div>
    </div>

<?php endif; ?>

</body>
</html>
