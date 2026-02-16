<?php
// Start session to check login status
session_start();
$isLoggedIn = isset($_SESSION['user']);
$redirectUrl = $isLoggedIn ? 'dashboard.php' : 'auth/login.php';
$redirectMessage = $isLoggedIn ? 'Redirecting to dashboard...' : 'Redirecting to login...';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCBCchat - Welcome</title>
    <link rel="stylesheet" href="/forum_copilot/assets/css/style.css?v=2">
    <style>
        .landing-page {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 80vh;
            text-align: center;
        }
        .landing-logo {
            width: 150px;
            height: 150px;
            background: linear-gradient(135deg, var(--ucbc-green) 0%, #005528 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            border: 5px solid var(--ucbc-yellow);
            box-shadow: 0 10px 30px rgba(0, 104, 55, 0.3);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 10px 30px rgba(0, 104, 55, 0.3); }
            50% { transform: scale(1.05); box-shadow: 0 15px 40px rgba(0, 104, 55, 0.5); }
            100% { transform: scale(1); box-shadow: 0 10px 30px rgba(0, 104, 55, 0.3); }
        }
        .landing-logo-text {
            font-size: 2.5em;
            font-weight: bold;
            color: var(--ucbc-white);
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        .landing-title {
            font-size: 3em;
            color: var(--ucbc-green);
            margin: 0 0 10px 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        .landing-subtitle {
            font-size: 1.2em;
            color: #666;
            margin-bottom: 30px;
        }
        .landing-redirect-msg {
            font-size: 1em;
            color: var(--ucbc-green);
            animation: blink 1.5s infinite;
        }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .landing-buttons {
            margin-top: 20px;
            display: flex;
            gap: 15px;
        }
        .landing-btn {
            padding: 12px 30px;
            font-size: 1em;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .landing-btn-primary {
            background: var(--ucbc-green);
            color: var(--ucbc-white);
        }
        .landing-btn-primary:hover {
            background: #005528;
            transform: translateY(-2px);
        }
        .landing-btn-secondary {
            background: var(--ucbc-yellow);
            color: var(--ucbc-dark);
        }
        .landing-btn-secondary:hover {
            background: #e0850d;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo">
                <a href="/forum_copilot/index.php">
                    <div class="logo-circle">UCBC</div>
                </a>
            </div>
            <nav class="nav-links">
                <a href="/forum_copilot/auth/login.php">Login</a>
                <a href="/forum_copilot/auth/register.php">Register</a>
            </nav>
        </div>
    </header>
    
    <div class="container landing-page">
        <div class="landing-logo">
            <span class="landing-logo-text">UCBC</span>
        </div>
        <h1 class="landing-title">UCBCchat</h1>
        <p class="landing-subtitle">Welcome to UCBC Chat Application</p>
        
        <p class="landing-redirect-msg"><?php echo htmlspecialchars($redirectMessage); ?></p>
        
        <div class="landing-buttons">
            <?php if($isLoggedIn): ?>
                <a href="dashboard.php" class="landing-btn landing-btn-primary">Go to Dashboard</a>
            <?php else: ?>
                <a href="auth/login.php" class="landing-btn landing-btn-primary">Login</a>
                <a href="auth/register.php" class="landing-btn landing-btn-secondary">Register</a>
            <?php endif; ?>
        </div>
    </div>
    
    <footer>
        <p>&copy; 2024 UCBC Chat Application</p>
    </footer>
    
    <script>
        // Redirect after 2 seconds
        setTimeout(function() {
            window.location.href = '<?php echo $redirectUrl; ?>';
        }, 2000);
    </script>
</body>
</html>
