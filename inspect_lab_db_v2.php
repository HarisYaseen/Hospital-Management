<?php
$conn = new mysqli('localhost', 'root', '', 'hms');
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
inspect('tbl_smt_patient', $conn);
inspect('tbl_smt_doctor', $conn);
?>
