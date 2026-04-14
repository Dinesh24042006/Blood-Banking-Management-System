<?php
// receiver.php
include "db.php";

// Helper: escape output
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$message = "";

// ===================== FORM SUBMIT =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_receiver') {

    $name = trim($_POST['name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $location = trim($_POST['location'] ?? '');
    $health = trim($_POST['health'] ?? '');
    $bg = trim($_POST['blood_group'] ?? '');
    $units = intval($_POST['units'] ?? 0);

    if ($name === '' || $age <= 0 || $location === '' || $bg === '' || $units <= 0) {
        $message = "Please fill all required fields correctly.";
    } else {

        $stockStmt = mysqli_prepare($conn,
            "SELECT units FROM inventory WHERE blood_group = ?"
        );
        mysqli_stmt_bind_param($stockStmt, "s", $bg);
        mysqli_stmt_execute($stockStmt);
        $stockRes = mysqli_stmt_get_result($stockStmt);

        if (mysqli_num_rows($stockRes) == 0) {
            $message = "Selected blood group not available in inventory.";
        } else {
            $row = mysqli_fetch_assoc($stockRes);
            $available_units = (int)$row['units'];

            if ($available_units < $units) {
                $message = "Not enough stock. Available: $available_units units.";
            } else {

                $balance_units = $available_units - $units;

                $stmt = mysqli_prepare($conn,
                    "INSERT INTO receivers
                     (name, age, location, health_issue, blood_group, units)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                mysqli_stmt_bind_param(
                    $stmt, "sisssi",
                    $name, $age, $location, $health, $bg, $units
                );

                if (mysqli_stmt_execute($stmt)) {

                    mysqli_query($conn,
                        "UPDATE inventory SET units = $balance_units
                         WHERE blood_group = '$bg'"
                    );

                    mysqli_query($conn,
                        "INSERT INTO transaction_history
                         (blood_group, issued_units, balance_units, issued_date)
                         VALUES
                         ('$bg', $units, $balance_units, CURDATE())"
                    );

                    $message = "Blood issued successfully.";
                } else {
                    $message = "Receiver save failed.";
                }
                mysqli_stmt_close($stmt);
            }
        }
        mysqli_stmt_close($stockStmt);
    }
}

// ===================== FILTER =====================
$allowed_bgs = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
$selected_bg = $_GET['bg'] ?? '';
$receivers = [];

if ($selected_bg && in_array($selected_bg, $allowed_bgs)) {
    $stmt = mysqli_prepare($conn,
        "SELECT name, age, location, health_issue, blood_group, units
         FROM receivers WHERE blood_group = ?
         ORDER BY name ASC"
    );
    mysqli_stmt_bind_param($stmt, "s", $selected_bg);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) $receivers[] = $row;
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Receiver Module</title>
<meta name="viewport" content="width=device-width,initial-scale=1">

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f8f9fa;
    padding: 20px;
    margin: 0;
    line-height: 1.4;
}

.card {
    background: white;
    border-radius: 12px;
    padding: 30px;
    max-width: 1100px;
    margin: 0 auto;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

h1 {
    color: #2c3e50;
    margin-top: 0;
    margin-bottom: 25px;
    font-size: 28px;
    border-bottom: 2px solid #ecf0f1;
    padding-bottom: 10px;
}

/* Form styling */
.form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 25px;
}

.form-group {
    flex: 1;
    min-width: 250px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #34495e;
}

input, select {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
    transition: border 0.3s;
    background: #fff;
}

input:focus, select:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
}

.btn {
    background: #3498db;
    color: white;
    padding: 13px 30px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s;
    display: inline-block;
    margin-top: 10px;
}

.btn:hover {
    background: #2980b9;
}

.message {
    padding: 14px 18px;
    border-radius: 8px;
    margin-bottom: 25px;
    font-weight: 500;
}

.message:not(:empty) {
    background: #e8f4fc;
    border-left: 4px solid #3498db;
    color: #2c3e50;
}

/* Blood group filters */
.bg-filters {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin: 25px 0;
}

.bg-button {
    padding: 10px 18px;
    border-radius: 8px;
    border: 1px solid #e74c3c;
    background: white;
    font-weight: 500;
    text-decoration: none;
    color: #333;
    transition: all 0.3s;
}

