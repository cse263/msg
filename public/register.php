<?php require "../config/db.php"; ?>
<link rel="stylesheet" href="css/horror.css">

<div class="container">
<form method="post">
<input name="username" placeholder="Username">
<input name="email" placeholder="Email (@ark.com)">
<input name="mobile" placeholder="Mobile (10 digit)">
<input type="password" name="password" placeholder="Password">
<input name="question" placeholder="Security Question">
<input name="answer" placeholder="Answer">
<button name="reg">REGISTER</button><br>
<button>
<a href="index.php">login</a></button>
</form>

<?php
if(isset($_POST['reg'])){ 
    if(!preg_match('/@ark\.com$/',$_POST['email'])) die("Invalid domain");
    if(!preg_match('/^[0-9]{10}$/',$_POST['mobile'])) die("Invalid mobile");

    $sql = $pdo->prepare("INSERT INTO users
    (username,email,mobile,password_hash,security_question,security_answer_hash,role)
    VALUES (?,?,?,?,?,?,?)");
    $sql->execute([
        $_POST['username'],
        $_POST['email'],
        $_POST['mobile'],
        $_POST['password'],
        $_POST['question'],
        $_POST['answer'],
		'Admin'
    ]);
	/*$sql = $pdo->prepare("INSERT INTO users
    (username,email,mobile,password_hash,security_question,security_answer_hash,role)
    VALUES ("'".$_POST['username']."'", "'".$_POST['email']."'", "'".$_POST['mobile']."'", "'".$_POST['password']."'", "'".$_POST['question']."'", "'".$_POST['answer']."'", 'Admin')");
	print_r($sql);
    $sql->execute();*/
 echo "Registered ☠";
}
?>
</div>
