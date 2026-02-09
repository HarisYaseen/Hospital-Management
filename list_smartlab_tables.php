<?php
$conn = new mysqli('localhost', 'root', '', 'smartlab_db');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

$res = $conn->query("SHOW TABLES");
if ($res) {
    while($row = $res->fetch_array()) {
        echo $row[0] . "\n";
    }
}
?>
