<?php
$conn = new mysqli('localhost', 'root', '', 'hms');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

echo "<h2>Verifying Migration to 'hms' DB</h2>";

$res = $conn->query("SHOW TABLES LIKE 'tbl_smt_%'");
if (!$res) { die("Error showing tables: " . $conn->error); }

$count = 0;
echo "<ul>";
while($row = $res->fetch_array()) {
    echo "<li>" . $row[0] . "</li>";
    $count++;
}
echo "</ul>";

echo "<h3>Total SmartLab Tables in HMS: $count</h3>";

// Check if source DB is empty
$conn2 = new mysqli('localhost', 'root', '', 'smartlab_db');
if (!$conn2->connect_error) {
    $res2 = $conn2->query("SHOW TABLES");
    $count2 = $res2->num_rows;
    echo "<h3>Tables remaining in smartlab_db: $count2</h3>";
} else {
    echo "<h3>smartlab_db connection failed (maybe dropped?): " . $conn2->connect_error . "</h3>";
}
?>
