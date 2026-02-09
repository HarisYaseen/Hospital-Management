<?php
require_once 'config/db.php';

// Handle File Upload and Preview
$step = isset($_POST['step']) ? $_POST['step'] : 'upload';
$uploaded_data = isset($_POST['csv_data']) ? json_decode($_POST['csv_data'], true) : [];
$import_mode = isset($_POST['import_mode']) ? $_POST['import_mode'] : 'skip';
$message = "";

if ($step == 'preview' && isset($_FILES['csv_file'])) {
    if ($_FILES['csv_file']['error'] == 0) {
        $file = fopen($_FILES['csv_file']['tmp_name'], 'r');
        $csv_data = [];
        $header = fgetcsv($file); // Assume first row is header
        
        while (($row = fgetcsv($file)) !== FALSE) {
            // Need at least enough columns to map
            if (count($row) >= 2) { 
                $csv_data[] = $row;
            }
        }
        fclose($file);
        $uploaded_data = $csv_data;
        $import_mode = $_POST['import_mode_select'];
    } else {
        $message = "Error uploading file.";
        $step = 'upload';
    }
}

// Handle Final Import
if ($step == 'import' && !empty($uploaded_data)) {
    $count = 0;
    $update_count = 0;
    $skip_count = 0;

    foreach ($uploaded_data as $row) {
        // Map fields based on the Export format
        // 0:Code, 1:Barcode, 2:Company, 3:Expiry, 4:Rec, 5:Ret, 6:TrOut, 
        // 7:Name, 8:Group, 9:Distributor, 10:OpBal, 11:Iss, 12:TrIn, 
        // 13:InHand, 14:PurPrice, 15:Tax, 16:GST, 17:Sale%, 18:SalePrice

        $id = isset($row[0]) ? trim($row[0]) : '';
        $barcode = isset($row[1]) ? trim($row[1]) : '';
        $company = isset($row[2]) ? trim($row[2]) : '';
        $expiry = isset($row[3]) ? trim($row[3]) : NULL;
        // 4,5,6 ignored
        $name = isset($row[7]) ? trim($row[7]) : '';
        $group = isset($row[8]) ? trim($row[8]) : '';
        $distributor = isset($row[9]) ? trim($row[9]) : '';
        $opening_balance = isset($row[10]) ? (int)$row[10] : 0;
        // 11, 12 ignored
        $in_hand = isset($row[13]) ? (int)$row[13] : 0;
        $pur_price = isset($row[14]) ? (float)$row[14] : 0.00;
        $advance_tax = isset($row[15]) ? (float)$row[15] : 0.00;
        $gst = isset($row[16]) ? (float)$row[16] : 0.00;
        $sale_pct = isset($row[17]) ? (float)$row[17] : 0.00;
        $sale_price = isset($row[18]) ? (float)$row[18] : 0.00;

        // Validation: Name is required
        if (empty($name)) {
            $skip_count++;
            continue;
        }

        // Check if exists
        $exists_id = false;
        if (!empty($id)) {
            $check = $conn->query("SELECT id FROM phar_products WHERE id = '$id'");
            if ($check && $check->num_rows > 0) $exists_id = true;
        }

        if ($exists_id) {
            if ($import_mode == 'overwrite') {
                $sql = "UPDATE phar_products SET 
                    med_name='$name', barcode='$barcode', category='$group', expiry='$expiry', 
                    stock='$in_hand', sale_price='$sale_price',
                    company='$company', distributor='$distributor', purchase_price='$pur_price',
                    advance_tax='$advance_tax', gst='$gst', sale_percentage='$sale_pct', opening_balance='$opening_balance'
                    WHERE id='$id'";
                if($conn->query($sql)) $update_count++;
            } else {
                $skip_count++;
            }
        } else {
            // New Insert
            $sql = "INSERT INTO phar_products 
                (med_name, barcode, category, expiry, stock, sale_price, company, distributor, purchase_price, advance_tax, gst, sale_percentage, opening_balance)
                VALUES 
                ('$name', '$barcode', '$group', '$expiry', '$in_hand', '$sale_price', '$company', '$distributor', '$pur_price', '$advance_tax', '$gst', '$sale_pct', '$opening_balance')";
            if($conn->query($sql)) $count++;
        }
    }
    $message = "Import Result: Inserted: $count, Updated: $update_count, Skipped: $skip_count";
    $step = 'complete'; // Show summary
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import products</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { font-family: 'Roboto', sans-serif; background-color: #f4f6fb; padding: 20px; }
        .import-card { background: white; max-width: 1200px; margin: 0 auto; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .header { display: flex; align-items: center; gap: 10px; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #333; }
        .alert { background: #dff0d8; color: #3c763d; padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .form-row { display: flex; gap: 20px; margin-bottom: 20px; }
        .form-control { padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%; box-sizing: border-box; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; color: white; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-size: 1rem; }
        .btn-primary { background: #3498db; }
        .btn-success { background: #27ae60; }
        .btn-danger { background: #e74c3c; }
    </style>
</head>
<body>

<div class="import-card">
    <div class="header">
        <i class="fas fa-file-import"></i>
        <h2>Import products</h2>
    </div>

    <?php if ($message): ?>
        <div class="alert"><?= $message ?></div>
    <?php endif; ?>

    <?php if ($step == 'upload' || $step == 'complete'): ?>
        <div style="background:#e3f2fd; padding:15px; border-radius:4px; margin-bottom:20px; color:#0d47a1;">
            Ensure your CSV matches the columns: <br>
            <i>Item Code, Barcode, Company, Expiry, Received, Return, Transfer Out, Item Name, Group, Distributor, Opening Balance, Issued, Transfer In, In Hand, Purchase Price, Advance Tax, GST, Sale Percentage, Sale Price</i>
        </div>

        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="step" value="preview">
            <div class="form-row">
                <div style="flex:1;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Select CSV file</label>
                    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                </div>
                <div style="flex:1;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Duplicate handling</label>
                    <select name="import_mode_select" class="form-control">
                        <option value="skip">Skip duplicates</option>
                        <option value="overwrite">Overwrite existing</option>
                    </select>
                </div>
            </div>
            <div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Validate & Preview</button>
                <a href="stock_card.php" class="btn btn-danger"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    <?php endif; ?>

    <?php if ($step == 'preview'): ?>
        <form method="post">
            <input type="hidden" name="step" value="import">
            <input type="hidden" name="csv_data" value='<?= json_encode($uploaded_data) ?>'>
            <input type="hidden" name="import_mode" value='<?= $import_mode ?>'>

            <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                <!-- Summary Box -->
                <div style="flex: 1; background: #e3f2fd; padding: 15px; border-radius: 6px; border: 1px solid #bbdefb;">
                    <h4 style="margin: 0 0 10px 0; color: #333;">Summary</h4>
                    <div style="font-size: 0.9rem; line-height: 1.6;">
                        <div>Total rows found: <b><?= count($uploaded_data) ?></b></div>
                        <div>Action: <span style="color: #1976d2; font-weight:bold;"><?= ucfirst($import_mode) ?> Duplicates</span></div>
                    </div>
                    <div style="margin-top:15px;">
                        <button type="submit" class="btn btn-success" style="width:100%; justify-content:center;"><i class="fas fa-file-import"></i> Confirm Import</button>
                    </div>
                </div>

                <!-- Preview Box -->
                <div style="flex: 3; background: #f4f6fb; border-radius: 6px; border: 1px solid #ddd; overflow: hidden;">
                    <div style="background: #e3f2fd; padding: 8px 15px; border-bottom: 1px solid #ddd; font-weight: bold; font-size: 0.9rem;">
                        Preview (First 20 rows)
                    </div>
                    <div style="padding: 10px; overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 0.8rem; background: white;">
                            <thead style="background: #f5f5f5;">
                                <tr>
                                    <th style="padding:5px; border:1px solid #ddd;">Item Code</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Barcode</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Company</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Expiry Date</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Received</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Return</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Transfer Out</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Item Name</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Group</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Distributor</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Opening Balance</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Issued</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Transfer In</th>
                                    <th style="padding:5px; border:1px solid #ddd;">In Hand</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Purchase Price</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Advance Tax</th>
                                    <th style="padding:5px; border:1px solid #ddd;">GST</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Sale Percentage</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Sale Price</th>
                                    <th style="padding:5px; border:1px solid #ddd;">Duplicate</th>
                                </tr>
                            </thead>
                            <tbody>
                <?php 
                $shown_count = 0;
                foreach ($uploaded_data as $row): 
                    if($shown_count++ > 20) break;
                ?>
                <tr>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[0]) ? $row[0] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd; background:#e8f8f5;"><?= isset($row[1]) ? $row[1] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[2]) ? $row[2] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[3]) ? $row[3] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[4]) ? $row[4] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[5]) ? $row[5] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[6]) ? $row[6] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[7]) ? $row[7] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[8]) ? $row[8] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[9]) ? $row[9] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[10]) ? $row[10] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[11]) ? $row[11] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[12]) ? $row[12] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[13]) ? $row[13] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[14]) ? $row[14] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[15]) ? $row[15] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[16]) ? $row[16] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[17]) ? $row[17] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;"><?= isset($row[18]) ? $row[18] : '' ?></td>
                    <td style="padding:5px; border:1px solid #ddd;">
                    <?php
                        // Simple Duplicate Check visual
                        echo (isset($row[0]) && !empty($row[0])) ? "Chk ID..." : "New";
                    ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div>
<!-- End Preview -->
</form>
<?php endif; ?>

</div>
</body>
</html>
