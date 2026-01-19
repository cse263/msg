<?php require "../config/db.php"; ?>
<link rel="stylesheet" href="css/horror.css">

<div class="container">
<h2>ARK CORPORATION</h2>

<form method="post">
<input name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<button name="login">LOGIN</button>
</form>

<a href="register.php">Registration</a> |
<a href="forgot.php">Forgot Password</a>

<?php
if(isset($_POST['login'])){
    $st = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $st->execute([$_POST['username']]);
    $u = $st->fetch();
    if($u && $_POST['password']==$u['password_hash']){
        $_SESSION['uid']=$u['id'];
        $_SESSION['role']=$u['role'];
        header("Location: dashboard.php");
    } else {
        echo "<p>Wrong Credentials ☠</p>";
    }
}
?>
</div>
