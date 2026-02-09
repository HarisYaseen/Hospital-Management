<?php
// Debug script to check products logic
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Starting debug...\n";

if (!file_exists('includes/products_db.php')) {
    die("File includes/products_db.php not found!");
}

require_once 'includes/products_db.php';

echo "Products count: " . count($products) . "\n";

$json = json_encode($products);
if ($json === false) {
    echo "JSON Encode Failed: " . json_last_error_msg() . "\n";
    // Print first item to see what might be wrong
    print_r($products[0]);
} else {
    echo "JSON Encode Success. Length: " . strlen($json) . "\n";
}
?>
