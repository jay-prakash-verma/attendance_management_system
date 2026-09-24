<?php
session_start();
include "includes/db.php";

$error = "";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) == 1){
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SN Sinha College</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="main">
    <div class="login-card">
        <div class="title">🔐 Admin Login</div>
        <div class="subtitle">Attendance Management System</div>

        <!-- Error Message -->
        <?php if($error != ""){ ?>
            <p style="color:red; font-weight:bold;"><?php echo $error; ?></p>
        <?php } ?>

        <form method="POST">
            <input type="text" name="username" class="input-box" placeholder="Enter Admin Username" required>

            <input type="password" name="password" class="input-box" placeholder="Enter Password" required>

            <!-- VERY IMPORTANT name="login" -->
            <button type="submit" name="login" class="login-btn">Login</button>
        </form>
    </div>
</div>

<div class="footer">
    © 2026 SN Sinha College | Admin Panel
</div>

</body>
</html>