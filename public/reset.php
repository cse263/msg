<?php require "../config/db.php";
$u=$pdo->query("SELECT * FROM users WHERE id=".$_SESSION['reset'])->fetch();
if(password_verify($_POST['answer'],$u['security_answer_hash'])){
    $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?")
    ->execute([password_hash($_POST['newpass'],PASSWORD_DEFAULT),$u['id']]);
    echo "Password Changed ☠";
}
