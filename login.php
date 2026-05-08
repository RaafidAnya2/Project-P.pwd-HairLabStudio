<?php

session_start();

include 'koneksi.php';

if(isset($_POST['login'])){

$email = $_POST['email'];

$password = $_POST['password'];

$data = mysqli_query($conn,
"SELECT * FROM users
WHERE email='$email'");

$user = mysqli_fetch_assoc($data);

if($user){

if(password_verify(
$password,
$user['password']
)){

$_SESSION['id'] = $user['id'];

$_SESSION['nama'] = $user['nama'];

header("Location:index.php");

}else{

echo "<script>alert('Password salah');</script>";

}

}else{

echo "<script>alert('Email tidak ditemukan');</script>";

}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link rel="stylesheet"
href="style.css">

</head>

<body class="halaman-auth">

<div class="auth-box">

<h2>Login</h2>

<form method="POST">

<input type="email"
name="email"
placeholder="Email"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button type="submit"
name="login">

Masuk

</button>

</form>

</div>

</body>
</html>