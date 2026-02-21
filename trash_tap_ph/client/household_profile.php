<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* PAGE */
.app {
    background:#fff;
    min-height:100vh;
    border-radius:30px;
    overflow:hidden;
}

/* HEADER */
.header {
    position:relative;
    padding:16px 20px;
    text-align:center;
    font-weight:600;
}

.back-btn {
    position:absolute;
    left:16px;
    top:50%;
    transform:translateY(-50%);
    width:36px;
    height:36px;
    border-radius:50%;
    background:#4aa366;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:18px;
}

/* CONTENT */
.content {
    background:#dff1e6;
    padding:20px;
    margin-top: 20px; 
}

/* PROFILE */
.profile {
    display:flex;
    align-items:center;
    gap:14px;
}

.profile img {
    width:56px;
    height:56px;
    border-radius:50%;
    border:3px solid #7cc89b;
}

hr {
    border:none;
    border-top:1px solid #bbb;
    margin:16px 0;
}

/* SECTION TITLES */
.section-title {
    color:#f4a000;
    font-size:13px;
    font-weight:600;
    margin-bottom:8px;
}

/* INFO ROW */
.info-row {
    display:flex;
    align-items:center;
    gap:10px;
    font-size:14px;
    margin-bottom:6px;
}

/* WASTE CARD */
.waste-card {
    background:linear-gradient(180deg,#8bcf9f,#1f7a3a);
    color:#fff;
    border-radius:14px;
    padding:16px;
    margin:16px 0;
    border: 2px solid #3a3a3a;       
    box-sizing: border-box;
}


.waste-card strong {
    display:block;
    font-size:16px;
    margin-bottom:6px;
}

/* PRICE CARD */
.price-card {
    background:#f8d978;
    border-radius:14px;
    padding:16px;
    margin-bottom:20px;
    border: 2px solid #3a3a3a;       
    box-sizing: border-box;
}

.price-card strong {
    font-size:22px;
}

/* BUTTONS */
.btn-row {
    display:flex;
    gap:14px;
}

.btn {
    flex:1;
    padding:14px;
    border-radius:22px;
    border:none;
    font-weight:600;
    background:#4aa366;
    color:#fff;
    text-align:center;
}
</style>

<div class="app">

    <div class="header">
        <div class="back-btn">←</div>
        Household
    </div>

    <div class="content">

        <div class="profile">
            <img src="../assets/images/people/female_1.png" alt="Profile">
            <strong>Bella Swift</strong>
        </div>

        <hr>

        <div class="section-title">Contact Information</div>
        <div class="info-row">📧 bellaswift@gmail.com</div>
        <div class="info-row">📞 +63-283-555-5217</div>
        <div class="info-row">📘 carm loponed</div>

        <hr>

        <div class="section-title">Description</div>
        <div class="info-row">👥 5 Person Household</div>

        <div class="waste-card">
            <strong>Waste Information &gt;&gt;</strong>
            pick up: every 2 weeks<br>
            type: kitchen waste
        </div>

        <div class="price-card">
            Amount proposed:<br>
            <strong>PHP 500.00</strong> per 100 kg
        </div>

        <div class="btn-row">
            <a href="chat.php" class="btn">Have a chat!</a>
            <a href="appointment.php" class="btn">Arrange an Appointment</a>
        </div>

    </div>
</div>