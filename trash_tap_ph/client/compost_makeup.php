<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.compost-card {
  padding: 20px;
}

.compost-card h3 {
  font-size: 16px;
  margin-bottom: 16px;
}

.donut-wrapper {
  position: relative;
  width: 180px;
  height: 180px;
  margin: 0 auto;
}

.donut-center {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.donut-center strong {
  font-size: 26px;
}

.donut-center span {
  font-size: 12px;
  color: #777;
}

.legend {
  display: flex;
  justify-content: space-around;
  margin-top: 16px;
  font-size: 12px;
}

.legend div {
  display: flex;
  align-items: center;
  gap: 6px;
}

.dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

.dot.nitrogen { background: #f5b942; }
.dot.potassium { background: #6edc9d; }
.dot.phosphorus { background: #ff6f9c; }
</style>

<div class="app">

<div class="compost-card">
  <h3>Compost Makeup</h3>

  <div class="donut-wrapper">
    <svg width="180" height="180" viewBox="0 0 180 180">
      <circle
        cx="90"
        cy="90"
        r="70"
        fill="none"
        stroke="#eee"
        stroke-width="14"
      />

      <circle
        cx="90"
        cy="90"
        r="70"
        fill="none"
        stroke="#f5b942"
        stroke-width="14"
        stroke-dasharray="110 440"
        stroke-linecap="round"
        transform="rotate(-90 90 90)"
      />

      <circle
        cx="90"
        cy="90"
        r="70"
        fill="none"
        stroke="#6edc9d"
        stroke-width="14"
        stroke-dasharray="90 460"
        stroke-dashoffset="-120"
        stroke-linecap="round"
        transform="rotate(-90 90 90)"
      />

      <circle
        cx="90"
        cy="90"
        r="70"
        fill="none"
        stroke="#ff6f9c"
        stroke-width="14"
        stroke-dasharray="240 310"
        stroke-dashoffset="-220"
        stroke-linecap="round"
        transform="rotate(-90 90 90)"
      />
    </svg>

    <div class="donut-center">
      <strong>55%</strong>
      <span>Compost makeup</span>
    </div>
  </div>

  <div class="legend">
    <div><span class="dot nitrogen"></span> Nitrogen</div>
    <div><span class="dot potassium"></span> Potassium</div>
    <div><span class="dot phosphorus"></span> Phosphorus</div>
  </div>
</div>

<div class="nav">
    <span>Home</span>
    <span>My Partners</span>
    <span style="color:#2E7D32;">Statistics</span>
    <span>Settings</span>
</div>

</div>
