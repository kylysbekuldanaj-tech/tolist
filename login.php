<!-- =========================
FILE: login.php
========================= -->
<?php
session_start();

$conn = new mysqli("localhost", "root", "", "todo_app");

if(isset($_POST['login'])){

    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = $conn->query("SELECT * FROM users
    WHERE username='$user' AND password='$pass'");

    if($sql->num_rows > 0){
        $_SESSION['user'] = $user;
        header("Location: index.php");
    } else {
        echo "Wrong Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

<form method="POST" class="login-box">

<h1>LOGIN</h1>

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

<a href="register.php">Create account</a>

</form>

</body>
</html>