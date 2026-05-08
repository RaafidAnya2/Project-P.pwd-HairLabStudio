<?php

session_start();

include 'koneksi.php';

if(isset($_POST['update'])){

$passwordBaru = password_hash(
$_POST['password_baru'],
PASSWORD_DEFAULT
);

$id = $_SESSION['id'];

mysqli_query($conn,
"UPDATE users
SET password='$passwordBaru'
WHERE id='$id'");

echo "<script>

alert('Password berhasil diubah');

window.location='index.php';

</script>";

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Update Password</title>

<link rel="stylesheet"
href="style.css">

</head>

<body class="halaman-auth">

<div class="auth-box">

<h2>Update Password</h2>

<form method="POST">

<input type="password"
name="password_baru"
placeholder="Password Baru"
required>

<button type="submit"
name="update">

Simpan

</button>

</form>

</div>

</body>
</html>