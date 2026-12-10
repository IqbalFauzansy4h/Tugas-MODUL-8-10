<?php
include 'koneksi.php';
$no_pasien = mysqli_real_escape_string($koneksi, $_POST['no_pasien']);
$nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$keluhan = mysqli_real_escape_string($koneksi, $_POST['keluhan']);

mysqli_query($koneksi, "INSERT INTO pasien
VALUES('$no_pasien','$nama','$alamat','$keluhan')");

header("location:index.php?pesan=input");
?>
