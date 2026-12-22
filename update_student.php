<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['admin']) && !isset($_SESSION['teacher'])) {
    header("Location: index.php");
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$msg = "";
$error = "";

$result = mysqli_query($conn, "SELECT * FROM student WHERE student_id = $id LIMIT 1");
$row = $result ? mysqli_fetch_assoc($result) : null;

if (!$row) {
    header("Location: edit_student_detail.php");
    exit();
}

if (isset($_POST['update'])) {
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
        $error = "Roll number must be numeric.";
    } elseif ($name === "") {
        $error = "Student name is required.";
    } elseif ($password === "") {
        $error = "Password is required.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE student SET roll_number = ?, name = ?, father_name = ?, mother_name = ?, password = ?, mobile_number = NULLIF(?, ''), email_id = ?, address = ?, date_of_birth = ? WHERE student_id = ?");
        mysqli_stmt_bind_param($stmt, "issssssssi", $roll_number, $name, $father_name, $mother_name, $password, $mobile_number, $email_id, $address, $date_of_birth, $id);

        if (mysqli_stmt_execute($stmt)) {
            $msg = "Student updated successfully.";
            $result = mysqli_query($conn, "SELECT * FROM student WHERE student_id = $id LIMIT 1");
            $row = $result ? mysqli_fetch_assoc($result) : $row;
        } else {
            $error = "Unable to update student. Roll number may already exist.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include "navbar.php"; ?>
<div style="background:#1d3557; padding:8px 20px;">
    <a href="edit_student_detail.php" style="color:white; text-decoration:none; font-size:14px;">Back to Manage Students</a>
</div>
<div class="main">
    <div class="login-card" style="max-width:540px;">
        <div class="title">Update Student</div>
        <?php if ($msg !== "") { ?><p style="color:green; font-weight:bold;"><?php echo htmlspecialchars($msg); ?></p><?php } ?>
        <?php if ($error !== "") { ?><p style="color:red; font-weight:bold;"><?php echo htmlspecialchars($error); ?></p><?php } ?>
        <form method="POST">
            <input type="number" name="roll_number" class="input-box" value="<?php echo htmlspecialchars((string) $row['roll_number']); ?>" placeholder="Roll Number" required>
            <input type="text" name="name" class="input-box" value="<?php echo htmlspecialchars($row['name']); ?>" placeholder="Student Name" required>
            <input type="text" name="father_name" class="input-box" value="<?php echo htmlspecialchars($row['father_name']); ?>" placeholder="Father Name">
            <input type="text" name="mother_name" class="input-box" value="<?php echo htmlspecialchars($row['mother_name']); ?>" placeholder="Mother Name">
            <input type="text" name="mobile_number" class="input-box" value="<?php echo htmlspecialchars((string) $row['mobile_number']); ?>" placeholder="Mobile Number">
            <input type="email" name="email_id" class="input-box" value="<?php echo htmlspecialchars($row['email_id']); ?>" placeholder="Email ID">
            <input type="date" name="date_of_birth" class="input-box" value="<?php echo htmlspecialchars((string) $row['date_of_birth']); ?>">
            <textarea name="address" class="input-box" placeholder="Address" style="min-height:100px;"><?php echo htmlspecialchars($row['address']); ?></textarea>
            <input type="text" name="password" class="input-box" value="<?php echo htmlspecialchars($row['password']); ?>" placeholder="Password" required>
            <button type="submit" name="update" class="login-btn">Update Student</button>
        </form>
    </div>
</div>
</body>
</html>
