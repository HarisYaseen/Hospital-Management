<?php
$source_db = 'smartlab_db';
$target_db = 'hms';

$conn = new mysqli('localhost', 'root', '');
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

echo "<h2>Migrating Tables from $source_db to $target_db...</h2>";

// Get tables from source
$res = $conn->query("SHOW TABLES FROM $source_db");
if (!$res) { die("Error showing tables: " . $conn->error); }

$tables = [];
while($row = $res->fetch_array()) {
    $tables[] = $row[0];
}

foreach($tables as $table) {
    $sql = "RENAME TABLE $source_db.$table TO $target_db.$table";
    if ($conn->query($sql)) {
        echo "Moved $table <br>";
    } else {
        echo "Error moving $table: " . $conn->error . "<br>";
    }
}

echo "<h3>Migration Complete.</h3>";
?>
