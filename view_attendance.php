<?php
session_start();
include 'db.php';

if(!isset($_SESSION['teacher'])){
    header("Location: login.php");
    exit();
}

/* Delete Attendance */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM attendance WHERE id='$id'");
    header("Location: view_attendance.php");
}

/* Date Filter */
$where = "";
if(isset($_POST['filter'])){
    $filter_date = $_POST['filter_date'];
    $where = "WHERE date='$filter_date'";
}

$result = mysqli_query($conn,"SELECT * FROM attendance $where ORDER BY date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Attendance</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#00c6ff,#0072ff);
    padding:40px;
    color:white;
}
.container{
    background:white;
    color:black;
    padding:30px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.3);
}
h2{
    text-align:center;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th,td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}
th{
    background:#0072ff;
    color:white;
}
a{
    text-decoration:none;
    padding:5px 10px;
    border-radius:10px;
    font-size:14px;
}
.edit{
    background:green;
    color:white;
}
.delete{
    background:red;
    color:white;
}
.back{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#0072ff;
    color:white;
    border-radius:20px;
}
form{
    text-align:center;
    margin-top:20px;
}
input[type="date"]{
    padding:5px;
}
button{
    padding:6px 15px;
}
</style>
</head>

<body>

<div class="container">

<h2>Attendance Records</h2>

<form method="post">
Filter by Date:
<input type="date" name="filter_date" required>
<button name="filter">Filter</button>
<a href="view_attendance.php">Reset</a>
</form>

<table>
<tr>
<th>Date</th>
<th>Roll No</th>
<th>Name</th>
<th>Class</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['roll_no']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['class']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
<a class="edit" href="edit_attendance.php?id=<?php echo $row['id']; ?>">Edit</a>
<a class="delete" href="view_attendance.php?delete=<?php echo $row['id']; ?>" 
onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>

<br>
<a class="back" href="admin.php">Back to Dashboard</a>

</div>

</body>
</html>