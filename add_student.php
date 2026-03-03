<?php
session_start();
include 'db.php';

if(!isset($_SESSION['teacher'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['add'])){
    $roll = $_POST['roll'];
    $name = $_POST['name'];
    $class = $_POST['class'];

    mysqli_query($conn,"INSERT INTO students (roll_no,name,class) 
    VALUES ('$roll','$name','$class')");

    $msg = "Student Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
</head>
<body style="text-align:center;padding-top:100px;">

<h2>Add Student</h2>

<?php if(isset($msg)) echo "<p style='color:green;'>$msg</p>"; ?>

<form method="post">
Roll No: <input type="text" name="roll" required><br><br>
Name: <input type="text" name="name" required><br><br>
Class: <input type="text" name="class" required><br><br>
<button name="add">Add Student</button>
</form>

<br><br>
<a href="admin.php">Back</a>

</body>
</html>