<?php
session_start();
require_once(__DIR__ . "/../config/auth_check.php");
require_once(__DIR__ . "/../config/db.php");

$user=$_SESSION['user_id'];

$stmt=$conn->prepare("SELECT * FROM appointments WHERE business_id=?");
$stmt->bind_param("i",$user);
$stmt->execute();
$result=$stmt->get_result();
?>

<link rel="stylesheet" href="../assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
.action-row{
    display:flex;
    justify-content:space-between;
    margin:25px 0;
}

.action-item{
    text-align:center;
    flex:1;
}

.action-circle{
    width:60px;
    height:60px;
    border-radius:50%;
    background:#e8f5e9;
    margin:auto;
    margin-bottom:8px;
}
.search-img {
    position: absolute;
    top: 20px;
    right: 20px;

    width: 42px;
    height: 42px;
    border-radius: 50%;
    overflow: hidden;
    cursor: pointer;
}
.search-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.header-green2 {
    position: relative;
    background: #2e7d32;
    padding: 25px;
    border-radius: 30px;
    width: 100%;
    box-sizing: border-box;
}

</style>

<div class="app">

<div class="header-green2">
    <img src = "../assets/images/profile/profile.png" alt="Profile" class="profile-img">
    <div class="search-img" onclick="location.href='search.php'"><img src = "../assets/images/icons/Group_59.png" alt="Search"></div>
    <h2>Business Dashboard</h2>
    <img src = "../assets/images/icons/darkgreen.jpg" alt="Card" class="logo"s>
</div>

<div class="action-row">
    <div class="action-item">
        <img src="../assets/images/profile/Group_15.png" alt="Appointments">
        <p>Appointments</p>
    </div>
    <div class="action-item">
        <img src="../assets/images/profile/Group_16.png" alt="Library">
        <p>Library</p>
    </div>
    <div class="action-item">
        <img src="../assets/images/profile/Group_17.png" alt="Client">
        <p>Client</p>
    </div>
    <div class="action-item">
        <img src="../assets/images/profile/Person-icon.png" alt="Profile">
        <p>Profile</p>
    </div>
</div>
<div class="content">

    <div class="business-card">
        <button class="btn" onclick="location.href='manage_appointments.php'">
            Manage Appointments
        </button>
    </div>

    <div class="business-card">
        <button class="btn" onclick="location.href='../notifications.php'">
            Check Notifications
        </button>
    </div>

</div>

<div class="nav">
    <a href="home.php"><span style="color:#2E7D32;">Home</span></a>
    <a href="my_partners.php"><span>Partners</span></a>
    <a href="statistics.php"><span>Statistics</span></a>
    <a href="profile.php"><span>Profile</span></a>
</div>

</div>

