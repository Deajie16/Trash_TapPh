<?php
require_once(__DIR__ . "/../config/auth_check.php");
require_once(__DIR__ . "/../config/db.php");

$business_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM appointments WHERE business_id=?");
$stmt->bind_param("i",$business_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<div class="app">

<div class="header-green">
    <h2>Manage Appointments</h2>
</div>

<div class="content">

<?php if($result->num_rows > 0){ ?>

    <?php while($row = $result->fetch_assoc()){ ?>
        <div class="card">
            <p><strong><?= htmlspecialchars($row['address']) ?></strong></p>
            <p style="color:#777; font-size:13px;">
                Waste: <?= htmlspecialchars($row['waste_type']) ?>
            </p>
            <p>Status: <?= htmlspecialchars($row['status']) ?></p>

            <?php if($row['status']=="Pending"){ ?>
                <form method="POST" action="manage_appointments.php">
                    <input type="hidden" name="confirm_id" value="<?= $row['id'] ?>">
                    <button class="btn" style="margin-top:10px;">
                        Confirm Appointment
                    </button>
                </form>
            <?php } ?>
        </div>
    <?php } ?>

<?php } else { ?>

    <div class="card" style="text-align:center;">
        <p>No appointments yet.</p>
    </div>

<?php } ?>

</div>

<div class="nav">
    <a href="home.php"><span style="color:#2E7D32;">Home</span></a>
    <a href="my_partners.php"><span>Partners</span></a>
    <a href="statistics.php"><span>Statistics</span></a>
    <a href="profile.php"><span>Profile</span></a>
</div>

</div>
