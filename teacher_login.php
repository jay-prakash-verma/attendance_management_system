<?php
session_start();
include("includes/db.php");

if(isset($_POST['login']))
{
    $teacher_id = $_POST['teacher_id'];
    $password = $_POST['password'];

    $query = "SELECT * FROM teachers WHERE teacher_id='$teacher_id' AND password='$password'";
    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) == 1)
    {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['teacher'] = $row['teacher_id'];
        $_SESSION['teacher_name'] = $row['name'];
        header("Location: teacher_dashboard.php");
    }
    else
    {
        $error = "Invalid teacher id or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Login - SN Sinha College</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include "admin_navbar.php"; ?>

    <div class="main">
        <div class="login-card">
            <div class="title">👨‍🏫 Teacher Login</div>
            <div class="subtitle">Attendance Management System</div>

            <?php if(isset($error)){ ?>
                <p style="color:red; font-weight:bold;"><?php echo $error; ?></p>
            <?php } ?>

            <form method="POST">
                <input type="text" name="teacher_id" class="input-box" placeholder="Enter Teacher ID" required>
                <input type="password" name="password" class="input-box" placeholder="Enter Password" required>
                <button type="submit" name="login" class="login-btn">Login</button>
            </form>
        </div>
    </div>
    
    <div class="footer">
        © 2026 SN Sinha College | Teacher Panel
    </div>

</body>
</html>
