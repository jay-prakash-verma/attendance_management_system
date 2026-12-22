<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = (int) $_SESSION['student_id'];
$student_result = mysqli_query($conn, "SELECT * FROM student WHERE student_id = $student_id LIMIT 1");
$student = $student_result ? mysqli_fetch_assoc($student_result) : null;

if (!$student) {
    session_destroy();
    header("Location: student_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { background: #f4f6f9; }
        .detail-wrap { max-width: 980px; margin: 0 auto; padding: 24px; }
        .detail-card { background: #ffffff; border-radius: 14px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); padding: 22px; }
        .detail-card h2 { color: #1d3557; margin-bottom: 16px; }
        .detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .detail-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; }
        .detail-box span { display: block; color: #64748b; font-size: 12px; margin-bottom: 4px; }
        .full { grid-column: 1 / -1; }
        .nav-links a.active-link { color: #ffd166; font-weight: bold; }
        @media (max-width: 640px) {
            .detail-wrap { padding: 14px; }
            .detail-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="navbar">
    <div class="logo">
        <img src="logo.png" class="nav-logo" alt="SNS Logo">
        SN Sinha College Jehanabad
    </div>
    <div class="nav-links" id="navLinks">
        <a href="student_dashboard.php">Home</a>
        <a href="student_profile.php" class="active-link">View Profile</a>
        <a href="student_edit_profile.php">Edit Details</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="detail-wrap">
    <div class="detail-card">
        <h2>Student Profile</h2>
        <div class="detail-grid">
            <div class="detail-box">   <span>Student ID</span><strong><?php echo htmlspecialchars((string) $student['student_id']); ?></strong></div>
            <div class="detail-box">   <span>Roll Number</span><strong><?php echo htmlspecialchars((string) $student['roll_number']); ?></strong></div>
            <div class="detail-box">   <span>Name</span><strong><?php echo htmlspecialchars($student['name'] ?: '-'); ?></strong></div>
            <div class="detail-box">   <span>Mobile</span><strong><?php echo htmlspecialchars((string) $student['mobile_number']); ?></strong></div>
            <div class="detail-box">   <span>Father Name</span><strong><?php echo htmlspecialchars($student['father_name'] ?: '-'); ?></strong></div>
            <div class="detail-box">   <span>Mother Name</span><strong><?php echo htmlspecialchars($student['mother_name'] ?: '-'); ?></strong></div>
            <div class="detail-box">   <span>Email</span><strong><?php echo htmlspecialchars($student['email_id'] ?: '-'); ?></strong></div>
            <div class="detail-box">   <span>Date of Birth</span><strong><?php echo htmlspecialchars((string) $student['date_of_birth']); ?></strong></div>
            <div class="detail-box full">   <span>Address</span><strong><?php echo htmlspecialchars($student['address'] ?: '-'); ?></strong></div>
        </div>
        <div style="margin-top:18px;">
            <a href="student_edit_profile.php" style="display:inline-block; background:#1d3557; color:white; text-decoration:none; padding:10px 16px; border-radius:8px; font-weight:bold;">Edit Details</a>
        </div>
    </div>
</div>
</body>
</html>
