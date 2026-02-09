<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clear SmartLab specific session variables
unset($_SESSION['MM_Username']);
unset($_SESSION['MM_UserGroup']);
unset($_SESSION['usrName']);
unset($_SESSION['usrId']);

// Clear main HMS session variables
unset($_SESSION['logged_in']);
unset($_SESSION['user_role']);
unset($_SESSION['username']);
unset($_SESSION['user_id']);

// Destroy the session
session_destroy();

// Redirect to main login
header("Location: ../../login.php");
exit();
?>
