<?php
require_once 'public/pharmacy/config/db.php';
header('Content-Type: application/json');

$out = [];

// Suppliers
$sup = $conn->query("SELECT * FROM phar_suppliers LIMIT 5");
$out['suppliers'] = [];
while($r = $sup->fetch_assoc()) $out['suppliers'][] = $r;

// Purchases
$pur = $conn->query("SELECT * FROM phar_purchases LIMIT 10");
$out['purchases'] = [];
while($r = $pur->fetch_assoc()) $out['purchases'][] = $r;

// Products
$prod = $conn->query("SELECT id, med_name, stock FROM phar_products LIMIT 5");
$out['products'] = [];
while($r = $prod->fetch_assoc()) $out['products'][] = $r;

echo json_encode($out, JSON_PRETTY_PRINT);
?>
