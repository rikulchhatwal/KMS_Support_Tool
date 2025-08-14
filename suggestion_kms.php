<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>KMS 2025–26 – Suggestion Tool</title>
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
            background-color: #0056b3;
            color: white;
            padding: 15px;
            font-size: 20px;
            text-align: center;
        }
        .main-content {
            margin-left: 200px;
            padding: 20px;
        }
        .section-box {
            margin-top: 25px;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: #f5f5f5;
        }
        table tr td { vertical-align: middle !important; }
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
    Suggestion Tool – KMS 2025–26
</div>

<div class="main-content">
<!-- Lifting Adjustment Form -->
<div class="section-box">
    <h4>Lifting Adjustment Suggestion (day_lif)</h4>
    <form method="post">
        <div class="form-group">
            <label>Miller MID:</label>
            <input type="number" name="lif_mid" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Action:</label>
            <select name="lif_action" class="form-control" required>
                <option value="subtract">Subtract</option>
                <option value="add">Add</option>
            </select>
        </div>
        <div class="form-group">
            <label>Quantity (MT):</label>
            <input type="number" step="0.01" name="lif_qty" class="form-control" required>
        </div>
        <button type="submit" name="lif_submit" class="btn btn-danger">Get Lifting Suggestions</button>
    </form>
</div>

<!-- Purchase Adjustment Form -->
<div class="section-box">
    <h4>Purchase Adjustment Suggestion (day_pur = day_arrival)</h4>
    <form method="post">
        <div class="form-group">
            <label>Mandi RID:</label>
            <input type="number" name="pur_rid" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Action:</label>
            <select name="pur_action" class="form-control" required>
                <option value="subtract">Subtract</option>
                <option value="add">Add</option>
            </select>
        </div>
        <div class="form-group">
            <label>Quantity (MT):</label>
            <input type="number" step="0.01" name="pur_qty" class="form-control" required>
        </div>
        <button type="submit" name="pur_submit" class="btn btn-warning">Get Purchase Suggestions</button>
    </form>
