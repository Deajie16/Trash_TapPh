<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.search-bar{
    margin-bottom:20px;
}
.search-bar input{
    width:100%;
    padding:12px;
    border-radius:20px;
    border:1px solid #ddd;
}
.search-item{
    display:flex;
    align-items:center;
    margin-bottom:15px;
}
.search-icon{
    width:45px;
    height:45px;
    border-radius:50%;
    background:#c8e6c9;
    margin-right:12px;
}
</style>

<div class="app">

<div class="header-green">
    <h2>Searches</h2>
</div>

<div class="content">

<div class="search-bar">
    <input placeholder="Search">
</div>

<div class="search-item">
    <div class="search-icon"></div>
    <div>
        <strong>Jollibee</strong>
        <p style="color:#777;">Fast Food Chain</p>
    </div>
</div>

<div class="search-item">
    <div class="search-icon"></div>
    <div>
        <strong>A&K Crafts</strong>
        <p style="color:#777;">Store</p>
    </div>
</div>

<div class="search-item">
    <div class="search-icon"></div>
    <div>
        <strong>Calulut Groceries</strong>
        <p style="color:#777;">Super Market</p>
    </div>
</div>

</div>

</div>
