<?php
include 'koneksi.php';
$no_anggota = mysqli_real_escape_string($koneksi, $_GET['no_anggota']);
mysqli_query($koneksi, "DELETE FROM anggota WHERE no_anggota='$no_anggota'") or die(mysqli_error($koneksi));

header("location:index.php?pesan=hapus");
?>
