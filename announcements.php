<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: auth/login.php');
require_once 'config/database.php';

// post new announcement (admin only)
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['content']) && $_SESSION['user']['role']=='admin'){
    $stmt = $pdo->prepare('INSERT INTO announcements(content,user_id,created_at) VALUES(?,?,NOW())');
    $stmt->execute([$_POST['content'], $_SESSION['user']['id']]);
    header('Location: announcements.php');
    exit;
}

// fetch announcements
$announcements = $pdo->query('SELECT a.*, u.name FROM announcements a JOIN users u ON a.user_id=u.id ORDER BY created_at DESC')->fetchAll();
?>
<?php include 'includes/header.php'; ?>
<h2>Announcements</h2>

<?php if($_SESSION['user']['role']=='admin'): ?>
    <div class="card">
        <h3>Post a new announcement</h3>
        <form method="post">
            <textarea name="content" rows="4" required></textarea><br>
            <input type="submit" value="Send">
        </form>
    </div>
<?php endif; ?>

<?php foreach($announcements as $a): ?>
    <div class="card">
        <p><?=nl2br(htmlspecialchars($a['content']))?></p>
        <p class="meta">by <?=htmlspecialchars($a['name'])?> on <?=htmlspecialchars($a['created_at'])?></p>
    </div>
<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>