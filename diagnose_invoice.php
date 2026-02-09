<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="p-4">
    <h3>Invoice Diagnostic</h3>
    <form method="GET" class="mb-4">
        <input type="text" name="inv" class="form-control d-inline-block w-auto" placeholder="Invoice No" value="<?php echo $_GET['inv']??''; ?>">
        <button class="btn btn-primary">Check</button>
    </form>
    
    <?php
    if(isset($_GET['inv'])) {
        require_once 'public/pharmacy/config/db.php';
        $inv = $conn->real_escape_string($_GET['inv']);
        echo "<h4>Searching for '$inv'</h4>";
        
        $sql = "SELECT * FROM phar_purchases WHERE invoice_no = '$inv' ORDER BY id DESC";
        $res = $conn->query($sql);
        
        if($res->num_rows > 0) {
            while($p = $res->fetch_assoc()) {
                echo "<div class='card mb-3'><div class='card-header bg-dark text-white'>Purchase ID: <b>{$p['id']}</b> | Date: {$p['purchase_date']} | Supplier: {$p['supplier_id']} | Net: {$p['net_amount']}</div>";
                echo "<div class='card-body p-0'><table class='table table-sm mb-0'>";
                echo "<thead><tr><th>Item ID</th><th>Prod ID</th><th>Name</th><th>Qty</th><th>Net</th></tr></thead><tbody>";
                
                $isql = "SELECT i.*, p.med_name FROM phar_purchase_items i JOIN phar_products p ON i.product_id = p.id WHERE purchase_id = {$p['id']}";
                $ires = $conn->query($isql);
                while($i = $ires->fetch_assoc()) {
                    echo "<tr>
                        <td>{$i['id']}</td>
                        <td>{$i['product_id']}</td>
                        <td>{$i['med_name']}</td>
                        <td>{$i['qty']}</td>
                        <td>{$i['net_amount']}</td>
                    </tr>";
                }
                echo "</tbody></table></div></div>";
            }
        } else {
            echo "<div class='alert alert-warning'>No records found.</div>";
        }
    }
    ?>
</body>
</html>
