<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.choose-title{
    text-align:center;
    font-size:22px;
    font-weight:700;
    margin-bottom:30px;
    color:#1f2937;
}

.role-card{
    border-radius:28px;
    padding:20px;
    margin-bottom:24px;
    text-align:left;
}

.role-card img{
    width:100%;
    max-height:160px;
    object-fit:contain;
    margin-bottom:15px;
}

.role-title{
    font-size:20px;
    font-weight:700;
    margin-bottom:6px;
}

.role-desc{
    font-size:14px;
    color:#6b7280;
}

.role-business{
    background:#ffe08a;
}

.role-client{
    background:#9fd3b2;
}

.next-btn{
    margin-top:30px;
    width:100%;
    padding:14px;
    border-radius:14px;
    background:#2e7d32;
    color:white;
    font-size:16px;
    font-weight:600;
    border:none;
}
</style>

<div class="app">
<div class="content" style="padding:25px;margin-top:40px;">

<h2 class="choose-title">
Choose how you want<br>to use The Waste Basket
</h2>

<div class="role-card role-business"
     onclick="location.href='register.php?role=business'">
    <img src="../assets/images/marketplace/business.png" alt="Business">
    <div class="role-title">Business Partnerships</div>
</div>

    <div class="role-desc">
        The Waste Basket optimizes based on your usage, wants and needs.
        
    </div>

<div class="role-card role-client"
     onclick="location.href='register.php?role=client'">
    <img src="../assets/images/marketplace/business2.png" alt="Client">
    <div class="role-title">Client</div>
</div>

<button class="next-btn" onclick="location.href='login.php'">
Next
</button>

</div>
</div>