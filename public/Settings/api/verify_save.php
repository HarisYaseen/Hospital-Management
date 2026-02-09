<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "Dir: " . __DIR__ . "<br>";

$authPath = __DIR__ . '/../../../functions/auth.php';
echo "Auth path: " . $authPath . "<br>";
if(file_exists($authPath)) {
    echo "Auth exists.<br>";
    include $authPath;
    echo "Auth included.<br>";
} else {
    echo "Auth NOT found.<br>";
}

$dbPath = __DIR__ . '/../../pharmacy/config/db.php';
echo "DB path: " . $dbPath . "<br>";
if(file_exists($dbPath)) {
    echo "DB exists.<br>";
    include $dbPath;
    echo "DB included.<br>";
} else {
    echo "DB NOT found.<br>";
}

echo "Done.";
?>
