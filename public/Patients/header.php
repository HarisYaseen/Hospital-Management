<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../functions/auth.php';
require_once __DIR__ . '/../../config/db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
   header("Location: ../../public/login.php");
   exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Manager</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Bootstrap 4 (Optional, for grid if needed, but we used custom CSS mostly) -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Global Resets matching Pharmacy/Image */
        body { 
            background: #f4f6fb; 
            font-family: 'Roboto', sans-serif; 
            margin: 0; 
            overflow-x: hidden; 
        }
        
        /* Main Layout Wrapper */
        .wrapper {
            display: flex;
            width: 100%;
        }

        /* Content Area */
        .main-content {
            width: 100%;
            margin-left: 250px; /* Sidebar Width */
            padding: 30px;
            transition: all 0.3s;
        }

        /* Headings */
        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
            color: #333;
            font-weight: 700;
        }

        /* Form Controls */
        label {
            font-weight: 500;
            color: #555;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        .form-control {
            border-radius: 4px;
            border: 1px solid #ddd;
            height: 40px; 
            font-size: 0.95rem;
            color: #333;
            background-color: #fff;
        }
        .form-control:focus {
            border-color: #4b0082;
            box-shadow: 0 0 0 0.2rem rgba(75, 0, 130, 0.1);
        }
        textarea.form-control {
            height: auto;
        }

        /* Buttons */
        .btn-primary {
            background-color: #4b0082;
            border-color: #4b0082;
        }
        .btn-primary:hover {
            background-color: #3a006b;
            border-color: #3a006b;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>
