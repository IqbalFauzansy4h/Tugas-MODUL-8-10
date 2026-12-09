<?php
include 'koneksi.php';
$no_service = $_POST['no_service'];
$nama_pelanggan = $_POST['nama_pelanggan'];
$plat_nomor = $_POST['plat_nomor'];
$jenis_service = $_POST['jenis_service'];

mysql_query("INSERT INTO service
VALUES('$no_service','$nama_pelanggan','$plat_nomor','$jenis_service')");

header("location:index.php?pesan=input");
?>
