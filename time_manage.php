<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

/* UPDATE TIME */
if (isset($_POST['save'])) {
    $time = $_POST['time'];

    mysqli_query($conn, "UPDATE teacher_attendance_time SET cutoff_time='$time' WHERE id=1");

    $msg = "Time Updated Successfully!";
}

/* FETCH CURRENT TIME */
$result = mysqli_query($conn, "SELECT cutoff_time FROM teacher_attendance_time WHERE id=1");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Set Attendance Time</title>
    <link rel="stylesheet" href="css/style.css">

    <style>
        .time-page {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            min-height: calc(100vh - 60px);
        }

        .time-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .time-form input {
            padding: 10px;
            width: 100%;
            margin: 10px 0 14px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        .time-form button {
            padding: 10px 20px;
            background: #1d3557;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .time-message {
            color: green;
            margin: 10px 0 14px;
        }

        @media (max-width: 768px) {
            .time-page {
                min-height: auto;
                padding: 20px 12px;
            }
        }
    </style>

</head>

<body>
    <?php include "navbar.php"; ?>

    <div class="dashboard-container">
        <?php include "sidebar.php"; ?>

        <div class="time-page">
            <div class="time-card">
                <h2>Set Attendance Time</h2>

                <?php if (isset($msg)) echo "<p class='time-message'>$msg</p>"; ?>

                <form method="POST" class="time-form">
                    <input type="time" name="time" value="<?php echo $row['cutoff_time']; ?>" required>
                    <button type="submit" name="save">Save</button>
                </form>
            </div>
        </div>

    </div>

</body>

</html>
