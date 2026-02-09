<?php
// config/db.php

function db()
{
    static $conn = null;

    if ($conn !== null) {
        return $conn; // reuse existing connection
    }

    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "hms";

    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Set proper charset (IMPORTANT)
    $conn->set_charset("utf8mb4");

    return $conn;
}
