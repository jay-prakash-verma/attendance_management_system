<?php
session_start();
include("includes/db.php");
include("teacher_navbar.php");
// include("css/teacher_dashbord.css")

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

$teacher_id = $_SESSION['teacher'];
$today = date("Y-m-d"); // current date ke liye 
$time = date("H:i:s");      // current time ke liye
$today_display = date("d M Y", strtotime($today));
$time_display = date("h:i A", strtotime($time));


/* MARK ATTENDANCE */
// if (isset($_POST['mark'])) {
//     $status = $_POST['status'];

//     // Check if attendance already marked today
//     $check = mysqli_query($conn, "SELECT teacher_id FROM teacher WHERE teacher_id='$teacher_id' AND date='$today'");

//     if (mysqli_num_rows($check) == 0) {
//         $query = "INSERT INTO attendance (teacher_id, date, time, status)
//         VALUES ('$teacher_id', '$today', '$time', '$status')";
//         mysqli_query($conn, $query);
//     }
// }

/* FETCH REPORT */
$report_query = mysqli_query(
    $conn,
    "SELECT * FROM attendance WHERE teacher_id='$teacher_id' ORDER BY date DESC"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
 <link rel="stylesheet" href="css/teacher_dashbord.css">
 

</head>

<body>

    <div class="maincontainer">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-links">
               
                <div class="logout-bar">
                     <p>  Welcome,</p>
                   <strong><?php echo $_SESSION['teacher_name']; ?></strong> &nbsp;&nbsp;
                </div>

                <a href="teacher_dashboard.php">🏠 Dashboard</a>
                <a href="add_new_student.php">➕ Add New Student</a>
                <a href="edit_student_detail.php">✏️ Manage Student</a>
                <a href="student_report.php">📊Student Attendance Report</a>
                <a href="logout.php">🚪 Logout</a>
            </div>
        </div>
        <div class="container">

            <!-- Logout bar -->


            <div class="card" id="camra_card">
                <?php
                // Check if attendance already marked
                $already = mysqli_query($conn, "SELECT teacher_id, status FROM attendance WHERE teacher_id='$teacher_id' AND date='$today'");
                $already_row = mysqli_fetch_assoc($already);
                ?>

                <div class="camera-card-content">
                    
                    <h2 class="camera-card-title">Mark your attendance with Face verification</h2>
                    <p class="camera-card-text">
                        Open the camera, click a clear selfie, and submit today's attendance in one quick flow.
                        This keeps the entry process simple, secure, and easy to use on both mobile and desktop.
                    </p>

                    <div class="camera-meta">
                        
                        <div class="camera-pill">Mode: Live Camera Access</div>
                    </div>

                    <div class="camera-steps">
                        <div class="camera-step">
                            <strong>1. Open Camera</strong>
                            <span>Allow browser access when the camera permission popup appears.</span>
                        </div>
                        <div class="camera-step">
                            <strong>2. Take Selfie</strong>
                            <span>Capture a bright and clear photo so attendance can be saved smoothly.</span>
                        </div>
                        <div class="camera-step">
                            <strong>3. Submit Entry</strong>
                            <span>Confirm the selfie and complete your present mark for today.</span>
                        </div>
                    </div>
                </div>

                <div class="camera-card-side">
                    <?php if ($already_row): ?>
                        <p class="camera-status">
                            <strong>Attendance already marked</strong>
                            Status: <?php echo $already_row['status']; ?>
                        </p>
                        <p class="camera-note">Today's attendance is already saved in the system.</p>
                    <?php else: ?>
                        <p class="camera-status">
                            <strong>Ready for today's entry</strong>
                            Click below to open the camera and complete your selfie attendance.
                        </p>
                        <div class="camera-datetime">
                            <span class="camera-datetime-label">Attendance Date</span>
                            <span class="camera-datetime-value"><?php echo $today_display; ?></span>
                            <span class="camera-datetime-time"><?php echo $time_display; ?></span>
                        </div>
                        <a href="camara_attendance.php" class="camera-action">Click Selfie</a>
                        
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <h2>📋 Your Attendance Report</h2>

                <div class="table-responsive">
                    <table>
                        <tr>
                            <th>Date</th>
                            <th>Entry Time</th>
                            <th>Status</th>

                        </tr>

                        <?php while ($row = mysqli_fetch_assoc($report_query)) { ?>
                            <tr>
                                <td ><?php echo date("d M Y", strtotime($row['date'])); ?></td>
                                <td><?php echo date("h:i A", strtotime($row['time'])); ?></td>
                                <td
                                    style="color: <?php echo ($row['status'] == 'Present') ? 'green' : 'red'; ?>; font-weight:bold;">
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
