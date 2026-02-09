<?php
// public/index.php
require_once __DIR__ . '/../functions/auth.php';

// if not logged in, send to login
if (empty($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit();
}

// redirect according to role
redirect_by_role();
