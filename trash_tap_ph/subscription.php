<?php
require_once(__DIR__ . "/config/auth_check.php");
?>

<link rel="stylesheet" href="assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.app {
  background: #fff;
  min-height: 100vh;
  border-radius: 30px;
  overflow: hidden;
}

.hero {
  position: relative;
  height: 240px;
  background: url('/trash_tap_ph/assets/images/icons/pexels-daniel.png')
              center / cover no-repeat;
}


.hero::after {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.45);
}


.hero h1 {
  position: absolute;
  bottom: 24px;
  left: 20px;
  right: 20px;
  color: #fff;
  font-size: 22px;
  font-weight: 700;
  z-index: 2;
}


.content {
  padding: 24px;
}


.features {
  display: flex;
  gap: 10px;
  margin-top: 16px;
}

.feature-card {
  flex: 1;
  background: #2e7d32;
  color: #fff;
  padding: 14px 10px;
  border-radius: 16px;
  font-size: 12px;
  text-align: center;
  font-weight: 600;
}


.price-box {
  margin-top: 18px;
  border: 2px solid #43a047;
  border-radius: 18px;
  padding: 16px;
}

.price-box.secondary {
  border-color: #ccc;
}

.price-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.price-row h3 {
  margin: 0;
  font-size: 15px;
}

.price-row strong {
  font-size: 18px;
}

.price-sub {
  margin-top: 6px;
  font-size: 12px;
  color: #666;
}


.btn {
  margin-top: 22px;
  width: 100%;
  padding: 16px;
  border-radius: 28px;
  border: none;
  background: #43a047;
  color: #fff;
  font-size: 16px;
  font-weight: 600;
}

.footer-links {
  margin-top: 14px;
  text-align: center;
  font-size: 12px;
}
</style>

<div class="app">

  <div class="hero">
    <h1>Unlock premium features</h1>
  </div>

  <div class="content">

    <div class="features">
      <div class="feature-card">Improved<br>Conversions</div>
      <div class="feature-card">24/7 Customer<br>Support</div>
      <div class="feature-card">Daily<br>Updates</div>
    </div>

    <div class="price-box">
      <div class="price-row">
        <h3>12 months</h3>
        <strong>Php 2000</strong>
      </div>
      <div class="price-sub">
        7-day free trial &nbsp; Php 50/week
      </div>
    </div>

    <div class="price-box secondary">
      <div class="price-row">
        <h3>1 week</h3>
        <strong>Php 500</strong>
      </div>
    </div>

    <button class="btn" onclick="window.location.href='https://example.com'">Continue</button>

    <div class="footer-links">
      Restore Purchase | Terms of Use | Privacy Policy
    </div>

  </div>
</div>