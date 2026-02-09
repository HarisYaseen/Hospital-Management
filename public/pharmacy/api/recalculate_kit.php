<?php
// api/recalculate_kit.php

function recalculate_kit_total($conn, $kit_id) {
    if (!$kit_id) return false;
    
    // Sum (qty * sale_price) of items in the kit
    // We join phar_products to get the current price of the items
    $sql = "SELECT SUM(kd.qty * p.sale_price) as total 
            FROM phar_kit_details kd
            JOIN phar_products p ON kd.product_id = p.id
            WHERE kd.kit_id = $kit_id";
            
    $res = $conn->query($sql);
    if ($res && $row = $res->fetch_assoc()) {
        $new_total = (float)($row['total'] ?? 0);
        
        // Update the Kit itself
        $update = "UPDATE phar_products SET sale_price = $new_total WHERE id = $kit_id";
        return $conn->query($update);
    }
    return false;
}
?>
