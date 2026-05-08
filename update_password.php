<?php

session_start();
include 'koneksi.php';

if(isset($_POST['update'])){
    $passwordBaru = password_hash($_POST['password_baru'], PASSWORD_DEFAULT);
    $id = $_SESSION['id'];

    mysqli_query($conn, "UPDATE users SET password='$passwordBaru' WHERE id='$id'");

    echo "<script>alert('Password berhasil diubah'); window.location='index.php';</script>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Password Hair Lab Studio</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="halaman-auth">

    <div class="auth-box">
        <div class="auth-logo">HAIR <span>LAB</span> STUDIO</div>
        <p class="auth-subtitle">Update Password Account</p>
        <h2>Update Password</h2>

        <form method="POST">
            <input type="password" name="password_baru" placeholder="Masukkan Password Baru" required>
            <button type="submit" name="update">Simpan Password</button>
        </form>

        <div class="pindah-auth">
            <a href="index.php">← Kembali ke Home</a>
        </div>
    </div>

</body>
</html>
