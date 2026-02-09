<?php
require_once 'public/pharmacy/config/db.php';

echo "<h2>Updating Database Schema...</h2>";

// Add doctor_printer column
$sql = "SHOW COLUMNS FROM settings LIKE 'doctor_printer'";
$res = $conn->query($sql);
if ($res->num_rows == 0) {
    if ($conn->query("ALTER TABLE settings ADD COLUMN doctor_printer VARCHAR(255) DEFAULT ''")) {
        echo "Added 'doctor_printer' column.<br>";
    } else {
        echo "Error adding 'doctor_printer': " . $conn->error . "<br>";
    }
} else {
    echo "'doctor_printer' column already exists.<br>";
}

// Add doctor_format column
$sql = "SHOW COLUMNS FROM settings LIKE 'doctor_format'";
$res = $conn->query($sql);
if ($res->num_rows == 0) {
    if ($conn->query("ALTER TABLE settings ADD COLUMN doctor_format VARCHAR(50) DEFAULT 'a4'")) {
        echo "Added 'doctor_format' column.<br>";
    } else {
        echo "Error adding 'doctor_format': " . $conn->error . "<br>";
    }
} else {
    echo "'doctor_format' column already exists.<br>";
}

echo "<h3>Done. <a href='public/Settings/index.php'>Go to Settings</a></h3>";
?>
