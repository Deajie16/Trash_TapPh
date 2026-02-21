<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.page-header {
    display: flex;
    align-items: center;
    padding: 20px;
}

.back-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #c8e6c9;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
}

.page-title {
    font-size: 18px;
    font-weight: 600;
}

.section {
    padding: 0 20px;
    margin-bottom: 20px;
}

.section h4 {
    color: #2E7D32;
    font-size: 14px;
    margin-bottom: 8px;
}

.section p {
    font-size: 14px;
    line-height: 1.5;
}

.divider {
    height: 1px;
    background: #eee;
    margin: 20px;
}

.read-btn {
    margin: 30px 20px;
    width: calc(100% - 40px);
    padding: 14px;
    background: #2E7D32;
    color: #fff;
    border: none;
    border-radius: 25px;
    font-size: 16px;
    font-weight: 600;
}
</style>

<div class="app">

    <!-- Header -->
    <div class="page-header">
        <div class="back-btn" onclick="history.back()">←</div>
        <div class="page-title">Benefits of Composting</div>
    </div>

    <!-- Author -->
    <div class="section">
        <h4>Author/Publisher info</h4>
        <p>Written by the TRASH TAP PH Environmental Team.</p>
    </div>

    <div class="divider"></div>

    <!-- Keywords -->
    <div class="section">
        <h4>Keywords</h4>
        <p>
            Composting, Zero Waste PH, Organic Fertilizer,
            Sustainability, Trash Tap Tips
        </p>
    </div>

    <div class="divider"></div>

    <!-- Synopsis -->
    <div class="section">
        <h4>Synopsis</h4>
        <p>
            Ever wonder where your food scraps go after we pick them up?
            Composting is the secret to turning "trash" into "gold".
            By breaking down organic waste, you aren't just reducing landfill
            volume, you're creating nutrient-rich soil that helps Philippine
            gardens thrive. It's the ultimate way to close the loop on your
            household waste.
        </p>
    </div>

    <!-- Button -->
    <button class="read-btn" onclick="location.href='lesson_full.php'">
        Read More >
    </button>

</div>