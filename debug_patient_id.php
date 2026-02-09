<?php
require_once 'public/pharmacy/config/db.php';
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$res = $conn->query("SELECT id FROM patients LIMIT 1");
if ($res) {
    $row = $res->fetch_assoc();
    if($row) {
        echo "ID Found: " . $row['id'] . "\n";
    } else {
        echo "No rows found in patients table.\n";
    }
} else {
    echo "Query Failed: " . $conn->error . "\n";
    // Check columns
    $res = $conn->query("SHOW COLUMNS FROM patients");
    if($res) {
        while($r = $res->fetch_assoc()) echo $r['Field'] . " ";
    }
}
?>
