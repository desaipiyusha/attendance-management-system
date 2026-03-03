<?php
session_start();
include 'db.php';

$result = mysqli_query($conn,
"SELECT date,
SUM(status='Present') as present_count
FROM attendance
GROUP BY date");

$dates = [];
$counts = [];

while($row=mysqli_fetch_assoc($result)){
    $dates[] = $row['date'];
    $counts[] = $row['present_count'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Graph</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<h2 style="text-align:center;">Attendance Graph</h2>

<canvas id="myChart"></canvas>

<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [{
            label: 'Present Students',
            data: <?php echo json_encode($counts); ?>,
            borderWidth: 1
        }]
    }
});
</script>

</body>
</html>