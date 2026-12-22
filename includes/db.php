<?php
date_default_timezone_set('Asia/Kolkata');

$host="localhost";
$user="root";
$password= "";
$dbname= "teacher_attendance_db";

$conn=mysqli_connect($host,$user,$password,$dbname);

if(!$conn){
    die("Connection Failed".mysqli_connect_error());
}
?>
