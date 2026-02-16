<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: auth/login.php');
require_once 'config/database.php';

$faculty_id = $_GET['id'] ?? null;
if(!$faculty_id) die('Faculty missing');

//Logged user check
$user = $_SESSION['user'];
if($user['role']=='student' && $user['faculte_id'] != $faculty_id){
    die('Accès refusé : vous ne pouvez voir que votre propre faculté');
}

// fetch faculty
$fac = $pdo->prepare('SELECT * FROM facultes WHERE id=?');
$fac->execute([$faculty_id]);
$faculty = $fac->fetch();
if(!$faculty) die('Faculty not found');

// handle new topic
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['title'])){
    $stmt = $pdo->prepare('INSERT INTO topics(title,content,user_id,faculte_id,created_at) VALUES(?,?,?,?,NOW())');
    $stmt->execute([$_POST['title'], $_POST['content'], $_SESSION['user']['id'], $faculty_id]);
    header("Location: faculty.php?id=$faculty_id");
}

$topics = $pdo->prepare('SELECT t.*, u.name FROM topics t JOIN users u ON t.user_id=u.id WHERE t.faculte_id=? ORDER BY created_at DESC');
$topics->execute([$faculty_id]);
$topics = $topics->fetchAll();
?>
<?php include 'includes/header.php'; ?>
<div class="container">
    <h2>Faculté : <?=htmlspecialchars($faculty['nom_faculte'])?></h2>

    <div class="card new-topic">
        <h3>Start a New Topic</h3>
        <form class="topic-form" method="post">
            <div class="form-group">
                <label for="title">Title</label>
                <input id="title" type="text" name="title" required>
            </div>
            <div class="form-group">
                <label for="content">Content</label>
                <textarea id="content" name="content" rows="4" required></textarea>
            </div>
            <input type="submit" value="Post">
        </form>
    </div>

    <section class="topic-list">
    <?php foreach($topics as $t): ?>
        <article class="card topic-card">
            <h4><a href="topic.php?id=<?=$t['id']?>"><?=htmlspecialchars($t['title'])?></a></h4>
            <p class="meta">by <?=htmlspecialchars($t['name'])?> on <?=htmlspecialchars($t['created_at'])?></p>
            <?php if($_SESSION['user']['role']=='admin'): ?>
                <p class="admin-actions"><a href="#" onclick="confirmDelete('admin.php?delete_topic=<?=$t['id']?>')">Delete</a></p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
    </section>
</div>
<?php include 'includes/footer.php'; ?>
