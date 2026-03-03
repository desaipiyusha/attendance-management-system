<?php
session_start();

if(isset($_POST['login'])){
    $username=$_POST['username'];
    $password=$_POST['password'];

    if($username=="teacher" && $password=="1234"){
        $_SESSION['teacher']="teacher";
        header("Location: admin.php");
        exit();
    } else {
        $error="Invalid Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body style="text-align:center;padding-top:200px;">

<h2>Teacher Login</h2>

<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="post">
<input type="text" name="username" placeholder="Username" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>
<button name="login">Login</button>
</form>

</body>
</html>