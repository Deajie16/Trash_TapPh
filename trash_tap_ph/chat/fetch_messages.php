<?php
require_once(__DIR__ . "/../config/auth_check.php");
require_once(__DIR__ . "/../config/db.php");

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM messages ORDER BY created_at ASC");
$stmt->execute();
$result = $stmt->get_result();

while($row=$result->fetch_assoc()){
    $side = ($row['sender_id']==$user_id) ? "chat-right" : "chat-left";
    echo "<div class='chat-bubble $side'>".htmlspecialchars($row['message'])."</div>";
}
?>
