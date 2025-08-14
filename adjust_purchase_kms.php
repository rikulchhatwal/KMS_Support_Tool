<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Adjust Purchase – KMS 2025–26</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .section-box { padding: 20px; margin-top: 20px; background: #f9f9f9; border: 1px solid #ccc; }
        .form-inline .form-group { margin-right: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h3 class="text-center">🧾 Adjust Purchase (day_pur = day_arrival) – KMS 2025–26</h3>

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
                <label>New day_pur:</label>
                <input type="number" step="0.01" class="form-control" name="new_day_pur" required>
            </div>
            <button type="submit" name="update" class="btn btn-warning">Update</button>
        </form>
    </div>

<?php
if (isset($_POST['update'])) {
    $rid = $_POST['rid'];
    $date = $_POST['datedate'];
    $new_val = floatval($_POST['new_day_pur']);

    // Get old values
    $stmt = $conn->prepare("SELECT day_pur, day_arrival FROM purchase_status WHERE rid=? AND datedate=?");
    $stmt->bind_param("ss", $rid, $date); $stmt->execute(); $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        $old_pur = $row['day_pur'];
        $old_arr = $row['day_arrival'];

        // Update both fields
        $update = $conn->prepare("UPDATE purchase_status SET day_pur=?, day_arrival=? WHERE rid=? AND datedate=?");
        $update->bind_param("ddss", $new_val, $new_val, $rid, $date); $update->execute();

        // Log
        $log = $conn->prepare("INSERT INTO purchase_history (rid, datedate, old_day_pur, old_day_arrival, new_day_pur, updated_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $log->bind_param("ssddd", $rid, $date, $old_pur, $old_arr, $new_val); $log->execute();

        echo "<div class='alert alert-success'>Updated: $old_pur → $new_val</div>";
    } else {
        echo "<div class='alert alert-danger'>Entry not found.</div>";
    }
}
?>
</div>
</body>
</html>
