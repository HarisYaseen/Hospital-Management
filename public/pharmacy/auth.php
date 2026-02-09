<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit();
    }

    // Role-Based Access Control
    if (!is_admin()) {
        $current_page = basename($_SERVER['PHP_SELF']);
        $perms = $_SESSION['permissions'] ?? [];
        
        // Always allowed pages for logged-in users
        $info_pages = ['index.php', 'logout.php'];
        
        // Allow APIs and DB files implicitly (or control strictly if needed, but safe for now to keep app working)
        $is_backend = (strpos($current_page, '_api.php') !== false) || (strpos($current_page, '_db.php') !== false);

        if (!$is_backend && !in_array($current_page, $info_pages) && !in_array($current_page, $perms)) {
            die("<div style='font-family:sans-serif; padding:50px; text-align:center; background:#ffebee;'>
                    <h2 style='color:#c62828;'>🚫 Access Denied</h2>
                    <p>You do not have permission to access <b>$current_page</b>.</p>
                    <a href='index.php' style='display:inline-block; margin-top:20px; text-decoration:none; background:#333; color:white; padding:10px 20px; border-radius:5px;'>Back to Dashboard</a>
                 </div>");
        }
    }
}

function is_admin() {
    if (!isset($_SESSION['user_role'])) return false;
    $roles = is_array($_SESSION['user_role']) ? $_SESSION['user_role'] : explode(',', $_SESSION['user_role']);
    foreach ($roles as $r) {
        if (trim($r) === 'admin') return true;
    }
    return false;
}

function require_admin() {
    require_login(); // Ensure logged in first
    if (!is_admin()) {
        die("Access Denied. Administrator privileges required.");
    }
}
?>
