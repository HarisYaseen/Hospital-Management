<?php
// AUTHENTICATION
require_once 'auth.php';
require_login();

// Database connection
require_once __DIR__ . '/../../config/db.php';
$conn = db();



// $_SESSION['user_id'] is now set
$username = $_SESSION['username'];
$role = $_SESSION['user_role'];

$ym = $_GET['ym'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $ym)) {
    $ym = date('Y-m');
}
$firstTs   = strtotime($ym . '-01');
$monthName = date('F Y', $firstTs);
$daysInMo  = (int)date('t', $firstTs);
$startW    = (int)date('w', $firstTs);
$prevYm    = date('Y-m', strtotime('-1 month', $firstTs));
$nextYm    = date('Y-m', strtotime('+1 month', $firstTs));
$todayYm   = date('Y-m');
$monthStart = date('Y-m-01', $firstTs);
$monthEnd   = date('Y-m-t',  $firstTs);

// Robust date handling
$raw_from = $_GET['from'] ?? date('Y-m-d');
$raw_to   = $_GET['to']   ?? date('Y-m-d', strtotime('+6 months'));

$from = ($ts = strtotime($raw_from)) ? date('Y-m-d', $ts) : date('Y-m-d');
$to   = ($ts = strtotime($raw_to))   ? date('Y-m-d', $ts) : date('Y-m-d', strtotime('+6 months'));

