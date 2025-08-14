<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Undo Changes – KMS 2025–26</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .section-box { margin-top: 20px; padding: 20px; background: #f9f9f9; border: 1px solid #ccc; }
    </style>
</head>
<body>
<div class="container">
    <h3 class="text-center">↩️ Undo Changes – KMS 2025–26</h3>

    <div class="section-box">
        <form method="post">
            <div class="form-group">
                <label>RID:</label>
                <input type="text" class="form-control" name="rid" required>
            </div>
            <div class="form-group">
                <label>Date (YYYY-MM-DD):</label>
                <input type="text" class="form-control" name="datedate" required>
            </div>
            <div class="form-group">
                <label>Undo Type:</label>
                <select name="undo_type" class="form-control">
                    <option value="lifting">Lifting</option>
                    <option value="purchase">Purchase</option>
                </select>
            </div>
            <button type="submit" name="undo" class="btn btn-danger">Undo Change</button>
        </form>
    </div>

<?php
if (isset($_POST['undo'])) {
    $rid = $_POST['rid'];
    $date = $_POST['datedate'];
    $type = $_POST['undo_type'];

    if ($type == 'lifting') {
        $q = $conn->prepare("SELECT old_value FROM lifting_history WHERE rid=? AND datedate=? ORDER BY changed_at DESC LIMIT 1");
        $q->bind_param("ss", $rid, $date); $q->execute(); $res = $q->get_result();
        if ($row = $res->fetch_assoc()) {
            $old_val = $row['old_value'];
            $u = $conn->prepare("UPDATE purchase_status SET day_lif=? WHERE rid=? AND datedate=?");
            $u->bind_param("dss", $old_val, $rid, $date); $u->execute();
            echo "<div class='alert alert-success'>Reverted lifting to $old_val</div>";
        } else {
            echo "<div class='alert alert-danger'>No previous record found.</div>";
        }
    } elseif ($type == 'purchase') {
        $q = $conn->prepare("SELECT old_day_pur, old_day_arrival FROM purchase_history WHERE rid=? AND datedate=? ORDER BY updated_at DESC LIMIT 1");
        $q->bind_param("ss", $rid, $date); $q->execute(); $res = $q->get_result();
        if ($row = $res->fetch_assoc()) {
            $old_pur = $row['old_day_pur'];
            $old_arr = $row['old_day_arrival'];
            $u = $conn->prepare("UPDATE purchase_status SET day_pur=?, day_arrival=? WHERE rid=? AND datedate=?");
            $u->bind_param("ddss", $old_pur, $old_arr, $rid, $date); $u->execute();
            echo "<div class='alert alert-success'>Reverted purchase to $old_pur and arrival to $old_arr</div>";
        } else {
            echo "<div class='alert alert-danger'>No previous record found.</div>";
        }
    }
}
?>
</div>
</body>
</html>
