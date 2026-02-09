<?php
ob_start();
error_reporting(0);
require_once __DIR__ . '/../config/db.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Mock User ID if not set (Simulating what user requested: "that user which is login")
// In a real app, this comes from $_SESSION['user_id']
$user_id = $_SESSION['user_id'] ?? '1'; 

// Prefix format: INV-{USER_ID}-
$prefix = "INV-{$user_id}-";

// Find last invoice with this prefix
// We use length check to sort correctly (e.g. 10 > 2) if using simple max
// But specifically we want the numeric part.
// Pattern match: INV-1-%
$sql = "SELECT id FROM phar_invoices WHERE id LIKE '$prefix%' ORDER BY LENGTH(id) DESC, id DESC LIMIT 1";
$result = $conn->query($sql);

$next_seq = 1;

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $last_id = $row['id'];
    
    // Extract sequence: INV-1-005 -> 005
    $parts = explode('-', $last_id);
    $last_seq = end($parts);
    
    if (is_numeric($last_seq)) {
        $next_seq = (int)$last_seq + 1;
    }
}

// Format: INV-1-001
$next_id = $prefix . str_pad($next_seq, 3, '0', STR_PAD_LEFT);

// Ensure no generic output before JSON
ob_clean(); 
header('Content-Type: application/json');
echo json_encode(['next_id' => $next_id]);
exit;
