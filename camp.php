<?php
// db.php – Blood Bank Management System Database Connection

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "bloodbank";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// -------------------- DELETE CAMP --------------------
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_sql = "DELETE FROM camps WHERE id = '$delete_id'";
    if ($conn->query($delete_sql)) {
        header("Location: camp.php?success=deleted");
        exit();
    }
}

// -------------------- SAVE CAMP --------------------
$error_msg = "";
$success_msg = "";

if (isset($_GET['success']) && $_GET['success'] == 'deleted') {
    $success_msg = "✅ Camp deleted successfully!";
}

if (isset($_POST['save'])) {
    $camp_name = $_POST['camp_name'];
    $location = $_POST['location'];
    $organizer = $_POST['organizer'];
    $camp_date = $_POST['camp_date'];

    $today = date("Y-m-d");
    if ($camp_date <= $today) {
        $error_msg = "❌ Camp date must be a future date.";
    } else {
        $sql = "INSERT INTO camps (camp_name, location, organizer, camp_date)
                VALUES ('$camp_name', '$location', '$organizer', '$camp_date')";
        if ($conn->query($sql)) {
            $success_msg = "✅ Camp scheduled successfully!";
        } else {
            $error_msg = "❌ Database error!";
        }
    }
}

// -------------------- FETCH CAMPS --------------------
$camps = $conn->query("SELECT * FROM camps ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Blood Donation Camps</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    font-family: Poppins, Arial;
    background: #f3f6fb;
    margin: 0;
}

.page-title {
    font-size: 28px;
    padding: 20px;
    font-weight: 700;
}

.form-card, .camp-card {
    background: white;
    margin: 12px;
    padding: 20px;
    border-radius: 18px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    position: relative;
}

.input-box {
    width: 100%;
    padding: 13px;
    margin-top: 12px;
    border-radius: 12px;
    border: 1px solid #ccc;
}

.save-btn {
    background: #e53935;
    color: white;
    border: none;
    padding: 12px 18px;
    border-radius: 12px;
    margin-top: 15px;
    cursor: pointer;
}

.camp-name {
    font-size: 20px;
    font-weight: 700;
}

.small {
    color: #555;
    margin-top: 5px;
}

.tag {
    background: #f1f3f7;
    padding: 10px;
    border-radius: 10px;
    margin-top: 10px;
    display: inline-block;
}

.date-status {
    margin-left: 10px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 14px;
}

.upcoming {
    background: #e8f5e9;
    color: #2e7d32;
}

.past {
    background: #f5f5f5;
    color: #777;
}

.delete-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #ffebee;
    color: #d32f2f;
    border: none;
    border-radius: 50%;
    width: 35px;
    height: 35px;
    cursor: pointer;
}
</style>

<script>
window.onload = function () {
    // set min date = tomorrow
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(today.getDate() + 1);
    document.querySelector("input[name='camp_date']").min =
        tomorrow.toISOString().split("T")[0];

    checkCampDates();
};

// 🔥 FIXED DATE LOGIC
function checkCampDates() {
    const cards = document.querySelectorAll(".camp-card");

    const today = new Date();
    today.setHours(0,0,0,0);

    cards.forEach(card => {
        const dateEl = card.querySelector(".camp-date");
        if (!dateEl) return;

        const dateText = dateEl.textContent.replace("📅", "").trim();
        const campDate = new Date(dateText);
        campDate.setHours(0,0,0,0);

        const status = document.createElement("span");

        if (campDate > today) {
            status.className = "date-status upcoming";
            status.innerText = "Upcoming";
        } else {
            status.className = "date-status past";
            status.innerText = "Past";
        }

        dateEl.parentNode.appendChild(status);
    });
}
</script>
</head>

<body>

<div class="page-title">Blood Donation Camps</div>

<?php if ($error_msg): ?>
<div class="form-card" style="color:red;"><?php echo $error_msg; ?></div>
<?php endif; ?>

<?php if ($success_msg): ?>
<div class="form-card" style="color:green;"><?php echo $success_msg; ?></div>
<?php endif; ?>

<div class="form-card">
<h3>Schedule New Camp</h3>
<form method="POST">
    <input class="input-box" name="camp_name" placeholder="Camp Name" required>
    <input class="input-box" name="location" placeholder="Location" required>
    <input class="input-box" name="organizer" placeholder="Organizer" required>
    <input class="input-box" type="date" name="camp_date" required>
    <button class="save-btn" name="save">Schedule Camp</button>
</form>
</div>

<?php while ($row = $camps->fetch_assoc()): ?>
<div class="camp-card">
    <a href="camp.php?delete_id=<?php echo $row['id']; ?>" 
       onclick="return confirm('Delete this camp?')">
        <button class="delete-btn"><i class="fas fa-trash"></i></button>
    </a>

    <div class="camp-name"><?php echo $row['camp_name']; ?></div>
    <div class="small">👥 Organized by <?php echo $row['organizer']; ?></div>
    <div class="tag">📍 <?php echo $row['location']; ?></div>
    <div class="tag camp-date">📅 <?php echo $row['camp_date']; ?></div>
</div>
<?php endwhile; ?>

</body>
</html>