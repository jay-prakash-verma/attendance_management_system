<?php
session_start();
include "includes/db.php";
if(!isset($_SESSION['admin'])){
    header("Location:admin_login.php");
    exit();
}
$total_teacher_query=mysqli_query($conn,"SELECT COUNT(id) AS total FROM teachers");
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

/* present persentage */
$attendance_percent=0;
if($total_teachers>0){
    $attendance_percent=round(($today_present/$total_teachers)*100);

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Attendance System</title>
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        /* Sidebar nav links wrapper for mobile scroll */
        .sidebar-links{
            display: flex;
            flex-direction: column;
        }


        .admin-action-btn{
            display: inline-block;
            background: #1d3557;
            color: white;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .admin-action-btn:hover{
            background: #274c77;
        }

        @media (max-width: 768px){
            .sidebar{
                width: 100%;
                flex-direction: column;
            }
            .sidebar h2{
                margin-bottom: 5px;
            }
            .sidebar-links{
                flex-direction: row;
                flex-wrap: wrap;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .sidebar-links a{
                white-space: nowrap;
                padding: 10px 14px;
                font-size: 13px;
                border-bottom: none;
                border-right: 1px solid rgba(255,255,255,0.1);
            }
            .sidebar-links a:hover{
                padding-left: 14px;
            }
        }
    </style>
</head>
<body>
    <?php include "admin_navbar.php"; ?>

<div class="dashboard-container">

    <!-- Sidebar -->
   <?php include "sidebar.php"; ?>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Top Bar -->
        <div class="top-bar">
            <h2>Admin Dashboard</h2>
            <span>Welcome, Admin</span>
        </div>

        <!-- Dashboard Cards -->
        <div class="card-container">

            <div class="dash-card">
                <h3>Total Teachers</h3>
                <p><?php echo $total_teachers; ?></p>
            </div>

            <div class="dash-card">
               <h3>Percentage</h3>
               <p><?php echo $attendance_percent ; ?>%</p>
            </div>

            <div class="dash-card">
                <h3>Present Today</h3>
                <p><?php echo $today_present; ?></p>
            </div>

            <div class="dash-card">
                <h3>Absent Today</h3>
                <p><?php echo $today_absent; ?></p>
            </div>

        </div>

    

    </div>

</div>

</body>
</html>
