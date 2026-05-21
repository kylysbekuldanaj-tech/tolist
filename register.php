<!-- =========================
FILE: register.php
========================= -->
<?php

$conn = new mysqli("localhost", "root", "", "todo_app");

if(isset($_POST['register'])){

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $conn->query("INSERT INTO users(username,password)
    VALUES('$user','$pass')");

    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

<form method="POST" class="login-box">

<h1>REGISTER</h1>

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

</form>

</body>
</html>