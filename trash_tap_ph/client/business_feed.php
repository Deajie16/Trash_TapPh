<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
.app {
  background: #fff;
  min-height: 100vh;
  border-radius: 30px;
  overflow: hidden;
}

.header-light {
  background: #32CD32;
  padding: 20px;
  border-bottom-left-radius: 24px;
  border-bottom-right-radius: 24px;
}

.back-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: none;
  background: #43a047;
  color: #fff;
  font-size: 18px;
}

.header-light h2 {
  margin: 0;
  font-size: 18px;
}


.content {
  padding: 20px;
  margin-top: 16px; 
}


.feed-card {
  padding: 16px;
  border-radius: 22px;
  margin-bottom: 18px;
}

.feed-card.yellow {
  background: linear-gradient(#fff, #ffe8a1);
}

.feed-card.green {
  background: linear-gradient(#e8f5e9, #66bb6a);
}

.feed-card h3 {
  text-align: center;
  margin-bottom: 14px;
  font-size: 16px;
}

.avatar-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.avatar {
  text-align: center;
  font-size: 11px;
}

.avatar img {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 4px;
}

.avatar.more {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: #ffd88a;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: bold;
}

/* CTA BUTTON */
.btn {
  margin-top: 20px;
  width: 100%;
  padding: 16px;
  border-radius: 28px;
  border: none;
  background: #43a047;
  color: #fff;
  font-size: 16px;
  font-weight: 600;
}
</style>

<div class="app">

  <div class="header-light">
    <button class="back-btn" onclick="history.back()">
      ←
    </button>
    <h2>Business Feed</h2>
  </div>

  <div class="content">


    <div class="feed-card yellow">
      <h3>Household</h3>
      <div class="avatar-row">
        <div class="avatar">
          <img src="../assets/images/people/peep1.png">
          <span>Yengko</span>
        </div>
        <div class="avatar">
          <img src="../assets/images/people/peep2.png">
          <span>Alexa</span>
        </div>
        <div class="avatar">
          <img src="../assets/images/people/peep3.png">
          <span>Chew</span>
        </div>
        <div class="avatar">
          <img src="../assets/images/people/peep4.png">
          <span>Reoja</span>
        </div>
        <div class="avatar more">•••</div>
      </div>
    </div>

    <div class="feed-card green">
      <h3>Market place</h3>
      <div class="avatar-row">
        <div class="avatar">
          <img src="../assets/images/people/pup1.png">
          <span>Kay’s Salad</span>
        </div>
        <div class="avatar">
          <img src="../assets/images/people/pup2.png">
          <span>Veggies</span>
        </div>
        <div class="avatar">
          <img src="../assets/images/people/pup3.png">
          <span>Fast Co.</span>
        </div>
        <div class="avatar">
          <img src="../assets/images/people/pup4.png">
          <span>Morgan’s</span>
        </div>
        <div class="avatar more">•••</div>
      </div>
    </div>


    <div class="feed-card green">
      <h3>Companies</h3>
      <div class="avatar-row">
        <div class="avatar">
          <img src="../assets/images/people/p1.png">
          <span>Eco-Garden</span>
        </div>
        <div class="avatar">
          <img src="../assets/images/people/p2.png">
          <span>Jordan & Co.</span>
        </div>
        <div class="avatar">
          <img src="../assets/images/people/p3.png">
          <span>Klean’s</span>
        </div>
        <div class="avatar">
          <img src="../assets/images/people/p4.png">
          <span>Farmer’s</span>
        </div>
        <div class="avatar more">•••</div>
      </div>
    </div>

    <button class="btn">Look for more</button>

  </div>
</div>