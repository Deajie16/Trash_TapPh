<?php
require_once(__DIR__ . "/../config/auth_check.php");
?>

<link rel="stylesheet" href="../assets/css/style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
.graph-box{
    background:#f5f5f5;
    border-radius:25px;
    padding:20px;
    margin-bottom:20px;
}
.month-row{
    display:flex;
    justify-content:space-between;
    margin:15px 0;
}
.month-row span{
    padding:6px 12px;
    border-radius:15px;
}
.month-row .active{
    background:#2E7D32;
    color:white;
}
</style>

<div class="app">

<div class="header-green">
    <h2>Statistics</h2>
</div>

<div class="content">

<h3 style="text-align:center;">Current Gross Profit</h3>
<h1 style="text-align:center;font-size:30px;">₱83,754.00</h1>

<div class="graph-box">
    <canvas id="chart"></canvas>
</div>

<div class="month-row">
    <span>Oct</span>
    <span>Nov</span>
    <span>Dec</span>
    <span class="active">Jan</span>
    <span>Feb</span>
    <span>Mar</span>
</div>

<div class="card">
    <h3>Transaction</h3>
    <div style="display:flex;justify-content:space-between;">
        <p>JJ Fresh Fruits</p>
        <strong>₱5,886</strong>
    </div>
    <div style="display:flex;justify-content:space-between;">
        <p>Spot’s Dinery</p>
        <strong>₱30,130</strong>
    </div>
</div>

</div>

<div class="nav">
    <span>Home</span>
    <span>My Partners</span>
    <span style="color:#2E7D32;">Statistics</span>
    <span>Settings</span>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById("chart"),{
    type:'line',
    data:{
        labels:['Oct','Nov','Dec','Jan','Feb','Mar'],
        datasets:[{
            data:[20000,30000,25000,50000,45000,60000],
            borderColor:'#2E7D32',
            backgroundColor:'rgba(46,125,50,0.2)',
            fill:true,
            tension:0.4
        }]
    },
    options:{plugins:{legend:{display:false}},scales:{x:{display:false},y:{display:false}}}
});
</script>
