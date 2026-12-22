<?php
session_start();
include "includes/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$msg = "";

if(isset($_POST['submit'])){
    $teacher_id = $_POST['teacher_id'];
    $name = $_POST['name'];
    $dept= $_POST['dept'];
    $mobile_number= $_POST['mobile_number'];
    $password = $_POST['password'];

    // ----------------------------
    // Validation
    // teacher_id numeric only
    if(!ctype_digit($teacher_id)){
        $msg = "Error: Teacher UID must contain numbers only!";
    }
    // name letters only
    elseif(preg_match('/[0-9]/', $name)){
        $msg = "Error: Teacher name cannot contain numbers!";
    }
    // password must contain at least 1 special symbol
    elseif(!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)){
        $msg = "Error: Password must contain at least 1 special character!";
    }
    else {
        // All validations passed, insert into DB
        $sql = "INSERT INTO teachers (teacher_id, name, dept, mobile_number, password)
                VALUES ('$teacher_id', '$name','$dept', '$mobile_number', '$password')";
        
        if(mysqli_query($conn, $sql)){
            $msg = "Teacher Added & UID Assigned Successfully!";
        } else {
            $msg = "Error: UID may already exist!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Teacher - SN Sinha College</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include "admin_navbar.php"; ?>

<!-- Dashboard back link -->
<div style="background:#1d3557; padding:8px 20px;">
    <a href="admin_dashboard.php" style="color:white; text-decoration:none; font-size:14px;">🏠 Back to Dashboard</a>
</div>

<div class="main">
    <div class="login-card">
        <div class="title">➕ Add Teacher</div>

        <?php if($msg != "") echo "<p style='color:green; font-weight:bold;'>$msg</p>"; ?>

        <form method="POST">
            <input type="text"   name="teacher_id"     class="input-box" placeholder="Assign Teacher UID"         required>
            <input type="text"   name="name"           class="input-box" placeholder="Teacher Name"               required>
            <input type="text"   name="dept"           class="input-box" placeholder="Assign Teacher Department"  required>
            <input type="number" name="mobile_number"  class="input-box" placeholder="Enter Teacher Mobile Number" required>
            <input type="password" name="password"     class="input-box" placeholder="Assign Password"            required>
            <button type="submit" name="submit" class="login-btn">Add Teacher</button>
        </form>
    </div>
</div>

</body>
</html>