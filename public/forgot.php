<?php require "../config/db.php"; ?>
<link rel="stylesheet" href="css/horror.css">

<div class="container">
<form method="post">
<input name="username" placeholder="Username">
<button name="check">NEXT</button>
</form>

<?php
if(isset($_POST['check'])){
    $u=$pdo->prepare("SELECT * FROM users WHERE username=?");
    $u->execute([$_POST['username']]);
    $u=$u->fetch();
    if($u){
        $_SESSION['reset']=$u['id'];
        echo "<form method='post' action='reset.php'>
        <p>{$u['security_question']}</p>
        <input name='answer'>
        <input type='password' name='newpass' placeholder='New Password'>
        <button>RESET</button>
        </form>";
    }
}
?>
</div>
