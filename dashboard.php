<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: auth/login.php');
require_once 'config/database.php';

$user = $_SESSION['user'];
?>
<?php include 'includes/header.php'; ?>

<div class="dashboard_welcome">
    <h2>Bienvenue, <?=htmlspecialchars($user['name'])?> !</h2>
</div>

<?php include 'includes/footer.php'; ?>
