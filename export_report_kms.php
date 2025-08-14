<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Export Report – KMS 2025–26</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .section-box { margin-top: 20px; padding: 20px; background: #f9f9f9; border: 1px solid #ccc; }
    </style>
</head>
<body>
<div class="container">
    <h3 class="text-center">📤 Export Report – KMS 2025–26</h3>

    <div class="section-box">
        <form method="post">
            <div class="form-group">
                <label>Select Report Type:</label>
                <select class="form-control" name="report_type">
                    <option value="lifting">Lifting History</option>
                    <option value="purchase">Purchase History</option>
                </select>
            </div>
            <button type="submit" name="export" class="btn btn-success">Export as CSV</button>
        </form>
    </div>

<?php
if (isset($_POST['export'])) {
    $type = $_POST['report_type'];
    $filename = $type . "_history_kms.csv";
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename=$filename");

    $output = fopen("php://output", "w");

    if ($type == 'lifting') {
        fputcsv($output, array('RID', 'Date', 'Old day_lif', 'New day_lif', 'Changed At'));
        $res = $conn->query("SELECT * FROM lifting_history ORDER BY changed_at DESC");
        while ($r = $res->fetch_assoc()) {
            fputcsv($output, [$r['rid'], $r['datedate'], $r['old_value'], $r['new_value'], $r['changed_at']]);
        }
    } else {
        fputcsv($output, array('RID', 'Date', 'Old day_pur', 'Old day_arrival', 'New day_pur', 'Updated At'));
        $res = $conn->query("SELECT * FROM purchase_history ORDER BY updated_at DESC");
        while ($r = $res->fetch_assoc()) {
            fputcsv($output, [$r['rid'], $r['datedate'], $r['old_day_pur'], $r['old_day_arrival'], $r['new_day_pur'], $r['updated_at']]);
        }
    }

    fclose($output);
    exit;
}
?>
</div>
</body>
</html>
