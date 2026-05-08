<?php

session_start();
include 'koneksi.php';

if(!isset($_SESSION['nama'])){
    echo "<script>alert('Silahkan login terlebih dahulu'); window.location='login.php';</script>";
    exit;
}

if(isset($_POST['reservasi'])){
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $tanggal = $_POST['tanggal'];
    $jam = $_POST['jam'];
    $catatan = $_POST['catatan'];
    $layananDipilih = $_POST['layanan'];

    $total = 0;
    $namaLayanan = [];

    foreach($layananDipilih as $idLayanan){
        $data = mysqli_query($conn, "SELECT * FROM layanan WHERE id='$idLayanan'");
        $row = mysqli_fetch_assoc($data);
        $total += $row['harga'];
        $namaLayanan[] = $row['nama_layanan'];
    }

    $gabungLayanan = implode(", ", $namaLayanan);

    mysqli_query($conn, "INSERT INTO reservasi VALUES('', '$nama', '$no_hp', '$gabungLayanan', '$tanggal', '$jam', '$catatan', '$total', '', 'Pending')");

    $idReservasi = mysqli_insert_id($conn);
    header("Location:konfirmasi.php?id=$idReservasi");
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Hair Lab Studio</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body class="halaman-reservasi">

    <div class="box-reservasi">
        <form method="POST">
            <label>NAMA LENGKAP</label>
            <input type="text" name="nama" value="<?php echo $_SESSION['nama']; ?>" required>

            <label>NOMOR HP</label>
            <input type="text" name="no_hp" placeholder="Masukkan nomor HP" required>

            <label>LAYANAN YANG DIINGINKAN *</label>
            <div class="checkbox-layanan">
                <?php
                $dataLayanan = mysqli_query($conn, "SELECT * FROM layanan");
                while($layanan = mysqli_fetch_assoc($dataLayanan)){
                ?>
                <label class="item-layanan">
                    <input type="checkbox" name="layanan[]" value="<?php echo $layanan['id']; ?>">
                    <div>
                        <b><?php echo strtoupper($layanan['nama_layanan']); ?></b><br>
                        RP <?php echo number_format($layanan['harga'], 0, ',', '.'); ?>
                    </div>
                </label>
                <?php } ?>
            </div>

            <div style="display:flex; gap:20px;">
                <div style="width:50%;">
                    <label>TANGGAL</label>
                    <input type="date" name="tanggal" required>
                </div>
                <div style="width:50%;">
                    <label>JAM</label>
                    <input type="time" name="jam" required>
                </div>
            </div>

            <textarea name="catatan" placeholder="Catatan tambahan..."></textarea>

            <button type="submit" name="reservasi">KONFIRMASI RESERVASI</button>
        </form>
    </div>

</body>
</html>
