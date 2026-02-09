<?php
// public/logout.php
require_once __DIR__ . '/../functions/auth.php';
logout();
header("Location: /login.php");
exit();
