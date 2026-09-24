<?php
session_start();
include "includes/db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];   // teacher id from edit button

$query = "SELECT * FROM teachers WHERE teacher_id='$id'";
$result = mysqli_query($conn,$query);
$row = mysqli_fetch_assoc($result);

$msg="";

if(isset($_POST['update'])){

    $teacher_id = $_POST['teacher_id'];
    $name = $_POST['name'];
    $dept = $_POST['dept'];
    $mobile_number = $_POST['mobile_number'];
    $password = $_POST['password'];

    $sql = "UPDATE teachers SET
            teacher_id='$teacher_id',
            name='$name',
            dept='$dept',
            mobile_number='$mobile_number',
            password='$password'
            WHERE teacher_id='$id'";

    if(mysqli_query($conn,$sql)){
        $msg="Teacher Updated Successfully";
    }
}
?>
<link rel="stylesheet" href="css/style.css">
<?php include "navbar.php"; ?>
  <a href="admin_dashboard.php" style="color:white; font-size=16px;">🏠 Dashboard</a>

<div class="main">
<div class="login-card">
    <div class="title">➕ Update Teacher</div>

    <?php if($msg!="") echo "<p style='color:green;'>$msg</p>"; ?>

    <form method="POST">

<input type="text" name="teacher_id"
class="input-box"
value="<?php echo $row['teacher_id']; ?>" required>

<input type="text" name="name"
class="input-box"
value="<?php echo $row['name']; ?>" required>

<input type="text" name="dept"
class="input-box"
value="<?php echo $row['dept']; ?>" required>

<input type="number" name="mobile_number"
class="input-box"
value="<?php echo $row['mobile_number']; ?>" required>

<input type="text" name="password"
class="input-box"
value="<?php echo $row['password']; ?>" required>

<button type="submit" name="update" class="login-btn">
Update Teacher
</button>

</form>
</div>
</div>