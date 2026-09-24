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

    $sql = "INSERT INTO teachers (teacher_id, name, dept, mobile_number, password)
            VALUES ('$teacher_id', '$name','$dept', '$mobile_number', '$password')";
    
    if(mysqli_query($conn, $sql)){
        $msg = "Teacher Added & UID Assigned Successfully!";
    } else {
        $msg = "Error: UID may already exist!";
    }
}
?>
<link rel="stylesheet" href="css/style.css">
<?php include "navbar.php"; ?>
<a href="admin_dashboard.php" style="color:white;">🏠 Dashboard</a>

<div class="main">
<div class="login-card">
    <div class="title">➕ Add Teacher</div>

    <?php if($msg!="") echo "<p style='color:green;'>$msg</p>"; ?>

    <form method="POST">
        <input type="text" name="teacher_id" class="input-box" placeholder="Assign Teacher UID" required>
        <input type="text" name="name" class="input-box" placeholder="Teacher Name" required>
         <input type="text" name="dept" class="input-box" placeholder="Assign Teacher Department" required>
          <input type="number" name="mobile_number" class="input-box" placeholder="Enter Teacher Mobile Number" required>
        <input type="password" name="password" class="input-box" placeholder="Assign Password" required>
        <button type="submit" name="submit" class="login-btn">Add Teacher</button>
    </form>
</div>
</div>