<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.chat-box{
    flex:1;
    padding:20px;
    overflow-y:auto;
}
.bubble-left{
    background:#f1f1f1;
    padding:10px 15px;
    border-radius:20px;
    margin-bottom:10px;
    width:70%;
}
.bubble-right{
    background:#2E7D32;
    color:white;
    padding:10px 15px;
    border-radius:20px;
    margin-bottom:10px;
    width:70%;
    margin-left:auto;
}
.chat-input{
    padding:15px;
    border-top:1px solid #eee;
}
.chat-input input{
    width:100%;
    padding:10px;
    border-radius:20px;
    border:1px solid #ddd;
}
</style>

<div class="app">

<div class="header-green">
    <h2>Message</h2>
</div>

<div class="chat-box">
    <div class="bubble-left">Hello sir!</div>
    <div class="bubble-right">Yes po! OTW na po rider.</div>
    <div class="bubble-left">TY!</div>
</div>

<div class="chat-input">
    <input placeholder="Type message...">
</div>

</div>
