<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Adjust Lifting – KMS 2025–26</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .section-box { padding: 20px; margin-top: 20px; background: #f9f9f9; border: 1px solid #ccc; }
        .form-inline .form-group { margin-right: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h3 class="text-center">🧮 Adjust Lifting (day_lif) – KMS 2025–26</h3>

    <div class="section-box">
        <form method="post">
            <div class="form-group">
                <label>RID (Mandi):</label>
                <input type="text" class="form-control" name="rid" required>
            </div>
            <div class="form-group">
                <label>Date (YYYY-MM-DD):</label>
                <input type="text" class="form-control" name="datedate" required>
            </div>
            <div class="form-group">
                <label>New day_lif:</label>
                <input type="number" step="0.01" class="form-control" name="new_day_lif" required>
            </div>
            <button type="submit" name="update" class="btn btn-warning">Update</button>
        </form>
    </div>

<?php
if (isset($_POST['update'])) {
    $rid = $_POST['rid'];
    $date = $_POST['datedate'];
    $new_val = floatval($_POST['new_day_lif']);

    // Get old value for log
    $getOld = $conn->prepare("SELECT day_lif FROM purchase_status WHERE rid=? AND datedate=?");
    $getOld->bind_param("ss", $rid, $date); $getOld->execute();
    $res = $getOld->get_result();
    if ($row = $res->fetch_assoc()) {
        $old_val = $row['day_lif'];

        // Update
        $update = $conn->prepare("UPDATE purchase_status SET day_lif=? WHERE rid=? AND datedate=?");
        $update->bind_param("dss", $new_val, $rid, $date); $update->execute();

        // Log
        $log = $conn->prepare("INSERT INTO lifting_history (rid, datedate, old_value, new_value, changed_at) VALUES (?, ?, ?, ?, NOW())");
        $log->bind_param("ssdd", $rid, $date, $old_val, $new_val); $log->execute();

        echo "<div class='alert alert-success'>Updated successfully. Old: $old_val, New: $new_val</div>";
    } else {
        echo "<div class='alert alert-danger'>Entry not found for given RID and Date.</div>";
    }
}
?>
</div>
</body>
</html>
