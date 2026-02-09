<?php
/**
 * LABORATORY LOGIN BRIDGE
 * 
 * This file replaces the default index.php for the public/laboratory directory.
 * It checks if a user is logged into the main HMS and if they have the 'lab' role.
 * If so, it automatically sets the legacy SmartLab session variables and redirects
 * them to the SmartLab dashboard, bypassing the secondary login screen.
 */

// Start Main HMS Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged into HMS
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // If not logged in, redirect to main login
    header("Location: ../../login.php");
    exit();
}

// Get User Role
$roles = isset($_SESSION['user_role']) ? explode(',', $_SESSION['user_role']) : [];

// Check for 'lab' role
if (in_array('lab', $roles)) {
    
    // --- SET SMARTLAB SESSION VARIABLES ---
    // These values mimic a successful login in smartlab/index.php
    
    // User: lab (ID: 4, Group: 5) - From check_users.php
    $_SESSION['MM_Username']  = 'lab';
    $_SESSION['MM_UserGroup'] = 5;
    $_SESSION['usrName']      = 'lab'; // Assuming name is same as username for now
    $_SESSION['usrId']        = 4;
    
    // Redirect to SmartLab Home
    // Note: smartlab folder is in same directory as this file
    header("Location: lab/home.php");
    exit();

} else {
    // User is logged in but NOT authorized for Lab
    echo "<h1>Access Denied</h1>";
    echo "<p>You do not have permission to access the Laboratory module.</p>";
    echo "<p><a href='../../login.php'>Return to Login</a></p>";
    exit();
}
?>
