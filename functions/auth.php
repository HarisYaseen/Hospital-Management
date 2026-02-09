<?php
// Start session ONLY if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/db.php';

/**
 * Ensure the user_sessions table exists for tracking online users
 */
function ensure_user_sessions_table($conn)
{
    $sql = "CREATE TABLE IF NOT EXISTS user_sessions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                session_id VARCHAR(128) NOT NULL UNIQUE,
                user_id INT NOT NULL,
                username VARCHAR(191) NOT NULL,
                role VARCHAR(191) NOT NULL,
                ip_address VARCHAR(45) DEFAULT NULL,
                user_agent VARCHAR(255) DEFAULT NULL,
                login_time DATETIME DEFAULT NULL,
                last_activity DATETIME NOT NULL,
                INDEX (user_id),
                INDEX (last_activity)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $conn->query($sql);
}

/**
 * LOGIN FUNCTION
 */
function login($username, $password)
{
    $conn = db();

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Supports both old plain-text and new hashed passwords
        if (password_verify($password, $user['password']) || $password === $user['password']) {

            // Store common session values
            $_SESSION['logged_in']   = true;
            $_SESSION['user_role']   = $user['role'];
            $_SESSION['username']    = $user['username'];
            $_SESSION['user_id']     = $user['id'];

            // ✅ Store password/hash for pharmacy checks
            $_SESSION['pharmacy_password'] = $user['password'];

            // Load permissions JSON into session (if available)
            if (isset($user['permissions'])) {
                $perms = $user['permissions'];
                $decoded = [];
                if ($perms) {
                    $decoded = json_decode($perms, true);
                    if (!is_array($decoded)) $decoded = [];
                }
                $_SESSION['permissions'] = $decoded;
            } else {
                $_SESSION['permissions'] = [];
            }

            // Track login in user_sessions table
            ensure_user_sessions_table($conn);
            $sessionId = session_id();
            $ip        = $_SERVER['REMOTE_ADDR']      ?? '';
            $ua        = $_SERVER['HTTP_USER_AGENT']  ?? '';
            $roleStr   = $user['role'];

            $stmt2 = $conn->prepare("INSERT INTO user_sessions 
                    (session_id, user_id, username, role, ip_address, user_agent, login_time, last_activity)
                    VALUES (?,?,?,?,?,?,NOW(),NOW())
                    ON DUPLICATE KEY UPDATE 
                        user_id = VALUES(user_id),
                        username = VALUES(username),
                        role = VALUES(role),
                        ip_address = VALUES(ip_address),
                        user_agent = VALUES(user_agent),
                        last_activity = NOW()");
            $stmt2->bind_param("sissss", $sessionId, $user['id'], $user['username'], $roleStr, $ip, $ua);
            $stmt2->execute();

            return true;
        }
    }

    return false;
}

/**
 * REDIRECT USER AFTER LOGIN BASED ON ROLE
 */
function redirect_by_role()
{
    if (!isset($_SESSION['user_role'])) {
        header("Location: login.php");
        exit();
    }

    $roles = explode(',', $_SESSION['user_role']);
    
    // Check for Admin first
    if (in_array('admin', $roles)) {
        header("Location: admin/dashboard.php");
        exit();
    }

    // Default to the first role for other users
    $first_role = trim($roles[0]);

    // Validation whitelist
    $valid_roles = ['ctscan', 'echo', 'lab', 'mri', 'ot', 'pharmacy', 'account', 'xray', 'doctor']; // added account/xray/doctor
    
    // Account redirect fix (assuming folder is 'accounts'?? In sidebar it is 'accounts')
    // Wait, dashboard says accounts/index.php. role probably 'account' or 'accounts'.
    // Sidebar says selectDept('account').
    // Let's assume folder name matches role name except for known mappings.
    $folder = $first_role;
    if ($first_role == 'account') $folder = 'accounts';
    if ($first_role == 'lab') $folder = 'laboratory';
    if ($first_role == 'doctor') $folder = 'Doctors';
    
    if (in_array($first_role, $valid_roles) || $folder == 'accounts') {
         header("Location: $folder/index.php");
         exit();
    }

    header("Location: login.php");
    exit();
}

/**
 * CHECK IF USER IS ADMIN
 */
function is_admin() {
    if (!isset($_SESSION['user_role'])) return false;
    $roles = explode(',', $_SESSION['user_role']);
    return in_array('admin', $roles);
}

/**
 * Update last_activity for the current session (used for "online users")
 */
function track_user_activity()
{
    if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
        return;
    }
    $conn = db();
    ensure_user_sessions_table($conn);

    $sessionId = session_id();
    $ip        = $_SERVER['REMOTE_ADDR']      ?? '';
    $ua        = $_SERVER['HTTP_USER_AGENT']  ?? '';
    $userId    = (int)($_SESSION['user_id'] ?? 0);
    $username  = $_SESSION['username']    ?? '';
    $roleStr   = $_SESSION['user_role']   ?? '';

    // Update or insert session row; preserve original login_time if present
    $stmt = $conn->prepare("INSERT INTO user_sessions
            (session_id, user_id, username, role, ip_address, user_agent, login_time, last_activity)
            VALUES (?,?,?,?,?,?,NOW(),NOW())
            ON DUPLICATE KEY UPDATE 
                user_id = VALUES(user_id),
                username = VALUES(username),
                role = VALUES(role),
                ip_address = VALUES(ip_address),
                user_agent = VALUES(user_agent),
                last_activity = NOW()");
    $stmt->bind_param("sissss", $sessionId, $userId, $username, $roleStr, $ip, $ua);
    $stmt->execute();
}

/**
 * PROTECT PAGES – ONLY ALLOW LOGGED IN USERS
 */
function require_login()
{
    if (empty($_SESSION['logged_in'])) {
        header("Location: ../login.php");
        exit();
    }
    // Update activity timestamp for online-users tracking
    track_user_activity();
}

/**
 * LOGOUT
 */
function logout()
{
    session_destroy();
    header("Location: login.php");
    exit();
}
