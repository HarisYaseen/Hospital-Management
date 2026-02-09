<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli('127.0.0.1', 'root', '', 'hms');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

echo "<h3>Recent Patients</h3>";
$res = $conn->query("SELECT pntId, pntName, pntDOB, pntAge, pntRegDate FROM tbl_smt_patient ORDER BY pntId DESC LIMIT 5");
if($res) {
    echo "<table border=1><tr><th>ID</th><th>Name</th><th>DOB</th><th>Stored Age</th><th>Reg Date</th></tr>";
    while($row = $res->fetch_assoc()) {
        echo "<tr>";
        foreach($row as $v) echo "<td>$v</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo $conn->error;
}
?>
