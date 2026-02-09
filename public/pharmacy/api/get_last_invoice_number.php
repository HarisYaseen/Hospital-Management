<?php
header('Content-Type: application/json');

try {
    require_once '../../config/db.php';
    
    $next_number = 1; // Default starting number
    
    // Try to get from database if available
    if($conn && $conn->connect_error === null) {
        $sql = "SELECT MAX(id) as last_id FROM phar_purchases WHERE id IS NOT NULL LIMIT 1";
        @$result = $conn->query($sql);
        
        if($result) {
            $row = @$result->fetch_assoc();
            if($row && isset($row['last_id']) && $row['last_id'] > 0) {
                $next_number = (int)$row['last_id'] + 1;
            }
        }
    }
    
    echo json_encode(['success' => true, 'last_number' => $next_number]);
    
} catch(Exception $e) {
    // Return 1 on any error - user can always override
    echo json_encode(['success' => true, 'last_number' => 1]);
}
?>