// Get short expiry items
$expiry_count = 0;
$expiry_items = [];
if ($conn) {
    $stmt = $conn->prepare("SELECT id, med_name, stock FROM phar_products WHERE stock <= 10 LIMIT 10");
    if ($stmt) {
        $stmt->execute();
        $result = $stmt->get_result();
        $expiry_count = $result->num_rows;
        $expiry_items = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Pharmacy Panel</title>
<!-- Using Google Fonts to match the image better -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
/* Reset & Base */
*{font-family:'Roboto', sans-serif;box-sizing:border-box}
body{background:#f4f6fb;margin:0;color:#333; display: flex;}

/* Sidebar */
.sidebar{
    width:250px;
    height:100vh;
    background:#4b0082;
    color:#fff;
    position:fixed;
    left:0; top:0;
    z-index: 1000;
}
.brand{
    padding:20px;
    font-size: 1.2rem;
    font-weight:bold;
    background:rgba(0,0,0,0.1);
}
.menu{ margin-top: 10px; }
.menu a{
    display:block;
    padding:12px 20px;
    color:#fff;
    text-decoration:none;
    font-size:14px;
    transition: 0.2s;
}
.menu a:hover{background:rgba(255,255,255,.1)}

/* Main Content */
.main{
    margin-left:250px;
    padding:20px;
    width: calc(100% - 250px);
}

/* Top Bar */
.top-bar {
    height: 50px;
    background: #fff;
    margin-bottom: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 15px;
}
.top-title {
    font-size: 1rem;
    font-weight: 600;
    color: #2c3e50;
}
.top-actions {
    display:flex;
    gap:10px;
}
.btn-back {
    text-decoration: none;
    color: #e74c3c;
    font-weight: bold;
    border: 1px solid #e74c3c;
    padding: 5px 15px;
    border-radius: 4px;
    font-size: 0.85rem;
    white-space: nowrap;
}

/* Data Grid - 3 COLUMNS to match image */
.grid{
    display:grid;
    grid-template-columns: 1.2fr 1fr 1.5fr; /* Calendar, Short Item, Short Expiry */
    gap:20px;
    align-items: start;
}

/* Cards */
.card{
    background:#fff;
    border-radius:8px;
    padding:20px;
    box-shadow:0 2px 5px rgba(0,0,0,0.05);
    min-height: 400px; /* Uniform height look */
}

/* Headers */
.card h2, .card-title {
    margin:0 0 10px 0;
    font-family: 'Playfair Display', serif; /* Matching the Serif font in image */
    font-size: 1.5rem;
    font-weight: 700;
    color: #000;
}
.item-count {
    color: #555;
    margin-bottom: 15px;
    font-size: 0.9rem;
}

/* Calendar Styles */
.cal-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px}
.cal-title{font-size:1rem;font-weight:bold}
.cal-actions{display:flex;gap:5px}
.btn-cal{
    background:#fff;border:1px solid #ddd;padding:5px 10px;
    border-radius:4px;cursor:pointer;font-size:0.8rem;text-decoration:none;color:#333;
}
.calendar{width:100%;border-collapse:collapse;text-align:center;}
.calendar th{font-size:0.8rem;color:#777;padding:10px 0;font-weight:normal;}
.calendar td{padding:10px 0;font-size:0.9rem;}
.calendar td b{font-weight:normal;}
.selected-day {
    background-color: #3498db;
    color: white !important;
    border-radius: 50%;
    display: inline-block;
    width: 30px;
    height: 30px;
    line-height: 30px;
    font-weight: bold !important;
}

/* Short Expiry Section */
.filter-row {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-bottom: 15px;
    font-size: 0.85rem;
}
.filter-row input {
    padding: 5px;
    border: 1px solid #ddd;
    border-radius: 4px;
    width: 110px;
}
.btn-filter{
    padding: 5px 15px;
    background:#fff;border:1px solid #ddd;border-radius:4px;cursor:pointer;
}

.table{width:100%;border-collapse:collapse; font-size: 0.85rem; margin-top: 10px;}
.table th, .table td{
    border:1px solid #eee;
    padding:8px;
    text-align:left;
}
.table th{background:#f9f9f9;font-weight:500;}
.no-items{
    padding:10px;color:#777;border:1px solid #eee;border-top:none;font-size: 0.85rem;
}

</style>
</head>
<body>

<div class="sidebar">
  <div class="brand">Pharmacy Panel</div>
  <div class="menu">
    <?php
    $uPerms = $_SESSION['permissions'] ?? [];
    $isAdm = is_admin();
    
    function navLink($file, $label, $perms, $isAdmin) {
        $allowed = $isAdmin || in_array($file, $perms);
        if ($allowed) {
            echo "<a href='$file'>$label</a>";
        } else {
            echo "<a href='#' style='opacity:0.4; cursor:not-allowed; background:rgba(0,0,0,0.05);' title='Access Denied'>$label <i class='fas fa-lock' style='float:right; margin-top:3px; font-size:0.8em;'></i></a>";
        }
    }
    ?>
    <?php navLink('pos.php', '1. POS', $uPerms, $isAdm); ?>
    <?php navLink('stock_card.php', '2. Stock Card', $uPerms, $isAdm); ?>
    <?php navLink('stock_receive.php', '3. Stock Receive', $uPerms, $isAdm); ?>
    <?php navLink('stock_in_hand.php', '4. Stock In Hand', $uPerms, $isAdm); ?>
    <?php navLink('suppliers.php', '5. Suppliers & Ledger', $uPerms, $isAdm); ?>
    <?php navLink('sale_report.php', '6. Sale Report', $uPerms, $isAdm); ?>
    <?php navLink('short_expiry.php', '7. Short Expiry', $uPerms, $isAdm); ?>
    <?php navLink('damage_stock.php', '8. Damage & Expiry', $uPerms, $isAdm); ?>

    <!-- Role-based Back / Logout at bottom of sidebar (fixed instead of always logout) -->
    <?php if (function_exists('is_admin') && is_admin()): ?>
        <a href="../admin/dashboard.php" style="margin-top:20px; border-top:1px solid rgba(255,255,255,0.1);">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    <?php else: ?>
        <a href="logout.php" style="margin-top:20px; border-top:1px solid rgba(255,255,255,0.1);">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    <?php endif; ?>
  </div>
</div>

<div class="main">
  <!-- Top bar with title only (no action buttons) -->
  <div class="top-bar">
      <div class="top-title"><i class="fas fa-prescription-bottle-alt"></i> Pharmacy Panel</div>
  </div>

  <div class="grid">

    <!-- ================= CALENDAR ================= -->
    <div class="card">
      <div class="cal-header">
        <div class="cal-title"><?= htmlspecialchars($monthName) ?></div>
        <div class="cal-actions">
           <a class="btn-cal" href="?ym=<?= $prevYm ?>&from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>">
              &lt; Prev
           </a>
           <a class="btn-cal" href="?ym=<?= $todayYm ?>&from=<?= date('Y-m-d') ?>&to=<?= date('Y-m-d') ?>">
              Today
           </a>
           <a class="btn-cal" href="?ym=<?= $nextYm ?>&from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>">
              Next &gt;
           </a>
        </div>
      </div>

      <table class="calendar">
        <thead>
            <tr><th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr>
        </thead>
        <tbody>
        <tr>
        <?php
          for ($i = 0; $i < $startW; $i++) echo "<td></td>";

          for ($d = 1; $d <= $daysInMo; $d++) {
              $dateStr = $ym . '-' . str_pad($d, 2, '0', STR_PAD_LEFT);
              
              // Check if this date is selected
              $isSelected = ($dateStr == $from && $from == $to);
              $class = $isSelected ? 'selected-day' : '';

              // Make day clickable -> filters 'from' and 'to' to this date
              echo "<td><a href='?from=$dateStr&to=$dateStr&ym=$ym' style='text-decoration:none; color:inherit; display:flex; justify-content:center; align-items:center; height:100%;'><b class='$class'>{$d}</b></a>";
              // if (isset($sales[$dateStr])) { echo ... }
              echo "</td>";
              if ((($d + $startW) % 7) == 0) echo "</tr><tr>";
          }

          $filled = ($startW + $daysInMo) % 7;
          if ($filled !== 0) {
              for ($i = $filled; $i < 7; $i++) echo "<td></td>";
              echo "</tr>";
          } else {
              echo "</tr>";
          }
        ?>
        </tbody>
      </table>
    </div>

    <!-- ================= SHORT ITEM (Added to match image) ================= -->
    <div class="card">
        <h2 class="card-title">Short Item</h2>
        <p class="item-count">Item count: 0</p>
    </div>

    <!-- ================= SHORT EXPIRY ================= -->
    <div class="card">
      <h2 class="card-title">Short Expiry</h2>
      <p class="item-count">Item count: <?= (int)$expiry_count ?></p>

      <form method="get" class="filter-row">
        <input type="hidden" name="ym" value="<?= htmlspecialchars($ym) ?>">
        From <input type="date" name="from" value="<?= htmlspecialchars($from) ?>">
        To <input type="date" name="to" value="<?= htmlspecialchars($to) ?>">
        <button type="submit" class="btn-filter">Filter</button>
      </form>

      <table class="table">
        <thead>
            <tr><th>Name</th><th>Stock</th></tr>
        </thead>
        <tbody>
            <?php if (count($expiry_items) > 0): ?>
                <?php foreach ($expiry_items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['med_name']) ?></td>
                    <td><?= (int)$item['stock'] ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
      </table>
      <?php if (count($expiry_items) == 0): ?>
      <div class="no-items">
          No items in this range.
      </div>
      <?php endif; ?>
    </div>

  </div><!-- /grid -->

  <!-- Details Container -->
  <div class="card" style="margin-top: 20px;">
      <h2 class="card-title">System Overview</h2>
<?php
// Fetch real data from database
$gross_sales = 0;
$returns = 0;
$stock_received = 0;
$total_patients = 0;
$current_patients = 0;

if ($conn) {
    // Get total sales
    $stmt = $conn->prepare("SELECT SUM(total_amount) as total, SUM(discount) as returns FROM phar_invoices");
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $gross_sales = (float)($row['total'] ?? 0);
        $returns = (float)($row['returns'] ?? 0);
    }
    $stmt->close();
    
    // Get stock received
    $stmt = $conn->prepare("SELECT SUM(total_amount) as total FROM phar_purchases");
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $stock_received = (float)($row['total'] ?? 0);
    }
    $stmt->close();
    
    // Get patient statistics
    // Patient query removed
    
    $current_patients = $total_patients;
}

$pos_sales = $gross_sales - $returns; // Net POS
$net_total = $pos_sales - $stock_received; // Adjusted Net Total

// Conditional Styling
$net_color  = ($net_total < 0) ? '#d32f2f' : '#2e7d32'; // Red : Green
$net_bg     = ($net_total < 0) ? '#ffebee' : '#e8f5e9'; // Light Red : Light Green
$net_border = ($net_total < 0) ? '#ef9a9a' : '#c8e6c9';

$admitted = $total_patients;
$discharged = 0;
?>
      <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
          
          <div style="padding: 15px; background: #e3f2fd; border-radius: 8px; border: 1px solid #bbdefb;">
              <div style="display: flex; justify-content: space-between; align-items: start;">
                  <div>
                      <h4 style="margin: 0 0 5px 0; color: #1565c0;">POS (Sales)</h4>
                      <p style="font-size: 1.5rem; font-weight: bold; margin: 0; color: #0d47a1;">Rs 0.00</p>
                  </div>
                  <div style="text-align: right; font-size: 0.85rem; color: #1565c0;">
                      <div style="margin-bottom: 2px;">Total: <b>Rs 0.00</b></div>
                      <div>Returns: <b>Rs 0.00</b></div>
                  </div>
              </div>
          </div>

          <div style="padding: 15px; background: #e0f2f1; border-radius: 8px; border: 1px solid #b2dfdb;">
              <h4 style="margin: 0 0 10px 0; color: #00796b;">Stock Received</h4>
              <p style="font-size: 1.5rem; font-weight: bold; margin: 0; color: #004d40;">Rs 0.00</p>
          </div>

          <div style="padding: 15px; background: <?= $net_bg ?>; border-radius: 8px; border: 1px solid <?= $net_border ?>;">
              <h4 style="margin: 0 0 10px 0; color: <?= $net_color ?>;">Net Total (POS - Rcvd)</h4>
              <p style="font-size: 1.5rem; font-weight: bold; margin: 0; color: <?= $net_color ?>;">Rs 0.00</p>
          </div>

          <!-- Patient Card Removed -->

      </div>
  </div>

</div><!-- /main -->

<script>
    // Keyboard shortcuts for menu navigation (1-8)
    document.addEventListener('keydown', function(e) {
        // Only trigger if not typing in an input/textarea/select
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'SELECT') {
            return;
        }
        
        // Menu items mapping
        const menuItems = {
            '1': 'pos.php',
            '2': 'stock_card.php',
            '3': 'stock_receive.php',
            '4': 'stock_in_hand.php',
            '5': 'suppliers.php',
            '6': 'sale_report.php',
            '7': 'short_expiry.php',
            '8': 'damage_stock.php'
        };
        
        // Check if pressed key is 1-8
        if (e.key >= '1' && e.key <= '8') {
            e.preventDefault();
            const targetPage = menuItems[e.key];
            if (targetPage) {
                // Check if user has permission (simple check - navigate anyway, server will handle auth)
                window.location.href = targetPage;
            }
        }
    });
</script>

</body>
</html>
