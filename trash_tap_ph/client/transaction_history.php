<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.header-white {
  height: 90px;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 20px;
}

.header-title.dark {
  font-size: 18px;
  font-weight: 600;
  color: #111;
}

/* ICON BUTTONS */
.icon-btn {
  width: 42px;
  height: 42px;
  border-radius: 50%;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
}

.back-btn {
  background: #4caf50;
}

.back-btn img {
  width: 18px;
  filter: brightness(0);
}

.refresh-btn {
  background: #f4c24f;
}

.refresh-btn img {
  width: 20px;
}

/* SECTION HEADER */
.section-header {
  display: flex;
  justify-content: space-between;
  padding: 10px 20px;
}

.section-header h3 {
  margin: 0;
  font-size: 16px;
}

.see-all {
  font-size: 14px;
  color: #2e7d32;
}

/* TRANSACTION ITEMS */
.history-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 14px 20px;
  border-bottom: 1px solid #eee;
}

.history-left {
  display: flex;
  align-items: center;
}

.partner-icon {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: 12px;
  font-size: 18px;
}

.partner-icon.green { background: #bfe5cf; }
.partner-icon.red { background: #f5c2c2; }
.partner-icon.blue { background: #cfd9ff; }

.partner-text span {
  font-size: 12px;
  color: #888;
}

.amount {
  font-weight: 600;
}
</style>

<div class="app">

  <div class="header-white">
    <button class="icon-btn back-btn">
      <img src="../assets/images/profile/Path.png" alt="Back">
    </button>

    <h2 class="header-title dark">Transaction History</h2>

    <button class="icon-btn refresh-btn">
      <img src="../assets/images/icons/Group.png" alt="Refresh">
    </button>
  </div>

  <div class="content">

    <div class="section-header">
      <h3>This Month</h3>
      <span class="see-all">See All</span>
    </div>

    <div class="history-item">
      <div class="history-left">
        <div class="partner-icon green">🍓</div>
        <div class="partner-text">
          <strong>JJ Fresh Fruits</strong>
          <span>Market</span>
        </div>
      </div>
      <strong class="amount">₱5,886</strong>
    </div>

    <div class="history-item">
      <div class="history-left">
        <div class="partner-icon red">🍎</div>
        <div class="partner-text">
          <strong>Usman Technologies</strong>
          <span>Company</span>
        </div>
      </div>
      <strong class="amount">₱80,900</strong>
    </div>

    <div class="history-item">
      <div class="history-left">
        <div class="partner-icon blue">🍽️</div>
        <div class="partner-text">
          <strong>Spot’s Dinery</strong>
          <span>Restaurant</span>
        </div>
      </div>
      <strong class="amount">₱30,130</strong>
    </div>

  </div>

  <div class="nav">
    <a href="home.php"><span style="color:#2E7D32;">Home</span></a>
    <a href="my_partners.php"><span>Partners</span></a>
    <a href="statistics.php"><span>Statistics</span></a>
    <a href="settings.php"><span>Settings</span></a>
  </div>

</div>