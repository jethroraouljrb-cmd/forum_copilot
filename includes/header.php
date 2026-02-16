<?php
// header included after session_start() is called in each page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCBC Forum</title>
    <link rel="stylesheet" href="/forum_copilot/assets/css/style.css?v=2">
    <script src="/forum_copilot/assets/js/script.js"></script>
</head>
<body>
<header>
    <div class="navbar">
        <!-- Logo placeholder - replace with actual logo image -->
        <div class="logo">
            <a href="/forum_copilot/index.php">
                <div class="logo-circle">UCBC</div>
            </a>
        </div>
        <nav class="nav-links">
            <?php if(isset($_SESSION['user'])): ?>
                <a href="/forum_copilot/dashboard.php">Accueil</a>
                <a href="/forum_copilot/create_topic.php">Topics</a>
                <a href="/forum_copilot/chat.php">Chat</a>
                <a href="/forum_copilot/announcements.php">Announcements</a>
                <a href="/forum_copilot/auth/logout.php">Logout</a>
                <?php if($_SESSION['user']['role']=='admin'): ?>
                    <a href="/forum_copilot/admin.php">Admin</a>
                <?php endif; ?>
            <?php else: ?>
                <a href="/forum_copilot/auth/login.php">Login</a>
                <a href="/forum_copilot/auth/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<div class="container">
