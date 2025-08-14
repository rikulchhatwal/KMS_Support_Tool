<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>KMS 2025–26 Dashboard – PUNSUP</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        body { margin: 0; padding: 0; }
        .sidebar {
            width: 200px;
            height: 100vh;
            position: fixed;
            background-color: #0056b3;
            color: white;
            padding-top: 30px;
        }
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #004494;
        }
        .topbar {
            margin-left: 200px;
            background-color: #007bff;
            color: white;
            padding: 15px;
            font-size: 20px;
        }
        .main-content {
            margin-left: 200px;
            padding: 20px;
        }
        .dash-box {
            padding: 20px;
            color: white;
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0;
        }
        .bg-green { background-color: #28a745; }
        .bg-blue { background-color: #17a2b8; }
        .bg-yellow { background-color: #ffc107; }
        .bg-red { background-color: #dc3545; }
    </style>
</head>
<body>

<div class="sidebar">
    <h4 class="text-center">PUNSUP</h4>
    <a href="punsup_home.php">Dashboard</a>
    <a href="mid_finder_kms.php">MID Finder</a>
    <a href="upload_breakup_kms.php">Upload Breakup</a>
    <a href="suggestion_kms.php">Suggestion Tool</a>
    <a href="adjust_lifting_kms.php">Adjust Lifting</a>
    <a href="adjust_purchase_kms.php">Adjust Purchase</a>
    <a href="undo_changes_kms.php">Undo Changes</a>
    <a href="history_kms.php">View History</a>
    <a href="export_report_kms.php">Export Report</a>
</div>

<div class="topbar">
    Punjab State Civil Supplies Corporation Limited – KMS 2025–26 Dashboard
</div>

<div class="main-content">
<?php
$totals = array('day_pur' => 0, 'day_arrival' => 0, 'day_lif_ps' => 0, 'day_lif_ls' => 0);

$q1 = $conn->query("SELECT SUM(day_pur) AS pur, SUM(day_arrival) AS arr, SUM(day_lif) AS lif FROM purchase_status WHERE YEAR(date) IN (2025,2026)");
if ($q1 && $r1 = $q1->fetch_assoc()) {
    $totals['day_pur'] = $r1['pur'];
    $totals['day_arrival'] = $r1['arr'];
    $totals['day_lif_ps'] = $r1['lif'];
}

$q2 = $conn->query("SELECT SUM(day_lif) AS lif FROM lifting_status WHERE YEAR(date) IN (2025,2026)");
if ($q2 && $r2 = $q2->fetch_assoc()) {
    $totals['day_lif_ls'] = $r2['lif'];
}
?>

<div class="row">
    <div class="col-md-3">
        <div class="dash-box bg-green">Total day_pur: <?= number_format($totals['day_pur'], 2) ?></div>
    </div>
    <div class="col-md-3">
        <div class="dash-box bg-blue">Total day_arrival: <?= number_format($totals['day_arrival'], 2) ?></div>
    </div>
    <div class="col-md-3">
        <div class="dash-box bg-yellow">Total day_lif (PS): <?= number_format($totals['day_lif_ps'], 2) ?></div>
    </div>
    <div class="col-md-3">
        <div class="dash-box bg-red">Total day_lif (LS): <?= number_format($totals['day_lif_ls'], 2) ?></div>
    </div>
</div>
</div>

</body>
</html>
