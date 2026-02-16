<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: auth/login.php');
require_once 'config/database.php';

$user = $_SESSION['user'];

// Get list of faculties
if($user['role'] == 'student') {
    // Students can only create topics in their own faculty
    $stmt = $pdo->prepare('SELECT * FROM facultes WHERE id = ?');
    $stmt->execute([$user['faculte_id']]);
    $faculties = $stmt->fetchAll();
    $selected_faculty = $user['faculte_id'];
} else {
    // Admins and other users can see all faculties
    $faculties = $pdo->query('SELECT * FROM facultes')->fetchAll();
    $selected_faculty = $_POST['faculte_id'] ?? ($_GET['faculty'] ?? null);
}

// Handle new topic submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['title'])) {
    $faculte_id = $_POST['faculte_id'];
    
    // Verify student can only post to their own faculty
    if($user['role'] == 'student' && $faculte_id != $user['faculte_id']) {
        die('Accès refusé : vous ne pouvez poster que dans votre propre faculté');
    }
    
    $stmt = $pdo->prepare('INSERT INTO topics(title, content, user_id, faculte_id, created_at) VALUES(?, ?, ?, ?, NOW())');
    $stmt->execute([$_POST['title'], $_POST['content'], $_SESSION['user']['id'], $faculte_id]);
    
    $topic_id = $pdo->lastInsertId();
    header("Location: topic.php?id=$topic_id");
    exit;
}
?>
<?php include 'includes/header.php'; ?>
<div class="container">
    <h2>Créer un nouveau sujet</h2>
    
    <div class="card new-topic">
        <form class="topic-form" method="post">
            <div class="form-group">
                <label for="title">Titre</label>
                <input id="title" type="text" name="title" required>
            </div>
            
            <?php if($user['role'] != 'student'): ?>
            <div class="form-group">
                <label for="faculte_id">Faculté</label>
                <select id="faculte_id" name="faculte_id" required>
                    <?php foreach($faculties as $f): ?>
                        <option value="<?=$f['id']?>" <?=($selected_faculty == $f['id']) ? 'selected' : ''?>>
                            <?=htmlspecialchars($f['nom_faculte'] ?? $f['name'])?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php else: ?>
                <input type="hidden" name="faculte_id" value="<?=$user['faculte_id']?>">
                <p>Faculté: <?=htmlspecialchars($faculties[0]['nom_faculte'] ?? $faculties[0]['name'] ?? 'Votre faculté')?></p>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="content">Contenu</label>
                <textarea id="content" name="content" rows="6" required></textarea>
            </div>
            
            <input type="submit" value="Publier">
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
