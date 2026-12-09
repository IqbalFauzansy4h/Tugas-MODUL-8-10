<?php
include 'koneksi.php';
$no_service = $_POST['no_service'];
$nama_pelanggan = $_POST['nama_pelanggan'];
$plat_nomor = $_POST['plat_nomor'];
$jenis_service = $_POST['jenis_service'];

mysql_query("UPDATE service SET nama_pelanggan='$nama_pelanggan', plat_nomor='$plat_nomor', jenis_service='$jenis_service' WHERE no_service='$no_service'");

header("location:index.php?pesan=update");
?>
