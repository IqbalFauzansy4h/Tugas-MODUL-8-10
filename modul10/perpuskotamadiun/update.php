<?php
include 'koneksi.php';
$no_anggota = mysqli_real_escape_string($koneksi, $_POST['no_anggota']);
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

mysqli_query($koneksi, "UPDATE anggota SET nama='$nama', alamat='$alamat', no_hp='$no_hp' WHERE no_anggota='$no_anggota'");

header("location:index.php?pesan=update");
?>
