<?php
session_start();
include 'db.php';

if(!isset($_SESSION['teacher'])){
    header("Location: login.php");
    exit();
}

$total_students = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM students"));
$today = date("Y-m-d");
$present_today = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM attendance WHERE date='$today' AND status='Present'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

<h2 class="text-center mb-4">Teacher Dashboard 👩‍🏫</h2>

<div class="row text-center">
    <div class="col-md-6">
        <div class="card shadow p-4">
            <h5>Total Students</h5>
            <h2><?php echo $total_students; ?></h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow p-4">
            <h5>Present Today</h5>
            <h2><?php echo $present_today; ?></h2>
        </div>
    </div>
</div>

<div class="text-center mt-4">
    <a href="add_student.php" class="btn btn-primary m-2">Add Student</a>
    <a href="view_students.php" class="btn btn-success m-2">View Students</a>
    <a href="mark_attendance.php" class="btn btn-warning m-2">Mark Attendance</a>
    <a href="view_attendance.php" class="btn btn-info m-2">View Attendance</a>
    <a href="report.php" class="btn btn-dark m-2">Download Report</a>
    <a href="logout.php" class="btn btn-danger m-2">Logout</a>
</div>

</div>

</body>
</html>