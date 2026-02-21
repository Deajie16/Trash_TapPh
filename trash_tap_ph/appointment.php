<?php
require_once(__DIR__ . "/config/auth_check.php");
?>

<link rel="stylesheet" href="assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    background:#eaeaea;
    display:flex;
    justify-content:center;
    font-family:system-ui, sans-serif;
}

.app{
    width:100%;
    max-width:390px;
    min-height:100vh;
    background:#e4f4ea;
    border-radius:30px;
    overflow:hidden;
    position:relative;
}

/* HEADER */
.top-bar{
    height:60px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:600;
    color:#2f7d4a;
    position:relative;
}

.back-btn{
    position:absolute;
    left:16px;
    width:36px;
    height:36px;
    background:#4aa366;
    color:#fff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* MAP */
.map-wrapper{
    height:300px;
    width:100%;
    border-radius:0 0 30px 30px;
    overflow:hidden;
}

.map-wrapper iframe{
    width:100%;
    height:100%;
    border:0;
}

/* FLOATING CARD */
.pickup-card{
    background:#53a46f;
    margin:16px;
    border-radius:22px;
    padding:18px;
    display:flex;
    gap:14px;
    color:#fff;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

/* PROFILE */
.profile-pic{
    position:relative;
}

.profile-pic img{
    width:72px;
    height:72px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #fff;
}

.online-dot{
    position:absolute;
    bottom:6px;
    right:6px;
    width:14px;
    height:14px;
    background:#2ecc71;
    border-radius:50%;
    border:2px solid #53a46f;
}

/* TEXT */
.card-info h3{
    margin:0;
    font-size:16px;
}

.card-info small{
    font-size:11px;
    opacity:.9;
}

.address{
    font-size:12px;
    margin:8px 0 12px;
}

/* BUTTON */
.book-btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:20px;
    background:#3b8f5d;
    color:#fff;
    font-weight:600;
}
</style>

<div class="app">

    <!-- HEADER -->
    <div class="top-bar">
        <div class="back-btn">←</div>
        <span>THE WASTE BASKET</span>
    </div>

    <!-- MAP -->
    <div class="map-wrapper">
        <iframe 
            src="https://maps.google.com/maps?q=Cebu%20City&t=&z=14&ie=UTF8&iwloc=&output=embed"
            loading="lazy">
        </iframe>
    </div>

    <!-- FLOATING CARD -->
    <div class="pickup-card">
        <div class="profile-pic">
            <img src="assets/images/people/female_1.png">
            <span class="online-dot"></span>
        </div>

        <div class="card-info">
            <h3>Loponed Cram</h3>
            <small>HOUSEHOLD WASTE PICK UP</small>

            <p class="address">
                📍 Sambag 1, Bldg 2, floor 3, door 4,<br>
                J. Alcantara St. Cebu City 600
            </p>

            <button class="book-btn" onclick="location.href='book_pickup.php'">
            Book pick up now</button>
        </div>
    </div>

</div>