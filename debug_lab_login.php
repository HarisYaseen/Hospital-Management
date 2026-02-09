<?php
require_once __DIR__ . '/public/laboratory/smartlab/Connections/smtlab_conn.php';

echo "Connected to DB.\n";

// Check if PASSWORD function exists
$res = mysql_query("SELECT PASSWORD('test')");
if (!$res) {
    echo "PASSWORD() function check failed: " . mysql_error() . "\n";
} else {
    echo "PASSWORD() function exists.\n";
}

// List users
$res = mysql_query("SELECT * FROM tbl_smt_users");
if ($res) {
    echo "Users found:\n";
    while ($row = mysql_fetch_assoc($res)) {
        echo "ID: " . $row['usrId'] . ", User: " . $row['usrUserName'] . ", Pass: " . $row['usrPassword'] . "\n";
    }
} else {
    echo "Error listing users: " . mysql_error() . "\n";
}
?>
