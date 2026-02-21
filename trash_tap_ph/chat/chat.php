<?php
require_once(__DIR__ . "/../config/auth_check.php");
require_once(__DIR__ . "/../config/db.php");

$user_id = $_SESSION['user_id'];

/* For demo: chat between first client & business */
$stmt = $conn->prepare("SELECT * FROM messages ORDER BY created_at ASC");
$stmt->execute();
$messages = $stmt->get_result();

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $msg = $_POST['message'];

    $stmtInsert = $conn->prepare("INSERT INTO messages(sender_id,receiver_id,message) VALUES(?,?,?)");
    $receiver = 1; // temporary demo
    $stmtInsert->bind_param("iis",$user_id,$receiver,$msg);
    $stmtInsert->execute();

    header("Location: chat.php");
}
?>
<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* APP */
.app{
  background:#fff;
  min-height:100vh;
  border-radius:30px;
  display:flex;
  flex-direction:column;
  overflow:hidden;
}

/* HEADER */
.chat-header{
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:14px 16px;
  border-bottom:1px solid #eee;
}

.chat-left-header{
  display:flex;
  align-items:center;
  gap:10px;
}

.back-btn{
  width:36px;
  height:36px;
  border-radius:50%;
  background:#4aa366;
  color:#fff;
  display:flex;
  align-items:center;
  justify-content:center;
  text-decoration:none;
  font-size:18px;
}

.chat-avatar{
  width:40px;
  height:40px;
  border-radius:50%;
}

.chat-name{
  font-weight:600;
  font-size:14px;
}

.chat-status{
  font-size:12px;
  color:#6fbf8f;
}

.chat-actions{
  font-size:18px;
  color:#4aa366;
}

/* CHAT BODY */
.chat-container{
  flex:1;
  padding:20px;
  overflow-y:auto;
  background:#fff;

  display:flex;
  flex-direction:column
}

.chat-bubble{
  max-width:70%;
  padding:12px 16px;
  border-radius:20px;
  margin-bottom:10px;
  font-size:13px;
}

.chat-left{
  background:#eee;
  align-self:flex-start;
}

.chat-right{
  background:#2E7D32;
  color:#fff;
  align-self:flex-end;
  text-align:left;
}

/* INPUT */
.chat-input{
  display:flex;
  align-items:center;
  padding:12px;
  border-top:1px solid #eee;
}

.chat-input input{
  flex:1;
  padding:12px;
  border-radius:20px;
  border:1px solid #ddd;
}

.send-btn{
  margin-left:10px;
  width:38px;
  height:38px;
  border-radius:50%;
  border:none;
  background:#4aa366;
  color:#fff;
  font-size:16px;
}
</style>
<div class="app">

  <!-- CHAT HEADER -->
  <div class="chat-header">
    <div class="chat-left-header">
      <a href="javascript:history.back()" class="back-btn">←</a>
      <img src="../assets/images/people/female_1.png" class="chat-avatar">
      <div>
        <div class="chat-name">Bella Swift</div>
        <div class="chat-status">Online</div>
      </div>
    </div>

    <div class="chat-actions">
      📞 🎥
    </div>
  </div>

  <!-- CHAT BODY -->
  <div class="chat-container">
    <?php while($row=$messages->fetch_assoc()){
      $side = ($row['sender_id']==$user_id) ? "chat-right" : "chat-left";
    ?>
      <div class="chat-bubble <?= $side ?>">
        <?= htmlspecialchars($row['message']) ?>
      </div>
    <?php } ?>
  </div>

  <!-- INPUT -->
  <form method="POST" class="chat-input">
    <input type="text" name="message" placeholder="Message" required>
    <button type="submit" class="send-btn">➤</button>
  </form>

</div>
