<?php

session_start();
include 'koneksi.php';

// Proses Komentar
if(isset($_POST['komentar'])){
    $user_id = $_SESSION['id'];
    $rating = $_POST['rating'];
    $isi = $_POST['isi_komentar'];

    mysqli_query($conn, "INSERT INTO komentar VALUES('', '$user_id', '$rating', '$isi', NOW())");
}

// Ambil Data Komentar
$dataKomentar = mysqli_query($conn,
    "SELECT komentar.*, users.nama FROM komentar
     JOIN users ON komentar.user_id = users.id
     ORDER BY komentar.id DESC"
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hair Lab Studio</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="logo">HAIR <span>LAB</span> STUDIO</div>

    <ul>
        <li><a href="#layanan">Layanan</a></li>
        <li><a href="reservasi.php">Reservasi</a></li>
        <li><a href="#komentar">Rating</a></li>
        <?php if(isset($_SESSION['nama'])){ ?>
        <li><a href="update_password.php">Update Password</a></li>
        <li><a href="delete_akun.php" onclick="return confirm('Yakin ingin hapus akun?')">Hapus Akun</a></li>
        <?php } ?>
    </ul>

    <div class="nav-button">
        <?php if(isset($_SESSION['nama'])){ ?>
        <a href="logout.php" class="btn-outline">Logout</a>
        <?php } else { ?>
        <a href="login.php" class="btn-outline">Masuk</a>
        <a href="register.php" class="btn-fill">Daftar</a>
        <?php } ?>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-kiri">
        <div class="mini-title">PREMIUM BEAUTY & HAIR CARE</div>
        <h1>Reveal Your <br>Beauty With <br>Hair <span>Lab</span></h1>
        <p>Hair Lab Studio menghadirkan pengalaman perawatan rambut modern dengan stylist profesional dan suasana salon premium yang nyaman.</p>
        <div class="hero-button">
            <a href="reservasi.php" class="btn-fill">Reservasi Sekarang</a>
            <a href="#layanan" class="btn-lihat">Lihat Layanan →</a>
        </div>
    </div>

    <div class="hero-kanan">
        <div class="hero-image">
            <img src="img/salon.png">
        </div>
        <div class="floating-card">
            <h3>Hair Lab Studio</h3>
            <p>Luxury Hair Care Experience</p>
        </div>
    </div>
</section>

<!-- LAYANAN -->
<section class="layanan" id="layanan">
    <div class="judul-section">
        <h2>Layanan Premium</h2>
        <p>Perawatan terbaik dengan hasil elegan dan modern</p>
    </div>

    <div class="card-container">
        <div class="card">
            <div class="overlay"></div>
            <img src="img/coloring.png">
            <div class="isi-card">
                <h3>Hair Coloring</h3>
                <p>Warna rambut premium dengan hasil modern dan elegan.</p>
            </div>
        </div>

        <div class="card">
            <div class="overlay"></div>
            <img src="img/creambath.png">
            <div class="isi-card">
                <h3>Creambath</h3>
                <p>Perawatan rambut agar lebih sehat dan lembut.</p>
            </div>
        </div>

        <div class="card">
            <div class="overlay"></div>
            <img src="img/keratin.png">
            <div class="isi-card">
                <h3>Keratin</h3>
                <p>Membuat rambut lebih halus dan mudah diatur.</p>
            </div>
        </div>

        <div class="card">
            <div class="overlay"></div>
            <img src="img/rebonding.png">
            <div class="isi-card">
                <h3>Rebonding</h3>
                <p>Rambut lurus natural dengan hasil tahan lama.</p>
            </div>
        </div>

        <div class="card">
            <div class="overlay"></div>
            <img src="img/spa.png">
            <div class="isi-card">
                <h3>Hair Spa</h3>
                <p>Relaksasi rambut dan kulit kepala lebih nyaman.</p>
            </div>
        </div>

        <div class="card">
            <div class="overlay"></div>
            <img src="img/styling.png">
            <div class="isi-card">
                <h3>Hair Styling</h3>
                <p>Tampilan stylish dan modern untuk berbagai acara.</p>
            </div>
        </div>
    </div>
</section>

<!-- BUTTON RESERVASI -->
<section class="section-reservasi">
    <div class="box-reservasi-home">
        <h2>Siap tampil lebih percaya diri?</h2>
        <p>Buat reservasi sekarang dan rasakan pelayanan premium Hair Lab Studio.</p>
        <a href="reservasi.php" class="btn-reservasi">Reservasi Sekarang</a>
    </div>
</section>

<!-- KOMENTAR -->
<section class="komentar" id="komentar">
    <div class="judul-section">
        <h2>Rating Pelanggan</h2>
        <p>Apa kata mereka tentang Hair Lab Studio</p>
    </div>

    <?php if(isset($_SESSION['nama'])){ ?>
    <form method="POST" class="form-komentar">
        <select name="rating">
            <option value="5">★★★★★ - Sangat Baik</option>
            <option value="4">★★★★ - Baik</option>
            <option value="3">★★★ - Lumayan</option>
            <option value="2">★★ - Kurang</option>
            <option value="1">★ - Buruk</option>
        </select>
        <textarea name="isi_komentar" placeholder="Bagikan pengalamanmu..." required></textarea>
        <button type="submit" name="komentar">Kirim Komentar</button>
    </form>
    <?php } else { ?>
    <div class="peringatan-login">
        Silahkan login terlebih dahulu untuk memberikan komentar.
    </div>
    <?php } ?>

    <div class="list-komentar">
        <?php while($row = mysqli_fetch_assoc($dataKomentar)){ ?>
        <div class="item-komentar">
            <div class="atas-komentar">
                <h4><?php echo $row['nama']; ?></h4>
                <span><?php echo $row['rating']; ?> ★</span>
            </div>
            <p><?php echo $row['isi_komentar']; ?></p>
        </div>
        <?php } ?>
    </div>
</section>

</body>
</html>
