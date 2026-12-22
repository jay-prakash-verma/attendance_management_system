<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = (int) $_SESSION['student_id'];
$today = date("Y-m-d");
$month = date("Y-m");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS student_attendance (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Absent',
    remarks VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY student_day (student_id, attendance_date)
)");


$student_result = mysqli_query($conn, "SELECT * FROM student WHERE student_id = $student_id LIMIT 1");
$student = $student_result ? mysqli_fetch_assoc($student_result) : null;

if (!$student) {
    session_destroy();
    header("Location: student_login.php");
    exit();
}

$today_query = mysqli_query($conn, "SELECT status FROM student_attendance WHERE student_id = $student_id AND attendance_date = '$today' LIMIT 1");
$today_status = "Absent";
if ($today_query && mysqli_num_rows($today_query) > 0) {
    $today_row = mysqli_fetch_assoc($today_query);
    $today_status = $today_row['status'];
}

$month_query = mysqli_query($conn, "SELECT COUNT(*) AS total_days,
    SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) AS present_days,
    SUM(CASE WHEN status='Absent' THEN 1 ELSE 0 END) AS absent_days
    FROM student_attendance
    WHERE student_id = $student_id AND DATE_FORMAT(attendance_date, '%Y-%m') = '$month'");
$month_data = $month_query ? mysqli_fetch_assoc($month_query) : ['total_days' => 0, 'present_days' => 0, 'absent_days' => 0];
$total_days = (int) ($month_data['total_days'] ?? 0);
$present_days = (int) ($month_data['present_days'] ?? 0);
$absent_days = (int) ($month_data['absent_days'] ?? 0);
$percent = $total_days > 0 ? round(($present_days / $total_days) * 100) : 0;

$history = mysqli_query($conn, "SELECT attendance_date, status, remarks, created_at FROM student_attendance WHERE student_id = $student_id ORDER BY attendance_date DESC, created_at DESC LIMIT 50");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { background: #f4f6f9; }
        .student-wrap { max-width: 1100px; margin: 0 auto; padding: 24px; }
        .student-top { margin-bottom: 18px; }
        .student-top h1 { color: #1d3557; font-size: 28px; margin-bottom: 6px; }
        .student-top p { color: #64748b; }
        .student-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .student-card { background: white; border-radius: 14px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); padding: 22px; }
        .student-card h2 { color: #1d3557; margin-bottom: 16px; }
        .student-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 16px; }
        .student-btn { display: inline-flex; align-items: center; justify-content: center; text-decoration: none; border-radius: 10px; padding: 11px 16px; font-weight: 600; }
        .student-btn-primary { background: #1d3557; color: #ffffff; }
        .student-btn-secondary { background: #e2e8f0; color: #1e293b; }
        .status-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; margin-bottom: 12px; }
        .status-box span { display: block; color: #64748b; font-size: 12px; margin-bottom: 4px; }
        .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .stat-box { color: white; border-radius: 12px; padding: 16px; }
        .present-box { background: #198754; }
        .absent-box { background: #dc3545; }
        .percent-box { background: #1d3557; }
        .profile-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .profile-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; }
        .profile-box span { display: block; color: #64748b; font-size: 12px; margin-bottom: 4px; }
        .full-width { grid-column: 1 / -1; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 620px; }
        th, td { padding: 12px 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #1d3557; color: white; }
        .nav-links a.active-link { color: #ffd166; font-weight: bold; }
        @media (max-width: 900px) { .student-grid, .stats, .profile-grid { grid-template-columns: 1fr; } }
        @media (max-width: 640px) { .student-wrap { padding: 14px; } .student-top h1 { font-size: 24px; } }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">
        <img src="logo.png" class="nav-logo" alt="SNS Logo">
        SN Sinha College Jehanabad
    </div>
    <div class="nav-links" id="navLinks">
        <a href="student_dashboard.php" class="active-link">Home</a>
        <a href="student_profile.php">View Profile</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

    <div class="student-wrap">
        <div class="student-top">
            <h1>Student Attendance Dashboard</h1>
            <p>Welcome, <?php echo htmlspecialchars($student['name'] ?: 'Student'); ?>. Your dashboard now shows your attendance and complete student details in one place.</p>
        </div>

        <div class="student-grid">
            <div class="student-card">
                <h2>Attendance Summary</h2>
                <div class="status-box">
                    <span>Today's Attendance</span>
                    <strong style="color:<?php echo $today_status === 'Present' ? 'green' : 'red'; ?>;"><?php echo htmlspecialchars($today_status); ?></strong>
                </div>
                <div class="stats">
                    <div class="stat-box present-box"><div>Present</div><strong><?php echo $present_days; ?></strong></div>
                    <div class="stat-box absent-box"><div>Absent</div><strong><?php echo $absent_days; ?></strong></div>
                    <div class="stat-box percent-box"><div>Month %</div><strong><?php echo $percent; ?>%</strong></div>
                </div>
                <div class="student-actions">
                    <a href="student_edit_profile.php" class="student-btn student-btn-primary">Edit Details</a>
                    <a href="student_profile.php" class="student-btn student-btn-secondary">Profile Page</a>
                </div>
            </div>

            <div class="student-card">
                <h2>Student Details</h2>
                <div class="profile-grid">
                    <div class="profile-box"><span>Student ID</span><strong><?php echo htmlspecialchars((string) $student['student_id']); ?></strong></div>
                    <div class="profile-box"><span>Roll Number</span><strong><?php echo htmlspecialchars((string) $student['roll_number']); ?></strong></div>
                    <div class="profile-box"><span>Name</span><strong><?php echo htmlspecialchars($student['name'] ?: '-'); ?></strong></div>
                    <div class="profile-box"><span>Mobile Number</span><strong><?php echo htmlspecialchars((string) ($student['mobile_number'] ?? '-')); ?></strong></div>
                    <div class="profile-box"><span>Father Name</span><strong><?php echo htmlspecialchars($student['father_name'] ?: '-'); ?></strong></div>
                    <div class="profile-box"><span>Mother Name</span><strong><?php echo htmlspecialchars($student['mother_name'] ?: '-'); ?></strong></div>
                    <div class="profile-box"><span>Email ID</span><strong><?php echo htmlspecialchars($student['email_id'] ?: '-'); ?></strong></div>
                    <div class="profile-box"><span>Date of Birth</span><strong><?php echo htmlspecialchars((string) ($student['date_of_birth'] ?? '-')); ?></strong></div>
                    <div class="profile-box full-width"><span>Address</span><strong><?php echo htmlspecialchars($student['address'] ?: '-'); ?></strong></div>
                </div>
            </div>

            <div class="student-card" style="grid-column: 1 / -1;">
                <h2>Recent Attendance</h2>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Remarks</th>
                        </tr>
                        <?php if ($history && mysqli_num_rows($history) > 0) { while ($row = mysqli_fetch_assoc($history)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars(date("d M Y", strtotime($row['attendance_date']))); ?></td>
                                <td style="color:<?php echo $row['status'] === 'Present' ? 'green' : 'red'; ?>; font-weight:bold;"><?php echo htmlspecialchars($row['status']); ?></td>
                                <td><?php echo htmlspecialchars($row['remarks'] ?: '-'); ?></td>
                            </tr>
                        <?php } } else { ?>
                            <tr><td colspan="3" style="text-align:center;">No attendance record found.</td></tr>
                        <?php } ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
