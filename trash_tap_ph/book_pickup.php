<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Appointment Confirmed</title>

<style>
/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}

/* APP WRAPPER */
.app{
    max-width:420px;
    margin:auto;
    min-height:100vh;
    background:linear-gradient(180deg,#4f8f73 0%, #eaf6ef 80%);
    border-radius:28px;
    overflow:hidden;
    position:relative;
}

/* HEADER */
.header{
    background:#ffffff;
    padding:16px;
    display:flex;
    align-items:center;
    gap:12px;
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
    font-size:18px;
    text-decoration:none;
}

.header h2{
    font-size:16px;
    color:#4aa366;
    font-weight:600;
}

/* CONFIRMATION CARD */
.card-wrapper{
    padding:24px 16px;
}

.confirm-card{
    background:#9fd2b6;
    border-radius:22px;
    padding:24px 20px 28px;
    text-align:center;
    position:relative;
}

/* TOP TABS */
.confirm-card::before,
.confirm-card::after{
    content:"";
    position:absolute;
    top:-14px;
    width:22px;
    height:40px;
    background:#6bb68f;
    border-radius:6px;
}

.confirm-card::before{ left:70px; }
.confirm-card::after{ right:70px; }

/* PROFILE IMAGE */
.profile-pic{
    width:90px;
    height:90px;
    border-radius:50%;
    border:4px solid #cce9d9;
    object-fit:cover;
    margin:-70px auto 10px;
    display:block;
    background:#fff;
}

/* TEXT */
.confirm-card p{
    color:#2f5f4a;
    font-size:13px;
    margin-bottom:6px;
}

.time{
    font-size:36px;
    font-weight:700;
    color:#ffffff;
    margin:8px 0;
}

.address{
    font-size:12px;
    color:#2f5f4a;
    line-height:1.4;
    margin-bottom:10px;
}

.date{
    font-weight:700;
    color:#ffffff;
    letter-spacing:1px;
    margin-bottom:18px;
}

/* BUTTON */
.btn{
    display:inline-block;
    padding:14px 18px;
    background:#4aa366;
    color:#fff;
    border-radius:20px;
    font-size:14px;
    font-weight:600;
    text-decoration:none;
}

.btn:hover{
    background:#3c8a58;
}
</style>
</head>

<body>

<div class="app">

    <!-- HEADER -->
    <div class="header">
        <a href="javascript:history.back()" class="back-btn">←</a>
        <h2>Appointment Confirmed!</h2>
    </div>

    <!-- CONTENT -->
    <div class="card-wrapper">

        <div class="confirm-card">

            <img src="assets/images/people/female_1.png" class="profile-pic" alt="Profile">

            <p>We’ve got you</p>
            <p>confirmed for your pick-up appointment!</p>

            <div class="time">2:00 PM</div>

            <div class="address">
                Sambag 1, Bldg 2, floor 3, door 4,<br>
                J. Alcantara St. Cebu City 600
            </div>

            <div class="date">FRIDAY, JULY 29, 2025</div>

            <a href="business/manage_appointments.php" class="btn">
                Check booked appointments >>
            </a>

        </div>

    </div>

</div>

</body>
</html>