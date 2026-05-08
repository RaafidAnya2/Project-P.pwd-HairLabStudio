<?php

session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $data = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($data);

    if($user){
        if(password_verify($password, $user['password'])){
            $_SESSION['id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            header("Location:index.php");
        } else {
            echo "<script>alert('Password salah');</script>";
        }
    } else {
        echo "<script>alert('Email tidak ditemukan');</script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Hair Lab Studio</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="halaman-auth">

    <div class="auth-box">
        <div class="auth-logo">HAIR <span>LAB</span> STUDIO</div>
        <p class="auth-subtitle">Luxury Hair Care Experience</p>
        <h2>Selamat Datang</h2>

        <form method="POST">
            <input type="email" name="email" placeholder="Masukkan Email" required>
            <input type="password" name="password" placeholder="Masukkan Password" required>
            <button type="submit" name="login">Masuk Sekarang</button>
        </form>

        <div class="pindah-auth">
            Belum punya akun? <a href="register.php">Daftar disini</a>
        </div>
    </div>

</body>
</html>
