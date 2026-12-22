<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['admin']) && !isset($_SESSION['teacher'])) {
    header("Location: index.php");
    exit();
}

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS student_attendance (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Absent',
    remarks VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY student_day (student_id, attendance_date)
)");

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$month = isset($_GET['month']) ? trim($_GET['month']) : "";
$status = isset($_GET['status']) ? trim($_GET['status']) : "";

$conditions = ["1=1"];
if ($search !== "") {
    $safe_search = mysqli_real_escape_string($conn, $search);
    $conditions[] = "(student.name LIKE '%$safe_search%' OR student.roll_number LIKE '%$safe_search%' OR student.student_id LIKE '%$safe_search%')";
}
if ($month !== "") {
    $safe_month = mysqli_real_escape_string($conn, $month);
    $conditions[] = "DATE_FORMAT(student_attendance.attendance_date, '%Y-%m') = '$safe_month'";
}
if ($status !== "") {
    $safe_status = mysqli_real_escape_string($conn, $status);
    $conditions[] = "student_attendance.status = '$safe_status'";
}

$where = implode(" AND ", $conditions);
$query = mysqli_query($conn, "SELECT student.student_id, student.roll_number, student.name, student_attendance.attendance_date, student_attendance.status, student_attendance.remarks
FROM student
LEFT JOIN student_attendance ON student.student_id = student_attendance.student_id
WHERE $where
ORDER BY student_attendance.attendance_date DESC, student.student_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance Report</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { background: #f4f6f9; }
        .report-wrap { padding: 24px; }
        .report-card { background: white; border-radius: 14px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); padding: 22px; }
        .filters { display: grid; grid-template-columns: 2fr 1fr 1fr auto auto; gap: 12px; margin-bottom: 18px; }
        .filters input, .filters select { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; }
        .btn-main, .btn-reset { border: none; border-radius: 8px; padding: 10px 16px; text-decoration: none; cursor: pointer; }
        .btn-main { background: #1d3557; color: white; }
        .btn-reset { background: #dc3545; color: white; display:inline-flex; align-items:center; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 760px; }
        th, td { padding: 12px 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #1d3557; color: white; }
        @media (max-width: 900px) { .filters { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 640px) { .report-wrap { padding: 14px; } .filters { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include "teacher_navbar.php"; ?>
    <div class="report-wrap">
        <div class="report-card">
            <h2 style="color:#1d3557; margin-bottom:16px;">Student Attendance Report</h2>
            <form method="GET" class="filters">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by student name, roll no, or ID">
                <input type="month" name="month" value="<?php echo htmlspecialchars($month); ?>">
                <select name="status">
                    <option value="">All Status</option>
                    <option value="Present" <?php if ($status === 'Present') echo 'selected'; ?>>Present</option>
                    <option value="Absent" <?php if ($status === 'Absent') echo 'selected'; ?>>Absent</option>
                </select>
                <button type="submit" class="btn-main">Filter</button>
                <a href="student_report.php" class="btn-reset">Reset</a>
            </form>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>Student ID</th>
                        <th>Roll Number</th>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                    <?php if ($query && mysqli_num_rows($query) > 0) { while ($row = mysqli_fetch_assoc($query)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars((string) $row['student_id']); ?></td>
                            <td><?php echo htmlspecialchars((string) $row['roll_number']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo $row['attendance_date'] ? htmlspecialchars(date("d M Y", strtotime($row['attendance_date']))) : '-'; ?></td>
                            <td style="color:<?php echo $row['status'] === 'Present' ? 'green' : ($row['status'] === 'Absent' ? 'red' : '#334155'); ?>; font-weight:bold;"><?php echo htmlspecialchars($row['status'] ?: '-'); ?></td>
                            <td><?php echo htmlspecialchars($row['remarks'] ?: '-'); ?></td>
                        </tr>
                    <?php } } else { ?>
                        <tr><td colspan="6" style="text-align:center;">No student attendance records found.</td></tr>
                    <?php } ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
