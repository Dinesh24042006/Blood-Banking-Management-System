<?php
session_start();
require_once "db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

/* ===== DASHBOARD QUERIES ===== */

// Total Donors
$donor_q = mysqli_query($conn,"SELECT COUNT(*) AS total FROM donors");
$donor = mysqli_fetch_assoc($donor_q)['total'];

// Total Receivers
$receiver_q = mysqli_query($conn,"SELECT COUNT(*) AS total FROM receivers");
$receiver = mysqli_fetch_assoc($receiver_q)['total'];

// Total Blood Stock
$stock_q = mysqli_query($conn,"SELECT SUM(units) AS total FROM inventory");
$stock = mysqli_fetch_assoc($stock_q)['total'] ?? 0;

// Upcoming Camps
$today = date('Y-m-d');
$camp_q = mysqli_query($conn,"SELECT COUNT(*) AS total FROM camps WHERE camp_date >= '$today'");
$camp = mysqli_fetch_assoc($camp_q)['total'];

// Low Stock Alert
$low_stock_q = mysqli_query($conn,"SELECT blood_group, units FROM inventory WHERE units < 10");

// Recent Activities (Optional - for demo)
$recent_activities = [
    ['time' => '10:30 AM', 'activity' => 'New donor registration', 'type' => 'donor'],
    ['time' => '09:15 AM', 'activity' => 'Blood collection camp scheduled', 'type' => 'camp'],
    ['time' => 'Yesterday', 'activity' => 'Emergency blood request processed', 'type' => 'receiver'],
    ['time' => '2 days ago', 'activity' => 'Inventory updated', 'type' => 'inventory'],
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Blood Bank Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== CSS VARIABLES ===== */
        :root {
            --primary: #c62828;
            --primary-dark: #8e0000;
            --primary-light: #ff5f52;
            --secondary: #2c3e50;
            --accent: #3498db;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #95a5a6;
            --gray-light: #ecf0f1;
            --border-radius: 10px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --box-shadow-hover: 0 8px 24px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s ease;
        }
        
        /* ===== BASE STYLES ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
        }
        
        /* ===== HEADER ===== */
        .header {
            background: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header h2 {
            color: var(--primary);
            font-weight: 700;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .header h2:before {
            content: "🩸";
            font-size: 1.6rem;
        }
        
        .header-info {
            display: flex;
            align-items: center;
            gap: 25px;
        }
        
        .welcome-text {
            font-size: 1rem;
            color: var(--secondary);
        }
        
        .welcome-text b {
            color: var(--primary);
        }
        
        .date-box {
            background: var(--primary);
            color: white;
            padding: 8px 15px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* ===== LAYOUT ===== */
        .main {
            display: flex;
            min-height: calc(100vh - 70px);
        }
        
        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            background: white;
            min-height: 100%;
            padding: 25px 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
            padding: 0 25px 20px;
            margin-bottom: 15px;
            border-bottom: 1px solid var(--gray-light);
        }
        
        .sidebar-nav {
            flex-grow: 1;
            padding: 0 15px;
        }
        
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            margin-bottom: 8px;
            text-decoration: none;
            color: var(--secondary);
            border-radius: var(--border-radius);
            transition: var(--transition);
            font-weight: 500;
        }
        
        .sidebar a:hover {
            background: var(--primary-light);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar a i {
            width: 20px;
            text-align: center;
        }
        
        .sidebar a.logout {
            background: linear-gradient(to right, var(--danger), #c0392b);
            color: white;
            margin-top: auto;
            margin: 20px 15px 0;
            justify-content: center;
            font-weight: 600;
        }
        
        .sidebar a.logout:hover {
            background: linear-gradient(to right, #c0392b, #a93226);
            transform: translateX(0);
        }
        
        /* ===== CONTENT ===== */
        .content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }
        
        .content-title {
            font-size: 1.8rem;
            color: var(--secondary);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .content-title:after {
            content: '';
            flex: 1;
            height: 2px;
            background: linear-gradient(to right, var(--primary), transparent);
            margin-left: 15px;
        }
        
        /* ===== CARDS ===== */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .card {
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border-top: 4px solid var(--primary);
            position: relative;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--box-shadow-hover);
        }
        
        .card:nth-child(2) {
            border-top-color: var(--accent);
        }
        
        .card:nth-child(3) {
            border-top-color: var(--success);
        }
        
        .card:nth-child(4) {
            border-top-color: var(--warning);
        }
        
        .card-icon {
            position: absolute;
            top: 25px;
            right: 25px;
            font-size: 2.2rem;
            opacity: 0.2;
            color: inherit;
        }
        
        .card h4 {
            font-size: 0.95rem;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }
        
        .card p {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--secondary);
        }
        
        .card-trend {
            font-size: 0.85rem;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 8px;
        }
        
        /* ===== TABLE BOX ===== */
        .dashboard-section {
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 1.4rem;
            color: var(--secondary);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title i {
            color: var(--primary);
        }
        
        .alert-badge {
            background: var(--danger);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: var(--gray-light);
            color: var(--secondary);
            font-weight: 600;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid var(--gray-light);
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid var(--gray-light);
        }
        
        tr:hover {
            background: #f9f9f9;
        }
        
        .warning {
            color: var(--danger);
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .warning:before {
            content: "⚠";
            font-size: 1.1rem;
        }
        
        /* ===== ACTIVITY FEED ===== */
        .activity-feed {
            list-style: none;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--gray-light);
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 1rem;
        }
        
        .donor-activity {
            background: var(--accent);
        }
        
        .camp-activity {
            background: var(--warning);
        }
        
        .receiver-activity {
            background: var(--success);
        }
        
        .inventory-activity {
            background: var(--primary);
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-time {
            font-size: 0.85rem;
            color: var(--gray);
        }
        
        /* ===== RESPONSIVE ===== */
        @media (max-width: 1200px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 992px) {
            .main {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                min-height: auto;
                padding: 15px 0;
            }
            
            .sidebar-nav {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
                padding: 0 15px;
            }
            
            .sidebar a {
                margin-bottom: 0;
                flex: 1;
                min-width: 150px;
                justify-content: center;
            }
            
            .sidebar a.logout {
                margin-top: 0;
                flex-basis: 100%;
                margin: 15px 15px 0;
            }
        }
        
        @media (max-width: 768px) {
            .cards {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .header-info {
                flex-direction: column;
                gap: 10px;
            }
            
            .content {
                padding: 20px;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
        }
        
        /* ===== ANIMATIONS ===== */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .card, .dashboard-section {
            animation: fadeIn 0.5s ease-out;
        }
        
        .card:nth-child(2) { animation-delay: 0.1s; }
        .card:nth-child(3) { animation-delay: 0.2s; }
        .card:nth-child(4) { animation-delay: 0.3s; }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h2>Blood Bank Management System</h2>
    <div class="header-info">
        <div class="welcome-text">
            Welcome, <b><?php echo $_SESSION['username']; ?></b>
        </div>
        <div class="date-box">
            <i class="far fa-calendar-alt"></i>
            <?php echo date("d M Y"); ?>
        </div>
    </div>
</div>

<div class="main">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-title">Navigation Menu</div>
    <div class="sidebar-nav">
        <a href="dashboard.php">
            <i class="fas fa-tachometer-alt"></i>
            Dashboard
        </a>
        <a href="add donor.php">
            <i class="fas fa-user-plus"></i>
            Add Donor
        </a>
        <a href="receiver.php">
            <i class="fas fa-hand-holding-heart"></i>
            Receiver
        </a>
        <a href="inventory.php">
            <i class="fas fa-warehouse"></i>
            Inventory
        </a>
        <a href="camp.php">
            <i class="fas fa-campground"></i>
            Camp
        </a>
        <a href="aboutus.html">
            <i class="fas fa-info-circle"></i>
            About
        </a>
        <a href="logout.php" class="logout">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </a>
    </div>
</div>

<!-- CONTENT -->
<div class="content">

<h3 class="content-title">Dashboard Overview</h3>

<div class="cards">
    <div class="card">
        <div class="card-icon">
            <i class="fas fa-users"></i>
        </div>
        <h4>Total Donors</h4>
        <p><?php echo $donor; ?></p>
        <div class="card-trend">
            <i class="fas fa-arrow-up text-success"></i>
            <span>Active donors</span>
        </div>
    </div>

    <div class="card">
        <div class="card-icon">
            <i class="fas fa-hand-holding-medical"></i>
        </div>
        <h4>Total Receivers</h4>
        <p><?php echo $receiver; ?></p>
        <div class="card-trend">
            <i class="fas fa-history"></i>
            <span>Life-saving recipients</span>
        </div>
    </div>

    <div class="card">
        <div class="card-icon">
            <i class="fas fa-tint"></i>
        </div>
        <h4>Total Blood Stock</h4>
        <p><?php echo $stock; ?> <span style="font-size: 1.2rem;">Units</span></p>
        <div class="card-trend">
            <i class="fas fa-box"></i>
            <span>Available for emergencies</span>
        </div>
    </div>

    <div class="card">
        <div class="card-icon">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <h4>Upcoming Camps</h4>
        <p><?php echo $camp; ?></p>
        <div class="card-trend">
            <i class="fas fa-map-marker-alt"></i>
            <span>Community events scheduled</span>
        </div>
    </div>
</div>

<div class="dashboard-container">
    <!-- LOW STOCK ALERT -->
    <div class="dashboard-section">
        <div class="section-header">
            <h3 class="section-title">
                <i class="fas fa-exclamation-triangle"></i>
                Low Stock Alert
            </h3>
            <div class="alert-badge">
                Critical Blood Levels
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Blood Group</th>
                    <th>Units Available</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $hasLowStock = false;
                while($row = mysqli_fetch_assoc($low_stock_q)){ 
                    $hasLowStock = true;
                ?>
                <tr>
                    <td><strong><?php echo $row['blood_group']; ?></strong></td>
                    <td><?php echo $row['units']; ?></td>
                    <td class="warning">Critical (Below 10 units)</td>
                </tr>
                <?php } ?>
                
                <?php if(!$hasLowStock): ?>
                <tr>
                    <td colspan="3" style="text-align: center; color: var(--success); padding: 30px;">
                        <i class="fas fa-check-circle" style="font-size: 1.5rem; margin-bottom: 10px; display: block;"></i>
                        All blood groups have sufficient stock levels.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    
</div>

</div>
</div>

<script>
    // Add simple interactivity
    document.addEventListener('DOMContentLoaded', function() {
        // Animate cards on hover
        const cards = document.querySelectorAll('.card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.card-icon');
                icon.style.opacity = '0.4';
                icon.style.transform = 'scale(1.1)';
            });
            
            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.card-icon');
                icon.style.opacity = '0.2';
                icon.style.transform = 'scale(1)';
            });
        });
        
        // Add click effect to sidebar items
        const sidebarLinks = document.querySelectorAll('.sidebar a');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if(this.href.includes('logout.php')) return;
                
                sidebarLinks.forEach(l => l.style.backgroundColor = '');
                sidebarLinks.forEach(l => l.style.color = '');
                
                this.style.backgroundColor = getComputedStyle(document.documentElement)
                    .getPropertyValue('--primary');
                this.style.color = 'white';
            });
        });
        
        // Highlight current page in sidebar
        const currentPage = window.location.pathname.split('/').pop();
        sidebarLinks.forEach(link => {
            if(link.getAttribute('href') === currentPage) {
                link.style.backgroundColor = getComputedStyle(document.documentElement)
                    .getPropertyValue('--primary');
                link.style.color = 'white';
            }
        });
    });
</script>

</body>
</html>