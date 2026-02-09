<?php
require_once 'config/db.php';
header('Content-Type: text/plain');

$r = $conn->query("SHOW TABLES LIKE 'phar_%'");
while($row = $r->fetch_row()){
    echo $row[0] . "\n";
}
?>
