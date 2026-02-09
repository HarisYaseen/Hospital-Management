<?php
require_once 'auth.php';
require_login();
require_once 'config/db.php';
// $conn is already defined in config/db.php

// Fetch products for datalist
$products_res = $conn->query("SELECT id, med_name, batch, expiry FROM phar_products ORDER BY med_name");
$products = [];
while($row = $products_res->fetch_assoc()) {
    $products[] = $row;
}

// Fetch damage history
$history_res = $conn->query("SELECT ds.*, p.med_name, p.batch as p_batch, p.expiry as p_expiry 
                             FROM damage_stock ds 
                             JOIN phar_products p ON ds.product_id = p.id 
                             ORDER BY ds.recorded_at DESC");
$history = [];
while($row = $history_res->fetch_assoc()) {
    $history[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Damage & Expiry Tracking</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f6fb; font-family: 'Roboto', sans-serif; display: flex; }
        
        /* Sidebar matches index.php */
        .sidebar { width: 250px; height: 100vh; background: #4b0082; color: #fff; position: fixed; left: 0; top: 0; z-index: 1000; }
        .brand { padding: 20px; font-size: 1.2rem; font-weight: bold; background: rgba(0,0,0,0.1); }
        .menu { margin-top: 10px; }
        .menu a { display: block; padding: 12px 20px; color: #fff; text-decoration: none; font-size: 14px; transition: 0.2s; }
        .menu a:hover, .menu a.active { background: rgba(255,255,255,.1); }
        .menu a.active { border-left: 4px solid #fff; background: rgba(255,255,255,0.2); }

        .main { margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        
        .card-custom { background: #fff; border: none; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .card-header-custom { background: #fff; border-bottom: 1px solid #eee; padding: 20px; border-radius: 8px 8px 0 0; }
        .card-title { margin: 0; font-weight: 700; color: #4b0082; }
        
        .form-control:focus { border-color: #4b0082; box-shadow: 0 0 0 0.2rem rgba(75, 0, 130, 0.1); }
        .btn-indigo { background: #4b0082; color: #fff; }
        .btn-indigo:hover { background: #3a006b; color: #fff; }
        
        .table thead th { background: #f8f9fa; border-top: none; color: #555; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-damage { background: #ffebee; color: #c62828; }
        .badge-expiry { background: #e8f5e9; color: #2e7d32; }

        @media print {
            body { display: block !important; } /* Fix: Disable flex row layout on print so header stacks */
            .sidebar { display: none !important; }
            .main { margin: 0 !important; padding: 0 !important; width: 100% !important; }
            .col-md-4 { display: none !important; } /* Hide Form */
            .col-md-8 { flex: 0 0 100%; max-width: 100%; } /* Expand Table */
            .card-custom { box-shadow: none; border: 1px solid #ddd; }
            .card-header-custom { display: none; } 
            h2.font-weight-bold { text-align: center; margin-bottom: 20px; } 
        }
    </style>
</head>
<body>
    <?php include '../includes/print_header.php'; ?>

    <div class="sidebar">
        <div class="brand">Pharmacy Panel</div>
        <div class="menu">
            <?php
            $uPerms = $_SESSION['permissions'] ?? [];
            $isAdm = is_admin();
            
            function navLink($file, $label, $perms, $isAdmin) {
                $current = basename($_SERVER['PHP_SELF']);
                $active = ($current == $file) ? 'active' : '';
                $allowed = $isAdmin || in_array($file, $perms);
                if ($allowed) {
                    echo "<a href='$file' class='$active'>$label</a>";
                } else {
                    echo "<a href='#' style='opacity:0.4; cursor:not-allowed; background:rgba(0,0,0,0.05);' title='Access Denied'>$label <i class='fas fa-lock' style='float:right; margin-top:3px; font-size:0.8em;'></i></a>";
                }
            }
            ?>
            <?php navLink('index.php', 'Dashboard', $uPerms, $isAdm); ?>
            <?php navLink('pos.php', 'POS', $uPerms, $isAdm); ?>
            <?php navLink('stock_in_hand.php', 'Stock In Hand', $uPerms, $isAdm); ?>
            <?php navLink('short_expiry.php', 'Short Expiry', $uPerms, $isAdm); ?>
            <?php navLink('damage_stock.php', 'Damage & Expiry', $uPerms, $isAdm); ?>
            <?php navLink('stock_card.php', 'Stock Card', $uPerms, $isAdm); ?>
            <?php navLink('sale_report.php', 'Sales Report', $uPerms, $isAdm); ?>
            <a href="../admin/dashboard.php"><i class="fas fa-sign-out-alt mr-2"></i> Exit</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="font-weight-bold" style="color: #333;">Damage & Expiry Tracking</h2>
            <div id="statusMessage"></div>
        </div>

        <div class="row">
            <!-- Record Form -->
            <div class="col-md-4">
                <div class="card-custom">
                    <div class="card-header-custom">
                        <h5 class="card-title">Record Damage/Expiry</h5>
                    </div>
                    <div class="card-body">
                        <form id="damageForm">
                            <div class="form-group">
                                <label>Search Product</label>
                                <input type="text" id="product_search" class="form-control" list="productList" placeholder="Type medicine name..." required>
                                <datalist id="productList">
                                    <?php foreach($products as $p): ?>
                                        <option value="<?= htmlspecialchars($p['med_name']) ?> (Batch: <?= $p['batch'] ?>)" data-id="<?= $p['id'] ?>">
                                    <?php endforeach; ?>
                                </datalist>
                                <input type="hidden" name="product_id" id="product_id">
                                <input type="hidden" name="record_id" id="record_id">
                            </div>
                            <div class="form-group">
                                <label>Quantity</label>
                                <input type="number" name="quantity" class="form-control" min="1" required>
                            </div>
                            <div class="form-group">
                                <label>Reason</label>
                                <select name="reason" class="form-control" required>
                                    <option value="">Select Reason</option>
                                    <option value="Damaged">Damaged</option>
                                    <option value="Expired">Expired</option>
                                    <option value="Lost">Lost</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Description (Optional)</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Additional notes..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-indigo btn-block py-2 font-weight-bold" id="btnSubmit">
                                <i class="fas fa-save mr-2"></i> Save Record
                            </button>
                            <button type="button" class="btn btn-secondary btn-block py-2 font-weight-bold" id="btnCancelEdit" style="display:none;">
                                <i class="fas fa-times mr-2"></i> Cancel Edit
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- History Table -->
            <div class="col-md-8">
                <div class="card-custom">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <h5 class="card-title">Recent History</h5>
                        <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                            <i class="fas fa-print mr-1"></i> Print
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Product</th>
                                        <th>Batch</th>
                                        <th>Qty</th>
                                        <th>Reason</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($history)): ?>
                                        <tr><td colspan="6" class="text-center py-4 text-muted">No records found.</td></tr>
                                    <?php else: ?>
                                        <?php foreach($history as $row): ?>
                                             <tr style="cursor:pointer" onclick="showModifyPopup(<?= htmlspecialchars(json_encode($row)) ?>)">
                                                 <td class="small"><?= date('d-M-Y', strtotime($row['recorded_at'])) ?></td>
                                                 <td class="font-weight-bold"><?= htmlspecialchars($row['med_name']) ?></td>
                                                 <td class="small text-muted"><?= htmlspecialchars($row['p_batch']) ?></td>
                                                 <td><?= $row['quantity'] ?></td>
                                                 <td>
                                                     <?php 
                                                         $badgeClass = $row['reason'] == 'Damaged' ? 'badge-damage' : ($row['reason'] == 'Expired' ? 'badge-expiry' : 'badge-secondary');
                                                     ?>
                                                     <span class="badge <?= $badgeClass ?> px-2 py-1"><?= $row['reason'] ?></span>
                                                 </td>
                                                 <td class="small"><?= htmlspecialchars($row['description']) ?></td>
                                             </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modify/Cancel Modal -->
    <div class="modal fade" id="modifyModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Record Options</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <p>What would you like to do with this record?</p>
                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn btn-indigo px-4 mr-2" id="btnModifyRecord">Modify</button>
                        <button type="button" class="btn btn-secondary px-4" data-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            // Link search to hidden ID
            $('#product_search').on('change input', function() {
                var val = $(this).val();
                var id = '';
                $('#productList option').each(function() {
                    if ($(this).val() == val) {
                        id = $(this).data('id');
                        return false;
                    }
                });
                $('#product_id').val(id);
                if (val != "" && id == "") {
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            // Global variable to hold temporary record for modal
            let selectedRecord = null;

            window.showModifyPopup = function(record) {
                selectedRecord = record;
                $('#modifyModal').modal('show');
            };

            $('#btnModifyRecord').click(function() {
                if(!selectedRecord) return;
                
                // Populate form
                $('#record_id').val(selectedRecord.id);
                $('#product_id').val(selectedRecord.product_id);
                $('#product_search').val(selectedRecord.med_name + ' (Batch: ' + selectedRecord.p_batch + ')');
                $('input[name="quantity"]').val(selectedRecord.quantity);
                $('select[name="reason"]').val(selectedRecord.reason);
                $('textarea[name="description"]').val(selectedRecord.description);

                // UI Changes
                $('#btnSubmit').html('<i class="fas fa-save mr-2"></i> Update Record');
                $('#btnCancelEdit').show();
                $('.card-title').first().text('Edit Damage/Expiry Record');
                
                $('#modifyModal').modal('hide');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            $('#btnCancelEdit').click(function() {
                // Reset Form
                $('#damageForm')[0].reset();
                $('#record_id').val('');
                $('#product_id').val('');
                $('#btnSubmit').html('<i class="fas fa-save mr-2"></i> Save Record');
                $(this).hide();
                $('.card-title').first().text('Record Damage/Expiry');
            });

            // Handle Form Submit
            $('#damageForm').submit(function(e) {
                e.preventDefault();
                if($('#product_id').val() == "") {
                    alert("Please select a valid product from the list.");
                    return;
                }

                $.ajax({
                    url: 'api/save_damage_stock.php',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(res) {
                        if(res.success) {
                            $('#statusMessage').html('<div class="alert alert-success py-2 mb-0">' + res.message + '</div>');
                            setTimeout(function() { location.reload(); }, 1000);
                        } else {
                            $('#statusMessage').html('<div class="alert alert-danger py-2 mb-0">' + res.message + '</div>');
                        }
                    },
                    error: function() {
                        $('#statusMessage').html('<div class="alert alert-danger py-2 mb-0">Error connecting to server.</div>');
                    }
                });
            });
        });
    </script>
</body>
</html>
