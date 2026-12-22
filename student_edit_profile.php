<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = (int) $_SESSION['student_id'];
$success = "";
$error = "";

$student_result = mysqli_query($conn, "SELECT * FROM student WHERE student_id = $student_id LIMIT 1");
$student = $student_result ? mysqli_fetch_assoc($student_result) : null;

if (!$student) {
    session_destroy();
    header("Location: student_login.php");
    exit();
}

if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $father_name = trim($_POST['father_name']);
    $mother_name = trim($_POST['mother_name']);
    $mobile_number = trim($_POST['mobile_number']);
    $email_id = trim($_POST['email_id']);
    $address = trim($_POST['address']);
    $date_of_birth = trim($_POST['date_of_birth']);
    $password = trim($_POST['password']);

    if ($name === "") {
        $error = "Student name is required.";
    } elseif ($password === "") {
        $error = "Password is required.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE student SET name = ?, father_name = ?, mother_name = ?, mobile_number = NULLIF(?, ''), email_id = ?, address = ?, date_of_birth = NULLIF(?, ''), password = ? WHERE student_id = ?");
        mysqli_stmt_bind_param($stmt, "ssssssssi", $name, $father_name, $mother_name, $mobile_number, $email_id, $address, $date_of_birth, $password, $student_id);

        if ($stmt && mysqli_stmt_execute($stmt)) {
            $_SESSION['student_name'] = $name;
            $success = "Your details were updated successfully.";
            $student_result = mysqli_query($conn, "SELECT * FROM student WHERE student_id = $student_id LIMIT 1");
            $student = $student_result ? mysqli_fetch_assoc($student_result) : $student;
        } else {
            $error = "Unable to update details right now.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Details</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { background: #f4f6f9; }
        .edit-wrap { max-width: 760px; margin: 0 auto; padding: 24px; }
        .edit-card { background: #ffffff; border-radius: 14px; box-shadow: 0 6px 18px rgba(0,0,0,0.08); padding: 24px; }
        .edit-card h2 { color: #1d3557; margin-bottom: 8px; }
        .edit-card p { color: #64748b; margin-bottom: 18px; }
        .edit-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .full-width { grid-column: 1 / -1; }
        .input-label { display: block; color: #1e293b; font-weight: 600; margin-bottom: 6px; }
        .read-only-box { background: #e2e8f0; border-radius: 10px; padding: 12px; color: #334155; min-height: 48px; }
        .message-box { padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-weight: 600; }
        .message-success { background: #dcfce7; color: #166534; }
        .message-error { background: #fee2e2; color: #991b1b; }
        .page-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 18px; }
        .page-link { text-decoration: none; border-radius: 10px; padding: 11px 16px; font-weight: 600; }
        .primary-link { background: #1d3557; color: #ffffff; border: none; cursor: pointer; }
        .secondary-link { background: #e2e8f0; color: #1e293b; }
        textarea.input-box { min-height: 110px; resize: vertical; }
        .nav-links a.active-link { color: #ffd166; font-weight: bold; }
        @media (max-width: 640px) {
            .edit-wrap { padding: 14px; }
            .edit-grid { grid-template-columns: 1fr; }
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
        <a href="student_profile.php">View Profile</a>
        <a href="student_edit_profile.php" class="active-link">Edit Details</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="edit-wrap">
    <div class="edit-card">
        <h2>Edit Student Details</h2>
        <p>Update your personal information below. Student ID and roll number are shown for reference.</p>

        <?php if ($success !== "") { ?>
            <div class="message-box message-success"><?php echo htmlspecialchars($success); ?></div>
        <?php } ?>

        <?php if ($error !== "") { ?>
            <div class="message-box message-error"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="POST">
            <div class="edit-grid">
                <div>
                    <label class="input-label">Student ID</label>
                    <div class="read-only-box"><?php echo htmlspecialchars((string) $student['student_id']); ?></div>
                </div>
                <div>
                    <label class="input-label">Roll Number</label>
                    <div class="read-only-box"><?php echo htmlspecialchars((string) $student['roll_number']); ?></div>
                </div>
                <div>
                    <label class="input-label">Student Name</label>
                    <input type="text" name="name" class="input-box" value="<?php echo htmlspecialchars($student['name'] ?: ''); ?>" required>
                </div>
                <div>
                    <label class="input-label">Mobile Number</label>
                    <input type="text" name="mobile_number" class="input-box" value="<?php echo htmlspecialchars((string) ($student['mobile_number'] ?? '')); ?>">
                </div>
                <div>
                    <label class="input-label">Father Name</label>
                    <input type="text" name="father_name" class="input-box" value="<?php echo htmlspecialchars($student['father_name'] ?: ''); ?>">
                </div>
                <div>
                    <label class="input-label">Mother Name</label>
                    <input type="text" name="mother_name" class="input-box" value="<?php echo htmlspecialchars($student['mother_name'] ?: ''); ?>">
                </div>
                <div>
                    <label class="input-label">Email ID</label>
                    <input type="email" name="email_id" class="input-box" value="<?php echo htmlspecialchars($student['email_id'] ?: ''); ?>">
                </div>
                <div>
                    <label class="input-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="input-box" value="<?php echo htmlspecialchars((string) ($student['date_of_birth'] ?? '')); ?>">
                </div>
                <div class="full-width">
                    <label class="input-label">Address</label>
                    <textarea name="address" class="input-box"><?php echo htmlspecialchars($student['address'] ?: ''); ?></textarea>
                </div>
                <div class="full-width">
                    <label class="input-label">Password</label>
                    <input type="text" name="password" class="input-box" value="<?php echo htmlspecialchars($student['password'] ?: ''); ?>" required>
                </div>
            </div>

            <div class="page-actions">
                <button type="submit" name="update" class="page-link primary-link">Save Changes</button>
                <a href="student_dashboard.php" class="page-link secondary-link">Back to Dashboard</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
