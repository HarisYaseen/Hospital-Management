<?php
require_once 'functions/auth.php';
require_once 'public/pharmacy/config/db.php';

echo "<h1>Debug Purchases</h1>";

$sql = "SELECT p.id, p.supplier_id, s.name as supplier_name, p.invoice_no, p.net_amount, p.purchase_date 
        FROM phar_purchases p 
        LEFT JOIN phar_suppliers s ON p.supplier_id = s.id 
        ORDER BY p.id DESC LIMIT 10";

$res = $conn->query($sql);

if ($res->num_rows > 0) {
    echo "<table border='1' cellpadding='5'><tr><th>ID</th><th>Supplier</th><th>Inv No</th><th>Net</th><th>Date</th></tr>";
    while($row = $res->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['supplier_id']} - {$row['supplier_name']}</td>";
        echo "<td>'{$row['invoice_no']}'</td>"; // Quoted to see whitespace
        echo "<td>{$row['net_amount']}</td>";
        echo "<td>{$row['purchase_date']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No purchases found.";
}

// Also check suppliers
echo "<h2>Suppliers</h2>";
$res2 = $conn->query("SELECT * FROM phar_suppliers LIMIT 5");
while($r = $res2->fetch_assoc()){
    echo "ID: {$r['id']}, Name: {$r['name']}<br>";
}
?>
