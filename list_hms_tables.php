<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli('localhost', 'root', '', 'hms');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

echo "<h3>Tables in HMS</h3>";
$res = $conn->query("SHOW TABLES");
if($res) {
    while($row = $res->fetch_array()) {
        echo $row[0] . "<br>";
    }
} else {
    echo "Query failed: " . $conn->error;
}
?>
