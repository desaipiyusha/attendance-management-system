<?php
session_start();
include 'db.php';

$id = $_GET['id'];

if(isset($_POST['update'])){
    $roll = $_POST['roll'];
    $name = $_POST['name'];
    $class = $_POST['class'];

    mysqli_query($conn,"UPDATE students 
    SET roll_no='$roll', name='$name', class='$class'
    WHERE id='$id'");

    header("Location: view_students.php");
}

$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM students WHERE id='$id'"));
?>

<h2>Edit Student</h2>

<form method="post">
Roll: <input type="text" name="roll" value="<?php echo $data['roll_no']; ?>"><br><br>
Name: <input type="text" name="name" value="<?php echo $data['name']; ?>"><br><br>
Class: <input type="text" name="class" value="<?php echo $data['class']; ?>"><br><br>
<button name="update">Update</button>
</form>