<?php include('db_connect.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Upload Breakup – KMS 2025–26</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        .section-box { margin-top: 20px; padding: 20px; background-color: #f9f9f9; border: 1px solid #ccc; }
    </style>
</head>
<body>
<div class="container">
    <h3 class="text-center">📥 Upload Breakup – KMS 2025–26</h3>

    <div class="section-box">
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Select Excel File (.xlsx only):</label>
                <input type="file" class="form-control" name="file" accept=".xlsx" required>
            </div>
            <button type="submit" name="upload" class="btn btn-primary">Upload File</button>
        </form>
    </div>

<?php
if (isset($_POST['upload']) && isset($_FILES['file'])) {
    include('SimpleXLSX.php');

    if ($xlsx = SimpleXLSX::parse($_FILES['file']['tmp_name'])) {
        $conn->query("CREATE TABLE IF NOT EXISTS breakup_temp (
            id INT AUTO_INCREMENT PRIMARY KEY,
            mid INT,
            datedate DATE,
            qty FLOAT,
            source VARCHAR(100)
        )");

        $inserted = 0;
        $rows = $xlsx->rows();
        for ($i = 1; $i < count($rows); $i++) {
            $mid = isset($rows[$i][0]) ? trim($rows[$i][0]) : '';
            $datedate = isset($rows[$i][1]) ? trim($rows[$i][1]) : '';
            $qty = isset($rows[$i][2]) ? floatval($rows[$i][2]) : 0;
            $source = isset($rows[$i][3]) ? trim($rows[$i][3]) : '';

            if (is_numeric($mid) && $qty > 0 && $datedate != '') {
                $stmt = $conn->prepare("INSERT INTO breakup_temp (mid, datedate, qty, source) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isds", $mid, $datedate, $qty, $source);
                if ($stmt->execute()) {
                    $inserted++;
                }
            }
        }

        echo "<div class='alert alert-success'>Imported $inserted record(s) into breakup_temp table.</div>";
    } else {
        echo "<div class='alert alert-danger'>File could not be read. Please ensure it is a valid .xlsx file.</div>";
    }
}
?>
</div>
</body>
</html>
