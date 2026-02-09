<?php
require_once 'config/db.php';
header('Content-Type: text/plain');

$t = 'phar_invoice_items';
echo "\nTABLE: $t\n";
$r = $conn->query("DESCRIBE $t");
while($row = $r->fetch_assoc()){
    print_r($row);
}
?>
