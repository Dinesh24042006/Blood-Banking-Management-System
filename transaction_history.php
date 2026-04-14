<?php
// transaction_history.php
require_once "db.php";

// Fetch transaction history
$history = [];
$res = mysqli_query($conn,
    "SELECT blood_group, issued_units, balance_units, issued_date
     FROM transaction_history
     ORDER BY issued_date DESC, id DESC"
);

while ($row = mysqli_fetch_assoc($res)) {
    $history[] = $row;
}
/* =======================
   DOWNLOAD CSV LOGIC
   ======================= */
if (isset($_GET['download']) && count($history) > 0) {

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="transaction_history.csv"');

    $output = fopen("php://output", "w");

    // CSV Header
    fputcsv($output, ['Date', 'Blood Group', 'Issued Units', 'Balance Units']);

    // CSV Rows
    foreach ($history as $h) {
        fputcsv($output, [
            $h['issued_date'],
            $h['blood_group'],
            $h['issued_units'],
            $h['balance_units']
        ]);
    }

    fclose($output);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Transaction History</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body{
    font-family:Poppins,Arial,sans-serif;
    background:#f5f5f5;
    padding:24px
}
.card{
    background:#fff;
    max-width:900px;
    margin:auto;
    padding:26px;
    border-radius:8px;
    box-shadow:0 2px 8px rgba(0,0,0,.08)
}
h1{
    margin-bottom:18px
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:14px
}
th,td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center
}
th{
    background:#eee
}
.btn{
    padding:10px 16px;
    border-radius:6px;
    border:none;
    background:#1e90ff;
    color:#fff;
    font-weight:600;
    cursor:pointer;
    text-decoration:none;
    display:inline-block;
    margin-bottom:16px
}
.btn-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:16px;
}
</style>
</head>
<body>

<div class="card">
<h1>Transaction History</h1>

<div class="btn-row">
    <a class="btn" href="inventory.php">⬅ Back to Inventory</a>
    <a class="btn" href="?download=1">⬇ Download</a>
</div>
<?php if(count($history)==0): ?>
    <p>No transaction records found.</p>
<?php else: ?>
<table>
<tr>
    <th>Date</th>
    <th>Blood Group</th>
    <th>Issued Units</th>
    <th>Balance Units</th>
</tr>

<?php foreach($history as $h): ?>
<tr>
    <td><?= $h['issued_date'] ?></td>
    <td><strong><?= $h['blood_group'] ?></strong></td>
    <td><?= $h['issued_units'] ?></td>
    <td><?= $h['balance_units'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

</div>
</body>
</html>