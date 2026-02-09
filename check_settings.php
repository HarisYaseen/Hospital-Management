<?php
require_once 'public/pharmacy/config/db.php';
$result = $conn->query("DESCRIBE settings");
if($result){
    while($row = $result->fetch_assoc()){
        print_r($row);
    }
} else {
    echo "Error: " . $conn->error;
}
?>
