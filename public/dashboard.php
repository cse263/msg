<?php 
require "../config/db.php"; 
if(!isset($_SESSION['uid'])) header("Location:index.php");

// Fetch current user
$user = $pdo->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$_SESSION['uid']]);
$user = $user->fetch();
?>
<link rel="stylesheet" href="css/horror.css">

<div style="display:flex; gap:10px;">

<!-- Left: Registered Users -->
<div style="flex:1; border:2px solid red; padding:10px; max-height:500px; overflow:auto;">
<h3>Registered Users</h3>
<?php
$users=$pdo->query("SELECT id,username,email,role FROM users");
foreach($users as $u){
    echo "<p>".$u['username']." (".$u['role'].")</p>";
}
?>
</div>

<!-- Center: Notebook -->
<div style="flex:2; border:2px solid red; padding:10px;">
<h3>Notebook</h3>
<form method="post">
<textarea name="note" style="width:100%;height:150px;"></textarea>
<button name="save_note">Save Note</button>
</form>

<h4>Your Notes</h4>
<?php
if(isset($_POST['save_note'])){
    $pdo->prepare("INSERT INTO notes(user_id,note_text) VALUES(?,?)")
    ->execute([$_SESSION['uid'],$_POST['note']]);
}

$notes=$pdo->prepare("SELECT note_text FROM notes WHERE user_id=? ORDER BY id DESC");
$notes->execute([$_SESSION['uid']]);
foreach($notes as $n) echo "<p>".$n['note_text']."</p>";
?>
</div>

<!-- Right: File Upload & Messaging -->
<div style="flex:1; border:2px solid red; padding:10px; max-height:500px; overflow:auto;">
<h3>Upload File</h3>
<form method="post" enctype="multipart/form-data">
<input type="file" name="file">
<button name="upload_file">Upload</button>
</form>

<?php
if(isset($_POST['upload_file']) && isset($_FILES['file'])){
    $f=$_FILES['file'];
    $allowed=['image/jpeg','image/png','application/pdf'];
    if(in_array($f['type'],$allowed)){
        $path='uploads/'.time().'_'.$f['name'];
        move_uploaded_file($f['tmp_name'],$path);
        $pdo->prepare("INSERT INTO uploads(user_id,file_name,file_path) VALUES(?,?,?)")
        ->execute([$_SESSION['uid'],$f['name'],$path]);
        echo "<p>Uploaded ☠</p>";
    }else{ echo "<p>Invalid file type ☠</p>"; }
}

// Show uploaded files
echo "<h4>Uploaded Files</h4>";
$files=$pdo->prepare("SELECT file_name,file_path FROM uploads WHERE user_id=? ORDER BY id DESC");
$files->execute([$_SESSION['uid']]);
foreach($files as $f){
    $ext = pathinfo($f['file_name'], PATHINFO_EXTENSION);
    if(in_array($ext,['jpg','png'])) echo "<img src='".$f['file_path']."' style='width:100%;'><br>";
    else echo "<a href='".$f['file_path']."' target='_blank'>".$f['file_name']."</a><br>";
}
?>

<hr>
<h3>Send Message</h3>
<form method="post">
<select name="receiver_id">
<?php
$all_users=$pdo->query("SELECT id,username FROM users WHERE id!=".$_SESSION['uid']);
foreach($all_users as $au) echo "<option value='".$au['id']."'>".$au['username']."</option>";
?>
</select>
<textarea name="msg" placeholder="Type message"></textarea>
<button name="send_msg">Send</button>
</form>

<?php
if(isset($_POST['send_msg'])){
    $pdo->prepare("INSERT INTO messages(sender_id,receiver_id,message) VALUES(?,?,?)")
    ->execute([$_SESSION['uid'],$_POST['receiver_id'],$_POST['msg']]);
    echo "<p>Message sent ☠</p>";
}

// Show messages received
echo "<h4>Your Messages</h4>";
$msgs=$pdo->prepare("SELECT m.message,u.username FROM messages m JOIN users u ON u.id=m.sender_id WHERE m.receiver_id=? ORDER BY m.id DESC");
$msgs->execute([$_SESSION['uid']]);
foreach($msgs as $m) echo "<p><b>".$m['username'].":</b> ".$m['message']."</p>";
?>
</div>
</div>

<!-- Right Top Menu -->
<div style="margin-top:10px; text-align:right;">
<a href="profile.php">Profile</a> | 
<a href="change_password.php">Change Password</a> | 
<a href="logout.php">Logout</a>
</div>
