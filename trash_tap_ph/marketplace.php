<?php
require_once(__DIR__ . "/config/auth_check.php");
?>

<link rel="stylesheet" href="assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.market-item{
    background:#f8f9fa;
    padding:15px;
    border-radius:20px;
    margin-bottom:15px;
}
</style>

<div class="app">

<div class="stat-header">
    <h2>Marketplace</h2>
</div>

<div class="content">

    <div class="market-item">
        <h3>Organic Compost</h3>
        <p>₱500 per 100kg</p>
    </div>

    <div class="market-item">
        <h3>Recycling Services</h3>
        <p>₱800 per pickup</p>
    </div>

</div>

<div class="nav">
    <a href="client/dashboard.php"><span>Home</span></a>
</div>

</div>
e