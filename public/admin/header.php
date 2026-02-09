<?php
require_once __DIR__ . '/../../functions/auth.php';
require_login();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - HMS</title>
    <style>
        body { margin:0; font-family: Arial; background:#eef2f5; }
        .topbar { background:#0077cc; padding:12px; color:#fff; font-size:20px; }
        .container { display:flex; }
        .sidebar { width:220px; background:#fff; padding:15px; height:100vh; box-shadow:2px 0 6px rgba(0,0,0,.1); }
        .sidebar a {
            display:block; padding:10px; color:#333; text-decoration:none; margin-bottom:8px;
            border-radius:6px;
        }
        .sidebar a:hover { background:#0077cc; color:#fff; }
        .content { flex:1; padding:20px; }
    </style>
</head>
<body>

<div class="topbar">
    Admin Dashboard - Hospital Management System
</div>

<div class="container">
