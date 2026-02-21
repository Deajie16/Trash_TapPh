<?php
session_start();
include("config/db.php");

$sender=$_SESSION['user_id'];
$receiver=$_GET['user'];

if($_SERVER["REQUEST_METHOD"]=="POST"){
$msg=$_POST['message'];

$stmt=$conn->prepare("INSERT INTO messages(sender_id,receiver_id,message) VALUES(?,?,?)");
$stmt->bind_param("iis",$sender,$receiver,$msg);
$stmt->execute();
}

$stmt=$conn->prepare("SELECT * FROM messages WHERE (sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?) ORDER BY sent_at");
$stmt->bind_param("iiii",$sender,$receiver,$receiver,$sender);
$stmt->execute();
$result=$stmt->get_result();
?>

<link rel="stylesheet" href="assets/css/style.css">

<div class="mobile">
<div class="header"><h2>Chat</h2></div>

<div class="card" style="height:400px; overflow-y:auto;">
<?php while($row=$result->fetch_assoc()){ ?>
<p><?= $row['message'] ?></p>
<?php } ?>
</div>

<form method="POST" class="card">
<input name="message" class="input">
<button class="btn">Send</button>
</form>
</div>
