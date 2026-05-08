<?php

include 'koneksi.php';

if(isset($_POST['register'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $ulangi = $_POST['ulangi_password'];

    if(strlen($password) < 6){
        echo "<script>alert('Password minimal 6 karakter');</script>";
    } else if($password != $ulangi){
        echo "<script>alert('Password tidak sama');</script>";
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($conn, "INSERT INTO users VALUES('', '$nama', '$email', '$passwordHash')");

        echo "<script>alert('Registrasi berhasil'); window.location='login.php';</script>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Hair Lab Studio</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="halaman-auth">

    <div class="auth-box">
        <div class="auth-logo">HLS | HAIR LAB<br>STUDIO</div>
        <p class="auth-subtitle">Premium Salon Experience</p>
        <h2>BUAT AKUN BARU</h2>

        <form method="POST">
            <input type="text" name="nama" placeholder="Buat username" required>
            <input type="email" name="email" placeholder="Masukkan email" required>
            <input type="password" name="password" placeholder="Buat Password (minimal 6 karakter)" required>
            <input type="password" name="ulangi_password" placeholder="Ketik ulang password" required>
            <button type="submit" name="register">BUAT AKUN</button>
        </form>

        <div class="pindah-auth">
            Sudah punya akun? <a href="login.php">Masuk di sini</a>
        </div>
    </div>

</body>
</html>
