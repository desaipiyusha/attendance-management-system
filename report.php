<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM attendance");
?>

<h2>Attendance Report</h2>

<button onclick="window.print()">Download PDF</button>

<table border="1" cellpadding="10">
<tr>
<th>Date</th>
<th>Roll</th>
<th>Name</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['roll_no']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>
</table>