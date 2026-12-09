<?php
include 'koneksi.php';
$no_anggota = $_POST['no_anggota'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$no_hp = $_POST['no_hp'];

mysql_query("INSERT INTO anggota
VALUES('$no_anggota','$nama','$alamat','$no_hp')");

header("location:index.php?pesan=input");
?>
