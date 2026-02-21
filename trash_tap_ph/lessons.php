<?php
require_once(__DIR__ . "/config/auth_check.php");
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


<style>
.lesson-card{
    background:#f8f9fa;
    border-radius:20px;
    padding:15px;
    margin-bottom:15px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
}

.search-bar{
    margin:15px 0;
}

.search-bar input{
    width:100%;
    padding:12px;
    border-radius:20px;
    border:1px solid #ddd;
}
</style>

<div class="app">

<div class="stat-header">
    <h2>Compost Lessons</h2>
</div>

<div class="content">

    <!-- SEARCH -->
    <div class="search-bar">
        <input type="text" placeholder="Search lessons...">
    </div>

    <!-- LESSON LIST -->
    <div class="lesson-card">
        <h3>Benefits of Composting</h3>
        <p>Learn how composting turns food waste into nutrient-rich soil.</p>
        <button class="btn-primary">Read More</button>
    </div>

    <div class="lesson-card">
        <h3>Challenges of Composting</h3>
        <p>Understand common problems and how to solve them.</p>
        <button class="btn-primary">Read More</button>
    </div>

    <div class="lesson-card">
        <h3>What You Can Compost</h3>
        <p>Kitchen scraps, vegetable peels, and biodegradable waste.</p>
        <button class="btn-primary">Read More</button>
    </div>

    <div class="lesson-card">
        <h3>How to Make Compost Work</h3>
        <p>Step-by-step guide for creating healthy compost.</p>
        <button class="btn-primary">Read More</button>
    </div>

</div>

<div class="nav">
    <a href="client/dashboard.php"><span>Home</span></a>
    <a href="statistics.php"><span>Statistics</span></a>
    <a href="lessons.php"><span style="color:#2E7D32;font-weight:600;">Lessons</span></a>
    <a href="auth/logout.php"><span>Logout</span></a>
</div>

</div>
