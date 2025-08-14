<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>MID Finder – KMS 2025–26</title>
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
    MID Finder – KMS 2025–26
</div>

<div class="main-content">

<div class="section-box">
    <h4>Miller MID Lookup</h4>
    <form method="post">
        <div class="form-group">
            <label>Enter Miller Name (min 4 letters):</label>
            <input type="text" name="miller_name" class="form-control" required minlength="4">
        </div>
        <button type="submit" name="find_miller" class="btn btn-info">Find MID</button>
    </form>
</div>

<div class="section-box">
    <h4>Mandi MID Lookup</h4>
    <form method="post">
        <div class="form-group">
            <label>Enter Mandi Name (min 4 letters):</label>
            <input type="text" name="mandi_name" class="form-control" required minlength="4">
        </div>
        <button type="submit" name="find_mandi" class="btn btn-primary">Find MID</button>
    </form>
</div>
<?php
if (isset($_POST['find_miller'])) {
    $name = mysqli_real_escape_string($conn, $_POST['miller_name']);
    if (strlen($name) >= 4) {
        $query = "SELECT mid, miller_name FROM miller_info WHERE miller_name LIKE '%$name%' ORDER BY mid ASC";
        $res = $conn->query($query);
        echo "<h4>Results for Miller Name: <b>$name</b></h4>";
        if ($res && $res->num_rows > 0) {
            echo "<table class='table table-bordered'><tr><th>MID</th><th>Miller Name</th></tr>";
            while ($row = $res->fetch_assoc()) {
                echo "<tr><td>{$row['mid']}</td><td>{$row['miller_name']}</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='alert alert-warning'>No matching Miller found.</div>";
        }
    }
}

if (isset($_POST['find_mandi'])) {
    $name = mysqli_real_escape_string($conn, $_POST['mandi_name']);
    if (strlen($name) >= 4) {
        $query = "SELECT mid, mandi_name FROM mandi_info WHERE mandi_name LIKE '%$name%' ORDER BY mid ASC";
        $res = $conn->query($query);
        echo "<h4>Results for Mandi Name: <b>$name</b></h4>";
        if ($res && $res->num_rows > 0) {
            echo "<table class='table table-bordered'><tr><th>MID</th><th>Mandi Name</th></tr>";
            while ($row = $res->fetch_assoc()) {
                echo "<tr><td>{$row['mid']}</td><td>{$row['mandi_name']}</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='alert alert-warning'>No matching Mandi found.</div>";
        }
    }
}
?>

</div>
</body>
</html>
