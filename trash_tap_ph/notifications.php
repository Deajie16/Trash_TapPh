<?php
require_once(__DIR__ . "/config/auth_check.php");
require_once(__DIR__ . "/config/db.php");

$user_id = $_SESSION['user_id'];

/* Get notifications */
$stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<div class="app">

<div class="header-green">
    <h2>Notifications</h2>
</div>

<div class="content">

<?php if($result->num_rows > 0){ ?>
    <?php while($row = $result->fetch_assoc()){ ?>
        <div class="card">
            <p><?= htmlspecialchars($row['message']) ?></p>
            <small style="color:#777;">
                <?= date("M d, Y h:i A", strtotime($row['created_at'])) ?>
            </small>
        </div>
    <?php } ?>
<?php } else { ?>
    <div class="card" style="text-align:center;">
        <p>No notifications yet.</p>
    </div>
<?php } ?>

</div>

<div class="nav">
    <a href="client/home.php"><span>Home</span></a>
    <a href="statistics.php"><span>Statistics</span></a>
    <a href="profile.php"><span>Profile</span></a>
    <a href="auth/logout.php"><span>Logout</span></a>
</div>

</div>
