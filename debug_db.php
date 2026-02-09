<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = '127.0.0.1'; // Try IP
$user = 'root';
$pass = '';
$db   = 'hms';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connect Error (" . $conn->connect_errno . ") " . $conn->connect_error);
}

echo "Host info: " . $conn->host_info . "<br>";
echo "Server info: " . $conn->server_info . "<br>";

$res = $conn->query("SHOW TABLES");
echo "Tables found: " . $res->num_rows . "<br>";
while($row = $res->fetch_row()) {
    echo $row[0] . "<br>";
}
?>
