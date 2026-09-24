<?php
session_start();
include("includes/db.php");
include("navbar.php");

if(!isset($_SESSION['teacher']))
{
    header("Location: teacher_login.php");
    exit();
}

$teacher_id = $_SESSION['teacher'];
$today = date("Y-m-d");

/* MARK ATTENDANCE */
if(isset($_POST['mark']))
{
    $status = $_POST['status'];

    // Check karo ke aaj already attendance mark hui hai ya nahi
    $check = mysqli_query($conn, "SELECT id FROM attendance WHERE teacher_id='$teacher_id' AND date='$today'");

    if(mysqli_num_rows($check) == 0)
    {
        $query = "INSERT INTO attendance (teacher_id, date, status)
        VALUES ('$teacher_id', '$today', '$status')";
        mysqli_query($conn, $query);
    }
}

/* FETCH REPORT */
$report_query = mysqli_query($conn,
"SELECT * FROM attendance WHERE teacher_id='$teacher_id' ORDER BY date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard</title>
<link rel="stylesheet" href="css/style.css">

<style>
body{
background:#f4f6f9;
}

.container{
width:900px;
margin:40px auto;
}

.card{
background:white;
padding:25px;
margin-bottom:25px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h2{
color:#1d3557;
margin-bottom:15px;
}

button{
padding:10px 20px;
background:#1d3557;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#1d3557;
color:white;
padding:10px;
}

td{
padding:10px;
border-bottom:1px solid #ddd;
text-align:center;
}
</style>

</head>

<body>
   

<div class="container">

<div class="card">
<h2>Mark Attendance (<?php echo $today; ?>)</h2>

<?php
// attendance already mark
$already = mysqli_query($conn, "SELECT id, status FROM attendance WHERE teacher_id='$teacher_id' AND date='$today'");
$already_row = mysqli_fetch_assoc($already);
?>

<?php if($already_row): ?>
    <p style="color:green; font-weight:bold;">
        ✅ Attendance is already Mark: <strong><?php echo $already_row['status']; ?></strong>
    </p>
<?php else: ?>
<form method="POST">

<label>
<input type="radio" name="status" value="Present" required>
Present
</label>

<label style="margin-left:20px;">
<input type="radio" name="status" value="Absent">
Absent
</label>

<br><br>

<button type="submit" name="mark">Submit Attendance</button>

</form>
<?php endif; ?>

</div>

<div class="card">
<h2>Your Attendance Report</h2>

<table>

<tr>
<th>Date</th>
<th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($report_query)){ ?>

<tr>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>