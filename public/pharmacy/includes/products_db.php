<?php
require_once __DIR__ . '/../config/db.php';

$products = [];
$sql = "SELECT * FROM phar_products ORDER BY med_name ASC";
$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Ensure numeric types are correct for JS
        $row['stock'] = (int)$row['stock'];
        $row['sale_price'] = (float)$row['sale_price'];
        $row['is_kit'] = (int)($row['is_kit'] ?? 0); 
        
        // Sanitize strings for JSON
        $row['med_name'] = mb_convert_encoding($row['med_name'], 'UTF-8', 'UTF-8');
        // If other fields might have issues, sanitize them too
        if(isset($row['generic_name'])) $row['generic_name'] = mb_convert_encoding($row['generic_name'], 'UTF-8', 'UTF-8');
        
        $products[] = $row;
    }
}

// Fallback for helper function if used elsewhere
function get_all_products() {
    global $products;
    return $products;
}
?>
