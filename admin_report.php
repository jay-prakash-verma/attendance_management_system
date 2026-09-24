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
$sql = "SELECT attendance.date, attendance.status, teachers.name
        FROM attendance
        JOIN teachers
        ON attendance.teacher_id = teachers.id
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
<html>

<head>

    <title>Attendance Report - SN Sinha College</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background: #f4f6f9;
        }

        /* DASHBOARD LAYOUT */
        .dashboard-container {
            display: flex;
            height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 230px;
            background: #1d3557;
            color: white;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 25px;
            font-size: 16px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #457b9d;
            padding-left: 35px;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            padding: 30px;
            background: #f1f5f9;
        }

        /* CARD */
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .1);
            margin-bottom: 20px;
        }

        /* TITLE */
        .title {
            font-size: 28px;
            color: #1d3557;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* FILTER INPUTS */
        .input-box {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        /* BUTTON */
        .filter-btn {
            padding: 10px 18px;
            border: none;
            background: #1d3557;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .reset-btn {
            padding: 10px 18px;
            border: none;
            background: #e63946;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }

        /* TABLE BOX */
        .table-box {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #1d3557;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f2f6ff;
        }

        /* STATUS COLORS */
        .present {
            color: green;
            font-weight: bold;
        }

        .absent {
            color: red;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->
    <?php include "navbar.php"; ?>

    <div class="dashboard-container">

        <!-- SIDEBAR -->
        <div class="sidebar">

            <h2>Admin Panel</h2>

            <a href="admin_dashboard.php">🏠 Dashboard</a>
            <a href="add_teacher.php">➕ Add Teacher</a>
            <a href="edit_teacher.php">✏ Manage Teachers</a>
            <a href="admin_report.php">📊 Attendance Report</a>
            <a href="logout.php">🚪 Logout</a>

        </div>

        <div class="main-content">

            <div class="title">📊 Teachers Attendance Report</div>

            <!-- FILTER FORM -->
            <div class="card">

                <form method="GET" style="display:flex;gap:15px;flex-wrap:wrap;">

                    <select name="teacher" class="input-box">

                        <option value="">All Teachers</option>

                        <?php while ($t = mysqli_fetch_assoc($teachers)) { ?>

                            <option value="<?php echo $t['name']; ?>"
                                <?php if ($teacher == $t['name']) echo "selected"; ?>>

                                <?php echo $t['name']; ?>

                            </option>

                        <?php } ?>

                    </select>

                    <select name="month" class="input-box">

                        <option value="">All Months</option>
                        <option value="1">January</option>
                        <option value="2">February</option>
                        <option value="3">March</option>
                        <option value="4">April</option>
                        <option value="5">May</option>
                        <option value="6">June</option>
                        <option value="7">July</option>
                        <option value="8">August</option>
                        <option value="9">September</option>
                        <option value="10">October</option>
                        <option value="11">November</option>
                        <option value="12">December</option>

                    </select>

                    <button type="submit" class="filter-btn">Filter</button>

                    <a href="admin_report.php" class="reset-btn">Reset</a>

                </form>

            </div>

            <!-- TABLE -->
            <div class="card">

                <div class="table-box">

                    <table>

                        <tr>
                            <th>Teacher Name</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>

                        <?php while ($row = mysqli_fetch_assoc($query)) { ?>

                            <tr>

                                <td><?php echo $row['name']; ?></td>
                                

                                <td><?php echo $row['date']; ?></td>

                                <td class="<?php echo strtolower($row['status']); ?>">
                                    <?php echo $row['status']; ?>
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