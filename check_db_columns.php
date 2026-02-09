<?php
require_once 'public/pharmacy/config/db.php';
$res = $conn->query("SHOW COLUMNS FROM settings");
if ($res) {
    while($row = $res->fetch_assoc()) {
        echo $row['Field'] . "\n";
    }
} else {
    echo "Error: " . $conn->error;
}
?>
