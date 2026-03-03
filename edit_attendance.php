<?php
session_start();
include 'db.php';

$id = $_GET['id'];

if(isset($_POST['update'])){
    $status = $_POST['status'];

    mysqli_query($conn,"UPDATE attendance 
    SET status='$status' WHERE id='$id'");

    header("Location: view_attendance.php");
}

$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM attendance WHERE id='$id'"));
?>

<h2>Edit Attendance</h2>

<form method="post">
<select name="status">
<option value="Present">Present</option>
<option value="Absent">Absent</option>
</select>
<br><br>
<button name="update">Update</button>
</form>