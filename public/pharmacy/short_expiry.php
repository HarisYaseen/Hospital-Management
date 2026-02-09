<?php
// Mock Session
session_start();
require_once 'auth.php';
require_login();
require_once 'includes/products_db.php';

// Date Helpers
$today = date('Y-m-d');
$from_date = isset($_GET['from']) ? $_GET['from'] : date('Y-m-d');
$to_date   = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d', strtotime('+1 month'));

// 1. Find Already Expired Products
$expired_products = [];
foreach($products as $p) {
    if($p['expiry'] < $today) {
        $expired_products[] = $p;
    }
}

// 2. Find Products in User Selected Range
$range_products = [];
if(isset($_GET['from']) && isset($_GET['to'])) {
    foreach($products as $p) {
        // Only include if NOT already expired (optional, but cleaner to separate)
        // User asked: "if we select date range shows me that products that is expire in spefice that range"
        // So strict range check irrespective of today is usually best for "Reports"
        if($p['expiry'] >= $from_date && $p['expiry'] <= $to_date) {
            $range_products[] = $p;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Short Expiry & Damage</title>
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

        /* Content Container */
        .content-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        /* Sections */
        .section-box {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border: 1px solid #eee;
            overflow: hidden;
        }
        .section-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .section-title { font-size: 1.1rem; font-weight: bold; color: #333; display: flex; align-items: center; gap: 10px; }
        .danger-text { color: #c0392b; }
        .warning-text { color: #f39c12; }
        
        /* Filter Bar inside section */
        .filter-sct {
            background: #f9f9f9;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .date-input {
            display: flex;
            align-items: center;
            gap: 5px;
            background: #fff;
            padding: 5px 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .date-input input { border: none; outline: none; color: #555; }
        .btn-filter {
            background: #3498db;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }

        /* Tables */
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 12px 15px; text-align: left; font-size: 0.9rem; color: #555; border-bottom: 2px solid #eee; }
        td { padding: 10px 15px; border-bottom: 1px solid #f1f1f1; font-size: 0.9rem; color: #333; }
        tr:hover { background: #fbfbfb; }

        .tag-expired {
            background: #ffebee;
            color: #c62828;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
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
    <style>
        /* ... existing styles ... */
        @media print {
            .page-header, .filter-sct, .btn-back, .btn-filter { display: none !important; }
            .content-scroll { overflow: visible !important; height: auto !important; }
            .section-box { box-shadow: none; border: 1px solid #ddd; page-break-inside: avoid; }
            body { display: block !important; background: white !important; }
        }
    </style>
</head>
<body>
    <?php include '../includes/print_header.php'; ?>

    <div class="page-header">
        <div class="page-title"><i class="fas fa-calendar-times"></i> Short Expiry & Damage</div>
        <a href="index.php" class="btn-back"><i class="fas fa-sign-out-alt"></i> Back</a>
    </div>

    <div class="content-scroll">
        
        <!-- SECTION 1: ALREADY EXPIRED -->
        <div class="section-box" style="border-top: 4px solid #c0392b;">
            <div class="section-header" style="background: #fff5f5;">
                <div class="section-title danger-text">
                    <i class="fas fa-exclamation-triangle"></i> Out of Date Stocks (Expired)
                </div>
                <div style="font-size: 0.9rem; color: #c0392b; font-weight: bold;">
                    <button class="btn-filter" onclick="window.print()" style="background:#c0392b; margin-right:15px; font-size:0.8rem;"><i class="fas fa-print"></i> Print List</button>
                    Total Items: <?= count($expired_products) ?>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Product Name</th>
                        <th>Batch</th>
                        <th>Expiry Date</th>
                        <th>Stock Qty</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($expired_products)): ?>
                        <tr><td colspan="6" style="text-align:center; padding:20px; color:#999;">No expired products found. Good job!</td></tr>
                    <?php else: ?>
                        <?php foreach($expired_products as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= $p['med_name'] ?></td>
                            <td><?= isset($p['batch']) ? $p['batch'] : '-' ?></td>
                            <td style="color:#c0392b; font-weight:bold;"><?= $p['expiry'] ?></td>
                            <td><?= $p['stock'] ?></td>
                            <td><span class="tag-expired">Expired</span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- SECTION 2: DATE RANGE FILTER -->
        <div class="section-box" style="border-top: 4px solid #f39c12;">
            <div class="section-header">
                <div class="section-title warning-text">
                    <i class="fas fa-search"></i> Check Expiry by Date Range
                </div>
            </div>
            
            <form method="GET" class="filter-sct">
                <div class="date-input">
                    <span>From:</span>
                    <input type="date" name="from" value="<?= $from_date ?>">
                </div>
                <div class="date-input">
                    <span>To:</span>
                    <input type="date" name="to" value="<?= $to_date ?>">
                </div>
                <button type="submit" class="btn-filter">Check Range</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Product Name</th>
                        <th>Batch</th>
                        <th>Expiry Date</th>
                        <th>Stock Qty</th>
                        <th>Days Remaining</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($range_products)): ?>
                        <tr><td colspan="6" style="text-align:center; padding:20px; color:#999;">No products expiring in this range.</td></tr>
                    <?php else: ?>
                        <?php foreach($range_products as $p): 
                            $expTs = strtotime($p['expiry']);
                            $nowTs = time();
                            $days = ceil(($expTs - $nowTs) / 86400);
                            $daysColor = $days < 0 ? 'red' : ($days < 30 ? 'orange' : 'green');
                            $daysText = $days < 0 ? abs($days).' days ago' : $days.' days';
                        ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= $p['med_name'] ?></td>
                            <td><?= isset($p['batch']) ? $p['batch'] : '-' ?></td>
                            <td><?= $p['expiry'] ?></td>
                            <td><?= $p['stock'] ?></td>
                            <td style="color:<?= $daysColor ?>; font-weight:bold;"><?= $daysText ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
