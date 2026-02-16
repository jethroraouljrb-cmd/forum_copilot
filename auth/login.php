<?php
require_once __DIR__.'/../config/database.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email=?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if($user && password_verify($password,$user['password'])){
        session_start();
        $_SESSION['user'] = $user;
        header('Location: ../dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}
?>
<?php include '../includes/header.php'; ?>
<metaname="viewport" content="width=device-width, initial-scale=1.0">
<h2>Login</h2>
<?php if(isset($error)) echo '<p style="color:red;">'.htmlspecialchars($error).'</p>'; ?>
<form method="post" class="login-form">
    <label>Email</label><br><input type="email" name="email" required><br>
    <label>Password</label><br><input type="password" name="password" required><br><br>
    <input type="submit" value="Login">
</form>
<?php include '../includes/footer.php'; ?>
