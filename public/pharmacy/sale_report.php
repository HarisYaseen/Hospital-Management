<?php
require_once 'auth.php';
require_login();

// Connect to Database
require_once __DIR__ . '/config/db.php';

// Date Range Logic
$from_date = isset($_GET['from']) ? $_GET['from'] : date('Y-m-01');
$to_date   = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d');

// Append time to to_date to include the whole day
$start_ts = $from_date . ' 00:00:00';
$end_ts   = $to_date . ' 23:59:59';

$sales_data = [];
$total_revenue = 0;
$total_invoices = 0;

// Fetch Invoices
$sql = "SELECT * FROM phar_invoices WHERE inv_date BETWEEN '$start_ts' AND '$end_ts' ORDER BY inv_date DESC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $amount = (float)$row['total_amount'];
        // Current DB doesn't track returns yet, so assume 0 return.
        $return = 0; 
        $balance = $amount - $return;
        
        $sales_data[] = [
            'date' => date('Y-m-d', strtotime($row['inv_date'])),
            'invoice_no' => $row['id'],
            'patient' => $row['patient_name'],
            'amount' => $amount,
            'return' => $return,
            'balance' => $balance
        ];
        
        $total_revenue += $amount;
        $total_invoices++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sale Report</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { 
            background-color: #f4f6fb; 
            margin: 0; 
            font-family: 'Roboto', sans-serif;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* Header */
        .page-header {
            background: #fff;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 50px;
            box-sizing: border-box;
        }
        .page-title {
            font-size: 1.2rem;
            color: #2c3e50;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Filter Bar */
        .filter-sct {
            background: white;
            padding: 15px 20px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .date-input {
            display: flex;
            align-items: center;
            gap: 5px;
            background: #f9f9f9;
            padding: 5px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .date-input input {
            border: none;
            background: transparent;
            font-family: inherit;
            color: #555;
            outline: none;
            cursor: pointer;
        }
        .btn-filter {
            background: #3498db;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .btn-filter:hover { background: #2980b9; }

        /* Summary Cards */
        .summary-row {
            padding: 20px;
            display: flex;
            gap: 20px;
        }
        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            flex: 1;
            /* max-width: 250px; */
            border-left: 4px solid #3498db;
        }
        .stat-label { font-size: 0.85rem; color: #7f8c8d; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-val { font-size: 1.5rem; font-weight: bold; color: #2c3e50; }
        
        .stat-card.revenue { border-color: #27ae60; }
        .stat-card.revenue .stat-val { color: #27ae60; }

        /* Report Table */
        .report-content {
            flex: 1;
            padding: 0 20px 20px 20px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .table-wrap {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            border: 1px solid #eee;
            flex: 1;
            overflow: auto;
        }

        table { width: 100%; border-collapse: collapse; }
        th { 
            background: #f8f9fa; 
            padding: 12px 15px; 
            text-align: left; 
            font-size: 0.9rem; 
            color: #555; 
            border-bottom: 2px solid #eee; 
            position: sticky;
            top: 0;
        }
        td { 
            padding: 10px 15px; 
            border-bottom: 1px solid #f1f1f1; 
            font-size: 0.9rem; 
            color: #333; 
        }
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
    </style>
</head>
<body>
    <?php include '../includes/print_header.php'; ?>
    
    <?php
    // --- FETCH GLOBAL SETTINGS FOR PHAR REPORT ---
    // Use existing connection $conn (mysqli)
    $phar_printer_def = '';
    $phar_format_def = 'a4';
    $settings_q = "SELECT pharmacy_report_printer, pharmacy_report_format FROM settings LIMIT 1";
    $settings_r = $conn->query($settings_q);
    if($settings_r && $settings_r->num_rows > 0){
        $s_row = $settings_r->fetch_assoc();
        $phar_printer_def = $s_row['pharmacy_report_printer'];
        $phar_format_def = $s_row['pharmacy_report_format'];
    }
    $current_format = $_GET['format'] ?? $phar_format_def;
    ?>
    
    <!-- Print Controls -->
    <div id="printControls" style="background: white; padding: 10px 20px; border-bottom: 1px solid #ddd; display: flex; align-items: center; gap: 15px; font-family: 'Roboto', sans-serif;">
        <div>
            <strong>Format:</strong>
            <select id="formatSelect" onchange="changeFormat()" style="padding: 5px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="a4" <?= $current_format == 'a4' ? 'selected' : '' ?>>A4 (Standard)</option>
                <option value="thermal" <?= $current_format == 'thermal' ? 'selected' : '' ?>>Thermal (Receipt)</option>
            </select>
        </div>
        <div>
            <strong>Printer:</strong>
            <select id="printerSelect" style="padding: 5px; border: 1px solid #ccc; border-radius: 4px; min-width: 200px;">
                <option value="">Loading printers...</option>
            </select>
        </div>
        <button onclick="itemDirectPrint()" style="padding: 5px 15px; background: #27ae60; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 500;">
            <i class="fas fa-print"></i> Direct Print
        </button>
         <button onclick="window.print()" style="padding: 5px 15px; background: #7f8c8d; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 500;">
            Window Print
        </button>
    </div>

    <!-- Header -->
    <div class="page-header">
        <div class="page-title"><i class="fas fa-chart-line"></i> Sales Report</div>
        <a href="index.php" class="btn-back"><i class="fas fa-sign-out-alt"></i> Back</a>
    </div>

    <script>
    const DEFAULT_PRINTER = "<?= $phar_printer_def ?>";
    
    // Load Printers
    fetch('api/get_printers.php')
    .then(res => res.json())
    .then(data => {
        const sel = document.getElementById('printerSelect');
        sel.innerHTML = '';
        if(data.success && data.printers.length > 0){
            data.printers.forEach(p => {
                 let opt = document.createElement('option');
                 opt.value = p;
                 opt.text = p;
                 if(p === DEFAULT_PRINTER) opt.selected = true;
                 sel.appendChild(opt);
            });
            
            // Auto-Print Logic
            if(DEFAULT_PRINTER && DEFAULT_PRINTER.trim() !== "") {
                setTimeout(() => {
                    itemDirectPrint();
                }, 500);
            }
        }
    });

    function changeFormat() {
        const fmt = document.getElementById('formatSelect').value;
        const url = new URL(window.location.href);
        url.searchParams.set('format', fmt);
        window.location.href = url.toString();
    }

    function itemDirectPrint() {
        const printer = document.getElementById('printerSelect').value;
        const format = document.getElementById('formatSelect').value;
        
        if(!printer) { alert("Please select a printer"); return; }
        
        const btn = event.currentTarget; 
        const originalHtml = btn.innerHTML;
        btn.innerHTML = "Printing...";
        btn.disabled = true;

        fetch('api/direct_print.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                type: 'pharmacy_report',
                printer_name: printer,
                layout: format,
                extra_params: {
                    from: "<?= $from_date ?>",
                    to: "<?= $to_date ?>"
                }
            })
        })
        .then(res => res.json())
        .then(resp => {
             if(!resp.success) alert("Error: " + resp.message);
        })
        .catch(err => alert("Network Error: " + err))
        .finally(() => {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        });
    }
    </script>

    <!-- Filter Bar -->
    <form method="GET" class="filter-sct">
        <div class="date-input">
            <span style="font-size: 0.85rem; color: #777;">From:</span>
            <input type="date" name="from" value="<?= $from_date ?>">
        </div>
        <div class="date-input">
            <span style="font-size: 0.85rem; color: #777;">To:</span>
            <input type="date" name="to" value="<?= $to_date ?>">
        </div>
        <button type="submit" class="btn-filter"><i class="fas fa-filter"></i> Apply Filter</button>
        
        <div style="margin-left:auto;">
             <button type="button" class="btn-filter" style="background:#555;" onclick="window.print()"><i class="fas fa-print"></i> Print</button>
        </div>
    </form>

    <!-- Stats -->
    <div class="summary-row">
        <div class="stat-card">
            <div class="stat-label">Total Invoices</div>
            <div class="stat-val"><?= $total_invoices ?></div>
        </div>
        <div class="stat-card revenue">
            <div class="stat-label">Total Amount (Gross)</div>
            <div class="stat-val">Rs <?= number_format($total_revenue) ?></div>
        </div>
    </div>

    <!-- Table -->
    <div class="report-content">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Invoice #</th>
                        <th>Patient Name</th>
                        <th style="text-align:right;">Amount (Rs)</th>
                        <th style="text-align:right; color:red;">Return</th>
                        <th style="text-align:right; color:green;">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($sales_data)): ?>
                        <tr><td colspan="6" style="text-align:center; padding:20px; color:#999;">No sales found in this date range.</td></tr>
                    <?php else: ?>
                        <?php foreach($sales_data as $row): ?>
                        <tr>
                            <td><?= $row['date'] ?></td>
                            <td><span style="color:#2980b9; font-weight:500;"><?= $row['invoice_no'] ?></span></td>
                            <td><?= $row['patient'] ?></td>
                            <td style="text-align:right;"><?= number_format($row['amount']) ?></td>
                            <td style="text-align:right; color:red;"><?= $row['return'] > 0 ? '-'.number_format($row['return']) : '-' ?></td>
                            <td style="text-align:right; font-weight:bold; color:green;"><?= number_format($row['balance']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
