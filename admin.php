<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin') die('Access denied');
require_once 'config/database.php';

// delete actions
if(isset($_GET['delete_user'])){
    $pdo->prepare('DELETE FROM users WHERE id=?')->execute([$_GET['delete_user']]);
    header('Location: admin.php');
}
if(isset($_GET['delete_topic'])){
    $pdo->prepare('DELETE FROM topics WHERE id=?')->execute([$_GET['delete_topic']]);
    header('Location: admin.php');
}
if(isset($_GET['delete_reply'])){
    $pdo->prepare('DELETE FROM replies WHERE id=?')->execute([$_GET['delete_reply']]);
    header('Location: admin.php');
}

$users = $pdo->query('SELECT u.*, f.nom_faculte AS faculte_name, d.nom_departement AS departement_name 
    FROM users u 
    LEFT JOIN facultes f ON u.faculte_id=f.id 
    LEFT JOIN departements d ON u.departement_id=d.id')->fetchAll();

$topics = $pdo->query('SELECT t.*, u.name FROM topics t JOIN users u ON t.user_id=u.id')->fetchAll();
$replies = $pdo->query('SELECT r.*, u.name FROM replies r JOIN users u ON r.user_id=u.id')->fetchAll();
?>
<?php include 'includes/header.php'; ?>
<h2>Admin Dashboard</h2>
<h3>Users</h3>
<table border="1" width="100%">
    <tr><th>ID</th><th>Name</th><th>Email</th><th>Faculté</th><th>Département</th><th>Role</th><th>Action</th></tr>
    <?php foreach($users as $u): ?>
        <tr>
            <td><?=$u['id']?></td>
            <td><?=htmlspecialchars($u['name'])?></td>
            <td><?=htmlspecialchars($u['email'])?></td>
            <td><?=htmlspecialchars($u['faculte_name'] ?? '')?></td>
            <td><?=htmlspecialchars($u['departement_name'] ?? '')?></td>
            <td><?=$u['role']?></td>
            <td><?php if($u['role']!='admin'): ?><a href="#" onclick="confirmDelete('admin.php?delete_user=<?=$u['id']?>')">Delete</a><?php endif; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Topics</h3>
<table border="1" width="100%">
    <tr><th>ID</th><th>Title</th><th>Author</th><th>Action</th></tr>
    <?php foreach($topics as $t): ?>
        <tr>
            <td><?=$t['id']?></td>
            <td><?=htmlspecialchars($t['title'])?></td>
            <td><?=htmlspecialchars($t['name'])?></td>
            <td><a href="#" onclick="confirmDelete('admin.php?delete_topic=<?=$t['id']?>')">Delete</a></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Replies</h3>
<table border="1" width="100%">
    <tr><th>ID</th><th>Topic ID</th><th>Content</th><th>Author</th><th>Action</th></tr>
    <?php foreach($replies as $r): ?>
        <tr>
            <td><?=$r['id']?></td>
            <td><?=$r['topic_id']?></td>
            <td><?=htmlspecialchars($r['content'])?></td>
            <td><?=htmlspecialchars($r['name'])?></td>
            <td><a href="#" onclick="confirmDelete('admin.php?delete_reply=<?=$r['id']?>')">Delete</a></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>
