<?php
session_start();
include("includes/db.php");

if (isset($_SESSION['student_id'])) {
    header("Location: student_dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {
    $student_id = trim($_POST['student_id']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($conn, "SELECT student_id, roll_number, name FROM student WHERE student_id = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "is", $student_id, $password);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['student_id'] = $row['student_id'];
        $_SESSION['student_roll_number'] = $row['roll_number'];
        $_SESSION['student_name'] = $row['name'];
        header("Location: student_dashboard.php");
        exit();
    }

    $error = "Invalid student ID or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "admin_navbar.php"; ?>

    <div class="main">
        <div class="login-card">
            <div class="title">Student Login</div>
            <div class="subtitle">Enter student ID and password</div>

            <?php if ($error !== "") { ?>
                <p style="color:red; font-weight:bold; margin-bottom:12px;"><?php echo htmlspecialchars($error); ?></p>
            <?php } ?>

            <form method="POST">
                <input type="number" name="student_id" class="input-box" placeholder="Enter Student ID" required>
                <input type="password" name="password" class="input-box" placeholder="Enter Password" required>
                <button type="submit" name="login" class="login-btn">Login</button>
            </form>
        </div>
    </div>

    <div class="footer">
        &copy; 2026 SN Sinha College | Student Login
    </div>
</body>
</html>
