<?php
include 'koneksi.php';
$no_service = mysqli_real_escape_string($koneksi, $_POST['no_service']);
$nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
$plat_nomor = mysqli_real_escape_string($koneksi, $_POST['plat_nomor']);
$jenis_service = mysqli_real_escape_string($koneksi, $_POST['jenis_service']);

mysqli_query($koneksi, "INSERT INTO service
VALUES('$no_service','$nama_pelanggan','$plat_nomor','$jenis_service')");

header("location:index.php?pesan=input");
?>
