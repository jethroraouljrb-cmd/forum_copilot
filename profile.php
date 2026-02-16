<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: auth/login.php');
require_once 'config/database.php';

$user = $_SESSION['user'];
$success = '';
$error = '';

// Handle profile update
if($_SERVER['REQUEST_METHOD']=='POST'){
    // Update name
    if(isset($_POST['update_name']) && !empty($_POST['name'])){
        $new_name = $_POST['name'];
        $stmt = $pdo->prepare('UPDATE users SET name=? WHERE id=?');
        $stmt->execute([$new_name, $user['id']]);
        $user['name'] = $new_name;
        $_SESSION['user'] = $user;
        $success = 'Nom mis à jour avec succès!';
    }
    
    // Update photo
    if(isset($_POST['update_photo']) && !empty($_FILES['photo']['name'])){
        $file = $_FILES['photo'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif'];
        if(in_array(strtolower($ext), $allowed) && $file['size'] < 5000000){
            // Delete old photo if exists and is not default
            if($user['photo'] && file_exists('../'.$user['photo'])){
                @unlink('../'.$user['photo']);
            }
            $photo = 'uploads/'.uniqid().'.'.$ext;
            move_uploaded_file($file['tmp_name'], '../'.$photo);
            
            $stmt = $pdo->prepare('UPDATE users SET photo=? WHERE id=?');
            $stmt->execute([$photo, $user['id']]);
            $user['photo'] = $photo;
            $_SESSION['user'] = $user;
            $success = 'Photo mise à jour avec succès!';
        } else {
            $error = 'Format de fichier non valide ou fichier trop volumineux (max 5MB)';
        }
    }
}

// Get faculty name
$faculty_name = '';
if($user['faculte_id']){
    $fac = $pdo->prepare('SELECT nom_faculte FROM facultes WHERE id=?');
    $fac->execute([$user['faculte_id']]);
    $faculty = $fac->fetch();
    $faculty_name = $faculty['nom_faculte'] ?? '';
}

// Get department name
$departement_name = '';
if($user['departement_id']){
    $dept = $pdo->prepare('SELECT nom_departement FROM departements WHERE id=?');
    $dept->execute([$user['departement_id']]);
    $departement = $dept->fetch();
    $departement_name = $departement['nom_departement'] ?? '';
}
?>
<?php include 'includes/header.php'; ?>
<h2>Mon Profil</h2>

<?php if($success): ?>
    <div class="success-msg"><?=htmlspecialchars($success)?></div>
<?php endif; ?>

<?php if($error): ?>
    <div class="error-msg" style="color:red; background:#ffe6e6; padding:10px; margin-bottom:15px; border-radius:4px;"><?=htmlspecialchars($error)?></div>
<?php endif; ?>

<div class="profile-container">
    <div class="profile-header">
        <div class="profile-photo">
            <?php if($user['photo']): ?>
                <img src="<?=htmlspecialchars($user['photo'])?>" alt="Photo de profil" class="profile-photo-img">
            <?php else: ?>
                <div class="profile-photo-default">
                    <?=strtoupper(substr($user['name'], 0, 1))?>
                </div>
            <?php endif; ?>
        </div>
        <div class="profile-info">
            <h3><?=htmlspecialchars($user['name'])?></h3>
            <p class="profile-email"><?=htmlspecialchars($user['email'])?></p>
            <p class="profile-role"><?=htmlspecialchars($user['role'] == 'admin' ? 'Administrateur' : 'Étudiant')?></p>
            <?php if($faculty_name): ?>
                <p class="profile-faculty"><?=htmlspecialchars($faculty_name)?></p>
            <?php endif; ?>
            <?php if($departement_name): ?>
                <p class="profile-departement"><?=htmlspecialchars($departement_name)?></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="profile-sections">
        <div class="profile-section">
            <h3>Modifier mon nom</h3>
            <form method="post">
                <label>Nouveau nom</label><br>
                <input type="text" name="name" value="<?=htmlspecialchars($user['name'])?>" required><br><br>
                <input type="submit" name="update_name" value="Enregistrer" class="btn-save">
            </form>
        </div>

        <div class="profile-section">
            <h3>Modifier ma photo</h3>
            <form method="post" enctype="multipart/form-data">
                <label>Sélectionner une photo</label><br>
                <input type="file" name="photo" accept="image/*"><br>
                <p class="help-text">Formats acceptés: JPG, PNG, GIF (max 5MB)</p><br>
                <input type="submit" name="update_photo" value="Téléverser" class="btn-save">
            </form>
        </div>

        <div class="profile-section">
            <h3>Changer de compte</h3>
            <p>Vous pouvez vous déconnecter et vous connecter avec un autre compte.</p>
            <a href="auth/logout.php" class="btn-switch-account">Se déconnecter</a>
        </div>
    </div>
</div>

<style>
.profile-container {
    max-width: 800px;
    margin: 0 auto;
}
.profile-header {
    display: flex;
    align-items: center;
    gap: 30px;
    padding: 30px;
    background: linear-gradient(135deg, var(--ucbc-green) 0%, #005528 100%);
    border-radius: 10px;
    margin-bottom: 30px;
    color: var(--ucbc-white);
}
.profile-photo {
    flex-shrink: 0;
}
.profile-photo-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--ucbc-yellow);
}
.profile-photo-default {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: var(--ucbc-white);
    color: var(--ucbc-green);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3em;
    font-weight: bold;
    border: 4px solid var(--ucbc-yellow);
}
.profile-info h3 {
    margin: 0 0 10px 0;
    font-size: 1.8em;
}
.profile-email {
    margin: 5px 0;
    opacity: 0.9;
}
.profile-role {
    margin: 5px 0;
    font-weight: bold;
    color: var(--ucbc-yellow);
}
.profile-faculty, .profile-departement {
    margin: 5px 0;
    opacity: 0.8;
    font-size: 0.9em;
}
.profile-sections {
    display: grid;
    gap: 20px;
}
.profile-section {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    border: 1px solid #ddd;
}
.profile-section h3 {
    margin-top: 0;
    color: var(--ucbc-green);
    border-bottom: 2px solid var(--ucbc-yellow);
    padding-bottom: 10px;
    margin-bottom: 20px;
}
.profile-section input[type="text"],
.profile-section input[type="file"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}
.help-text {
    font-size: 0.85em;
    color: #666;
    margin: 5px 0 0 0;
}
.btn-save {
    background: var(--ucbc-green);
    color: var(--ucbc-white);
    border: none;
    padding: 10px 25px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 1em;
    transition: background 0.3s;
}
.btn-save:hover {
    background: #005528;
}
.btn-switch-account {
    display: inline-block;
    background: var(--ucbc-yellow);
    color: var(--ucbc-dark);
    padding: 12px 30px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: background 0.3s;
}
.btn-switch-account:hover {
    background: #e0850d;
}
.error-msg {
    background: #ffe6e6;
    color: #cc0000;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}
@media (max-width: 600px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
