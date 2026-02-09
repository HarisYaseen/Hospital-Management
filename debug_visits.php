<?php
require_once 'public/pharmacy/config/db.php';
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check 'visits' table columns
$result = $conn->query("DESCRIBE visits");
if ($result) {
    echo "Table: visits\n";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Error describing visits: " . $conn->error . "\n";
    // Fallback: try tbl_smt_visit
    $result = $conn->query("DESCRIBE tbl_smt_visit");
    if($result) {
        echo "Table: tbl_smt_visit\n";
        while ($row = $result->fetch_assoc()) {
            echo $row['Field'] . " - " . $row['Type'] . "\n";
        }
    }
}
?>
