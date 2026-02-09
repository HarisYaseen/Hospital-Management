<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli('127.0.0.1', 'root', '', 'hms');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

function dump_row($table, $conn) {
    echo "<h3>$table</h3>";
    $res = $conn->query("SELECT * FROM $table LIMIT 1");
    if($res) {
        $row = $res->fetch_assoc();
        if($row) {
            foreach($row as $key => $val) {
                echo "$key: $val<br>";
            }
        } else {
            echo "Table empty, fetching fields...<br>";
            $fields = $res->fetch_fields();
            foreach($fields as $field) {
                echo $field->name . "<br>";
            }
        }
    } else {
        echo $conn->error;
    }
}

dump_row('tbl_smt_doctor', $conn);
dump_row('tbl_smt_opd', $conn);
?>
