<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body {
  margin: 0;
  min-height: 100vh;
  background: #ececec;

  display: flex;
  justify-content: center;
  align-items: center;
}

.header-green {
  height: 100px;
  background: #2e7d32;
  color: white;

  display: grid;
  grid-template-columns: 42px 1fr 42px;
  align-items: center;

  padding: 0 20px;
  border-bottom-left-radius: 30px;
  border-bottom-right-radius: 30px;
}

.partner-banner{
    background:linear-gradient(135deg,#1B5E20,#2E7D32);
    padding:20px;
    border-radius:25px;
    color:white;
    margin-bottom:20px;
}
.partner-item{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}
.partner-left{
    display:flex;
    align-items:center;
}
.partner-icon{
    width:45px;
    height:45px;
    border-radius:50%;
    background:#c8e6c9;
    margin-right:12px;
}
.earning-box{
    background:#81c784;
    padding:20px;
    border-radius:25px;
    margin-top:20px;
}
.partners-header {
  position: relative; 
  background: #2e7d32;
  height: 120px;
  border-bottom-left-radius: 30px;
  border-bottom-right-radius: 30px;

  display: flex;
  align-items: center;
  justify-content: center;
}

.header-title {
  margin: 0;
  font-size: 18px;
}


.top-header h2 {
    font-size: 18px;
    font-weight: 600;
}


.back-btn img {
  width: 18px;
  height: 18px;
  filter: brightness(0);
}

.business-card {
    background: linear-gradient(135deg, #0b2e1a, #0f3f25, #1b6b3a);
    border-radius: 20px;
     padding: 20px;
    display: flex;
    gap: 15px;
    margin: 10px 20px;
    color: white;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}

.biz-logo {
    width: 70px;
    height: 70px;
    border-radius: 12px;
    background: white;
    object-fit: contain;
}

.biz-info h3 {
    font-size: 14px;
    margin-bottom: 8px;
}

.biz-stats {
    display: flex;
    gap: 20px;
}

.biz-stats span {
    font-size: 11px;
    opacity: 0.8;
}

.biz-stats strong {
    display: block;
    font-size: 14px;
}
.partner-list {
  padding: 20px;
  overflow-y: auto;
  flex: 1;
}

.header-left {
  left: 16px;
}

.header-title {
  color: white;
  font-size: 18px;
  font-weight: 600;
}


.icon-btn {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 0;
}

.partner-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 15px;
}

.partner-icon {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.partner-icon.green { background: #bfe5cf; }
.partner-icon.red { background: #f5c2c2; }
.partner-icon.blue { background: #0000FF; }

.partner-text {
    flex: 1;
    margin-left: 12px;
}

.partner-text span {
    font-size: 12px;
    color: #777;
}

.partner-amount {
    font-weight: 600;
}

.profile-btn {
  background: #f4c24f; 
}

.profile-btn img {
  width: 22px;
  height: 22px;
}
.arrow {
  background: #4caf75;
  filter: brightness(0); 
}
.app {
  width: 390px;          
  height: 844px;           
  background: #fff;
  border-radius: 30px;
  overflow: hidden;
  box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.app-wrapper {
  display: flex;
  flex-direction: column;
  height: 100%;
}
.section-title {
  font-size: 16px;
  font-weight: 600;
  margin: 10px 20px;
}

.monthly-earning {
  margin-top: 10px;
}

.earning-card {
  background: #93c9ad;
  border-radius: 20px;
  padding: 16px;
  margin: 0 16px 20px;
}

.earning-amount {
  font-size: 14px;
  margin-bottom: 12px;
  color: #083b2b;
}

.earning-bar {
  position: relative;
  height: 6px;
  background: #ffffff;
  border-radius: 4px;
  overflow: hidden;
}

.earning-fill {
  height: 100%;
  background: #1e88e5;
  border-radius: 4px;
}

.earning-knob {
  position: absolute;
  top: 50%;
  left: 70%;
  width: 14px;
  height: 14px;
  background: #ffffff;
  border: 3px solid #1e88e5;
  border-radius: 50%;
  transform: translate(-50%, -50%);
}

.earning-labels {
  display: flex;
  justify-content: space-between;
  font-size: 11px;
  margin-top: 10px;
  color: #0f3f25;
}
</style>

<body>
<div class="app">
    <div class="app-wrapper">

<div class="header-green">
  <button class="icon-btn back-btn">
    <img src="../assets/images/profile/Path.png" alt="Back">
  </button>

  <h2 class="header-title">      My Partners</h2>

  <button class="icon-btn profile-btn">
    <img src="../assets/images/profile/Person-icon2.png" alt="Profile">
  </button>
</div>
    
<div class="business-card">
    <img src="../assets/images/marketplace/logo_1.png" class="biz-logo">

    <div class="biz-info">
        <h3>Garbage Hauling Services</h3>
        <div class="biz-stats">
            <div>
                <span>Partnerships</span>
                <strong>10</strong>
            </div>
            <div>
                <span>Clientele</span>
                <strong>986</strong>
            </div>
        </div>
    </div>
</div>
<div class="partner-list">
    <div class="partner-item">
        <div class="partner-icon green">🍓</div>
        <div class="partner-text">
            <strong>JJ Fresh Fruits</strong>
            <span>Market</span>
        </div>
        <div class="partner-amount">₱5,886</div>
    </div>

    <div class="partner-item">
        <div class="partner-icon red">🍎</div>
        <div class="partner-text">
            <strong>Usman Technologies</strong>
            <span>Company</span>
        </div>
        <div class="partner-amount">₱80,900</div>
    </div>
    <div class="partner-item">
        <div class="partner-icon blue">♻️</div>
        <div class="partner-text">
            <strong>Spot's Dinery</strong>
            <span>Restaurant</span>
        </div>
        <div class="partner-amount">₱30,130</div>
    </div>
    <div class="partner-item">
        <div class="partner-icon green">🛒</div>
        <div class="partner-text">
            <strong>Gregory's Grocery atbp</strong>
            <span>Market</span>
        </div>
        <div class="partner-amount">₱18,528</div>
    </div>

</div>
<div class="monthly-earning">
  <h3 class="section-title">Monthly Earning Average</h3>

  <div class="earning-card">
    <div class="earning-amount">
      Amount: ₱139,589.69
    </div>

    <div class="earning-bar">
      <div class="earning-fill" style="width:70%;"></div>
      <div class="earning-knob"></div>
    </div>

    <div class="earning-labels">
      <span>₱0</span>
      <span>₱50,000</span>
      <span>₱100,000</span>
      <span>₱200,000</span>
    </div>
  </div>
</div>
<div class="nav">
    <a href="home.php"><span style="color:#2E7D32;">Home</span></a>
    <a href="my_partners.php"><span>Partners</span></a>
    <a href="statistics.php"><span>Statistics</span></a>
    <a href="settings.php"><span>Settings</span></a>
</div>
</body>