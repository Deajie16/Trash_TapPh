<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.app {
  position: relative;
  min-height: 100vh;
  background: #f2f2f2;
}

.app::before {
  content: "";
  position: absolute;
  inset: 12px;
  background: #ffffff;
  border-radius: 26px;
  z-index: 0;
}

.header-light {
  position: relative;
  z-index: 1;
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 20px 24px 8px;
}

.back-btn {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #2E7D32;
  border: none;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.back-btn img {
  width: 16px;
  height: 16px;
  filter: brightness(0) invert(1);
}

.header-title {
  font-size: 18px;
  font-weight: 600;
  line-height: 1.2;
  color: #1c1c1c;
}

.content {
  position: relative;
  z-index: 1;
  margin-top: 34px;        
  padding: 24px 24px 140px;
  font-size: 14px;
  line-height: 1.7;
}

.content p {
  margin-bottom: 16px;
}

.content ul {
  padding-left: 20px;
  margin: 16px 0 22px;
}

.content ul li {
  margin-bottom: 12px;
}

.bottom-cta {
  position: absolute;
  z-index: 1;
  left: 24px;
  right: 24px;
  bottom: 24px;
}

/* CTA button */
.bottom-cta button {
  width: 100%;
  padding: 16px;
  border-radius: 28px;
  border: none;
  font-size: 15px;
  font-weight: 600;
  color: #ffffff;
  cursor: pointer;
  background: linear-gradient(180deg, #66bb6a, #2e7d32);
}
</style>

<div class="app">


  <div class="header-light">
    <button class="back-btn" onclick="history.back()">
      <img src="../assets/images/profile/Path.png" alt="Back">
    </button>
    <div class="header-title">Benefits of Composting</div>
  </div>


  <div class="content">
    <p>
      Composting turns kitchen scraps into a powerful resource for the planet.
      Instead of letting food waste rot in landfills and release harmful methane gas,
      you can transform it into <strong>"black gold"</strong> for the earth.
    </p>

    <ul>
      <li><strong>Enriches Soil:</strong> Acts as a natural, chemical-free fertilizer.</li>
      <li><strong>Conserves Water:</strong> Helps soil retain moisture.</li>
      <li><strong>Reduces Emissions:</strong> Lowers your carbon footprint.</li>
      <li><strong>Saves Money:</strong> Free, nutrient-rich organic matter.</li>
    </ul>

    <p>
      At TRASH TAP PH, we make sustainable living easy. Whether you compost at home
      or let us collect it for you, every scrap helps build a greener Philippines.
    </p>
  </div>


  <div class="bottom-cta">
    <button onclick="location.href='../subscription.php'">
      Try our subscription plans!
    </button>
  </div>

</div>