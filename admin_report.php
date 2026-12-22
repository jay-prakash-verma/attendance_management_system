<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

/* FILTER VALUES */
$teacher = isset($_GET['teacher']) ? $_GET['teacher'] : "";
$month = isset($_GET['month']) ? $_GET['month'] : "";

/* BASE QUERY */
$sql = "SELECT attendance.date,
               attendance.time,
               attendance.status,
               attendance.photo,
               teachers.name
        FROM attendance
        JOIN teachers
        ON attendance.teacher_id = teachers.teacher_id
        WHERE 1";

/* FILTER BY TEACHER */
if ($teacher != "") {
    $sql .= " AND teachers.name='$teacher'";
}

/* FILTER BY MONTH */
if ($month != "") {
    $sql .= " AND MONTH(attendance.date)='$month'";
}

$sql .= " ORDER BY attendance.date DESC";
$query = mysqli_query($conn, $sql);

/* GET TEACHERS FOR DROPDOWN */
$teachers = mysqli_query($conn, "SELECT name FROM teachers");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report - SN Sinha College</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar-links {
            display: flex;
            flex-direction: column;
        }

        /* CARD */
        .report-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .1);
            margin-bottom: 20px;
        }

        /* TITLE */
        .page-title {
            font-size: 24px;
            color: #1d3557;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* FILTER FORM */
        .filter-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-form select,
        .filter-form .input-box {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            flex: 1;
            min-width: 120px;
        }

        .filter-btn {
            padding: 10px 18px;
            border: none;
            background: #1d3557;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            white-space: nowrap;
        }

        .reset-btn {
            padding: 10px 18px;
            border: none;
            background: #e63946;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            white-space: nowrap;
        }

        /* TABLE */
        .table-box {
            max-height: 420px;
            overflow-y: auto;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 350px;
        }

        th {
            background: #1d3557;
            color: white;
            padding: 12px 10px;
            white-space: nowrap;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f2f6ff;
        }

        .present {
            color: green;
            font-weight: bold;
        }

        .absent {
            color: red;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
            }

            .sidebar-links {
                flex-direction: row;
                flex-wrap: wrap;
                overflow-x: auto;
            }

            .sidebar-links a {
                white-space: nowrap;
                padding: 10px 14px;
                font-size: 13px;
                border-right: 1px solid rgba(255, 255, 255, 0.1);
            }

            .sidebar-links a:hover {
                padding-left: 14px;
            }

            .page-title {
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .filter-form {
                flex-direction: column;
            }

            .filter-form select,
            .filter-btn,
            .reset-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <?php include "admin_navbar.php"; ?>

    <div class="dashboard-container">

        <!-- SIDEBAR -->
    <?php include "sidebar.php"; ?>

        <div class="main-content">

            <div class="page-title">📊 Teachers Attendance Report</div>

            <!-- FILTER FORM -->
            <div class="report-card">
                <form method="GET" class="filter-form">

                    <select name="teacher">
                        <option value="">All Teachers</option>
                        <?php while ($t = mysqli_fetch_assoc($teachers)) { ?>
                            <option value="<?php echo $t['name']; ?>" <?php if ($teacher == $t['name'])
                                   echo "selected"; ?>>
                                <?php echo $t['name']; ?>
                            </option>
                        <?php } ?>
                    </select>

                    <select name="month">
                        <option value="">All Months</option>
                        <option value="1" <?php if ($month == '1')
                            echo 'selected'; ?>>January</option>
                        <option value="2" <?php if ($month == '2')
                            echo 'selected'; ?>>February</option>
                        <option value="3" <?php if ($month == '3')
                            echo 'selected'; ?>>March</option>
                        <option value="4" <?php if ($month == '4')
                            echo 'selected'; ?>>April</option>
                        <option value="5" <?php if ($month == '5')
                            echo 'selected'; ?>>May</option>
                        <option value="6" <?php if ($month == '6')
                            echo 'selected'; ?>>June</option>
                        <option value="7" <?php if ($month == '7')
                            echo 'selected'; ?>>July</option>
                        <option value="8" <?php if ($month == '8')
                            echo 'selected'; ?>>August</option>
                        <option value="9" <?php if ($month == '9')
                            echo 'selected'; ?>>September</option>
                        <option value="10" <?php if ($month == '10')
                            echo 'selected'; ?>>October</option>
                        <option value="11" <?php if ($month == '11')
                            echo 'selected'; ?>>November</option>
                        <option value="12" <?php if ($month == '12')
                            echo 'selected'; ?>>December</option>
                    </select>

                    <button type="submit" class="filter-btn">🔍 Filter</button>
                    <a href="admin_report.php" class="reset-btn">✖ Reset</a>

                </form>
            </div>

            <!-- TABLE -->
            <div class="report-card">
                <div class="table-box">
                    <table>
                        <tr>
                            <th>Teacher Name</th>
                            <th>Date</th>
                            <th> Present Time</th>
                            <th>Status</th>
                            <th>Photo</th>
                        </tr>

                        <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                            <tr>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $row['date']; ?></td>
                                <td> <?php echo $row['time']; ?></td>
                                <td class="<?php echo strtolower($row['status']); ?>">
                                    <?php echo $row['status']; ?>
                                </td>
                                <!-- <td>
                                    <img src="<?php echo $row['photo']; ?>" width="80" height="80">
                                </td> -->
                                <td>
<?php if(!empty($row['photo'])) { ?>
    <img src="<?php echo $row['photo']; ?>" width="80" height="80" style="border-radius:6px;">
<?php } else { ?>
    No Image
<?php } ?>
</td>
                            </tr>
                        <?php } ?>

                    </table>
                </div>
            </div>

        </div>

    </div>

</body>

</html>