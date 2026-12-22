<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['admin']) && !isset($_SESSION['teacher'])) {
    header("Location: index.php");
    exit();
}

$msg = "";
$error = "";
$back_link = isset($_SESSION['admin']) ? "admin_dashboard.php" : "teacher_dashboard.php";

if (isset($_POST['submit'])) {
    $roll_number = trim($_POST['roll_number']);
    $name = trim($_POST['name']);
    $father_name = trim($_POST['father_name']);
    $mother_name = trim($_POST['mother_name']);
    $mobile_number = trim($_POST['mobile_number']);
    $email_id = trim($_POST['email_id']);
    $address = trim($_POST['address']);
    $date_of_birth = trim($_POST['date_of_birth']) ?: null;
    $password = trim($_POST['password']);

    if ($roll_number === "" || !ctype_digit($roll_number)) {
        $error = "Roll number must contain numbers only.";
    } elseif ($name === "") {
        $error = "Student name is required.";
    } elseif ($password === "") {
        $error = "Password is required.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO student (roll_number, name, father_name, mother_name, password, mobile_number, email_id, address, date_of_birth) VALUES (?, ?, ?, ?, ?, NULLIF(?, ''), ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "issssssss", $roll_number, $name, $father_name, $mother_name, $password, $mobile_number, $email_id, $address, $date_of_birth);

        if (mysqli_stmt_execute($stmt)) {
            $msg = "Student added successfully.";
        } else {
            $error = "Unable to add student. Roll number may already exist.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include "teacher_navbar.php"; ?>
<div style="background:#1d3557; padding:8px 20px;">
    <a href="<?php echo $back_link; ?>" style="color:white; text-decoration:none; font-size:14px;">Back to Dashboard</a>
</div>
<div class="main">
    <div class="login-card" style="max-width:540px;">
        <div class="title">Add New Student</div>
        <?php if ($msg !== "") { ?><p style="color:green; font-weight:bold;"><?php echo htmlspecialchars($msg); ?></p><?php } ?>
        <?php if ($error !== "") { ?><p style="color:red; font-weight:bold;"><?php echo htmlspecialchars($error); ?></p><?php } ?>
        <form method="POST">
            <input type="number" name="roll_number" class="input-box" placeholder="Roll Number" required>
            <input type="text" name="name" class="input-box" placeholder="Student Name" required>
            <input type="text" name="father_name" class="input-box" placeholder="Father Name">
            <input type="text" name="mother_name" class="input-box" placeholder="Mother Name">
            <input type="text" name="mobile_number" class="input-box" placeholder="Mobile Number">
            <input type="email" name="email_id" class="input-box" placeholder="Email ID">
            <input type="date" name="date_of_birth" class="input-box">
            <textarea name="address" class="input-box" placeholder="Address" style="min-height:100px;"></textarea>
            <input type="text" name="password" class="input-box" placeholder="Password" required>
            <button type="submit" name="submit" class="login-btn">Add Student</button>
        </form>
    </div>
</div>
</body>
</html>
