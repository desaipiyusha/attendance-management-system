<?php
$conn = mysqli_connect("localhost","root","","attendance_db");

if(!$conn){
    die("Database Connection Failed");
}

mysqli_set_charset($conn,"utf8mb4");
?>