<?php
session_start();
include 'db.php';

if(!isset($_SESSION['teacher'])){
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn,"SELECT * FROM students");
?>

<h2>Student List with Attendance %</h2>

<table border="1" cellpadding="10" align="center">
<tr>
<th>Roll</th>
<th>Name</th>
<th>Class</th>
<th>Attendance %</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ 

$roll = $row['roll_no'];

$total = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM attendance WHERE roll_no='$roll'"));

$present = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM attendance WHERE roll_no='$roll' AND status='Present'"));

$percentage = $total > 0 ? round(($present/$total)*100) : 0;
?>

<tr>
<td><?php echo $roll; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['class']; ?></td>
<td><?php echo $percentage; ?>%</td>
<td>
<a href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a> |
<a href="delete_student.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>

<?php } ?>
</table>

<br><br>
<a href="admin.php">Back</a>