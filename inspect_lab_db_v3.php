<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli('127.0.0.1', 'root', '', 'hms');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

function inspect($table, $conn) {
    echo "<h3>$table</h3>";
    $res = $conn->query("SHOW COLUMNS FROM $table");
    if($res) {
        while($row = $res->fetch_assoc()) {
            echo $row['Field'] . " - " . $row['Type'] . "<br>";
        }
    } else {
        echo $conn->error;
    }
}

inspect('tbl_smt_visit', $conn);
inspect('tbl_smt_doctor', $conn);
inspect('tbl_smt_opd', $conn); // Check here too
?>
