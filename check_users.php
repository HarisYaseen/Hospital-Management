<?php
require_once __DIR__ . '/public/laboratory/lab/Connections/smtlab_conn.php';
$names = ['lab', 'reg', 'Reg', 'Lab'];
foreach ($names as $name) {
    $res = mysql_query("SELECT * FROM tbl_smt_users WHERE usrUserName = '$name'");
    if ($res && mysql_num_rows($res) > 0) {
        $row = mysql_fetch_assoc($res);
        echo "User: $name FOUND -> ID: " . $row['usrId'] . ", Group: " . $row['grpId'] . ", Pass: " . substr($row['usrPassword'], 0, 5) . "...\n";
    } else {
        echo "User: $name NOT FOUND\n";
    }
}
?>
