<?php
session_start();
include "includes/db.php";

// Check admin login
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

// DELETE Teacher
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $delete_query = "DELETE FROM teachers WHERE id='$id'";
    mysqli_query($conn, $delete_query);
    header("Location: edit_teacher.php");
    exit();
}

// FETCH ALL TEACHERS
$query = "SELECT * FROM teachers";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Teachers - SN Sinha College</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        body{ background: #f4f6f9; }

        .sidebar-links{
            display: flex;
            flex-direction: column;
        }

        .page-title{
            font-size: 24px;
            color: #1d3557;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* Table wrapper */
        .table-responsive{
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        table{
            width: 100%;
            border-collapse: collapse;
            background: white;
            min-width: 550px;
        }

        th, td{
            padding: 12px 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
        }

        th{
            background: #1d3557;
            color: white;
            font-weight: 600;
        }

        tr:hover{ background: #f1f5fb; }

        .edit-btn{
            padding: 6px 12px;
            background: #2a9d8f;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            margin-right: 4px;
        }

        .delete-btn{
            padding: 6px 12px;
            background: #e63946;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
        }

        @media (max-width: 768px){
            .sidebar{
                width: 100%;
            }
            .sidebar-links{
                flex-direction: row;
                flex-wrap: wrap;
                overflow-x: auto;
            }
            .sidebar-links a{
                white-space: nowrap;
                padding: 10px 14px;
                font-size: 13px;
                border-right: 1px solid rgba(255,255,255,0.1);
            }
            .sidebar-links a:hover{ padding-left: 14px; }
            .page-title{ font-size: 18px; }
        }
    </style>
</head>
<body>

    <?php include "navbar.php"; ?>

    <div class="dashboard-container">

        <!-- Sidebar -->
        <?php include "sidebar.php"; ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="page-title">👨‍🏫 Manage Teachers</div>

            <div class="table-responsive">
                <table>
                    <tr>
                        <th>S. No.</th>
                        <th> Teacher ID</th>
                        <th>Teacher Name</th>
                        <th>Department</th>
                        <th>Mobile Number</th>
                        <th>Password</th>
                        <th>Action</th>
                    </tr>

                    <?php 
                    $sn=1;
                    while($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                       <td><?php echo $sn++; ?></td>
                        <td><?php echo $row['teacher_id']; ?></td>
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

    </div>

</body>
</html>