<?php
session_start();
include "includes/db.php";
if(!isset($_SESSION['admin'])){
    header("Location:admin_login.php");
    exit();
}
$total_teacher_query=mysqli_query($conn,"SELECT
 COUNT(id) AS total FROM teachers");
 $total_teacher_row=mysqli_fetch_assoc($total_teacher_query);
 $total_teachers=$total_teacher_row['total'];


$today = date("Y-m-d");
/* TODAY PRESENT */
$present_query = mysqli_query($conn,
"SELECT COUNT(*) AS present FROM attendance 
WHERE date='$today' AND status='Present'");

$present_row = mysqli_fetch_assoc($present_query);
$today_present = $present_row['present'];

/* TODAY ABSENT */
$absent_query = mysqli_query($conn,
"SELECT COUNT(*) AS absent FROM attendance 
WHERE date='$today' AND status='Absent'");

$absent_row = mysqli_fetch_assoc($absent_query);
$today_absent = $absent_row['absent'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Attendance System</title>
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        /* Dashboard Layout */
        .dashboard-container{
            display: flex;
            height: 100vh;
        }

        /* Sidebar */
        .sidebar{
            width: 230px;
            background: #1d3557;
            color: white;
            padding-top: 20px;
        }

        .sidebar h2{
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a{
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 25px;
            font-size: 16px;
            transition: 0.3s;
        }

        .sidebar a:hover{
            background: #457b9d;
            padding-left: 35px;
        }

        /* Main Content */
        .main-content{
            flex: 1;
            padding: 30px;
            background: #f1f5f9;
        }

        /* Top Header */
        .top-bar{
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Cards */
        .card-container{
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .dash-card{
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: 0.3s;
        }

        .dash-card:hover{
            transform: translateY(-5px);
        }

        .dash-card h3{
            color: #1d3557;
            margin-bottom: 10px;
        }

        .dash-card p{
            font-size: 22px;
            font-weight: bold;
            color: #2a9d8f;
        }

    </style>
</head>
<body>
     <?php include "navbar.php"; ?>


<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="admin_dashboard.php">🏠 Dashboard</a>
        <a href="add_teacher.php">➕ Add Teacher</a>
        <a href="edit_teacher.php">✏️ Manage Teachers</a>
        <a href="admin_report.php">📊 Attendance Report</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Top Bar -->
        <div class="top-bar">
            <h2>Attendance Management System - Admin Dashboard</h2>
            <span>Welcome Admin</span>
        </div>

        <!-- Dashboard Cards -->
        <div class="card-container">

            <div class="dash-card">
                <h3>Total Teachers</h3>
                <p><?php echo $total_teachers; ?></p>
            </div>

            <div class="dash-card">
                <h3>Today Attendance</h3>
                <p>7</p>
            </div>

            <div class="dash-card">
                <h3>Present </h3>
                <p><?php echo $today_present ; ?></p>
            </div>

            <div class="dash-card">
                <h3>Absent</h3>
               <p><?php echo $today_absent ; ?></p>
            </div>

        </div>

    </div>

</div>

</body>
</html>