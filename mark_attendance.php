<?php
session_start();
include 'db.php';

if(!isset($_SESSION['teacher'])){
    header("Location: login.php");
    exit();
}

$students = mysqli_query($conn,"SELECT * FROM students");

if(isset($_POST['save'])){
    $date = $_POST['date'];

    foreach($_POST['attendance'] as $roll => $status){
        $student = mysqli_fetch_assoc(
            mysqli_query($conn,"SELECT * FROM students WHERE roll_no='$roll'")
        );

        mysqli_query($conn,"INSERT INTO attendance 
        (roll_no,name,class,date,status)
        VALUES 
        ('$roll','".$student['name']."','".$student['class']."','$date','$status')");
    }

    $msg = "Attendance Saved Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Mark Attendance</title>
</head>
<body style="text-align:center;padding-top:50px;">

<h2>Mark Attendance</h2>

<?php if(isset($msg)) echo "<p style='color:green;'>$msg</p>"; ?>

<form method="post">

Date: <input type="date" name="date" required><br><br>

<table border="1" cellpadding="10" align="center">
<tr>
<th>Roll No</th>
<th>Name</th>
<th>Present</th>
<th>Absent</th>
</tr>

<?php while($row=mysqli_fetch_assoc($students)){ ?>
<tr>
<td><?php echo $row['roll_no']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><input type="radio" name="attendance[<?php echo $row['roll_no']; ?>]" value="Present" required></td>
<td><input type="radio" name="attendance[<?php echo $row['roll_no']; ?>]" value="Absent"></td>
</tr>
<?php } ?>

</table>

<br><br>
<button name="save">Save Attendance</button>
</form>

<br><br>
<a href="admin.php">Back</a>

</body>
</html>