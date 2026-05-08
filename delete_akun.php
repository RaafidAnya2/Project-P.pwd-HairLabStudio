<?php

session_start();
include 'koneksi.php';

$id = $_SESSION['id'];

mysqli_query($conn,
"DELETE FROM users WHERE id='$id'");

session_destroy();

echo "<script>
alert('Akun berhasil dihapus');
window.location='index.php';
</script>";

?>