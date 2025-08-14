<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>KMS Suggestion Tool</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .section-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-top: 20px;
            background-color: #f9f9f9;
        }
        .form-inline .form-group {
            margin-right: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h3 class="text-center">📋 Suggestion Tool – KMS 2025–26</h3>

    <!-- Lifting Adjustment -->
    <div class="section-box">
        <h4>Lifting Adjustment Suggestion (day_lif)</h4>
        <form method="post" class="form-inline">
            <div class="form-group">
                <label>Mandi RID:</label>
                <input type="text" class="form-control" name="lif_rid" required>
            </div>
            <div class="form-group">
                <label>Subtract MT:</label>
                <input type="number" step="0.01" class="form-control" name="lif_amt" required>
            </div>
            <button type="submit" name="suggest_lif" class="btn btn-primary">Suggest</button>
        </form>
    </div>

    <!-- Purchase Adjustment -->
    <div class="section-box">
        <h4>Purchase Adjustment Suggestion (day_pur = day_arrival)</h4>
        <form method="post" class="form-inline">
            <div class="form-group">
                <label>Mandi RID:</label>
                <input type="text" class="form-control" name="pur_rid" required>
            </div>
            <div class="form-group">
                <label>Subtract MT:</label>
                <input type="number" step="0.01" class="form-control" name="pur_amt" required>
            </div>
            <button type="submit" name="suggest_pur" class="btn btn-info">Suggest</button>
        </form>
    </div>

<?php
function show_suggestion_table($results, $field, $subtract_amt) {
    echo "<table class='table table-bordered'><tr><th>Date</th><th>RID</th><th>Original $field</th><th>Suggested New</th><th>Remark</th></tr>";
    foreach ($results as $row) {
        $available = $row[$field];
        if ($available <= 1) continue;
        $deduct = min($subtract_amt, $available - 1);
        $new_value = round($available - $deduct, 2);
        $subtract_amt -= $deduct;
        echo "<tr><td>{$row['datedate']}</td><td>{$row['rid']}</td><td>{$available}</td><td>{$new_value}</td><td>Leave 1 behind</td></tr>";
        if ($subtract_amt <= 0) break;
    }
    echo "</table>";
}

if (isset($_POST['suggest_lif'])) {
    $rid = $_POST['lif_rid'];
    $amt = floatval($_POST['lif_amt']);
    $q = "SELECT rid, datedate, day_lif FROM purchase_status WHERE rid=? AND day_lif>0 ORDER BY datedate DESC";
    $stmt = $conn->prepare($q); $stmt->bind_param("s", $rid); $stmt->execute(); $res = $stmt->get_result();
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    echo "<div class='section-box'><h4>Lifting Suggestions:</h4>";
    show_suggestion_table($rows, 'day_lif', $amt);
    echo "</div>";
}

if (isset($_POST['suggest_pur'])) {
    $rid = $_POST['pur_rid'];
    $amt = floatval($_POST['pur_amt']);
    $q = "SELECT rid, datedate, day_pur FROM purchase_status WHERE rid=? AND day_pur=day_arrival AND day_pur>0 ORDER BY datedate DESC";
    $stmt = $conn->prepare($q); $stmt->bind_param("s", $rid); $stmt->execute(); $res = $stmt->get_result();
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    echo "<div class='section-box'><h4>Purchase Suggestions:</h4>";
    show_suggestion_table($rows, 'day_pur', $amt);
    echo "</div>";
}
?>
</div>
</body>
</html>
