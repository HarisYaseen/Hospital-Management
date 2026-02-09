<?php
// Mock Session
session_start();
require_once 'auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock In Hand</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { 
            background-color: #f4f6fb; 
            margin: 0;
            overflow: hidden; 
            font-family: 'Roboto', sans-serif;
            display: flex;
            flex-direction: column;
        }

        /* Reusing Header Style */
        .app-header {
            background: #fff;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 50px;
            width: 100%;
            box-sizing: border-box;
        }
        .page-title {
            font-size: 1.2rem;
            color: #2c3e50;
            font-weight: 700;
            margin: 0;
        }

        /* Controls Bar */
        .controls-bar {
            padding: 10px 20px;
            background: #fff;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .search-group {
            position: relative;
            flex: 1;
            max-width: 400px;
        }
        .search-group input {
            width: 100%;
            padding: 8px 10px 8px 35px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        .search-group i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        .filter-select {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 0.9rem;
            background: #fff;
            min-width: 150px;
        }

        /* Main Table Container */
        .table-container {
            padding: 15px 20px;
            height: calc(100vh - 160px); /* 50 header + 50 controls + 40 footer padding */
            overflow-y: auto;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        th {
            background: #2c3e50;
            color: white;
            font-weight: 500;
            padding: 10px;
            text-align: left;
            font-size: 0.9rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        td {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
            color: #333;
        }

        tr:hover { background-color: #f1f7fc; }

        .low-stock { background-color: #fff0f0; }
        .low-stock:hover { background-color: #ffe0e0; }
        .low-stock td { color: #c0392b; }

        /* Footer Summary */
        .footer-summary {
            background: #fdfdfd;
            border-top: 1px solid #ccc;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            font-size: 0.95rem;
            font-weight: bold;
            color: #2c3e50;
            position: fixed;
            bottom: 0;
            width: 100%;
            box-sizing: border-box;
        }

        .badge-count {
            background: #3498db;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-left: 5px;
        }

        .total-value-box {
            background: #dff0d8;
            color: #3c763d;
            padding: 4px 12px;
            border-radius: 4px;
            border: 1px solid #d6e9c6;
        }

        /* Buttons */
        .btn-print {
            padding: 8px 15px;
            background: #34495e;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }
        .btn-print:hover { background: #2c3e50; }

        /* Print Styles */
        @media print {
            .app-header, .controls-bar, .btn-print, .footer-summary { display: none; }
            .table-container { height: auto; overflow: visible; padding: 0; }
            table { box-shadow: none; border: 1px solid #ccc; }
            th { color: #000; background: #eee; border: 1px solid #ccc; position: static; }
            td { border: 1px solid #ccc; }
        }

    </style>
</head>
<body>
    <?php include '../includes/print_header.php'; ?>

    <!-- Header -->
    <div class="app-header">
        <div class="page-title"><i class="fas fa-boxes"></i> Stock In Hand</div>
        <a href="index.php" style="text-decoration: none; color: #e74c3c; font-weight: bold; border:1px solid #e74c3c; padding: 5px 15px; border-radius:4px; font-size:0.9rem; white-space: nowrap;">
            <i class="fas fa-sign-out-alt"></i> Back
        </a>
    </div>

    <!-- Controls -->
    <div class="controls-bar">
        <div class="search-group">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Search by Product Name..." onkeyup="filterTable()">
        </div>
        
        <!-- Search Mode Toggle -->
        <div class="search-mode" style="display:flex; align-items:center; gap:15px; margin-right: 15px;">
            <label style="cursor:pointer; display:flex; align-items:center;">
                <input type="radio" name="searchMode" value="name" checked onchange="updateSearchMode()" style="margin-right:5px;"> 
                Name
            </label>
            <label style="cursor:pointer; display:flex; align-items:center;">
                <input type="radio" name="searchMode" value="code" onchange="updateSearchMode()" style="margin-right:5px;"> 
                Code
            </label>
        </div>
        
        <select class="filter-select" id="catFilter" onchange="filterTable()">
            <option value="">All Categories</option>
            <option value="Tablets">Tablets</option>
            <option value="Syrups">Syrups</option>
            <option value="Injections">Injections</option>
            <option value="Surgical">Surgical</option>
        </select>

        <div style="margin-left: auto;">
             <button class="btn-print" onclick="window.print()"><i class="fas fa-print"></i> Print List</button>
        </div>
    </div>

    <!-- Table -->
    <div class="table-container">
        <table id="stockTable">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Batch #</th>
                    <th>Expiry</th>
                    <th>Stock Qty</th>
                    <th>Trade Price</th>
                    <th>Total Value</th>
                </tr>
            </thead>
            <tbody>
                <!-- Mock Data Logic -->
                <?php
                // Include shared data
                require_once 'includes/products_db.php';
                
                $totalValue = 0;
                $rowCount = 0;
                
                // Use shared $products array
                foreach($products as $i => $p):
                    $rowCount++;
                    $qty = $p['stock'];
                    $price = $p['sale_price'];
                    $rowVal = $qty * $price;
                    $totalValue += $rowVal;
                    
                    $isLow = ($qty < 50) ? 'class="low-stock"' : '';
                ?>
                <tr <?= $isLow ?>>
                    <td><?= $p['id'] ?></td>
                    <td><?= $p['med_name'] ?></td>
                    <td><?= isset($p['category']) ? $p['category'] : 'Medicine' ?></td>
                    <td><?= isset($p['batch']) ? $p['batch'] : '-' ?></td>
                    <td><?= isset($p['expiry']) ? $p['expiry'] : '-' ?></td>
                    <td><?= $qty ?></td>
                    <td><?= number_format($price, 2) ?></td>
                    <td><?= number_format($rowVal, 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer Summary -->
    <div class="footer-summary">
        <div>Total Items: <span class="badge-count" id="totalItems"><?= $rowCount ?></span></div>
        <div class="total-value-box">Total Stock Value: Rs <span id="totalStockValue"><?= number_format($totalValue, 2) ?></span></div>
    </div>

    <script>
        function updateSearchMode() {
            const mode = document.querySelector('input[name="searchMode"]:checked').value;
            const input = document.getElementById('searchInput');
            if(mode === 'name') {
                input.placeholder = "Search by Product Name...";
            } else {
                input.placeholder = "Search by Code...";
            }
            filterTable();
        }

        function filterTable() {
            const input = document.getElementById('searchInput').value.trim();
            const category = document.getElementById('catFilter').value;
            const mode = document.querySelector('input[name="searchMode"]:checked').value;
            
            const table = document.getElementById('stockTable');
            const tr = table.getElementsByTagName('tr');

            // Escape special characters for Regex
            const safeInput = input.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            
            // Regex: Match the input
            // For Name: partial match
            // For Code: strict start match? or partial? User said "Search on Code". Let's assume text match.
            // Using standard case-insensitive regex
            // Update: User wants strict number check: "1" should not match "11"
            const regex = new RegExp(safeInput + "(?![0-9])", "i");

            let visibleCount = 0;
            let currentTotalValue = 0;

            for (let i = 1; i < tr.length; i++) {
                const tds = tr[i].getElementsByTagName('td');
                if (tds.length > 0) {
                    const txtCode = tds[1].textContent || tds[1].innerText; // Code is index 1
                    const txtName = tds[2].textContent || tds[2].innerText; // Name is index 2
                    const txtCat  = tds[3].textContent || tds[3].innerText;
                    
                    let matchesSearch = false;
                    
                    if(mode === 'name') {
                        // Check Name ONLY, ensure we don't match partial number issues if user types number in name?
                        // Actually regular regex is fine for name
                        matchesSearch = regex.test(txtName);
                    } else {
                        // Check Code ONLY
                        matchesSearch = regex.test(txtCode);
                    }
                    
                    // Empty input shows all
                    if(input === "") matchesSearch = true;

                    const matchesCat = category === "" || txtCat === category;

                    if (matchesSearch && matchesCat) {
                        tr[i].style.display = "";
                        visibleCount++;
                        
                        // Recalculate Total
                        const valStr = tds[8].textContent.replace(/,/g, '');
                        currentTotalValue += parseFloat(valStr);
                    } else {
                        tr[i].style.display = "none";
                    }
                }
            }

            document.getElementById('totalItems').innerText = visibleCount;
            document.getElementById('totalStockValue').innerText = currentTotalValue.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }
    </script>
</body>
</html>
