<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM reservasi WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

$kode = "HL-" . rand(100000000, 999999999) . "-" . rand(100, 999);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Berhasil</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="halaman-reservasi">

    <div class="box-booking">
        <h1>BOOKING BERHASIL!</h1>
        <p>Reservasi Anda telah dikonfirmasi.<br>Tunjukkan kode booking ini saat datang ke salon.</p>

        <div class="kode-booking">
            <h3>KODE BOOKING ANDA</h3>
            <h2><?php echo $kode; ?></h2>
        </div>

        <div class="detail-booking">
            <div class="detail-item">
                <span>NAMA</span>
                <b><?php echo $row['nama']; ?></b>
            </div>
            <div class="detail-item">
                <span>LAYANAN</span>
                <b><?php echo $row['layanan']; ?></b>
            </div>
            <div class="detail-item">
                <span>TANGGAL</span>
                <b><?php echo date('d F Y', strtotime($row['tanggal'])); ?></b>
            </div>
            <div class="detail-item">
                <span>JAM</span>
                <b><?php echo $row['jam']; ?> WIB</b>
            </div>
        </div>

        <div class="booking-button">
            <a href="reservasi.php" class="btn-booking">RESERVASI LAGI</a>
            <a href="index.php" class="btn-home">KE BERANDA</a>
        </div>
    </div>

</body>
</html>
