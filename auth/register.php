<?php
require_once __DIR__.'/../config/database.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $faculte_id = $_POST['faculte_id'];
    $departement_id = $_POST['departement_id'];
    $photo = null;
    $role = 'student';
    
    // handle photo upload
    if(!empty($_FILES['photo']['name'])){
        $file = $_FILES['photo'];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif'];
        if(in_array(strtolower($ext), $allowed) && $file['size'] < 5000000){
            @mkdir('../uploads', 0755, true);
            $photo = 'uploads/'.uniqid().'.'.$ext;
            move_uploaded_file($file['tmp_name'], '../'.$photo);
        }
    }
    
    $stmt = $pdo->prepare('INSERT INTO users(name,email,password,role,faculte_id,departement_id,photo,created_at) VALUES(?,?,?,?,?,?,?,NOW())');
    $stmt->execute([$name,$email,$password,$role,$faculte_id,$departement_id,$photo]);
    header('Location: login.php');
}

// fetch faculties
$fac = $pdo->query('SELECT id,nom_faculte FROM facultes')->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<h2>Register</h2>
<form method="post" enctype="multipart/form-data">
    <label>Name</label><br><input type="text" name="name" required><br>
    <label>Email</label><br><input type="email" name="email" required><br>
    <label>Password</label><br><input type="password" name="password" required><br>
    <label>Photo</label><br><input type="file" name="photo" accept="image/*"><br>
    <label>Faculté</label><br>
    <select id="faculte" name="faculte_id" required>
        <option value="">-- choisir --</option>
        <?php foreach($fac as $f): ?>
            <option value="<?=htmlspecialchars($f['id'])?>"><?=htmlspecialchars($f['nom_faculte'])?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Département</label><br>
    <select id="departement" name="departement_id" required>
        <option value="">-- d'abord la faculté --</option>
    </select><br><br>
    <input type="submit" value="Register">
</form>
<?php include '../includes/footer.php'; ?>
