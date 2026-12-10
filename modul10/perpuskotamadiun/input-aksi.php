<?php
include 'koneksi.php';
$no_anggota = mysqli_real_escape_string($koneksi, $_POST['no_anggota']);
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

mysqli_query($koneksi, "INSERT INTO anggota
VALUES('$no_anggota','$nama','$alamat','$no_hp')");

header("location:index.php?pesan=input");
?>
