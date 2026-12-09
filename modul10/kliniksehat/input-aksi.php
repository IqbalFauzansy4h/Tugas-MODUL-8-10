<?php
include 'koneksi.php';
$no_pasien = $_POST['no_pasien'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$keluhan = $_POST['keluhan'];

mysql_query("INSERT INTO pasien
VALUES('$no_pasien','$nama','$alamat','$keluhan')");

header("location:index.php?pesan=input");
?>
