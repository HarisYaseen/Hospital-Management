<?php
/**
 * SMARTLAB AUTO-LOGIN BRIDGE
 * 
 * This file replaces the original SmartLab login screen.
 * It checks the main HMS session and automatically logs the user in if authorized.
 */

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Handle Logout Request
if (isset($_GET['doLogout']) && $_GET['doLogout'] == "true") {
    // Clear SmartLab specific session variables
    unset($_SESSION['MM_Username']);
    unset($_SESSION['MM_UserGroup']);
    unset($_SESSION['usrName']);
    unset($_SESSION['usrId']);
    
    // Redirect to main HMS dashboard or login to signal "exit" from Lab
    // But since this is a submodule, maybe close tab or go back?
    // Let's redirect to the main HMS dashboard to avoid loop if we just re-login.
    header("Location: ../../admin/dashboard.php"); 
    exit();
}

// 2. Auto-Login Logic
// Check if user is logged into MAIN HMS
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    
    $roles = isset($_SESSION['user_role']) ? explode(',', $_SESSION['user_role']) : [];

    // Check if user is authorized for Lab (Role: 'lab' OR 'admin')
    if (in_array('lab', $roles) || in_array('admin', $roles)) {
        
        // GRANT FULL ACCESS (Group 1 - Administrator)
        // We map the incoming user to the 'admin' user of the SmartLab system
        // to ensure all modules are visible.
        
        $_SESSION['MM_Username']  = 'admin';
        $_SESSION['MM_UserGroup'] = 1; // Group 1 = Admin (Full Access)
        $_SESSION['usrName']      = 'Administrator';
        $_SESSION['usrId']        = 1;

        // Redirect to Home
        header("Location: home.php");
        exit();

    } else {
        // Logged in but not 'lab' or 'admin'
         echo "<h1>Access Denied</h1>";
         echo "<p>You are not authorized for the Laboratory module.</p>";
         echo "<p><a href='../../admin/dashboard.php'>Return to Dashboard</a></p>";
         exit();
    }
} else {
    // Not logged into HMS at all
    // Redirect to Main HMS Login
    header("Location: ../../login.php");
    exit();
}
?>
