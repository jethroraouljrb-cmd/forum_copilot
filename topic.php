<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: auth/login.php');
require_once 'config/database.php';

$topic_id = $_GET['id'] ?? null;
if(!$topic_id) die('Topic missing');

// fetch topic
$tq = $pdo->prepare('SELECT t.*, u.name FROM topics t JOIN users u ON t.user_id=u.id WHERE t.id=?');
$tq->execute([$topic_id]);
$topic = $tq->fetch();
if(!$topic) die('Topic not found');
// ensure student sees only own faculty
if($_SESSION['user']['role']=='student' && $topic['faculte_id'] != $_SESSION['user']['faculte_id']){
    die('Accès refusé');
}

// new reply
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['content'])){
    $stmt = $pdo->prepare('INSERT INTO replies(content,user_id,topic_id,created_at) VALUES(?,?,?,NOW())');
    $stmt->execute([$_POST['content'], $_SESSION['user']['id'], $topic_id]);
    header("Location: topic.php?id=$topic_id");
}

$replies = $pdo->prepare('SELECT r.*, u.name FROM replies r JOIN users u ON r.user_id=u.id WHERE topic_id=? ORDER BY created_at');
$replies->execute([$topic_id]);
$replies = $replies->fetchAll();
?>
<?php include 'includes/header.php'; ?>
<h2><?=htmlspecialchars($topic['title'])?></h2>
<p><?=nl2br(htmlspecialchars($topic['content']))?></p>
<p>by <?=htmlspecialchars($topic['name'])?> on <?=htmlspecialchars($topic['created_at'])?>
<?php if($_SESSION['user']['role']=='admin'): ?> | <a href="#" onclick="confirmDelete('admin.php?delete_topic=<?=$topic['id']?>')">Delete</a><?php endif; ?></p>
<hr>
<h3>Replies</h3>
<?php foreach($replies as $r): ?>
    <div class="card">
        <p><?=nl2br(htmlspecialchars($r['content']))?></p>
        <p>by <?=htmlspecialchars($r['name'])?> on <?=htmlspecialchars($r['created_at'])?>
        <?php if($_SESSION['user']['role']=='admin'): ?> | <a href="#" onclick="confirmDelete('admin.php?delete_reply=<?=$r['id']?>')">Delete</a><?php endif; ?></p>
    </div>
<?php endforeach; ?>

<div class="card">
    <h3>Add a reply</h3>
    <form method="post">
        <textarea name="content" rows="3" required></textarea><br>
        <input type="submit" value="Reply">
    </form>
</div>
<?php include 'includes/footer.php'; ?>
