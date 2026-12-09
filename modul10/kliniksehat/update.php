<?php
include 'koneksi.php';
$no_pasien = $_POST['no_pasien'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$keluhan = $_POST['keluhan'];

mysql_query("UPDATE pasien SET nama='$nama', alamat='$alamat', keluhan='$keluhan' WHERE no_pasien='$no_pasien'");

header("location:index.php?pesan=update");
?>
