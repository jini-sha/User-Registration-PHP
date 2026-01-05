<?php
session_start();
$isLoggedIn = $_SESSION['logged_in'] ?? false; 
$username = $_SESSION['username'] ?? "";
$theme = $_COOKIE['theme'] ?? 'light_mode';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Grade Portal</title>
    <link rel="stylesheet" href="/Workshop7/assets/css/style.css">
</head>
<body class="<?= $theme ?>">
<header class="<?= $theme ?>">
    <h1>Student Grade Portal</h1>
    <nav class="<?= $theme ?>">
        <ul>
            <?php if ($isLoggedIn): ?>
                <li><a href="/Workshop7/public/dashboard.php">Dashboard</a></li>
                <li><a href="/Workshop7/public/preference.php">Preferences</a></li>
                <li><a href="/Workshop7/public/logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="/Workshop7/public/login.php">Login</a></li>
                <li><a href="/Workshop7/public/Register.php">Add Student</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
