<?php
require_once 'config/db.php';
header('Content-Type: text/plain');

$tables = ['phar_sale_items', 'phar_sales_items', 'phar_purchase_items'];
foreach($tables as $t){
    echo "\nTABLE: $t\n";
    $r = $conn->query("DESCRIBE $t");
    if($r){
        while($row = $r->fetch_assoc()){
            print_r($row);
        }
    } else {
        echo "Not Found or Error: " . $conn->error;
    }
}
?>
