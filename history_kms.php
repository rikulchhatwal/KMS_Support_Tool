<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Change History – KMS 2025–26</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .section-box { margin-top: 20px; padding: 15px; background: #f9f9f9; border: 1px solid #ccc; }
    </style>
</head>
<body>
<div class="container">
    <h3 class="text-center">📜 Change History – KMS 2025–26</h3>

    <div class="section-box">
        <h4>Lifting Adjustments</h4>
        <table class="table table-bordered table-striped">
            <tr>
                <th>RID</th><th>Date</th><th>Old day_lif</th><th>New day_lif</th><th>Changed At</th>
            </tr>
            <?php
            $res1 = $conn->query("SELECT * FROM lifting_history ORDER BY changed_at DESC LIMIT 50");
            while ($r = $res1->fetch_assoc()) {
                echo "<tr><td>{$r['rid']}</td><td>{$r['datedate']}</td><td>{$r['old_value']}</td><td>{$r['new_value']}</td><td>{$r['changed_at']}</td></tr>";
            }
            ?>
        </table>
    </div>

    <div class="section-box">
        <h4>Purchase Adjustments</h4>
        <table class="table table-bordered table-striped">
            <tr>
                <th>RID</th><th>Date</th><th>Old day_pur</th><th>Old day_arrival</th><th>New day_pur</th><th>Updated At</th>
            </tr>
            <?php
            $res2 = $conn->query("SELECT * FROM purchase_history ORDER BY updated_at DESC LIMIT 50");
            while ($r = $res2->fetch_assoc()) {
                echo "<tr><td>{$r['rid']}</td><td>{$r['datedate']}</td><td>{$r['old_day_pur']}</td><td>{$r['old_day_arrival']}</td><td>{$r['new_day_pur']}</td><td>{$r['updated_at']}</td></tr>";
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>
