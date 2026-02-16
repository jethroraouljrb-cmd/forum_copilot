<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: auth/login.php');
require_once 'config/database.php';

$user = $_SESSION['user'];
if(!$user['faculte_id']) die('Veuillez d\'abord choisir une façulté');

// get faculty name
$fac = $pdo->prepare('SELECT nom_faculte FROM facultes WHERE id=?');
$fac->execute([$user['faculte_id']]);
$faculty = $fac->fetch();

// fetch members of this faculty
$members = $pdo->query('SELECT id, name, email, photo, departement_id FROM users WHERE faculte_id='.$user['faculte_id'].' ORDER BY name')->fetchAll();

// fetch all departments for filter
$deps = $pdo->query('SELECT id, nom_departement FROM departements WHERE faculte_id='.$user['faculte_id'].' ORDER BY nom_departement')->fetchAll();
?>
<?php include 'includes/header.php'; ?>
<h2><?=htmlspecialchars($faculty['nom_faculte'])?> - Members</h2>

<a href="chat.php" class="btn">Back to Chat</a>

<div class="members-grid">
    <?php foreach($members as $m): ?>
        <div class="card member-card">
            <?php if($m['photo']): ?>
                <img src="<?=htmlspecialchars($m['photo'])?>" alt="<?=$m['name']?>" class="member-photo">
            <?php else: ?>
                <div class="member-photo-default">?</div>
            <?php endif; ?>
            <p class="member-name"><?=htmlspecialchars($m['name'])?></p>
            <p class="member-email"><?=htmlspecialchars($m['email'])?></p>
            <?php if($m['departement_id']): ?>
                <?php 
                    $d = $pdo->query('SELECT nom_departement FROM departements WHERE id='.$m['departement_id'])->fetch();
                    if($d): ?>
                        <p class="member-dept"><?=htmlspecialchars($d['nom_departement'])?></p>
                    <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>