<?php
require_once 'public/laboratory/lab/Connections/smtlab_conn.php';
mysql_select_db($database_smtlab_conn, $smtlab_conn);

function inspect($table) {
    global $smtlab_conn;
    echo "<h3>$table</h3>";
    $res = mysql_query("DESCRIBE $table", $smtlab_conn);
    if($res) {
        while($row = mysql_fetch_assoc($res)) {
            echo $row['Field'] . " - " . $row['Type'] . "<br>";
        }
    } else {
        echo mysql_error();
    }
}

inspect('tbl_smt_visit');
inspect('tbl_smt_patient');
inspect('tbl_smt_doctor');
?>
