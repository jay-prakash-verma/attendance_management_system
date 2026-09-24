<?php
session_start();
include "includes/db.php";

// Check admin login
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
}

// DELETE Teacher
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $delete_query = "DELETE FROM teachers WHERE id='$id'";
    mysqli_query($conn, $delete_query);
    header("Location: edit_teacher.php");
}

// FETCH ALL TEACHERS
$query = "SELECT * FROM teachers";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Teachers - SN Sinha College</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
      /* Use same dashboard layout */
.dashboard{
    display: flex;
    min-height: calc(100vh - 70px); /* subtract navbar height */
}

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

/* Title same style */
.title{
    font-size: 28px;
    color: #1d3557;
    margin-bottom: 20px;
    font-weight: bold;
}

/* TABLE — only polished but same theme */
table{
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
}

th, td{
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

th{
    background: #1d3557; /* SAME dashboard color */
    color: white;
    font-weight: 600;
}

tr:hover{
    background: #f1f5fb; /* soft dashboard hover */
}

/* Buttons same dashboard feel */
.edit-btn{
    padding: 6px 12px;
    background: #2a9d8f;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
}

.delete-btn{
    padding: 6px 12px;
    background: #e63946;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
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
        <div class="title">👨‍🏫 Manage Teachers</div>

        <table>
            <tr>
                <th>ID</th>
                <th>Teacher Name</th>
                <th>Department</th>
                 <th>Mobile Number</th>
                <th>Password</th>
                <th>Action</th>
            </tr>

            <?php while($row = mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['dept']; ?></td>
                  <td><?php echo $row['mobile_number']; ?></td>
                <td><?php echo $row['password']; ?></td>
                <td>
                   <a href="update_teacher.php?id=<?php echo $row['teacher_id']; ?>" class="edit-btn">Edit</a>
                    <a href="edit_teacher.php?delete=<?php echo $row['id']; ?>" 
                       class="delete-btn"
                       onclick="return confirm('Are you sure to delete this teacher?')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php } ?>

        </table>
    </div>

</div>

</body>
</html>