.bg-button:hover {
    background: #ffeaea;
}

.bg-button.active {
    background: #e74c3c;
    color: white;
    border-color: #e74c3c;
}

/* Receipt styling */
.receipt {
    max-width: 450px;
    margin: 25px auto;
    border: 1px solid #e0e0e0;
    padding: 22px;
    border-radius: 10px;
    background: white;
}

.receipt h3 {
    text-align: center;
    margin-bottom: 20px;
    color: #2c3e50;
    font-size: 20px;
    padding-bottom: 12px;
    border-bottom: 1px dashed #ddd;
}

.receipt-row {
    display: flex;
    justify-content: space-between;
    margin: 10px 0;
    font-size: 15px;
}

.receipt-row span:first-child {
    color: #7f8c8d;
}

.receipt-row span:last-child {
    font-weight: 500;
    color: #2c3e50;
}

.units-box {
    margin-top: 20px;
    text-align: center;
    padding: 14px;
    border-radius: 8px;
    background: #ffeaea;
    border: 1px solid #e74c3c;
    font-weight: 600;
    font-size: 17px;
    color: #c0392b;
}

.muted {
    color: #95a5a6;
    text-align: center;
    font-style: italic;
    margin: 30px 0;
}

/* Section divider */
.section-title {
    font-size: 22px;
    color: #2c3e50;
    margin: 35px 0 20px 0;
    padding-top: 20px;
    border-top: 1px solid #ecf0f1;
}

/* Responsive */
@media (max-width: 768px) {
    .card {
        padding: 20px;
    }
    
    .form-group {
        min-width: 100%;
    }
    
    .bg-button {
        padding: 8px 15px;
        font-size: 14px;
    }
}
</style>
</head>

<body>

<div class="card">

<h1>Add Receiver</h1>

<?php if($message): ?>
<div class="message"><?= e($message) ?></div>
<?php endif; ?>

<form method="post">
<input type="hidden" name="action" value="add_receiver">

<div class="form-row">
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" required>
    </div>
    
    <div class="form-group">
        <label>Location</label>
        <input type="text" name="location" required>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label>Age</label>
        <input type="number" name="age" min="1" required>
    </div>
    
    <div class="form-group">
        <label>Blood Group</label>
        <select name="blood_group" required>
            <option value="">-- Select --</option>
            <option>A+</option><option>A-</option>
            <option>B+</option><option>B-</option>
            <option>O+</option><option>O-</option>
            <option>AB+</option><option>AB-</option>
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label>Healthcare</label>
        <input type="text" name="health">
    </div>
    
    <div class="form-group">
        <label>Units Required</label>
        <input type="number" name="units" min="1" required>
    </div>
</div>

<button class="btn" type="submit">Save</button>
</form>

<h2 class="section-title">Receiver Blood Group Report</h2>

<div class="bg-filters">
<?php foreach ($allowed_bgs as $bg): ?>
<a class="bg-button <?= $bg==$selected_bg?'active':'' ?>" href="?bg=<?= urlencode($bg) ?>"><?= $bg ?></a>
<?php endforeach; ?>
</div>

<?php if($selected_bg): ?>
<?php if(count($receivers)==0): ?>
<p class="muted">No receivers found.</p>
<?php else: ?>

<?php foreach($receivers as $r): ?>
<div class="receipt">
<h3>Blood Issue Receipt</h3>

<div class="receipt-row"><span>Name</span><span><?= e($r['name']) ?></span></div>
<div class="receipt-row"><span>Age</span><span><?= e($r['age']) ?></span></div>
<div class="receipt-row"><span>Location</span><span><?= e($r['location']) ?></span></div>
<div class="receipt-row"><span>Health</span><span><?= $r['health_issue'] ? e($r['health_issue']) : '-' ?></span></div>
<div class="receipt-row"><span>Blood Group</span><span><?= e($r['blood_group']) ?></span></div>

<div class="units-box">
Units Issued : <?= e($r['units']) ?>
</div>
</div>
<?php endforeach; ?>

<?php endif; ?>
<?php else: ?>
<p class="muted">Select blood group to view receivers.</p>
<?php endif; ?>

</div>
</body>
</html>