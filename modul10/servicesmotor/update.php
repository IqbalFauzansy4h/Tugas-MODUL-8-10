<?php
include 'koneksi.php';
$no_service = mysqli_real_escape_string($koneksi, $_POST['no_service']);
$nama_pelanggan = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
$plat_nomor = mysqli_real_escape_string($koneksi, $_POST['plat_nomor']);
$jenis_service = mysqli_real_escape_string($koneksi, $_POST['jenis_service']);

mysqli_query($koneksi, "UPDATE service SET nama_pelanggan='$nama_pelanggan', plat_nomor='$plat_nomor', jenis_service='$jenis_service' WHERE no_service='$no_service'");

header("location:index.php?pesan=update");
?>
