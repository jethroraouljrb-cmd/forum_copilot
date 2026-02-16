<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: auth/login.php');
require_once 'config/database.php';

$user = $_SESSION['user'];
$success = false;

// student sends message to admin
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['message'])){
    $stmt = $pdo->prepare('INSERT INTO admin_messages(content,user_id,created_at) VALUES(?,?,NOW())');
    $stmt->execute([$_POST['message'], $user['id']]);
    $success = true;
}

// fetch student messages to admin
if($user['role']=='student'){
    $messages = $pdo->query('SELECT am.*, u.name FROM admin_messages am JOIN users u ON am.user_id=u.id WHERE am.user_id='.$user['id'].' ORDER BY am.created_at DESC LIMIT 50')->fetchAll();
} else {
    // admin sees all messages
    $messages = $pdo->query('SELECT am.*, u.name, u.email FROM admin_messages am JOIN users u ON am.user_id=u.id ORDER BY am.created_at DESC')->fetchAll();
}
?>
<?php include 'includes/header.php'; ?>

<?php if($user['role']=='student'): ?>
    <h2>Contact Admin</h2>
    
    <?php if($success): ?>
        <div class="success-msg">Votre message a été envoyé avec succès ✓</div>
    <?php endif; ?>
    
    <div class="card">
        <h3>Envoyez un message à l'administrateur</h3>
        <form method="post" class="contact-form">
            <textarea name="message" rows="4" placeholder="Écrivez votre message..." required></textarea><br>
            <input type="submit" value="Envoyer">
        </form>
    </div>
    
    <h3>Vos messages</h3>
    <?php foreach($messages as $m): ?>
        <div class="card">
            <p><?=nl2br(htmlspecialchars($m['content']))?></p>
            <p class="meta"><?=htmlspecialchars($m['created_at'])?></p>
        </div>
    <?php endforeach; ?>

<?php else: ?>
    <h2>Admin - Messages from Students</h2>
    
    <?php foreach($messages as $m): ?>
        <div class="card admin-msg">
            <p><strong><?=htmlspecialchars($m['name'])?></strong> (<?=htmlspecialchars($m['email'])?>)</p>
            <p><?=nl2br(htmlspecialchars($m['content']))?></p>
            <p class="meta">
                <?=htmlspecialchars($m['created_at'])?>
                <?php if(!$m['is_read']): ?><span class="badge">NEW</span><?php endif; ?>
            </p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<a href="dashboard.php" class="btn">Back to Dashboard</a>
<?php include 'includes/footer.php'; ?>