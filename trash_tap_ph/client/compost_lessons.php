<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* HEADER */
.header-white{
    height:100px;
    background:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
    border-bottom:1px solid #eee;
}

.header-white h2{
    font-size:18px;
    font-weight:600;
}

.back-btn{
    position:absolute;
    left:16px;
    width:40px;
    height:40px;
    border-radius:50%;
    background:#4caf50;
    border:none;
    display:flex;
    align-items:center;
    justify-content:center;
}

.back-btn img{
    width:18px;
    filter:brightness(0) invert(1);
}

/* SEARCH */
.search-box{
    margin:20px;
}

.search-box input{
    width:100%;
    padding:12px 16px;
    border-radius:25px;
    border:none;
    background:#f3f3f3;
    font-size:14px;
}

/* LESSON LIST */
.lesson-item{
    display:flex;
    align-items:center;
    padding:14px 20px;
    border-bottom:1px solid #eee;
}

.lesson-icon{
    width:48px;
    height:48px;
    border-radius:50%;
    background:#e0f2e9;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-right:14px;
    flex-shrink:0;
}

.lesson-icon img{
    width:26px;
    height:26px;
}

.lesson-title{
    font-size:15px;
    font-weight:500;
    flex:1;
}

.lesson-active .lesson-title{
    color:#2E7D32;
    font-weight:600;
}

.check{
    width:18px;
    height:18px;
    border-radius:50%;
    background:#2E7D32;
    color:white;
    font-size:12px;
    display:flex;
    align-items:center;
    justify-content:center;
}
</style>

<div class="app">

    <!-- HEADER -->
    <div class="header-white">
        <button class="back-btn">
            <img src="../assets/images/icons/back.png" alt="Back">
        </button>
        <h2>Compost Lessons</h2>
    </div>

    <!-- SEARCH -->
    <div class="search-box">
        <input type="text" placeholder="Search">
    </div>

    <!-- LESSONS -->
    <div class="lesson-item lesson-active">
        <div class="lesson-icon">
            <img src="../assets/images/lessons/Rectangle_1.png">
        </div>
        <div class="lesson-title">Benefits of Composting</div>
        <div class="check">✓</div>
    </div>

    <div class="lesson-item">
        <div class="lesson-icon">
            <img src="../assets/images/lessons/Rectangle_2.png">
        </div>
        <div class="lesson-title">Challenges of Composting</div>
    </div>

    <div class="lesson-item">
        <div class="lesson-icon">
            <img src="../assets/images/lessons/Rectangle_3.png">
        </div>
        <div class="lesson-title">What You Can Compost</div>
    </div>

    <div class="lesson-item">
        <div class="lesson-icon">
            <img src="../assets/images/lessons/Rectangle_4.png">
        </div>
        <div class="lesson-title">How to Make Compost Work</div>
    </div>

    <div class="lesson-item">
        <div class="lesson-icon">
            <img src="../assets/images/lessons/Rectangle_5.png">
        </div>
        <div class="lesson-title">Fixing Compost Problems</div>
    </div>

    <div class="lesson-item">
        <div class="lesson-icon">
            <img src="../assets/images/lessons/Rectangle_6.png">
        </div>
        <div class="lesson-title">COMPOSTING EXPERIMENTS</div>
    </div>

</div>