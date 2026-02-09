<?php
/* -------------------------------------------------------------------
   NEW DATABASE CONNECTION FOR SMARTLAB
   Converts old mysql_pconnect() to modern mysqli connection
-------------------------------------------------------------------- */
require_once __DIR__ . '/mysql_shim.php';

$hostname_smtlab_conn = "localhost";
$database_smtlab_conn = "hms"; // Merged into HMS
$username_smtlab_conn = "root";
$password_smtlab_conn = "";

// Create mysqli connection
$smtlab_conn = new mysqli($hostname_smtlab_conn, $username_smtlab_conn, $password_smtlab_conn, $database_smtlab_conn);

// Check connection
if ($smtlab_conn->connect_error) {
    die("Database Connection Failed: " . $smtlab_conn->connect_error);
}

// Optional: set UTF-8
$smtlab_conn->set_charset("utf8");

// Set global link for shim
$GLOBALS['__mysql_link'] = $smtlab_conn;
?>
