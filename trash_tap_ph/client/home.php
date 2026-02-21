<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.profile-img{
    width:55px;
    height:55px;
    border-radius:50%;
    object-fit:cover;
}

.banner{
    background:linear-gradient(135deg,#1B5E20,#2E7D32);
    color:white;
    padding:20px;
    border-radius:25px;
    margin-top:-50px;
}

.stat-row{
    display:flex;
    justify-content:space-between;
    margin-top:15px;
}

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
.transaction{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}
.transaction-left{
    display:flex;
    align-items:center;
}
.transaction-icon{
    width:45px;
    height:45px;
    border-radius:50%;
    background:#c8e6c9;
    margin-right:12px;
}
</style>

<div class="app">

<div class="header-green">
    <div style="display:flex;align-items:center;">
        <img src="../assets/images/profile/profile.png" class="profile-img">
        <div style="margin-left:10px;">
            <small>Welcome back,</small>
            <h2>Ajie Tizon</h2>
        </div>
    </div>
</div>

<div class="content">

<div class="banner">
    <h3>Garbage Hauling Services</h3>
    <div class="stat-row">
        <div>
            <strong>10</strong>
            <p>Partnerships</p>
        </div>
        <div>
            <strong>986</strong>
            <p>Client</p>
        </div>
    </div>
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

<div class="card">
    <div style="display:flex;justify-content:space-between;">
        <h3>Transaction</h3>
        <span style="color:#2E7D32;">See All</span>
    </div>

    <div class="transaction">
        <div class="transaction-left">
            <div class="transaction-icon"></div>
            <div>
                <strong>Spot’s Dinery</strong>
                <p style="color:#777;">Restaurant</p>
            </div>
        </div>
        <strong>₱30,130</strong>
    </div>

    <div class="transaction">
        <div class="transaction-left">
            <div class="transaction-icon"></div>
            <div>
                <strong>Gregory’s Grocery atbp</strong>
                <p style="color:#777;">Market</p>
            </div>
        </div>
        <strong>₱18,528</strong>
    </div>

</div>

</div>

<div class="nav">
    <a href="home.php"><span style="color:#2E7D32;">Home</span></a>
    <a href="my_partners.php"><span>My Partners</span></a>
    <a href="statistics.php"><span>Statistics</span></a>
    <a href = "settings.php"><span>Settings</span></a>
</div>

</div>
