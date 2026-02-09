<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli('127.0.0.1', 'root', '', 'hms');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

function show_data($table, $conn) {
    echo "<h3>Data: $table</h3>";
    $res = $conn->query("SELECT * FROM $table LIMIT 5");
    if($res) {
        if($res->num_rows > 0) {
            $fields_shown = false;
            echo "<table border=1><tr>";
            while($row = $res->fetch_assoc()) {
                if(!$fields_shown) {
                    foreach($row as $k => $v) echo "<th>$k</th>";
                    echo "</tr>";
                    $fields_shown = true;
                }
                echo "<tr>";
                foreach($row as $v) echo "<td>$v</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "Empty Table<br>";
            // Show columns if empty
            $cols = $conn->query("SHOW COLUMNS FROM $table");
            if($cols) {
                while($c = $cols->fetch_assoc()) echo $c['Field'] . " - " . $c['Type'] . "<br>";
            }
        }
    } else {
        echo $conn->error;
    }
}

show_data('tbl_smt_doctor', $conn);
show_data('phar_doctors', $conn);
show_data('tbl_smt_visit', $conn);
show_data('tbl_smt_lab', $conn); 
?>
