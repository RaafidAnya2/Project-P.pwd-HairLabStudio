<?php

include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM reservasi WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['bayar'])){
    $metode = $_POST['metode'];

    mysqli_query($conn, "UPDATE reservasi SET metode_pembayaran='$metode', status_pembayaran='Lunas' WHERE id='$id'");

    header("Location:berhasil.php?id=$id");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="halaman-reservasi">

    <div class="box-reservasi">
        <div class="judul-konfirmasi">
            <h1>KONFIRMASI PEMBAYARAN</h1>
            <p>Silahkan pilih metode pembayaran untuk menyelesaikan reservasi Anda.</p>
        </div>

        <p><b>Nama :</b> <?php echo $row['nama']; ?></p><br>
        <p><b>Layanan :</b> <?php echo $row['layanan']; ?></p><br>
        <p><b>Tanggal :</b> <?php echo $row['tanggal']; ?></p><br>
        <p><b>Jam :</b> <?php echo $row['jam']; ?></p><br>

        <h3>Total : Rp <?php echo number_format($row['total_harga']); ?></h3><br>

        <form method="POST">
            <select name="metode" required>
                <option value="">Pilih Pembayaran</option>
                <option value="Debit">Debit</option>
                <option value="Tunai">Tunai</option>
                <option value="QRIS">QRIS</option>
            </select>
            <button type="submit" name="bayar">Bayar Sekarang</button>
        </form>
    </div>

</body>
</html>
