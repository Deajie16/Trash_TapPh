<?php
require_once(__DIR__ . "/config/auth_check.php");
require_once(__DIR__ . "/config/db.php");

$user_id = $_SESSION['user_id'];
$selectedMonth = $_GET['month'] ?? date('m');
$categoryFilter = $_GET['category'] ?? '';

/* Check premium */
$stmtUser = $conn->prepare("SELECT is_premium FROM users WHERE id=?");
$stmtUser->bind_param("i",$user_id);
$stmtUser->execute();
$userData = $stmtUser->get_result()->fetch_assoc();

/* Premium lock */
if($userData['is_premium'] == 0){
?>
<link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<div class="app">
<div class="stat-header">
    <h2>Statistics</h2>
</div>

<div class="content" style="display:flex;justify-content:center;align-items:center;">
    <div class="card premium-lock">
        <h3>Premium Required 🔒</h3>
        <p>Upgrade to unlock advanced analytics</p>
        <a href="subscription.php">
            <button class="btn-primary">Upgrade Now</button>
        </a>
    </div>
</div>
</div>
<?php
exit;
}

/* Build query */
$query = "
SELECT * FROM transactions 
WHERE user_id=? 
AND MONTH(created_at)=?
";

if($categoryFilter != ''){
    $query .= " AND category=?";
}

$query .= " ORDER BY created_at DESC";

$stmt = $conn->prepare($query);

if($categoryFilter != ''){
    $stmt->bind_param("iis", $user_id, $selectedMonth, $categoryFilter);
} else {
    $stmt->bind_param("ii", $user_id, $selectedMonth);
}

$stmt->execute();
$transactions = $stmt->get_result();

/* Graph data */
$graphStmt = $conn->prepare("
SELECT MONTH(created_at) as month, SUM(amount) as total 
FROM transactions 
WHERE user_id=? 
GROUP BY MONTH(created_at)
ORDER BY MONTH(created_at)
");
$graphStmt->bind_param("i",$user_id);
$graphStmt->execute();
$graphData = $graphStmt->get_result();

$months=[];
$totals=[];

while($row=$graphData->fetch_assoc()){
    $months[]=$row['month'];
    $totals[]=$row['total'];
}
?>

<link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<div class="app">

<div class="stat-header">
    <h2>Statistics</h2>
</div>

<div class="content">

<!-- Month Selector -->
<div class="month-row">
<?php
$monthNames=['01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'May','06'=>'Jun',
'07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Dec'];

foreach($monthNames as $num=>$name){
    $active = ($selectedMonth == $num) ? "active" : "";
    echo "<a href='?month=$num'><span class='$active'>$name</span></a>";
}
?>
</div>

<!-- Category Filter -->
<form method="GET">
    <input type="hidden" name="month" value="<?= $selectedMonth ?>">
    <select name="category" onchange="this.form.submit()" class="filter-select">
        <option value="">All Categories</option>
        <option value="Market">Market</option>
        <option value="Restaurant">Restaurant</option>
        <option value="Company">Company</option>
    </select>
</form>

<!-- Graph -->
<div class="card">
    <canvas id="chart"></canvas>
</div>

<!-- Transactions -->
<div class="stat-transaction-card">
<?php if($transactions->num_rows > 0){ ?>
    <?php while($row=$transactions->fetch_assoc()){
        $color="#2E7D32";
        if($row['category']=="Restaurant") $color="#ff9800";
        if($row['category']=="Company") $color="#2196f3";
    ?>
    <div class="stat-transaction-row">
        <div class="stat-left">
            <div class="stat-icon" style="background:<?= $color ?>"></div>
            <div class="stat-text">
                <strong><?= $row['category'] ?></strong>
                <p><?= date("M d, Y",strtotime($row['created_at'])) ?></p>
            </div>
        </div>
        <strong>₱<?= number_format($row['amount'],2) ?></strong>
    </div>
    <?php } ?>
<?php } else { ?>
    <p>No transactions.</p>
<?php } ?>
</div>

</div>

<div class="nav">
    <a href="client/dashboard.php"><span>Home</span></a>
    <a href="statistics.php"><span style="color:#2E7D32;font-weight:600;">Statistics</span></a>
    <a href="subscription.php"><span>Premium</span></a>
    <a href="auth/logout.php"><span>Logout</span></a>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let chart;

function loadChart(){
    chart = new Chart(document.getElementById("chart"),{
        type:'line',
        data:{
            labels: <?= json_encode($months) ?>,
            datasets:[{
                data: <?= json_encode($totals) ?>,
                borderColor:'#2E7D32',
                backgroundColor:'rgba(46,125,50,0.2)',
                fill:true,
                tension:0.4
            }]
        },
        options:{
            animation:{
                duration:1000
            },
            plugins:{legend:{display:false}},
            scales:{x:{display:false},y:{display:false}}
        }
    });
}

loadChart();

/* Real-time refresh every 10 seconds */
setInterval(()=>{
    location.reload();
},10000);
</script>