</div>
<?php
if (isset($_POST['lif_submit'])) {
    $mid = intval($_POST['lif_mid']);
    $qty = floatval($_POST['lif_qty']);
    $action = $_POST['lif_action'];
    $remaining = $qty;
    $count = 0;

    // 1. lifting_status table
    echo "<h4>Suggestions from <b>lifting_status</b> where mid = $mid (day_lif)</h4>";
    $q1 = "SELECT date, day_lif FROM lifting_status WHERE mid = $mid AND day_lif > 0 ORDER BY date DESC";
    $res1 = $conn->query($q1);
    $mids = array();
    if (!$res1) {
        echo "<div class='alert alert-danger'>Query Error (lifting_status): " . $conn->error . "</div>";
    } else {
        echo "<table class='table table-bordered'><tr><th>#</th><th>Date</th><th>day_lif</th><th>Suggested $action</th></tr>";
        while ($row = $res1->fetch_assoc()) {
            $date = $row['date'];
            $lif = floatval($row['day_lif']);
            $suggest = 0;
            if ($action == 'subtract' && $lif > 1 && $remaining > 0) {
                if ($lif - 1 >= $remaining) {
                    $suggest = $remaining;
                    $remaining = 0;
                } else {
                    $suggest = $lif - 1;
                    $remaining -= $suggest;
                }
            }
            if ($action == 'add' && $remaining > 0) {
                $suggest = ($remaining >= 1) ? 1 : $remaining;
                $remaining -= $suggest;
            }
            if ($suggest > 0) {
                $count++;
                echo "<tr><td>$count</td><td>$date</td><td>$lif</td><td>$suggest</td></tr>";
            }
            if ($remaining <= 0) break;
        }
        echo "</table>";
    }

    // 2. purchase_status table where rid = mid
    $remaining = $qty;
    echo "<h4>Suggestions from <b>purchase_status</b> where rid = $mid (day_lif)</h4>";
    $q2 = "SELECT id, date, day_lif FROM purchase_status WHERE rid = $mid AND day_lif > 0 ORDER BY date DESC";
    $res2 = $conn->query($q2);
    if (!$res2) {
        echo "<div class='alert alert-danger'>Query Error (purchase_status): " . $conn->error . "</div>";
    } else {
        echo "<table class='table table-bordered'><tr><th>#</th><th>Date</th><th>day_lif</th><th>Suggested $action</th></tr>";
        $count = 0;
        while ($row = $res2->fetch_assoc()) {
            $date = $row['date'];
            $lif = floatval($row['day_lif']);
            $suggest = 0;
            if ($action == 'subtract' && $lif > 1 && $remaining > 0) {
                if ($lif - 1 >= $remaining) {
                    $suggest = $remaining;
                    $remaining = 0;
                } else {
                    $suggest = $lif - 1;
                    $remaining -= $suggest;
                }
            }
            if ($action == 'add' && $remaining > 0) {
                $suggest = ($remaining >= 1) ? 1 : $remaining;
                $remaining -= $suggest;
            }
            if ($suggest > 0) {
                $count++;
                echo "<tr><td>$count</td><td>$date</td><td>$lif</td><td>$suggest</td></tr>";
            }
            if ($remaining <= 0) break;
        }
        echo "</table>";
    }

    // 3. miller_info table
    echo "<h4>Suggestions from <b>miller_info</b> where mid = $mid (paddy_stored)</h4>";
    $q3 = "SELECT miller_name, paddy_stored FROM miller_info WHERE mid = $mid";
    $res3 = $conn->query($q3);
    if (!$res3) {
        echo "<div class='alert alert-danger'>Query Error (miller_info): " . $conn->error . "</div>";
    } elseif ($res3->num_rows > 0) {
        $row = $res3->fetch_assoc();
        $miller_name = $row['miller_name'];
        $stored = $row['paddy_stored'];
        echo "<table class='table table-bordered'><tr><th>MID</th><th>Miller Name</th><th>paddy_stored</th><th>Suggested $action</th></tr>";
        echo "<tr><td>$mid</td><td>$miller_name</td><td>$stored</td><td>$qty</td></tr></table>";
    } else {
        echo "<div class='alert alert-info'>No miller_info record found for MID $mid.</div>";
    }
}
if (isset($_POST['pur_submit'])) {
    $rid = intval($_POST['pur_rid']);
    $qty = floatval($_POST['pur_qty']);
    $action = $_POST['pur_action'];
    $remaining = $qty;
    $count = 0;

    echo "<h4>Suggestions from <b>purchase_status</b> where rid = $rid and day_pur = day_arrival</h4>";
    $q = "SELECT id, date, day_pur FROM purchase_status WHERE rid = $rid AND day_pur = day_arrival AND day_pur > 0 ORDER BY date DESC";
    $res = $conn->query($q);
    if (!$res) {
        echo "<div class='alert alert-danger'>Query Error (purchase_status): " . $conn->error . "</div>";
    } else {
        echo "<table class='table table-bordered'><tr><th>#</th><th>Date</th><th>day_pur</th><th>Suggested $action</th></tr>";
        while ($row = $res->fetch_assoc()) {
            $id = $row['id'];
            $date = $row['date'];
            $pur = floatval($row['day_pur']);
            $suggest = 0;
            if ($action == 'subtract' && $pur > 1 && $remaining > 0) {
                if ($pur - 1 >= $remaining) {
                    $suggest = $remaining;
                    $remaining = 0;
                } else {
                    $suggest = $pur - 1;
                    $remaining -= $suggest;
                }
            }
            if ($action == 'add' && $remaining > 0) {
                $suggest = ($remaining >= 1) ? 1 : $remaining;
                $remaining -= $suggest;
            }

            if ($suggest > 0) {
                $count++;
                echo "<tr><td>$count</td><td>$date</td><td>$pur</td><td>$suggest</td></tr>";
            }

            if ($remaining <= 0) break;
        }
        echo "</table>";
    }
}
?>

</div>
</body>
</html>
